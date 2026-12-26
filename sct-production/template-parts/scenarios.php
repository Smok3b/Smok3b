<?php
/**
 * Home Customer Context: six clickable scenarios, detail panel, no extra CTA.
 */
if (!defined('ABSPATH')) {
	exit;
}

$heading   = sct_get_copy('home.customerContext.heading');
$intro     = sct_get_copy('home.customerContext.intro');
$closing   = sct_get_copy('home.customerContext.closing');
$scenarios = sct_home_scenarios();
$first     = $scenarios[0];
?>
<section class="sct-block" id="scenarios" aria-labelledby="sct-scenarios-heading">
	<h2 id="sct-scenarios-heading"><?php echo esc_html($heading); ?></h2>
	<p class="sct-block-intro"><?php echo esc_html($intro); ?></p>
	<div class="sct-scenarios">
		<div class="sct-scenario-track" role="group" aria-label="<?php esc_attr_e('Customer scenarios', 'sct-production'); ?>">
			<?php foreach ($scenarios as $index => $scenario) : ?>
				<button
					type="button"
					class="sct-scenario"
					data-index="<?php echo esc_attr((string) $index); ?>"
					data-title="<?php echo esc_attr($scenario['title']); ?>"
					data-description="<?php echo esc_attr($scenario['description']); ?>"
					data-question="<?php echo esc_attr($scenario['question']); ?>"
					aria-pressed="<?php echo 0 === $index ? 'true' : 'false'; ?>"
				><?php echo esc_html($scenario['title']); ?></button>
			<?php endforeach; ?>
		</div>
		<article class="sct-card sct-scenario-detail" aria-live="polite">
			<h3 id="sct-sc-title"><?php echo esc_html($first['title']); ?></h3>
			<p id="sct-sc-desc"><?php echo esc_html($first['description']); ?></p>
			<strong id="sct-sc-question" class="sct-scenario-question"><?php echo esc_html($first['question']); ?></strong>
		</article>
	</div>
	<noscript>
		<div class="sct-scenario-static">
			<?php foreach ($scenarios as $scenario) : ?>
				<article>
					<h3><?php echo esc_html($scenario['title']); ?></h3>
					<p><?php echo esc_html($scenario['description']); ?></p>
					<strong class="sct-scenario-question"><?php echo esc_html($scenario['question']); ?></strong>
				</article>
			<?php endforeach; ?>
		</div>
	</noscript>
	<p class="sct-scenario-close"><?php echo esc_html($closing); ?></p>
</section>
