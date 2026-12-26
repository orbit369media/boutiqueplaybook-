<?php
/**
 * Plugin Name: Boutique Playbook Landing Page
 * Description: Replaces the WordPress homepage with the Boutique Instagram Marketing Playbook landing page.
 * Version: 1.0.19
 * Requires at least: 5.2
 * Requires PHP: 7.4
 */

if (!defined('ABSPATH')) {
    exit;
}

define('BOUTIQUE_PLAYBOOK_LANDING_URL', plugin_dir_url(__FILE__));
define('BOUTIQUE_PLAYBOOK_LANDING_VERSION', '1.0.19');

function boutique_playbook_landing_enqueue_styles()
{
    if (is_front_page()) {
        wp_enqueue_style(
            'boutique-playbook-landing',
            BOUTIQUE_PLAYBOOK_LANDING_URL . 'style.css',
            array(),
            BOUTIQUE_PLAYBOOK_LANDING_VERSION
        );
        return;
    }

    $is_payment_endpoint = function_exists('is_wc_endpoint_url')
        && (is_wc_endpoint_url('order-pay') || is_wc_endpoint_url('order-received'));
    $is_woocommerce_page = (function_exists('is_woocommerce') && is_woocommerce())
        || (function_exists('is_cart') && is_cart())
        || (function_exists('is_checkout') && is_checkout())
        || $is_payment_endpoint;

    if (!$is_woocommerce_page) {
        return;
    }

    wp_enqueue_style(
        'boutique-playbook-woocommerce-fonts',
        'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600&family=Manrope:wght@400;500;600;700&display=swap',
        array(),
        null
    );

    wp_enqueue_style(
        'boutique-playbook-woocommerce',
        BOUTIQUE_PLAYBOOK_LANDING_URL . 'woocommerce.css',
        array('boutique-playbook-woocommerce-fonts'),
        BOUTIQUE_PLAYBOOK_LANDING_VERSION
    );

    wp_enqueue_script(
        'boutique-playbook-woocommerce',
        BOUTIQUE_PLAYBOOK_LANDING_URL . 'woocommerce.js',
        array(),
        BOUTIQUE_PLAYBOOK_LANDING_VERSION,
        true
    );
}
add_action('wp_enqueue_scripts', 'boutique_playbook_landing_enqueue_styles', 100);

function boutique_playbook_landing_disable_coupons($enabled)
{
    return false;
}
add_filter('woocommerce_coupons_enabled', 'boutique_playbook_landing_disable_coupons');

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
