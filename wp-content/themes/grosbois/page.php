<?php
/**
 * Page.
 *
 * @package Grosbois
 */
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
	the_post();
	?>
	<div class="container-site" style="padding-block:2.5rem;">
		<?php grosbois_breadcrumb([['label' => get_the_title()]]); ?>
		<h1 class="mt-8"><?php the_title(); ?></h1>
		<div class="prose-site mt-6"><?php the_content(); ?></div>
	</div>
	<?php
endwhile;
get_footer();
