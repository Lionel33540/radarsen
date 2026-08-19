<?php

add_action('after_setup_theme', function () {

    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
});

register_nav_menus(array(
    'main' => 'Menu Principal',
    'footer' => 'Bas de page',
));

function radarsen_register_css()
{
    wp_enqueue_style(
        'radarsen-style',
        get_stylesheet_uri(),
        array(),
        '1.0'
    );
}

add_action('wp_enqueue_scripts', 'radarsen_register_css');