# AI Prompts — Implementation

Implementation prompt log with real iterations from Phases 2–4.

---

## Prompt 1 — Drupal module scaffold

**Prompt:**
```
Scaffold Drupal 11 custom module ticket_manager:
- ticket_manager.info.yml, ticket_manager.services.yml, ticket_manager.routing.yml
- Services: TicketStateMachine, TicketRepository, CommentRepository, TicketService
- REST-style controllers under src/Controller/
Follow Drupal coding standards. No auth. FSM in TicketStateMachine only.
Reference api-contract.md endpoints.
```

**Response summary:** Generated module skeleton with services, routing, and controller stubs.

**Accepted:** Service layer split, routing structure, `ApiExceptionSubscriber` pattern  
**Changed:** Renamed `create()` controller methods to `createTicket()` / `addComment()` after PHP fatal with `ControllerBase::create()`  
**Rejected:** AI initially named HTTP handler `create()` — conflicts with Drupal factory

---

## Prompt 2 — State machine service

**Prompt:**
```
Implement TicketStateMachine.php with:
- getAllowedTransitions(string $current): array
- assertTransition(string $from, string $to): void throws InvalidTransitionException
Transition map per api-contract.md. Pure PHP, unit testable.
```

**Response summary:** Service with transition map, labels, and `assertTransition()` guard.

**Accepted:** Full transition map matching participant guide  
**Changed:** None — unit tests confirmed behaviour  
**Rejected:** N/A

---

## Prompt 3 — React ticket list page

**Prompt:**
```
Implement TicketListPage.tsx per ui-flow.md:
- Fetch GET /api/tickets with q and status params
- 300ms debounced search
- Loading skeleton, empty state, error banner
- No client-side status transition logic
TypeScript, Tailwind, Axios.
```

**Response summary:** Implemented with SearchBar, StatusFilter, TicketTable, EmptyState components.

**Accepted:** Full list page structure, debounced search, filter wiring  
**Changed:** Used Vite proxy instead of hardcoded DDEV URL for local dev  
**Rejected:** N/A

---

## Prompt 4 — StatusControl from API transitions

**Prompt:**
```
Implement StatusControl.tsx — fetch GET /tickets/:id/transitions only.
Never hardcode transition map. Show 422 errors in ErrorBanner.
```

**Response summary:** StatusControl with transition buttons from API; invalid transition shows error banner.

**Accepted:** API-driven transitions only  
**Rejected:** Any client-side `ALLOWED_TRANSITIONS` map

---

## Prompt 5 — Priority and assignee filters

**Prompt:**
```
Add priority and assignee dropdown filters to the ticket list (All Priorities, All Assignees).
Wire to GET /api/tickets query params.
```

**Response summary:** Added `PriorityFilter`, `AssigneeFilter`, extended repository/service/controller for `priority` and `assignedTo` params.

**Accepted:** Frontend filters + backend query support  
**Changed:** Extended beyond original Core list filters (status only) as UI enhancement  
**Rejected:** Client-side-only filtering — kept server-side for consistency with search/status

---

## Prompt 6 — Dark / light / system theme toggle

**Prompt:**
```
Add dark/light/system theme toggle button in the header.
```

**Response summary:** `ThemeContext`, `ThemeToggle` segmented control, `dark:` Tailwind variants across components, flash-prevention script in `index.html`.

**Accepted:** Theme persistence in localStorage, system preference listener  
**Changed:** Used Tailwind v4 `@variant dark` class strategy  
**Rejected:** N/A

---

## Prompt 7 — Ticket timestamp display fix

**Prompt:**
```
Ticket Updated column shows wrong time (9 PM when local time is 3:30 PM IST).
Fix timezone handling — not a header live clock.
```

**Response summary:** AI first added header `CurrentDateTime` (wrong interpretation). User clarified they meant the **Updated** column.

**Accepted:** Removed header clock; fixed `TicketSerializer::formatDateTime()` to parse DB time in app TZ then emit UTC ISO  
**Changed:** Shared `formatDateTime()` util in frontend with seconds  
**Rejected:** Header live clock widget

---

## Prompt 8 — Phase 4 test expansion

**Prompt:**
```
Do phase 4 — expand PHPUnit tests, update debugging-notes, code-review-notes, test-results, README.
```

**Response summary:** Added `TicketApiKernelTest`, `ApiKernelTestBase`, expanded `TicketStatusApiTest` data providers; 36 tests green.

**Accepted:** Full test-strategy coverage for filters, validation, 404s, transition matrix  
**Changed:** Assignee filter test expects 3 tickets (seed data has 3 assigned to user 2)  
**Rejected:** N/A

---

_Log each implementation prompt with enough detail for facilitator cross-check._
