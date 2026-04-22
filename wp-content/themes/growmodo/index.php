<?php
/**
 * Main index template.
 *
 * @package Growmodo
 */

get_header();
?>
<main class="page-content">
  <section class="page-hero">
    <div class="container page-hero__layout">
      <div>
        <span class="section-eyebrow">Classic WordPress theme</span>
        <h1 class="page-hero__title"><?php bloginfo( 'name' ); ?></h1>
        <p class="page-hero__body"><?php bloginfo( 'description' ); ?></p>
      </div>
      <div class="comparison-note">
        This index template is the generic fallback while the custom front page and page templates provide the Figma-driven visual system.
      </div>
    </div>
  </section>

  <section class="section">
    <div class="container">
      <?php if ( have_posts() ) : ?>
        <div class="service-grid">
          <?php while ( have_posts() ) : the_post(); ?>
            <article <?php post_class( 'service-card' ); ?>>
              <span class="section-eyebrow">Latest update</span>
              <h2><?php the_title(); ?></h2>
              <div class="service-card__body"><?php the_excerpt(); ?></div>
              <a class="btn btn--outline" href="<?php the_permalink(); ?>">Read more</a>
            </article>
          <?php endwhile; ?>
        </div>
      <?php else : ?>
        <div class="service-card">
          <h2>No posts found</h2>
          <p class="service-card__body">The design system is ready for content, but there are no posts to show yet.</p>
        </div>
      <?php endif; ?>
    </div>
  </section>
</main>
<?php
get_footer();
