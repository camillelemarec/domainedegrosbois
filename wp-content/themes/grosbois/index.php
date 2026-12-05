<?php
/**
 * Secours : liste d’articles.
 *
 * @package Grosbois
 */
defined('ABSPATH') || exit;
get_header();
echo '<div class="container-site" style="padding-block:2.5rem;">';
if (have_posts()) {
	while (have_posts()) {
		the_post();
		echo '<article class="mt-6"><h2><a href="' . esc_url(get_permalink()) . '">' . esc_html(get_the_title()) . '</a></h2>';
		echo '<p>' . esc_html(get_the_excerpt()) . '</p></article>';
	}
	the_posts_pagination();
} else {
	echo '<p>' . esc_html__('Aucun contenu publié.', 'grosbois') . '</p>';
}
echo '</div>';
get_footer();
