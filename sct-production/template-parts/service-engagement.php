<?php
/**
 * Engagement models. One model uses a single column; no empty second card.
 */
if (!defined('ABSPATH')) {
	exit;
}

$service = (isset($args) && is_array($args)) ? $args : sct_current_service();
if (empty($service['engagement']['models'])) {
	return;
}

$engagement = $service['engagement'];
$models     = $engagement['models'];
$grid_class = 1 === count($models) ? 'sct-grid sct-grid-single' : 'sct-grid';
?>
<section class="sct-block" aria-labelledby="sct-service-engagement-heading">
	<h2 id="sct-service-engagement-heading"><?php echo esc_html($engagement['heading']); ?></h2>
	<div class="<?php echo esc_attr($grid_class); ?>">
		<?php foreach ($models as $model) : ?>
			<article class="sct-card sct-model">
				<p class="sct-meta"><?php echo esc_html($model['label']); ?></p>
				<h3><?php echo esc_html($model['title']); ?></h3>
				<p><?php echo esc_html($model['description']); ?></p>
			</article>
		<?php endforeach; ?>
	</div>
</section>
