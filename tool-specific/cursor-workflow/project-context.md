# Project Context (Cursor)

**Project:** Support Ticket Management System  
**Option:** Backend-Heavy — **Core** (+ minor UI enhancements)  
**Author:** Kartikey Gupta  
**Status:** Implementation complete (2026-07-21)

---

## Stack

| Layer | Technology |
|-------|------------|
| Backend | Drupal 11, PHP 8.3+, custom module `ticket_manager` |
| API | JSON REST (custom controllers) |
| Frontend | React 19, Vite, TypeScript, Tailwind CSS v4, Axios |
| Database | MySQL / MariaDB via **DDEV** |
| Dev env | DDEV (Docker) |
| AI tool | Cursor |

**Not used:** Supabase, Node.js backend, authentication (Core)

---

## Core Scope (Mandatory) — Implemented

### Entities
- `ticket_user` — seeded only (id, name, email, role)
- `ticket` — id, title, description, priority, status, assignedTo, createdBy, timestamps
- `ticket_comment` — id, ticketId, message, createdBy, createdAt

### Features
- CRUD tickets, comments, keyword search, status filter
- Status state machine — **backend enforced**
- Act as user selector (no login)
- 36 PHPUnit integration + unit tests for state machine and API

### State Machine
```
open         → in_progress | cancelled
in_progress  → resolved    | cancelled
resolved     → closed
```

Invalid transitions → HTTP **422**, code `INVALID_TRANSITION`

---

## UI Enhancements (Post-Core, implemented)

- Priority and assignee list filters (server-side query params)
- Light / dark / system theme toggle
- Local timezone display for Updated timestamps (serializer fix)

---

## Out of Scope (Do NOT implement unless asked)

- Authentication, JWT, sessions, protected routes
- User CRUD / role management UI
- Pagination, audit log entity
- Swagger, Docker CI, notifications, reporting

---

## Architecture Rules

1. **TicketStateMachine** service is the **only** place transition rules live
2. React calls `GET /tickets/:id/transitions` — never hardcode transitions
3. Validate all input at Drupal API boundary
4. Error shape: `{ "error": string, "code": string }`
5. `X-Act-As-User` header on create ticket + create comment
6. Use Drupal Database API — no raw SQL string concatenation
7. MySQL datetimes stored in app TZ — serialize to UTC ISO for API

---

## Key Reference Files

- `requirements-analysis.md` — FR, assumptions, edge cases
- `api-contract.md` — endpoints (source of truth)
- `data-model.md` — schema
- `ui-flow.md` — React pages and states
- `test-strategy.md` — mandatory FSM integration tests
- `test-results.md` — latest green run (36 tests)
- `acceptance-criteria.md` — definition of done

---

## Assessment Goals

Maximize facilitator rubric score by making AI usage **visible**:
- Incremental commits (not one bulk dump)
- Real prompt history in `ai-prompts/` (7 phase files)
- Document AI mistakes and corrections (`debugging-notes.md`, `reflection.md`)
- Honest reflection — claims backed by repo evidence
