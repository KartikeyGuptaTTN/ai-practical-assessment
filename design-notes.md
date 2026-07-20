# Design Notes

**Project:** Support Ticket Management System (Core)  
**Date:** 2026-07-20

---

## Architecture Overview

```
┌─────────────────────────────────────────────────────────────┐
│  React (Vite + TypeScript)                                  │
│  Pages: List, Create, Detail                                │
│  ActAsUserSelect | Search | StatusFilter | StatusControl    │
└──────────────────────────┬──────────────────────────────────┘
                           │ HTTP/JSON (Axios)
┌──────────────────────────▼──────────────────────────────────┐
│  Drupal 11 — custom module: ticket_manager                  │
│  REST controllers → Form validation → Services                │
│    TicketService | CommentService | TicketStateMachine      │
└──────────────────────────┬──────────────────────────────────┘
                           │ Drupal Database API
┌──────────────────────────▼──────────────────────────────────┐
│  MySQL / MariaDB (DDEV)                                     │
│  ticket_user | ticket | ticket_comment                      │
└─────────────────────────────────────────────────────────────┘
```

**Boundary rule:** React handles presentation and client-side form checks only. Drupal owns persistence, validation, search, and the state machine.

---

## Frontend Design

- **Router:** React Router — three routes (list, create, detail)
- **Styling:** Tailwind CSS — minimal, readable table + form layout
- **State:** Local component state + `sessionStorage` for Act as user; no Redux
- **API layer:** Single `api.ts` module with typed functions per endpoint
- **Status UI:** `StatusControl` fetches `transitions` and renders buttons; never hardcodes transition map
- **Errors:** `ErrorBanner` for 422/500; inline errors for 400 field validation

---

## Backend Design

### Module: `ticket_manager`

| Component | Responsibility |
|-----------|----------------|
| `TicketStateMachine` | Transition map, `getAllowedTransitions()`, `assertTransition()` |
| `TicketRepository` | CRUD, search (`LIKE` on title/description), status filter |
| `CommentRepository` | Insert + list by ticket ID |
| `TicketController` / REST plugin | HTTP mapping, request DTOs, response serialization |
| `TicketValidator` | Required fields, enum checks, foreign key to seeded user |

### State Machine (single source of truth)

```php
// Pseudocode — lives ONLY in TicketStateMachine service
private const TRANSITIONS = [
  'open' => ['in_progress', 'cancelled'],
  'in_progress' => ['resolved', 'cancelled'],
  'resolved' => ['closed'],
  'closed' => [],
  'cancelled' => [],
];
```

`PATCH /api/tickets/{id}/status` calls `assertTransition($from, $to)` before update.

### Act as User (no auth)

- Header `X-Act-As-User: {id}` on create ticket and create comment
- Backend validates ID exists in `ticket_user` table
- No session cookies or JWT for Core

---

## Database Design

See `data-model.md` and `database/schema-or-migrations/schema.sql`.

- **`ticket_user`** — seeded app users (not Drupal core users table for ticket domain)
- **`ticket`** — main entity with FK to users for `created_by`, `assigned_to`
- **`ticket_comment`** — FK to ticket and author user

Indexes on `status`, `updated_at`, and full-text or `LIKE` columns for search performance at Core scale.

---

## Validation Strategy

| Layer | What is validated |
|-------|-------------------|
| React (client) | Required fields, non-empty comment, Act as user selected |
| Drupal (API) | All client checks + enums, FK existence, state machine, max lengths |
| Database | NOT NULL, FK constraints, ENUM or CHECK where applicable |

Client validation improves UX; **backend validation is authoritative**.

---

## Error Handling Strategy

| HTTP | Code example | When |
|------|--------------|------|
| 400 | `VALIDATION_ERROR` | Missing/invalid fields |
| 404 | `NOT_FOUND` | Ticket or user ID missing |
| 422 | `INVALID_TRANSITION` | State machine violation |
| 500 | `INTERNAL_ERROR` | Unexpected failure (logged server-side) |

Response body: `{ "error": "Human-readable message", "code": "INVALID_TRANSITION" }`

Frontend maps `code` to UI placement (field vs banner).

---

## Testing Strategy Link

- **Mandatory:** PHPUnit integration/functional tests for state machine (valid + invalid matrix)
- **Optional later:** React component tests for create → list flow
- Details: `test-strategy.md`

---

## Key Design Decisions

| Decision | Choice | Why |
|----------|--------|-----|
| No auth in Core | Act as user header | Matches participant spec; avoids Stretch scope |
| FSM in PHP service | Not in React or DB triggers | Testable, explicit, rubric-aligned backend judgment |
| Separate `ticket_user` table | Not Drupal User entity | Simpler Core scope; seeded-only users |
| DDEV + MySQL | Confirmed environment | Team standard; documented setup |

---

## Related Documents

`api-contract.md` · `data-model.md` · `ui-flow.md` · `test-strategy.md`
