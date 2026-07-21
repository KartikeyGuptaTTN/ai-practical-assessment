# Review Fixes

**Project:** Support Ticket Management System (Core)

Log changes applied after AI-assisted and self code review.

---

## Fix Log

| # | Review finding | Change | File(s) | Verified by |
|---|----------------|--------|---------|-------------|
| 1 | Controller `create()` name conflict | Renamed handlers to `createTicket()` / `addComment()` | `TicketController.php`, `CommentController.php`, `ticket_manager.routing.yml` | Module enables; API routes work |
| 2 | PDO string IDs break typed serializer | Added `toIntOrNull()` before `userRef()` | `TicketSerializer.php` | `GET /api/tickets` returns 200 |
| 3 | Timestamps +5:30h in UI | Parse DB datetime in app TZ, emit UTC ISO | `TicketSerializer.php` | `TicketSerializerTest` + manual UI check |
| 4 | Thin API integration coverage | Added kernel tests for filters, validation, 404s, transition matrix | `tests/src/Kernel/*` | 36 PHPUnit tests green |
| 5 | React must not own FSM | `StatusControl` loads allowed transitions from API | `StatusControl.tsx` | Code review + manual UI |

---

### Fix: Move status validation to TicketStateMachine

**Before:** Status PATCH could have compared strings inline in controller.

**After:** Controller delegates to `TicketService::updateStatus()` → `TicketStateMachine::assertTransition()`.

**Why:** Single source of truth; testable; matches design-notes.

**Verified by:** `TicketStateMachineTest` + `TicketStatusApiTest` invalid transition data provider

---

### Fix: Timezone-aware API timestamps

**Before:** `strtotime($datetime . ' UTC')` treated IST-stored MySQL values as UTC.

**After:** `DateTimeImmutable` with `date_default_timezone_get()`, then `setTimezone('UTC')`.

**Why:** API contract requires ISO-8601 UTC; frontend `toLocaleString()` must show correct local time.

**Verified by:** `TicketSerializerTest::testFormatsDateTimeFromAppTimezoneToUtc`

---

## Related Documents

`code-review-notes.md` · `debugging-notes.md`
