<?php
/**
 * Accueil calé sur la maquette client.
 *
 * @package Grosbois
 */
defined('ABSPATH') || exit;
get_header();
$lang = grosbois_lang();
$evenements = array_slice(grosbois_evenements(), 0, 3);
$tickets = grosbois_url((string) (grosbois_site()['ticketingUrl'] ?? '/agenda/'));
$infos = grosbois_template_url('page-templates/infos.php');
?>
<?php
$visit_image = GROSBOIS_URI . '/assets/images/chateau/20160809_153932JLL_9907bd.jpg';
$discover_image = GROSBOIS_URI . '/assets/images/centre-entrainement/' . rawurlencode('Pistes-des-qualifications-château-J.-M.PAROISSIEN.jpg');
grosbois_hero(grosbois_t('home.heroTitle'), grosbois_t('home.heroSubtitle'), '', false, 0, GROSBOIS_URI . '/assets/images/chateau/20160809_154103JLL_8989.jpg');
?>
<section class="section" id="espaces">
	<div class="container-site">
		<ul class="grid-cards thirds" style="list-style:none;padding:0;">
			<?php
			$pillars = [
				['href' => home_url('/#espaces'), 'title' => grosbois_t('nav.privatiser'), 'text' => grosbois_t('home.pillarPrivatize'), 'image' => '', 'reveal' => true],
				['href' => get_post_type_archive_link('evenement') ?: home_url('/agenda/'), 'title' => grosbois_t('nav.visiter'), 'text' => grosbois_t('home.pillarVisit'), 'image' => $visit_image],
				['href' => home_url('/#decouvrir'), 'title' => grosbois_t('nav.decouvrir'), 'text' => grosbois_t('home.pillarDiscover'), 'image' => $discover_image],
			];
			foreach ($pillars as $pillar) :
				?>
				<li style="text-align:center;">
					<a href="<?php echo esc_url($pillar['href']); ?>"<?php echo ! empty($pillar['reveal']) ? ' class="pillar-privatiser"' : ''; ?>>
						<?php if ($pillar['image'] !== '') : ?>
							<img src="<?php echo esc_url($pillar['image']); ?>" alt="" style="width:100%;aspect-ratio:16/9;object-fit:cover;">
						<?php else : ?>
							<div class="media-fallback ratio-16-9" role="img" aria-label="<?php echo esc_attr($pillar['title']); ?>"></div>
						<?php endif; ?>
						<h2 style="letter-spacing:0.16em;text-transform:uppercase;font-size:1.6rem;"><?php echo esc_html($pillar['title']); ?></h2>
						<p><?php echo esc_html($pillar['text']); ?></p>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
		<div class="spaces-mosaic">
			<div class="spaces-mosaic-inner">
				<ul class="spaces-grid">
					<?php foreach (grosbois_espaces() as $espace) : ?>
						<li>
							<a class="space-tile" href="<?php echo esc_url(get_permalink($espace)); ?>">
								<?php echo get_the_post_thumbnail($espace, 'medium_large', ['style' => 'width:100%;aspect-ratio:4/3;object-fit:cover;']); ?>
								<span class="space-tile-name"><?php echo esc_html(grosbois_espace_nom($espace)); ?></span>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</div>
	</div>
</section>
<style>
	#espaces { scroll-margin-top: var(--header-height); }
	.spaces-mosaic { display: grid; grid-template-rows: 0fr; transition: grid-template-rows .4s ease; }
	.spaces-mosaic-inner { min-height: 0; overflow: hidden; }
	#espaces:target .spaces-mosaic,
	#espaces.is-open .spaces-mosaic,
	#espaces:has(.pillar-privatiser:hover) .spaces-mosaic,
	#espaces:has(.pillar-privatiser:focus-within) .spaces-mosaic,
	#espaces:has(.spaces-mosaic:hover) .spaces-mosaic { grid-template-rows: 1fr; }
	.spaces-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(14rem, 1fr)); gap: .75rem; margin: 2.75rem 0 0; padding: 0; list-style: none; }
	.space-tile { position: relative; display: block; color: #fff; text-decoration: none; }
	.space-tile-name { position: absolute; right: 0; bottom: 0; left: 0; padding: 2rem .85rem .85rem; background: linear-gradient(transparent, rgb(8 22 40 / .82)); text-align: center; text-transform: uppercase; letter-spacing: .06em; }
</style>
<section class="section" id="decouvrir" style="padding-top:0;">
	<div class="container-site" style="text-align:center;">
		<h2><?php grosbois_e('home.prepareTitle'); ?></h2>
		<p class="section-lead" style="margin-inline:auto;"><?php grosbois_e('home.prepareLead'); ?></p>
		<ul class="home-prepare">
			<li><a href="<?php echo esc_url($infos); ?>"><?php echo grosbois_icon('map-pin', 28); ?><span><?php grosbois_e('home.prepareAccess'); ?></span></a></li>
			<li><a href="<?php echo esc_url(get_post_type_archive_link('evenement') ?: home_url('/agenda/')); ?>"><?php echo grosbois_icon('calendar', 28); ?><span><?php grosbois_e('home.prepareVisits'); ?></span></a></li>
			<li><a href="<?php echo esc_url($tickets); ?>"><?php echo grosbois_icon('ticket', 28); ?><span><?php grosbois_e('home.prepareTickets'); ?></span></a></li>
		</ul>
	</div>
</section>
<section class="section bg-nuit" id="privatiser" style="color:#fff;">
	<div class="container-site" style="text-align:center;">
		<h2 style="color:#fff;"><?php grosbois_e('home.newsTitle'); ?></h2>
		<p><?php grosbois_e('home.newsLead'); ?></p>
		<div class="grid-cards thirds mt-8" style="text-align:left;">
			<?php foreach ($evenements as $event) : ?>
				<?php get_template_part('template-parts/event-card', null, ['post_id' => $event->ID, 'compact' => true]); ?>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<section class="section" aria-labelledby="newsletter-titre">
	<div class="container-site" style="max-width:40rem;text-align:center;">
		<h2 id="newsletter-titre" style="letter-spacing:0.16em;text-transform:uppercase;"><?php grosbois_e('newsletter.title'); ?></h2>
		<p><?php grosbois_e('newsletter.text'); ?></p>
		<form class="cluster mt-6" style="justify-content:center;" action="<?php echo esc_url(grosbois_template_url('page-templates/grosbois.php')); ?>">
			<label class="sr-only" for="nl-email"><?php grosbois_e('newsletter.email'); ?></label>
			<input class="input" id="nl-email" type="email" name="email" required placeholder="<?php echo esc_attr(grosbois_t('newsletter.email')); ?>" style="min-width:16rem;">
			<button class="btn btn-cta btn-banner" type="submit"><?php grosbois_e('newsletter.submit'); ?></button>
		</form>
		<p class="mt-3" style="font-size:var(--text-xs);"><?php grosbois_e('newsletter.demo'); ?></p>
	</div>
</section>
<?php
get_footer();
