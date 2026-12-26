<?php
get_header();
?>
<div class="sct-page-shell">
	<h1><?php esc_html_e('Page not found', 'sct-production'); ?></h1>
	<p><a class="sct-secondary" href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Back to home', 'sct-production'); ?></a></p>
</div>
<?php
get_footer();
