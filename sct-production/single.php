<?php
/**
 * Single publication (Insights article) at /insights/{slug}/.
 */
if (!defined('ABSPATH')) {
	exit;
}

$page     = sct_insights_page();
$category = sct_publication_category_label(get_post());
$summary  = sct_publication_summary(get_post());
$cover    = sct_publication_cover(get_post());
$takeaway = sct_publication_takeaway(get_post());
$repo     = sct_publication_optional_url(get_post(), 'repository');
$video    = sct_publication_optional_url(get_post(), 'video');
$demo     = sct_publication_optional_url(get_post(), 'demo');

get_header();
?>
<?php while (have_posts()) : ?>
	<?php the_post(); ?>
	<article <?php post_class('sct-block sct-article'); ?>>
		<p class="sct-article-back">
			<a class="sct-secondary" href="<?php echo esc_url(home_url('/insights/')); ?>"><?php echo sct_cta_label_html($page['articleBack']); ?></a>
		</p>
		<?php if ('' !== $category) : ?>
			<p class="sct-meta"><?php echo esc_html($category); ?></p>
		<?php endif; ?>
		<h1><?php the_title(); ?></h1>
		<?php if ('' !== $summary) : ?>
			<p class="sct-article-summary"><?php echo esc_html($summary); ?></p>
		<?php endif; ?>
		<?php if ($cover) : ?>
			<figure class="sct-article-cover">
				<img
					src="<?php echo esc_url($cover['url']); ?>"
					alt="<?php echo esc_attr($cover['alt']); ?>"
					width="<?php echo esc_attr((string) $cover['width']); ?>"
					height="<?php echo esc_attr((string) $cover['height']); ?>"
					decoding="async"
				>
			</figure>
		<?php endif; ?>
		<div class="sct-article-body">
			<?php the_content(); ?>
		</div>
		<?php if ('' !== $takeaway) : ?>
			<p class="sct-article-takeaway"><?php echo esc_html($takeaway); ?></p>
		<?php endif; ?>
		<?php if ($repo || $video || $demo) : ?>
			<ul class="sct-article-links">
				<?php if ($repo) : ?>
					<li><a class="sct-secondary" href="<?php echo esc_url($repo); ?>" target="_blank" rel="noopener noreferrer"><?php echo sct_cta_label_html('Repository ↗'); ?></a></li>
				<?php endif; ?>
				<?php if ($video) : ?>
					<li><a class="sct-secondary" href="<?php echo esc_url($video); ?>" target="_blank" rel="noopener noreferrer"><?php echo sct_cta_label_html('Video ↗'); ?></a></li>
				<?php endif; ?>
				<?php if ($demo) : ?>
					<li><a class="sct-secondary" href="<?php echo esc_url($demo); ?>" target="_blank" rel="noopener noreferrer"><?php echo sct_cta_label_html('Demo ↗'); ?></a></li>
				<?php endif; ?>
			</ul>
		<?php endif; ?>
	</article>
<?php endwhile; ?>
<?php
get_footer();
