# Tasks — Support Ticket Management System (Core)

Track implementation progress. **All phases complete** as of 2026-07-21.

---

## Phase 1 — Database & Environment

- [x] `database/schema-or-migrations/schema.sql`
- [x] `database/seed-data/seed-data.sql`
- [x] `database/setup-notes.md`
- [x] DDEV project configured with Drupal 11
- [x] Verify seeds: `ddev mysql -e "SELECT * FROM ticket_user"`

---

## Phase 2 — Drupal Backend

- [x] Module scaffold `ticket_manager`
- [x] `TicketStateMachine` service + unit tests
- [x] `TicketRepository` / `CommentRepository` / `UserRepository`
- [x] `TicketService` — CRUD, search, filter (status, priority, assignee)
- [x] `CommentService` — add/list
- [x] REST controllers per `api-contract.md`
- [x] Validation + error responses (400, 404, 422)
- [x] `X-Act-As-User` header handling

---

## Phase 3 — React Frontend

- [x] Vite + React + TS scaffold in `src/frontend/`
- [x] `ActAsUserSelect` component
- [x] `TicketListPage` — search, filters, empty/loading states
- [x] `CreateTicketPage` — validation
- [x] `TicketDetailPage` — edit, StatusControl, comments
- [x] API client typed from `api-contract.md`
- [x] Priority + assignee filters (enhancement)
- [x] Theme toggle (light / dark / system)
- [x] Timezone-correct Updated timestamps

---

## Phase 4 — Testing & Hardening

- [x] Valid transition tests (unit + kernel data provider)
- [x] Invalid transition tests (assert 422)
- [x] Create/comment validation tests
- [x] Search/filter kernel tests (status, q, priority, assignee)
- [x] `TicketSerializerTest` (timezone)
- [x] Record output in `test-results.md` (36 tests green)
- [x] `debugging-notes.md` — 4 real issues
- [x] `code-review-notes.md` + `review-fixes.md`
- [x] README updated with test commands

---

## Phase 5 — Lifecycle Artifacts

- [x] Planning & design docs
- [x] `tool-workflow.md`, `ai-prompts/` with real iterations
- [x] `tool-specific/cursor-workflow/` complete
- [x] Code review after implementation
- [x] `reflection.md` updated
- [x] `final-ai-usage-summary.md` updated
- [x] `pr-description.md` updated
- [x] README verification (DDEV + tests + frontend build)

---

## Critical Path

`schema.sql` → `TicketStateMachine` → REST status endpoint → integration tests → React StatusControl

**Status:** Complete ✅

---

## Blocked / Questions

_None — submission package ready for review._
