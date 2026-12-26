<?php
/**
 * Service value: heading and manifest left, four action lines right.
 */
if (!defined('ABSPATH')) {
	exit;
}

$service = (isset($args) && is_array($args)) ? $args : sct_current_service();
if (empty($service['value'])) {
	return;
}

$value = $service['value'];
?>
<section class="sct-block sct-split" aria-labelledby="sct-service-value-heading">
	<div>
		<h2 id="sct-service-value-heading"><?php echo esc_html($value['heading']); ?></h2>
		<p class="sct-manifest"><?php echo esc_html($value['manifest']); ?></p>
	</div>
	<div>
		<?php foreach ($value['actions'] as $action) : ?>
			<div class="sct-action"><?php echo esc_html($action); ?></div>
		<?php endforeach; ?>
	</div>
</section>
