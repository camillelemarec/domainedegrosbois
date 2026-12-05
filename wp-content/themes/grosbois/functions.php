<?php
/**
 * Thème classique Domaine de Grosbois.
 *
 * Dépôt : le prototype Astro reste la prévisualisation (npm run dev, GitHub Pages).
 * Ce dossier se copie tel quel dans wp-content/themes/grosbois sur Digdeo.
 * Il ne se branche pas sur WordPress.com.
 *
 * @package Grosbois
 */

defined('ABSPATH') || exit;

define('GROSBOIS_VERSION', '0.1.0');
define('GROSBOIS_DIR', get_template_directory());
define('GROSBOIS_URI', get_template_directory_uri());

require GROSBOIS_DIR . '/inc/i18n.php';
require GROSBOIS_DIR . '/inc/icons.php';
require GROSBOIS_DIR . '/inc/settings.php';
require GROSBOIS_DIR . '/inc/cpt.php';
require GROSBOIS_DIR . '/inc/meta.php';
require GROSBOIS_DIR . '/inc/quote.php';
require GROSBOIS_DIR . '/inc/demande.php';
require GROSBOIS_DIR . '/inc/template-tags.php';
require GROSBOIS_DIR . '/inc/nav.php';
require GROSBOIS_DIR . '/inc/meta-boxes.php';
require GROSBOIS_DIR . '/inc/setup.php';
require GROSBOIS_DIR . '/inc/install.php';
