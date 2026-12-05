<?php
/**
 * En-tête du thème.
 *
 * @package Grosbois
 */
defined('ABSPATH') || exit;
$site = grosbois_site();
$lang_url = '';
if (function_exists('pll_the_languages')) {
	$langs = pll_the_languages(['raw' => 1]);
	$target = grosbois_lang() === 'fr' ? 'en' : 'fr';
	if (is_array($langs) && ! empty($langs[$target]['url'])) {
		$lang_url = (string) $langs[$target]['url'];
	}
}
$tickets = grosbois_url((string) ($site['ticketingUrl'] ?? '/agenda/#billetterie'));
$devis = grosbois_template_url('page-templates/devis-privatisation.php');
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo('charset'); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="sr-only" href="#contenu"><?php grosbois_e('a11y.skipToContent'); ?></a>
<header class="site-header" data-header>
	<div class="header-top container-site">
		<ul class="header-social" aria-label="<?php echo esc_attr(grosbois_t('a11y.social')); ?>">
			<?php foreach (($site['social'] ?? []) as $social) : ?>
				<li><a href="<?php echo esc_url((string) ($social['url'] ?? '#')); ?>" <?php echo (($social['url'] ?? '#') !== '#') ? 'target="_blank" rel="noopener"' : ''; ?>><?php echo grosbois_icon((string) ($social['id'] ?? ''), 16); ?><span class="sr-only"><?php echo esc_html((string) ($social['label'] ?? '')); ?></span></a></li>
			<?php endforeach; ?>
		</ul>
		<?php if (has_custom_logo()) : ?>
			<span class="logo-plate"><?php echo get_custom_logo(); ?></span>
		<?php else : ?>
			<a href="<?php echo esc_url(home_url('/')); ?>" class="header-logo" aria-label="<?php echo esc_attr(grosbois_t('meta.siteName')); ?>">
				<span class="logo-plate"><?php echo grosbois_wordmark('color', 'lg'); ?></span>
			</a>
		<?php endif; ?>
		<div class="header-tools">
			<a class="header-text-link" href="<?php echo esc_url($tickets); ?>"><?php echo grosbois_icon('ticket', 16); ?> <?php grosbois_e('header.tickets'); ?></a>
			<span class="header-sep" aria-hidden="true">|</span>
			<a class="header-text-link" href="<?php echo esc_url($devis); ?>"><?php grosbois_e('header.contact'); ?></a>
			<?php if ($lang_url !== '') : ?>
				<span class="header-sep" aria-hidden="true">|</span>
				<a class="lang-toggle header-text-link" href="<?php echo esc_url($lang_url); ?>" lang="<?php echo grosbois_lang() === 'fr' ? 'en' : 'fr'; ?>"><?php echo grosbois_lang() === 'fr' ? 'EN' : 'FR'; ?><span class="sr-only"><?php grosbois_e('a11y.switchLang'); ?></span></a>
			<?php endif; ?>
			<button type="button" class="menu-toggle" aria-expanded="false" aria-controls="mobile-menu" data-mobile-toggle>
				<span class="sr-only"><?php grosbois_e('a11y.openMenu'); ?></span>
				<?php echo grosbois_icon('menu', 26); ?>
			</button>
		</div>
	</div>
	<nav class="main-nav container-site" aria-label="<?php echo esc_attr(grosbois_t('a11y.mainNav')); ?>" data-main-nav>
		<?php grosbois_primary_menu('menu-principal'); ?>
	</nav>
	<div id="mobile-menu" class="mobile-menu" hidden data-mobile-menu>
		<div class="container-site cluster" style="justify-content:space-between;min-height:var(--header-height);">
			<?php echo grosbois_logo_link('color', 'md'); ?>
			<button type="button" data-mobile-close aria-label="<?php echo esc_attr(grosbois_t('a11y.closeMenu')); ?>" style="background:transparent;border:0;"><?php echo grosbois_icon('x', 26); ?></button>
		</div>
		<div class="container-site" style="padding-bottom:2rem;">
			<div class="cluster" style="margin:1rem 0;">
				<a class="btn btn-gold" href="<?php echo esc_url($tickets); ?>"><?php echo grosbois_icon('ticket', 18); ?> <?php grosbois_e('header.tickets'); ?></a>
				<a class="btn btn-cta" href="<?php echo esc_url($devis); ?>"><?php grosbois_e('header.contact'); ?></a>
			</div>
			<?php grosbois_primary_menu('menu-mobile'); ?>
			<p class="mt-4"><a href="<?php echo esc_url((string) ($site['phone']['href'] ?? '')); ?>"><?php echo grosbois_icon('phone', 18); ?> <?php echo esc_html((string) ($site['phone']['display'] ?? '')); ?></a></p>
		</div>
	</div>
</header>
<main id="contenu" tabindex="-1">
