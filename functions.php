<?php
/**
 * Theme functions and definitions
 */

// Enqueue styles
function bruntwork_theme_styles() {
    wp_enqueue_style('bruntwork-theme-style', get_stylesheet_uri());
}
add_action('wp_enqueue_scripts', 'bruntwork_theme_styles');

// Theme setup
function bruntwork_theme_setup() {
    // Add theme support for title tag
    add_theme_support('title-tag');
    
    // Add theme support for post thumbnails
    add_theme_support('post-thumbnails');
    
    // Add theme support for HTML5
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ));
}
add_action('after_setup_theme', 'bruntwork_theme_setup');
