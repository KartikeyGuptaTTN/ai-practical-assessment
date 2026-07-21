# Tool Workflow

**Primary AI Tool:** Cursor AI  
**Project:** Support Ticket Management System (Core)  
**Date:** 2026-07-21

---

## Primary AI Tool Used

**Cursor** — IDE-integrated AI with persistent project context via `.cursor/rules`, `tool-specific/cursor-workflow/`, and referenced markdown specs in the repository.

---

## How I Provide Project Context to the Tool

1. **Persistent files** in `tool-specific/cursor-workflow/`:
   - `project-context.md` — stack, Core scope, constraints
   - `spec.md` — functional requirements summary
   - `cursor-rules-or-instructions.md` — coding standards and anti-patterns

2. **@ references** in prompts to living docs: `requirements-analysis.md`, `api-contract.md`, `data-model.md`

3. **Assessment constraints** repeated in prompts: "Core only, no auth, state machine in Drupal backend only"

4. **What I avoid sharing:** production credentials, client data, internal URLs with secrets, `.env` contents

---

## How I Use AI for Requirement Analysis

- Paste participant guide Core requirements; ask AI to diff against my draft `requirements-analysis.md`
- Ask for edge cases (invalid transitions, empty states, concurrent updates)
- **I validate:** cross-check every FR against participant guide; reject Stretch features AI suggests (auth, pagination)

---

## How I Use AI for Planning and Design

- Generate initial `implementation-plan.md` task breakdown → I reorder by dependency (DB → FSM → API → UI)
- Draft `api-contract.md` endpoints from entity model → I fix HTTP codes (422 for transitions)
- AI proposes component tree for React → I strip admin/auth pages not in Core

---

## How I Use AI for Code Generation

- Scaffold Drupal custom module structure (routing, services.yml, REST plugin stubs)
- Generate PHPUnit test matrix for state machine transitions
- Generate React components (table, form, StatusControl) from `ui-flow.md`
- **Always review:** FSM must not appear in React; SQL must use parameterized queries

---

## How I Validate AI-Generated Code

1. Run locally (`ddev start`, import DB, hit API with curl)
2. Run PHPUnit — especially invalid transition cases
3. PHPCS against Drupal coding standards
4. Manual UI walkthrough: create → search → invalid status click → verify 422 message
5. Compare generated API shapes to `api-contract.md`

---

## How I Use AI for Testing

- Prompt: "Generate PHPUnit tests for this transition map" with explicit valid/invalid table
- Ask AI to suggest missing edge cases → I add only realistic ones (404, missing header)
- Record results in `test-results.md`

---

## How I Use AI for Debugging

- Paste stack trace + relevant service code; ask for hypothesis
- **I reproduce first**, then apply fix, then re-run failing test
- Document real issues in `debugging-notes.md` (not fabricated scenarios)

---

## How I Use AI for Code Review

- Select module service files → "Review as senior Drupal developer: security, FSM placement, validation"
- Log findings in `code-review-notes.md`; apply fixes in `review-fixes.md`
- Reject suggestions that add Stretch scope or move business logic to frontend

---

## Information I Avoid Sharing Unnecessarily

| Avoid | Why |
|-------|-----|
| `.env` / database passwords | Security — use `.env.example` only |
| Real customer or colleague PII | Not needed for ticket demo data |
| Unrelated proprietary code from other projects | Scope and confidentiality |
| Full participant/facilitator guides in every prompt | Summarize constraints instead; guides stay local |

---

## Reusing This Workflow on a Real Project

1. Maintain `project-context.md` + `spec.md` in repo root or `.cursor/rules`
2. API contract before implementation — point AI at it for every endpoint task
3. Commit `ai-prompts/` incrementally with features (not one dump at end)
4. Mandatory "validation prompt" after each generation: tests + security checklist
5. Separate prompts per lifecycle phase (`planning.md`, `implementation.md`, etc.)
6. Document AI mistakes and corrections — builds trust and team learning

---

## Related Documents

`tool-specific/cursor-workflow/` · `ai-prompts/` · `reflection.md` · `final-ai-usage-summary.md`
