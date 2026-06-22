
<?php

/*
====================================
NAARI SHAKTI PRO THEME FUNCTIONS
====================================
*/

if (!defined('ABSPATH')) {
    exit;
}

/*
====================================
THEME SETUP
====================================
*/

function naari_theme_setup() {
    load_theme_textdomain('naari-shakti-pro', get_template_directory() . '/languages');

    add_theme_support('title-tag');

    add_theme_support('post-thumbnails');

    add_theme_support('custom-logo', array(
        'height'      => 100,
        'width'       => 300,
        'flex-height' => true,
        'flex-width'  => true,
    ));

    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption'
    ));

    add_theme_support('align-wide');

    add_theme_support('responsive-embeds');

    add_theme_support('editor-styles');

    register_nav_menus(array(

        'primary-menu' => __('Primary Menu', 'naari-shakti-pro'),

        'footer-menu'  => __('Footer Menu', 'naari-shakti-pro')

    ));

}

add_action('after_setup_theme', 'naari_theme_setup');


/*
====================================
LOAD CSS & JS
====================================
*/

function naari_enqueue_assets() {

    wp_enqueue_style(
        'bootstrap-css',
        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css',
        array(),
        '5.3.3'
    );

    wp_enqueue_style(
        'main-style',
        get_stylesheet_uri(),
        array(),
        wp_get_theme()->get('Version')
    );

    wp_enqueue_style(
        'theme-main-css',
        get_template_directory_uri() . '/assets/css/main.css',
        array(),
        '1.0'
    );

    wp_enqueue_style(
        'responsive-css',
        get_template_directory_uri() . '/assets/css/responsive.css',
        array(),
        '1.0'
    );

    wp_enqueue_script(
        'bootstrap-js',
        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js',
        array(),
        '5.3.3',
        true
    );

    wp_enqueue_script(
        'theme-js',
        get_template_directory_uri() . '/assets/js/theme.js',
        array(),
        '1.0',
        true
    );

}

add_action('wp_enqueue_scripts', 'naari_enqueue_assets');


/*
====================================
SIDEBARS / WIDGETS
====================================
*/

function naari_widgets_init() {

    register_sidebar(array(
        'name'          => __('Footer Widget 1', 'naari-shakti-pro'),
        'id'            => 'footer-1',
        'before_widget' => '<div class="footer-widget">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4>',
        'after_title'   => '</h4>',
    ));

    register_sidebar(array(
        'name'          => __('Footer Widget 2', 'naari-shakti-pro'),
        'id'            => 'footer-2',
        'before_widget' => '<div class="footer-widget">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4>',
        'after_title'   => '</h4>',
    ));

    register_sidebar(array(
        'name'          => __('Footer Widget 3', 'naari-shakti-pro'),
        'id'            => 'footer-3',
        'before_widget' => '<div class="footer-widget">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4>',
        'after_title'   => '</h4>',
    ));

}

add_action('widgets_init', 'naari_widgets_init');


/*
====================================
ELEMENTOR SUPPORT
====================================
*/

function naari_elementor_support() {

    add_theme_support('elementor');

}

add_action('after_setup_theme', 'naari_elementor_support');


/*
====================================
CUSTOM EXCERPT LENGTH
====================================
*/

function naari_excerpt_length($length) {
    return 20;
}

add_filter('excerpt_length', 'naari_excerpt_length');


/*
====================================
ALLOW SVG UPLOAD
====================================
*/

function naari_svg_upload($mimes) {

    $mimes['svg'] = 'image/svg+xml';

    return $mimes;
}

add_filter('upload_mimes', 'naari_svg_upload');


/*
====================================
CUSTOM LOGIN LOGO
====================================
*/

function naari_login_logo() {
?>
<style>

.login h1 a {
background-size:contain !important;
width:100% !important;
}

</style>
<?php
}

add_action('login_enqueue_scripts', 'naari_login_logo');


/*
====================================
THEME CUSTOMIZER FILE
====================================
*/

require get_template_directory() . '/inc/customizer.php';

register_sidebar(array(

'name' => 'Blog Sidebar',

'id' => 'blog-sidebar',

'before_widget' => '<div class="sidebar-widget">',

'after_widget' => '</div>',

'before_title' => '<h4>',

'after_title' => '</h4>'

));

?>

