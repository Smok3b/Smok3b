<?php
/**
 * Template Name: Service
 *
 * Shared ServicePage for the four P0 game services. Content comes from the slug.
 */
if (!defined('ABSPATH')) {
	exit;
}

$service = sct_current_service();

get_header();

if (!$service) {
	echo '<div class="sct-page-shell"><h1>' . esc_html(get_the_title()) . '</h1></div>';
	get_footer();
	return;
}

get_template_part('template-parts/service-hero', null, $service);
get_template_part('template-parts/service-value', null, $service);
get_template_part('template-parts/service-engagement', null, $service);
get_template_part(
	'template-parts/closing-cta',
	null,
	array(
		'heading'     => $service['closing']['heading'],
		'description' => $service['closing']['description'],
		'cta'         => $service['closing']['primaryCTA'],
		'landscape'   => true,
		'heading_id'  => 'sct-service-closing-heading',
	)
);
get_template_part('template-parts/service-nav', null, $service);

get_footer();
