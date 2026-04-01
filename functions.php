<?php
/**
 * MyPixelLab Theme Functions
 */

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

// ─────────────────────────────
// Load Theme Components from inc/
// ─────────────────────────────
$theme_includes = [
    'setup.php',                              // Theme support, assets
    'widgets/register-widgets.php',           // Widget area registration
    'customizer.php',
    'metaboxes.php',
    'vc-elements/hero-slider.php',
    'vc-elements/homepage-slider.php',
    'vc-elements/card-box.php',
    'vc-elements/experience-slider.php',
    'vc-elements/faq-accordion.php',
    'vc-elements/fancy-list.php',
    'vc-elements/skills-slider.php',
    'vc-elements/masonry-filter-gallery.php',
    'vc-elements/timeline.php',
    'vc-elements/video-player.php',
    'vc-elements/fullwidth-background-container.php',
    'vc-elements/contact-form.php',
];

foreach ( $theme_includes as $file ) {
    $file_path = get_template_directory() . '/inc/' . $file;
    if ( file_exists( $file_path ) ) {
        require_once $file_path;
    }
}

// ─────────────────────────────
// Breadcrumbs Function
// ─────────────────────────────
function mypixellab_breadcrumbs() {
    if ( is_front_page() && ! is_home() ) return;

    echo '<nav class="breadcrumbs mb-3 text-muted small">';
    echo '<a href="' . esc_url( home_url() ) . '">Home</a>';

    if ( is_category() || is_single() ) {
        echo ' &gt; ';
        the_category( ' &gt; ' );
        if ( is_single() ) {
            echo ' &gt; ';
            the_title();
        }
    } elseif ( is_page() ) {
        $parent_id = wp_get_post_parent_id( get_the_ID() );
        if ( $parent_id ) {
            echo ' &gt; <a href="' . get_permalink( $parent_id ) . '">' . get_the_title( $parent_id ) . '</a>';
        }
        echo ' &gt; ';
        the_title();
    }

    echo '</nav>';
}

