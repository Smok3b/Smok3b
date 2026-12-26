<?php
/**
 * Home hero. Shared landscape, two CTAs.
 *
 * Later ACF Free fields (front page, no Repeater):
 * sct_home_hero_eyebrow, sct_home_hero_heading, sct_home_hero_highlight,
 * sct_home_hero_description, sct_home_hero_primaryCTA, sct_home_hero_secondaryCTA.
 */
if (!defined('ABSPATH')) {
	exit;
}

$eyebrow   = sct_get_copy('home.hero.eyebrow');
$body      = sct_get_copy('home.hero.description');
$primary   = sct_get_copy('home.hero.primaryCTA');
$secondary = sct_get_copy('home.hero.secondaryCTA');
?>
<section class="sct-hero" id="home-hero">
	<div class="sct-hero-content">
		<p class="sct-eyebrow"><?php echo esc_html($eyebrow); ?></p>
		<h1><?php echo sct_hero_heading_html(); ?></h1>
		<p class="sct-hero-body"><?php echo esc_html($body); ?></p>
		<div class="sct-actions">
			<a class="sct-cta" href="<?php echo esc_url(home_url('/contact/')); ?>"><?php echo sct_cta_label_html($primary); ?></a>
			<a class="sct-secondary" href="<?php echo esc_url(home_url('/#services')); ?>"><?php echo esc_html($secondary); ?></a>
		</div>
	</div>
</section>
