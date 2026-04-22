# Research and Decisions

## Context

This document consolidates the pre-build research, working conclusions, and implementation decisions made before starting the WordPress trial task build.

## Research Summary

### 1. Figma → WordPress automation reality check

- There is no broadly reliable one-click Figma → production WordPress theme workflow.
- The strongest current AI-assisted paths are:
  1. structured Figma extraction + human/LLM-assisted coded WordPress theme
  2. page-builder conversion + manual cleanup, if builder lock-in is acceptable
- For this trial task, the coded theme route is strategically stronger because it better demonstrates WordPress developer capability.

### 2. Best Figma input artifact for AI

- PNG alone is weak because it only provides pixels.
- Figma REST/API or MCP-style structured context is better because it exposes:
  - node hierarchy
  - components and variants
  - spacing and sizing
  - typography
  - colors/tokens
  - layout relationships
- Practical conclusion: use screenshots for visual reference, but rely on structured design data wherever possible.

### 3. WordPress implementation direction

- WordPress block themes are AI-friendly, but the brief strongly signals custom PHP theme skill.
- A custom coded PHP theme aligns better with:
  - “HTML, CSS, and PHP” requirement
  - reusable header/footer/sidebar expectation
  - WordPress Loop evaluation
  - ACF/CPT flexibility where needed
- Practical conclusion: prefer a classic/custom PHP theme structure, with optional selective use of newer WordPress capabilities if they help rather than distract.

### 4. Automation stack conclusion

- Best realistic stack for this project:
  - Figma screenshots + structured design extraction
  - LLM-assisted HTML/CSS/PHP scaffolding
  - WordPress local setup and theme wiring via code
  - selective WP-CLI/MCP usage only if it speeds setup materially
- Do not depend on page-builder import tools as the primary path.

## Decisions Locked In

### D1 — Delivery target

Build a **custom coded WordPress theme** as the primary submission artifact.

### D2 — AI role

Use AI as a development accelerator for:

- design interpretation
- component decomposition
- template scaffolding
- CSS/system drafting
- QA and checklist support

Do not rely on AI as a no-touch theme generator.

### D3 — Theme architecture bias

Bias toward:

- reusable template parts
- maintainable CSS organization
- WordPress-native patterns
- minimal plugin surface

### D4 — Content model policy

- Use ACF/CPT only when justified by repeated content structures in the Figma file.
- If pages are mostly fixed marketing content, prefer simpler page templates and theme options over unnecessary admin complexity.

### D5 — Timebox strategy

Because the build window is 4 hours, prioritize:

1. page inventory and design audit
2. theme scaffold
3. global layout system
4. homepage and key reusable sections
5. remaining pages
6. forms / interactivity / QA / docs

### D6 — Fallbacks

Fallback options are allowed only if primary execution gets blocked:

- use manual screenshot-driven coding if Figma structured extraction is unavailable
- use a lightweight plugin for forms instead of custom form handling
- reduce admin flexibility scope before sacrificing fidelity or core responsiveness

## Open Questions To Resolve During Build

- exact page count and section inventory from the Figma source
- whether blog/team/services content structures truly require CPT + ACF
- whether the design includes patterns that justify a sidebar or if that was generic brief language
- which interactions are essential vs ornamental within the timebox

## Source Research Files

- `vault/research/researches/best-ai-automation-for-figma-wireframes-to-wordpress.md`
- `vault/research/researches/figma-wireframes-to-wordpress-pipeline-ai-assisted.md`
