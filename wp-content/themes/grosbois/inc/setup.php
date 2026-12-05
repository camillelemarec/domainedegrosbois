<?php
/**
 * Supports, feuilles, scripts, balises d’en-tête.
 *
 * @package Grosbois
 */

defined('ABSPATH') || exit;

function grosbois_setup(): void {
	load_theme_textdomain('grosbois', GROSBOIS_DIR . '/languages');
	add_theme_support('title-tag');
	add_theme_support('post-thumbnails');
	add_theme_support('custom-logo', [
		'height' => 80,
		'width' => 240,
		'flex-height' => true,
		'flex-width' => true,
	]);
	add_theme_support('custom-header', [
		'width' => 1920,
		'height' => 1080,
		'flex-width' => true,
		'flex-height' => true,
		'header-text' => false,
	]);
	add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script']);
	add_theme_support('responsive-embeds');
	register_nav_menus([
		'principal' => __('Menu principal', 'grosbois'),
		'pied' => __('Menu de pied de page', 'grosbois'),
	]);
	add_image_size('grosbois-card', 960, 720, true);
}
add_action('after_setup_theme', 'grosbois_setup');

function grosbois_assets(): void {
	$css = GROSBOIS_DIR . '/assets/css/theme.css';
	wp_enqueue_style(
		'grosbois',
		GROSBOIS_URI . '/assets/css/theme.css',
		[],
		file_exists($css) ? (string) filemtime($css) : GROSBOIS_VERSION
	);
	wp_enqueue_script(
		'grosbois-theme',
		GROSBOIS_URI . '/assets/js/theme.js',
		[],
		GROSBOIS_VERSION,
		['in_footer' => true, 'strategy' => 'defer']
	);
	if (is_post_type_archive('evenement') || is_page_template('page-templates/agenda.php')) {
		wp_enqueue_script(
			'grosbois-agenda',
			GROSBOIS_URI . '/assets/js/agenda.js',
			[],
			GROSBOIS_VERSION,
			['in_footer' => true, 'strategy' => 'defer']
		);
	}
	if (is_page_template(['page-templates/devis-privatisation.php', 'page-templates/devis-visite.php'])) {
		wp_enqueue_script(
			'grosbois-quote',
			GROSBOIS_URI . '/assets/js/quote.js',
			[],
			GROSBOIS_VERSION,
			['in_footer' => true, 'strategy' => 'defer']
		);
		wp_add_inline_script(
			'grosbois-quote',
			'var grosboisQuote = ' . wp_json_encode([
				'tarifs' => grosbois_tarifs(),
				'lang' => grosbois_lang(),
				'catalog' => grosbois_school_catalog(),
				'copy' => grosbois_quote_copy(),
			]) . ';',
			'before'
		);
	}
}
add_action('wp_enqueue_scripts', 'grosbois_assets');

function grosbois_quote_copy(): array {
	$fr = grosbois_catalog('fr')['quote'] ?? [];
	$out = [];
	foreach ($fr as $key => $value) {
		if (is_string($value)) {
			$out[$key] = grosbois_t('quote.' . $key);
		}
	}
	foreach (['previewTitle', 'previewNote', 'send', 'sendQuestion', 'aside1', 'aside2', 'aside3'] as $key) {
		$out[$key] = grosbois_ui($key);
	}
	return $out;
}

function grosbois_admin_assets(string $hook): void {
	if ($hook !== 'post.php' && $hook !== 'post-new.php') {
		return;
	}
	$screen = get_current_screen();
	if (! $screen || ! in_array($screen->post_type, ['espace', 'evenement'], true)) {
		return;
	}
	wp_enqueue_media();
	wp_enqueue_script(
		'grosbois-admin',
		GROSBOIS_URI . '/assets/js/admin.js',
		['jquery'],
		GROSBOIS_VERSION,
		true
	);
}
add_action('admin_enqueue_scripts', 'grosbois_admin_assets');

function grosbois_body_class(array $classes): array {
	$classes[] = 'grosbois';
	return $classes;
}
add_filter('body_class', 'grosbois_body_class');

function grosbois_head_meta(): void {
	if (defined('WPSEO_VERSION') || class_exists('RankMath')) {
		return;
	}
	$site = grosbois_site();
	$description = grosbois_t('meta.tagline');
	if (is_singular()) {
		$excerpt = get_the_excerpt();
		if (is_string($excerpt) && $excerpt !== '') {
			$description = wp_strip_all_tags($excerpt);
		}
	}
	echo '<meta name="description" content="' . esc_attr($description) . '">' . "\n";
	echo '<meta name="theme-color" content="#081623">' . "\n";
	echo '<meta property="og:site_name" content="' . esc_attr((string) ($site['name'] ?? '')) . '">' . "\n";
	echo '<meta property="og:title" content="' . esc_attr(wp_get_document_title()) . '">' . "\n";
	echo '<meta property="og:description" content="' . esc_attr($description) . '">' . "\n";
	echo '<meta property="og:locale" content="' . (grosbois_lang() === 'en' ? 'en_GB' : 'fr_FR') . '">' . "\n";
	if (is_front_page()) {
		$publisher = $site['publisher'] ?? [];
		$payload = [
			'@context' => 'https://schema.org',
			'@type' => ['TouristAttraction', 'EventVenue'],
			'name' => $site['name'] ?? '',
			'description' => $description,
			'url' => home_url('/'),
			'address' => [
				'@type' => 'PostalAddress',
				'postalCode' => $site['address']['postalCode'] ?? '',
				'addressLocality' => $site['address']['city'] ?? '',
				'addressCountry' => 'FR',
			],
			'parentOrganization' => [
				'@type' => 'Organization',
				'name' => $publisher['name'] ?? '',
				'url' => $publisher['website'] ?? '',
			],
		];
		echo '<script type="application/ld+json">' . wp_json_encode($payload) . '</script>' . "\n";
	}
}
add_action('wp_head', 'grosbois_head_meta', 1);

function grosbois_demande_admin_query(WP_Query $query): void {
	if (! is_admin() || ! $query->is_main_query()) {
		return;
	}
	if ($query->get('post_type') === 'demande' && ! $query->get('orderby')) {
		$query->set('orderby', 'date');
		$query->set('order', 'DESC');
	}
}
add_action('pre_get_posts', 'grosbois_demande_admin_query');

function grosbois_lock_editor_typography(): void {
	add_theme_support('editor-styles');
	add_editor_style('assets/css/theme.css');
}
add_action('after_setup_theme', 'grosbois_lock_editor_typography', 20);

function grosbois_tinymce_plain_paste(array $init): array {
	$init['paste_as_text'] = true;
	$init['paste_webkit_styles'] = 'none';
	$init['paste_remove_styles'] = true;
	$init['paste_remove_spans'] = true;
	$init['font_formats'] = '';
	return $init;
}
add_filter('tiny_mce_before_init', 'grosbois_tinymce_plain_paste');

function grosbois_strip_foreign_markup(string $content): string {
	$content = preg_replace('/<\/?font[^>]*>/i', '', $content) ?? $content;
	$content = preg_replace('/\sstyle=("|\')[^"\']*\1/i', '', $content) ?? $content;
	return $content;
}
add_filter('content_save_pre', 'grosbois_strip_foreign_markup');

function grosbois_block_editor_plain_paste(): void {
	wp_add_inline_script(
		'wp-block-editor',
		"wp.domReady(function(){document.addEventListener('paste',function(event){var root=document.querySelector('.editor-styles-wrapper');if(!root||!root.contains(event.target))return;var text=(event.clipboardData||window.clipboardData)&& (event.clipboardData||window.clipboardData).getData('text/plain');if(!text)return;event.preventDefault();event.stopPropagation();document.execCommand('insertText',false,text);},true);});"
	);
}
add_action('enqueue_block_editor_assets', 'grosbois_block_editor_plain_paste');
