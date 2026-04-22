# Trial Brief Audit

## Summary Judgment

The brief is explicit enough to start, but broad enough that scope discipline matters more than trying to implement every imaginable WordPress feature. The safest interpretation is:

- reproduce all pages from the Figma reference
- ship a custom WordPress theme in code
- demonstrate responsive quality and core functionality
- use ACF/CPT only if they are genuinely warranted by the design
- document trade-offs clearly if the timebox forces selective depth

## Requirement Audit Matrix

| Brief item | Audit | Workflow response | Priority |
|---|---|---|---|
| Convert Figma design to WordPress site | Clear and mandatory | Treat Figma as source of truth; audit page inventory first | P0 |
| Fully responsive on mobile/tablet/desktop | Clear and mandatory | Build mobile/tablet/desktop checks into every page/component pass | P0 |
| Navigation, forms, interactive elements | Mandatory | Implement core nav, CTA/button states, and form path | P0 |
| Custom WordPress theme using HTML/CSS/PHP | Strong architecture signal | Prefer coded PHP theme over builder export | P0 |
| Reusable header/footer/sidebar | Mandatory reusability signal | Build shared partials/components; sidebar only if actually present/needed | P1 |
| ACF or similar if applicable | Conditional | Add only when repeated editable content justifies it | P1 |
| Accessibility standards | Mandatory quality signal | Semantic markup, alt text, focus states, contrast review | P0 |
| Performance optimization | Mandatory but proportional | Optimize assets/CSS/JS and avoid plugin bloat | P1 |
| Clean documented codebase | Mandatory | Keep theme structure readable and produce concise delivery doc | P0 |
| Loop for blog posts if applicable | Conditional | Add only if Figma includes blog/news listing or article patterns | P1 |
| CPT/dashboard for services/team/etc. if applicable | Conditional | Derive from actual design entities, not generic assumptions | P1 |
| Plugin integration optional | Flexible | Use only for form or clear productivity wins | P2 |
| Cross-browser/device testing | Mandatory | Plan explicit QA matrix and note what was verified | P0 |
| Pixel-perfect consistency | Strong evaluation pressure | Prioritize shared spacing/type/color system and screenshot comparisons | P0 |
| Creativity beyond design | Bonus | Add small tasteful enhancements only after core fidelity is strong | P2 |

## Key Alignment Decision

### Why we should not lead with a page-builder workflow

The brief is evaluating a **WordPress Developer**, not just a site assembler. A builder-driven import may save some time, but it weakens the evidence for:

- PHP competency
- WordPress theme architecture
- reusable code structure
- thoughtful content modeling

For this task, the workflow should optimize for **credible developer signal**, not only speed.

## Recommended Build Interpretation

### Preferred primary path

- Custom coded WordPress theme
- PHP template files and reusable partials
- CSS responsive system driven by the design
- ACF/CPT only when earned by the design
- Minimal plugins, likely form plugin only if needed

### Acceptable fallback path

- If time or tooling blocks the ideal route, preserve a clean custom theme core and reduce lower-value admin features before switching architecture.
- Do not sacrifice theme ownership just to gain import speed.

## Scope Control Notes

The brief contains several “if applicable” clauses. These must be resolved from the actual Figma audit, not assumed upfront.

Examples:

- blog loop only if the design includes a blog/archive/post pattern
- team/services CPT only if those entities exist in the design
- sidebar only if there is an actual sidebar pattern

## Delivery Implications

To score well under time pressure, the build should visibly demonstrate:

1. a well-structured custom theme
2. strong homepage and shared layout fidelity
3. responsive implementation quality
4. working nav/form/interactions
5. disciplined documentation of what was completed, what was deferred, and why
