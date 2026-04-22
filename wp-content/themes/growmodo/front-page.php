<?php
/**
 * Front page template.
 *
 * @package Growmodo
 */

get_header();
?>
<main>
  <?php get_template_part( 'template-parts/content', 'home-hero' ); ?>
  <?php get_template_part( 'template-parts/content', 'home-featured' ); ?>
  <?php get_template_part( 'template-parts/content', 'home-values' ); ?>
  <?php get_template_part( 'template-parts/content', 'home-testimonials' ); ?>
  <?php get_template_part( 'template-parts/content', 'home-faq' ); ?>
  <?php get_template_part( 'template-parts/cta', 'footer' ); ?>
</main>
<?php
get_footer();
