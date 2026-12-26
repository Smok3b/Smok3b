<?php
/**
 * Closing contact panel. Landscape when requested (Home, four services, Approach).
 * My Story uses the same landscape class on its own closing panel.
 *
 * @var array $args
 */
if (!defined('ABSPATH')) {
	exit;
}

$args = wp_parse_args(
	isset($args) && is_array($args) ? $args : array(),
	array(
		'heading'     => sct_get_copy('home.closing.heading'),
		'description' => sct_get_copy('home.closing.description'),
		'cta'         => sct_get_copy('home.closing.primaryCTA'),
		'landscape'   => true,
		'heading_id'  => 'sct-closing-heading',
	)
);

$close_class = !empty($args['landscape']) ? 'sct-close sct-landscape-close' : 'sct-close';
?>
<section class="sct-block sct-closing" id="closing" aria-labelledby="<?php echo esc_attr($args['heading_id']); ?>">
	<div class="<?php echo esc_attr($close_class); ?>">
		<h2 id="<?php echo esc_attr($args['heading_id']); ?>"><?php echo esc_html($args['heading']); ?></h2>
		<p><?php echo esc_html($args['description']); ?></p>
		<a class="sct-cta" href="<?php echo esc_url(home_url('/contact/')); ?>"><?php echo sct_cta_label_html($args['cta']); ?></a>
	</div>
</section>
