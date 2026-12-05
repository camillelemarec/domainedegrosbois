<?php
/**
 * Calcul du devis, même règles que src/lib/quote.ts.
 * Le numéro n’est pas calculé ici : il est attribué à l’enregistrement.
 *
 * @package Grosbois
 */

defined('ABSPATH') || exit;

function grosbois_named(array $entry, string $lang): string {
	if ($lang === 'en' && ! empty($entry['labelEn'])) {
		return (string) $entry['labelEn'];
	}
	return (string) ($entry['label'] ?? '');
}

function grosbois_format_number(float $amount, string $lang): string {
	if (class_exists('NumberFormatter')) {
		$fmt = new NumberFormatter($lang === 'fr' ? 'fr_FR' : 'en_GB', NumberFormatter::DECIMAL);
		$fmt->setAttribute(NumberFormatter::MAX_FRACTION_DIGITS, 2);
		$formatted = $fmt->format($amount);
		if (is_string($formatted)) {
			return $formatted;
		}
	}
	$decimals = abs($amount - round($amount)) < 0.001 ? 0 : 2;
	return number_format($amount, $decimals, $lang === 'fr' ? ',' : '.', $lang === 'fr' ? ' ' : ',');
}

function grosbois_money_detail(float $amount, string $lang): string {
	return grosbois_format_number($amount, $lang) . ' €';
}

function grosbois_format_euros(float $amount, ?string $lang = null): string {
	$lang = $lang ?: grosbois_lang();
	if (class_exists('NumberFormatter')) {
		$fmt = new NumberFormatter($lang === 'fr' ? 'fr_FR' : 'en_GB', NumberFormatter::CURRENCY);
		$formatted = $fmt->formatCurrency($amount, 'EUR');
		if (is_string($formatted)) {
			return $formatted;
		}
	}
	return grosbois_money_detail($amount, $lang);
}

function grosbois_quote_line(string $label, string $detail, int $cents): ?array {
	if ($cents <= 0) {
		return null;
	}
	return [
		'label' => $label,
		'detail' => $detail,
		'montantHT' => round($cents) / 100,
	];
}

function grosbois_cents(int $cents): float {
	return round($cents) / 100;
}

/**
 * @param array{motif?:string,type?:string,espaceId?:string,adultes?:int,enfants?:int,guide?:bool,livret?:bool,restauration?:bool} $input
 */
function grosbois_compute_quote(array $input, ?string $lang = null): ?array {
	$lang = $lang ?: grosbois_lang();
	if (($input['motif'] ?? '') !== 'reservation') {
		return null;
	}
	$tarifs = grosbois_tarifs();
	$adultes = max(0, (int) ($input['adultes'] ?? 0));
	$enfants = max(0, (int) ($input['enfants'] ?? 0));
	$personnes = $adultes + $enfants;
	$type = (string) ($input['type'] ?? '');
	$espace_id = (string) ($input['espaceId'] ?? '');
	$lignes = [];

	$day = $lang === 'en' ? 'Day package, excluding options' : 'Forfait journée, hors options';
	$base = $lang === 'en' ? 'Base package' : 'Forfait de base';
	$adults_label = $lang === 'en' ? 'Adults' : 'Adultes';
	$children_label = $lang === 'en' ? 'Children' : 'Enfants';
	$flat = $lang === 'en' ? 'Flat rate' : 'Forfait';
	$fallback = $lang === 'en' ? 'Private hire, package to be confirmed' : 'Privatisation, forfait à confirmer';

	if ($type === 'privatisation') {
		$espace = $tarifs['privatisation'][$espace_id] ?? null;
		$label = is_array($espace) ? grosbois_named($espace, $lang) : $fallback;
		$forfait = is_array($espace) ? (float) ($espace['forfait'] ?? 0) : 0;
		$row = grosbois_quote_line($label, $day, (int) round($forfait * 100));
		if ($row) {
			$lignes[] = $row;
		}
	} else {
		$visite = $tarifs['visites'][$type] ?? null;
		if (! is_array($visite)) {
			return null;
		}
		if ((float) ($visite['forfait'] ?? 0) > 0) {
			$row = grosbois_quote_line(grosbois_named($visite, $lang), $base, (int) round(((float) $visite['forfait']) * 100));
			if ($row) {
				$lignes[] = $row;
			}
		}
		if ($adultes > 0 && (float) ($visite['adulte'] ?? 0) > 0) {
			$row = grosbois_quote_line(
				$adults_label,
				$adultes . ' × ' . grosbois_money_detail((float) $visite['adulte'], $lang),
				(int) round($adultes * (float) $visite['adulte'] * 100)
			);
			if ($row) {
				$lignes[] = $row;
			}
		}
		if ($enfants > 0 && (float) ($visite['enfant'] ?? 0) > 0) {
			$row = grosbois_quote_line(
				$children_label,
				$enfants . ' × ' . grosbois_money_detail((float) $visite['enfant'], $lang),
				(int) round($enfants * (float) $visite['enfant'] * 100)
			);
			if ($row) {
				$lignes[] = $row;
			}
		}
	}

	$options = $tarifs['options'] ?? [];
	if (! empty($input['guide']) && isset($options['guide'])) {
		$row = grosbois_quote_line(grosbois_named($options['guide'], $lang), $flat, (int) round(((float) $options['guide']['forfait']) * 100));
		if ($row) {
			$lignes[] = $row;
		}
	}
	if (! empty($input['livret']) && $personnes > 0 && isset($options['livret'])) {
		$unit = (float) $options['livret']['parPersonne'];
		$row = grosbois_quote_line(
			grosbois_named($options['livret'], $lang),
			$personnes . ' × ' . grosbois_money_detail($unit, $lang),
			(int) round($personnes * $unit * 100)
		);
		if ($row) {
			$lignes[] = $row;
		}
	}
	if (! empty($input['restauration']) && $personnes > 0 && isset($options['restauration'])) {
		$unit = (float) $options['restauration']['parPersonne'];
		$row = grosbois_quote_line(
			grosbois_named($options['restauration'], $lang),
			$personnes . ' × ' . grosbois_money_detail($unit, $lang),
			(int) round($personnes * $unit * 100)
		);
		if ($row) {
			$lignes[] = $row;
		}
	}

	$total_cents = 0;
	foreach ($lignes as $row) {
		$total_cents += (int) round(((float) $row['montantHT']) * 100);
	}
	$taux = (float) ($tarifs['tva'] ?? 0);
	$tva_cents = (int) round($total_cents * $taux);
	$days = (int) ($tarifs['validiteJours'] ?? 30);
	$mention = ($lang === 'en' && ! empty($tarifs['mentionEn'])) ? (string) $tarifs['mentionEn'] : (string) ($tarifs['mention'] ?? '');

	return [
		'lignes' => $lignes,
		'totalHT' => grosbois_cents($total_cents),
		'tva' => grosbois_cents($tva_cents),
		'tauxTva' => $taux,
		'totalTTC' => grosbois_cents($total_cents + $tva_cents),
		'validite' => wp_date('Y-m-d', time() + ($days * DAY_IN_SECONDS)),
		'mention' => $mention,
	];
}

function grosbois_school_ids(): array {
	return [
		'maternelle' => [
			'visits' => ['marionnettes', 'musee-trot'],
			'workshops' => ['crea-marionnettes', 'sulky'],
		],
		'primaire' => [
			'visits' => ['paysage', 'prince', 'symboles', 'centre', 'cluedo'],
			'workshops' => ['paysage', 'saynetes', 'blason', 'indices', 'sulky-dessin'],
		],
		'college' => [
			'visits' => ['paysage', 'cluedo', 'portrait', 'centre'],
			'workshops' => ['miniature', 'impro', 'photo', 'bustes'],
		],
		'lycee' => [
			'visits' => ['chateau', 'centre', 'anglais'],
			'workshops' => [],
		],
	];
}

function grosbois_school_catalog(): array {
	$visits = [
		'marionnettes' => 'quote.visitMarionnettes',
		'musee-trot' => 'quote.visitMuseeTrot',
		'paysage' => 'quote.visitPaysage',
		'prince' => 'quote.visitPrince',
		'symboles' => 'quote.visitSymboles',
		'centre' => 'quote.visitCentre',
		'cluedo' => 'quote.visitCluedo',
		'portrait' => 'quote.visitPortrait',
		'chateau' => 'quote.visitChateauLycee',
		'anglais' => 'quote.visitAnglais',
	];
	$workshops = [
		'crea-marionnettes' => 'quote.workshopMarionnettes',
		'sulky' => 'quote.workshopSulky',
		'paysage' => 'quote.workshopPaysage',
		'saynetes' => 'quote.workshopSaynetes',
		'blason' => 'quote.workshopBlason',
		'indices' => 'quote.workshopIndices',
		'sulky-dessin' => 'quote.workshopSulkyDessin',
		'miniature' => 'quote.workshopMiniature',
		'impro' => 'quote.workshopImpro',
		'photo' => 'quote.workshopPhoto',
		'bustes' => 'quote.workshopBustes',
	];
	$visit_override = [
		'lycee' => ['centre' => 'quote.visitCentreLycee'],
	];
	$catalog = [];
	foreach (grosbois_school_ids() as $level => $groups) {
		$catalog[$level] = ['visits' => [], 'workshops' => []];
		foreach ($groups['visits'] as $id) {
			$key = $visit_override[$level][$id] ?? $visits[$id];
			$catalog[$level]['visits'][] = ['id' => $id, 'label' => grosbois_t($key)];
		}
		foreach ($groups['workshops'] as $id) {
			$catalog[$level]['workshops'][] = ['id' => $id, 'label' => grosbois_t($workshops[$id])];
		}
	}
	return $catalog;
}

function grosbois_quote_types(): array {
	return ['visite-groupe', 'visite-scolaire', 'privatisation'];
}
