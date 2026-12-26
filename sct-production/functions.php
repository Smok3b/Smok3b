<?php
/**
 * SCT Production theme bootstrap.
 *
 * PR #6 / 0.6.0: Insights publications + My Story collage + auto Production Stories.
 * 0.6.1: consistent subpage section tags; mobile service prev/next alignment.
 * 0.6.2: service prev/next stay on the same row on every service page.
 * 0.6.3: Approach closing CTA uses the same landscape background as the homepage.
 * 0.6.4: My Story closing panel uses the same landscape background as the homepage.
 * 0.7.0: Privacy Policy layout, unpublished /privacy-policy draft, gated spec links.
 * Portfolio carousel (autoplay + swipe; no control buttons) stays intact from 0.5.1.
 *
 * ACF hooks (later; ACF Free, no Options / Repeater in this PR):
 * - add_action('acf/init', ...) register field groups for Home Hero once ACF is active.
 * - sct_get_copy() already reads get_field() when present and falls back to approved COPY.
 * - Do not add Options pages or Repeater fields until the owner approves ACF Pro.
 */

if (!defined('ABSPATH')) {
	exit;
}

define('SCT_PRODUCTION_VERSION', '0.7.0');

require_once get_template_directory() . '/inc/copy.php';
require_once get_template_directory() . '/inc/privacy.php';
require_once get_template_directory() . '/inc/pages.php';
require_once get_template_directory() . '/inc/contact.php';
require_once get_template_directory() . '/inc/publications.php';

function sct_production_setup() {
	load_theme_textdomain('sct-production', get_template_directory() . '/languages');
	add_theme_support('title-tag');
	add_theme_support('post-thumbnails');
	add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script'));
	add_theme_support('automatic-feed-links');

	register_nav_menus(array(
		'primary' => __('Primary', 'sct-production'),
	));
}
add_action('after_setup_theme', 'sct_production_setup');

function sct_production_asset_url($relative) {
	return get_template_directory_uri() . '/' . ltrim($relative, '/');
}

function sct_logo_url() {
	// Later ACF Free: image field `sct_logo` may override this file.
	// if (function_exists('get_field')) { $acf_logo = get_field('sct_logo', 'option'); }
	return sct_production_asset_url('assets/images/logo.webp');
}

function sct_landscape_url() {
	// Later ACF Free: image field `sct_landscape` may override this file.
	return sct_production_asset_url('assets/images/landscape.webp');
}

function sct_has_published_insights() {
	$counts = wp_count_posts('post');
	return !empty($counts) && !empty($counts->publish) && (int) $counts->publish > 0;
}

function sct_production_enqueue() {
	$ver = SCT_PRODUCTION_VERSION;
	$uri = get_template_directory_uri();

	wp_enqueue_style(
		'sct-inter',
		'https://fonts.googleapis.com/css2?family=Inter:wght@400..700&display=swap',
		array(),
		null
	);

	wp_enqueue_style('sct-tokens', $uri . '/assets/css/tokens.css', array(), $ver);
	wp_enqueue_style('sct-base', $uri . '/assets/css/base.css', array('sct-tokens'), $ver);
	wp_enqueue_style('sct-header', $uri . '/assets/css/header.css', array('sct-base'), $ver);
	wp_enqueue_style('sct-hero', $uri . '/assets/css/hero.css', array('sct-base'), $ver);
	wp_enqueue_style('sct-home', $uri . '/assets/css/home.css', array('sct-base', 'sct-hero'), $ver);
	wp_enqueue_style('sct-pages', $uri . '/assets/css/pages.css', array('sct-base', 'sct-hero', 'sct-home'), $ver);
	wp_enqueue_style('sct-footer', $uri . '/assets/css/footer.css', array('sct-base'), $ver);
	wp_enqueue_style('sct-production', get_stylesheet_uri(), array('sct-tokens', 'sct-base', 'sct-header', 'sct-hero', 'sct-home', 'sct-pages', 'sct-footer'), $ver);

	if (is_front_page()) {
		wp_enqueue_script('sct-scenarios', $uri . '/assets/js/scenarios.js', array(), $ver, true);
	}

	if (is_page('contact')) {
		wp_enqueue_script('sct-contact', $uri . '/assets/js/contact.js', array(), $ver, true);
	}

	if (is_page('my-story')) {
		wp_enqueue_script('sct-carousel', $uri . '/assets/js/carousel.js', array(), $ver, true);
	}

	// Absolute theme URL: a relative url() inside a custom property resolves against the stylesheet path.
	$landscape = esc_url(sct_landscape_url());
	wp_add_inline_style(
		'sct-tokens',
		':root{--sct-landscape:url("' . $landscape . '");}'
	);
}
add_action('wp_enqueue_scripts', 'sct_production_enqueue');

function sct_production_resource_hints($urls, $relation_type) {
	if ('preconnect' === $relation_type) {
		$urls[] = array(
			'href' => 'https://fonts.googleapis.com',
		);
		$urls[] = array(
			'href'        => 'https://fonts.gstatic.com',
			'crossorigin' => 'anonymous',
		);
	}
	return $urls;
}
add_filter('wp_resource_hints', 'sct_production_resource_hints', 10, 2);

function sct_nav_items() {
	$items = array(
		array(
			'label'   => 'Services',
			'url'     => home_url('/#services'),
			'current' => sct_is_service_page(),
		),
		array(
			'label'   => 'Approach',
			'url'     => home_url('/approach/'),
			'current' => is_page('approach'),
		),
		array(
			'label'   => 'My Story',
			'url'     => home_url('/my-story/'),
			'current' => is_page('my-story'),
		),
	);

	// Insights only when at least one published post exists (START_HERE).
	if (sct_has_published_insights()) {
		$items[] = array(
			'label'   => 'Insights',
			'url'     => home_url('/insights/'),
			'current' => is_page('insights') || is_singular('post') || is_home() || is_category(),
		);
	}

	/**
	 * Later ACF Free: labels may come from text fields after the content plugin lands.
	 * Do not pull Operator Dossier Customizer keys here.
	 */
	return $items;
}

function sct_primary_menu_has_items() {
	if (!has_nav_menu('primary')) {
		return false;
	}

	$locations = get_nav_menu_locations();
	if (empty($locations['primary'])) {
		return false;
	}

	$items = wp_get_nav_menu_items($locations['primary']);
	return !empty($items);
}

function sct_primary_menu_fallback() {
	echo '<ul class="sct-navlinks">';
	foreach (sct_nav_items() as $item) {
		$current = !empty($item['current']) ? ' aria-current="page"' : '';
		printf(
			'<li><a href="%s"%s>%s</a></li>',
			esc_url($item['url']),
			$current,
			esc_html($item['label'])
		);
	}
	echo '</ul>';
}

function sct_nav_menu_link_attributes($atts, $item, $args) {
	if (!empty($args->theme_location) && 'primary' === $args->theme_location) {
		if (!empty($item->current) || in_array('current-menu-item', (array) $item->classes, true)) {
			$atts['aria-current'] = 'page';
		}
	}
	return $atts;
}
add_filter('nav_menu_link_attributes', 'sct_nav_menu_link_attributes', 10, 3);

/**
 * Keep Portfolio / Image Library out of the public primary menu even if WP menus still list them.
 * Hide Insights when there are no published posts.
 */
function sct_filter_legacy_nav_items($items, $args) {
	if (empty($args->theme_location) || 'primary' !== $args->theme_location) {
		return $items;
	}

	$blocked = array('/portfolio', '/image-manager', '/image-item', '/gallery');
	foreach ($items as $index => $item) {
		$url  = isset($item->url) ? strtolower((string) $item->url) : '';
		$title = isset($item->title) ? strtolower((string) $item->title) : '';
		if (false !== strpos($title, 'portfolio') || false !== strpos($title, 'image library') || 'home' === $title) {
			unset($items[$index]);
			continue;
		}
		foreach ($blocked as $fragment) {
			if (false !== strpos($url, $fragment)) {
				unset($items[$index]);
				break;
			}
		}
		if (!isset($items[$index])) {
			continue;
		}
		if (!sct_has_published_insights() && (false !== strpos($title, 'insights') || false !== strpos($url, '/insights'))) {
			unset($items[$index]);
			continue;
		}
		if (false !== strpos($title, 'privacy') || false !== strpos($url, '/privacy')) {
			unset($items[$index]);
		}
	}

	return $items;
}
add_filter('wp_nav_menu_objects', 'sct_filter_legacy_nav_items', 10, 2);

function sct_body_classes($classes) {
	$classes[] = 'sct-site';
	return $classes;
}
add_filter('body_class', 'sct_body_classes');
