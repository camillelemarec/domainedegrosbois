<?php
/**
 * À l’activation : pages, menus, permaliens.
 * N’importe pas les JSON d’espaces ni d’événements.
 *
 * @package Grosbois
 */

defined('ABSPATH') || exit;

function grosbois_ensure_page(string $path, string $title, string $template = ''): int {
	$found = get_page_by_path($path);
	if ($found instanceof WP_Post) {
		if ($template !== '') {
			$current = get_page_template_slug($found->ID);
			if ($current === '' || $current === 'default') {
				update_post_meta($found->ID, '_wp_page_template', $template);
			}
		}
		return (int) $found->ID;
	}
	$parts = explode('/', trim($path, '/'));
	$slug = (string) array_pop($parts);
	$parent = 0;
	if ($parts) {
		$parent = grosbois_ensure_page(implode('/', $parts), ucfirst((string) end($parts)));
	}
	$id = wp_insert_post([
		'post_type' => 'page',
		'post_status' => 'publish',
		'post_title' => $title,
		'post_name' => $slug,
		'post_parent' => $parent,
	]);
	if (! is_wp_error($id) && $template !== '') {
		update_post_meta((int) $id, '_wp_page_template', $template);
	}
	return is_wp_error($id) ? 0 : (int) $id;
}

function grosbois_menu_target(string $href): array {
	if ($href === '' || $href === '#') {
		return ['type' => 'custom', 'url' => '#'];
	}
	$parts = wp_parse_url($href);
	$path = isset($parts['path']) ? trim((string) $parts['path'], '/') : '';
	$hash = isset($parts['fragment']) ? (string) $parts['fragment'] : '';
	if ($path === '') {
		$url = home_url('/');
		if ($hash !== '') {
			$url .= '#' . $hash;
		}
		return ['type' => 'custom', 'url' => $url];
	}
	if ($path === 'agenda') {
		$url = get_post_type_archive_link('evenement');
		if (! is_string($url) || $url === '') {
			$url = home_url('/agenda/');
		}
		return ['type' => 'custom', 'url' => $url];
	}
	$page = get_page_by_path($path);
	if ($page instanceof WP_Post) {
		return ['type' => 'post_type', 'object' => 'page', 'id' => (int) $page->ID];
	}
	$url = home_url('/' . $path . '/');
	if ($hash !== '') {
		$url .= '#' . $hash;
	}
	return ['type' => 'custom', 'url' => $url];
}

function grosbois_menu_add(int $menu_id, string $title, int $parent, array $target): int {
	$args = [
		'menu-item-title' => $title,
		'menu-item-status' => 'publish',
		'menu-item-parent-id' => $parent,
	];
	if (($target['type'] ?? '') === 'post_type') {
		$args['menu-item-type'] = 'post_type';
		$args['menu-item-object'] = $target['object'];
		$args['menu-item-object-id'] = $target['id'];
	} else {
		$args['menu-item-type'] = 'custom';
		$args['menu-item-url'] = $target['url'];
	}
	$item = wp_update_nav_menu_item($menu_id, 0, $args);
	return is_wp_error($item) ? 0 : (int) $item;
}

function grosbois_seed_branch(int $menu_id, array $items, int $parent = 0): void {
	foreach ($items as $item) {
		if (! is_array($item)) {
			continue;
		}
		$title = grosbois_nav_label($item);
		if ($title === '') {
			continue;
		}
		$href = (string) ($item['href'] ?? '');
		if (! empty($item['external'])) {
			$target = ['type' => 'custom', 'url' => $href];
		} else {
			$target = grosbois_menu_target($href);
		}
		$id = grosbois_menu_add($menu_id, $title, $parent, $target);
		if ($id && ! empty($item['children']) && is_array($item['children'])) {
			grosbois_seed_branch($menu_id, $item['children'], $id);
		}
	}
}

function grosbois_seed_menu(string $name, string $which): int {
	require_once ABSPATH . 'wp-admin/includes/nav-menu.php';
	$existing = wp_get_nav_menu_object($name);
	$menu_id = $existing ? (int) $existing->term_id : (int) wp_create_nav_menu($name);
	if ($menu_id <= 0) {
		return 0;
	}
	$items = wp_get_nav_menu_items($menu_id);
	if ($items) {
		return $menu_id;
	}
	$nav = grosbois_navigation();
	grosbois_seed_branch($menu_id, $nav[$which] ?? []);
	return $menu_id;
}

function grosbois_install(): void {
	grosbois_register_content_types();
	grosbois_ensure_page('privatiser', grosbois_t('nav.privatiser'));
	grosbois_ensure_page('privatiser/demande-de-devis', grosbois_t('quote.titlePrivatize'), 'page-templates/devis-privatisation.php');
	grosbois_ensure_page('visiter', grosbois_t('nav.visiter'));
	grosbois_ensure_page('visiter/reserver', grosbois_t('quote.titleVisit'), 'page-templates/devis-visite.php');
	grosbois_ensure_page('visiter/scolaires', grosbois_t('pages.schoolTitle'), 'page-templates/scolaires.php');
	grosbois_ensure_page('infos-pratiques', grosbois_t('pages.infoTitle'), 'page-templates/infos.php');
	grosbois_ensure_page('nous-suivre', grosbois_t('pages.followTitle'), 'page-templates/actualites.php');
	grosbois_ensure_page('grosbois-et-vous', grosbois_t('pages.youTitle'), 'page-templates/grosbois.php');
	$accueil = grosbois_ensure_page('accueil', grosbois_t('meta.siteName'));
	if ($accueil && (get_option('show_on_front') !== 'page' || ! (int) get_option('page_on_front'))) {
		update_option('show_on_front', 'page');
		update_option('page_on_front', $accueil);
	}
	$locations = get_theme_mod('nav_menu_locations', []);
	if (! is_array($locations)) {
		$locations = [];
	}
	if (empty($locations['principal'])) {
		$locations['principal'] = grosbois_seed_menu('Principal', 'main');
	}
	if (empty($locations['pied'])) {
		$locations['pied'] = grosbois_seed_menu('Pied', 'footer');
	}
	set_theme_mod('nav_menu_locations', $locations);
	if (get_option('grosbois_site') === false) {
		add_option('grosbois_site', grosbois_default_site(), '', false);
	}
	if (get_option('grosbois_tarifs') === false) {
		add_option('grosbois_tarifs', grosbois_default_tarifs(), '', false);
	}
	flush_rewrite_rules();
}
add_action('after_switch_theme', 'grosbois_install');
