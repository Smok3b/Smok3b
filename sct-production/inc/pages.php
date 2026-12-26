<?php
/**
 * Create P0 pages if missing and keep reserved routes from becoming public hubs.
 *
 * Runs on theme switch and once on the next front/admin request after upload,
 * so a zip update does not require a second activation.
 */

if (!defined('ABSPATH')) {
	exit;
}

function sct_p0_page_definitions() {
	return array(
		array(
			'slug'     => 'games',
			'title'    => 'Games',
			'parent'   => 0,
			'template' => '',
			'status'   => 'publish',
		),
		array(
			'slug'     => 'founder-partnership',
			'title'    => 'Founder Partnership',
			'parent'   => 'games',
			'template' => 'page-service.php',
			'status'   => 'publish',
		),
		array(
			'slug'     => 'recovery-assessment',
			'title'    => 'Production Recovery Assessment',
			'parent'   => 'games',
			'template' => 'page-service.php',
			'status'   => 'publish',
		),
		array(
			'slug'     => 'production-leadership',
			'title'    => 'Production Leadership',
			'parent'   => 'games',
			'template' => 'page-service.php',
			'status'   => 'publish',
		),
		array(
			'slug'     => 'pitch-pre-sales',
			'title'    => 'Pitch & Pre-sales Support',
			'parent'   => 'games',
			'template' => 'page-service.php',
			'status'   => 'publish',
		),
		array(
			'slug'     => 'approach',
			'title'    => 'Approach',
			'parent'   => 0,
			'template' => 'page-approach.php',
			'status'   => 'publish',
		),
		array(
			'slug'     => 'my-story',
			'title'    => 'My Story',
			'parent'   => 0,
			'template' => 'page-my-story.php',
			'status'   => 'publish',
		),
		array(
			'slug'     => 'contact',
			'title'    => 'Contact',
			'parent'   => 0,
			'template' => 'page-contact.php',
			'status'   => 'publish',
		),
		array(
			'slug'     => 'privacy',
			'title'    => 'Privacy Policy',
			'parent'   => 0,
			'template' => 'page-privacy.php',
			'status'   => 'publish',
		),
		array(
			'slug'     => 'privacy-policy',
			'title'    => 'Privacy Policy',
			'parent'   => 0,
			'template' => 'page-privacy.php',
			'status'   => 'draft',
		),
		array(
			'slug'     => 'insights',
			'title'    => 'Insights',
			'parent'   => 0,
			'template' => 'page-insights.php',
			'status'   => 'publish',
		),
	);
}

function sct_find_page_by_path($path) {
	$path = trim((string) $path, '/');
	if ('' === $path || !function_exists('get_page_by_path')) {
		return null;
	}
	$page = get_page_by_path($path, OBJECT, 'page');
	return $page instanceof WP_Post ? $page : null;
}

function sct_ensure_p0_pages() {
	if (!function_exists('wp_insert_post')) {
		return;
	}

	$parent_ids = array();

	foreach (sct_p0_page_definitions() as $definition) {
		$parent_id = 0;
		$path      = $definition['slug'];

		if (!empty($definition['parent'])) {
			$parent_slug = (string) $definition['parent'];
			$parent      = isset($parent_ids[$parent_slug]) ? $parent_ids[$parent_slug] : 0;
			if (!$parent) {
				$parent_page = sct_find_page_by_path($parent_slug);
				$parent      = $parent_page ? (int) $parent_page->ID : 0;
			}
			if (!$parent) {
				continue;
			}
			$parent_id = $parent;
			$path      = $parent_slug . '/' . $definition['slug'];
		}

		$existing = sct_find_page_by_path($path);
		if (!$existing && 'draft' === $definition['status'] && function_exists('sct_find_page_any_status')) {
			$existing = sct_find_page_any_status($definition['slug']);
		}
		if ($existing) {
			if (!empty($definition['parent'])) {
				$parent_ids[$definition['slug']] = (int) $existing->ID;
			} else {
				$parent_ids[$definition['slug']] = (int) $existing->ID;
			}
			if ('' !== $definition['template']) {
				$current = get_page_template_slug($existing->ID);
				if ('' === (string) $current) {
					update_post_meta($existing->ID, '_wp_page_template', $definition['template']);
				}
			}
			continue;
		}

		$page_id = wp_insert_post(
			array(
				'post_title'   => $definition['title'],
				'post_name'    => $definition['slug'],
				'post_status'  => $definition['status'],
				'post_type'    => 'page',
				'post_parent'  => $parent_id,
				'post_content' => '',
			),
			true
		);

		if (is_wp_error($page_id) || !$page_id) {
			continue;
		}

		$parent_ids[$definition['slug']] = (int) $page_id;

		if ('' !== $definition['template']) {
			update_post_meta($page_id, '_wp_page_template', $definition['template']);
		}
	}

	flush_rewrite_rules(false);
	update_option('sct_p0_pages_ready', SCT_PRODUCTION_VERSION, false);
}

function sct_maybe_ensure_p0_pages() {
	if (get_option('sct_p0_pages_ready') === SCT_PRODUCTION_VERSION) {
		return;
	}
	sct_ensure_p0_pages();
}
add_action('after_switch_theme', 'sct_ensure_p0_pages');
add_action('init', 'sct_maybe_ensure_p0_pages', 20);

function sct_reserved_route_redirects() {
	if (is_admin() || wp_doing_ajax() || (defined('REST_REQUEST') && REST_REQUEST)) {
		return;
	}

	$request = '';
	global $wp;
	if (isset($wp->request)) {
		$request = trim((string) $wp->request, '/');
	}

	if ('games' === $request || is_page('games')) {
		wp_safe_redirect(home_url('/'), 301);
		exit;
	}

	if ('our-approach' === $request || is_page('our-approach')) {
		wp_safe_redirect(home_url('/approach/'), 301);
		exit;
	}

	// Spec Privacy Policy stays unpublished / incomplete until the owner supplies copy.
	if (is_page('privacy-policy') && function_exists('sct_privacy_spec_is_public') && !sct_privacy_spec_is_public() && !current_user_can('edit_pages')) {
		global $wp_query;
		$wp_query->set_404();
		status_header(404);
		nocache_headers();
		$template = get_query_template('404');
		if ($template) {
			include $template;
			exit;
		}
	}

	// Insights is public only with at least one published post (START_HERE).
	if (is_page('insights') && !sct_has_published_insights()) {
		global $wp_query;
		$wp_query->set_404();
		status_header(404);
		nocache_headers();
		$template = get_query_template('404');
		if ($template) {
			include $template;
			exit;
		}
	}
}
add_action('template_redirect', 'sct_reserved_route_redirects');

function sct_service_template_include($template) {
	if (sct_is_service_page()) {
		$service_template = get_template_directory() . '/page-service.php';
		if (file_exists($service_template)) {
			return $service_template;
		}
	}
	return $template;
}
add_filter('template_include', 'sct_service_template_include', 20);
