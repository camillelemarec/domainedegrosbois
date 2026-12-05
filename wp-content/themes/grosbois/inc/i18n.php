<?php
/**
 * Textes du prototype (languages/fr.json et en.json), sans les réécrire.
 * Polylang : pll_register_string + pll__ si une traduction a été saisie.
 * Sans Polylang, le français s’affiche ; l’anglais suit la locale du site.
 *
 * @package Grosbois
 */

defined('ABSPATH') || exit;

function grosbois_lang(): string {
	if (function_exists('pll_current_language')) {
		$lang = pll_current_language('slug');
		if ($lang === 'en' || $lang === 'fr') {
			return $lang;
		}
	}
	$locale = function_exists('determine_locale') ? determine_locale() : get_locale();
	return str_starts_with((string) $locale, 'en') ? 'en' : 'fr';
}

function grosbois_catalog(string $lang): array {
	static $cache = [];
	if (isset($cache[$lang])) {
		return $cache[$lang];
	}
	$file = GROSBOIS_DIR . '/languages/' . ($lang === 'en' ? 'en' : 'fr') . '.json';
	if (! is_readable($file)) {
		$file = GROSBOIS_DIR . '/languages/fr.json';
	}
	$data = json_decode((string) file_get_contents($file), true);
	$cache[$lang] = is_array($data) ? $data : [];
	return $cache[$lang];
}

function grosbois_dig(array $data, string $path) {
	$node = $data;
	foreach (explode('.', $path) as $part) {
		if (! is_array($node) || ! array_key_exists($part, $node)) {
			return null;
		}
		$node = $node[$part];
	}
	return $node;
}

function grosbois_t(string $path, array $vars = []): string {
	$fr = grosbois_dig(grosbois_catalog('fr'), $path);
	if (! is_string($fr)) {
		return $path;
	}
	$text = $fr;
	if (function_exists('pll__') && function_exists('pll_current_language') && pll_current_language()) {
		$translated = pll__($fr);
		if ($translated !== $fr) {
			$text = $translated;
		} else {
			$alt = grosbois_dig(grosbois_catalog(grosbois_lang()), $path);
			$text = is_string($alt) && $alt !== '' ? $alt : $fr;
		}
	} else {
		$alt = grosbois_dig(grosbois_catalog(grosbois_lang()), $path);
		$text = is_string($alt) && $alt !== '' ? $alt : $fr;
	}
	foreach ($vars as $key => $value) {
		$text = str_replace('{' . $key . '}', (string) $value, $text);
	}
	return $text;
}

function grosbois_e(string $path, array $vars = []): void {
	echo esc_html(grosbois_t($path, $vars));
}

/**
 * Chaînes propres au thème (envoi de la demande). Les libellés du formulaire
 * restent ceux de fr.json / en.json.
 */
function grosbois_ui(string $key): string {
	$pack = [
		'send' => ['fr' => 'Envoyer la demande', 'en' => 'Send the request'],
		'sendQuestion' => ['fr' => 'Envoyer la question', 'en' => 'Send the question'],
		'previewTitle' => ['fr' => 'Récapitulatif indicatif', 'en' => 'Indicative summary'],
		'previewNote' => ['fr' => 'Le numéro définitif est attribué à l’envoi.', 'en' => 'The final number is assigned when you send the request.'],
		'confirmLead' => [
			'fr' => 'Elle est enregistrée avec le statut « reçue ». Le numéro a été attribué par le site. Aucune facture n’est émise ici.',
			'en' => 'It is saved with the status “received”. The number was assigned by the site. No invoice is issued here.',
		],
		'consent' => [
			'fr' => 'J’accepte que la SETF utilise ces informations pour répondre à ma demande.',
			'en' => 'I agree that SETF may use this information to answer my request.',
		],
		'aside1' => ['fr' => 'La demande est enregistrée avec le statut « reçue ».', 'en' => 'The request is saved with the status “received”.'],
		'aside2' => ['fr' => 'La grille affichée reste provisoire, sans valeur contractuelle. Pas de facture, pas de paiement.', 'en' => 'The price list shown stays provisional and is not contractual. No invoice, no payment.'],
		'aside3' => ['fr' => 'Le compte Weezevent n’est pas utilisé ici : la billetterie grand public est sur l’agenda.', 'en' => 'The Weezevent account is not used here: public tickets are on the agenda.'],
		'rate' => ['fr' => 'Trop de demandes ont été envoyées depuis cette connexion. Réessayez plus tard.', 'en' => 'Too many requests were sent from this connection. Please try again later.'],
		'invalid' => ['fr' => 'La demande n’a pas pu être enregistrée.', 'en' => 'The request could not be saved.'],
		'statusLabel' => ['fr' => 'Statut', 'en' => 'Status'],
	];
	$row = $pack[$key] ?? null;
	if (! $row) {
		return $key;
	}
	if (function_exists('pll__') && function_exists('pll_current_language') && pll_current_language()) {
		$translated = pll__($row['fr']);
		if ($translated !== $row['fr']) {
			return $translated;
		}
	}
	$lang = grosbois_lang();
	return $row[$lang] ?? $row['fr'];
}

function grosbois_register_pll_strings(): void {
	if (! function_exists('pll_register_string')) {
		return;
	}
	$walk = function ($node, string $prefix) use (&$walk): void {
		foreach ($node as $key => $value) {
			if ($key === '_note') {
				continue;
			}
			$path = $prefix === '' ? (string) $key : $prefix . '.' . $key;
			if (is_string($value)) {
				pll_register_string('grosbois ' . $path, $value, 'grosbois', strlen($value) > 80);
			} elseif (is_array($value)) {
				$walk($value, $path);
			}
		}
	};
	$walk(grosbois_catalog('fr'), '');
	$ui = ['send', 'sendQuestion', 'previewTitle', 'previewNote', 'confirmLead', 'consent', 'aside1', 'aside2', 'aside3', 'rate', 'invalid', 'statusLabel'];
	foreach ($ui as $key) {
		$fr = [
			'send' => 'Envoyer la demande',
			'sendQuestion' => 'Envoyer la question',
			'previewTitle' => 'Récapitulatif indicatif',
			'previewNote' => 'Le numéro définitif est attribué à l’envoi.',
			'confirmLead' => 'Elle est enregistrée avec le statut « reçue ». Le numéro a été attribué par le site. Aucune facture n’est émise ici.',
			'consent' => 'J’accepte que la SETF utilise ces informations pour répondre à ma demande.',
			'aside1' => 'La demande est enregistrée avec le statut « reçue ».',
			'aside2' => 'La grille affichée reste provisoire, sans valeur contractuelle. Pas de facture, pas de paiement.',
			'aside3' => 'Le compte Weezevent n’est pas utilisé ici : la billetterie grand public est sur l’agenda.',
			'rate' => 'Trop de demandes ont été envoyées depuis cette connexion. Réessayez plus tard.',
			'invalid' => 'La demande n’a pas pu être enregistrée.',
			'statusLabel' => 'Statut',
		][$key];
		pll_register_string('grosbois ui.' . $key, $fr, 'grosbois', strlen($fr) > 80);
	}
}
add_action('init', 'grosbois_register_pll_strings');

function grosbois_pick($value, ?string $lang = null): string {
	$lang = $lang ?: grosbois_lang();
	if (is_string($value)) {
		return $value;
	}
	if (! is_array($value)) {
		return '';
	}
	if ($lang === 'en' && isset($value['en']) && $value['en'] !== '') {
		return (string) $value['en'];
	}
	return (string) ($value['fr'] ?? '');
}
