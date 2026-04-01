<?php
/*
Template Name: Slider Hero Page
*/

get_header(); // Automatically loads transparent header based on header.php logic
?>
<main class="container py-5 mt-0">
  <?php while ( have_posts() ) : the_post(); ?>
    <article <?php post_class(); ?>>
      <?php the_content(); ?>
    </article>
  <?php endwhile; ?>
</main>

<?php
get_footer();