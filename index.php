<?php
/**
 * The main index template (fallback)
 * Used when no more specific template is found (e.g. archive, blog)
 */

get_header(); // Uses your smart header logic
?>

<main class="container py-5">
  <?php if ( have_posts() ) : ?>
    <div class="row">
      <?php while ( have_posts() ) : the_post(); ?>
        <div class="col-md-6 mb-4">
          <article <?php post_class( 'card h-100' ); ?>>
            <?php if ( has_post_thumbnail() ) : ?>
              <div class="card-img-top">
                <a href="<?php the_permalink(); ?>">
                  <?php the_post_thumbnail( 'large', ['class' => 'img-fluid'] ); ?>
                </a>
              </div>
            <?php endif; ?>

            <div class="card-body">
              <h2 class="card-title h5">
                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
              </h2>
              <p class="card-text"><?php echo wp_trim_words( get_the_excerpt(), 20 ); ?></p>
              <a href="<?php the_permalink(); ?>" class="btn btn-sm btn-accent mt-2">Read More</a>
            </div>
          </article>
        </div>
      <?php endwhile; ?>
    </div>

    <div class="pagination mt-4">
      <?php the_posts_pagination(); ?>
    </div>

  <?php else : ?>
    <p>No posts found.</p>
  <?php endif; ?>
</main>

<?php
get_footer();
