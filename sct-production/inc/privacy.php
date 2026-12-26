<?php
/**
 * Privacy Policy helpers.
 *
 * Spec URL: /privacy-policy (draft until the owner publishes approved copy).
 * Legacy MVP URL: /privacy (left published so the current footer link keeps working).
 *
 * Public spec links stay inactive until /privacy-policy is published AND contains
 * owner-supplied content. Do not invent legal text here.
 */

if (!defined('ABSPATH')) {
	exit;
}

/**
 * Spec slug from IMPLEMENT_PRIVACY_POLICY.md.
 *
 * @return string
 */
function sct_privacy_spec_slug() {
	return 'privacy-policy';
}

/**
 * Current MVP slug already live as /privacy/.
 *
 * @return string
 */
function sct_privacy_legacy_slug() {
	return 'privacy';
}

/**
 * Find a page by slug, including draft / private / pending.
 *
 * get_page_by_path() only returns published pages, which would hide the
 * unpublished spec page and could create duplicates on the next theme update.
 *
 * @param string $slug Page slug.
 * @return WP_Post|null
 */
function sct_find_page_any_status($slug) {
	$slug = sanitize_title((string) $slug);
	if ('' === $slug || !function_exists('get_posts')) {
		return null;
	}

	$pages = get_posts(
		array(
			'name'             => $slug,
			'post_type'        => 'page',
			'post_status'      => array('publish', 'draft', 'pending', 'private', 'future'),
			'posts_per_page'   => 1,
			'suppress_filters' => false,
		)
	);

	return !empty($pages[0]) && $pages[0] instanceof WP_Post ? $pages[0] : null;
}

/**
 * @return WP_Post|null
 */
function sct_privacy_spec_page() {
	return sct_find_page_any_status(sct_privacy_spec_slug());
}

/**
 * True when the page body is owner-supplied policy text, not an empty editor
 * or the theme placeholder.
 *
 * @param WP_Post|null $page Page object.
 * @return bool
 */
function sct_privacy_has_owner_document($page) {
	if (!$page instanceof WP_Post) {
		return false;
	}

	$raw = trim(wp_strip_all_tags((string) $page->post_content));
	if ('' === $raw) {
		return false;
	}

	$placeholder = trim(wp_strip_all_tags(sct_privacy_placeholder()));
	if ('' !== $placeholder && $raw === $placeholder) {
		return false;
	}

	return true;
}

/**
 * Spec document is public only after the owner publishes approved copy.
 *
 * @return bool
 */
function sct_privacy_spec_is_public() {
	$page = sct_privacy_spec_page();
	if (!$page || 'publish' !== $page->post_status) {
		return false;
	}

	return sct_privacy_has_owner_document($page);
}

/**
 * Footer / contact Privacy Policy URL.
 *
 * Until the spec document is approved and published, keep the current MVP
 * link to /privacy/ so the live footer is not broken. After activation, point
 * to /privacy-policy/.
 *
 * @return string
 */
function sct_privacy_url() {
	if (sct_privacy_spec_is_public()) {
		$page = sct_privacy_spec_page();
		if ($page) {
			$permalink = get_permalink($page);
			if (is_string($permalink) && '' !== $permalink) {
				return $permalink;
			}
		}
		return home_url('/' . sct_privacy_spec_slug() . '/');
	}

	return home_url('/' . sct_privacy_legacy_slug() . '/');
}

/**
 * Whether the current request is a Privacy Policy template page.
 *
 * @return bool
 */
function sct_is_privacy_page() {
	return is_page(sct_privacy_legacy_slug()) || is_page(sct_privacy_spec_slug());
}
