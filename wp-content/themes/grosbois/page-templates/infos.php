<?php
/**
 * Template Name: Infos pratiques
 *
 * @package Grosbois
 */
defined('ABSPATH') || exit;
get_header();
$site = grosbois_site();
$entrances = $site['entrances'] ?? [];
?>
<div class="container-site" style="padding-block:2.5rem;">
	<?php grosbois_breadcrumb([['label' => grosbois_t('pages.infoTitle')]]); ?>
	<h1 class="mt-8"><?php grosbois_e('pages.infoTitle'); ?></h1>
	<p class="lede mt-4"><?php grosbois_e('pages.infoLead'); ?></p>
	<div class="cols-2 mt-8">
		<div>
			<h2><?php grosbois_e('footer.address'); ?></h2>
			<p class="mt-3"><?php echo esc_html(grosbois_pick($site['address']['street'] ?? '')); ?><br><?php echo esc_html(($site['address']['postalCode'] ?? '') . ' ' . ($site['address']['city'] ?? '')); ?></p>
			<p class="mt-3"><?php echo esc_html(grosbois_site_text($site['hours'] ?? '')); ?></p>
			<p class="mt-3"><a href="<?php echo esc_url((string) ($site['phone']['href'] ?? '')); ?>"><?php echo esc_html((string) ($site['phone']['display'] ?? '')); ?></a><br><a href="<?php echo esc_url((string) ($site['email']['href'] ?? '')); ?>"><?php echo esc_html((string) ($site['email']['display'] ?? '')); ?></a></p>
		</div>
		<div>
			<?php foreach (['vehicles', 'pedestrians'] as $key) :
				$entry = $entrances[$key] ?? [];
				?>
				<h2><?php echo esc_html(grosbois_pick($entry['label'] ?? '')); ?></h2>
				<p class="mt-2"><?php echo esc_html((string) ($entry['address'] ?? '')); ?></p>
				<?php if (! empty($entry['addressNote'])) : ?><p><?php echo esc_html((string) $entry['addressNote']); ?></p><?php endif; ?>
				<p><?php echo esc_html((string) ($entry['gps'] ?? '')); ?></p>
			<?php endforeach; ?>
		</div>
	</div>
	<?php if (get_the_content()) : ?><div class="prose-site mt-8"><?php the_content(); ?></div><?php endif; ?>
</div>
<?php
get_footer();
