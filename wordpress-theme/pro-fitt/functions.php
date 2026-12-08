<?php

if (!defined('ABSPATH')) {
    exit;
}

function profitt_theme_setup() {

    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('responsive-embeds');

    register_nav_menus(array(
        'primary' => __('Primary Menu', 'pro-fitt'),
        'footer'  => __('Footer Menu', 'pro-fitt')
    ));

}

add_action('after_setup_theme', 'profitt_theme_setup');


function profitt_enqueue_assets() {

    $css_path = get_theme_file_path('/css/styles.css');
    $js_path  = get_theme_file_path('/dist/main.js');

    if (file_exists($css_path)) {

        wp_enqueue_style(
            'profitt-styles',
            get_theme_file_uri('/css/styles.css'),
            array(),
            filemtime($css_path)
        );

    }

    if (file_exists($js_path)) {

        wp_enqueue_script(
            'profitt-scripts',
            get_theme_file_uri('/dist/main.js'),
            array(),
            filemtime($js_path),
            true
        );

    }

}

add_action('wp_enqueue_scripts', 'profitt_enqueue_assets');
