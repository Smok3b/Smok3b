<?php
/**
 * Template Name: Privacy
 *
 * Owner-approved legal copy only. Until that exists, show an honest notice —
 * never invent a Privacy Policy.
 *
 * Spec layout: C Light, single column ~760px, H1 Privacy Policy, last-updated
 * date under the heading. No illustrations, animations, or sales CTAs.
 */
if (!defined('ABSPATH')) {
	exit;
}

get_header();

$owner_html   = '';
$updated_iso  = '';
$updated_text = '';

if (have_posts()) {
	the_post();
	$raw = trim((string) get_post_field('post_content', get_the_ID()));
	if ('' !== $raw && sct_privacy_has_owner_document(get_post())) {
		$owner_html = apply_filters('the_content', $raw);
	}

	$updated_iso  = (string) get_the_modified_date(DATE_W3C);
	$updated_text = (string) get_the_modified_date();
}
?>
<section class="sct-block sct-privacy" aria-labelledby="sct-privacy-heading">
	<div class="sct-privacy-doc">
		<h1 id="sct-privacy-heading"><?php esc_html_e('Privacy Policy', 'sct-production'); ?></h1>
		<?php if ('' !== $updated_text) : ?>
			<p class="sct-privacy-updated">
				<?php esc_html_e('Last updated:', 'sct-production'); ?>
				<time datetime="<?php echo esc_attr($updated_iso); ?>"><?php echo esc_html($updated_text); ?></time>
			</p>
		<?php endif; ?>
		<?php if ('' !== $owner_html) : ?>
			<div class="sct-privacy-body entry-content">
				<?php echo $owner_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- filtered via the_content. ?>
			</div>
		<?php else : ?>
			<div class="sct-privacy-body">
				<p><?php echo esc_html(sct_privacy_placeholder()); ?></p>
				<p class="sct-hint"><?php esc_html_e('Contact and other forms that collect personal data must not go live until this page contains the owner-approved policy.', 'sct-production'); ?></p>
			</div>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
