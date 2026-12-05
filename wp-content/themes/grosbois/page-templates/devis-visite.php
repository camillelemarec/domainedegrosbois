<?php
/**
 * Template Name: Réserver une visite
 *
 * @package Grosbois
 */
defined('ABSPATH') || exit;
get_header();
get_template_part('template-parts/devis', null, ['contexte' => 'visite']);
get_footer();
