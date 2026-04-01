<?php
/*
Template Name: Full Width Page
*/
get_header(); // Loads desktop header by default
?>

<main class="container-fluid px-0 py-5 page-full-padding">
  <?php while ( have_posts() ) : the_post(); ?>
    <article <?php post_class(); ?>>

      <?php
        // Check for custom meta to show/hide the title
        $show_title = get_post_meta( get_the_ID(), '_mypixellab_show_title', true );
        if ( $show_title ) :
      ?>
        <h1 class="entry-title text-center mb-4"><?php the_title(); ?></h1>
      <?php endif; ?>

      <?php
        // Breadcrumb now shown below the title
        $show_breadcrumb = get_post_meta( get_the_ID(), '_mypixellab_show_breadcrumb', true );
        if ( $show_breadcrumb && function_exists( 'mypixellab_breadcrumbs' ) ) {
          echo '<div class="breadcrumb-wrap text-center mb-4">';
          mypixellab_breadcrumbs();
          echo '</div>';
        }
      ?>

      <?php the_content(); ?>
    </article>
  <?php endwhile; ?>
</main>

<?php get_footer(); ?>
