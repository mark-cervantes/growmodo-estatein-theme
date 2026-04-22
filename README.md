# Growmodo — Estatein WordPress Theme

A custom classic WordPress theme built from the [Real Estate Business Website UI Template (Dark Theme)](https://www.figma.com/design/vaAp4Js0L4fzNTU0WX3Cb6/Real-Estate-Business-Website-UI-Template---Dark-Theme-%7C-Produce-UI--Community-) Figma community file.

## Live Demo

**https://wp.betamaxgroup.tech**

## Quick Start

### Option A — Install on an existing WordPress site

1. Copy the `wp-content/themes/growmodo/` directory into your WordPress installation's `wp-content/themes/` folder
2. In WordPress Admin, go to **Appearance → Themes** and activate **Growmodo**
3. Create the following pages (or import them):

| Page Title | Slug |
|---|---|
| Home | `home` |
| About Us | `about-us` |
| Properties | `properties` |
| Property Details | `property-details` |
| Services | `services` |
| Contact Us | `contact-us` |

4. Go to **Settings → Reading** and set "Your homepage displays" to **A static page**, then select **Home** as the homepage
5. Create a navigation menu under **Appearance → Menus** with the pages above and assign it to the `menu-1` location

### Option B — Static preview (no WordPress needed)

Open `wp-content/themes/growmodo/preview.html` in a browser to see the homepage layout. Additional static previews are available:

- `about.html`
- `properties.html`
- `property-details.html`
- `services.html`
- `contact.html`

## Theme Architecture

```
wp-content/themes/growmodo/
├── style.css              ← Main stylesheet + theme metadata
├── functions.php          ← Theme setup, menus, asset enqueue
├── header.php             ← Header wrapper → loads site-header template part
├── footer.php             ← Footer wrapper → loads site-footer template part
├── front-page.php         ← Homepage: assembles hero + sections + CTA
├── page.php               ← Generic page: slug-routed to page templates
├── index.php              ← Fallback template
├── assets/
│   ├── css/
│   │   ├── tokens.css     ← Design tokens (colors, typography, spacing)
│   │   └── base.css       ← Reset, container, utility basics
│   ├── js/
│   │   └── nav.js         ← Mobile nav toggle with ARIA support
│   └── images/            ← Theme images and hero assets
├── template-parts/
│   ├── site-header.php    ← Shared header: banner, logo, nav, CTA
│   ├── site-footer.php    ← Shared footer: newsletter, links, social, legal
│   ├── cta-footer.php     ← Reusable CTA strip section
│   ├── content-home-*.php ← Homepage sections (hero, featured, values, etc.)
│   └── content-page-*.php ← Page-specific sections (about, properties, etc.)
└── *.html                 ← Static preview mirrors for rapid QA
```

## Key Design Decisions

| Decision | Rationale |
|---|---|
| Custom classic theme (not block theme) | Maximum control over PHP templates; clean separation of concerns; demonstrates WordPress development skill |
| No page builder dependency | Shows real theme architecture; avoids lock-in; evaluator can inspect every file |
| Template parts for reusable sections | Header, footer, CTA strip, and page sections are shared — not duplicated |
| CSS custom properties from Figma tokens | Colors, spacing, and typography are mapped directly from the Figma design system into `tokens.css` |
| Mobile-first responsive CSS | Base styles target mobile; progressive enhancement at tablet/desktop breakpoints |
| Static preview surfaces | `preview.html` and sibling pages allow rapid visual QA without a full WordPress runtime |

## Pages Implemented

| Page | Route | Status |
|---|---|---|
| Homepage | `/` | Live |
| About Us | `/about-us/` | Live |
| Properties | `/properties/` | Live |
| Property Details | `/property-details/` | Live |
| Services | `/services/` | Live |
| Contact Us | `/contact-us/` | Live |

## Technical Notes

- **Fonts:** Google Fonts (Urbanist) loaded via `wp_enqueue_style`
- **Responsive breakpoints:** Mobile-first with enhancements at 768px, 1024px, 1440px
- **Accessibility:** Skip-to-content link, ARIA labels on nav toggle, semantic HTML landmarks, focus-visible outlines, prefers-reduced-motion support
- **Performance:** Minimal JS (nav toggle only), no jQuery dependency, CSS custom properties avoid repetition
- **Forms:** Contact form markup present; backend wiring via plugin (WPForms/SureForms) is the recommended next step

## Documentation

| Document | Location |
|---|---|
| Project spec | `SPEC.md` |
| Design tokens | `vault/ai/docs/design-tokens.md` |
| Figma audit | `vault/project/FIGMA-AUDIT.md` |
| Theme structure | `vault/project/THEME-STRUCTURE.md` |
| Technical discussion | `vault/project/TECHNICAL-DISCUSSION.md` |
| Delivery notes | `vault/project/DELIVERY-NOTES.md` |
| Research & decisions | `vault/project/RESEARCH-AND-DECISIONS.md` |
