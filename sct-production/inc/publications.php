<?php
/**
 * Publications (Insights / My Story): categories, queries, cards, article helpers,
 * /insights/{slug} permalinks, idempotent Timberborn draft seed.
 *
 * Manual “featured on My Story” flags are ignored for display. Legacy ACF
 * relationship data may remain but does not affect listings.
 */

if (!defined('ABSPATH')) {
	exit;
}

/** @var string Option key for seed version / idempotency. */
define('SCT_PUBLICATIONS_SEED_OPTION', 'sct_publications_seed_v1');

/**
 * Category definitions (name => slug).
 *
 * @return array<string, string>
 */
function sct_publication_categories() {
	return array(
		'Production Stories' => 'production-stories',
		'Production Notes'   => 'production-notes',
		'Experiments'        => 'experiments',
	);
}

/**
 * Singular uppercase card labels.
 *
 * @return array<string, string>
 */
function sct_publication_category_singulars() {
	return array(
		'production-stories' => 'Production Story',
		'production-notes'   => 'Production Note',
		'experiments'        => 'Experiment',
	);
}

/**
 * Ensure the three publication categories exist (idempotent).
 */
function sct_ensure_publication_categories() {
	if (!function_exists('wp_insert_term') || !function_exists('term_exists')) {
		return;
	}

	foreach (sct_publication_categories() as $name => $slug) {
		$existing = term_exists($slug, 'category');
		if ($existing) {
			continue;
		}
		wp_insert_term(
			$name,
			'category',
			array(
				'slug' => $slug,
			)
		);
	}
}

/**
 * Transient key for a listing cache.
 *
 * @param string $bucket my-story|insights
 */
function sct_publications_cache_key($bucket) {
	return 'sct_pub_' . sanitize_key($bucket);
}

/**
 * Drop listing transients when a post changes in a way that affects cards.
 *
 * @param int $post_id Post ID.
 */
function sct_invalidate_publication_caches($post_id) {
	if (wp_is_post_revision($post_id) || 'post' !== get_post_type($post_id)) {
		return;
	}
	delete_transient(sct_publications_cache_key('my-story'));
	delete_transient(sct_publications_cache_key('insights'));
}
add_action('save_post_post', 'sct_invalidate_publication_caches');
add_action('deleted_post', 'sct_invalidate_publication_caches');
add_action('transition_post_status', function ($new, $old, $post) {
	if ($post instanceof WP_Post && 'post' === $post->post_type) {
		sct_invalidate_publication_caches($post->ID);
	}
}, 10, 3);

/**
 * Shared query args for public publications only.
 *
 * @param array<string, mixed> $extra Extra WP_Query args.
 * @return array<string, mixed>
 */
function sct_public_publication_query_args($extra = array()) {
	$args = array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'has_password'        => false,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
		'orderby'             => array(
			'date' => 'DESC',
			'ID'   => 'DESC',
		),
	);
	return array_merge($args, $extra);
}

/**
 * Two newest published Production Stories for My Story.
 * Hides the section when empty. Notes/Experiments never qualify.
 *
 * @return WP_Post[]
 */
function sct_my_story_published_stories() {
	if (!function_exists('get_posts')) {
		return array();
	}

	$cache_key = sct_publications_cache_key('my-story');
	$cached    = get_transient($cache_key);
	if (is_array($cached)) {
		$posts = array();
		foreach ($cached as $id) {
			$post = get_post((int) $id);
			if ($post instanceof WP_Post && 'publish' === $post->post_status && !post_password_required($post)) {
				$posts[] = $post;
			}
		}
		return $posts;
	}

	$term = get_term_by('slug', 'production-stories', 'category');
	if (!$term || is_wp_error($term)) {
		set_transient($cache_key, array(), HOUR_IN_SECONDS);
		return array();
	}

	$posts = get_posts(
		sct_public_publication_query_args(
			array(
				'posts_per_page' => 2,
				'cat'            => (int) $term->term_id,
			)
		)
	);

	if (!is_array($posts)) {
		$posts = array();
	}

	set_transient(
		$cache_key,
		array_map(
			static function ($post) {
				return (int) $post->ID;
			},
			$posts
		),
		HOUR_IN_SECONDS
	);

	return $posts;
}

/**
 * All public published articles for Insights (all categories).
 *
 * @return WP_Post[]
 */
function sct_insights_published_posts() {
	if (!function_exists('get_posts')) {
		return array();
	}

	$cache_key = sct_publications_cache_key('insights');
	$cached    = get_transient($cache_key);
	if (is_array($cached)) {
		$posts = array();
		foreach ($cached as $id) {
			$post = get_post((int) $id);
			if ($post instanceof WP_Post && 'publish' === $post->post_status && !post_password_required($post)) {
				$posts[] = $post;
			}
		}
		return $posts;
	}

	$posts = get_posts(
		sct_public_publication_query_args(
			array(
				'posts_per_page' => -1,
			)
		)
	);

	if (!is_array($posts)) {
		$posts = array();
	}

	set_transient(
		$cache_key,
		array_map(
			static function ($post) {
				return (int) $post->ID;
			},
			$posts
		),
		HOUR_IN_SECONDS
	);

	return $posts;
}

/**
 * Singular category label for a publication card.
 *
 * @param int|WP_Post $post Post.
 */
function sct_publication_category_label($post) {
	$post = get_post($post);
	if (!$post) {
		return '';
	}

	$cats = get_the_category($post->ID);
	if (empty($cats)) {
		return '';
	}

	$singulars = sct_publication_category_singulars();
	$slug      = $cats[0]->slug;
	if (isset($singulars[$slug])) {
		return $singulars[$slug];
	}

	$name = $cats[0]->name;
	if ('s' === strtolower(substr($name, -1))) {
		return substr($name, 0, -1);
	}
	return $name;
}

/**
 * Card / SEO summary: excerpt, then meta, then trimmed content.
 *
 * @param int|WP_Post $post Post.
 */
function sct_publication_summary($post) {
	$post = get_post($post);
	if (!$post) {
		return '';
	}

	$excerpt = get_the_excerpt($post);
	if (is_string($excerpt) && '' !== trim($excerpt)) {
		return trim(wp_strip_all_tags($excerpt));
	}

	$meta = get_post_meta($post->ID, '_sct_summary', true);
	if (is_string($meta) && '' !== trim($meta)) {
		return trim($meta);
	}

	return trim(wp_strip_all_tags(wp_trim_words($post->post_content, 36)));
}

/**
 * Cover image data for a publication.
 *
 * @param int|WP_Post $post Post.
 * @return array{url:string,width:int,height:int,alt:string}|null
 */
function sct_publication_cover($post) {
	$post = get_post($post);
	if (!$post) {
		return null;
	}

	$thumb_id = get_post_thumbnail_id($post);
	if ($thumb_id) {
		$src = wp_get_attachment_image_src($thumb_id, 'large');
		if (is_array($src) && !empty($src[0])) {
			$alt = get_post_meta($thumb_id, '_wp_attachment_image_alt', true);
			return array(
				'url'    => (string) $src[0],
				'width'  => !empty($src[1]) ? (int) $src[1] : 920,
				'height' => !empty($src[2]) ? (int) $src[2] : 430,
				'alt'    => is_string($alt) && '' !== $alt ? $alt : get_the_title($post),
			);
		}
	}

	$theme_path = get_post_meta($post->ID, '_sct_cover_theme_path', true);
	if (is_string($theme_path) && '' !== $theme_path) {
		$abs = get_template_directory() . '/' . ltrim($theme_path, '/');
		if (file_exists($abs)) {
			$width  = 920;
			$height = 430;
			$size   = @getimagesize($abs);
			if (is_array($size)) {
				$width  = (int) $size[0];
				$height = (int) $size[1];
			}
			return array(
				'url'    => sct_production_asset_url($theme_path),
				'width'  => $width,
				'height' => $height,
				'alt'    => get_the_title($post),
			);
		}
	}

	return null;
}

/**
 * Optional takeaway / manifesto line.
 *
 * @param int|WP_Post $post Post.
 */
function sct_publication_takeaway($post) {
	$post = get_post($post);
	if (!$post) {
		return '';
	}
	$value = get_post_meta($post->ID, '_sct_takeaway', true);
	return is_string($value) ? trim($value) : '';
}

/**
 * Optional external URL meta (repository / video / demo).
 *
 * @param int|WP_Post $post Post.
 * @param string      $key  repository|video|demo
 */
function sct_publication_optional_url($post, $key) {
	$post = get_post($post);
	if (!$post) {
		return '';
	}
	$map = array(
		'repository' => '_sct_repository_url',
		'video'      => '_sct_video_url',
		'demo'       => '_sct_demo_url',
	);
	if (!isset($map[$key])) {
		return '';
	}
	$url = get_post_meta($post->ID, $map[$key], true);
	if (!is_string($url) || '' === trim($url)) {
		return '';
	}
	$url = esc_url_raw(trim($url));
	return $url ? $url : '';
}

/**
 * CTA label for a card (Experiments use Explore project).
 *
 * @param int|WP_Post $post Post.
 */
function sct_publication_cta_label($post) {
	$page = sct_insights_page();
	$label = sct_publication_category_label($post);
	if ('Experiment' === $label) {
		return $page['experimentCTA'];
	}
	return $page['storyCTA'];
}

/**
 * Desktop / mobile collage URLs for My Story Hero.
 * Theme assets are the approved default; ACF may override desktop.
 *
 * @return array{desktop:string,mobile:string,alt:string}
 */
function sct_my_story_collage() {
	$desktop = sct_production_asset_url('assets/images/my-story-collage.webp');
	$mobile  = sct_production_asset_url('assets/images/my-story-collage-mobile.webp');
	$alt     = 'Personal photo collage from game production work';

	if (function_exists('get_field')) {
		$image = get_field('sct_my_story_collage', get_queried_object_id());
		if (is_array($image) && !empty($image['url'])) {
			$desktop = (string) $image['url'];
			if (!empty($image['alt'])) {
				$alt = (string) $image['alt'];
			}
		} elseif (is_numeric($image)) {
			$url = wp_get_attachment_image_url((int) $image, 'large');
			if ($url) {
				$desktop = $url;
			}
		} elseif (is_string($image) && '' !== trim($image)) {
			$desktop = $image;
		}
	}

	return array(
		'desktop' => $desktop,
		'mobile'  => $mobile,
		'alt'     => $alt,
	);
}

/**
 * @deprecated Prefer sct_my_story_collage() for picture sources.
 */
function sct_my_story_collage_url() {
	$collage = sct_my_story_collage();
	return $collage['desktop'];
}

/**
 * Rewrite posts under /insights/{slug}/ without colliding with the Insights page.
 */
function sct_register_insights_permalinks() {
	add_rewrite_rule(
		'^insights/([^/]+)/?$',
		'index.php?name=$matches[1]',
		'top'
	);
}
add_action('init', 'sct_register_insights_permalinks', 11);

/**
 * Canonical post permalink: /insights/{slug}/
 *
 * @param string  $permalink Default permalink.
 * @param WP_Post $post      Post object.
 */
function sct_insights_post_link($permalink, $post) {
	if (!$post instanceof WP_Post || 'post' !== $post->post_type) {
		return $permalink;
	}
	if ('' === $post->post_name) {
		return $permalink;
	}
	return home_url(user_trailingslashit('insights/' . $post->post_name));
}
add_filter('post_link', 'sct_insights_post_link', 10, 2);
add_filter('post_type_link', 'sct_insights_post_link', 10, 2);

/**
 * Keep Insights page at /insights/ when a post rewrite also matches.
 *
 * @param WP_Query $query Main query.
 */
function sct_prefer_insights_page_on_archive_path($query) {
	if (is_admin() || !$query->is_main_query()) {
		return;
	}
	$request = '';
	global $wp;
	if (isset($wp->request)) {
		$request = trim((string) $wp->request, '/');
	}
	if ('insights' !== $request) {
		return;
	}
	$page = sct_find_page_by_path('insights');
	if ($page) {
		$query->set('page_id', (int) $page->ID);
		$query->set('name', '');
		$query->is_page     = true;
		$query->is_singular = true;
		$query->is_single   = false;
		$query->is_home     = false;
	}
}
add_action('pre_get_posts', 'sct_prefer_insights_page_on_archive_path');

/**
 * Convert approved timberborn.md into HTML body + takeaway.
 *
 * @return array{content:string,takeaway:string}
 */
function sct_timberborn_seed_from_markdown() {
	$path = get_template_directory() . '/content/timberborn.md';
	if (!file_exists($path)) {
		return array(
			'content'  => '',
			'takeaway' => 'Shipping a game is about much more than finishing its development.',
		);
	}

	$raw       = (string) file_get_contents($path);
	$takeaway  = 'Shipping a game is about much more than finishing its development.';
	$lines     = preg_split("/\r\n|\n|\r/", $raw);
	$html      = array();
	$paragraph = array();

	$flush_paragraph = static function () use (&$paragraph, &$html) {
		if (empty($paragraph)) {
			return;
		}
		$text = trim(implode(' ', $paragraph));
		$paragraph = array();
		if ('' === $text) {
			return;
		}
		// Bold-only lines become <p><strong>…
		if (preg_match('/^\*\*(.+)\*\*$/', $text, $m)) {
			$html[] = '<p><strong>' . esc_html($m[1]) . '</strong></p>';
			return;
		}
		$text = preg_replace('/\*\*(.+?)\*\*/', '<strong>$1</strong>', $text);
		$html[] = '<p>' . $text . '</p>';
	};

	foreach ($lines as $line) {
		$trim = trim($line);
		if ('' === $trim) {
			$flush_paragraph();
			continue;
		}
		if (preg_match('/^\*\*(.+)\*\*$/', $trim, $m) && false !== stripos($m[1], 'Shipping a game is about much more')) {
			$flush_paragraph();
			$takeaway = $m[1];
			continue;
		}
		if (0 === strpos($trim, '## ')) {
			$flush_paragraph();
			$html[] = '<h2>' . esc_html(substr($trim, 3)) . '</h2>';
			continue;
		}
		$paragraph[] = $trim;
	}
	$flush_paragraph();

	return array(
		'content'  => implode("\n\n", $html),
		'takeaway' => $takeaway,
	);
}

/**
 * Find an existing Timberborn publication by slug or known title (no duplicates).
 *
 * @return WP_Post|null
 */
function sct_find_timberborn_publication() {
	$by_slug = get_page_by_path('timberborn', OBJECT, 'post');
	if ($by_slug instanceof WP_Post) {
		return $by_slug;
	}

	$matches = get_posts(
		array(
			'post_type'      => 'post',
			'post_status'    => array('publish', 'draft', 'pending', 'future', 'private'),
			'name'           => 'timberborn',
			'posts_per_page' => 1,
		)
	);
	if (!empty($matches[0]) && $matches[0] instanceof WP_Post) {
		return $matches[0];
	}

	$title = "Shipping a game that's already out there.";
	$by_title = get_posts(
		array(
			'post_type'      => 'post',
			'post_status'    => array('publish', 'draft', 'pending', 'future', 'private'),
			'title'          => $title,
			'posts_per_page' => 1,
		)
	);
	if (!empty($by_title[0]) && $by_title[0] instanceof WP_Post) {
		return $by_title[0];
	}

	// Fallback: scan for exact title (WP_Query 'title' is WP 4.4+ but not always exact).
	$all = get_posts(
		array(
			'post_type'      => 'post',
			'post_status'    => array('publish', 'draft', 'pending', 'future', 'private'),
			'posts_per_page' => 50,
			's'              => 'Shipping a game',
		)
	);
	foreach ($all as $candidate) {
		if ($candidate instanceof WP_Post && $candidate->post_title === $title) {
			return $candidate;
		}
	}

	return null;
}

/**
 * Attach the local Timberborn portfolio cover as featured image when possible.
 * Falls back to theme-path meta (rights still required before publish).
 *
 * @param int $post_id Post ID.
 */
function sct_attach_timberborn_cover($post_id) {
	$relative = 'assets/images/portfolio/timberborn.webp';
	$abs      = get_template_directory() . '/' . $relative;
	if (!file_exists($abs)) {
		return;
	}

	update_post_meta($post_id, '_sct_cover_theme_path', $relative);

	if (has_post_thumbnail($post_id)) {
		return;
	}

	if (!function_exists('media_handle_sideload')) {
		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/media.php';
		require_once ABSPATH . 'wp-admin/includes/image.php';
	}

	$tmp = wp_tempnam($abs);
	if (!$tmp || !@copy($abs, $tmp)) {
		return;
	}

	$file_array = array(
		'name'     => 'timberborn-cover.webp',
		'tmp_name' => $tmp,
	);

	$attachment_id = media_handle_sideload(
		$file_array,
		$post_id,
		'Timberborn Steam header capsule (local portfolio copy — confirm rights before publish)'
	);

	if (is_wp_error($attachment_id)) {
		@unlink($tmp);
		return;
	}

	set_post_thumbnail($post_id, (int) $attachment_id);
	update_post_meta(
		(int) $attachment_id,
		'_wp_attachment_image_alt',
		'Timberborn — official Steam header capsule'
	);
}

/**
 * Idempotent seed: create or refresh approved Timberborn draft content.
 * Never auto-publishes. Does not invent a publication date. Does not duplicate.
 */
function sct_seed_timberborn_draft() {
	if (!function_exists('wp_insert_post')) {
		return;
	}

	sct_ensure_publication_categories();

	$seeded = sct_timberborn_seed_from_markdown();
	$title  = "Shipping a game that's already out there.";
	$summary = 'What does preparing for a full release look like when your game already has an established community?';
	$existing = sct_find_timberborn_publication();

	$postarr = array(
		'post_title'   => $title,
		'post_name'    => 'timberborn',
		'post_excerpt' => $summary,
		'post_content' => $seeded['content'],
		'post_type'    => 'post',
		'post_status'  => 'draft',
	);

	if ($existing) {
		// Do not silently alter a live published article; only refresh draft/pending content.
		if ('publish' === $existing->post_status) {
			update_option(SCT_PUBLICATIONS_SEED_OPTION, SCT_PRODUCTION_VERSION, false);
			return;
		}
		$postarr['ID']          = (int) $existing->ID;
		$postarr['post_status'] = $existing->post_status;
		// Keep existing date; never invent a publish date.
		unset($postarr['post_date'], $postarr['post_date_gmt']);
		$post_id = wp_update_post($postarr, true);
	} else {
		$post_id = wp_insert_post($postarr, true);
	}

	if (is_wp_error($post_id) || !$post_id) {
		return;
	}

	$term = get_term_by('slug', 'production-stories', 'category');
	if ($term && !is_wp_error($term)) {
		wp_set_post_categories((int) $post_id, array((int) $term->term_id));
	}

	update_post_meta((int) $post_id, '_sct_summary', $summary);
	update_post_meta((int) $post_id, '_sct_industry', 'Games');
	update_post_meta((int) $post_id, '_sct_takeaway', $seeded['takeaway']);
	update_post_meta((int) $post_id, '_sct_seed_slug', 'timberborn');

	sct_attach_timberborn_cover((int) $post_id);
	sct_invalidate_publication_caches((int) $post_id);

	update_option(SCT_PUBLICATIONS_SEED_OPTION, SCT_PRODUCTION_VERSION, false);
}

/**
 * Run seed after theme switch / version bump (alongside P0 pages).
 */
function sct_maybe_seed_publications() {
	if (get_option(SCT_PUBLICATIONS_SEED_OPTION) === SCT_PRODUCTION_VERSION) {
		return;
	}
	sct_seed_timberborn_draft();
}
add_action('after_switch_theme', 'sct_seed_timberborn_draft', 30);
add_action('init', 'sct_maybe_seed_publications', 30);

/**
 * Document document title for single publications.
 *
 * @param array<string, string> $parts Title parts.
 * @return array<string, string>
 */
function sct_publication_document_title($parts) {
	if (is_singular('post')) {
		$summary = sct_publication_summary(get_queried_object());
		if ('' !== $summary) {
			$parts['title'] = get_the_title();
		}
	}
	return $parts;
}
add_filter('document_title_parts', 'sct_publication_document_title');

/**
 * Meta description for single publications.
 */
function sct_publication_meta_description() {
	if (!is_singular('post')) {
		return;
	}
	$summary = sct_publication_summary(get_queried_object());
	if ('' === $summary) {
		return;
	}
	echo '<meta name="description" content="' . esc_attr($summary) . '">' . "\n";

	$cover = sct_publication_cover(get_queried_object());
	if ($cover) {
		echo '<meta property="og:image" content="' . esc_url($cover['url']) . '">' . "\n";
	}
	echo '<meta property="og:title" content="' . esc_attr(get_the_title()) . '">' . "\n";
	echo '<meta property="og:description" content="' . esc_attr($summary) . '">' . "\n";
}
add_action('wp_head', 'sct_publication_meta_description', 5);
