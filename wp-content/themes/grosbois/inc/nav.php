<?php
/**
 * Menus « principal » et « pied ».
 * Tant qu’aucun menu n’est assigné, repli sur la structure du prototype.
 *
 * @package Grosbois
 */

defined('ABSPATH') || exit;

function grosbois_navigation(): array {
	static $data = null;
	if ($data !== null) {
		return $data;
	}
	$raw = json_decode((string) file_get_contents(GROSBOIS_DIR . '/inc/defaults/navigation.json'), true);
	$data = is_array($raw) ? $raw : ['main' => [], 'footer' => []];
	return $data;
}

function grosbois_nav_label(array $item): string {
	if (! empty($item['label'])) {
		return grosbois_t((string) $item['label']);
	}
	$lang = grosbois_lang();
	if (! empty($item[$lang])) {
		return (string) $item[$lang];
	}
	return (string) ($item['fr'] ?? '');
}

function grosbois_fallback_primary(): void {
	$nav = grosbois_navigation();
	echo '<ul class="menu">';
	foreach ($nav['main'] as $item) {
		$label = grosbois_nav_label($item);
		$href = (string) ($item['href'] ?? '');
		echo '<li class="' . (! empty($item['children']) ? 'menu-item-has-children' : '') . '" data-nav-id="' . esc_attr((string) ($item['id'] ?? '')) . '">';
		if ($href !== '') {
			echo '<a class="nav-link" href="' . esc_url(grosbois_url($href)) . '">' . esc_html($label) . '</a>';
		} else {
			echo '<a class="nav-link" href="#">' . esc_html($label) . '</a>';
		}
		if (! empty($item['children'])) {
			echo '<ul class="sub-menu">';
			foreach ($item['children'] as $child) {
				$child_href = (string) ($child['href'] ?? '');
				$external = ! empty($child['external']);
				echo '<li>';
				if ($child_href !== '') {
					$url = $external ? $child_href : grosbois_url($child_href);
					echo '<a href="' . esc_url($url) . '"' . ($external ? ' target="_blank" rel="noopener"' : '') . '>' . esc_html(grosbois_nav_label($child)) . '</a>';
				} else {
					echo '<span>' . esc_html(grosbois_nav_label($child)) . ' <small>' . esc_html(grosbois_t('common.outOfPrototype')) . '</small></span>';
				}
				echo '</li>';
			}
			echo '</ul>';
		}
		echo '</li>';
	}
	echo '</ul>';
}

function grosbois_fallback_footer(): void {
	$nav = grosbois_navigation();
	echo '<ul class="menu">';
	foreach ($nav['footer'] as $item) {
		$label = grosbois_nav_label($item);
		$href = (string) ($item['href'] ?? '');
		echo '<li>';
		if ($href !== '') {
			echo '<a href="' . esc_url(grosbois_url($href)) . '">' . esc_html($label) . '</a>';
		} else {
			echo '<span>' . esc_html(grosbois_t('footer.unavailable', ['label' => $label])) . '</span>';
		}
		echo '</li>';
	}
	echo '</ul>';
}

function grosbois_primary_menu(string $id): void {
	wp_nav_menu([
		'theme_location' => 'principal',
		'container' => false,
		'menu_id' => $id,
		'menu_class' => 'menu',
		'fallback_cb' => 'grosbois_fallback_primary',
		'depth' => 2,
	]);
}

function grosbois_footer_menu(): void {
	wp_nav_menu([
		'theme_location' => 'pied',
		'container' => false,
		'menu_class' => 'menu',
		'fallback_cb' => 'grosbois_fallback_footer',
		'depth' => 1,
	]);
}
