<a class="skip-link" href="#main-content">Skip to content</a>
<header class="site-header">
  <div class="site-header__top">
    <div class="container">
      <p class="site-header__banner">✨ Discover Your Dream Property with Estatein</p>
    </div>
  </div>

  <div class="site-header__bar">
    <div class="container site-header__inner">
      <a class="logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
        <span class="logo__dot" aria-hidden="true">
          <svg width="17" height="16" viewBox="0 0 17 16" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="8.5" cy="8" r="8" fill="#703BF7"/></svg>
        </span>
        <span class="logo__text">Estatein</span>
      </a>

      <nav class="main-nav" id="main-nav" aria-label="Primary navigation">
        <?php
        wp_nav_menu(
          array(
            'theme_location' => 'menu-1',
            'menu_id'        => 'primary-menu',
            'container'      => '',
            'fallback_cb'    => 'growmodo_primary_menu_fallback',
          )
        );
        ?>
      </nav>

      <button class="nav-toggle" id="nav-toggle" aria-label="Open navigation menu" aria-expanded="false" aria-controls="main-nav">
        <span class="nav-toggle__bar"></span>
        <span class="nav-toggle__bar"></span>
      </button>

      <div class="header-actions">
        <a class="btn btn--sm btn--outline" href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>">Contact Us</a>
      </div>
    </div>
  </div>
</header>
