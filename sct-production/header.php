<?php
/**
 * Site header: skip link, logo, primary nav. No header CTA.
 */
if (!defined('ABSPATH')) {
	exit;
}
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo('charset'); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="sct-skip" href="#content"><?php esc_html_e('Skip to content', 'sct-production'); ?></a>
<header class="sct-header">
	<nav class="sct-nav" aria-label="<?php esc_attr_e('Main navigation', 'sct-production'); ?>">
		<a class="sct-logo-link" href="<?php echo esc_url(home_url('/')); ?>" aria-label="<?php esc_attr_e('SCT home', 'sct-production'); ?>">
			<img class="sct-logo" src="<?php echo esc_url(sct_logo_url()); ?>" alt="SCT Production" width="78">
		</a>
		<?php
		$menu_html = '';
		if (sct_primary_menu_has_items()) {
			$menu_html = wp_nav_menu(array(
				'theme_location' => 'primary',
				'container'      => false,
				'menu_class'     => 'sct-navlinks',
				'fallback_cb'    => false,
				'depth'          => 1,
				'echo'           => false,
			));
		}
		if (is_string($menu_html) && false !== strpos($menu_html, '<a ')) {
			echo $menu_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_nav_menu output.
		} else {
			sct_primary_menu_fallback();
		}
		?>
	</nav>
</header>
<main id="content" class="sct-main">
