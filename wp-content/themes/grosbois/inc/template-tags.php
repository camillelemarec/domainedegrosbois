<?php
/**
 * Helpers d’affichage.
 *
 * @package Grosbois
 */

defined('ABSPATH') || exit;

function grosbois_url(string $path): string {
	if ($path === '' || $path === '#') {
		return '';
	}
	if (preg_match('#^https?://#', $path)) {
		return $path;
	}
	return home_url($path);
}

function grosbois_template_url(string $template): string {
	$pages = get_posts([
		'post_type' => 'page',
		'post_status' => 'publish',
		'meta_key' => '_wp_page_template',
		'meta_value' => $template,
		'posts_per_page' => 1,
	]);
	if ($pages) {
		return (string) get_permalink($pages[0]);
	}
	return home_url('/');
}

function grosbois_mention(): string {
	$tarifs = grosbois_tarifs();
	if (grosbois_lang() === 'en' && ! empty($tarifs['mentionEn'])) {
		return (string) $tarifs['mentionEn'];
	}
	return (string) ($tarifs['mention'] ?? '');
}

function grosbois_wordmark(string $variant = 'color', string $size = 'md'): string {
	unset($variant);
	$class = 'logo-wordmark' . ($size === 'lg' ? ' logo-lg' : '');
	$mark = $size === 'lg' ? 72 : 40;
	return '<span class="' . esc_attr($class) . '" role="img" aria-label="' . esc_attr(grosbois_t('meta.siteName')) . '">'
		. '<img src="' . esc_url(GROSBOIS_URI . '/assets/images/logo.png') . '" alt="" width="' . (int) $mark . '" height="' . (int) $mark . '" class="logo-mark">'
		. '</span>';
}

function grosbois_logo_link(string $variant = 'color', string $size = 'md'): string {
	if ($variant === 'color' && has_custom_logo()) {
		return (string) get_custom_logo();
	}
	return '<a href="' . esc_url(home_url('/')) . '" class="header-logo" aria-label="' . esc_attr(grosbois_t('meta.siteName')) . '">' . grosbois_wordmark($variant, $size) . '</a>';
}

function grosbois_image(int $id, string $ratio = '4/3', string $size = 'large'): string {
	if ($id > 0 && wp_attachment_is_image($id)) {
		return wp_get_attachment_image($id, $size, false, ['style' => 'width:100%;height:auto;aspect-ratio:' . $ratio . ';object-fit:cover;']);
	}
	$class = 'media-fallback ratio-' . str_replace('/', '-', $ratio);
	return '<div class="' . esc_attr($class) . '" role="img" aria-label="' . esc_attr(grosbois_t('a11y.placeholderImage')) . '"></div>';
}

function grosbois_breadcrumb(array $items): void {
	echo '<ol class="breadcrumb">';
	echo '<li><a href="' . esc_url(home_url('/')) . '">' . esc_html(grosbois_t('meta.siteName')) . '</a></li>';
	foreach ($items as $item) {
		$label = (string) ($item['label'] ?? '');
		$href = (string) ($item['href'] ?? '');
		echo '<li>';
		if ($href !== '') {
			echo '<a href="' . esc_url($href) . '">' . esc_html($label) . '</a>';
		} else {
			echo esc_html($label);
		}
		echo '</li>';
	}
	echo '</ol>';
}

function grosbois_hero(string $title, string $subtitle = '', string $eyebrow = '', bool $short = false, int $image_id = 0, string $image_url = ''): void {
	$class = $short ? 'short' : '';
	echo '<section class="hero-frame ' . esc_attr($class) . '">';
	if ($image_url !== '') {
		echo '<img src="' . esc_url($image_url) . '" alt="" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:center 42%;">';
		echo '<div class="overlay-hero" aria-hidden="true"></div>';
	} elseif ($image_id && wp_attachment_is_image($image_id)) {
		echo wp_get_attachment_image($image_id, 'full', false, ['style' => 'position:absolute;inset:0;width:100%;height:100%;object-fit:cover;']);
		echo '<div class="overlay-hero" aria-hidden="true"></div>';
	} elseif (! $image_id && $short === false && get_header_image() && is_front_page()) {
		echo '<img src="' . esc_url(get_header_image()) . '" alt="">';
		echo '<div class="overlay-hero" aria-hidden="true"></div>';
	} else {
		echo '<div class="hero-fallback ' . esc_attr($class) . '" style="position:absolute;inset:0;"></div>';
	}
	$home = is_front_page() && ! $short;
	echo '<div class="container-site" style="position:relative;z-index:1;padding-block:3rem;' . ($home ? 'text-align:center;' : '') . '">';
	if ($eyebrow !== '') {
		echo '<p class="eyebrow" style="color:var(--color-brick);">' . esc_html($eyebrow) . '</p>';
	}
	echo '<h1 style="color:#fff;' . ($home ? 'margin-inline:auto;' : '') . '">' . esc_html($title) . '</h1>';
	if ($subtitle !== '') {
		echo '<p class="lede" style="color:#fff;max-width:40rem;' . ($home ? 'margin-inline:auto;' : '') . '">' . esc_html($subtitle) . '</p>';
	}
	if ($home) {
		echo '<p class="mt-6"><a class="btn btn-cta btn-banner" href="#espaces">' . esc_html(grosbois_t('home.heroCta')) . '</a></p>';
	}
	echo '</div></section>';
}

function grosbois_espace_nom(WP_Post $post): string {
	if (grosbois_lang() === 'en') {
		$en = get_post_meta($post->ID, 'nom_en', true);
		if (is_string($en) && $en !== '') {
			return $en;
		}
	}
	return get_the_title($post);
}

function grosbois_evenement_court(WP_Post $post): string {
	$court = grosbois_meta_json($post->ID, 'titre_court', []);
	$label = grosbois_pick($court);
	if ($label !== '') {
		return $label;
	}
	return grosbois_evenement_titre($post);
}

function grosbois_event_place(WP_Post $post): string {
	$place = (string) get_post_meta($post->ID, 'categorie', true);
	if (in_array($place, ['chateau', 'centre', 'musee', 'domaine'], true)) {
		return $place;
	}
	$lieu = strtolower(grosbois_pick(grosbois_meta_json($post->ID, 'lieu', [])));
	if (str_contains($lieu, 'muse')) {
		return 'musee';
	}
	if (str_contains($lieu, 'entra') || str_contains($lieu, 'piste')) {
		return 'centre';
	}
	if (str_contains($lieu, 'chat') || str_contains($lieu, 'chât')) {
		return 'chateau';
	}
	return 'domaine';
}

function grosbois_event_place_label(string $place): string {
	$key = [
		'chateau' => 'agenda.placeCastle',
		'centre' => 'agenda.placeCentre',
		'musee' => 'agenda.placeMuseum',
		'domaine' => 'agenda.placeEstate',
	][$place] ?? 'agenda.placeEstate';
	return grosbois_t($key);
}

function grosbois_evenement_titre(WP_Post $post): string {
	if (grosbois_lang() === 'en') {
		$en = get_post_meta($post->ID, 'titre_en', true);
		if (is_string($en) && $en !== '') {
			return $en;
		}
	}
	return get_the_title($post);
}

function grosbois_i18n_meta(int $post_id, string $key): string {
	return grosbois_pick(grosbois_meta_json($post_id, $key, ['fr' => '', 'en' => '']));
}

function grosbois_espaces(): array {
	return get_posts([
		'post_type' => 'espace',
		'post_status' => 'publish',
		'posts_per_page' => -1,
		'meta_key' => 'ordre',
		'orderby' => 'meta_value_num',
		'order' => 'ASC',
	]);
}

function grosbois_evenements(): array {
	return get_posts([
		'post_type' => 'evenement',
		'post_status' => 'publish',
		'posts_per_page' => -1,
		'meta_key' => 'date_debut',
		'orderby' => 'meta_value',
		'order' => 'ASC',
	]);
}

function grosbois_event_type_label(string $type): string {
	$map = [
		'visite-guidee' => ['fr' => 'Visite guidée', 'en' => 'Guided tour'],
		'evenement' => ['fr' => 'Événement', 'en' => 'Event'],
		'journee-speciale' => ['fr' => 'Journée spéciale', 'en' => 'Special day'],
	];
	$lang = grosbois_lang();
	return $map[$type][$lang] ?? $type;
}

function grosbois_event_audience_label(string $audience): string {
	$map = [
		'tout-public' => ['fr' => 'Tout public', 'en' => 'All audiences'],
		'famille' => ['fr' => 'Famille', 'en' => 'Family'],
		'groupe' => ['fr' => 'Groupes', 'en' => 'Groups'],
	];
	$lang = grosbois_lang();
	return $map[$audience][$lang] ?? $audience;
}

function grosbois_month_key(string $iso): string {
	return substr($iso, 0, 7);
}

function grosbois_month_label(string $key): string {
	$dt = DateTimeImmutable::createFromFormat('Y-m-d', $key . '-01');
	if (! $dt) {
		return $key;
	}
	$lang = grosbois_lang() === 'fr' ? 'fr_FR' : 'en_GB';
	if (class_exists('IntlDateFormatter')) {
		$fmt = new IntlDateFormatter($lang, IntlDateFormatter::NONE, IntlDateFormatter::NONE, wp_timezone(), IntlDateFormatter::GREGORIAN, 'LLLL y');
		$label = $fmt ? $fmt->format($dt) : '';
		if (is_string($label) && $label !== '') {
			return mb_strtoupper(mb_substr($label, 0, 1)) . mb_substr($label, 1);
		}
	}
	return wp_date('F Y', $dt->getTimestamp());
}

function grosbois_format_long_date(string $iso): string {
	$dt = date_create($iso);
	if (! $dt) {
		return $iso;
	}
	$lang = grosbois_lang() === 'fr' ? 'fr_FR' : 'en_GB';
	if (class_exists('IntlDateFormatter')) {
		$fmt = new IntlDateFormatter($lang, IntlDateFormatter::FULL, IntlDateFormatter::NONE, wp_timezone(), IntlDateFormatter::GREGORIAN, 'EEEE d MMMM y');
		$label = $fmt ? $fmt->format($dt) : '';
		if (is_string($label) && $label !== '') {
			return $label;
		}
	}
	return wp_date('l j F Y', $dt->getTimestamp());
}

function grosbois_peak_capacity(array $salles): ?int {
	$max = null;
	foreach ($salles as $salle) {
		foreach (($salle['capacites'] ?? []) as $value) {
			if ($value === null || $value === '') {
				continue;
			}
			$number = (int) $value;
			if ($max === null || $number > $max) {
				$max = $number;
			}
		}
	}
	return $max;
}

function grosbois_render_quote_table(?array $quote): void {
	$mention = is_array($quote) && ! empty($quote['mention']) ? (string) $quote['mention'] : grosbois_mention();
	if (! is_array($quote) || empty($quote['lignes'])) {
		if ($mention !== '') {
			echo '<p class="mt-4 text-sm text-ardoise">' . esc_html($mention) . '</p>';
		}
		return;
	}
	$lang = grosbois_lang();
	echo '<div class="mt-6" style="overflow-x:auto;"><table class="quote-table">';
	echo '<thead><tr><th>' . esc_html(grosbois_t('quote.colItem')) . '</th><th>' . esc_html(grosbois_t('quote.colDetail')) . '</th><th>' . esc_html(grosbois_t('quote.colAmount')) . '</th></tr></thead><tbody>';
	foreach ($quote['lignes'] as $row) {
		echo '<tr><td>' . esc_html((string) $row['label']) . '</td><td>' . esc_html((string) $row['detail']) . '</td><td style="text-align:right;">' . esc_html(grosbois_format_euros((float) $row['montantHT'], $lang)) . '</td></tr>';
	}
	echo '</tbody><tfoot>';
	$rate = (int) round(((float) ($quote['tauxTva'] ?? 0)) * 100);
	$rows = [
		grosbois_t('quote.totalHt') => grosbois_format_euros((float) $quote['totalHT'], $lang),
		grosbois_t('quote.vat', ['rate' => $rate]) => grosbois_format_euros((float) $quote['tva'], $lang),
		grosbois_t('quote.totalTtc') => grosbois_format_euros((float) $quote['totalTTC'], $lang),
	];
	foreach ($rows as $label => $amount) {
		echo '<tr><td colspan="2">' . esc_html($label) . '</td><td style="text-align:right;">' . esc_html($amount) . '</td></tr>';
	}
	echo '</tfoot></table></div>';
	echo '<p class="mt-4 text-sm text-ardoise">' . esc_html($mention) . '</p>';
}

function grosbois_labels(): array {
	return [
		['fr' => 'Monument historique', 'en' => 'Historic Monument'],
		['fr' => 'Forêt certifiée PEFC', 'en' => 'PEFC certified forest'],
		['fr' => 'Ville impériale', 'en' => 'Imperial City'],
		['fr' => 'La Demeure historique', 'en' => 'La Demeure historique'],
		['fr' => 'Guide Michelin', 'en' => 'Michelin Guide'],
		['fr' => 'Fondation du patrimoine', 'en' => 'Fondation du patrimoine'],
	];
}

function grosbois_partners(): array {
	return [
		['fr' => 'IdéeParis', 'en' => 'IdéeParis'],
		['fr' => 'Conseil départemental du Val-de-Marne', 'en' => 'Val-de-Marne County Council'],
		['fr' => 'Grand Paris Sud Est Avenir', 'en' => 'Grand Paris Sud Est Avenir'],
		['fr' => 'Ville de Boissy-Saint-Léger', 'en' => 'Town of Boissy-Saint-Léger'],
		['fr' => 'Ville de Marolles-en-Brie', 'en' => 'Town of Marolles-en-Brie'],
		['fr' => 'Fondation du patrimoine', 'en' => 'Fondation du patrimoine'],
		['fr' => 'ExploreParis', 'en' => 'ExploreParis'],
	];
}

function grosbois_facets(): array {
	return [
		[
			'fr' => 'Le château',
			'en' => 'The castle',
			'textFr' => '[Texte provisoire] Un passé royal, un bijou architectural du XVIIe siècle et des collections inestimables.',
			'textEn' => '[Placeholder] A royal past, a 17th-century architectural gem and priceless collections.',
		],
		[
			'fr' => 'Le centre d’entraînement',
			'en' => 'The training centre',
			'textFr' => '[Texte provisoire] De Joinville à Grosbois : des infrastructures de pointe où s’entraînent les cracks du trot.',
			'textEn' => '[Placeholder] From Joinville to Grosbois: state-of-the-art facilities where trotting champions train.',
		],
		[
			'fr' => 'Le musée du trot',
			'en' => 'The trotting museum',
			'textFr' => '[Texte provisoire] Du fiacre au sulky, deux siècles d’histoire et un centre de documentation.',
			'textEn' => '[Placeholder] From hackney cab to sulky, two centuries of history and a documentation centre.',
		],
	];
}

function grosbois_field_error(string $id): void {
	$errors = grosbois_form_state()['errors'];
	if (empty($errors[$id])) {
		echo '<span id="erreur-' . esc_attr($id) . '" class="field-error" hidden></span>';
		return;
	}
	echo '<span id="erreur-' . esc_attr($id) . '" class="field-error">' . esc_html((string) $errors[$id]) . '</span>';
}
