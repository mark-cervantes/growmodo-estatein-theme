<?php
/**
 * Growmodo functions and definitions
 *
 * @package Estatein
 */

if ( ! defined( 'ABSPATH' ) ) {
  exit;
}


define( 'GROWMODO_VERSION', '1.0.0' );

/**
 * Fallback menu when no menu is assigned.
 */
function growmodo_primary_menu_fallback() {
  $links = array(
    array( 'label' => 'Home', 'path' => '/' ),
    array( 'label' => 'About Us', 'path' => '/about-us/' ),
    array( 'label' => 'Properties', 'path' => '/properties/' ),
    array( 'label' => 'Services', 'path' => '/services/' ),
    array( 'label' => 'Contact Us', 'path' => '/contact-us/' ),
  );

  echo '<ul id="primary-menu" class="menu">';
  foreach ( $links as $link ) {
    $url = esc_url( home_url( $link['path'] ) );
    echo '<li class="menu-item"><a href="' . $url . '">' . esc_html( $link['label'] ) . '</a></li>';
  }
  echo '</ul>';
}

/**
 * Theme setup
 */
function growmodo_setup() {
  add_theme_support( 'title-tag' );
  add_theme_support( 'post-thumbnails' );
  add_theme_support( 'custom-logo', array(
    'height'      => 48,
    'width'       => 160,
    'flex-height' => true,
    'flex-width'  => true,
  ) );
  add_theme_support( 'html5', array(
    'search-form',
    'comment-form',
    'comment-list',
    'gallery',
    'caption',
    'style',
    'script',
  ) );

  // Navigation menus.
  register_nav_menus( array(
    'menu-1'  => esc_html__( 'Primary', 'growmodo' ),
    'social'  => esc_html__( 'Social', 'growmodo' ),
    'footer'  => esc_html__( 'Footer', 'growmodo' ),
  ) );
}
add_action( 'after_setup_theme', 'growmodo_setup' );

/**
 * Enqueue scripts & styles
 */
function growmodo_scripts() {
  $ver = GROWMODO_VERSION;

  // Google Fonts — Urbanist only
  wp_enqueue_style( 'growmodo-fonts', 'https://fonts.googleapis.com/css2?family=Urbanist:wght@300;400;500;600;700&display=swap', array(), null );

  // Base tokens + layout
  wp_enqueue_style( 'growmodo-tokens', get_template_directory_uri() . '/assets/css/tokens.css', array(), $ver );
  wp_enqueue_style( 'growmodo-base', get_template_directory_uri() . '/assets/css/base.css', array(), $ver );
  // Theme custom styles
  wp_enqueue_style( 'growmodo-theme', get_template_directory_uri() . '/style.css', array( 'growmodo-tokens', 'growmodo-base' ), $ver );

  // Mobile nav
  wp_enqueue_script( 'growmodo-nav', get_template_directory_uri() . '/assets/js/nav.js', array(), $ver, true );
}
add_action( 'wp_enqueue_scripts', 'growmodo_scripts' );

/**
 * Content width
 */
function growmodo_content_width() {
  $GLOBALS['content_width'] = apply_filters( 'growmodo_content_width', 1596 );
}
add_action( 'after_setup_theme', 'growmodo_content_width', 0 );

/**
 * Utility for contextual page hero copy.
 */
function growmodo_get_page_intro() {
  $slug = '';

  if ( is_front_page() ) {
    return array(
      'eyebrow' => 'Real estate that feels intentional',
      'title'   => 'Discover Your Dream Property with Estatein',
      'body'    => 'Your journey to finding the perfect property begins here. Explore premium listings, trusted advisory, and spaces designed to match the life you want to build.',
    );
  }

  if ( is_page() ) {
    global $post;
    $slug = $post ? $post->post_name : '';
  }

  $map = array(
    'about-us'   => array(
      'eyebrow' => 'About Estatein',
      'title'   => 'We elevate every step of the property journey.',
      'body'    => 'From first viewing to final signature, Estatein pairs market clarity with a human, concierge-style experience.',
    ),
    'about'      => array(
      'eyebrow' => 'About Estatein',
      'title'   => 'We elevate every step of the property journey.',
      'body'    => 'From first viewing to final signature, Estatein pairs market clarity with a human, concierge-style experience.',
    ),
    'properties' => array(
      'eyebrow' => 'Featured inventory',
      'title'   => 'Explore residences curated for modern living.',
      'body'    => 'Search premium homes, compare essential details, and move forward with confidence.',
    ),
    'services'   => array(
      'eyebrow' => 'Services',
      'title'   => 'Advisory, acquisition, and management under one roof.',
      'body'    => 'Our team helps buyers, sellers, and investors unlock the full value of every decision.',
    ),
    'contact'    => array(
      'eyebrow' => 'Contact us',
      'title'   => 'Let’s talk about your next move.',
      'body'    => 'Share your goals and our advisors will design a personalized real-estate roadmap.',
    ),
    'contact-us' => array(
      'eyebrow' => 'Contact us',
      'title'   => 'Let’s talk about your next move.',
      'body'    => 'Share your goals and our advisors will design a personalized real-estate roadmap.',
    ),
    'projects'   => array(
      'eyebrow' => 'Featured inventory',
      'title'   => 'Explore residences curated for modern living.',
      'body'    => 'Search premium homes, compare essential details, and move forward with confidence.',
    ),
  );

  return isset( $map[ $slug ] ) ? $map[ $slug ] : array(
    'eyebrow' => 'Estatein',
    'title'   => get_the_title(),
    'body'    => 'A premium real-estate experience built around clarity, elegance, and momentum.',
  );
}
