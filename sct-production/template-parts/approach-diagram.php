<?php
/**
 * Static Approach diagram from the C Light reference. No animation.
 */
if (!defined('ABSPATH')) {
	exit;
}
?>
<svg aria-label="<?php esc_attr_e('Three interconnected pillars', 'sct-production'); ?>" class="sct-tech-diagram" viewBox="0 0 320 280" role="img">
	<g fill="none" stroke="#58779A" stroke-width="1.7" transform="translate(160 135)">
		<circle opacity=".45" r="110"></circle>
		<circle opacity=".5" r="94" stroke-dasharray="3 6"></circle>
		<path d="M0 -82L71 41H-71Z"></path>
		<path d="M0 -82V0L71 41M0 0L-71 41"></path>
		<circle cy="-82" fill="#3e5148" r="10" stroke="#a4bfa7"></circle>
		<circle cx="-71" cy="41" fill="#3e5148" r="10" stroke="#a4bfa7"></circle>
		<circle cx="71" cy="41" fill="#58779a" r="10"></circle>
		<circle fill="#253431" r="22" stroke="#d1ccb5" stroke-dasharray="128 10" stroke-width="3"></circle>
	</g>
	<g fill="#b9c9bf" font-size="10" text-anchor="middle">
		<text x="160" y="30">EXPERTISE</text>
		<text x="82" y="199">METHODOLOGY</text>
		<text x="240" y="199">TECHNOLOGY</text>
	</g>
</svg>
