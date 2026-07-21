## Issue 1 — Controller `create()` method name conflict

### Problem

Enabling `ticket_manager` caused PHP fatal error:
`Cannot redeclare TicketController::create()` — HTTP handler method conflicted with `ControllerBase::create(ContainerInterface)` factory.

### How I Investigated

- Ran `ddev drush en ticket_manager -y`
- Read stack trace pointing to `TicketController.php` line 57

### How AI Helped

N/A — identified from PHP fatal error message directly.

### What I Validated

- Renamed route handlers to `createTicket()` and `addComment()`
- Updated `ticket_manager.routing.yml`
- Module enabled successfully; API endpoints respond

### Final Fix

- `TicketController::createTicket()`
- `CommentController::addComment()`
- `ticket_manager.routing.yml` controller references updated

---

## Issue 2 — Ticket list API TypeError on user IDs

### Problem

`GET /api/tickets` returned 500: `TicketSerializer::userRef(): Argument #1 ($id) must be of type ?int, string given`.

### How I Investigated

- `curl http://localhost/api/tickets` inside DDEV
- Traced to MySQL returning `assignee_id` as string via PDO

### How AI Helped

Suggested casting DB values to int before passing to typed `userRef()` method.

### What I Validated

- Re-ran `GET /api/tickets` — returns JSON list
- Ticket detail and create still work

### Final Fix

- Added `toIntOrNull()` helper in `TicketSerializer.php`
- Cast `assignee_id` before `userRef()` call

---

## Issue 3 — DDEV port conflict on start

### Problem

`ddev start` failed: `Bind for 127.0.0.1:32768 failed: port is already allocated`.

### How I Investigated

- Checked `docker ps` and `ss -tlnp` for containers using the port
- Found stale `ddev-support-ticket-assessment-web` container in `Created` state

### How AI Helped

Suggested checking Docker port bindings and re-running `ddev start` after stale containers were cleared.

### What I Validated

- `ddev start` completed successfully on retry
- Web and db containers healthy; router reachable

### Final Fix

- Re-ran `ddev start` (Docker recreated web container with available ports)
- Documented port 80 fallback to 33000 when host port 80 is busy

---

## Issue 4 — Ticket timestamps off by +5:30 hours

### Problem

Newly created tickets showed ~9:00 PM in the UI when local time was ~3:30 PM IST.

### How I Investigated

- Compared MySQL `created_at` / `updated_at` values with API JSON and browser display
- `ddev mysql` showed `NOW()` in IST but serializer appended ` UTC` to naive datetimes

### How AI Helped

Traced the double-offset: DB stores app-local time, API tagged it as UTC, browser converted to local again.

### What I Validated

- `TicketSerializerTest` asserts `15:30:51` IST → `10:00:51+00:00` UTC
- `GET /api/tickets/{id}` returns corrected ISO timestamp
- UI **Updated** column matches local clock after refresh

### Final Fix

- `TicketSerializer::formatDateTime()` parses DB values in `date_default_timezone_get()` then converts to UTC ISO-8601
- Added `TicketSerializerTest` unit test
