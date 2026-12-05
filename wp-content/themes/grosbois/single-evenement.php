<?php
/**
 * Fiche événement.
 *
 * @package Grosbois
 */
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
	the_post();
	?>
	<div class="container-site" style="padding-block:2.5rem;max-width:48rem;">
		<?php grosbois_breadcrumb([
			['label' => grosbois_t('agenda.title'), 'href' => get_post_type_archive_link('evenement') ?: home_url('/agenda/')],
			['label' => grosbois_evenement_titre(get_post())],
		]); ?>
		<p class="mt-6 badge"><?php echo esc_html(grosbois_event_type_label((string) get_post_meta(get_the_ID(), 'type', true))); ?></p>
		<h1 class="mt-3"><?php echo esc_html(grosbois_evenement_titre(get_post())); ?></h1>
		<p class="lede mt-4"><?php echo esc_html(grosbois_i18n_meta(get_the_ID(), 'description')); ?></p>
		<p class="mt-4"><?php echo esc_html(grosbois_format_long_date((string) get_post_meta(get_the_ID(), 'date_debut', true))); ?></p>
		<p><?php echo esc_html(grosbois_i18n_meta(get_the_ID(), 'lieu')); ?></p>
		<?php if ((string) get_post_meta(get_the_ID(), 'provisoire', true) !== '0') : ?><p class="badge badge-provisional mt-4"><?php grosbois_e('common.example'); ?></p><?php endif; ?>
	</div>
	<?php
endwhile;
get_footer();
