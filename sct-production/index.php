<?php
get_header();
?>
<div class="sct-page-shell">
	<?php if (have_posts()) : ?>
		<?php while (have_posts()) : the_post(); ?>
			<article <?php post_class(); ?>>
				<h1><?php the_title(); ?></h1>
				<div class="sct-page-content"><?php the_content(); ?></div>
			</article>
		<?php endwhile; ?>
	<?php else : ?>
		<h1><?php esc_html_e('Nothing found', 'sct-production'); ?></h1>
	<?php endif; ?>
</div>
<?php
get_footer();
