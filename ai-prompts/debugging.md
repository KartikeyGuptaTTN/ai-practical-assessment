# AI Prompts — Debugging

Real debugging entries from implementation. No fabricated scenarios.

---

## Entry 1 — Controller `create()` name conflict

**Problem:** `ddev drush en ticket_manager` fatal: `Cannot redeclare TicketController::create()`.

**Prompt:**
```
PHP fatal when enabling ticket_manager:
Cannot redeclare TicketController::create()
Stack points to TicketController.php and ControllerBase::create(ContainerInterface).
What is the fix in Drupal 11?
```

**Response summary:** AI identified naming conflict between route handler `create()` and static factory `ControllerBase::create()`.

**What I tried:** Read stack trace; compared with Drupal `ControllerBase` pattern.

**Actual root cause:** HTTP method named `create()` shadows parent factory method.

**Fix:** Renamed to `createTicket()` and `addComment()`; updated `ticket_manager.routing.yml`.

**Validated by:** Module enables; `POST /api/tickets` returns 201.

---

## Entry 2 — Ticket list TypeError on user IDs

**Problem:** `GET /api/tickets` 500 — `userRef(): Argument #1 must be of type ?int, string given`.

**Prompt:**
```
GET /api/tickets returns 500:
TicketSerializer::userRef(): Argument #1 ($id) must be of type ?int, string given
assignee_id comes from PDO join. How should I fix without weakening types?
```

**Response summary:** Cast PDO string IDs to int before typed method calls.

**What I tried:** `curl` API; traced serializer join fields.

**Actual root cause:** MySQL PDO returns numeric columns as strings in associative fetch.

**Fix:** Added `toIntOrNull()` in `TicketSerializer.php`.

**Validated by:** `GET /api/tickets` returns JSON list.

---

## Entry 3 — DDEV port conflict

**Problem:** `ddev start` failed — port 32768 already allocated.

**Prompt:**
```
ddev start error: Bind for 127.0.0.1:32768 failed: port is already allocated
How do I fix without breaking other projects?
```

**Response summary:** Check stale containers; retry `ddev start`; note port 80 fallback to 33000.

**What I tried:** `docker ps`, `ss -tlnp`; found stale web container in `Created` state.

**Actual root cause:** Previous failed start left container holding port binding.

**Fix:** Re-ran `ddev start` after Docker recreated containers.

**Validated by:** Project reachable at `https://support-ticket-assessment.ddev.site`.

---

## Entry 4 — Timestamps off by +5:30 hours

**Problem:** New ticket shows 9:00 PM in Updated column when local time is 3:30 PM IST.

**Prompt:**
```
Created ticket shows 9PM in UI but current time is 15:31 IST.
MySQL stores 15:30:51, API returns ISO with Z. Where is the double offset?
```

**Response summary:** DB stores app-local naive datetime; serializer appended ` UTC` treating it as UTC; browser added +5:30 again.

**What I tried:** Compared `ddev mysql` values, API JSON, and browser `toLocaleString()` output.

**Actual root cause:** `strtotime($datetime . ' UTC')` in `TicketSerializer::formatDateTime()`.

**Fix:** Parse with `DateTimeImmutable` in `date_default_timezone_get()`, convert to UTC for API.

**Validated by:** `TicketSerializerTest` + manual UI check on Updated column.

---

_Keep this file honest — facilitators cross-check against git history._
