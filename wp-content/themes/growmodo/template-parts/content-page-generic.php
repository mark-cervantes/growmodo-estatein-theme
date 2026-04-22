<section class="section">
  <div class="container service-grid">
    <article class="service-card">
      <span class="section-eyebrow">Strategic guidance</span>
      <h2>Property sourcing</h2>
      <p class="service-card__body">We surface high-potential listings with a bias toward livability, resale confidence, and long-term value.</p>
    </article>
    <article class="service-card">
      <span class="section-eyebrow">Decision support</span>
      <h2>Negotiation &amp; closing</h2>
      <p class="service-card__body">From valuation through paperwork, our team keeps every milestone transparent and sharply paced.</p>
    </article>
    <article class="service-card">
      <span class="section-eyebrow">Ongoing care</span>
      <h2>Portfolio growth</h2>
      <p class="service-card__body">A post-purchase strategy built for rentals, upgrades, and future acquisitions.</p>
    </article>
  </div>
</section>

<section class="section">
  <div class="container contact-grid">
    <article class="contact-card">
      <span class="section-eyebrow">Working process</span>
      <h2>Clear milestones from first brief to final keys.</h2>
      <p class="contact-card__body">We align search criteria, shortlist opportunities, coordinate visits, and translate every choice into a confident transaction.</p>
    </article>
    <article class="contact-card">
      <span class="section-eyebrow">Page content</span>
      <h2><?php the_title(); ?> ready for CMS enrichment.</h2>
      <div class="contact-card__body">
        <?php
        while ( have_posts() ) :
          the_post();
          the_content();
        endwhile;
        ?>
      </div>
    </article>
    <article class="contact-card">
      <span class="section-eyebrow">Responsive note</span>
      <h2>Designed to collapse cleanly across mobile, tablet, desktop, and wide layouts.</h2>
      <p class="contact-card__body">The implementation follows the audited token system and the project QA widths of 375 / 768 / 1024 / 1440 px.</p>
    </article>
  </div>
</section>
