<?php
/**
 * Service hero with shared landscape. Expects $args from the service map.
 */
if (!defined('ABSPATH')) {
	exit;
}

$service = (isset($args) && is_array($args)) ? $args : sct_current_service();
if (empty($service['hero'])) {
	return;
}

$hero = $service['hero'];
?>
<section class="sct-hero sct-service-hero" id="service-hero">
	<div class="sct-hero-content">
		<p class="sct-eyebrow"><?php echo esc_html($hero['eyebrow']); ?></p>
		<h1><?php echo esc_html($hero['heading']); ?></h1>
		<p class="sct-hero-body"><?php echo esc_html($hero['description']); ?></p>
		<div class="sct-actions">
			<a class="sct-cta" href="<?php echo esc_url(home_url('/contact/')); ?>"><?php echo sct_cta_label_html($hero['primaryCTA']); ?></a>
		</div>
	</div>
</section>
