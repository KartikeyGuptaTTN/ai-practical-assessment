# Requirement Analysis

**Version:** 2.0 · **Date:** 2026-07-20 · **Status:** Core-aligned

---

## Selected Project Option

**Support Ticket Management System (Backend-Heavy — Core)**

Drupal 11 REST backend + lightweight React client. MySQL/MariaDB via DDEV. Focus: enforced status state machine, backend validation, and integration tests proving workflow rules.

---

## My Understanding (in my own words)

Internal support staff need a small app to track tickets from creation through resolution. A ticket has a title, description, priority, assignee, and status. Users add comments as work progresses. Staff must find tickets via keyword search and filter by status.

The hardest Core requirement is the **status state machine**: only specific transitions are legal, the backend must reject invalid ones, and the frontend must surface those errors clearly. Users are **seeded in the database** — there is no login or user-management UI. The React app lets the operator pick which seeded user they are acting as (`createdBy`, comment author, assignee).

Authentication, audit logs, pagination, and advanced filters are **Stretch** and intentionally excluded to keep effort on lifecycle artifacts and Core quality.

---

## Functional Requirements

| ID | Requirement |
|----|-------------|
| FR-01 | Create a ticket with title, description, priority; optional assignee from seeded users |
| FR-02 | List all tickets from the database |
| FR-03 | View ticket detail (fields + comments) |
| FR-04 | Update ticket fields: title, description, priority, assignee |
| FR-05 | Change status only through valid transitions (see state machine) |
| FR-06 | Add comments to a ticket |
| FR-07 | Keyword search (title and description) |
| FR-08 | Filter tickets by status |
| FR-09 | Select active seeded user (Act as user) for create/comment actions |
| FR-10 | Backend rejects invalid input with descriptive errors |
| FR-11 | Frontend shows loading, empty, success, and error states |

### Status State Machine (signature Core requirement)

```
Open         → In Progress | Cancelled
In Progress  → Resolved    | Cancelled
Resolved     → Closed
Closed       → (terminal)
Cancelled    → (terminal)
```

Invalid transitions return HTTP **422** with a clear message. The UI re-fetches allowed transitions after any status change.

---

## Non-Functional Requirements

| ID | Requirement |
|----|-------------|
| NFR-01 | Data persists in MySQL and survives server restart |
| NFR-02 | No secrets committed to the repository |
| NFR-03 | Input validated at the API boundary before business logic |
| NFR-04 | Consistent API error shape: `{ "error": string, "code": string }` |
| NFR-05 | PHP follows Drupal coding standards; frontend is TypeScript |
| NFR-06 | Business logic in injectable Drupal service classes |
| NFR-07 | README + `database/setup-notes.md` enable unaided local setup |
| NFR-08 | Mandatory test tier: integration tests for state-machine rules |

---

## Assumptions

| ID | Assumption | Rationale |
|----|------------|-----------|
| A1 | No authentication UI; seeded users + Act as user dropdown | Core spec: "User (seeded only)"; auth is Stretch |
| A2 | `createdBy` on create comes from the selected Act as user | No session; explicit operator choice |
| A3 | All seeded users can perform all Core actions | No RBAC in Core |
| A4 | Keyword search is case-insensitive on title + description | Standard expectation; not specified |
| A5 | Comments are append-only (no edit/delete) | Not in Core spec; simplest safe default |
| A6 | Priority values: `low`, `medium`, `high` | Reasonable enum; documented in API contract |
| A7 | Status values match state machine labels exactly | Avoids mapping ambiguity in tests |
| A8 | Timestamps stored UTC, displayed in browser local time | Common full-stack practice |
| A9 | Single DDEV project hosts Drupal + MySQL | Confirmed dev environment choice |
| A10 | Drupal custom entities/tables for Ticket and Comment | Code-first, testable services |

---

## Clarifications (Questions for a Product Owner)

1. Should **reassign** and **status change** be separate API calls? _(Assumed: yes — PATCH fields vs PATCH status.)_
2. Can comments be edited or deleted, or append-only? _(Assumed: append-only.)_
3. Should search run on every keystroke (debounced) or on submit? _(Assumed: 300ms debounce.)_
4. When a ticket is **Cancelled**, can it ever be reopened? _(Assumed: no — terminal state.)_
5. Is there a maximum length for title/description/comment? _(Assumed: title 255, description 5000, comment 2000 — enforced in backend.)_
6. Should the list sort by `updatedAt` descending by default? _(Assumed: yes.)_

---

## Edge Cases

| Scenario | Expected handling |
|----------|-------------------|
| Invalid status transition (e.g. Open → Closed) | Backend 422; UI error banner; transition buttons from API unchanged |
| Stale UI after concurrent edit | Status PATCH fails → re-fetch ticket + transitions |
| Empty ticket list | Empty state: "No tickets yet" with link to create |
| Search with no matches | Empty state: "No tickets match your search" |
| Missing required fields on create | Backend 400; inline field errors in form |
| Empty comment submission | Client-side block + backend 400 if bypassed |
| Terminal status (Closed, Cancelled) | No transition buttons; message "No further transitions" |
| Single-character search query | Still runs; may return many matches — acceptable for Core |
| Assignee set to non-existent user ID | Backend 400 validation error |
| Act as user not selected on create | Client prompts to select user before submit |

---

## Out of Scope (Stretch — not implemented)

- Authentication, protected routes, API authorization
- User CRUD and role management UI
- Filter by priority/assignee, sorting, pagination
- ActivityLog / audit history entity
- API documentation (Swagger/OpenAPI)
- Docker/CI beyond DDEV defaults
- Notifications, reporting, escalation workflows

---

## Traceability

| Requirement area | Primary artifacts |
|------------------|-------------------|
| State machine | `data-model.md`, `api-contract.md`, `test-strategy.md` |
| UI behaviour | `ui-flow.md`, `acceptance-criteria.md` |
| Database | `database/schema-or-migrations/schema.sql`, `database/seed-data/seed-data.sql` |
| Implementation order | `implementation-plan.md` |
