<?php
/**
 * Generic page template.
 *
 * @package Growmodo
 */

$intro = growmodo_get_page_intro();
$slug  = '';

if ( is_page() ) {
  global $post;
  $slug = $post ? $post->post_name : '';
}

get_header();
?>
<main class="page-content">
  <section class="page-hero">
    <div class="container page-hero__layout">
      <div>
        <span class="section-eyebrow"><?php echo esc_html( $intro['eyebrow'] ); ?></span>
        <h1 class="page-hero__title"><?php echo esc_html( $intro['title'] ); ?></h1>
        <p class="page-hero__body"><?php echo esc_html( $intro['body'] ); ?></p>
        <div class="page-hero__actions">
          <a href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>" class="btn btn--primary">Book a consultation</a>
          <a href="<?php echo esc_url( home_url( '/properties/' ) ); ?>" class="btn btn--outline">Explore properties</a>
        </div>
      </div>
      <div class="hero-highlight">
        <div class="hero-highlight__grid"></div>
        <div class="hero-highlight__card hero-highlight__card--main">
          <span class="hero-highlight__eyebrow">Signature collection</span>
          <h2 class="hero-highlight__title"><?php the_title(); ?> with clarity and momentum.</h2>
          <div class="hero-highlight__meta"><span>Luxury</span><span>Smartly curated</span><span>Always responsive</span></div>
        </div>
        <div class="hero-highlight__card hero-highlight__card--stats">
          <span class="hero-highlight__eyebrow">Client satisfaction</span>
          <p class="hero-highlight__price">98%</p>
        </div>
      </div>
    </div>
  </section>

  <?php
  $template_map = array(
    'about'            => 'about',
    'about-us'         => 'about',
    'properties'       => 'properties',
    'projects'         => 'properties',
    'property-details' => 'property-details',
    'services'         => 'services',
    'contact'          => 'contact',
    'contact-us'       => 'contact',
  );

  $template_slug = isset( $template_map[ $slug ] ) ? $template_map[ $slug ] : 'generic';
  get_template_part( 'template-parts/content-page', $template_slug );
  ?>

  <?php get_template_part( 'template-parts/cta', 'footer' ); ?>
</main>
<?php
get_footer();
