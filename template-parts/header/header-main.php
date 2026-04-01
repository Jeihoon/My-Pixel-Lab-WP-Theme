<?php
/**
 * Regular Desktop Header (Visible on LG+ only)
 */

// Use values passed from header.php
$is_full_width   = get_query_var( 'is_full_width', false );
$logo            = get_query_var( 'mypixellab_logo_default' );
$sticky_logo     = get_query_var( 'mypixellab_logo_sticky' );
$logo_width      = get_query_var( 'mypixellab_logo_width', 180 );
$header_container_class = $is_full_width ? 'container-fluid px-4' : 'container px-4';
?>

<nav class="header-desktop d-none d-lg-flex <?php echo esc_attr( $header_container_class ); ?> py-3">

  <!-- Logo -->
  <div class="site-logo position-relative">
  <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo-link d-inline-block" aria-label="Homepage">
    <?php if ( $logo ) : ?>
      <img 
        src="<?php echo esc_url( $logo ); ?>" 
        alt="<?php bloginfo( 'name' ); ?>" 
        class="default-logo"
        style="width: <?php echo esc_attr( $logo_width ); ?>px;"
      />
    <?php endif; ?>

    <?php if ( $sticky_logo ) : ?>
      <img 
        src="<?php echo esc_url( $sticky_logo ); ?>" 
        alt="Sticky Logo" 
        class="sticky-logo position-absolute top-0 start-0"
        style="width: <?php echo esc_attr( $logo_width ); ?>px; display: none;"
      />
    <?php endif; ?>
  </a>
</div>

  <!-- Center Info -->
  <div class="header-center text-center">
    <div class="sub-title">
      <?php echo nl2br( esc_html( get_theme_mod( 'mypixellab_subtitle', 'ART DIRECTION\nDESIGN' ) ) ); ?>
    </div>
    <div class="contact-info">
      <span>
        <?php echo esc_html( get_theme_mod( 'mypixellab_contact_phone', '(+240) 372–3279' ) ); ?>
        &nbsp;/&nbsp;
        <?php echo esc_html( get_theme_mod( 'mypixellab_contact_email', 'amin.rahnama@gmail.com' ) ); ?>
      </span>

      <!-- Social Icons -->
      <?php
      $socials = [
        'twitter'   => 'fab fa-twitter',
        'youtube' => 'fab fa-youtube',
        'instagram' => 'fab fa-instagram',
        'facebook' => 'fab fa-facebook',
        'linkedin' => 'fab fa-linkedin-in',
      ];
      foreach ( $socials as $platform => $icon_class ) {
        $url = get_theme_mod( "mypixellab_{$platform}_url" );
        if ( $url ) {
          echo '<a href="' . esc_url( $url ) . '" target="_blank" class="text-dark ms-2"><i class="' . esc_attr( $icon_class ) . '"></i></a>';
        }
      }
      ?>
    </div>
  </div>

  <!-- Burger Icon -->
  <button class="desktop-menu-toggle hamburger-btn" aria-label="Open menu">
    <span></span><span></span>
  </button>

</nav>
