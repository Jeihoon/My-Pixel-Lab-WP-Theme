<?php
/**
 * Fullscreen Menu Overlay (desktop only)
 * Triggered by hamburger icon in header-desktop.php
 */
?>
<div id="headerOverlayMenu" class="header-overlay">
  <div class="overlay-background"></div> <!-- This dark area closes the menu -->

  <div class="overlay-right d-flex flex-column">
    <button class="hamburger-close" aria-label="Close menu">
      <span></span>
      <span></span>
    </button>

    <div class="overlay-content mt-4">

      <!-- ✅ Logo at the Top Left -->
      <?php $default_logo = get_theme_mod( 'mypixellab_default_logo' ); ?>
      <?php if ( $default_logo ) : ?>
        <div class="overlay-logo mb-4" style="margin-bottom: 40px;">
          <a href="<?php echo esc_url( home_url( '/' ) ); ?>">
            <img src="<?php echo esc_url( $default_logo ); ?>" alt="<?php bloginfo('name'); ?>" style="max-height: 40px;">
          </a>
        </div>
      <?php endif; ?>

      <?php wp_nav_menu([
        'theme_location' => 'main_menu',
        'menu_class'     => 'nav flex-column gap-3',
        'container'      => false
      ]); ?>

      <!-- Social Icons Footer -->
      <div class="overlay-footer mt-auto pt-5">
        <div class="overlay-icons d-flex justify-content-start mt-3">
          <?php
          $socials = [
            'twitter'   => 'fab fa-twitter',
            'youtube'   => 'fab fa-youtube',
            'instagram' => 'fab fa-instagram',
            'facebook'  => 'fab fa-facebook-f',
            'linkedin'  => 'fab fa-linkedin-in',
          ];
          foreach ( $socials as $platform => $icon_class ) {
            $url = get_theme_mod( "mypixellab_{$platform}_url" );
            if ( $url ) {
              echo '<a href="' . esc_url( $url ) . '" target="_blank"><i class="' . esc_attr( $icon_class ) . '"></i></a>';
            }
          }
          ?>
        </div>
      </div>

    </div>
  </div>
</div>
