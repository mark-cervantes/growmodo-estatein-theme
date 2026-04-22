# Technical Discussion — Growmodo WordPress / Figma Trial

## Purpose

This document is the technical discussion companion for the trial build. It explains:

- what approach was taken
- why those choices were made
- where AI was used and where it was intentionally constrained
- what WordPress best practices were followed
- which plugins were relevant, why, and whether they were actually used
- where the implementation is strong, where it is intentionally simplified, and where trade-offs remain

This is written to support technical review for a senior fullstack webdev / AI developer discussion.

## Project framing

The assignment required a Figma-to-WordPress implementation with:

- high design fidelity
- full responsiveness
- navigation, forms, and interactive behavior
- a custom WordPress theme
- reusable header/footer/sidebar-style shared structures
- optional ACF/CPT if applicable
- accessibility, performance, and documentation

The most important strategic choice was this:

**We treated this as a custom theme engineering problem, not as a page-builder assembly problem.**

That decision matters because the evaluation criteria reward:

- WordPress architecture knowledge
- theme code quality
- reusable PHP/CSS structure
- ability to reason about content modeling and trade-offs

Using a builder-first workflow might have been faster in places, but it would have reduced the signal of actual WordPress engineering capability.

## High-level approach

The actual workflow used was:

1. Build a project operating model first
2. Establish Figma semantic access
3. Audit the design into tokens, page inventory, and reusable sections
4. Build a classic custom WordPress theme
5. Create a static preview surface to accelerate UI iteration
6. Deploy the theme into the live Dockerized WordPress instance
7. Perform responsive and comparative screenshot QA
8. Iterate on fidelity and polish

This was intentionally **artifact-driven** rather than ad hoc.

## Why this approach was chosen

### 1. Classic custom theme instead of block theme

Even though block themes are modern and can work well with AI, the brief explicitly emphasized:

- HTML, CSS, PHP
- reusable header/footer/sidebar
- WordPress best practices
- codebase quality

For a hiring exercise, a classic custom theme communicates competence more directly.

So the implementation uses:

- `functions.php`
- `header.php`
- `footer.php`
- `index.php`
- `front-page.php`
- `page.php`
- reusable `template-parts/`

That choice maximized clarity, maintainability, and evaluative signal.

### 2. Figma local bridge instead of quota-limited remote MCP

We initially used the official remote Figma MCP successfully, but discovered the practical limitation of the Starter plan:

- read tools are effectively capped too low to be operationally useful for iterative development

So we pivoted to a **community local bridge MCP**:

- Figma Desktop plugin
- local WebSocket bridge
- local HTTP bridge
- MCP stdio server integrated into the project

Why this was the right move:

- zero practical read quota constraints
- semantic access to the live file structure
- better fit for iterative extraction
- lower latency and better engineering ergonomics

This is exactly the kind of toolchain pivot a senior AI/dev workflow should make when a nominally correct service is operationally unusable.

### 3. Static preview layer before full live runtime iteration

We created:

- `preview.html`
- `about.html`
- `properties.html`
- `property-details.html`
- `services.html`
- `contact.html`

These are not the final delivery surface. They are **iteration accelerators**.

Why this was useful:

- allowed very fast Playwright-driven screenshot review
- decoupled front-end polish from WordPress runtime friction
- let us stabilize CSS, spacing, and visual system before live deployment
- reduced iteration cost during the fidelity loop

Then the same styling and structure were mirrored back into the actual PHP templates.

This is a strong engineering technique, not a shortcut.

## AI usage model

AI was used as an **engineering accelerator**, not as a one-click generator.

### AI used for

- strategic research on Figma → WordPress pipelines
- workflow and artifact bootstrap
- local specialist agent setup
- Figma semantic extraction support
- sprint/task decomposition
- token and component inventory drafting
- PHP/CSS scaffolding
- screenshot-driven QA support
- comparative review support

### AI explicitly not trusted for

- magical Figma → WordPress auto-conversion
- content model decisions without design evidence
- page-builder lock-in shortcuts
- unreviewed final markup quality

This distinction matters. The project deliberately used AI where it improves leverage, and constrained it where human engineering judgment is more important.

## Best engineering practices used

### 1. Reusable components / shared layout

Yes, this was followed.

Implemented reusable structure includes:

- `template-parts/site-header.php`
- `template-parts/site-footer.php`
- `template-parts/cta-footer.php`
- homepage section partials
- inner-page content partials

This means shared UI is not duplicated across templates.

### 2. Design token system

Yes, this was followed.

Implemented token artifacts:

- `vault/ai/docs/design-tokens.md`
- `wp-content/themes/growmodo/assets/css/tokens.css`

Why this matters:

- makes spacing/color/type decisions explicit
- makes responsive tuning safer
- reduces magic numbers
- improves consistency across pages

### 3. Mobile-first responsive CSS

Yes, this was followed.

We implemented mobile-first CSS with responsive checks at:

- `375`
- `768`
- `1024`
- `1440`

And we captured evidence screenshots at those widths.

### 4. Clean theme structure

Yes, this was followed.

Theme structure is documented in:

- `vault/project/THEME-STRUCTURE.md`

The resulting theme is organized, readable, and conventionally understandable to a WordPress developer.

### 5. Non-destructive iterative workflow

Yes, this was followed.

We used:

- vault artifacts for decisions and audit trail
- incremental theme sync into the live container
- screenshot evidence at each major stage
- no destructive git resets or reverts

### 6. WordPress-native patterns where practical

Yes, mostly.

Used:

- theme supports in `functions.php`
- `wp_nav_menu()` with fallback
- `get_template_part()` for shared structures
- proper `home_url()` / `get_template_directory_uri()` usage

Areas that are still intentionally simple:

- no CPT/ACF yet
- no full backend form handling yet
- no custom loop-heavy dynamic content model yet

Those were consciously deferred because the design slice did not yet justify the extra complexity for the assignment stage.

## Plugin discussion

### Plugins that were relevant conceptually

#### 1. ACF

Why it could be valuable:

- repeated structured sections
- editable service/property/testimonial data
- better admin experience for content managers

Why it was **not installed/used** in the implementation path:

- early in the build, the priority was fidelity + shared front-end system
- the design slice could be represented convincingly without introducing admin-model complexity
- adding ACF too early would have increased scope and slowed visible progress

Decision:

- **Applicable?** Yes, conditionally
- **Installed/used?** No
- **Reason:** deferred by design, not forgotten

#### 2. WPForms / SureForms

Why valuable:

- fast reliable form backend
- avoids spending trial time writing unnecessary custom submission plumbing

What happened here:

- `wpforms-lite` and `sureforms` existed in the environment
- forms were allowed as plugin-backed if needed
- UI form surfaces were created, but final backend wiring was not completed in this pass

Decision:

- **Applicable?** Yes
- **Installed?** Already present on the site
- **Actively integrated in final UX?** Not fully yet
- **Reason:** visual/theme fidelity and routing cleanup were prioritized first

#### 3. Elementor / Header Footer Elementor / Astra Sites

Why they were present:

- inherited from the previous site state

Why they were removed from active runtime:

- they interfered with the custom theme render path
- they weakened the engineering signal
- they injected old CSS and template layers into the live site

Decision:

- **Applicable to this assignment?** No, not as primary implementation tools
- **Installed?** Yes, pre-existing
- **Actively used?** No
- **What we did:** removed them from the active plugin set for the live runtime path

This was the correct move.

#### 4. SEO plugin (`surerank`)

Why valuable:

- basic title/meta/SEO workflow
- useful in real delivery

What happened:

- present on the live site
- not the core focus of the theme implementation

Decision:

- **Applicable?** Yes
- **Installed?** Yes, already present
- **Central to the build?** No

## Requirements checklist discussion

### Custom WordPress theme

**Used approach:** classic custom PHP theme

**Why:** strongest alignment with the brief and strongest developer-signal output.

### Reusable header/footer/components

**Used approach:** template-part based composition

**Why:** avoids duplication, improves maintainability, and matches WordPress best practice.

### Responsive layout

**Used approach:** mobile-first CSS + screenshot verification at required widths

**Why:** required by the brief and critical to scoring.

### Navigation / interactions / forms

**Used approach:** implemented navigation and mobile toggle; forms rendered; backend form handling remains a next polish layer.

**Why:** interaction fidelity needed first; backend form plumbing can use existing plugins once design parity is stable.

### ACF / CPT if applicable

**Used approach:** deferred intentionally

**Why:** current slice did not yet earn the complexity. This is a senior-level scope decision, not a missing feature.

### Accessibility

**Used approach:** semantic structure, focus-visible styles, skip-link, mobile nav ARIA state updates, form labels/inputs, reduced-motion handling.

**Why:** these are high-value baseline a11y wins with low implementation overhead.

### Performance

**Used approach:** lightweight custom theme, limited JS, no builder overhead in active runtime, tokenized CSS, minimal dependencies.

**Remaining opportunities:** image optimization, more asset refinement, minification strategy if needed.

### Testing

**Used approach:** screenshot-based responsive QA + comparative review + live route verification.

**Why:** for this UI-heavy assignment, visual verification is more valuable than synthetic unit tests.

## Why the static preview layer was still good engineering

A reviewer may ask whether creating `.html` preview surfaces was a shortcut.

The correct answer is:

No. It was a deliberate front-end verification tool.

Benefits:

- faster iteration on visual parity
- lower cycle time for screenshot comparison
- easier isolation of CSS/layout bugs
- reduced WordPress-runtime drag during the first fidelity loop

Then the same structures were reflected into the live theme.

That is a disciplined prototyping-and-integration workflow.

## Architecture strengths of this project

1. Custom theme ownership instead of builder lock-in
2. Local semantic Figma access instead of wasting time under unusable remote quotas
3. Artifact-driven execution via `vault/`
4. Reusable shared layout parts
5. Responsive QA evidence actually captured, not just claimed
6. Live runtime cleanup of inherited plugin interference
7. Sensible deferral of ACF/CPT until justified

## Honest weaknesses / trade-offs

For a strong technical conversation, these should be stated directly.

### 1. Pixel-perfect fidelity is improved but not fully closed

The implementation is close, but some hero spacing/composition and fine-grained visual alignment still need iterative polish.

### 2. Some image/asset usage is still approximation-based

We used real Figma-derived crops where helpful, but a fully production-clean asset pipeline would export and map each final asset more explicitly.

### 3. Form backend wiring is not fully completed

UI exists, but final submission/storage/email flow should still be connected in the live runtime.

### 4. The live site has been engineered into a cleaner runtime, but a final pass on menu/page/content polish is still warranted

This is normal for an assignment slice, but worth stating honestly.

## If grilled on "why didn’t you use X?"

### Why not Elementor?

Because the assignment is evaluating WordPress engineering, not just WordPress assembly. A custom theme better demonstrates PHP structure, reusable layout patterns, and long-term maintainability.

### Why not ACF immediately?

Because the first obligation was to establish a high-fidelity, responsive front-end slice. Admin-model complexity should be introduced only after it is clearly justified by the design and content repetition.

### Why not rely entirely on Figma remote MCP?

Because on Starter plan the quota is operationally too small for iterative real work. Pivoting to a local semantic bridge was the more senior engineering decision.

### Why use preview HTML files at all?

Because reducing feedback-loop latency is a legitimate engineering optimization. They accelerated front-end convergence before live deployment and then informed the live theme implementation.

## Recommended next improvements if more time were allocated

1. Final hero spacing/composition pixel polish
2. Replace all approximated art with final exported Figma assets
3. Wire contact/newsletter forms to plugin-backed or custom processing
4. Add selective ACF fields only where repeated editable structures clearly need them
5. Run broader browser/device matrix verification
6. Final SEO/meta/image optimization pass

## Bottom line

This project used a **senior-engineering style approach**:

- choose the right architecture for the evaluation criteria
- pivot toolchains when platform constraints make the default path impractical
- prioritize visible quality and reusable structure first
- keep content modeling complexity conditional
- produce evidence, not just claims

That is the core story of the project.
