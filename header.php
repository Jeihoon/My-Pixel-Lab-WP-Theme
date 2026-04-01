<?php
/**
 * MyPixelLab Theme Header
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php wp_head(); ?>
</head>

<?php
// Detect if this page uses special templates
$is_hero        = is_page_template( 'page-slider-hero.php' );
$is_full_width  = is_page_template( 'page-full-width.php' );

// Get logo settings from Customizer
$default_logo     = get_theme_mod( 'mypixellab_default_logo' );
$sticky_logo      = get_theme_mod( 'mypixellab_sticky_logo' );
$transparent_logo = get_theme_mod( 'mypixellab_transparent_logo' );
$logo_width       = get_theme_mod( 'mypixellab_logo_width', 180 );

// Optional body class for styling
$body_classes = '';
if ( $is_hero ) $body_classes .= ' has-hero';
if ( $is_full_width ) $body_classes .= ' full-width-template';
?>
<body <?php body_class( $body_classes ); ?>>
    
  <!-- Loader Start -->
  <div id="site-loader">
    <div class="loader-spinner"></div>
  </div>
  <!-- Loader End -->
  
<?php wp_body_open(); ?>

<?php
// Set global header variables for all templates
set_query_var( 'mypixellab_logo_default', $default_logo );
set_query_var( 'mypixellab_logo_sticky', $sticky_logo );
set_query_var( 'mypixellab_logo_transparent', $transparent_logo );
set_query_var( 'mypixellab_logo_width', $logo_width );

// Load appropriate header variant
if ( $is_hero ) {
    
  get_template_part( 'template-parts/header/header', 'transparent' );
} else {
  set_query_var( 'is_full_width', $is_full_width );
  get_template_part( 'template-parts/header/header', 'main' );
}

// Overlay always loaded
get_template_part( 'template-parts/header/header', 'overlay' );

