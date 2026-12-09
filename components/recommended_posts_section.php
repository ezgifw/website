<?php

$title = get_sub_field('title');
$sub_title = get_sub_field('sub_title');

// Get selected posts from Relationship field
$posts = get_sub_field('recommended_posts') ?: [];

// Optional limit (keep if needed)
$posts = array_slice($posts, 0, 4);
?>

<?php if (!empty($posts)) : ?>
<div class="recent-posts" data-component="recent-posts">
	<div class="recent-posts__head recommended_posts_title_iw">
		<?php if ( !empty( $title ) ) { ?>
		<h3><?php echo $title; ?></h3>
		<?php } ?>
		<?php if ( !empty( $sub_title ) ) { ?>
		<h4><?php echo $sub_title; ?></h4>
		<?php } ?>
	</div>

	<div class="recent-posts-slider">
		<?php foreach ($posts as $post):
			setup_postdata($post);

			$post_type = get_post_type($post->ID);
			$category  = ($post_type === 'post') ? get_the_category($post->ID) : [];
			// 1. Try ACF thumbnail field
			$thumb = get_field('thumbnail', $post->ID);

			// 2. Fallback to featured image
			if (empty($thumb)) {
				$thumb_id = get_post_thumbnail_id($post->ID);
				if ($thumb_id) {
					$thumb = [
						'sizes' => [
							'post_thumbnail' => wp_get_attachment_image_url($thumb_id, 'post_thumbnail')
						],
						'alt' => get_post_meta($thumb_id, '_wp_attachment_image_alt', true)
					];
				}
			}

			// 3. Final fallback: your no-image.jpg
			if (empty($thumb)) {
				$thumb = [
					'sizes' => [
						'post_thumbnail' => 'https://frameworkhomeownership.org/wp-content/uploads/2026/01/no-image.jpg'
					],
					'alt' => get_the_title($post->ID)
				];
			}

		?>
		<div class="recent-post-slide">
			<div class="recent-post-slide__outer">
				<div class="recent-post-slide__inner d-flex flex-column">
					<a href="<?= get_the_permalink($post->ID); ?>">
						<img 
							src="<?= esc_url($thumb['sizes']['post_thumbnail']); ?>" 
							alt="<?= esc_attr($thumb['alt']); ?>" 
							class="recent-post-slide__img"
						>
					</a>

					<div class="recent-post-slide__text d-flex flex-column flex-fill">

						<?php if (!empty($category[0])): ?>
							<h6 class="link demo">
								<a href="<?= get_category_link($category[0]->term_id); ?>">
									<?= esc_html($category[0]->name); ?>
								</a>
							</h6>
						<?php elseif ($post_type !== 'post'): ?>
							
							<h6 class="link page">
									<a href="<?= get_category_link($category[0]->term_id); ?>">
										<?= esc_html(ucfirst(str_replace('_', ' ', $post_type))); ?>
									</a>
							</h6>
							 
						<?php endif; ?>

						<h4 class="recent-post-slide__name bold flex-fill">
							<a href="<?= get_permalink($post->ID); ?>">
								<?= esc_html(get_the_title($post->ID)); ?>
							</a>
						</h4>

						<?php if ($post_type == 'post'): ?>
							<h6 class="dates">
								<?= get_the_date('M j Y', $post->ID); ?>
							</h6>
						<?php endif; ?>

					</div>
				</div>
			</div>
		</div>
		<?php endforeach; ?>

		<?php wp_reset_postdata(); ?>
	</div>
</div>
<?php endif; ?>
