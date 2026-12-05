<?php
/**
 * Template Name: Grosbois et vous
 *
 * @package Grosbois
 */
defined('ABSPATH') || exit;
get_header();
?>
<div class="container-site" style="padding-block:2.5rem;">
	<?php grosbois_breadcrumb([['label' => grosbois_t('pages.youTitle')]]); ?>
	<h1 class="mt-8"><?php grosbois_e('pages.youTitle'); ?></h1>
	<p class="lede mt-4"><?php grosbois_e('pages.youLead'); ?></p>
	<?php while (have_posts()) : the_post(); ?>
		<?php if (get_the_content()) : ?><div class="prose-site mt-8"><?php the_content(); ?></div><?php endif; ?>
	<?php endwhile; ?>
</div>
<?php
get_footer();
