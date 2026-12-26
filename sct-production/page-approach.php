<?php
/**
 * Template Name: Approach
 *
 * Approach page: stacked heading, static diagram, pillars, technology examples,
 * closing CTA with the same landscape background as the homepage.
 */
if (!defined('ABSPATH')) {
	exit;
}

$page = sct_approach_page();

get_header();
?>
<section class="sct-block sct-approach-hero" id="approach" aria-labelledby="sct-approach-heading">
	<div class="sct-split">
		<div>
			<p class="sct-eyebrow"><?php echo esc_html($page['eyebrow']); ?></p>
			<h1 id="sct-approach-heading">
				<?php echo esc_html($page['headingLines'][0]); ?><br>
				<?php echo esc_html($page['headingLines'][1]); ?><br>
				<span class="sct-approach-tech"><?php echo esc_html($page['headingLines'][2]); ?></span>
			</h1>
			<p class="sct-manifest"><?php echo esc_html($page['manifest']); ?></p>
		</div>
		<?php get_template_part('template-parts/approach-diagram'); ?>
	</div>
</section>
<section class="sct-block" aria-labelledby="sct-pillars-heading">
	<h2 id="sct-pillars-heading"><?php echo esc_html($page['pillarsHeading']); ?></h2>
	<?php foreach ($page['pillars'] as $pillar) : ?>
		<div class="sct-pillar sct-split">
			<h3><?php echo esc_html($pillar['title']); ?></h3>
			<div>
				<strong><?php echo esc_html($pillar['lead']); ?></strong>
				<p><?php echo esc_html($pillar['description']); ?></p>
			</div>
		</div>
	<?php endforeach; ?>
</section>
<section class="sct-block" aria-labelledby="sct-automation-heading">
	<p class="sct-eyebrow"><?php echo esc_html($page['automation']['eyebrow']); ?></p>
	<h2 id="sct-automation-heading"><?php echo esc_html($page['automation']['heading']); ?></h2>
	<p class="sct-block-intro"><?php echo esc_html($page['automation']['description']); ?></p>
	<div class="sct-grid">
		<?php foreach ($page['automation']['examples'] as $example) : ?>
			<div class="sct-card sct-example"><?php echo esc_html($example); ?></div>
		<?php endforeach; ?>
	</div>
</section>
<?php
get_template_part(
	'template-parts/closing-cta',
	null,
	array(
		'heading'     => $page['closing']['heading'],
		'description' => $page['closing']['description'],
		'cta'         => $page['closing']['primaryCTA'],
		'landscape'   => true,
		'heading_id'  => 'sct-approach-closing-heading',
	)
);
get_footer();
