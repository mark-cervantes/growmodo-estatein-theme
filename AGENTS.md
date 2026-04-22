# AGENTS.md

## Workflow Configuration

- Git: `gitflow.config[orchestrator]`
- Tasks: `task-waves.config[orchestrator,pm]`
- Worker: `worker-scope.standard[workers]`
- SDLC: `project-context[growmodo-demo]`

## Project Context

- Project: WordPress developer trial task based on a provided Figma community file
- Primary deliverable: a custom WordPress theme implemented in code, not a page-builder export
- Timebox: 4-hour stress-test build window, with quality of prioritization judged alongside completeness
- Evaluation emphasis: design fidelity, responsiveness, WordPress best practices, code quality, UX, performance/SEO, and documentation

## Delivery Strategy

- Prefer a **custom PHP theme workflow** that clearly demonstrates WordPress development skill
- Use AI for: Figma interpretation, token extraction, scaffolding, template drafting, CSS assistance, and QA support
- Avoid page-builder lock-in unless the brief or execution constraints force it
- Use ACF/CPT only when the design truly benefits from editable structured content; do not add complexity for its own sake
- Optimize for a strong vertical slice first: homepage + shared layout + responsive system + key interactive elements

## Model Routing Override (Session-Active)

**`ollama-cloud(glm-5.1)` is DISALLOWED for this project/session.** If glm-5.1-class reasoning is needed, use `zai-coding-plan(glm-5.1)` instead.

| Role | Model | Notes |
|------|-------|-------|
| Coders (base/heavy), UX workers | `[ollama-cloud](kimi-k2.6)` | Worker weight, vision-capable |
| Reasoning (research, debug, tech-lead) | `[zai-coding-plan](glm-5.1)` | Replaces ollama-cloud(glm-5.1) |
| Fast/light coding | `[ollama-cloud](qwen3-coder-next)` | Budget coding worker |
| QA | `[ollama-cloud](gemma4)` | Structured output for BDD |
| UX Architect, UX Orchestrator | `[ollama-cloud](kimi-k2.6)` | Vision-capable model required |

## MCP Tool Expectations

### Figma MCP — Design Source

- **Primary path: Local bridge (`figma-local`)** — Community Figma Local MCP Server running at `~/mcp-tools/figma-local-mcp/`.
  - Architecture: `Figma Desktop → Plugin (WS :3050) → Bridge (HTTP :3051) → MCP (stdio) → OpenCode`
  - Zero API key, zero rate limits, full Plugin API access.
  - Tools exposed: `figma-local_get-figma-document`, `figma-local_get-current-page`, `figma-local_get-selection`, `figma-local_get-all-pages`, `figma-local_find-nodes`, `figma-local_get-node-properties`, `figma-local_export-node`, `figma-local_check-bridge-status`, `figma-local_get-batch-nodes`, `figma-local_export-batch-nodes`.
  - **Prerequisites (one-time manual setup):**
    1. Bridge server auto-starts via `start-mcp.sh` when OpenCode initializes the MCP.
    2. In Figma Desktop (figma-linux): go to **Plugins → Development → Import plugin from manifest** and select `~/mcp-tools/figma-local-mcp/figma-plugin/manifest.json`.
    3. Open the target Figma file, then run **Plugins → Development → Figma MCP Bridge**.
    4. Plugin UI should show "Connected to bridge" — if so, MCP tools are live.
- **Primary design file:** `https://www.figma.com/design/vaAp4Js0L4fzNTU0WX3Cb6/Real-Estate-Business-Website-UI-Template---Dark-Theme-%7C-Produce-UI--Community-?node-id=45-2&p=f&m=dev`
- **Fallback ordering:**
  1. `figma-local_*` tools (primary — local bridge, no quota)
  2. Playwright/browser fallback only if local bridge is temporarily unavailable
  3. `figma_*` official remote MCP only if the local bridge breaks and quota tradeoffs are acceptable

### WordPress MCP — Remote Operations (self-hosted: `https://wp.betamaxgroup.tech/`)

- **Status:** Configured and `enabled: true`. Target: `https://wp.betamaxgroup.tech/` (REST API verified reachable, `wp-abilities` namespace present).
- **Auth mechanism:** WordPress Application Password (not OAuth). Env vars required: `WP_API_USERNAME`, `WP_API_PASSWORD`.
- **Manual step (one-time):**
  1. Log into `https://wp.betamaxgroup.tech/wp-admin`
  2. Navigate to Users → Profile → Application Passwords
  3. Generate a new application password (suggested name: `opencode-mcp`)
  4. Set environment variables: `WP_API_USERNAME=<your_wp_username>` and `WP_API_PASSWORD=<generated_app_password>`
  5. Reload the OpenCode session
- **Security:** Never store application passwords in project files or committed config. Use environment variables only.

### Playwright MCP — Visual QA

- **Status:** Fully operational. Primary verification tool for this project.
- **Use for:** Screenshots at multiple viewports, responsive testing, interaction QA, visual diff comparison against Figma references.

## Commit Discipline

- The commit is the deliverable, but only commit when explicitly requested in-session
- Before any destructive action, checkpoint current state first
- Keep one logical unit per commit when committing is requested

## Execution Notes

- Use the Figma file as the source of truth for page inventory, reusable sections, typography, spacing, and responsive breakpoints
- Use `figma-local_*` tools (not `figma_*`) to query the design — the local bridge is the project-default semantic read path
- Before using Figma tools, verify bridge health with `figma-local_check-bridge-status`; if it returns `connected: false`, remind the user to run the Figma MCP Bridge plugin
- Preserve a documented audit trail in `vault/` for decisions, research, plan, and delivery notes
- Prefer maintainable theme structure over speculative over-engineering within the timebox
