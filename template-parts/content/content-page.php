<?php
/**
 * Template part for displaying page content in page.php
 */
?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

  <?php
    $show_title = get_post_meta( get_the_ID(), '_mypixellab_show_title', true );
    if ( $show_title ) :
  ?>
    <h1 class="entry-title text-center mb-4"><?php the_title(); ?></h1>
  <?php endif; ?>

  <?php
    $show_breadcrumb = get_post_meta( get_the_ID(), '_mypixellab_show_breadcrumb', true );
    if ( $show_breadcrumb && function_exists( 'mypixellab_breadcrumbs' ) ) :
  ?>
    <div class="breadcrumb-wrap mb-4 text-center">
      <?php mypixellab_breadcrumbs(); ?>
    </div>
  <?php endif; ?>

  <div class="entry-content">
    <?php
      the_content();

      edit_post_link(
        sprintf(
          esc_html__( 'Edit %s', 'mypixellab' ),
          the_title( '<span class="screen-reader-text">"', '"</span>', false )
        ),
        '<footer class="entry-footer mt-4"><span class="edit-link">',
        '</span></footer>'
      );
    ?>
  </div>
</article>
