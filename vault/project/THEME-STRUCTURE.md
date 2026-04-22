# Theme Structure — growmodo

## Theme root

`wp-content/themes/growmodo/`

## Implemented file layout

- `style.css` — theme header + all component styling
- `functions.php` — theme setup, menu registration, asset enqueueing, fallback menu, contextual page intro helper
- `header.php` / `footer.php` — wrappers that load shared template parts
- `front-page.php` — homepage assembly
- `page.php` — generic inner page template
- `index.php` — fallback archive/index template
- `template-parts/site-header.php`
- `template-parts/site-footer.php`
- `template-parts/content-home-hero.php`
- `template-parts/content-home-featured.php`
- `template-parts/content-home-values.php`
- `template-parts/content-home-testimonials.php`
- `template-parts/content-home-faq.php`
- `template-parts/cta-footer.php`
- `assets/css/tokens.css`
- `assets/css/base.css`
- `assets/js/nav.js`
- `preview.html` — static preview surface for front-end validation without a full local WordPress runtime

## Architecture choices

- classic PHP theme, not block theme
- token-driven CSS custom properties
- template-part composition instead of one monolithic homepage file
- mobile-first CSS with desktop expansion at 768 / 1024 / 1440-adjacent ranges

## Pending runtime integration

- live WordPress activation and menu assignment
- live page creation / slug wiring in the target WordPress instance
- comparative screenshots from the actual WordPress runtime after deployment
