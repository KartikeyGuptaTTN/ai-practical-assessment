# Final AI Usage Summary

**Project:** Support Ticket Management System (Core)  
**Author:** Kartikey Gupta  
**AI Tool:** Cursor  
**Date:** 2026-07-21

---

## Overview

AI was used as an **accelerator across the full SDLC**, not as a black-box code generator. Every output was reviewed, constrained to Core scope, and traced in `ai-prompts/`.

---

## Lifecycle Coverage

| Phase | Artifact | AI contribution |
|-------|----------|-----------------|
| Requirements | `requirements-analysis.md` | Draft + edge cases; I removed Stretch |
| Planning | `implementation-plan.md` | Task breakdown; I set critical path |
| Design | `api-contract.md`, `data-model.md`, `design-notes.md` | Schema and endpoints; I fixed FSM ownership |
| Implementation | `web/modules/custom/ticket_manager/`, `src/frontend/` | Scaffold, filters, theme, timezone fix |
| Testing | `test-strategy.md`, 36 PHPUnit tests | Transition matrix + kernel API tests |
| Debugging | `debugging-notes.md`, `ai-prompts/debugging.md` | 4 real issues documented |
| Review | `code-review-notes.md`, `review-fixes.md` | Architecture/security prompts applied |
| Documentation | All `.md` files | Structure drafts; I edited for accuracy |

---

## Persistent Context Strategy

- `tool-specific/cursor-workflow/project-context.md` — referenced in most prompts
- `tool-specific/cursor-workflow/cursor-rules-or-instructions.md` — enforces Drupal standards, no FSM in React
- `@file` references to `api-contract.md` during implementation prompts
- Repeated constraint block: "Core only, no auth, FSM in PHP only"

---

## Corrections Documented

| AI mistake | Correction | Evidence |
|------------|------------|----------|
| Auth + admin UI in v1 docs | Rewrote `ui-flow.md`, `requirements-analysis.md` for Core | `ai-prompts/planning.md` |
| MySQL → Supabase suggestion | Kept DDEV + MySQL per team setup | `candidate-info.md` |
| Transition logic in frontend | `design-notes.md` — backend only | `code-review-notes.md` |
| `TicketController::create()` fatal | Renamed to `createTicket()` | `debugging-notes.md` Issue 1 |
| PDO string IDs in serializer | `toIntOrNull()` cast | `debugging-notes.md` Issue 2 |
| Timestamps +5:30h in UI | Parse DB in app TZ → UTC ISO | `TicketSerializerTest` |
| Header clock vs Updated column | Removed clock; fixed serializer | `ai-prompts/implementation.md` Prompt 7 |

---

## Responsible AI Practices

**Shared with AI:** Public assessment requirements, schema design, error shapes, Drupal/React patterns  
**Withheld:** `.env` secrets, real PII, unrelated proprietary code  
**Validation:** 36 PHPUnit tests, `npm run build`, manual UI + curl checks

---

## Reusable Assets for Future Projects

1. `tool-specific/cursor-workflow/` folder structure
2. Phase-separated prompt logs (`ai-prompts/planning.md`, etc.)
3. API-contract-first development pattern
4. Explicit "Core vs Stretch" constraint block in project context
5. Phase 4 pattern: expand kernel tests before submission

---

## Rubric Self-Check (Facilitator Guide)

| Area | Max | Evidence prepared |
|------|-----|-------------------|
| Requirement Analysis | 15 | `requirements-analysis.md`, assumptions, edge cases |
| AI Workflow & Prompting | 25 | `tool-workflow.md`, `ai-prompts/` (7 files, real iterations) |
| Full-Stack Design | 10 | `api-contract.md`, `data-model.md`, `ui-flow.md` |
| Code Implementation | 15 | `ticket_manager` module, `src/frontend/`, README |
| Testing, Debugging, Review | 20 | 36 PHPUnit tests, `debugging-notes.md`, `code-review-notes.md` |
| Documentation & Ownership | 15 | This file, `reflection.md`, `pr-description.md` |

---

## Related Documents

`tool-workflow.md` · `ai-prompts/` · `reflection.md` · `tool-specific/cursor-workflow/`
