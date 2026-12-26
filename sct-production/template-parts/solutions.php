<?php
/**
 * Home Solutions: 2×2 service cards. Anchor id=services.
 */
if (!defined('ABSPATH')) {
	exit;
}

$heading  = sct_get_copy('home.solutions.heading');
$intro    = sct_get_copy('home.solutions.intro');
$services = sct_home_solutions();
?>
<section class="sct-block" id="services" aria-labelledby="sct-services-heading">
	<h2 id="sct-services-heading"><?php echo esc_html($heading); ?></h2>
	<p class="sct-block-intro"><?php echo esc_html($intro); ?></p>
	<div class="sct-grid">
		<?php foreach ($services as $service) : ?>
			<article class="sct-card sct-service-card">
				<svg aria-hidden="true" class="sct-glyph" viewBox="0 0 32 32" width="32" height="32"><?php echo $service['glyph']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG paths. ?></svg>
				<h3><?php echo esc_html($service['title']); ?></h3>
				<p class="sct-meta"><?php echo esc_html($service['engagement']); ?></p>
				<p><?php echo esc_html($service['description']); ?></p>
				<ul>
					<?php foreach ($service['scope'] as $item) : ?>
						<li><?php echo esc_html($item); ?></li>
					<?php endforeach; ?>
				</ul>
				<a class="sct-secondary" href="<?php echo esc_url(sct_route_url($service['route'])); ?>"><?php echo sct_cta_label_html($service['link']); ?></a>
			</article>
		<?php endforeach; ?>
	</div>
</section>
