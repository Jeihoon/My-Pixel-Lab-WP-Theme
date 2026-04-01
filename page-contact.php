<?php
/*
Template Name: Contact Page
*/
get_header(); // Loads desktop header by default
?>

<main class="container py-5">
  <?php while ( have_posts() ) : the_post(); ?>
    <article <?php post_class(); ?>>

      <?php
        // Show breadcrumb if enabled via metabox
        $show_breadcrumb = get_post_meta( get_the_ID(), '_mypixellab_show_breadcrumb', true );
        if ( $show_breadcrumb && function_exists( 'mypixellab_breadcrumbs' ) ) {
          mypixellab_breadcrumbs();
        }

        // Show title if enabled via metabox
        $show_title = get_post_meta( get_the_ID(), '_mypixellab_show_title', true );
        if ( $show_title ) :
      ?>
        <h1 class="entry-title text-center mb-4"><?php the_title(); ?></h1>
      <?php endif; ?>

      <?php the_content(); ?>
    </article>
  <?php endwhile; ?>
</main>

<?php
get_footer();
