# Acceptance Criteria

**Project:** Support Ticket Management System (Core)  
**Date:** 2026-07-21

Checklist aligned with participant Core acceptance criteria and facilitator rubric evidence.

---

## Core Functionality

- [x] User can create a ticket via the UI (title, description, priority; assignee optional)
- [x] User can view all tickets from the database on the list page
- [x] User can open a ticket detail view with fields and comments
- [x] User can update ticket fields (title, description, priority, assignee)
- [x] User can add comments to a ticket
- [x] Status changes only through valid transitions; invalid ones rejected by backend
- [x] Keyword search matches title and/or description
- [x] Status filter narrows the ticket list
- [x] Data remains available after server/database restart
- [x] Act as user selector sets `createdBy` / comment author from seeded users

---

## Status State Machine

- [x] `open` → `in_progress` succeeds
- [x] `open` → `cancelled` succeeds
- [x] `in_progress` → `resolved` succeeds
- [x] `in_progress` → `cancelled` succeeds
- [x] `resolved` → `closed` succeeds
- [x] Invalid transitions (e.g. `open` → `closed`, `closed` → `open`) return HTTP 422
- [x] Frontend shows only transitions returned by `GET /api/tickets/:id/transitions`
- [x] Terminal states show no transition buttons

---

## Validation

- [x] Create ticket without title → rejected (400)
- [x] Create ticket without description → rejected (400)
- [x] Invalid priority enum → rejected (400)
- [x] Invalid assignee user ID → rejected (400)
- [x] Empty comment → rejected (400)
- [x] Invalid status value on PATCH → rejected (400/422)

---

## Error Handling

- [x] API errors use consistent shape `{ "error": string, "code": string }`
- [x] UI shows meaningful messages for validation failures
- [x] UI shows clear message for invalid status transition (422)
- [x] UI shows empty states (no tickets, no search results)
- [x] UI shows loading states during fetches

---

## Testing

- [x] Integration tests: all **valid** transitions succeed
- [x] Integration tests: representative **invalid** transitions are rejected
- [x] Tests run via documented command in README
- [x] `test-results.md` records latest run output (36 tests, 2026-07-21)

---

## Documentation

- [x] `README.md` — clone, DDEV start, DB setup, run backend + frontend
- [x] `database/setup-notes.md` — schema + seed steps
- [x] `api-contract.md` — endpoints, payloads, error codes
- [x] `data-model.md` — entities and relationships
- [x] `tool-workflow.md` — AI usage across lifecycle
- [x] `ai-prompts/` — traceable prompt history with iterations
- [x] `reflection.md` — honest AI usage reflection
- [x] `pr-description.md` — structured PR summary
- [x] No secrets in repository (`.env.example` only)

---

## Security (Core baseline)

- [x] No API keys, passwords, or tokens committed
- [x] SQL via parameterized queries / Drupal DB API (no string concatenation)
- [x] User input escaped/sanitized on output in UI

---

## Explicitly Not Required (Stretch)

- [x] ~~Authentication / login~~
- [x] ~~User management UI~~
- [x] ~~Pagination~~
- [x] ~~Audit log entity~~
- [x] ~~Swagger / OpenAPI~~

_Note: Priority and assignee list filters were added as UI enhancements beyond Core minimum._
