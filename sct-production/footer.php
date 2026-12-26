<?php
/**
 * Footer — brand + COPY links. Privacy Policy URL stays on /privacy/ until
 * the unpublished /privacy-policy document is approved and published.
 */
if (!defined('ABSPATH')) {
	exit;
}
?>
</main>
<footer class="sct-footer">
	<span><?php echo esc_html(sct_get_copy('footer.brand')); ?></span>
	<div class="sct-footer-links">
		<a href="<?php echo esc_url(home_url('/contact/')); ?>">Contact</a>
		<a href="<?php echo esc_url(sct_privacy_url()); ?>">Privacy Policy</a>
		<a href="https://www.linkedin.com/in/bskotarek/" target="_blank" rel="noopener noreferrer">LinkedIn</a>
		<a href="https://github.com/Smok3b" target="_blank" rel="noopener noreferrer">GitHub</a>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
