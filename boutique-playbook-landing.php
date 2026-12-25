<?php
/**
 * Plugin Name: Boutique Playbook Landing Page
 * Description: Replaces the WordPress homepage with the Boutique Instagram Marketing Playbook landing page.
 * Version: 1.0.5
 * Requires at least: 5.2
 * Requires PHP: 7.4
 */

if (!defined('ABSPATH')) {
    exit;
}

define('BOUTIQUE_PLAYBOOK_LANDING_URL', plugin_dir_url(__FILE__));
define('BOUTIQUE_PLAYBOOK_LANDING_VERSION', '1.0.5');

function boutique_playbook_landing_enqueue_styles()
{
    if (!is_front_page()) {
        return;
    }

    wp_enqueue_style(
        'boutique-playbook-landing',
        BOUTIQUE_PLAYBOOK_LANDING_URL . 'style.css',
        array(),
        BOUTIQUE_PLAYBOOK_LANDING_VERSION
    );
}
add_action('wp_enqueue_scripts', 'boutique_playbook_landing_enqueue_styles', 100);

function boutique_playbook_landing_document_title($title)
{
    if (is_front_page()) {
        return 'The Boutique Instagram Marketing Playbook | Gowtham Digital';
    }

    return $title;
}
add_filter('pre_get_document_title', 'boutique_playbook_landing_document_title');

function boutique_playbook_landing_template($template)
{
    if (is_front_page()) {
        return plugin_dir_path(__FILE__) . 'wordpress-front-page.php';
    }

    return $template;
}
add_filter('template_include', 'boutique_playbook_landing_template', 99);
