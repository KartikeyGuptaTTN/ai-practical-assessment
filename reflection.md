# Reflection

**Project:** Support Ticket Management System (Core)  
**Author:** Kartikey Gupta  
**Date:** 2026-07-21

---

## What I Built

A Core-scoped support ticket application: Drupal 11 REST backend, React frontend, MySQL via DDEV. Tickets move through an enforced state machine (`open` → `in_progress` → `resolved` → `closed`, with cancel paths). Users are seeded; the UI uses an Act as user selector instead of login.

Beyond Core minimums, I added priority/assignee list filters, a light/dark/system theme toggle, and fixed timezone handling so Updated timestamps display correctly in local time.

---

## How I Used AI (Across the Lifecycle)

| Phase | AI role | My role |
|-------|---------|---------|
| Requirements | Drafted FR list, edge cases | Stripped Stretch (auth, admin); aligned to participant Core |
| Planning | Task breakdown, milestones | Reordered by dependency; DB + FSM first |
| Design | API contract, schema, component tree | Fixed HTTP codes; removed auth routes |
| Implementation | Module/React scaffold, filters, theme | Review every diff; run tests locally |
| Testing | Transition test matrix, Phase 4 expansion | Ensured 36 PHPUnit tests green; invalid cases assert 422 |
| Debugging | Hypotheses on timezone, port, TypeError bugs | Reproduced before applying fixes |
| Review | Security + architecture prompts | Rejected scope creep; logged fixes |
| Documentation | Draft and update md files | Edited for accuracy and honesty |

---

## What AI Helped With Most

- **Rapid scaffolding** — Drupal module structure, SQL schema, React component boilerplate
- **Exhaustive test matrices** — listing valid/invalid transition pairs and kernel API coverage
- **Debugging acceleration** — timezone double-offset diagnosed quickly once I provided DB vs API vs UI evidence
- **Documentation drafts** — consistent artifact structure matching participant guide

---

## What AI Got Wrong

1. **Suggested JWT auth and admin pages** — not in Core; constrained scope in every prompt
2. **Proposed status transition logic in React** — contradicts backend-enforced FSM; rejected per `design-notes.md`
3. **Over-scoped `requirements-analysis.md` v1** — included notifications, audit trail, RBAC; rewrote for Core-only
4. **Misinterpreted "add current date/time"** — added a header live clock; user wanted the **Updated** column formatted correctly
5. **Named controller method `create()`** — caused PHP fatal with `ControllerBase::create()`; renamed manually

---

## How I Validated AI Output

- Cross-reference against participant guide Core acceptance criteria
- Run PHPUnit — 36 tests including invalid transition and filter cases
- Manual API calls (`curl`) for 422 on invalid transitions
- `npm run build` for frontend TypeScript + Vite production check
- Manual UI walkthrough: create → filter → invalid status → error banner → theme toggle
- README setup commands verified against running DDEV environment

---

## What I Would Improve Next

1. Add Stretch authentication with proper API authorization tests
2. Vitest component tests for create form and StatusControl
3. OpenAPI spec generated from implemented routes
4. CI pipeline running PHPUnit on every push
5. Configure MySQL session timezone explicitly to UTC to avoid serializer ambiguity

---

## Reusable Workflow

Files to reuse on real projects:

- `tool-specific/cursor-workflow/project-context.md` — persistent constraints
- `tool-specific/cursor-workflow/cursor-rules-or-instructions.md` — stack rules
- `ai-prompts/` pattern — one file per lifecycle phase with prompt/response/accept/reject
- `api-contract.md` before coding — single source of truth for AI and humans

**Template prompt for new features:** "Implement [endpoint] exactly per api-contract.md. Core scope only. State machine stays in TicketStateMachine service. Show validation errors as { error, code }."

---

## Honest Limitations

- Act as user is a demo pattern, not production security
- Search uses `LIKE` — sufficient for Core scale, not optimized for large corpora
- Priority/assignee filters and theme toggle are UI enhancements beyond original Core checklist
- Frontend component tests deferred per `test-strategy.md` priority
- Git history may be consolidated — prompt logs in `ai-prompts/` provide iteration evidence
