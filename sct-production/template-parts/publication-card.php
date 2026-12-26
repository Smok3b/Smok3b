<?php
/**
 * Shared publication card for My Story and Insights listings.
 *
 * Expects $args['post'] as WP_Post. Optional $args['heading_tag'] (h2|h3).
 */
if (!defined('ABSPATH')) {
	exit;
}

$post = isset($args['post']) ? $args['post'] : null;
if (!$post instanceof WP_Post) {
	return;
}

$heading_tag = isset($args['heading_tag']) ? (string) $args['heading_tag'] : 'h2';
if (!in_array($heading_tag, array('h2', 'h3'), true)) {
	$heading_tag = 'h2';
}

$url      = get_permalink($post);
$category = sct_publication_category_label($post);
$summary  = sct_publication_summary($post);
$cover    = sct_publication_cover($post);
$cta      = sct_publication_cta_label($post);
$title    = get_the_title($post);
?>
<article class="sct-card sct-publication">
	<?php if ($cover) : ?>
		<a class="sct-publication-cover" href="<?php echo esc_url($url); ?>">
			<img
				src="<?php echo esc_url($cover['url']); ?>"
				alt="<?php echo esc_attr($cover['alt']); ?>"
				width="<?php echo esc_attr((string) $cover['width']); ?>"
				height="<?php echo esc_attr((string) $cover['height']); ?>"
				loading="lazy"
				decoding="async"
			>
		</a>
	<?php endif; ?>
	<div class="sct-publication-body">
		<?php if ('' !== $category) : ?>
			<p class="sct-meta"><?php echo esc_html($category); ?></p>
		<?php endif; ?>
		<<?php echo $heading_tag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- constrained to h2|h3. ?>>
			<a href="<?php echo esc_url($url); ?>"><?php echo esc_html($title); ?></a>
		</<?php echo $heading_tag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
		<?php if ('' !== $summary) : ?>
			<p><?php echo esc_html($summary); ?></p>
		<?php endif; ?>
		<a class="sct-secondary" href="<?php echo esc_url($url); ?>"><?php echo sct_cta_label_html($cta); ?></a>
	</div>
</article>
