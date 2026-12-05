<?php
/**
 * Enregistrement d’une demande (admin-post, visiteurs non connectés compris).
 *
 * @package Grosbois
 */

defined('ABSPATH') || exit;

function grosbois_next_numero(): string {
	$day = wp_date('Ymd');
	$option = 'grosbois_seq_' . $day;
	$n = (int) get_option($option, 0);
	do {
		$n++;
		update_option($option, $n, false);
		$numero = sprintf('DG-%s-%04d', $day, $n);
		$exists = get_posts([
			'post_type' => 'demande',
			'post_status' => 'any',
			'name' => sanitize_title($numero),
			'posts_per_page' => 1,
			'fields' => 'ids',
		]);
	} while ($exists);
	return $numero;
}

function grosbois_posted_string(string $key): string {
	if (! isset($_POST[$key])) {
		return '';
	}
	return sanitize_text_field(wp_unslash($_POST[$key]));
}

function grosbois_posted_message(): string {
	if (! isset($_POST['message'])) {
		return '';
	}
	return sanitize_textarea_field(wp_unslash($_POST['message']));
}

function grosbois_posted_checked(string $key): bool {
	return isset($_POST[$key]) && (string) wp_unslash($_POST[$key]) !== '';
}

function grosbois_label_from_catalog(string $level, string $kind, string $id): string {
	$catalog = grosbois_school_catalog();
	foreach ($catalog[$level][$kind] ?? [] as $item) {
		if ($item['id'] === $id) {
			return (string) $item['label'];
		}
	}
	return '';
}

function grosbois_collect_demande(): array|WP_Error {
	$ip = isset($_SERVER['REMOTE_ADDR']) ? (string) $_SERVER['REMOTE_ADDR'] : '0';
	$rate_key = 'gb_rl_' . md5($ip);
	$count = (int) get_transient($rate_key);
	if ($count > 20) {
		return new WP_Error('rate', grosbois_ui('rate'));
	}
	set_transient($rate_key, $count + 1, HOUR_IN_SECONDS);

	$errors = [];
	$parcours = grosbois_posted_string('parcours');
	if ($parcours === 'renseignement') {
		$motif = 'renseignement';
		$type = 'visite-groupe';
	} elseif (in_array($parcours, ['visite-groupe', 'visite-scolaire', 'privatisation'], true)) {
		$motif = 'reservation';
		$type = $parcours;
	} else {
		$motif = grosbois_posted_string('motif');
		$type = grosbois_posted_string('type');
		if ($type === 'visite-entreprise') {
			$type = 'privatisation';
		}
		if ($type === 'visite-individuelle') {
			$type = '';
		}
	}
	if ($motif !== 'renseignement' && $motif !== 'reservation') {
		$errors['motif'] = grosbois_t('quote.errReason');
	}
	if (! in_array($type, grosbois_quote_types(), true)) {
		$type = '';
		$errors['type'] = grosbois_t('quote.errSummary', ['fields' => grosbois_t('quote.type')]);
	}
	$espace = grosbois_posted_string('espace');
	$langue = grosbois_posted_string('langue');
	if ($langue !== 'en') {
		$langue = 'fr';
	}
	$date = grosbois_posted_string('date');
	if ($motif === 'reservation' && $type === 'privatisation' && $espace === '') {
		$errors['espace'] = grosbois_t('quote.errVenue');
	}
	if ($motif === 'reservation' && ! preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
		$errors['date'] = grosbois_t('quote.errDate');
	}
	$adultes = max(0, (int) grosbois_posted_string('adultes'));
	$enfants = max(0, (int) grosbois_posted_string('enfants'));
	if ($motif === 'reservation' && ($adultes + $enfants) < 1) {
		$errors['participants'] = grosbois_t('quote.errPeople');
	}
	$prenom = grosbois_posted_string('prenom');
	$nom = grosbois_posted_string('nom');
	$email = sanitize_email(grosbois_posted_string('email'));
	$telephone = grosbois_posted_string('telephone');
	if (strlen($prenom) < 2) {
		$errors['prenom'] = grosbois_t('quote.errFirst');
	}
	if (strlen($nom) < 2) {
		$errors['nom'] = grosbois_t('quote.errLast');
	}
	if (! is_email($email)) {
		$errors['email'] = grosbois_t('quote.errEmail');
	}
	if (strlen(preg_replace('/\D/', '', $telephone)) < 8) {
		$errors['telephone'] = grosbois_t('quote.errPhone');
	}
	$message = grosbois_posted_message();
	if (strlen($message) > 2000) {
		$message = substr($message, 0, 2000);
	}
	if ($motif === 'renseignement' && strlen($message) < 10) {
		$errors['message'] = grosbois_t('quote.errMessage');
	}
	if (! grosbois_posted_checked('rgpd')) {
		$errors['rgpd'] = grosbois_t('quote.errConsent');
	}

	$school = $motif === 'reservation' && $type === 'visite-scolaire';
	$structure = grosbois_posted_string('structure');
	$adresse = grosbois_posted_string('adresseFacturation');
	$code_postal = grosbois_posted_string('codePostal');
	$ville = grosbois_posted_string('ville');
	$surplace_nom = grosbois_posted_string('surplaceNom');
	$surplace_tel = grosbois_posted_string('surplaceTel');
	$surplace_email = sanitize_email(grosbois_posted_string('surplaceEmail'));
	$niveau = grosbois_posted_string('niveau');
	$classe = grosbois_posted_string('classe');
	$nb_classes = (int) grosbois_posted_string('nbClasses');
	$locomotion = grosbois_posted_string('locomotion');
	$visite = grosbois_posted_string('visite');
	$atelier = grosbois_posted_string('atelier');
	$atelier_choix = grosbois_posted_string('atelierChoix');
	$repas = grosbois_posted_string('repas');
	$ids = grosbois_school_ids();
	$loco_ok = ['autocar', 'voiture', 'transports', 'pied', 'autre'];
	$repas_ok = ['afasec', 'pique-nique', 'aucun'];

	if ($school) {
		if (strlen($structure) < 2) {
			$errors['structure'] = grosbois_t('quote.errStructure');
		}
		if (strlen($adresse) < 2) {
			$errors['adresse'] = grosbois_t('quote.errAddress');
		}
		if (strlen($code_postal) < 4) {
			$errors['cp'] = grosbois_t('quote.errPostcode');
		}
		if (strlen($ville) < 2) {
			$errors['ville'] = grosbois_t('quote.errCity');
		}
		if (strlen($surplace_nom) < 2) {
			$errors['surplace-nom'] = grosbois_t('quote.errOnsiteName');
		}
		if (strlen(preg_replace('/\D/', '', $surplace_tel)) < 8) {
			$errors['surplace-tel'] = grosbois_t('quote.errOnsitePhone');
		}
		if (! is_email($surplace_email)) {
			$errors['surplace-email'] = grosbois_t('quote.errOnsiteEmail');
		}
		if (! isset($ids[$niveau])) {
			$errors['niveau'] = grosbois_t('quote.errLevel');
		}
		if ($classe === '') {
			$errors['classe'] = grosbois_t('quote.errClass');
		}
		if ($nb_classes < 1) {
			$errors['nb-classes'] = grosbois_t('quote.errClassCount');
		}
		if (! in_array($locomotion, $loco_ok, true)) {
			$errors['locomotion'] = grosbois_t('quote.errLocomotion');
		}
		if (! isset($ids[$niveau]) || ! in_array($visite, $ids[$niveau]['visits'], true)) {
			$errors['visite'] = grosbois_t('quote.errVisit');
		}
		$lycee = $niveau === 'lycee';
		if (! $lycee && $atelier !== 'oui' && $atelier !== 'non') {
			$errors['atelier'] = grosbois_t('quote.errWorkshopChoice');
		}
		if (! $lycee && $atelier === 'oui' && (! isset($ids[$niveau]) || ! in_array($atelier_choix, $ids[$niveau]['workshops'], true))) {
			$errors['atelier-choix'] = grosbois_t('quote.errWorkshop');
		}
		if (! in_array($repas, $repas_ok, true)) {
			$errors['repas'] = grosbois_t('quote.errMeal');
		}
	}

	$organisation = grosbois_posted_string('organisation') === 'organisation' ? 'organisation' : 'particulier';
	$heure_debut = grosbois_posted_string('heureDebut');
	$heure_fin = grosbois_posted_string('heureFin');
	if ($heure_debut !== '' && ! preg_match('/^\d{2}:\d{2}$/', $heure_debut)) {
		$heure_debut = '';
	}
	if ($heure_fin !== '' && ! preg_match('/^\d{2}:\d{2}$/', $heure_fin)) {
		$heure_fin = '';
	}

	$old = [
		'parcours' => $parcours,
		'motif' => $motif,
		'type' => $type,
		'espace' => $espace,
		'langue' => $langue,
		'date' => $date,
		'flexible' => grosbois_posted_checked('flexible') ? '1' : '',
		'heureDebut' => $heure_debut,
		'heureFin' => $heure_fin,
		'adultes' => (string) $adultes,
		'enfants' => (string) $enfants,
		'guide' => grosbois_posted_checked('guide') ? '1' : '',
		'livret' => grosbois_posted_checked('livret') ? '1' : '',
		'restauration' => grosbois_posted_checked('restauration') ? '1' : '',
		'prenom' => $prenom,
		'nom' => $nom,
		'email' => grosbois_posted_string('email'),
		'telephone' => $telephone,
		'organisation' => $organisation,
		'raisonSociale' => grosbois_posted_string('raisonSociale'),
		'facturation' => grosbois_posted_string('facturation'),
		'siret' => grosbois_posted_string('siret'),
		'message' => $message,
		'rgpd' => grosbois_posted_checked('rgpd') ? '1' : '',
		'structure' => $structure,
		'adresseFacturation' => $adresse,
		'codePostal' => $code_postal,
		'ville' => $ville,
		'surplaceNom' => $surplace_nom,
		'surplaceTel' => $surplace_tel,
		'surplaceEmail' => grosbois_posted_string('surplaceEmail'),
		'niveau' => $niveau,
		'classe' => $classe,
		'nbClasses' => $nb_classes > 0 ? (string) $nb_classes : '',
		'locomotion' => $locomotion,
		'visite' => $visite,
		'atelier' => $atelier,
		'atelierChoix' => $atelier_choix,
		'repas' => $repas,
	];

	if ($errors) {
		return new WP_Error('invalid', grosbois_ui('invalid'), ['errors' => $errors, 'old' => $old]);
	}

	$espace_nom = '';
	if ($espace !== '') {
		$posts = get_posts([
			'post_type' => 'espace',
			'name' => $espace,
			'post_status' => 'publish',
			'posts_per_page' => 1,
		]);
		if ($posts) {
			$espace_nom = grosbois_espace_nom($posts[0]);
		} else {
			$tarifs = grosbois_tarifs();
			$entry = $tarifs['privatisation'][$espace] ?? null;
			$espace_nom = is_array($entry) ? grosbois_named($entry, grosbois_lang()) : '';
		}
	}

	$quote_lang = grosbois_lang();
	$quote = grosbois_compute_quote([
		'motif' => $motif,
		'type' => $type,
		'espaceId' => $espace,
		'adultes' => $adultes,
		'enfants' => $enfants,
		'guide' => $old['guide'] === '1',
		'livret' => $old['livret'] === '1',
		'restauration' => $old['restauration'] === '1',
	], $quote_lang);

	$repas_labels = [
		'afasec' => grosbois_t('quote.mealAfasec'),
		'pique-nique' => grosbois_t('quote.mealPicnic'),
		'aucun' => grosbois_t('quote.mealNone'),
	];

	return [
		'fields' => [
			'contexte' => grosbois_posted_string('contexte') === 'privatisation' ? 'privatisation' : 'visite',
			'motif' => $motif,
			'type' => $type,
			'espace' => $espace,
			'espace_nom' => $espace_nom,
			'langue' => $langue,
			'date' => $date,
			'heure_debut' => $heure_debut,
			'heure_fin' => $heure_fin,
			'flexible' => $old['flexible'] === '1' ? '1' : '0',
			'adultes' => (string) $adultes,
			'enfants' => (string) $enfants,
			'guide' => $old['guide'] === '1' ? '1' : '0',
			'livret' => $old['livret'] === '1' ? '1' : '0',
			'restauration' => $old['restauration'] === '1' ? '1' : '0',
			'prenom' => $prenom,
			'nom' => $nom,
			'email' => $email,
			'telephone' => $telephone,
			'organisation' => $organisation,
			'raison_sociale' => grosbois_posted_string('raisonSociale'),
			'facturation' => grosbois_posted_string('facturation'),
			'siret' => preg_replace('/\D/', '', grosbois_posted_string('siret')) ?: '',
			'message' => $message,
			'rgpd' => '1',
			'structure' => $school ? $structure : '',
			'adresse' => $school ? $adresse : '',
			'code_postal' => $school ? $code_postal : '',
			'ville' => $school ? $ville : '',
			'surplace_nom' => $school ? $surplace_nom : '',
			'surplace_tel' => $school ? $surplace_tel : '',
			'surplace_email' => $school ? $surplace_email : '',
			'niveau' => $school ? $niveau : '',
			'classe' => $school ? $classe : '',
			'nb_classes' => $school ? (string) $nb_classes : '',
			'locomotion' => $school ? $locomotion : '',
			'visite' => $school ? $visite : '',
			'visite_libelle' => $school ? grosbois_label_from_catalog($niveau, 'visits', $visite) : '',
			'atelier' => $school ? $atelier : '',
			'atelier_choix' => $school && $atelier === 'oui' ? $atelier_choix : '',
			'atelier_libelle' => $school && $atelier === 'oui' ? grosbois_label_from_catalog($niveau, 'workshops', $atelier_choix) : '',
			'repas' => $school ? $repas : '',
			'repas_libelle' => $school ? ($repas_labels[$repas] ?? '') : '',
		],
		'devis' => $quote,
	];
}

function grosbois_handle_demande(): void {
	if (! isset($_POST['grosbois_demande_nonce']) || ! wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['grosbois_demande_nonce'])), 'grosbois_demande')) {
		wp_die(esc_html__('Jeton de formulaire invalide.', 'grosbois'), '', ['response' => 403]);
	}
	$redirect = wp_validate_redirect(isset($_POST['redirect']) ? esc_url_raw(wp_unslash($_POST['redirect'])) : '', home_url('/'));
	$result = grosbois_collect_demande();
	if (is_wp_error($result)) {
		$data = $result->get_error_data();
		$token = wp_generate_password(20, false, false);
		set_transient('gb_err_' . $token, [
			'errors' => is_array($data) ? ($data['errors'] ?? []) : [],
			'old' => is_array($data) ? ($data['old'] ?? []) : [],
			'message' => $result->get_error_message(),
		], 15 * MINUTE_IN_SECONDS);
		wp_safe_redirect(add_query_arg('demande_err', $token, $redirect));
		exit;
	}

	$numero = grosbois_next_numero();
	$person = $result['fields']['prenom'] . ' ' . $result['fields']['nom'];
	$post_id = wp_insert_post([
		'post_type' => 'demande',
		'post_status' => 'recue',
		'post_title' => $numero . ' — ' . $person,
		'post_name' => sanitize_title($numero),
	], true);
	if (is_wp_error($post_id)) {
		$token = wp_generate_password(20, false, false);
		set_transient('gb_err_' . $token, [
			'errors' => [],
			'old' => [],
			'message' => grosbois_ui('invalid'),
		], 15 * MINUTE_IN_SECONDS);
		wp_safe_redirect(add_query_arg('demande_err', $token, $redirect));
		exit;
	}

	foreach ($result['fields'] as $key => $value) {
		update_post_meta($post_id, $key, $value);
	}
	update_post_meta($post_id, 'numero', $numero);
	if ($result['devis']) {
		$result['devis']['numero'] = $numero;
		grosbois_update_json_meta($post_id, 'devis', $result['devis']);
	} else {
		update_post_meta($post_id, 'devis', '');
	}

	$token = wp_generate_password(20, false, false);
	set_transient('gb_ok_' . $token, (int) $post_id, 30 * MINUTE_IN_SECONDS);
	wp_safe_redirect(add_query_arg('demande_ok', $token, $redirect));
	exit;
}
add_action('admin_post_nopriv_grosbois_demande', 'grosbois_handle_demande');
add_action('admin_post_grosbois_demande', 'grosbois_handle_demande');

function grosbois_form_state(): array {
	static $state = null;
	if ($state !== null) {
		return $state;
	}
	$state = ['errors' => [], 'old' => [], 'message' => ''];
	if (empty($_GET['demande_err'])) {
		return $state;
	}
	$token = sanitize_text_field(wp_unslash($_GET['demande_err']));
	$data = get_transient('gb_err_' . $token);
	if (is_array($data)) {
		$state = array_merge($state, $data);
	}
	return $state;
}

function grosbois_old(string $key, string $default = ''): string {
	$old = grosbois_form_state()['old'];
	if (! is_array($old) || ! array_key_exists($key, $old)) {
		return $default;
	}
	return (string) $old[$key];
}

function grosbois_confirmation_post(): ?WP_Post {
	if (empty($_GET['demande_ok'])) {
		return null;
	}
	$token = sanitize_text_field(wp_unslash($_GET['demande_ok']));
	$id = (int) get_transient('gb_ok_' . $token);
	if (! $id) {
		return null;
	}
	$post = get_post($id);
	if (! $post instanceof WP_Post || $post->post_type !== 'demande') {
		return null;
	}
	return $post;
}
