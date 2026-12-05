<?php
/**
 * Champs register_post_meta, calqués sur src/content.config.ts.
 * Les tableaux (salles, paragraphes, fiche technique) sont du JSON.
 *
 * espace : ordre, nom (titre + nom_en), accroche, description[], surface,
 * salles[{nom, surface, capacites u/theatre/reunion/cabaret/cocktail}],
 * histoire[], fiche_technique[{label, valeur}], prestations[], acces,
 * exploitant, temoignages[], images (hero, vignette, scenographie, galerie[]), provisoire.
 *
 * evenement : titre (titre + titre_en), type, public, dates, heures, lieu,
 * prix, prix_detail, image (image à la une), description, complet, provisoire.
 * url_billetterie est conservé mais aucun module Weezevent n’est appelé.
 *
 * @package Grosbois
 */

defined('ABSPATH') || exit;

function grosbois_can_edit_meta(): bool {
	return current_user_can('edit_posts');
}

function grosbois_sanitize_json_meta($value): string {
	if (is_array($value)) {
		return (string) wp_json_encode($value, JSON_UNESCAPED_UNICODE);
	}
	if (! is_string($value)) {
		return '';
	}
	$value = trim($value);
	if ($value === '') {
		return '';
	}
	json_decode($value);
	return json_last_error() === JSON_ERROR_NONE ? $value : '';
}

function grosbois_sanitize_bool_meta($value): string {
	return ($value === '1' || $value === 1 || $value === true || $value === 'true') ? '1' : '0';
}

function grosbois_meta_json(int $post_id, string $key, $default = []) {
	$raw = get_post_meta($post_id, $key, true);
	if (is_array($raw)) {
		return $raw;
	}
	if (! is_string($raw) || $raw === '') {
		return $default;
	}
	$data = json_decode($raw, true);
	return is_array($data) ? $data : $default;
}

function grosbois_register_meta_fields(): void {
	$auth = ['auth_callback' => 'grosbois_can_edit_meta', 'single' => true];
	$i18n = [
		'type' => 'string',
		'show_in_rest' => true,
		'sanitize_callback' => 'grosbois_sanitize_json_meta',
	] + $auth;
	$json = $i18n;
	$text = [
		'type' => 'string',
		'show_in_rest' => true,
		'sanitize_callback' => 'sanitize_text_field',
	] + $auth;
	$bool = [
		'type' => 'string',
		'show_in_rest' => true,
		'sanitize_callback' => 'grosbois_sanitize_bool_meta',
	] + $auth;
	$int = [
		'type' => 'integer',
		'show_in_rest' => true,
		'sanitize_callback' => 'absint',
	] + $auth;

	foreach ([
		'ordre' => $int,
		'nom_en' => $text,
		'accroche' => $i18n,
		'description' => $json,
		'surface' => $text,
		'salles' => $json,
		'histoire' => $json,
		'fiche_technique' => $json,
		'prestations' => $json,
		'acces' => $i18n,
		'exploitant' => $json,
		'temoignages' => $json,
		'image_hero' => $int,
		'image_vignette' => $int,
		'image_scenographie' => $int,
		'galerie' => $json,
		'provisoire' => $bool,
	] as $key => $args) {
		register_post_meta('espace', $key, $args);
	}

	foreach ([
		'titre_en' => $text,
		'type' => $text,
		'public' => $text,
		'date_debut' => $text,
		'date_fin' => $text,
		'heure_debut' => $text,
		'heure_fin' => $text,
		'lieu' => $i18n,
		'prix' => $text,
		'prix_detail' => $i18n,
		'description' => $i18n,
		'complet' => $bool,
		'provisoire' => $bool,
		'url_billetterie' => $text,
	] as $key => $args) {
		register_post_meta('evenement', $key, $args);
	}

	$private = [
		'type' => 'string',
		'single' => true,
		'show_in_rest' => false,
		'auth_callback' => 'grosbois_can_edit_meta',
		'sanitize_callback' => 'sanitize_text_field',
	];
	$keys = [
		'numero', 'contexte', 'motif', 'type', 'espace', 'espace_nom', 'langue', 'date',
		'heure_debut', 'heure_fin', 'flexible', 'adultes', 'enfants', 'guide', 'livret',
		'restauration', 'prenom', 'nom', 'email', 'telephone', 'organisation', 'raison_sociale',
		'facturation', 'rgpd', 'structure', 'adresse', 'code_postal', 'ville',
		'surplace_nom', 'surplace_tel', 'surplace_email', 'niveau', 'classe', 'nb_classes',
		'locomotion', 'visite', 'visite_libelle', 'atelier', 'atelier_choix', 'atelier_libelle',
		'repas', 'repas_libelle',
	];
	foreach ($keys as $key) {
		register_post_meta('demande', $key, $private);
	}
	register_post_meta('demande', 'message', [
		'type' => 'string',
		'single' => true,
		'show_in_rest' => false,
		'auth_callback' => 'grosbois_can_edit_meta',
		'sanitize_callback' => 'sanitize_textarea_field',
	]);
	register_post_meta('demande', 'devis', [
		'type' => 'string',
		'single' => true,
		'show_in_rest' => false,
		'auth_callback' => 'grosbois_can_edit_meta',
		'sanitize_callback' => 'grosbois_sanitize_json_meta',
	]);
}
add_action('init', 'grosbois_register_meta_fields');

function grosbois_update_json_meta(int $post_id, string $key, $value): void {
	update_post_meta($post_id, $key, wp_slash((string) wp_json_encode($value, JSON_UNESCAPED_UNICODE)));
}
