<?php
get_header(); // Loads desktop header by default
?>

<div class="container">
  <main class="py-5 content-min-75vh"> <!-- ✅ class to enforce min-height -->
    <?php
    while ( have_posts() ) :
      the_post();
      get_template_part( 'template-parts/content/content', 'page' );
    endwhile;
    ?>
  </main>
</div>

<?php get_footer(); ?>
