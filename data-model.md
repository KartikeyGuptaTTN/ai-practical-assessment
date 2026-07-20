# Data Model

**Project:** Support Ticket Management System (Core)  
**Database:** MySQL / MariaDB (DDEV)  
**Date:** 2026-07-20

---

## Entity Relationship

```
ticket_user (seeded)
    │
    ├──< ticket.created_by
    ├──< ticket.assigned_to
    └──< ticket_comment.created_by

ticket
    └──< ticket_comment.ticket_id
```

---

## Entities

### `ticket_user` (seeded only — no management UI)

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| `id` | INT UNSIGNED | PK, AUTO_INCREMENT | |
| `name` | VARCHAR(100) | NOT NULL | Display name |
| `email` | VARCHAR(255) | NOT NULL, UNIQUE | |
| `role` | ENUM('agent','admin') | NOT NULL | Informational in Core (no RBAC) |
| `created_at` | DATETIME | NOT NULL, DEFAULT CURRENT_TIMESTAMP | |

### `ticket`

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| `id` | INT UNSIGNED | PK, AUTO_INCREMENT | |
| `title` | VARCHAR(255) | NOT NULL | |
| `description` | TEXT | NOT NULL | |
| `priority` | ENUM('low','medium','high') | NOT NULL, DEFAULT 'medium' | |
| `status` | ENUM('open','in_progress','resolved','closed','cancelled') | NOT NULL, DEFAULT 'open' | |
| `assigned_to` | INT UNSIGNED | NULL, FK → ticket_user.id | Optional assignee |
| `created_by` | INT UNSIGNED | NOT NULL, FK → ticket_user.id | From Act as user |
| `created_at` | DATETIME | NOT NULL, DEFAULT CURRENT_TIMESTAMP | |
| `updated_at` | DATETIME | NOT NULL, ON UPDATE CURRENT_TIMESTAMP | |

**Indexes:** `idx_ticket_status`, `idx_ticket_updated_at`, `idx_ticket_assigned_to`

### `ticket_comment`

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| `id` | INT UNSIGNED | PK, AUTO_INCREMENT | |
| `ticket_id` | INT UNSIGNED | NOT NULL, FK → ticket.id ON DELETE CASCADE | |
| `message` | TEXT | NOT NULL | |
| `created_by` | INT UNSIGNED | NOT NULL, FK → ticket_user.id | From Act as user |
| `created_at` | DATETIME | NOT NULL, DEFAULT CURRENT_TIMESTAMP | |

**Indexes:** `idx_comment_ticket_id`

---

## Status State Machine

| Current status | Allowed next statuses |
|----------------|----------------------|
| `open` | `in_progress`, `cancelled` |
| `in_progress` | `resolved`, `cancelled` |
| `resolved` | `closed` |
| `closed` | _(none — terminal)_ |
| `cancelled` | _(none — terminal)_ |

Enforced in `TicketStateMachine` service, not in DB CHECK constraints (easier to test and return 422 messages).

---

## Seed Data Summary

See `database/seed-data/seed-data.sql`:

| ID | Name | Email | Role |
|----|------|-------|------|
| 1 | Alex Agent | alex@example.com | agent |
| 2 | Sam Agent | sam@example.com | agent |
| 3 | Admin User | admin@example.com | admin |

Sample tickets and comments seeded for demo/search testing.

---

## Drupal Mapping

- Custom module uses Drupal Database API (`->insert()`, `->select()`, etc.) against tables above
- Alternatively: Content entities with custom storage — tables remain as defined
- No dependency on Drupal core `users` table for ticket domain logic in Core

---

## Migration / Setup

1. Run `database/schema-or-migrations/schema.sql` to create tables
2. Run `database/seed-data/seed-data.sql` to insert users and sample data
3. Steps documented in `database/setup-notes.md`

---

## Related Documents

`database/schema-or-migrations/schema.sql` · `database/seed-data/seed-data.sql` · `api-contract.md` · `design-notes.md`
