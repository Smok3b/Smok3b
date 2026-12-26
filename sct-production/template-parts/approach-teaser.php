<?php
/**
 * Compact Approach teaser on Home.
 */
if (!defined('ABSPATH')) {
	exit;
}

$eyebrow = sct_get_copy('home.approach.eyebrow');
$heading = sct_get_copy('home.approach.heading');
$body    = sct_get_copy('home.approach.description');
$cta     = sct_get_copy('home.approach.secondaryCTA');
?>
<section class="sct-block" id="approach-teaser" aria-labelledby="sct-approach-teaser-heading">
	<p class="sct-eyebrow"><?php echo esc_html($eyebrow); ?></p>
	<h2 id="sct-approach-teaser-heading"><?php echo esc_html($heading); ?></h2>
	<p class="sct-block-intro"><?php echo esc_html($body); ?></p>
	<a class="sct-secondary" href="<?php echo esc_url(home_url('/approach/')); ?>"><?php echo sct_cta_label_html($cta); ?></a>
</section>
