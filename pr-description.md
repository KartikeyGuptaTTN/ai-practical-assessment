# PR Description

**Branch:** `cursor/support-ticket-core`  
**Project:** Support Ticket Management System (Core)

---

## Summary

Implements the **Core** tier of the Support Ticket Management System: Drupal 11 REST API with enforced status state machine, MySQL persistence via DDEV, and a React (Vite + TypeScript) client. Seeded users with Act as user selector (no authentication UI).

---

## Features Implemented

- [x] Ticket CRUD (create, list, detail, update fields)
- [x] Status state machine with backend validation
- [x] Comments on tickets
- [x] Keyword search and status filter
- [x] Priority and assignee list filters (UI enhancement)
- [x] Act as user header for createdBy / comment author
- [x] Loading, empty, success, and error UI states
- [x] Light / dark / system theme toggle (UI enhancement)
- [x] Correct local timezone display for Updated timestamps

---

## Technical Changes

| Area | Changes |
|------|---------|
| **Backend** | Custom Drupal module `ticket_manager` — services, REST controllers, exception subscriber |
| **Frontend** | React (Vite + TS + Tailwind) — list, create, detail, filters, theme toggle |
| **Database** | `ticket_user`, `ticket`, `ticket_comment` tables + seeds |
| **Tests** | 36 PHPUnit tests (unit + kernel) for state machine, API, serializer |

---

## Database Changes

- New tables: `ticket_user`, `ticket`, `ticket_comment`
- Setup: `database/schema-or-migrations/schema.sql`, `database/seed-data/seed-data.sql`
- See `database/setup-notes.md`

---

## Testing Done

- [x] PHPUnit: 36 tests — valid transitions, invalid → 422, filters, validation, 404s
- [x] Unit: `TicketStateMachineTest`, `TicketSerializerTest` (timezone)
- [x] Kernel: `TicketStatusApiTest`, `TicketApiKernelTest`
- [x] Manual: create ticket → search → filter → invalid status → error banner
- [x] Frontend: `npm run build` passes
- [x] README setup verified on DDEV environment

Output: `test-results.md`

---

## AI Usage Summary

- Planning and API contract drafted with Cursor; state machine rules verified against participant guide
- Module scaffold, React UI, and test matrix AI-generated; FSM placement and timezone bugs corrected manually
- Full prompt history with accept/reject notes: `ai-prompts/`
- Documented mistakes: header clock misinterpretation, `create()` naming conflict, timezone double-offset

---

## Demo Notes

1. Ticket list with search, status, priority, and assignee filters
2. Detail page showing valid transition buttons from API only
3. Error state after invalid transition attempt (422 banner)
4. Theme toggle (light / dark / system) in header
5. Updated column shows correct local date/time with seconds

---

## Known Limitations

- No authentication (Core spec — seeded users only)
- No pagination (Stretch)
- No audit log entity (Stretch)
- Frontend Vitest component tests not added (lower priority per test-strategy)

---

## Future Improvements (Stretch — not in this PR)

- Authentication and role-based API authorization
- Pagination and sorting
- OpenAPI documentation
- CI workflow (PHPUnit + build on push)

---

## Related Documents

`acceptance-criteria.md` · `reflection.md` · `code-review-notes.md` · `test-results.md`
