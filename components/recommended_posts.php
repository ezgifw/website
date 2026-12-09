<?php
$title = get_sub_field('title');
$description = get_sub_field('description');
$posts = get_sub_field('posts') ?: [];
?>

<div class="recommended-posts recent-posts">
	<div class="posts__stripe"></div>
	<div class="container">
		<div class="recent-posts-stacked row">
			<div class="col-12">
				<h3><?= esc_html($title) ?></h3>
				<?php if (!empty($description)): ?>
					<p><?= wp_kses_post($description) ?></p>
				<?php endif; ?>
			</div>
		</div>
		<div class="recent-posts-stacked row">
			<?php foreach ($posts as $rec) :
				$category = get_the_category($rec->ID);
				$thumb = get_field('thumbnail', $rec->ID);
				if (empty($thumb)) continue;
				$link = get_permalink($rec->ID);
				?>
				<div class="recent-post-slide col-12 col-lg-4">
					<div class="recent-post-slide__outer">
						<div class="recent-post-slide__inner d-flex flex-column">
							<a href="<?= esc_url($link) ?>">
								<?= get_component('components', 'image', ['image' => $thumb, 'classes' => 'recent-post-slide__img', 'default_size' => 'post_thumbnail', 'srcset_sizes' => '(min-width: 768px) 35vw, 100vw']) ?>
							</a>
							<div class="recent-post-slide__text d-flex flex-column flex-fill">
								<?php if (!empty($category[0])) : ?>
									<h6 class="link"><a href="<?= esc_url(get_category_link($category[0]->term_id)) ?>"><?= esc_html($category[0]->name) ?></a></h6>
								<?php endif; ?>
								<h4 class="recent-post-slide__name bold flex-fill"><a href="<?= esc_url($link) ?>"><?= esc_html($rec->post_title) ?></a></h4>
								<h6 class="dates"><?= get_the_date('M j Y', $rec) ?></h6>
							</div>
						</div>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</div>
