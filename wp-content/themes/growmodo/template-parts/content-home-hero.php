<?php
/**
 * The main home hero section
 */
?>
<section class="hero" id="hero">
  <div class="container hero__wrap">
    <div class="hero__inner">
      <div class="hero__copy">
        <span class="section-eyebrow">Premium real estate, intentionally curated</span>
        <h1 class="hero__title">Discover Your Dream Property with Estatein</h1>
        <p class="hero__lead">
          Your journey to finding the perfect property begins here. Explore our premium listings, strategic advisory services, and high-touch guidance to uncover the space that truly fits your ambitions.
        </p>

        <div class="hero__cta">
          <a href="<?php echo esc_url( home_url( '/properties/' ) ); ?>" class="btn btn--primary">Browse Properties</a>
          <a href="<?php echo esc_url( home_url( '/about-us/' ) ); ?>" class="btn btn--outline">Learn More</a>
        </div>

        <div class="hero__stats">
          <article class="stat-card">
            <p class="stat-card__value">200+</p>
            <p class="stat-card__label">Luxury residences under advisory</p>
          </article>
          <article class="stat-card">
            <p class="stat-card__value">10K+</p>
            <p class="stat-card__label">Happy clients served across modern markets</p>
          </article>
          <article class="stat-card">
            <p class="stat-card__value">16+</p>
            <p class="stat-card__label">Years of experience guiding buyers and investors</p>
          </article>
        </div>
      </div>

      <div class="hero-highlight" aria-hidden="true">
        <div class="hero-highlight__grid"></div>
        <img class="hero-highlight__image" src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/hero-right-guess1.png' ); ?>" alt="" loading="eager" decoding="async">
        <img class="hero-highlight__badge" src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/hero-badge-guess2.png' ); ?>" alt="" loading="eager" decoding="async">
        <div class="hero-highlight__card hero-highlight__card--main">
          <span class="hero-highlight__eyebrow">Featured listing</span>
          <p class="hero-highlight__title">Seaside Residence with panoramic skyline views.</p>
          <div class="hero-highlight__meta">
            <span>4 Beds</span>
            <span>3 Baths</span>
            <span>2,450 sq.ft</span>
          </div>
        </div>
        <div class="hero-highlight__card hero-highlight__card--stats">
          <span class="hero-highlight__eyebrow">Starting from</span>
          <p class="hero-highlight__price">$1.45M</p>
        </div>
      </div>
    </div>
  </div>
</section>

  <!-- Trust / info bar -->
  <section class="features-bar">
    <div class="container features-bar__grid">
      <article class="feature-info">
        <span class="feature-info__icon">
          <svg width="36" height="36" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
            <g fill="#999999">
              <path d="M18 14a4 4 0 110 8 4 4 0 010-8zm0 10a6 6 0 110-12 6 6 0 010 12z" />
              <path d="M18 2C9.7 2 3 8 3 15.7c0 4.4 2.1 8.6 5.6 11.5.7.6 1.4 1.1 2.2 1.6L18 35l7.2-6.2c.8-.5 1.5-1 2.2-1.6 3.5-2.9 5.6-7.1 5.6-11.5C33 8 26.3 2 18 2zm8.3 24l-8.3 7.1L9.7 26c-.7-.5-1.3-1-1.9-1.5-3-2.5-4.8-6.1-4.8-9.8C3 8.9 9.5 3.8 18 3.8S33 8.9 33 14.7c0 3.7-1.8 7.3-4.8 9.8-.6.5-1.2 1-1.9 1.5z" />
            </g>
          </svg>
        </span>
        <h3 class="feature-info__title">Find Your Dream Home</h3>
        <p class="feature-info__text">Explore a diverse range of listings tailored to your needs.</p>
      </article>
      <article class="feature-info">
        <span class="feature-info__icon">
          <svg width="36" height="36" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
            <g stroke="#999999" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M24 12l4 4-4 4" />
              <path d="M12 16h16" />
              <path d="M8 24H4a4 4 0 01-4-4V8a4 4 0 014-4h24a4 4 0 014 4v4" />
            </g>
          </svg>
        </span>
        <h3 class="feature-info__title">Unlock Property Value</h3>
        <p class="feature-info__text">Get expert insights to sell or invest at the best price.</p>
      </article>
      <article class="feature-info">
        <span class="feature-info__icon">
          <svg width="36" height="36" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
            <g stroke="#999999" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <circle cx="18" cy="16" r="7" />
              <path d="M12 28h12" />
              <path d="M18 23v5" />
              <path d="M6 34h24" />
            </g>
          </svg>
        </span>
        <h3 class="feature-info__title">Effortless Property Management</h3>
        <p class="feature-info__text">Experience seamless management for your peace of mind.</p>
      </article>
    </div>
  </section>
