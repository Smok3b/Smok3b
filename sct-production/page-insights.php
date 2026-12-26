<?php
/**
 * Template Name: Insights
 *
 * Public archive of all published publications. Empty state → 404 (inc/pages.php).
 * Nav gating: Insights appears only when published content exists.
 */
if (!defined('ABSPATH')) {
	exit;
}

$page  = sct_insights_page();
$posts = sct_insights_published_posts();

get_header();
?>
<section class="sct-block sct-insights-intro" aria-labelledby="sct-insights-heading">
	<p class="sct-eyebrow"><?php echo esc_html($page['eyebrow']); ?></p>
	<h1 id="sct-insights-heading"><?php echo esc_html($page['heading']); ?></h1>
	<p><?php echo esc_html($page['description']); ?></p>
</section>
<section class="sct-block" aria-label="<?php esc_attr_e('Publications', 'sct-production'); ?>">
	<div class="sct-publications<?php echo 1 === count($posts) ? ' sct-publications-single' : ''; ?>">
		<?php
		foreach ($posts as $publication) {
			get_template_part(
				'template-parts/publication-card',
				null,
				array(
					'post'        => $publication,
					'heading_tag' => 'h2',
				)
			);
		}
		?>
	</div>
</section>
<?php
get_footer();
