<?php
/**
 * Fiche espace.
 *
 * @package Grosbois
 */
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
	the_post();
	$id = get_the_ID();
	$nom = grosbois_espace_nom(get_post());
	$devis = add_query_arg('espace', get_post_field('post_name'), grosbois_template_url('page-templates/devis-privatisation.php'));
	$description = grosbois_meta_json($id, 'description', []);
	$histoire = grosbois_meta_json($id, 'histoire', []);
	$salles = grosbois_meta_json($id, 'salles', []);
	$fiche = grosbois_meta_json($id, 'fiche_technique', []);
	$prestations = grosbois_meta_json($id, 'prestations', []);
	$temoignages = grosbois_meta_json($id, 'temoignages', []);
	$galerie = grosbois_meta_json($id, 'galerie', []);
	$exploitant = grosbois_meta_json($id, 'exploitant', []);
	$surface = (string) get_post_meta($id, 'surface', true);
	$provisoire = (string) get_post_meta($id, 'provisoire', true) !== '0';
	$configs = ['u', 'theatre', 'reunion', 'cabaret', 'cocktail'];
	$autres = array_filter(grosbois_espaces(), static function ($espace) use ($id) {
		return (int) $espace->ID !== (int) $id;
	});
	?>
	<div class="container-site" style="padding-block:1rem;">
		<?php grosbois_breadcrumb([
			['label' => grosbois_t('nav.privatiser'), 'href' => home_url('/#privatiser')],
			['label' => $nom],
		]); ?>
	</div>
	<div class="space-namebar"><p class="container-site font-display" style="margin:0;font-size:1.25rem;"><?php echo esc_html(grosbois_t('space.identity', ['name' => $nom])); ?></p></div>
	<?php grosbois_hero($nom, grosbois_i18n_meta($id, 'accroche'), grosbois_t('nav.privatiser'), true, (int) get_post_meta($id, 'image_hero', true) ?: (int) get_post_thumbnail_id()); ?>
	<div class="container-site cluster" style="margin-top:-2rem;position:relative;z-index:2;">
		<?php if ($provisoire) : ?><span class="badge badge-provisional"><?php grosbois_e('space.provisionalBadge'); ?></span><?php endif; ?>
		<?php if ($surface !== '') : ?><span class="badge badge-gold"><?php echo esc_html($surface); ?></span><?php endif; ?>
		<a class="btn btn-cta" href="<?php echo esc_url($devis); ?>"><?php grosbois_e('common.quote'); ?></a>
	</div>
	<div class="container-site with-nav" style="padding-block:2.5rem;">
		<nav class="anchor-nav" aria-label="<?php echo esc_attr(grosbois_t('space.onThisPage')); ?>">
			<p class="eyebrow"><?php grosbois_e('space.onThisPage'); ?></p>
			<ul style="list-style:none;padding:0;">
				<li><a href="#presentation"><?php grosbois_e('space.presentation'); ?></a></li>
				<li><a href="#capacites"><?php grosbois_e('space.capacities'); ?></a></li>
				<?php if ($histoire) : ?><li><a href="#histoire"><?php grosbois_e('space.history'); ?></a></li><?php endif; ?>
				<li><a href="#technique"><?php grosbois_e('space.technical'); ?></a></li>
				<li><a href="#prestations"><?php grosbois_e('space.services'); ?></a></li>
				<li><a href="#acces"><?php grosbois_e('space.access'); ?></a></li>
				<?php if ($galerie) : ?><li><a href="#galerie"><?php grosbois_e('space.gallery'); ?></a></li><?php endif; ?>
				<li><a href="#devis"><?php grosbois_e('space.quote'); ?></a></li>
			</ul>
			<a class="btn btn-cta mt-4" href="<?php echo esc_url($devis); ?>"><?php grosbois_e('common.quote'); ?></a>
		</nav>
		<div class="stack-lg">
			<section id="presentation">
				<h2><?php grosbois_e('space.presentation'); ?></h2>
				<div class="prose-site mt-4">
					<?php foreach ($description as $paragraph) : ?><p><?php echo esc_html(grosbois_pick($paragraph)); ?></p><?php endforeach; ?>
				</div>
				<div class="mt-6"><?php echo grosbois_image((int) get_post_meta($id, 'image_scenographie', true), '16/9'); ?></div>
			</section>
			<section id="capacites">
				<h2><?php grosbois_e('space.capacities'); ?></h2>
				<?php if (! $salles) : ?>
					<p class="mt-4"><?php grosbois_e('space.noRooms'); ?></p>
				<?php else : ?>
					<p class="mt-4"><?php grosbois_e('space.layoutsIntro'); ?></p>
					<ul class="capacity-intro mt-6" style="list-style:none;padding:0;">
						<?php foreach ($configs as $config) : ?>
							<li style="border:1px solid var(--color-setf-blue-light);border-radius:var(--radius-md);padding:1rem;">
								<p class="font-display" style="font-size:1.25rem;"><?php grosbois_e('space.layout.' . $config . '.name'); ?></p>
								<p class="mt-2" style="font-size:var(--text-sm);"><?php grosbois_e('space.layout.' . $config . '.text'); ?></p>
							</li>
						<?php endforeach; ?>
					</ul>
					<div class="mt-8" style="overflow-x:auto;">
						<table class="quote-table">
							<caption class="sr-only"><?php grosbois_e('space.capacities'); ?></caption>
							<thead>
								<tr>
									<th><?php grosbois_e('space.room'); ?></th>
									<th><?php grosbois_e('space.surface'); ?></th>
									<?php foreach ($configs as $config) : ?><th><?php grosbois_e('space.layout.' . $config . '.name'); ?></th><?php endforeach; ?>
								</tr>
							</thead>
							<tbody>
								<?php foreach ($salles as $salle) : ?>
									<tr>
										<th><?php echo esc_html(grosbois_pick($salle['nom'] ?? '')); ?></th>
										<td><?php echo esc_html((string) ($salle['surface'] ?? '')); ?></td>
										<?php foreach ($configs as $config) :
											$value = $salle['capacites'][$config] ?? null;
											?>
											<td><?php echo $value === null || $value === '' ? '—' : esc_html((string) $value); ?></td>
										<?php endforeach; ?>
									</tr>
								<?php endforeach; ?>
							</tbody>
						</table>
					</div>
					<p class="mt-3"><?php grosbois_e('space.dashNote'); ?></p>
				<?php endif; ?>
			</section>
			<?php if ($histoire) : ?>
				<section id="histoire"><h2><?php grosbois_e('space.history'); ?></h2><div class="prose-site mt-4"><?php foreach ($histoire as $paragraph) : ?><p><?php echo esc_html(grosbois_pick($paragraph)); ?></p><?php endforeach; ?></div></section>
			<?php endif; ?>
			<section id="technique">
				<h2><?php grosbois_e('space.downloadSheet'); ?></h2>
				<?php $pdf = (string) get_post_meta($id, 'fiche_pdf', true); ?>
				<p class="mt-4"><?php grosbois_e('space.sheetPending'); ?></p>
				<?php if ($pdf !== '') : ?>
					<p class="mt-4"><a class="btn btn-cta btn-banner" href="<?php echo esc_url($pdf); ?>" download><?php grosbois_e('space.downloadSheet'); ?></a></p>
				<?php else : ?>
					<p class="mt-4"><span class="btn btn-outline" aria-disabled="true"><?php grosbois_e('space.downloadSheet'); ?></span></p>
				<?php endif; ?>
			</section>
			<section id="prestations">
				<h2><?php grosbois_e('space.services'); ?></h2>
				<ul class="cols-2 mt-4" style="list-style:none;padding:0;">
					<?php foreach ($prestations as $item) : ?>
						<li style="border:1px solid var(--color-setf-blue-light);border-radius:var(--radius-md);padding:1rem;"><?php echo esc_html(grosbois_pick($item)); ?></li>
					<?php endforeach; ?>
				</ul>
			</section>
			<section id="acces">
				<h2><?php grosbois_e('space.access'); ?></h2>
				<p class="prose-site mt-4"><?php echo esc_html(grosbois_i18n_meta($id, 'acces')); ?></p>
				<?php
				$lat = (float) get_post_meta($id, 'gps_lat', true);
				$lng = (float) get_post_meta($id, 'gps_lng', true);
				if ($lat && $lng) :
					?>
					<p class="mt-4"><strong><?php grosbois_e('space.gps'); ?></strong> <?php echo esc_html(number_format($lat, 5, '.', '') . ', ' . number_format($lng, 5, '.', '')); ?></p>
					<p><?php grosbois_e('space.gpsProvisional'); ?></p>
					<p><a class="btn btn-outline" href="<?php echo esc_url('https://maps.google.com/?q=' . rawurlencode($lat . ',' . $lng)); ?>" target="_blank" rel="noopener"><?php grosbois_e('space.openMap'); ?></a></p>
				<?php endif; ?>
			</section>
			<?php if ($galerie) : ?>
				<section id="galerie">
					<h2><?php grosbois_e('space.gallery'); ?></h2>
					<div class="grid-cards spaces mt-4">
						<?php foreach ($galerie as $image_id) : ?><div><?php echo grosbois_image((int) $image_id, '4/3'); ?></div><?php endforeach; ?>
					</div>
				</section>
			<?php endif; ?>
			<?php if ($temoignages) : ?>
				<section>
					<h2><?php grosbois_e('space.testimonials'); ?></h2>
					<ul class="cols-2 mt-4" style="list-style:none;padding:0;">
						<?php foreach ($temoignages as $item) : ?>
							<li style="background:var(--color-sand-light);border-radius:var(--radius-md);padding:1.25rem;">
								<blockquote class="font-display" style="font-size:1.25rem;">« <?php echo esc_html(grosbois_pick($item['citation'] ?? '')); ?> »</blockquote>
								<p class="mt-3"><?php echo esc_html(grosbois_pick($item['auteur'] ?? '')); ?></p>
							</li>
						<?php endforeach; ?>
					</ul>
				</section>
			<?php endif; ?>
			<section id="devis" class="bg-bleu" style="color:#fff;border-radius:var(--radius-md);padding:2rem;">
				<h2 style="color:#fff;"><?php grosbois_e('space.ctaTitle'); ?></h2>
				<p><?php grosbois_e('space.ctaText'); ?></p>
				<a class="btn btn-cta mt-6" href="<?php echo esc_url($devis); ?>"><?php grosbois_e('common.quote'); ?></a>
			</section>
			<?php if ($autres) : ?>
				<section>
					<h2><?php grosbois_e('space.otherSpaces'); ?></h2>
					<ul class="grid-cards spaces mt-4" style="list-style:none;padding:0;">
						<?php foreach ($autres as $autre) : ?>
							<li><a class="card-media" href="<?php echo esc_url(get_permalink($autre)); ?>"><?php echo grosbois_image((int) get_post_meta($autre->ID, 'image_vignette', true), '4/3'); ?><div class="overlay-card"></div><span><?php echo esc_html(grosbois_espace_nom($autre)); ?></span></a></li>
						<?php endforeach; ?>
					</ul>
				</section>
			<?php endif; ?>
		</div>
	</div>
	<div class="mobile-quote"><a class="btn btn-cta" style="width:100%;" href="<?php echo esc_url($devis); ?>"><?php grosbois_e('common.quote'); ?></a></div>
<?php endwhile; ?>
<?php get_footer(); ?>
