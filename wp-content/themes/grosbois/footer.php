<?php
/**
 * Pied de page.
 *
 * @package Grosbois
 */
defined('ABSPATH') || exit;
$site = grosbois_site();
$lang = grosbois_lang();
$address = $site['address'] ?? [];
$street = grosbois_pick($address['street'] ?? '');
$phone = $site['phone'] ?? [];
$email = $site['email'] ?? [];
$publisher = $site['publisher'] ?? [];
?>
</main>
<footer class="bg-nuit" style="color:#e4e8ee;margin-top:auto;">
	<section class="container-site" style="padding-block:1.5rem;" aria-labelledby="labels-title">
		<h2 id="labels-title" class="font-body" style="text-align:center;font-size:var(--text-xs);letter-spacing:0.2em;text-transform:uppercase;color:var(--color-gold);"><?php grosbois_e('footer.labels'); ?></h2>
		<ul class="cluster" style="justify-content:center;list-style:none;padding:0;margin:1rem 0 0;">
			<?php foreach (grosbois_labels() as $label) : ?>
				<li><span class="badge badge-outline" style="color:#fff;border-color:rgb(255 255 255 / .35);"><?php echo esc_html($lang === 'en' ? $label['en'] : $label['fr']); ?></span></li>
			<?php endforeach; ?>
		</ul>
	</section>
	<div class="container-site cols-12" style="padding-bottom:3rem;">
		<div class="span-4">
			<a href="<?php echo esc_url(home_url('/')); ?>" aria-label="<?php echo esc_attr(grosbois_t('meta.siteName')); ?>" style="display:inline-flex;align-items:center;gap:.85rem;color:#fff;text-decoration:none;"><?php echo grosbois_wordmark('light', 'md'); ?><span style="max-width:9rem;color:#fff;font-family:var(--font-display);font-size:1.15rem;font-weight:600;line-height:1.15;">Domaine de Grosbois</span></a>
			<p class="mt-4" style="max-width:24rem;font-size:var(--text-sm);"><?php echo esc_html(grosbois_site_text($site['shortDescription'] ?? '')); ?></p>
			<ul class="cluster" style="list-style:none;padding:0;" aria-label="<?php echo esc_attr(grosbois_t('a11y.social')); ?>">
				<?php foreach (($site['social'] ?? []) as $social) : ?>
					<li><a href="<?php echo esc_url((string) ($social['url'] ?? '#')); ?>" <?php echo (($social['url'] ?? '#') !== '#') ? 'target="_blank" rel="noopener"' : ''; ?>><?php echo grosbois_icon((string) ($social['id'] ?? ''), 18); ?><span class="sr-only"><?php echo esc_html((string) ($social['label'] ?? '')); ?></span></a></li>
				<?php endforeach; ?>
			</ul>
		</div>
		<div class="span-3">
			<h2 class="font-body" style="font-size:var(--text-sm);letter-spacing:0.15em;text-transform:uppercase;color:var(--color-gold);"><?php grosbois_e('footer.address'); ?></h2>
			<address class="mt-3" style="font-style:normal;font-size:var(--text-sm);">
				<strong style="color:#fff;"><?php echo esc_html((string) ($site['name'] ?? '')); ?></strong><br>
				<?php echo esc_html($street); ?><br>
				<?php echo esc_html((string) ($address['postalCode'] ?? '') . ' ' . (string) ($address['city'] ?? '')); ?><br>
				<a style="color:#fff;" href="<?php echo esc_url((string) ($phone['href'] ?? '')); ?>"><?php echo grosbois_icon('phone', 16); ?> <?php echo esc_html((string) ($phone['display'] ?? '')); ?></a><br>
				<a style="color:#fff;" href="<?php echo esc_url((string) ($email['href'] ?? '')); ?>"><?php echo grosbois_icon('mail', 16); ?> <?php echo esc_html((string) ($email['display'] ?? '')); ?></a>
			</address>
			<p class="mt-3" style="font-size:var(--text-xs);"><?php echo esc_html(grosbois_site_text($site['hours'] ?? '')); ?></p>
		</div>
		<nav class="span-3 footer-nav" aria-label="<?php echo esc_attr(grosbois_t('a11y.footerNav')); ?>">
			<h2 class="font-body" style="font-size:var(--text-sm);letter-spacing:0.15em;text-transform:uppercase;color:var(--color-gold);"><?php grosbois_e('meta.siteName'); ?></h2>
			<?php grosbois_footer_menu(); ?>
			<p><button type="button" data-cookie-settings style="background:transparent;border:0;color:#fff;padding:0.4rem 0;"><?php echo grosbois_icon('cookie', 16); ?> <?php grosbois_e('footer.cookieSettings'); ?></button></p>
		</nav>
		<div class="span-2">
			<h2 class="font-body" style="font-size:var(--text-sm);letter-spacing:0.15em;text-transform:uppercase;color:var(--color-gold);">LeTROT</h2>
			<ul class="menu">
				<?php foreach (($site['crossLinks'] ?? []) as $link) : ?>
					<li><a style="color:#fff;" href="<?php echo esc_url((string) $link['url']); ?>" target="_blank" rel="noopener"><?php echo esc_html((string) $link['label']); ?></a></li>
				<?php endforeach; ?>
			</ul>
		</div>
	</div>
	<section class="container-site" style="padding-bottom:1.5rem;border-top:1px solid rgb(255 255 255 / .1);" aria-labelledby="partners-title">
		<h2 id="partners-title" class="font-body" style="text-align:center;font-size:var(--text-xs);letter-spacing:0.2em;text-transform:uppercase;color:var(--color-gold);"><?php grosbois_e('footer.partners'); ?></h2>
		<ul class="cluster" style="justify-content:center;list-style:none;padding:0;">
			<?php foreach (grosbois_partners() as $partner) : ?>
				<li><span style="font-size:var(--text-sm);"><?php echo esc_html($lang === 'en' ? $partner['en'] : $partner['fr']); ?></span></li>
			<?php endforeach; ?>
		</ul>
	</section>
	<div class="container-site cluster" style="justify-content:space-between;padding-block:1.5rem;border-top:1px solid rgb(255 255 255 / .1);font-size:var(--text-xs);">
		<p><?php echo esc_html(grosbois_t('footer.copyright', ['year' => wp_date('Y')])); ?></p>
		<a style="color:#fff;" href="<?php echo esc_url((string) ($publisher['website'] ?? '')); ?>" target="_blank" rel="noopener"><?php grosbois_e('footer.setf'); ?></a>
	</div>
</footer>
<div id="cookie-banner" class="hidden no-print" data-cookie-banner role="region" aria-label="<?php echo esc_attr(grosbois_t('cookies.title')); ?>" style="position:fixed;left:1rem;bottom:1rem;z-index:60;max-width:36rem;background:#fff;color:var(--color-ink);border:1px solid var(--color-setf-blue-light);border-radius:var(--radius-md);padding:1rem;box-shadow:var(--shadow-lg);">
	<h2 class="font-display" style="font-size:1.25rem;"><?php grosbois_e('cookies.title'); ?></h2>
	<p class="mt-2" style="font-size:var(--text-sm);"><?php grosbois_e('cookies.text'); ?></p>
	<div class="cluster mt-3">
		<button type="button" class="btn btn-primary btn-sm" data-cookie-action="accept"><?php grosbois_e('cookies.accept'); ?></button>
		<button type="button" class="btn btn-outline btn-sm" data-cookie-action="refuse"><?php grosbois_e('cookies.refuse'); ?></button>
		<button type="button" class="btn btn-ghost btn-sm" data-cookie-action="customize"><?php grosbois_e('cookies.customize'); ?></button>
	</div>
	<p class="mt-2" style="font-size:var(--text-xs);"><?php grosbois_e('cookies.notice'); ?></p>
</div>
<?php wp_footer(); ?>
</body>
</html>
