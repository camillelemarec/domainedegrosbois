<?php
/**
 * Boîtes de saisie des champs, sans extension ACF.
 *
 * @package Grosbois
 */

defined('ABSPATH') || exit;

function grosbois_paragraphs_text(array $items, string $lang): string {
	$parts = [];
	foreach ($items as $item) {
		$text = trim(grosbois_pick(is_array($item) ? $item : ['fr' => (string) $item], $lang));
		if ($lang === 'en' && is_array($item)) {
			$text = trim((string) ($item['en'] ?? ''));
		}
		if ($lang === 'fr' && is_array($item)) {
			$text = trim((string) ($item['fr'] ?? ''));
		}
		if ($text !== '') {
			$parts[] = $text;
		}
	}
	return implode("\n\n", $parts);
}

function grosbois_pair_paragraphs(string $fr, string $en): array {
	$split = static function (string $text): array {
		$parts = preg_split("/\n\s*\n/", trim($text)) ?: [];
		return array_values(array_filter(array_map('trim', $parts), static function ($part) {
			return $part !== '';
		}));
	};
	$frs = $split($fr);
	$ens = $split($en);
	$count = max(count($frs), count($ens));
	$out = [];
	for ($i = 0; $i < $count; $i++) {
		$out[] = ['fr' => $frs[$i] ?? '', 'en' => $ens[$i] ?? ''];
	}
	return $out;
}

function grosbois_pair_lines(string $fr, string $en): array {
	$split = static function (string $text): array {
		$parts = preg_split("/\r\n|\n|\r/", $text) ?: [];
		return array_values(array_filter(array_map('trim', $parts), static function ($part) {
			return $part !== '';
		}));
	};
	$frs = $split($fr);
	$ens = $split($en);
	$count = max(count($frs), count($ens));
	$out = [];
	for ($i = 0; $i < $count; $i++) {
		$out[] = ['fr' => $frs[$i] ?? '', 'en' => $ens[$i] ?? ''];
	}
	return $out;
}

function grosbois_add_meta_boxes(): void {
	add_meta_box('grosbois-espace', __('Fiche espace', 'grosbois'), 'grosbois_espace_box', 'espace', 'normal', 'high');
	add_meta_box('grosbois-evenement', __('Fiche événement', 'grosbois'), 'grosbois_evenement_box', 'evenement', 'normal', 'high');
	add_meta_box('grosbois-demande', __('Demande', 'grosbois'), 'grosbois_demande_box', 'demande', 'normal', 'high');
}
add_action('add_meta_boxes', 'grosbois_add_meta_boxes');

function grosbois_textarea(string $name, string $value, int $rows = 4): void {
	echo '<textarea class="large-text" rows="' . (int) $rows . '" name="' . esc_attr($name) . '">' . esc_textarea($value) . '</textarea>';
}

function grosbois_espace_box(WP_Post $post): void {
	wp_nonce_field('grosbois_espace', 'grosbois_espace_nonce');
	$accroche = grosbois_meta_json($post->ID, 'accroche', ['fr' => '', 'en' => '']);
	$acces = grosbois_meta_json($post->ID, 'acces', ['fr' => '', 'en' => '']);
	$exploitant = grosbois_meta_json($post->ID, 'exploitant', []);
	$description = grosbois_meta_json($post->ID, 'description', []);
	$histoire = grosbois_meta_json($post->ID, 'histoire', []);
	$prestations = grosbois_meta_json($post->ID, 'prestations', []);
	$salles = grosbois_meta_json($post->ID, 'salles', []);
	$fiche = grosbois_meta_json($post->ID, 'fiche_technique', []);
	$temoignages = grosbois_meta_json($post->ID, 'temoignages', []);
	$galerie = grosbois_meta_json($post->ID, 'galerie', []);
	echo '<p><label>' . esc_html__('Ordre', 'grosbois') . '<br><input type="number" name="gb_ordre" value="' . esc_attr((string) get_post_meta($post->ID, 'ordre', true)) . '"></label></p>';
	echo '<p><label>' . esc_html__('Nom anglais', 'grosbois') . '<br><input class="large-text" type="text" name="gb_nom_en" value="' . esc_attr((string) get_post_meta($post->ID, 'nom_en', true)) . '"></label></p>';
	echo '<p><label>' . esc_html__('Surface', 'grosbois') . '<br><input class="regular-text" type="text" name="gb_surface" value="' . esc_attr((string) get_post_meta($post->ID, 'surface', true)) . '"></label></p>';
	echo '<p><label><input type="checkbox" name="gb_provisoire" value="1" ' . checked(get_post_meta($post->ID, 'provisoire', true) !== '0', true, false) . '> ' . esc_html__('Fiche provisoire', 'grosbois') . '</label></p>';
	echo '<p><label>' . esc_html__('Accroche (français)', 'grosbois') . '<br>';
	grosbois_textarea('gb_accroche_fr', (string) ($accroche['fr'] ?? ''), 2);
	echo '</label></p><p><label>' . esc_html__('Accroche (anglais)', 'grosbois') . '<br>';
	grosbois_textarea('gb_accroche_en', (string) ($accroche['en'] ?? ''), 2);
	echo '</label></p>';
	echo '<p><label>' . esc_html__('Description (français, un paragraphe par bloc séparé par une ligne vide)', 'grosbois') . '<br>';
	grosbois_textarea('gb_description_fr', grosbois_paragraphs_text($description, 'fr'), 8);
	echo '</label></p><p><label>' . esc_html__('Description (anglais)', 'grosbois') . '<br>';
	grosbois_textarea('gb_description_en', grosbois_paragraphs_text($description, 'en'), 8);
	echo '</label></p>';
	echo '<p><label>' . esc_html__('Histoire (français)', 'grosbois') . '<br>';
	grosbois_textarea('gb_histoire_fr', grosbois_paragraphs_text($histoire, 'fr'), 6);
	echo '</label></p><p><label>' . esc_html__('Histoire (anglais)', 'grosbois') . '<br>';
	grosbois_textarea('gb_histoire_en', grosbois_paragraphs_text($histoire, 'en'), 6);
	echo '</label></p>';
	echo '<p><label>' . esc_html__('Prestations (français, une par ligne)', 'grosbois') . '<br>';
	grosbois_textarea('gb_prestations_fr', grosbois_paragraphs_text($prestations, 'fr') ? str_replace("\n\n", "\n", grosbois_paragraphs_text($prestations, 'fr')) : '', 5);
	echo '</label></p>';
	echo '<p><label>' . esc_html__('Prestations (anglais, une par ligne)', 'grosbois') . '<br>';
	$en_lines = [];
	foreach ($prestations as $item) {
		if (is_array($item) && ($item['en'] ?? '') !== '') {
			$en_lines[] = $item['en'];
		}
	}
	grosbois_textarea('gb_prestations_en', implode("\n", $en_lines), 5);
	echo '</label></p>';
	echo '<p><label>' . esc_html__('Accès (français)', 'grosbois') . '<br>';
	grosbois_textarea('gb_acces_fr', (string) ($acces['fr'] ?? ''), 3);
	echo '</label></p><p><label>' . esc_html__('Accès (anglais)', 'grosbois') . '<br>';
	grosbois_textarea('gb_acces_en', (string) ($acces['en'] ?? ''), 3);
	echo '</label></p>';
	echo '<h3>' . esc_html__('Salles et jauges', 'grosbois') . '</h3><div id="gb-salles">';
	$salles = $salles ?: [[]];
	foreach ($salles as $salle) {
		grosbois_salle_row(is_array($salle) ? $salle : []);
	}
	echo '</div><p><button type="button" class="button" data-gb-add="gb-salle-template" data-gb-target="gb-salles">' . esc_html__('Ajouter une salle', 'grosbois') . '</button></p>';
	echo '<template id="gb-salle-template">';
	grosbois_salle_row([]);
	echo '</template>';
	echo '<h3>' . esc_html__('Fiche technique', 'grosbois') . '</h3><div id="gb-fiche">';
	$fiche = $fiche ?: [[]];
	foreach ($fiche as $row) {
		grosbois_fiche_row(is_array($row) ? $row : []);
	}
	echo '</div><p><button type="button" class="button" data-gb-add="gb-fiche-template" data-gb-target="gb-fiche">' . esc_html__('Ajouter une ligne', 'grosbois') . '</button></p>';
	echo '<template id="gb-fiche-template">';
	grosbois_fiche_row([]);
	echo '</template>';
	echo '<h3>' . esc_html__('Exploitant', 'grosbois') . '</h3>';
	$nom = is_array($exploitant['nom'] ?? null) ? $exploitant['nom'] : ['fr' => (string) ($exploitant['nom'] ?? ''), 'en' => ''];
	echo '<p><label>' . esc_html__('Nom (français)', 'grosbois') . '<br><input class="regular-text" name="gb_exploitant_nom_fr" value="' . esc_attr((string) ($nom['fr'] ?? '')) . '"></label></p>';
	echo '<p><label>' . esc_html__('Nom (anglais)', 'grosbois') . '<br><input class="regular-text" name="gb_exploitant_nom_en" value="' . esc_attr((string) ($nom['en'] ?? '')) . '"></label></p>';
	echo '<p><label>URL<br><input class="regular-text" name="gb_exploitant_url" value="' . esc_attr((string) ($exploitant['url'] ?? '')) . '"></label></p>';
	echo '<h3>' . esc_html__('Images (identifiants de la médiathèque)', 'grosbois') . '</h3>';
	foreach (['image_hero' => __('Image principale', 'grosbois'), 'image_vignette' => __('Vignette', 'grosbois'), 'image_scenographie' => __('Scénographie', 'grosbois')] as $key => $label) {
		$id = 'gb_' . $key;
		echo '<p><label>' . esc_html($label) . '<br><input id="' . esc_attr($id) . '" name="' . esc_attr($id) . '" value="' . esc_attr((string) get_post_meta($post->ID, $key, true)) . '"> ';
		echo '<button type="button" class="button" data-gb-media="' . esc_attr($id) . '">' . esc_html__('Choisir', 'grosbois') . '</button></label></p>';
	}
	$galerie_ids = array_map('strval', array_filter(array_map('absint', $galerie)));
	echo '<p><label>' . esc_html__('Galerie (identifiants séparés par des virgules)', 'grosbois') . '<br><input class="large-text" id="gb_galerie" name="gb_galerie" value="' . esc_attr(implode(',', $galerie_ids)) . '"> ';
	echo '<button type="button" class="button" data-gb-media="gb_galerie" data-gb-multiple="1">' . esc_html__('Ajouter', 'grosbois') . '</button></label></p>';
	echo '<h3>' . esc_html__('Témoignages', 'grosbois') . '</h3><div id="gb-temoignages">';
	foreach ($temoignages as $item) {
		grosbois_temoignage_row(is_array($item) ? $item : []);
	}
	echo '</div><p><button type="button" class="button" data-gb-add="gb-temoignage-template" data-gb-target="gb-temoignages">' . esc_html__('Ajouter un témoignage', 'grosbois') . '</button></p>';
	echo '<template id="gb-temoignage-template">';
	grosbois_temoignage_row([]);
	echo '</template>';
	echo '<p class="description">' . esc_html__('Le titre de la publication est le nom français de l’espace.', 'grosbois') . '</p>';
}

function grosbois_salle_row(array $salle): void {
	$nom = is_array($salle['nom'] ?? null) ? $salle['nom'] : ['fr' => '', 'en' => ''];
	$cap = is_array($salle['capacites'] ?? null) ? $salle['capacites'] : [];
	echo '<div data-gb-row style="border:1px solid #dcdcde;padding:8px;margin:8px 0;">';
	echo '<p><label>' . esc_html__('Nom (français)', 'grosbois') . ' <input name="gb_salle_nom_fr[]" value="' . esc_attr((string) ($nom['fr'] ?? '')) . '"></label> ';
	echo '<label>' . esc_html__('Nom (anglais)', 'grosbois') . ' <input name="gb_salle_nom_en[]" value="' . esc_attr((string) ($nom['en'] ?? '')) . '"></label> ';
	echo '<label>' . esc_html__('Surface', 'grosbois') . ' <input name="gb_salle_surface[]" value="' . esc_attr((string) ($salle['surface'] ?? '')) . '"></label></p><p>';
	foreach (['u' => 'U', 'theatre' => 'Théâtre', 'reunion' => 'Réunion', 'cabaret' => 'Cabaret', 'cocktail' => 'Cocktail'] as $key => $label) {
		$value = $cap[$key] ?? '';
		if ($value === null) {
			$value = '';
		}
		echo '<label>' . esc_html($label) . ' <input type="number" min="0" name="gb_salle_' . esc_attr($key) . '[]" value="' . esc_attr((string) $value) . '" style="width:5rem"></label> ';
	}
	echo '<button type="button" class="button-link-delete" data-gb-remove>' . esc_html__('Retirer', 'grosbois') . '</button></p></div>';
}

function grosbois_fiche_row(array $row): void {
	$label = is_array($row['label'] ?? null) ? $row['label'] : ['fr' => '', 'en' => ''];
	$valeur = is_array($row['valeur'] ?? null) ? $row['valeur'] : ['fr' => '', 'en' => ''];
	echo '<div data-gb-row style="margin:8px 0;">';
	echo '<input placeholder="' . esc_attr__('Libellé fr', 'grosbois') . '" name="gb_fiche_label_fr[]" value="' . esc_attr((string) ($label['fr'] ?? '')) . '"> ';
	echo '<input placeholder="' . esc_attr__('Libellé en', 'grosbois') . '" name="gb_fiche_label_en[]" value="' . esc_attr((string) ($label['en'] ?? '')) . '"> ';
	echo '<input placeholder="' . esc_attr__('Valeur fr', 'grosbois') . '" name="gb_fiche_valeur_fr[]" value="' . esc_attr((string) ($valeur['fr'] ?? '')) . '"> ';
	echo '<input placeholder="' . esc_attr__('Valeur en', 'grosbois') . '" name="gb_fiche_valeur_en[]" value="' . esc_attr((string) ($valeur['en'] ?? '')) . '"> ';
	echo '<button type="button" class="button-link-delete" data-gb-remove>' . esc_html__('Retirer', 'grosbois') . '</button></div>';
}

function grosbois_temoignage_row(array $item): void {
	$citation = is_array($item['citation'] ?? null) ? $item['citation'] : ['fr' => '', 'en' => ''];
	$auteur = $item['auteur'] ?? ['fr' => '', 'en' => ''];
	if (is_string($auteur)) {
		$auteur = ['fr' => $auteur, 'en' => ''];
	}
	echo '<div data-gb-row style="margin:8px 0;">';
	echo '<input class="large-text" placeholder="' . esc_attr__('Citation fr', 'grosbois') . '" name="gb_tem_fr[]" value="' . esc_attr((string) ($citation['fr'] ?? '')) . '"><br>';
	echo '<input class="large-text" placeholder="' . esc_attr__('Citation en', 'grosbois') . '" name="gb_tem_en[]" value="' . esc_attr((string) ($citation['en'] ?? '')) . '"><br>';
	echo '<input placeholder="' . esc_attr__('Auteur fr', 'grosbois') . '" name="gb_tem_auteur_fr[]" value="' . esc_attr((string) ($auteur['fr'] ?? '')) . '"> ';
	echo '<input placeholder="' . esc_attr__('Auteur en', 'grosbois') . '" name="gb_tem_auteur_en[]" value="' . esc_attr((string) ($auteur['en'] ?? '')) . '"> ';
	echo '<button type="button" class="button-link-delete" data-gb-remove>' . esc_html__('Retirer', 'grosbois') . '</button></div>';
}

function grosbois_posted_textarea(string $key): string {
	if (! isset($_POST[$key])) {
		return '';
	}
	return sanitize_textarea_field(wp_unslash($_POST[$key]));
}

function grosbois_posted_array(string $key): array {
	if (! isset($_POST[$key]) || ! is_array($_POST[$key])) {
		return [];
	}
	return array_map(static function ($value) {
		return sanitize_text_field(wp_unslash($value));
	}, wp_unslash($_POST[$key]));
}

function grosbois_save_espace(int $post_id): void {
	if (! isset($_POST['grosbois_espace_nonce']) || ! wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['grosbois_espace_nonce'])), 'grosbois_espace')) {
		return;
	}
	if (! current_user_can('edit_post', $post_id)) {
		return;
	}
	if (wp_is_post_autosave($post_id) || wp_is_post_revision($post_id)) {
		return;
	}
	update_post_meta($post_id, 'ordre', absint($_POST['gb_ordre'] ?? 0));
	update_post_meta($post_id, 'nom_en', sanitize_text_field(wp_unslash($_POST['gb_nom_en'] ?? '')));
	update_post_meta($post_id, 'surface', sanitize_text_field(wp_unslash($_POST['gb_surface'] ?? '')));
	update_post_meta($post_id, 'provisoire', isset($_POST['gb_provisoire']) ? '1' : '0');
	grosbois_update_json_meta($post_id, 'accroche', [
		'fr' => grosbois_posted_textarea('gb_accroche_fr'),
		'en' => grosbois_posted_textarea('gb_accroche_en'),
	]);
	grosbois_update_json_meta($post_id, 'acces', [
		'fr' => grosbois_posted_textarea('gb_acces_fr'),
		'en' => grosbois_posted_textarea('gb_acces_en'),
	]);
	grosbois_update_json_meta($post_id, 'description', grosbois_pair_paragraphs(grosbois_posted_textarea('gb_description_fr'), grosbois_posted_textarea('gb_description_en')));
	grosbois_update_json_meta($post_id, 'histoire', grosbois_pair_paragraphs(grosbois_posted_textarea('gb_histoire_fr'), grosbois_posted_textarea('gb_histoire_en')));
	grosbois_update_json_meta($post_id, 'prestations', grosbois_pair_lines(grosbois_posted_textarea('gb_prestations_fr'), grosbois_posted_textarea('gb_prestations_en')));
	$noms = grosbois_posted_array('gb_salle_nom_fr');
	$salles = [];
	foreach ($noms as $i => $nom) {
		$en = grosbois_posted_array('gb_salle_nom_en')[$i] ?? '';
		$surface = grosbois_posted_array('gb_salle_surface')[$i] ?? '';
		if ($nom === '' && $en === '' && $surface === '') {
			continue;
		}
		$cap = [];
		foreach (['u', 'theatre', 'reunion', 'cabaret', 'cocktail'] as $key) {
			$raw = grosbois_posted_array('gb_salle_' . $key)[$i] ?? '';
			$cap[$key] = $raw === '' ? null : (int) $raw;
		}
		$salles[] = ['nom' => ['fr' => $nom, 'en' => $en], 'surface' => $surface, 'capacites' => $cap];
	}
	grosbois_update_json_meta($post_id, 'salles', $salles);
	$labels = grosbois_posted_array('gb_fiche_label_fr');
	$fiche = [];
	foreach ($labels as $i => $label) {
		$row = [
			'label' => ['fr' => $label, 'en' => grosbois_posted_array('gb_fiche_label_en')[$i] ?? ''],
			'valeur' => ['fr' => grosbois_posted_array('gb_fiche_valeur_fr')[$i] ?? '', 'en' => grosbois_posted_array('gb_fiche_valeur_en')[$i] ?? ''],
		];
		if ($row['label']['fr'] === '' && $row['label']['en'] === '' && $row['valeur']['fr'] === '' && $row['valeur']['en'] === '') {
			continue;
		}
		$fiche[] = $row;
	}
	grosbois_update_json_meta($post_id, 'fiche_technique', $fiche);
	grosbois_update_json_meta($post_id, 'exploitant', [
		'nom' => [
			'fr' => sanitize_text_field(wp_unslash($_POST['gb_exploitant_nom_fr'] ?? '')),
			'en' => sanitize_text_field(wp_unslash($_POST['gb_exploitant_nom_en'] ?? '')),
		],
		'url' => esc_url_raw(wp_unslash($_POST['gb_exploitant_url'] ?? '')),
	]);
	foreach (['image_hero', 'image_vignette', 'image_scenographie'] as $key) {
		update_post_meta($post_id, $key, absint($_POST['gb_' . $key] ?? 0));
	}
	$galerie = array_values(array_filter(array_map('absint', explode(',', sanitize_text_field(wp_unslash($_POST['gb_galerie'] ?? ''))))));
	grosbois_update_json_meta($post_id, 'galerie', $galerie);
	$citations = grosbois_posted_array('gb_tem_fr');
	$temoignages = [];
	foreach ($citations as $i => $citation) {
		$item = [
			'citation' => ['fr' => $citation, 'en' => grosbois_posted_array('gb_tem_en')[$i] ?? ''],
			'auteur' => ['fr' => grosbois_posted_array('gb_tem_auteur_fr')[$i] ?? '', 'en' => grosbois_posted_array('gb_tem_auteur_en')[$i] ?? ''],
		];
		if ($item['citation']['fr'] === '' && $item['citation']['en'] === '') {
			continue;
		}
		$temoignages[] = $item;
	}
	grosbois_update_json_meta($post_id, 'temoignages', $temoignages);
}
add_action('save_post_espace', 'grosbois_save_espace');

function grosbois_evenement_box(WP_Post $post): void {
	wp_nonce_field('grosbois_evenement', 'grosbois_evenement_nonce');
	$lieu = grosbois_meta_json($post->ID, 'lieu', ['fr' => '', 'en' => '']);
	$detail = grosbois_meta_json($post->ID, 'prix_detail', ['fr' => '', 'en' => '']);
	$description = grosbois_meta_json($post->ID, 'description', ['fr' => '', 'en' => '']);
	$type = (string) get_post_meta($post->ID, 'type', true);
	$public = (string) get_post_meta($post->ID, 'public', true);
	echo '<p><label>' . esc_html__('Titre anglais', 'grosbois') . '<br><input class="large-text" name="gb_titre_en" value="' . esc_attr((string) get_post_meta($post->ID, 'titre_en', true)) . '"></label></p>';
	echo '<p><label>' . esc_html__('Type', 'grosbois') . '<br><select name="gb_type">';
	foreach (['visite-guidee' => 'Visite guidée', 'evenement' => 'Événement', 'journee-speciale' => 'Journée spéciale'] as $value => $label) {
		echo '<option value="' . esc_attr($value) . '" ' . selected($type, $value, false) . '>' . esc_html($label) . '</option>';
	}
	echo '</select></label></p>';
	echo '<p><label>' . esc_html__('Public', 'grosbois') . '<br><select name="gb_public">';
	foreach (['tout-public' => 'Tout public', 'famille' => 'Famille', 'groupe' => 'Groupes'] as $value => $label) {
		echo '<option value="' . esc_attr($value) . '" ' . selected($public, $value, false) . '>' . esc_html($label) . '</option>';
	}
	echo '</select></label></p>';
	echo '<p><label>' . esc_html__('Date de début', 'grosbois') . ' <input type="date" name="gb_date_debut" value="' . esc_attr((string) get_post_meta($post->ID, 'date_debut', true)) . '"></label> ';
	echo '<label>' . esc_html__('Date de fin', 'grosbois') . ' <input type="date" name="gb_date_fin" value="' . esc_attr((string) get_post_meta($post->ID, 'date_fin', true)) . '"></label></p>';
	echo '<p><label>' . esc_html__('Heure de début', 'grosbois') . ' <input type="time" name="gb_heure_debut" value="' . esc_attr((string) get_post_meta($post->ID, 'heure_debut', true)) . '"></label> ';
	echo '<label>' . esc_html__('Heure de fin', 'grosbois') . ' <input type="time" name="gb_heure_fin" value="' . esc_attr((string) get_post_meta($post->ID, 'heure_fin', true)) . '"></label></p>';
	echo '<p><label>' . esc_html__('Lieu (français)', 'grosbois') . '<br><input class="regular-text" name="gb_lieu_fr" value="' . esc_attr((string) ($lieu['fr'] ?? '')) . '"></label></p>';
	echo '<p><label>' . esc_html__('Lieu (anglais)', 'grosbois') . '<br><input class="regular-text" name="gb_lieu_en" value="' . esc_attr((string) ($lieu['en'] ?? '')) . '"></label></p>';
	echo '<p><label>' . esc_html__('Prix (vide = gratuit)', 'grosbois') . ' <input type="number" step="0.01" name="gb_prix" value="' . esc_attr((string) get_post_meta($post->ID, 'prix', true)) . '"></label></p>';
	echo '<p><label>' . esc_html__('Précision de prix (français)', 'grosbois') . '<br><input class="large-text" name="gb_prix_detail_fr" value="' . esc_attr((string) ($detail['fr'] ?? '')) . '"></label></p>';
	echo '<p><label>' . esc_html__('Précision de prix (anglais)', 'grosbois') . '<br><input class="large-text" name="gb_prix_detail_en" value="' . esc_attr((string) ($detail['en'] ?? '')) . '"></label></p>';
	echo '<p><label>' . esc_html__('Description (français)', 'grosbois') . '<br>';
	grosbois_textarea('gb_description_fr', (string) ($description['fr'] ?? ''), 5);
	echo '</label></p><p><label>' . esc_html__('Description (anglais)', 'grosbois') . '<br>';
	grosbois_textarea('gb_description_en', (string) ($description['en'] ?? ''), 5);
	echo '</label></p>';
	echo '<p><label>' . esc_html__('URL billetterie (non affichée en module)', 'grosbois') . '<br><input class="large-text" name="gb_url_billetterie" value="' . esc_attr((string) get_post_meta($post->ID, 'url_billetterie', true)) . '"></label></p>';
	echo '<p><label><input type="checkbox" name="gb_complet" value="1" ' . checked((string) get_post_meta($post->ID, 'complet', true), '1', false) . '> ' . esc_html__('Complet', 'grosbois') . '</label></p>';
	echo '<p><label><input type="checkbox" name="gb_provisoire" value="1" ' . checked(get_post_meta($post->ID, 'provisoire', true) !== '0', true, false) . '> ' . esc_html__('Provisoire', 'grosbois') . '</label></p>';
	echo '<p class="description">' . esc_html__('L’image se choisit avec l’image mise en avant. Le titre est le titre français.', 'grosbois') . '</p>';
}

function grosbois_save_evenement(int $post_id): void {
	if (! isset($_POST['grosbois_evenement_nonce']) || ! wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['grosbois_evenement_nonce'])), 'grosbois_evenement')) {
		return;
	}
	if (! current_user_can('edit_post', $post_id) || wp_is_post_autosave($post_id) || wp_is_post_revision($post_id)) {
		return;
	}
	$types = ['visite-guidee', 'evenement', 'journee-speciale'];
	$publics = ['tout-public', 'famille', 'groupe'];
	$type = sanitize_text_field(wp_unslash($_POST['gb_type'] ?? 'evenement'));
	$public = sanitize_text_field(wp_unslash($_POST['gb_public'] ?? 'tout-public'));
	update_post_meta($post_id, 'type', in_array($type, $types, true) ? $type : 'evenement');
	update_post_meta($post_id, 'public', in_array($public, $publics, true) ? $public : 'tout-public');
	update_post_meta($post_id, 'titre_en', sanitize_text_field(wp_unslash($_POST['gb_titre_en'] ?? '')));
	update_post_meta($post_id, 'date_debut', sanitize_text_field(wp_unslash($_POST['gb_date_debut'] ?? '')));
	update_post_meta($post_id, 'date_fin', sanitize_text_field(wp_unslash($_POST['gb_date_fin'] ?? '')));
	update_post_meta($post_id, 'heure_debut', sanitize_text_field(wp_unslash($_POST['gb_heure_debut'] ?? '')));
	update_post_meta($post_id, 'heure_fin', sanitize_text_field(wp_unslash($_POST['gb_heure_fin'] ?? '')));
	update_post_meta($post_id, 'prix', sanitize_text_field(wp_unslash($_POST['gb_prix'] ?? '')));
	update_post_meta($post_id, 'url_billetterie', esc_url_raw(wp_unslash($_POST['gb_url_billetterie'] ?? '')));
	update_post_meta($post_id, 'complet', isset($_POST['gb_complet']) ? '1' : '0');
	update_post_meta($post_id, 'provisoire', isset($_POST['gb_provisoire']) ? '1' : '0');
	grosbois_update_json_meta($post_id, 'lieu', [
		'fr' => sanitize_text_field(wp_unslash($_POST['gb_lieu_fr'] ?? '')),
		'en' => sanitize_text_field(wp_unslash($_POST['gb_lieu_en'] ?? '')),
	]);
	grosbois_update_json_meta($post_id, 'prix_detail', [
		'fr' => sanitize_text_field(wp_unslash($_POST['gb_prix_detail_fr'] ?? '')),
		'en' => sanitize_text_field(wp_unslash($_POST['gb_prix_detail_en'] ?? '')),
	]);
	grosbois_update_json_meta($post_id, 'description', [
		'fr' => grosbois_posted_textarea('gb_description_fr'),
		'en' => grosbois_posted_textarea('gb_description_en'),
	]);
}
add_action('save_post_evenement', 'grosbois_save_evenement');

function grosbois_demande_columns(array $columns): array {
	return [
		'cb' => $columns['cb'] ?? '',
		'title' => __('Numéro', 'grosbois'),
		'statut' => __('Statut', 'grosbois'),
		'contact' => __('Contact', 'grosbois'),
		'gb_type' => __('Type', 'grosbois'),
		'date_souhaitee' => __('Date souhaitée', 'grosbois'),
		'date' => __('Reçue le', 'grosbois'),
	];
}
add_filter('manage_demande_posts_columns', 'grosbois_demande_columns');

function grosbois_demande_column(string $column, int $post_id): void {
	$statuts = grosbois_demande_statuts();
	if ($column === 'statut') {
		$status = get_post_status($post_id);
		echo esc_html($statuts[$status] ?? (string) $status);
	}
	if ($column === 'contact') {
		echo esc_html(get_post_meta($post_id, 'prenom', true) . ' ' . get_post_meta($post_id, 'nom', true));
		echo '<br>' . esc_html((string) get_post_meta($post_id, 'email', true));
	}
	if ($column === 'gb_type') {
		echo esc_html((string) get_post_meta($post_id, 'type', true));
	}
	if ($column === 'date_souhaitee') {
		echo esc_html((string) get_post_meta($post_id, 'date', true));
	}
}
add_action('manage_demande_posts_custom_column', 'grosbois_demande_column', 10, 2);

function grosbois_demande_box(WP_Post $post): void {
	wp_nonce_field('grosbois_demande_status', 'grosbois_statut_nonce');
	$statuts = grosbois_demande_statuts();
	$status = (string) $post->post_status;
	echo '<p><label>' . esc_html__('Statut', 'grosbois') . ' <select name="grosbois_statut">';
	foreach ($statuts as $slug => $label) {
		echo '<option value="' . esc_attr($slug) . '" ' . selected($status, $slug, false) . '>' . esc_html($label) . '</option>';
	}
	echo '</select></label></p>';
	$fields = [
		'numero' => __('Numéro', 'grosbois'),
		'motif' => __('Motif', 'grosbois'),
		'type' => __('Type', 'grosbois'),
		'espace_nom' => __('Espace', 'grosbois'),
		'langue' => __('Langue', 'grosbois'),
		'date' => __('Date', 'grosbois'),
		'heure_debut' => __('Heure de début', 'grosbois'),
		'heure_fin' => __('Heure de fin', 'grosbois'),
		'adultes' => __('Adultes', 'grosbois'),
		'enfants' => __('Enfants', 'grosbois'),
		'prenom' => __('Prénom', 'grosbois'),
		'nom' => __('Nom', 'grosbois'),
		'email' => __('E-mail', 'grosbois'),
		'telephone' => __('Téléphone', 'grosbois'),
		'organisation' => __('Organisation', 'grosbois'),
		'raison_sociale' => __('Raison sociale', 'grosbois'),
		'facturation' => __('Facturation', 'grosbois'),
		'message' => __('Message', 'grosbois'),
		'structure' => __('Structure', 'grosbois'),
		'adresse' => __('Adresse', 'grosbois'),
		'code_postal' => __('Code postal', 'grosbois'),
		'ville' => __('Ville', 'grosbois'),
		'surplace_nom' => __('Contact sur place', 'grosbois'),
		'surplace_tel' => __('Téléphone sur place', 'grosbois'),
		'surplace_email' => __('E-mail sur place', 'grosbois'),
		'niveau' => __('Niveau', 'grosbois'),
		'classe' => __('Classe', 'grosbois'),
		'nb_classes' => __('Nombre de classes', 'grosbois'),
		'locomotion' => __('Locomotion', 'grosbois'),
		'visite_libelle' => __('Visite', 'grosbois'),
		'atelier_libelle' => __('Atelier', 'grosbois'),
		'repas_libelle' => __('Repas', 'grosbois'),
	];
	echo '<table class="widefat striped"><tbody>';
	foreach ($fields as $key => $label) {
		$value = (string) get_post_meta($post->ID, $key, true);
		if ($value === '') {
			continue;
		}
		echo '<tr><th style="width:14rem;">' . esc_html($label) . '</th><td>' . nl2br(esc_html($value)) . '</td></tr>';
	}
	echo '</tbody></table>';
	$devis = grosbois_meta_json($post->ID, 'devis', []);
	if ($devis) {
		echo '<h3>' . esc_html__('Récapitulatif chiffré', 'grosbois') . '</h3>';
		grosbois_render_quote_table($devis);
	}
	echo '<p class="description">' . esc_html(grosbois_mention()) . '</p>';
}

function grosbois_save_demande_status(int $post_id): void {
	static $busy = false;
	if ($busy) {
		return;
	}
	if (! isset($_POST['grosbois_statut_nonce']) || ! wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['grosbois_statut_nonce'])), 'grosbois_demande_status')) {
		return;
	}
	if (! current_user_can('edit_post', $post_id)) {
		return;
	}
	$statut = sanitize_key(wp_unslash($_POST['grosbois_statut'] ?? ''));
	if (! isset(grosbois_demande_statuts()[$statut])) {
		return;
	}
	if (get_post_status($post_id) === $statut) {
		return;
	}
	$busy = true;
	wp_update_post(['ID' => $post_id, 'post_status' => $statut]);
	$busy = false;
}
add_action('save_post_demande', 'grosbois_save_demande_status');
