<?php
/**
 * Footer Layout with Widgets & Back-to-Top
 */
$is_full_width_footer = get_query_var( 'is_full_width_footer', false );

$footer_container_class       = $is_full_width_footer ? 'container-fluid px-4' : 'container px-5';
$footer_copy_container_class  = $is_full_width_footer ? 'container-fluid px-4' : 'container px-4';
?>
<footer class="site-footer bg-dark text-white pt-5 pb-4 position-relative w-100">

  <!-- Widget Columns -->
  <div class="<?php echo esc_attr($footer_container_class); ?>">
    <div class="row footer-columns">
      <?php
        $active_columns = 0;
        $sidebars = ['footer-1', 'footer-2', 'footer-3', 'footer-4'];
        foreach ( $sidebars as $sidebar ) {
          if ( is_active_sidebar( $sidebar ) ) {
            $active_columns++;
          }
        }

        $col_size = $active_columns > 0 ? floor(12 / $active_columns) : 3;
      ?>

      <?php foreach ( $sidebars as $sidebar ) : ?>
        <?php if ( is_active_sidebar( $sidebar ) ) : ?>
          <div class="col-md-<?php echo esc_attr($col_size); ?> mb-4">
            <?php dynamic_sidebar( $sidebar ); ?>
          </div>
        <?php endif; ?>
      <?php endforeach; ?>
    </div>
  </div>

<!-- Conditionally Fluid Footer Copy -->
<?php
$facebook  = get_theme_mod( 'mypixellab_facebook_url' );
$twitter   = get_theme_mod( 'mypixellab_twitter_url' );
$instagram = get_theme_mod( 'mypixellab_instagram_url' );
$youtube   = get_theme_mod( 'mypixellab_youtube_url' );
$linkedin  = get_theme_mod( 'mypixellab_linkedin_url' );
?>

<div class="<?php echo esc_attr($footer_copy_container_class); ?> footer-copy py-3 mt-4">
  <div class="row align-items-center">
    <!-- Left: Copyright -->
    <div class="col-12 col-md-6 d-flex justify-content-center justify-content-md-start small text-muted">
      &copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. All rights reserved.
    </div>

    <!-- Right: Social Icons -->
    <div class="col-12 col-md-6 d-flex justify-content-center justify-content-md-end gap-3">
      <?php if ( $facebook ) : ?>
        <a href="<?php echo esc_url( $facebook ); ?>" target="_blank" class="text-white">
          <i class="fab fa-facebook-f"></i>
        </a>
      <?php endif; ?>
      <?php if ( $twitter ) : ?>
        <a href="<?php echo esc_url( $twitter ); ?>" target="_blank" class="text-white">
          <i class="fab fa-twitter"></i>
        </a>
      <?php endif; ?>
      <?php if ( $instagram ) : ?>
        <a href="<?php echo esc_url( $instagram ); ?>" target="_blank" class="text-white">
          <i class="fab fa-instagram"></i>
        </a>
      <?php endif; ?>
      <?php if ( $youtube ) : ?>
        <a href="<?php echo esc_url( $youtube ); ?>" target="_blank" class="text-white">
          <i class="fab fa-youtube"></i>
        </a>
      <?php endif; ?>
      <?php if ( $linkedin ) : ?>
        <a href="<?php echo esc_url( $linkedin ); ?>" target="_blank" class="text-white">
          <i class="fab fa-linkedin-in"></i>
        </a>
      <?php endif; ?>
    </div>
  </div>
</div>



  <!-- Back to Top Button -->
  <div id="backToTop">
    <i class="fas fa-chevron-up"></i>
  </div>
</footer>
