<?php
/**
 * Template Name: Demande de devis
 *
 * @package Grosbois
 */
defined('ABSPATH') || exit;
get_header();
get_template_part('template-parts/devis', null, ['contexte' => 'privatisation']);
get_footer();
