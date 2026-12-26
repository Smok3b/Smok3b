<?php
/**
 * Previous / next service links. First and last point at home services.
 */
if (!defined('ABSPATH')) {
	exit;
}

$service = (isset($args) && is_array($args)) ? $args : sct_current_service();
if (empty($service['navigation']) || 2 !== count($service['navigation'])) {
	return;
}

$prev = $service['navigation'][0];
$next = $service['navigation'][1];
?>
<nav class="sct-block sct-prevnext" aria-label="<?php esc_attr_e('Service navigation', 'sct-production'); ?>">
	<a class="sct-secondary" href="<?php echo esc_url(sct_route_url($prev['route'])); ?>"><?php echo sct_service_nav_label_html($prev['label']); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?></a>
	<a class="sct-secondary" href="<?php echo esc_url(sct_route_url($next['route'])); ?>"><?php echo sct_service_nav_label_html($next['label']); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?></a>
</nav>
