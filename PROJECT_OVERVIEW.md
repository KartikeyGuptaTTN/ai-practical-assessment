# Support Ticket Management System — Project Overview

## Purpose

A **Core-scoped** full-stack exercise: manage support tickets with create, list, detail, update, comments, keyword search, status filter, and a **server-enforced status state machine**. Built to demonstrate AI-assisted engineering across the lifecycle, not feature breadth.

## Scope (Core Only)

| In scope | Out of scope (Stretch / not required) |
|----------|--------------------------------------|
| Ticket CRUD, comments, search, status filter | Authentication, login/logout, JWT |
| Status state machine (backend-enforced) | User CRUD, role management UI |
| Seeded users + Act as user selector | Pagination, priority/assignee filters |
| Backend validation + meaningful UI errors | Audit log, Swagger, Docker CI |
| Integration tests for state machine | Notifications, reporting dashboards |

## Technology Stack

| Layer | Choice |
|-------|--------|
| Backend | Drupal 11, PHP 8.3+, custom modules, REST API |
| Frontend | React (Vite), TypeScript, Tailwind CSS, Axios |
| Database | MySQL / MariaDB via DDEV |
| AI tool | Cursor |

## Architecture (High Level)

```
React UI  →  Drupal REST API  →  Service layer (state machine, validation)
                                        ↓
                                 MySQL (tickets, comments, seeded users)
```

Business rules (valid status transitions, field validation) live **only** in Drupal services. The React client renders API responses and never computes workflow rules locally.

## Success Criteria

Aligned with participant Core acceptance criteria and facilitator rubric:

- All Core features work end-to-end from README setup
- Invalid status transitions rejected by backend; UI shows clear errors
- Data persists across restarts
- State-machine integration tests pass
- Lifecycle artifacts (prompts, design, reflection) show thoughtful AI use

## Related Documents

`requirements-analysis.md` · `acceptance-criteria.md` · `design-notes.md` · `api-contract.md` · `data-model.md` · `ui-flow.md` · `test-strategy.md`
