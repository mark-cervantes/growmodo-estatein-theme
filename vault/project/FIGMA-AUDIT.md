# Figma Audit — Sprint 01.01

Source: local bridge via `figma-local_*` against design page `45:2` in file `vaAp4Js0L4fzNTU0WX3Cb6`.

## Page inventory

### Desktop frames

- `46:304` — Home Page - Desktop
- `89:5151` — About Us Page - Desktop
- `97:7288` — Properties Page - Desktop
- `102:8754` — Property Details Page - Desktop
- `104:10350` — Services Page - Desktop
- `104:12305` — Contact Page - Desktop

### Laptop frames

- `139:6238` — Home Page - Laptop
- `143:9031` — About Us Page - Laptop
- `149:12282` — Properties Page - Laptop
- `170:2308` — Property Details Page - Laptop
- `172:5138` — Services Page - Laptop
- `165:2` — Contact Page - Laptop

### Mobile frames

- `139:7812` — Home Page - Mobile
- `146:10636` — About Us Page - Mobile
- `150:13561` — Properties Page - Mobile
- `172:3548` — Property Details Page - Mobile
- `172:6494` — Services Page - Mobile
- `170:1233` — Contact Page - Mobile

## Shared system patterns

- Shared dark-shell theme across all frames (`#141414` background)
- Repeated header pattern with banner + nav bar
- Large rounded cards on slightly lighter surfaces
- Purple CTA accent used sparingly as the primary emphasis color
- Footer uses a two-zone structure:
  - brand + newsletter input
  - multi-column links
  - bottom legal/social strip

## Homepage structure (desktop)

Home desktop `46:304` children:

- `60:3125` — Header
- `87:1301` — top content container
- `75:599` — additional homepage container
- `75:952` — additional homepage container
- `89:4284` — additional homepage container
- `121:1772` — footer / CTA region container

Sampled first major section `87:1301`:

- overall size `1596 × 1040`
- top sub-container `60:3180` includes text + button
- lower sub-container `87:1300` includes `Items Container` and another `Container`
- responsive equivalents:
  - laptop `139:6330` → `1440 × 802`
  - mobile `139:7904` → `358 × 1251`

Implementation interpretation:

- hero and key selling points should be composed as stacked modular sections
- card/list sections need reusable templates and grid collapse rules

## Footer / CTA findings

- CTA frame `181:2`
  - title: `Start Your Real Estate Journey Today`
  - button text: `Explore Properties`
  - button fill: primary purple `#703BF7`
- Footer frame `89:3943`
  - left zone: logo + newsletter/email input
  - right zone: columns for Home / About Us / Properties / Services / Contact Us
  - legal bar includes `@2023 Estatein. All Rights Reserved.` and `Terms & Conditions`

## Responsiveness findings

- Figma-native breakpoints are desktop / laptop / mobile, not a full 4-breakpoint matrix
- The project delivery must still pass 375 / 768 / 1024 / 1440 responsive QA
- Mobile patterns show stacked cards, smaller button text (`14px`), and reduced density
- Desktop/laptop maintain wide content containers and more spacious section rhythm

## Reusable section candidates

- site header
- site footer
- CTA strip
- hero shell
- property cards/listing grid
- value / feature cards
- testimonial cards
- FAQ cards
- generic page hero

## Content-model recommendation

For the sprint vertical slice, **do not introduce CPT/ACF yet**.

Reasoning:

- the repo currently has zero implementation code and needs a strong front-end slice first
- the trial emphasizes fidelity, responsiveness, and code quality over admin-model depth
- static / page-template driven content is sufficient for homepage + representative inner pages
- ACF/CPT can remain optional if later needed for repeated property/service data

## Evidence captured so far

- `vault/ai/screenshots/figma-reference/home-desktop-46-304.png`
- `vault/ai/screenshots/figma-reference/home-mobile-139-7812.png`
- `vault/ai/screenshots/figma-reference/home-footer-89-3943.png`
- `vault/ai/screenshots/figma-reference/home-footer-121-1773.png`
- `vault/ai/screenshots/figma-reference/home-cta-181-2.png`
- `vault/ai/screenshots/figma-reference/figma-cover.png`

## Open gaps

- some guide sections remain only partially sampled; further extraction could refine typography and spacing ladders
- comparative side-by-side reviewer pass is still pending after implementation screenshots exist
- project docs still need final reconciliation around `figma-local` vs older remote references in some files
