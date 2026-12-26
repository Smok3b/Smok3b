<?php
/**
 * Template Name: My Story
 *
 * Hero: approved Instagram-style collage (desktop + mobile). Stories: two newest
 * published Production Stories only. Games carousel (5 titles, auto+swipe) intact.
 */
if (!defined('ABSPATH')) {
	exit;
}

$page    = sct_my_story_page();
$collage = sct_my_story_collage();
$stories = sct_my_story_published_stories();
$games   = !empty($page['games']) && is_array($page['games']) ? $page['games'] : array();
$has_collage = '' !== $collage['desktop'];

get_header();
?>
<section class="sct-block sct-story-hero" aria-labelledby="sct-story-heading">
	<p class="sct-eyebrow"><?php echo esc_html($page['eyebrow']); ?></p>
	<h1 id="sct-story-heading"><?php echo esc_html($page['heading']); ?></h1>
	<?php if ($has_collage) : ?>
		<div class="sct-split sct-story-split">
			<div>
				<?php foreach ($page['paragraphs'] as $paragraph) : ?>
					<p><?php echo esc_html($paragraph); ?></p>
				<?php endforeach; ?>
			</div>
			<figure class="sct-story-collage">
				<picture>
					<source media="(max-width: 767px)" srcset="<?php echo esc_url($collage['mobile']); ?>">
					<img
						src="<?php echo esc_url($collage['desktop']); ?>"
						alt="<?php echo esc_attr($collage['alt']); ?>"
						width="1243"
						height="877"
						decoding="async"
					>
				</picture>
			</figure>
		</div>
	<?php else : ?>
		<div class="sct-story-copy">
			<?php foreach ($page['paragraphs'] as $paragraph) : ?>
				<p><?php echo esc_html($paragraph); ?></p>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
	<p class="sct-manifest"><?php echo esc_html($page['manifest']); ?></p>
</section>
<?php if (!empty($stories)) : ?>
	<section class="sct-block sct-story-lessons" aria-labelledby="sct-story-lessons-heading">
		<h2 id="sct-story-lessons-heading"><?php echo esc_html($page['storiesHeading']); ?></h2>
		<div class="sct-publications<?php echo 1 === count($stories) ? ' sct-publications-single' : ''; ?>">
			<?php
			foreach ($stories as $story) {
				get_template_part(
					'template-parts/publication-card',
					null,
					array(
						'post'        => $story,
						'heading_tag' => 'h3',
					)
				);
			}
			?>
		</div>
		<p class="sct-publications-more">
			<a class="sct-secondary" href="<?php echo esc_url(home_url('/insights/')); ?>"><?php echo sct_cta_label_html($page['exploreCTA']); ?></a>
		</p>
	</section>
<?php endif; ?>
<section class="sct-block sct-portfolio" id="games" aria-labelledby="sct-games-heading">
	<h2 id="sct-games-heading"><?php echo esc_html($page['gamesHeading']); ?></h2>
	<?php if (!empty($games) && is_array($games[0])) : ?>
		<div
			class="sct-portfolio-track"
			data-sct-portfolio-track
			tabindex="0"
			role="region"
			aria-roledescription="<?php esc_attr_e('carousel', 'sct-production'); ?>"
			aria-label="<?php esc_attr_e('Games I have worked on', 'sct-production'); ?>"
		>
			<?php foreach ($games as $index => $game) : ?>
				<?php
				$title      = isset($game['title']) ? (string) $game['title'] : '';
				$steam_url  = isset($game['steam_url']) ? (string) $game['steam_url'] : '';
				$competency = isset($game['competency']) ? (string) $game['competency'] : '';
				$asset      = isset($game['asset']) ? (string) $game['asset'] : '';
				$width      = !empty($game['width']) ? (int) $game['width'] : 460;
				$height     = !empty($game['height']) ? (int) $game['height'] : 215;
				$src        = '' !== $asset ? sct_production_asset_url($asset) : '';
				$link_label = sprintf(
					/* translators: %s: game title */
					__('%s on Steam', 'sct-production'),
					$title
				);
				?>
				<article class="sct-portfolio-item">
					<a
						class="sct-portfolio-cover"
						href="<?php echo esc_url($steam_url); ?>"
						target="_blank"
						rel="noopener noreferrer"
						aria-label="<?php echo esc_attr($link_label); ?>"
					>
						<?php if ('' !== $src) : ?>
							<img
								src="<?php echo esc_url($src); ?>"
								alt="<?php echo esc_attr($title); ?>"
								width="<?php echo esc_attr((string) $width); ?>"
								height="<?php echo esc_attr((string) $height); ?>"
								loading="<?php echo $index < 3 ? 'eager' : 'lazy'; ?>"
								decoding="async"
							>
						<?php endif; ?>
					</a>
					<p class="sct-portfolio-caption"><?php echo esc_html($competency); ?></p>
				</article>
			<?php endforeach; ?>
		</div>
	<?php else : ?>
		<ul class="sct-game-titles">
			<?php foreach ($games as $game) : ?>
				<li><?php echo esc_html(is_array($game) ? ($game['title'] ?? '') : $game); ?></li>
			<?php endforeach; ?>
		</ul>
	<?php endif; ?>
</section>
<section class="sct-block" aria-labelledby="sct-story-social-heading">
	<div class="sct-close sct-landscape-close">
		<h2 id="sct-story-social-heading"><?php echo esc_html($page['socialHeading']); ?></h2>
		<div class="sct-social">
			<?php foreach ($page['socials'] as $social) : ?>
				<a class="sct-secondary" href="<?php echo esc_url($social['url']); ?>" target="_blank" rel="noopener noreferrer"><?php echo sct_cta_label_html($social['label']); ?></a>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<?php
get_footer();
