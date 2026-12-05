<?php
/**
 * Formulaire de devis (visite ou privatisation) et confirmation.
 *
 * @package Grosbois
 */
defined('ABSPATH') || exit;
$confirmation = grosbois_confirmation_post();
if ($confirmation instanceof WP_Post) {
	$numero = (string) get_post_meta($confirmation->ID, 'numero', true);
	$devis = grosbois_meta_json($confirmation->ID, 'devis', []);
	$prenom = (string) get_post_meta($confirmation->ID, 'prenom', true);
	$nom = (string) get_post_meta($confirmation->ID, 'nom', true);
	?>
	<section class="section">
		<div class="container-site" style="max-width:46rem;">
			<p class="badge badge-provisional"><?php echo esc_html(grosbois_mention()); ?></p>
			<h1 class="mt-3"><?php echo esc_html(grosbois_t('quote.quoteTitle', ['number' => $numero])); ?></h1>
			<p class="section-lead"><?php echo esc_html(trim($prenom . ' ' . $nom) . '. ' . grosbois_ui('confirmLead')); ?></p>
			<p class="mt-4"><strong><?php echo esc_html(grosbois_ui('statusLabel')); ?> :</strong> <?php echo esc_html(grosbois_demande_statuts()['recue']); ?></p>
			<?php if ($devis) : ?>
				<?php grosbois_render_quote_table($devis); ?>
			<?php else : ?>
				<p class="mt-4"><?php grosbois_e('quote.infoLead', ['name' => trim($prenom . ' ' . $nom)]); ?></p>
				<p class="mt-4"><?php echo esc_html(grosbois_mention()); ?></p>
			<?php endif; ?>
		</div>
	</section>
	<?php
	return;
}
$contexte = ($args['contexte'] ?? 'visite') === 'privatisation' ? 'privatisation' : 'visite';
$parcours = grosbois_old('parcours', $contexte === 'privatisation' ? 'privatisation' : 'visite-groupe');
if (! in_array($parcours, ['visite-groupe', 'visite-scolaire', 'privatisation', 'renseignement'], true)) {
	$parcours = 'visite-groupe';
}
$motif = $parcours === 'renseignement' ? 'renseignement' : 'reservation';
$type = $parcours === 'renseignement' ? 'visite-groupe' : $parcours;
$espace_selected = grosbois_old('espace', isset($_GET['espace']) ? sanitize_title(wp_unslash($_GET['espace'])) : '');
$langue = grosbois_old('langue', 'fr');
$info = $motif === 'renseignement';
$school = ! $info && $type === 'visite-scolaire';
$hire = $type === 'privatisation';
$state = grosbois_form_state();
$espaces = grosbois_espaces();
$niveau = grosbois_old('niveau');
$catalog = grosbois_school_catalog();
$visits = $catalog[$niveau]['visits'] ?? [];
$workshops = $catalog[$niveau]['workshops'] ?? [];
?>
<section class="section">
	<div class="container-site with-aside">
		<div>
			<p class="badge badge-provisional" id="quote-provisional-badge"><?php grosbois_e('quote.provisionalRates'); ?></p>
			<p class="mt-3"><?php echo esc_html(grosbois_mention()); ?></p>
			<h1 class="mt-3"><?php echo esc_html($contexte === 'privatisation' ? grosbois_t('quote.titlePrivatize') : grosbois_t('quote.titleVisit')); ?></h1>
			<p class="section-lead"><?php echo esc_html($contexte === 'privatisation' ? grosbois_t('quote.introPrivatize') : grosbois_t('quote.introVisit')); ?></p>
			<?php if (! empty($state['message']) || ! empty($state['errors'])) : ?>
				<div class="mt-6" role="alert" style="border:1px solid var(--color-error);padding:1rem;">
					<?php echo esc_html($state['message'] !== '' ? $state['message'] : grosbois_t('quote.errSummary', ['fields' => implode(', ', $state['errors'])])); ?>
				</div>
			<?php endif; ?>
			<form id="quote-form" class="stack-lg mt-8" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" novalidate data-spaces-home="<?php echo esc_url(home_url('/#privatiser')); ?>" data-space-base="<?php echo esc_url(home_url('/privatiser/espaces/')); ?>">
				<input type="hidden" name="action" value="grosbois_demande">
				<?php wp_nonce_field('grosbois_demande', 'grosbois_demande_nonce'); ?>
				<input type="hidden" name="redirect" value="<?php echo esc_url(get_permalink() ?: home_url('/')); ?>">
				<input type="hidden" name="contexte" value="<?php echo esc_attr($contexte); ?>">
				<fieldset class="stack">
					<legend class="font-display" style="font-size:1.5rem;"><?php grosbois_e('quote.parcours'); ?> <span class="text-brique">*</span></legend>
					<div class="cols-2">
						<label class="choice-card"><input class="checkbox" type="radio" name="parcours" value="visite-groupe" <?php checked($parcours, 'visite-groupe'); ?>><span><?php grosbois_e('quote.typeAdults'); ?></span></label>
						<label class="choice-card"><input class="checkbox" type="radio" name="parcours" value="visite-scolaire" <?php checked($parcours, 'visite-scolaire'); ?>><span><?php grosbois_e('quote.typeSchool'); ?></span></label>
						<label class="choice-card"><input class="checkbox" type="radio" name="parcours" value="privatisation" <?php checked($parcours, 'privatisation'); ?>><span><?php grosbois_e('quote.typeHire'); ?></span></label>
						<label class="choice-card"><input class="checkbox" type="radio" name="parcours" value="renseignement" <?php checked($parcours, 'renseignement'); ?>><span><?php grosbois_e('quote.typeEnquiry'); ?></span></label>
					</div>
					<input type="hidden" name="motif" value="<?php echo esc_attr($motif); ?>">
					<input type="hidden" name="type" id="quote-type" value="<?php echo esc_attr($type); ?>">
					<?php grosbois_field_error('motif'); ?>
				</fieldset>
				<fieldset class="stack">
					<legend class="font-display" style="font-size:1.5rem;"><?php grosbois_e('quote.project'); ?></legend>
					<p id="quote-hire-link" <?php echo $hire ? '' : 'hidden'; ?>><a id="quote-hire-anchor" href="<?php echo esc_url(home_url('/#privatiser')); ?>"><?php grosbois_e('quote.hireLink'); ?></a></p>
					<label class="field" id="quote-espace-field" <?php echo ($info || ! $hire) ? 'hidden' : ''; ?>>
						<span class="field-label"><?php grosbois_e('quote.venue'); ?> <span class="text-brique">*</span></span>
						<select class="select" name="espace" id="quote-espace">
							<option value=""><?php grosbois_e('quote.chooseVenue'); ?></option>
							<?php foreach ($espaces as $espace) : ?>
								<option value="<?php echo esc_attr((string) $espace->post_name); ?>" <?php selected($espace_selected, $espace->post_name); ?>><?php echo esc_html(grosbois_espace_nom($espace)); ?></option>
							<?php endforeach; ?>
						</select>
						<?php grosbois_field_error('espace'); ?>
					</label>
					<label class="field"><span class="field-label" id="quote-label-langue"><?php echo esc_html($school ? grosbois_t('quote.groupLang') : grosbois_t('quote.visitLang')); ?></span>
						<select class="select" name="langue" id="quote-langue">
							<option value="fr" <?php selected($langue, 'fr'); ?>><?php grosbois_e('quote.french'); ?></option>
							<option value="en" <?php selected($langue, 'en'); ?>><?php grosbois_e('quote.englishRequest'); ?></option>
						</select>
					</label>
					<div id="quote-booking-fields" class="stack" <?php echo $info ? 'hidden' : ''; ?>>
						<div class="cols-2">
							<label class="field"><span class="field-label"><?php grosbois_e('quote.date'); ?> <span class="text-brique">*</span></span>
								<input class="input" type="date" name="date" id="quote-date" value="<?php echo esc_attr(grosbois_old('date')); ?>">
								<?php grosbois_field_error('date'); ?>
							</label>
							<label class="choice-card"><input class="checkbox" type="checkbox" name="flexible" value="1" <?php checked(grosbois_old('flexible'), '1'); ?>><span><?php grosbois_e('quote.flexible'); ?></span></label>
							<label class="field"><span class="field-label"><?php grosbois_e('quote.startTime'); ?></span><input class="input" type="time" name="heureDebut" value="<?php echo esc_attr(grosbois_old('heureDebut', '10:00')); ?>"></label>
							<label class="field"><span class="field-label"><?php grosbois_e('quote.endTime'); ?></span><input class="input" type="time" name="heureFin" value="<?php echo esc_attr(grosbois_old('heureFin', '17:00')); ?>"></label>
							<label class="field"><span class="field-label"><span id="quote-label-adultes"><?php echo esc_html($school ? grosbois_t('quote.accompanists') : grosbois_t('quote.adults')); ?></span> <span class="text-brique">*</span></span>
								<input class="input" type="number" name="adultes" id="quote-adultes" min="0" step="1" value="<?php echo esc_attr(grosbois_old('adultes', '10')); ?>">
							</label>
							<label class="field"><span class="field-label" id="quote-label-enfants"><?php echo esc_html($school ? grosbois_t('quote.students') : grosbois_t('quote.children')); ?></span>
								<input class="input" type="number" name="enfants" id="quote-enfants" min="0" step="1" value="<?php echo esc_attr(grosbois_old('enfants', '0')); ?>">
							</label>
							<?php grosbois_field_error('participants'); ?>
						</div>
						<label class="choice-card"><input class="checkbox" type="checkbox" name="guide" value="1" <?php checked(grosbois_old('guide'), '1'); ?>><span><?php grosbois_e('quote.guide'); ?></span></label>
						<label class="choice-card"><input class="checkbox" type="checkbox" name="livret" value="1" <?php checked(grosbois_old('livret'), '1'); ?>><span><?php grosbois_e('quote.booklet'); ?></span></label>
						<label class="choice-card"><input class="checkbox" type="checkbox" name="restauration" value="1" <?php checked(grosbois_old('restauration'), '1'); ?>><span><?php grosbois_e('quote.catering'); ?></span></label>
					</div>
					<div id="quote-school" class="stack" <?php echo $school ? '' : 'hidden'; ?>>
						<p><a href="<?php echo esc_url(grosbois_template_url('page-templates/scolaires.php')); ?>"><?php grosbois_e('quote.schoolLink'); ?></a></p>
						<label class="field"><span class="field-label"><?php grosbois_e('quote.structure'); ?> *</span><input class="input" name="structure" id="quote-structure" value="<?php echo esc_attr(grosbois_old('structure')); ?>"><?php grosbois_field_error('structure'); ?></label>
						<label class="field"><span class="field-label"><?php grosbois_e('quote.billingStreet'); ?> *</span><input class="input" name="adresseFacturation" id="quote-adresse" value="<?php echo esc_attr(grosbois_old('adresseFacturation')); ?>"><?php grosbois_field_error('adresse'); ?></label>
						<div class="cols-2">
							<label class="field"><span class="field-label"><?php grosbois_e('quote.postalCode'); ?> *</span><input class="input" name="codePostal" id="quote-cp" value="<?php echo esc_attr(grosbois_old('codePostal')); ?>"><?php grosbois_field_error('cp'); ?></label>
							<label class="field"><span class="field-label"><?php grosbois_e('quote.city'); ?> *</span><input class="input" name="ville" id="quote-ville" value="<?php echo esc_attr(grosbois_old('ville')); ?>"><?php grosbois_field_error('ville'); ?></label>
						</div>
						<p class="font-display" style="font-size:1.25rem;"><?php grosbois_e('quote.onsiteTitle'); ?></p>
						<label class="field"><span class="field-label"><?php grosbois_e('quote.onsiteName'); ?> *</span><input class="input" name="surplaceNom" id="quote-surplace-nom" value="<?php echo esc_attr(grosbois_old('surplaceNom')); ?>"><?php grosbois_field_error('surplace-nom'); ?></label>
						<div class="cols-2">
							<label class="field"><span class="field-label"><?php grosbois_e('quote.onsitePhone'); ?> *</span><input class="input" type="tel" name="surplaceTel" id="quote-surplace-tel" value="<?php echo esc_attr(grosbois_old('surplaceTel')); ?>"><?php grosbois_field_error('surplace-tel'); ?></label>
							<label class="field"><span class="field-label"><?php grosbois_e('quote.onsiteEmail'); ?> *</span><input class="input" type="email" name="surplaceEmail" id="quote-surplace-email" value="<?php echo esc_attr(grosbois_old('surplaceEmail')); ?>"><?php grosbois_field_error('surplace-email'); ?></label>
						</div>
						<div class="cols-2">
							<label class="field"><span class="field-label"><?php grosbois_e('quote.level'); ?> *</span>
								<select class="select" name="niveau" id="quote-niveau">
									<option value=""><?php grosbois_e('quote.chooseOption'); ?></option>
									<?php foreach (['maternelle' => 'quote.levelNursery', 'primaire' => 'quote.levelPrimary', 'college' => 'quote.levelMiddle', 'lycee' => 'quote.levelHigh'] as $value => $key) : ?>
										<option value="<?php echo esc_attr($value); ?>" <?php selected($niveau, $value); ?>><?php grosbois_e($key); ?></option>
									<?php endforeach; ?>
								</select>
								<?php grosbois_field_error('niveau'); ?>
							</label>
							<label class="field"><span class="field-label"><?php grosbois_e('quote.className'); ?> *</span><input class="input" name="classe" id="quote-classe" value="<?php echo esc_attr(grosbois_old('classe')); ?>"><?php grosbois_field_error('classe'); ?></label>
							<label class="field"><span class="field-label"><?php grosbois_e('quote.classCount'); ?> *</span><input class="input" type="number" min="1" name="nbClasses" id="quote-nb-classes" value="<?php echo esc_attr(grosbois_old('nbClasses')); ?>"><?php grosbois_field_error('nb-classes'); ?></label>
							<label class="field"><span class="field-label"><?php grosbois_e('quote.locomotion'); ?> *</span>
								<select class="select" name="locomotion" id="quote-locomotion">
									<option value=""><?php grosbois_e('quote.chooseOption'); ?></option>
									<?php foreach (['autocar' => 'quote.locoCoach', 'voiture' => 'quote.locoCar', 'transports' => 'quote.locoTransit', 'pied' => 'quote.locoFoot', 'autre' => 'quote.locoOther'] as $value => $key) : ?>
										<option value="<?php echo esc_attr($value); ?>" <?php selected(grosbois_old('locomotion'), $value); ?>><?php grosbois_e($key); ?></option>
									<?php endforeach; ?>
								</select>
								<?php grosbois_field_error('locomotion'); ?>
							</label>
						</div>
						<label class="field"><span class="field-label"><?php grosbois_e('quote.visitWish'); ?> *</span>
							<select class="select" name="visite" id="quote-visite">
								<option value=""><?php grosbois_e('quote.chooseOption'); ?></option>
								<?php foreach ($visits as $visit) : ?>
									<option value="<?php echo esc_attr($visit['id']); ?>" <?php selected(grosbois_old('visite'), $visit['id']); ?>><?php echo esc_html($visit['label']); ?></option>
								<?php endforeach; ?>
							</select>
							<?php grosbois_field_error('visite'); ?>
						</label>
						<fieldset id="quote-atelier-block" <?php echo $niveau === 'lycee' ? 'hidden' : ''; ?>>
							<legend class="field-label"><?php grosbois_e('quote.workshopQuestion'); ?> *</legend>
							<label class="choice-card"><input class="checkbox" type="radio" name="atelier" value="oui" <?php checked(grosbois_old('atelier'), 'oui'); ?>><span><?php grosbois_e('quote.yes'); ?></span></label>
							<label class="choice-card"><input class="checkbox" type="radio" name="atelier" value="non" <?php checked(grosbois_old('atelier'), 'non'); ?>><span><?php grosbois_e('quote.no'); ?></span></label>
							<?php grosbois_field_error('atelier'); ?>
							<label class="field" id="quote-atelier-choix-field" <?php echo grosbois_old('atelier') === 'oui' ? '' : 'hidden'; ?>>
								<span class="field-label"><?php grosbois_e('quote.workshop'); ?> *</span>
								<select class="select" name="atelierChoix" id="quote-atelier-choix">
									<option value=""><?php grosbois_e('quote.chooseOption'); ?></option>
									<?php foreach ($workshops as $workshop) : ?>
										<option value="<?php echo esc_attr($workshop['id']); ?>" <?php selected(grosbois_old('atelierChoix'), $workshop['id']); ?>><?php echo esc_html($workshop['label']); ?></option>
									<?php endforeach; ?>
								</select>
								<?php grosbois_field_error('atelier-choix'); ?>
							</label>
						</fieldset>
						<fieldset>
							<legend class="field-label"><?php grosbois_e('quote.meal'); ?> *</legend>
							<?php foreach (['afasec' => 'quote.mealAfasec', 'pique-nique' => 'quote.mealPicnic', 'aucun' => 'quote.mealNone'] as $value => $key) : ?>
								<label class="choice-card"><input class="checkbox" type="radio" name="repas" value="<?php echo esc_attr($value); ?>" <?php checked(grosbois_old('repas'), $value); ?>><span><?php grosbois_e($key); ?></span></label>
							<?php endforeach; ?>
							<p id="quote-afasec-hint" class="field-hint" <?php echo grosbois_old('repas') === 'afasec' ? '' : 'hidden'; ?>><?php grosbois_e('quote.mealAfasecHint'); ?></p>
							<?php grosbois_field_error('repas'); ?>
						</fieldset>
					</div>
				</fieldset>
				<fieldset class="stack">
					<legend class="font-display" style="font-size:1.5rem;"><?php grosbois_e('quote.contact'); ?></legend>
					<div class="cols-2">
						<label class="field"><span class="field-label"><?php grosbois_e('quote.firstName'); ?> *</span><input class="input" name="prenom" id="quote-prenom" value="<?php echo esc_attr(grosbois_old('prenom')); ?>" autocomplete="given-name"><?php grosbois_field_error('prenom'); ?></label>
						<label class="field"><span class="field-label"><?php grosbois_e('quote.lastName'); ?> *</span><input class="input" name="nom" id="quote-nom" value="<?php echo esc_attr(grosbois_old('nom')); ?>" autocomplete="family-name"><?php grosbois_field_error('nom'); ?></label>
						<label class="field"><span class="field-label"><?php grosbois_e('quote.email'); ?> *</span><input class="input" type="email" name="email" id="quote-email" value="<?php echo esc_attr(grosbois_old('email')); ?>" autocomplete="email"><?php grosbois_field_error('email'); ?></label>
						<label class="field"><span class="field-label"><?php grosbois_e('quote.phone'); ?> *</span><input class="input" type="tel" name="telephone" id="quote-telephone" value="<?php echo esc_attr(grosbois_old('telephone')); ?>" autocomplete="tel"><?php grosbois_field_error('telephone'); ?></label>
					</div>
					<div id="quote-org-fields" class="cols-2" <?php echo $school ? 'hidden' : ''; ?>>
						<label class="choice-card"><input class="checkbox" type="radio" name="organisation" value="particulier" <?php checked(grosbois_old('organisation', 'particulier'), 'particulier'); ?>><span><?php grosbois_e('quote.individual'); ?></span></label>
						<label class="choice-card"><input class="checkbox" type="radio" name="organisation" value="organisation" <?php checked(grosbois_old('organisation', 'particulier'), 'organisation'); ?>><span><?php grosbois_e('quote.organisation'); ?></span></label>
					</div>
					<label class="field" id="quote-raison-field" <?php echo grosbois_old('organisation') === 'organisation' ? '' : 'hidden'; ?>>
						<span class="field-label"><?php grosbois_e('quote.companyName'); ?></span>
						<input class="input" name="raisonSociale" value="<?php echo esc_attr(grosbois_old('raisonSociale')); ?>">
					</label>
					<label class="field" id="quote-billing-field" <?php echo $school ? 'hidden' : ''; ?>>
						<span class="field-label"><?php grosbois_e('quote.billing'); ?></span>
						<input class="input" name="facturation" value="<?php echo esc_attr(grosbois_old('facturation')); ?>">
						<span class="field-hint"><?php grosbois_e('quote.billingHint'); ?></span>
					</label>
					<label class="field" id="quote-siret-field">
						<span class="field-label"><?php grosbois_e('quote.siret'); ?></span>
						<input class="input" name="siret" inputmode="numeric" value="<?php echo esc_attr(grosbois_old('siret')); ?>">
						<span class="field-hint"><?php grosbois_e('quote.siretHint'); ?></span>
					</label>
				</fieldset>
				<label class="field"><span class="field-label"><?php grosbois_e('quote.message'); ?></span><textarea class="textarea" name="message" id="quote-message" maxlength="2000"><?php echo esc_textarea(grosbois_old('message')); ?></textarea><?php grosbois_field_error('message'); ?></label>
				<label class="choice-card"><input class="checkbox" type="checkbox" name="rgpd" id="quote-rgpd" value="1" <?php checked(grosbois_old('rgpd'), '1'); ?>><span><?php echo esc_html(grosbois_ui('consent')); ?> <span class="text-brique">*</span></span></label>
				<?php grosbois_field_error('rgpd'); ?>
				<div id="quote-summary-error" role="alert" tabindex="-1" hidden></div>
				<button type="submit" class="btn btn-cta btn-lg" id="quote-submit"><?php echo esc_html($info ? grosbois_t('quote.submitQuestion') : grosbois_t('quote.submit')); ?></button>
			</form>
			<div id="quote-result" class="mt-6" hidden>
				<p class="badge badge-provisional"><?php echo esc_html(grosbois_mention()); ?></p>
				<h2 id="quote-result-title" class="mt-3" tabindex="-1"></h2>
				<p id="quote-result-lead" class="mt-2"></p>
				<dl id="quote-result-meta" class="cols-2 mt-6"></dl>
				<div id="quote-result-table-wrap" class="mt-6" hidden>
					<table class="quote-table">
						<thead><tr><th><?php grosbois_e('quote.colItem'); ?></th><th><?php grosbois_e('quote.colDetail'); ?></th><th><?php grosbois_e('quote.colAmount'); ?></th></tr></thead>
						<tbody id="quote-result-lines"></tbody>
						<tfoot id="quote-result-totals"></tfoot>
					</table>
				</div>
				<p id="quote-result-mention" class="mt-4"></p>
				<div class="cluster mt-6">
					<button type="button" class="btn btn-cta btn-lg" id="quote-send"><?php echo esc_html(grosbois_ui('send')); ?></button>
					<button type="button" class="btn btn-outline" id="quote-edit"><?php grosbois_e('quote.edit'); ?></button>
				</div>
			</div>
			<noscript><p class="mt-4"><?php echo esc_html(grosbois_lang() === 'en' ? 'Without JavaScript the request is still saved. The summary is shown after it is sent.' : 'Sans JavaScript, la demande est tout de même enregistrée. Le récapitulatif s’affiche après l’envoi.'); ?></p></noscript>
		</div>
		<aside class="sticky-aside" style="border:1px solid var(--color-setf-blue-light);background:var(--color-setf-grey-light);border-radius:var(--radius-md);padding:1.25rem;">
			<h2 id="quote-aside-title" class="font-display" style="font-size:1.25rem;"><?php echo esc_html($info ? grosbois_t('quote.asideTitleQuestion') : grosbois_t('quote.asideTitle')); ?></h2>
			<ul class="mt-3" style="padding-left:1.2rem;">
				<li id="quote-aside-1"><?php echo esc_html(grosbois_ui('aside1')); ?></li>
				<li id="quote-aside-2"><?php echo esc_html(grosbois_ui('aside2')); ?></li>
				<li id="quote-aside-3"><?php echo esc_html(grosbois_ui('aside3')); ?></li>
			</ul>
		</aside>
	</div>
</section>
