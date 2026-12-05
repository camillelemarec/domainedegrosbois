<?php
/**
 * Agenda : calendrier et liste des événements.
 *
 * @package Grosbois
 */
defined('ABSPATH') || exit;
$evenements = grosbois_evenements();
$months = [];
foreach ($evenements as $event) {
	$key = grosbois_month_key((string) get_post_meta($event->ID, 'date_debut', true));
	if ($key !== '') {
		$months[$key] = true;
	}
}
$months = array_keys($months);
sort($months);
$weekdays = grosbois_lang() === 'fr'
	? ['lun.', 'mar.', 'mer.', 'jeu.', 'ven.', 'sam.', 'dim.']
	: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
$tickets = grosbois_site();
?>
<?php grosbois_hero(grosbois_t('agenda.title'), grosbois_t('agenda.pageLead'), grosbois_t('nav.suivre'), true, (int) get_post_thumbnail_id()); ?>
<div class="container-site" style="padding-block:1.5rem;">
	<?php grosbois_breadcrumb([['label' => grosbois_t('agenda.title')]]); ?>
</div>
<section class="section" style="padding-top:0;">
	<div class="container-site">
		<h2 class="sr-only"><?php grosbois_e('agenda.filterTitle'); ?></h2>
		<form class="cols-3" data-filters style="background:var(--color-setf-grey-light);border:1px solid var(--color-setf-blue-light);border-radius:var(--radius-md);padding:1rem;">
			<label class="field"><span class="field-label"><?php grosbois_e('agenda.filterType'); ?></span>
				<select class="select" data-filter="type">
					<option value="tous"><?php grosbois_e('agenda.all'); ?></option>
					<?php foreach (['visite-guidee', 'evenement', 'journee-speciale'] as $type) : ?>
						<option value="<?php echo esc_attr($type); ?>"><?php echo esc_html(grosbois_event_type_label($type)); ?></option>
					<?php endforeach; ?>
				</select>
			</label>
			<label class="field"><span class="field-label"><?php grosbois_e('agenda.filterAudience'); ?></span>
				<select class="select" data-filter="audience">
					<option value="tous"><?php grosbois_e('agenda.all'); ?></option>
					<?php foreach (['tout-public', 'famille', 'groupe'] as $audience) : ?>
						<option value="<?php echo esc_attr($audience); ?>"><?php echo esc_html(grosbois_event_audience_label($audience)); ?></option>
					<?php endforeach; ?>
				</select>
			</label>
			<label class="field"><span class="field-label"><?php grosbois_e('agenda.filterMonth'); ?></span>
				<select class="select" data-filter="month">
					<option value="tous"><?php grosbois_e('agenda.all'); ?></option>
					<?php foreach ($months as $month) : ?>
						<option value="<?php echo esc_attr($month); ?>"><?php echo esc_html(grosbois_month_label($month)); ?></option>
					<?php endforeach; ?>
				</select>
			</label>
		</form>
		<p class="mt-4" data-event-count data-count-template="<?php echo esc_attr(grosbois_t('agenda.results', ['count' => '{count}'])); ?>"><?php echo esc_html(grosbois_t('agenda.results', ['count' => count($evenements)])); ?></p>
		<ul class="cluster mt-4" style="list-style:none;padding:0;" aria-label="<?php echo esc_attr(grosbois_t('agenda.legend')); ?>">
			<?php foreach (['chateau', 'centre', 'musee', 'domaine'] as $place) : ?>
				<li><span class="cal-swatch cal-<?php echo esc_attr($place); ?>" aria-hidden="true"></span> <?php echo esc_html(grosbois_event_place_label($place)); ?></li>
			<?php endforeach; ?>
		</ul>
		<div class="cols-2 mt-8">
			<?php foreach ($months as $month) :
				$stamp = strtotime($month . '-01');
				$pad = ((int) wp_date('N', $stamp) + 6) % 7;
				$count = (int) wp_date('t', $stamp);
				$by_day = [];
				foreach ($evenements as $event) {
					$debut = (string) get_post_meta($event->ID, 'date_debut', true);
					if (grosbois_month_key($debut) !== $month) {
						continue;
					}
					$day = (int) substr($debut, 8, 2);
					$by_day[$day][] = $event;
				}
				?>
				<article data-month-panel="<?php echo esc_attr($month); ?>" style="border:1px solid var(--color-setf-blue-light);border-radius:var(--radius-md);padding:1rem;">
					<h3><?php echo esc_html(grosbois_month_label($month)); ?></h3>
					<div class="calendar-grid mt-3" style="text-align:center;font-size:var(--text-xs);font-weight:600;text-transform:uppercase;">
						<?php foreach ($weekdays as $day_name) : ?><div><?php echo esc_html($day_name); ?></div><?php endforeach; ?>
					</div>
					<div class="calendar-grid mt-2">
						<?php for ($i = 0; $i < $pad; $i++) : ?><div class="calendar-day is-empty"></div><?php endfor; ?>
						<?php for ($day = 1; $day <= $count; $day++) : ?>
							<div class="calendar-day">
								<span><?php echo esc_html((string) $day); ?></span>
								<?php foreach ($by_day[$day] ?? [] as $event) : ?>
									<a class="cal-pill cal-<?php echo esc_attr(grosbois_event_place($event)); ?>" href="#evenement-<?php echo esc_attr((string) $event->post_name); ?>"><?php echo esc_html(grosbois_evenement_court($event)); ?></a>
								<?php endforeach; ?>
							</div>
						<?php endfor; ?>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
		<div class="grid-cards thirds mt-8" data-event-list>
			<?php foreach ($evenements as $event) : ?>
				<?php get_template_part('template-parts/event-card', null, ['post_id' => $event->ID]); ?>
			<?php endforeach; ?>
		</div>
		<p class="mt-6" data-event-empty hidden><?php grosbois_e('agenda.noResult'); ?></p>
	</div>
</section>
<section class="section" style="padding-top:0;" id="billetterie">
	<div class="container-site">
		<div style="border:2px dashed var(--color-gold);background:var(--color-sand-light);border-radius:var(--radius-md);padding:2rem;">
			<p class="eyebrow"><?php grosbois_e('tickets.eyebrow'); ?></p>
			<h2><?php grosbois_e('tickets.title'); ?></h2>
			<p class="mt-3"><?php grosbois_e('tickets.text'); ?></p>
		</div>
	</div>
</section>
<section class="section bg-bleu" style="color:#fff;">
	<div class="container-site split">
		<div>
			<h2 style="color:#fff;"><?php grosbois_e('agenda.groupsTitle'); ?></h2>
			<p><?php grosbois_e('agenda.groupsBanner'); ?></p>
		</div>
		<a class="btn btn-gold" href="<?php echo esc_url(grosbois_template_url('page-templates/devis-visite.php')); ?>"><?php grosbois_e('agenda.groupsCta'); ?></a>
	</div>
</section>
