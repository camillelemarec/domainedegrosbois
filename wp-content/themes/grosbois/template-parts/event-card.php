<?php
/**
 * Carte événement.
 *
 * @package Grosbois
 */
defined('ABSPATH') || exit;
$post_id = (int) ($args['post_id'] ?? get_the_ID());
$event = get_post($post_id);
if (! $event) {
	return;
}
$compact = ! empty($args['compact']);
$type = (string) get_post_meta($post_id, 'type', true);
$public = (string) get_post_meta($post_id, 'public', true);
$debut = (string) get_post_meta($post_id, 'date_debut', true);
$fin = (string) get_post_meta($post_id, 'date_fin', true);
$heure = (string) get_post_meta($post_id, 'heure_debut', true);
$heure_fin = (string) get_post_meta($post_id, 'heure_fin', true);
$prix = get_post_meta($post_id, 'prix', true);
$complet = (string) get_post_meta($post_id, 'complet', true) === '1';
$provisoire = (string) get_post_meta($post_id, 'provisoire', true) !== '0';
$lieu = grosbois_i18n_meta($post_id, 'lieu');
$description = grosbois_i18n_meta($post_id, 'description');
$dt = $debut ? date_create($debut) : false;
$day = $dt ? wp_date('d', $dt->getTimestamp()) : '';
$month = $dt ? wp_date('M', $dt->getTimestamp()) : '';
$long = $debut ? grosbois_format_long_date($debut) : '';
if ($fin) {
	$long .= ' → ' . grosbois_format_long_date($fin);
}
$time = $heure !== '' ? $heure . ($heure_fin !== '' ? ' – ' . $heure_fin : '') : '';
$price_label = ($prix === '' || $prix === null) ? grosbois_t('common.free') : grosbois_t('common.from') . ' ' . grosbois_format_euros((float) $prix);
$tickets = grosbois_url((string) (grosbois_site()['ticketingUrl'] ?? '/agenda/#billetterie'));
?>
<article id="evenement-<?php echo esc_attr((string) $event->post_name); ?>" class="card" data-event data-type="<?php echo esc_attr($type); ?>" data-audience="<?php echo esc_attr($public); ?>" data-month="<?php echo esc_attr(grosbois_month_key($debut)); ?>">
	<div style="position:relative;">
		<?php echo grosbois_image((int) get_post_thumbnail_id($event), '4/3', 'grosbois-card'); ?>
		<?php if ($day !== '') : ?>
			<time datetime="<?php echo esc_attr($debut); ?>" style="position:absolute;left:0.75rem;top:0.75rem;background:#fff;padding:0.35rem 0.5rem;text-align:center;">
				<span class="font-display" style="display:block;font-size:1.5rem;color:var(--color-primary);"><?php echo esc_html($day); ?></span>
				<span style="font-size:var(--text-xs);text-transform:uppercase;color:var(--color-brick-dark);"><?php echo esc_html($month); ?></span>
			</time>
		<?php endif; ?>
		<div style="position:absolute;right:0.75rem;top:0.75rem;">
			<?php if ($complet) : ?><span class="badge badge-brick"><?php grosbois_e('common.soldOut'); ?></span><?php endif; ?>
			<?php if ($provisoire) : ?><span class="badge badge-provisional"><?php grosbois_e('common.example'); ?></span><?php endif; ?>
		</div>
	</div>
	<div style="display:flex;flex-direction:column;gap:0.5rem;padding:1.25rem;flex:1;">
		<p style="font-size:var(--text-xs);font-weight:600;letter-spacing:0.12em;text-transform:uppercase;color:var(--color-gold-dark);"><?php echo esc_html(grosbois_event_type_label($type) . ' · ' . grosbois_event_audience_label($public)); ?></p>
		<h2 class="font-display" style="font-size:1.25rem;"><a href="<?php echo esc_url(get_permalink($event)); ?>"><?php echo esc_html(grosbois_evenement_titre($event)); ?></a></h2>
		<ul style="list-style:none;padding:0;margin:0;font-size:var(--text-sm);color:var(--color-slate);">
			<?php if ($long !== '') : ?><li><?php echo grosbois_icon('calendar', 16); ?> <?php echo esc_html($long); ?></li><?php endif; ?>
			<?php if ($time !== '') : ?><li><?php echo grosbois_icon('clock', 16); ?> <?php echo esc_html($time); ?></li><?php endif; ?>
			<?php if ($lieu !== '') : ?><li><?php echo grosbois_icon('map-pin', 16); ?> <?php echo esc_html($lieu); ?></li><?php endif; ?>
		</ul>
		<?php if (! $compact && $description !== '') : ?><p style="font-size:var(--text-sm);"><?php echo esc_html($description); ?></p><?php endif; ?>
		<div class="cluster" style="margin-top:auto;justify-content:space-between;">
			<span><?php echo esc_html($price_label); ?></span>
			<?php if ($complet) : ?>
				<span class="btn btn-sm btn-outline" aria-disabled="true"><?php grosbois_e('common.soldOut'); ?></span>
			<?php else : ?>
				<a class="btn btn-gold btn-sm" href="<?php echo esc_url($tickets); ?>"><?php echo grosbois_icon('ticket', 16); ?> <?php grosbois_e('common.tickets'); ?></a>
			<?php endif; ?>
		</div>
	</div>
</article>
