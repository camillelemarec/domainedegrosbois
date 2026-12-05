<?php
/**
 * Template Name: Nous suivre
 *
 * @package Grosbois
 */
defined('ABSPATH') || exit;
get_header();
$posts = get_posts(['post_type' => 'post', 'post_status' => 'publish', 'posts_per_page' => 12]);
grosbois_hero(grosbois_t('pages.followTitle'), grosbois_t('pages.followLead'), grosbois_t('pages.followTitle'), true);
?>
<div class="container-site" style="padding-block:1.5rem;">
	<?php grosbois_breadcrumb([['label' => grosbois_t('pages.followTitle')]]); ?>
	<h2 class="mt-8"><?php grosbois_e('pages.news'); ?></h2>
	<ul class="grid-cards thirds mt-8" style="list-style:none;padding:0;">
		<?php foreach ($posts as $article) : ?>
			<li class="card">
				<?php echo grosbois_image((int) get_post_thumbnail_id($article), '4/3'); ?>
				<div style="padding:1.25rem;">
					<time datetime="<?php echo esc_attr(get_the_date('Y-m-d', $article)); ?>"><?php echo esc_html(get_the_date('', $article)); ?></time>
					<h3><a href="<?php echo esc_url(get_permalink($article)); ?>"><?php echo esc_html(get_the_title($article)); ?></a></h3>
					<p><?php echo esc_html(get_the_excerpt($article)); ?></p>
				</div>
			</li>
		<?php endforeach; ?>
	</ul>
</div>
<?php
get_footer();
