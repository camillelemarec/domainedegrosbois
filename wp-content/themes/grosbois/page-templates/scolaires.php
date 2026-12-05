<?php
/**
 * Template Name: Scolaires
 *
 * @package Grosbois
 */
defined('ABSPATH') || exit;
get_header();
?>
<div class="container-site" style="padding-block:2.5rem;">
	<?php grosbois_breadcrumb([['label' => grosbois_t('pages.schoolTitle')]]); ?>
	<h1 class="mt-8"><?php grosbois_e('pages.schoolTitle'); ?></h1>
	<p class="lede mt-4"><?php grosbois_e('pages.schoolLead'); ?></p>
	<p class="mt-6"><a class="btn btn-cta" href="<?php echo esc_url(add_query_arg('type', 'visite-scolaire', grosbois_template_url('page-templates/devis-visite.php'))); ?>"><?php grosbois_e('quote.titleVisit'); ?></a></p>
	<?php while (have_posts()) : the_post(); ?>
		<?php if (get_the_content()) : ?><div class="prose-site mt-8"><?php the_content(); ?></div><?php endif; ?>
	<?php endwhile; ?>
</div>
<?php
get_footer();
