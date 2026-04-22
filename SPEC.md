# SPEC.md — growmodo-demo

## Project

Custom WordPress theme trial task based on a provided Figma community template:

- Figma reference: https://www.figma.com/design/vaAp4Js0L4fzNTU0WX3Cb6/Real-Estate-Business-Website-UI-Template---Dark-Theme-%7C-Produce-UI--Community-?node-id=45-2&p=f&m=dev
- Goal: convert the design into a responsive, production-minded WordPress website
- Submission expectation: source code, brief documentation, and a demo or reproducible local setup

## Primary Objective

Deliver a high-quality custom WordPress implementation that demonstrates:

- strong design fidelity to the Figma source
- responsive behavior across desktop, tablet, and mobile
- clean WordPress theme architecture
- reusable components and maintainable code
- practical functionality (navigation, forms, hover states, interactive elements)
- documented reasoning and execution quality under time pressure

## Recommended Technical Direction

The workflow will optimize for **a custom coded WordPress theme** rather than a page-builder export.

Rationale:

- the brief explicitly asks for HTML, CSS, and PHP theme development
- evaluation emphasizes WordPress practices, code quality, reusable components, and documentation
- a builder-first solution risks weaker signaling for WordPress developer competency
- AI is best used as an accelerator for extraction, scaffolding, and QA — not as a one-click generator

## Architecture Preference

Default delivery target:

- custom WordPress theme with reusable template parts
- PHP templates/partials for layout composition
- shared CSS system driven by Figma-derived tokens where practical
- JavaScript only where interaction requires it
- ACF/CPT only if the design requires repeatable structured content

## Constraints

- Hard timebox: 4 hours for the stress-test build window
- Delivery window: within 3 days of assignment receipt
- Unknowns remain until the Figma page inventory and content structures are audited directly
- The implementation should favor visible, defensible progress over speculative completeness

## Non-Goals

- no unnecessary plugin sprawl
- no page-builder lock-in unless explicitly chosen as a fallback
- no over-engineered admin model if static or simple page content is sufficient

## Success Criteria

### Must-have

- custom WordPress theme present and runnable
- shared header/footer and reusable layout components
- responsive implementation across required breakpoints
- core pages from the Figma reference implemented or credibly scaffolded
- forms and primary interactive elements functional
- brief documentation covering approach, tools, trade-offs, and setup

### Strong differentiators

- clear component/system thinking
- sensible editable content model
- accessibility-conscious markup and states
- lean performance choices
- polished delivery notes and setup instructions

## Execution Status

Foundation documents are now being established in `vault/`.
Implementation sprint has not yet started.
