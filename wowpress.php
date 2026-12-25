<?php
/*
Plugin Name: WowPress (parche Thrallguards)
Plugin URI: https://github.com/yimgame/WowPress-parche-Thrallguards-
Description: Adds WordPress shortcode and href links to World of Warcraft items from Wowhead. Continuación de WowPress, de Matt 'The Yeti' Burnett, con la vulnerabilidad CVE-2026-5508 corregida.
Author: Matt 'The Yeti' Burnett
Author URI: https://wordpress.org/plugins/wowpress/
Version: 1.0.1
Update URI: false
*/

if (!defined('ABSPATH')) {
    exit;
}

function wowpress_header() {
    wp_enqueue_script('power', 'https://static.wowhead.com/widgets/power.js');
    wp_enqueue_script('wowpress', plugins_url('wowpress.js', __FILE__));
}

function wowpress_shortcode($atts) {
    $a = shortcode_atts( array(
        'id' => '19019',
        'extra' => '',
    ), $atts);
    // 2026-12-25: los atributos iban sin limpiar adentro del HTML (XSS almacenado). El id es siempre un número y extra se escapa.
    $id = absint($a['id']) ?: 19019;
    $rel = $a['extra'] !== '' ? ' rel="' . esc_attr($a['extra']) . '"' : '';
    return '<a class="wowpress" href="' . esc_url('https://www.wowhead.com/item=' . $id) . '"' . $rel . ' style="text-decoration: none;">item</a>';
}

function wowpress_add_stylesheet() {
    wp_register_style('wowpress-style', plugins_url('style.css', __FILE__));
    wp_enqueue_style('wowpress-style');
}

add_action('wp_head', 'wowpress_header');
add_action('wp_enqueue_scripts', 'wowpress_add_stylesheet');
add_action('wp_enqueue_scripts', 'wowpress_header');
add_shortcode('wowpress', 'wowpress_shortcode');