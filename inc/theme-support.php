<?php
/**
 * Theme support declarations for MyPixelLab
 */

if ( ! defined( 'ABSPATH' ) ) exit;

// ─────────────────────────────
// Theme Setup
// ─────────────────────────────
function mypixellab_theme_support() {

    // Enable support for core features
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', [
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption'
    ]);
    add_theme_support( 'custom-logo', [
        'height'      => 100,
        'width'       => 300,
        'flex-height' => true,
        'flex-width'  => true,
    ]);
    add_theme_support( 'automatic-feed-links' );
    add_theme_support( 'wp-block-styles' );
    add_theme_support( 'align-wide' );

    // Register navigation menu
    register_nav_menus([
        'main_menu' => __( 'Main Menu', 'mypixellab' ),
        'footer_menu' => __( 'Footer Menu', 'mypixellab' ),
    ]);
}
add_action( 'after_setup_theme', 'mypixellab_theme_support' );
register_nav_menus([
    'main_menu'   => __( 'Main Menu', 'mypixellab' ),
    'footer_menu' => __( 'Footer Menu', 'mypixellab' ),
]);
