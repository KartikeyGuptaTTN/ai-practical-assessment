# Spec — Support Ticket Management System (Core)

**Version:** 1.1 · **Status:** Implemented

---

## Problem

Internal support team needs to track tickets from creation through resolution with comments and search. Status must follow a strict lifecycle; invalid moves must be rejected by the server.

---

## Users

Seeded users in `ticket_user` table. No login. UI provides **Act as user** dropdown for `createdBy` and comment author.

---

## Functional Spec

### Tickets
- Create with title (required), description (required), priority (low/medium/high), optional assignee
- List all tickets; filter by status, priority, assignee; search title/description by keyword
- View detail with comments
- Update title, description, priority, assignee (not status via this endpoint)

### Status
- Change via `PATCH /tickets/{id}/status` only
- UI shows buttons from `GET /tickets/{id}/transitions`
- Terminal: `closed`, `cancelled`

### Comments
- Add message to ticket; append-only
- Author from `X-Act-As-User` header

### UI (enhancements)
- Light / dark / system theme
- Updated timestamps in local timezone with seconds

---

## Non-Functional

- MySQL persistence via DDEV
- Data survives restart
- No secrets in repo
- README enables setup from scratch
- 36 PHPUnit tests for FSM and API

---

## Acceptance

See `acceptance-criteria.md` — all Core checkboxes pass.

---

## Traceability

| Spec item | Implementation target |
|-----------|----------------------|
| FSM | `TicketStateMachine` service |
| REST | `ticket_manager` module controllers |
| UI | `src/frontend/` pages per `ui-flow.md` |
| DB | `database/schema-or-migrations/schema.sql` |
| Tests | `web/modules/custom/ticket_manager/tests/` |
