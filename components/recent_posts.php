<?php
$title = (isset($title) && $title !== '') ? $title : 'Recent Posts';
$meta_query = (isset($meta_query)) ? $meta_query : false;

$args = [
	'posts_per_page' => 4,
	'post_type' => 'post',
	'post__not_in' => array(get_the_ID()),
	'order' => 'DESC',
	'orderby' => 'ID',
];

if($meta_query) {
	$args['meta_query'] = $meta_query;
}

$posts = get_posts($args);
?>

<div class="recent-posts" data-component="recent-posts">
	<div class="recent-posts__head">
		<span class="d-inline-block align-middle">
			<h3><?= $title ?></h3>
		</span>
		<span class="d-inline-block align-middle recent-posts_view-all-link">
			<h6 class="link">
				<a href="<?= get_permalink(295) ?>" class="cta-arrow">
					View All
				</a>
			</h6>
		</span>
	</div>

	<div class="recent-posts-slider">
		<?php foreach ($posts as $recent):
	$category = get_the_category($recent->ID);
	$thumb = get_field('thumbnail', $recent->ID);
	if (empty($thumb)) continue;
	$link = get_permalink($recent->ID);
	?>
<div class="recent-post-slide">
	<div class="recent-post-slide__outer">
		<div class="recent-post-slide__inner d-flex flex-column">
			<a href="<?= esc_url($link) ?>">
				<img src="<?= esc_url($thumb['sizes']['post_thumbnail']) ?>" alt="<?= esc_attr($thumb['alt']) ?>" class="recent-post-slide__img">
			</a>
			<div class="recent-post-slide__text d-flex flex-column flex-fill">
				<?php if (!empty($category[0])): ?>
				<h6 class="link"><a href="<?= esc_url(get_category_link($category[0]->term_id)) ?>"><?= esc_html($category[0]->name) ?></a></h6>
				<?php endif; ?>
				<h4 class="recent-post-slide__name bold flex-fill"><a href="<?= esc_url($link) ?>"><?= esc_html($recent->post_title) ?></a></h4>
				<h6 class="dates"><?= get_the_date('M j Y', $recent) ?></h6>
			</div>
		</div>
	</div>
</div>
<?php endforeach; ?>
	</div>
</div>
