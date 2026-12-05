<?php
/**
 * Réglages : coordonnées (site.json) et grille de devis (tarifs-visites.json).
 * Les valeurs par défaut sont les fichiers du prototype, y compris les mentions provisoires.
 *
 * @package Grosbois
 */

defined('ABSPATH') || exit;

function grosbois_default_json(string $file): array {
	static $cache = [];
	if (isset($cache[$file])) {
		return $cache[$file];
	}
	$path = GROSBOIS_DIR . '/inc/defaults/' . $file;
	$data = json_decode((string) file_get_contents($path), true);
	$cache[$file] = is_array($data) ? $data : [];
	return $cache[$file];
}

function grosbois_default_site(): array {
	return grosbois_default_json('site.json');
}

function grosbois_default_tarifs(): array {
	return grosbois_default_json('tarifs.json');
}

function grosbois_is_list(array $array): bool {
	if ($array === []) {
		return true;
	}
	return array_keys($array) === range(0, count($array) - 1);
}

function grosbois_merge_defaults(array $defaults, array $stored): array {
	$out = $defaults;
	foreach ($stored as $key => $value) {
		if (! array_key_exists($key, $defaults)) {
			continue;
		}
		if (is_array($defaults[$key]) && is_array($value) && ! grosbois_is_list($defaults[$key])) {
			$out[$key] = grosbois_merge_defaults($defaults[$key], $value);
		} else {
			$out[$key] = $value;
		}
	}
	return $out;
}

function grosbois_site(): array {
	$stored = get_option('grosbois_site');
	$defaults = grosbois_default_site();
	if (! is_array($stored)) {
		return $defaults;
	}
	return grosbois_merge_defaults($defaults, $stored);
}

function grosbois_tarifs(): array {
	$stored = get_option('grosbois_tarifs');
	$defaults = grosbois_default_tarifs();
	if (! is_array($stored)) {
		return $defaults;
	}
	return grosbois_merge_defaults($defaults, $stored);
}

function grosbois_sanitize_like($default, $input) {
	if (is_array($default)) {
		$input = is_array($input) ? $input : [];
		if (grosbois_is_list($default)) {
			$shape = $default[0] ?? '';
			$out = [];
			$length = max(count($default), count($input));
			if ($shape === '' || $shape === null) {
				return [];
			}
			for ($i = 0; $i < $length; $i++) {
				if (! array_key_exists($i, $input)) {
					if (array_key_exists($i, $default)) {
						$out[] = $default[$i];
					}
					continue;
				}
				$out[] = grosbois_sanitize_like($shape, $input[$i]);
			}
			return $out;
		}
		$out = [];
		foreach ($default as $key => $item) {
			if ($key === '_note') {
				continue;
			}
			$out[$key] = grosbois_sanitize_like($item, $input[$key] ?? $item);
		}
		return $out;
	}
	if (is_bool($default)) {
		return filter_var($input, FILTER_VALIDATE_BOOLEAN);
	}
	if (is_int($default)) {
		return (int) $input;
	}
	if (is_float($default)) {
		return (float) str_replace(',', '.', (string) $input);
	}
	$text = is_scalar($input) ? (string) $input : '';
	if (strlen((string) $default) > 120) {
		return sanitize_textarea_field($text);
	}
	return sanitize_text_field($text);
}

function grosbois_sanitize_site($input) {
	return grosbois_sanitize_like(grosbois_default_site(), is_array($input) ? $input : []);
}

function grosbois_sanitize_tarifs($input) {
	return grosbois_sanitize_like(grosbois_default_tarifs(), is_array($input) ? $input : []);
}

function grosbois_register_settings(): void {
	register_setting('grosbois', 'grosbois_site', [
		'type' => 'array',
		'sanitize_callback' => 'grosbois_sanitize_site',
		'default' => grosbois_default_site(),
	]);
	register_setting('grosbois', 'grosbois_tarifs', [
		'type' => 'array',
		'sanitize_callback' => 'grosbois_sanitize_tarifs',
		'default' => grosbois_default_tarifs(),
	]);
}
add_action('admin_init', 'grosbois_register_settings');

function grosbois_setting_label(string $key): string {
	$labels = [
		'name' => 'Nom',
		'shortDescription' => 'Description courte',
		'address' => 'Adresse postale',
		'street' => 'Rue',
		'postalCode' => 'Code postal',
		'city' => 'Ville',
		'country' => 'Pays',
		'entrances' => 'Entrées',
		'vehicles' => 'Véhicules',
		'pedestrians' => 'Piétons',
		'label' => 'Libellé',
		'addressNote' => 'Note',
		'gps' => 'GPS',
		'mapsUrl' => 'Lien carte',
		'hours' => 'Horaires',
		'phone' => 'Téléphone',
		'email' => 'E-mail',
		'display' => 'Affichage',
		'href' => 'Lien',
		'provisional' => 'Provisoire',
		'responseDelay' => 'Délai de réponse',
		'ticketingUrl' => 'URL billetterie',
		'ticketingNote' => 'Note billetterie',
		'shopUrl' => 'Boutique',
		'social' => 'Réseaux',
		'id' => 'Identifiant',
		'url' => 'URL',
		'publisher' => 'Éditeur',
		'legalForm' => 'Forme juridique',
		'siren' => 'SIREN',
		'host' => 'Hébergeur',
		'publicationDirector' => 'Directeur de la publication',
		'dpo' => 'DPO',
		'website' => 'Site',
		'legalLinks' => 'Liens juridiques',
		'letrotPrivacy' => 'Données personnelles LeTROT',
		'letrotCookies' => 'Cookies LeTROT',
		'crossLinks' => 'Liens croisés',
		'fr' => 'Français',
		'en' => 'Anglais',
		'mention' => 'Mention',
		'mentionEn' => 'Mention (anglais)',
		'tva' => 'Taux de TVA (0,2 = 20 %)',
		'validiteJours' => 'Validité (jours)',
		'visites' => 'Visites',
		'options' => 'Options',
		'privatisation' => 'Privatisation',
		'adulte' => 'Tarif adulte',
		'enfant' => 'Tarif enfant',
		'forfait' => 'Forfait',
		'parPersonne' => 'Par personne',
		'labelEn' => 'Libellé anglais',
	];
	return $labels[$key] ?? $key;
}

function grosbois_render_settings_fields(string $name, $value, string $key = ''): void {
	if ($key === '_note') {
		return;
	}
	$label = $key !== '' && ! is_int($key) ? grosbois_setting_label((string) $key) : '';
	if (is_array($value)) {
		echo '<fieldset>';
		if ($label !== '') {
			echo '<legend>' . esc_html($label) . '</legend>';
		}
		foreach ($value as $child_key => $child) {
			if ($child_key === '_note') {
				continue;
			}
			$child_name = $name . '[' . $child_key . ']';
			grosbois_render_settings_fields($child_name, $child, (string) $child_key);
		}
		echo '</fieldset>';
		return;
	}
	echo '<p class="field">';
	if ($label !== '') {
		echo '<label class="field-label">' . esc_html($label) . '<br>';
	}
	if (is_bool($value)) {
		echo '<input type="hidden" name="' . esc_attr($name) . '" value="0">';
		echo '<input type="checkbox" name="' . esc_attr($name) . '" value="1" ' . checked($value, true, false) . '>';
	} elseif (is_int($value) || is_float($value)) {
		$step = is_float($value) ? 'any' : '1';
		echo '<input class="regular-text" type="number" step="' . esc_attr($step) . '" name="' . esc_attr($name) . '" value="' . esc_attr((string) $value) . '">';
	} elseif (strlen((string) $value) > 80) {
		echo '<textarea class="large-text" rows="3" name="' . esc_attr($name) . '">' . esc_textarea((string) $value) . '</textarea>';
	} else {
		echo '<input class="regular-text" type="text" name="' . esc_attr($name) . '" value="' . esc_attr((string) $value) . '">';
	}
	if ($label !== '') {
		echo '</label>';
	}
	echo '</p>';
}

function grosbois_settings_page(): void {
	if (! current_user_can('manage_options')) {
		return;
	}
	echo '<div class="wrap admin-grosbois">';
	echo '<h1>' . esc_html__('Domaine de Grosbois', 'grosbois') . '</h1>';
	echo '<p>' . esc_html__('Coordonnées et grille de devis. Les valeurs initiales sont celles du prototype, y compris les mentions provisoires.', 'grosbois') . '</p>';
	echo '<form method="post" action="options.php">';
	settings_fields('grosbois');
	echo '<h2>' . esc_html__('Coordonnées', 'grosbois') . '</h2>';
	grosbois_render_settings_fields('grosbois_site', grosbois_site());
	echo '<h2>' . esc_html__('Tarifs des devis', 'grosbois') . '</h2>';
	grosbois_render_settings_fields('grosbois_tarifs', grosbois_tarifs());
	submit_button(__('Enregistrer', 'grosbois'));
	echo '</form></div>';
}

function grosbois_settings_menu(): void {
	add_options_page(
		__('Domaine de Grosbois', 'grosbois'),
		__('Domaine de Grosbois', 'grosbois'),
		'manage_options',
		'grosbois',
		'grosbois_settings_page'
	);
}
add_action('admin_menu', 'grosbois_settings_menu');

function grosbois_site_text($node): string {
	return grosbois_pick($node);
}
