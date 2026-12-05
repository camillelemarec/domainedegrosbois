<?php
/**
 * Page introuvable.
 *
 * @package Grosbois
 */
defined('ABSPATH') || exit;
get_header();
?>
<div class="container-site" style="padding-block:4rem;">
	<h1><?php esc_html_e('Page introuvable', 'grosbois'); ?></h1>
	<p class="lede mt-4"><a href="<?php echo esc_url(home_url('/')); ?>"><?php grosbois_e('meta.siteName'); ?></a></p>
</div>
<?php
get_footer();
