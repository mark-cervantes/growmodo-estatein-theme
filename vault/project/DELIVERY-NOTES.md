# Delivery Notes

## Current delivery state

- Custom classic WordPress theme scaffold created at `wp-content/themes/growmodo/`
- Homepage, shared header/footer, and representative inner pages implemented
- Static preview mirrors created to support rapid QA without waiting on full WordPress runtime wiring
- Figma semantic extraction completed through the `figma-local` bridge and recorded in project docs

## Implemented surfaces

- homepage
- about
- properties
- property details
- services
- contact

## Supporting artifacts

- `vault/ai/docs/design-tokens.md`
- `vault/project/FIGMA-AUDIT.md`
- `vault/project/THEME-STRUCTURE.md`
- `vault/ai/screenshots/figma-reference/`
- `vault/ai/screenshots/wave-2/`
- `vault/ai/screenshots/wave-3/`
- `vault/ai/screenshots/final-qa/COMPARISON-REPORT.md`

## Trade-offs made

1. Used a static preview layer (`preview.html` + sibling page previews) to accelerate responsive QA before full in-site WordPress rendering
2. Kept content modeling simple; no CPT/ACF added yet because the audit did not justify the extra complexity for the current slice
3. Used CSS/composition approximations where the Figma design implied richer imagery or illustration assets not yet exported into the theme

## Remaining runtime integration work

- wire the theme into a running WordPress instance and validate template rendering in-site
- configure menus/pages in WordPress admin or via MCP-enabled runtime once the tool path is available in the active session
- replace placeholder social/icon assets with production assets
- connect contact/newsletter forms to a real backend or plugin path

## Verification summary

- PHP syntax checks: pass
- responsive screenshots: pass at 375 / 768 / 1024 / 1440
- cross-page consistency: pass
- homepage comparative fidelity: pass with medium-severity polish gaps
