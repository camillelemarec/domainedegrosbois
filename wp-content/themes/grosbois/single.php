<?php
/**
 * Article (actualité).
 *
 * @package Grosbois
 */
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
	the_post();
	?>
	<article class="container-site" style="padding-block:2.5rem;max-width:46rem;">
		<?php grosbois_breadcrumb([['label' => grosbois_t('pages.news'), 'href' => grosbois_template_url('page-templates/actualites.php')], ['label' => get_the_title()]]); ?>
		<h1 class="mt-6"><?php the_title(); ?></h1>
		<p class="mt-3"><time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date()); ?></time></p>
		<div class="mt-6"><?php echo grosbois_image((int) get_post_thumbnail_id(), '16/9', 'large'); ?></div>
		<div class="prose-site mt-6"><?php the_content(); ?></div>
	</article>
	<?php
endwhile;
get_footer();
