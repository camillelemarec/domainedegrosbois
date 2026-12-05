<?php
/**
 * Types de contenu : espace, événement, demande.
 * Les actualités sont les articles WordPress.
 *
 * @package Grosbois
 */

defined('ABSPATH') || exit;

function grosbois_demande_statuts(): array {
	return [
		'recue' => __('Reçue', 'grosbois'),
		'a_valider' => __('À valider', 'grosbois'),
		'validee' => __('Validée', 'grosbois'),
		'comptabilite' => __('Transmise à la comptabilité', 'grosbois'),
		'facture_envoyee' => __('Facture envoyée', 'grosbois'),
		'attente_paiement' => __('En attente de paiement', 'grosbois'),
		'payee' => __('Payée', 'grosbois'),
		'refusee' => __('Refusée', 'grosbois'),
		'annulee' => __('Annulée', 'grosbois'),
	];
}

function grosbois_register_content_types(): void {
	static $done = false;
	if ($done) {
		return;
	}
	$done = true;

	register_post_type('espace', [
		'labels' => [
			'name' => __('Espaces', 'grosbois'),
			'singular_name' => __('Espace', 'grosbois'),
			'add_new_item' => __('Ajouter un espace', 'grosbois'),
			'edit_item' => __('Modifier l’espace', 'grosbois'),
			'view_item' => __('Voir l’espace', 'grosbois'),
			'search_items' => __('Rechercher un espace', 'grosbois'),
			'not_found' => __('Aucun espace', 'grosbois'),
		],
		'public' => true,
		'show_in_rest' => true,
		'menu_icon' => 'dashicons-building',
		'menu_position' => 20,
		'has_archive' => false,
		'rewrite' => ['slug' => 'privatiser/espaces', 'with_front' => false],
		'supports' => ['title', 'thumbnail', 'revisions', 'page-attributes'],
	]);

	register_post_type('evenement', [
		'labels' => [
			'name' => __('Événements', 'grosbois'),
			'singular_name' => __('Événement', 'grosbois'),
			'add_new_item' => __('Ajouter un événement', 'grosbois'),
			'edit_item' => __('Modifier l’événement', 'grosbois'),
			'view_item' => __('Voir l’événement', 'grosbois'),
			'search_items' => __('Rechercher un événement', 'grosbois'),
			'not_found' => __('Aucun événement', 'grosbois'),
			'archives' => __('Agenda', 'grosbois'),
		],
		'public' => true,
		'show_in_rest' => true,
		'menu_icon' => 'dashicons-calendar-alt',
		'menu_position' => 21,
		'has_archive' => 'agenda',
		'rewrite' => ['slug' => 'agenda', 'with_front' => false],
		'supports' => ['title', 'thumbnail', 'revisions'],
	]);

	register_post_type('demande', [
		'labels' => [
			'name' => __('Demandes', 'grosbois'),
			'singular_name' => __('Demande', 'grosbois'),
			'edit_item' => __('Voir la demande', 'grosbois'),
			'search_items' => __('Rechercher une demande', 'grosbois'),
			'not_found' => __('Aucune demande', 'grosbois'),
			'all_items' => __('Demandes', 'grosbois'),
		],
		'public' => false,
		'show_ui' => true,
		'show_in_menu' => true,
		'show_in_rest' => false,
		'exclude_from_search' => true,
		'publicly_queryable' => false,
		'has_archive' => false,
		'rewrite' => false,
		'query_var' => false,
		'menu_icon' => 'dashicons-clipboard',
		'menu_position' => 22,
		'capability_type' => 'post',
		'map_meta_cap' => true,
		'capabilities' => [
			'create_posts' => 'do_not_allow',
		],
		'supports' => ['title'],
	]);

	foreach (grosbois_demande_statuts() as $slug => $label) {
		register_post_status($slug, [
			'label' => $label,
			'public' => false,
			'internal' => false,
			'protected' => true,
			'private' => false,
			'exclude_from_search' => true,
			'show_in_admin_all_list' => true,
			'show_in_admin_status_list' => true,
			'label_count' => _n_noop(
				$label . ' <span class="count">(%s)</span>',
				$label . ' <span class="count">(%s)</span>',
				'grosbois'
			),
		]);
	}
}
add_action('init', 'grosbois_register_content_types');
