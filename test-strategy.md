# Test Strategy

**Project:** Support Ticket Management System (Core)  
**Date:** 2026-07-20

---

## Test Scope

| Area | In scope (Core) | Out of scope |
|------|-----------------|--------------|
| State machine | **Mandatory** integration tests | — |
| Ticket CRUD API | Covered in integration tests | — |
| Search / status filter | At least one integration test each | Exhaustive query combos |
| React UI | Optional component test for create→list | Full E2E suite |
| Auth / RBAC | N/A (no auth in Core) | — |
| Performance / load | N/A | Stretch |

---

## Unit Tests

**Target:** `TicketStateMachine` service (pure PHP, no DB)

| Test | Assertion |
|------|-----------|
| `open` allows `in_progress`, `cancelled` | `getAllowedTransitions('open')` |
| `closed` allows nothing | Empty array |
| `assertTransition('open', 'in_progress')` | Does not throw |
| `assertTransition('open', 'closed')` | Throws `InvalidTransitionException` |

**Tool:** PHPUnit  
**Location:** `tests/src/Unit/TicketStateMachineTest.php`

---

## Component Tests

**Target (if time permits):** React create ticket form

| Test | Assertion |
|------|-----------|
| Renders required fields | title, description, priority visible |
| Submit disabled / error when title empty | Client validation |
| Successful submit calls API mock | `POST /api/tickets` with payload |

**Tool:** Vitest + React Testing Library  
**Location:** `src/frontend/src/**/*.test.tsx`

**Priority:** Lower than API integration tests for Core rubric.

---

## API / Integration Tests

**Mandatory tier** — proves state machine rules per participant guide.

**Tool:** Drupal PHPUnit Kernel or Functional tests  
**Location:** `tests/src/Functional/` or `tests/src/Kernel/`

### State machine matrix (must pass)

| From | To | Expected |
|------|-----|----------|
| open | in_progress | 200 |
| open | cancelled | 200 |
| in_progress | resolved | 200 |
| in_progress | cancelled | 200 |
| resolved | closed | 200 |
| open | closed | **422** |
| open | resolved | **422** |
| closed | open | **422** |
| cancelled | in_progress | **422** |
| resolved | cancelled | **422** |

### Additional integration tests

| Test | Assertion |
|------|-----------|
| Create ticket missing title | 400 |
| Create ticket with invalid assignee | 400 |
| List tickets with `?status=open` | Only open tickets |
| List tickets with `?q=printer` | Matches title/description |
| Add comment empty message | 400 |
| GET transitions for closed ticket | `allowedTransitions: []` |

---

## Edge Case / Failure Tests

| Scenario | Test type |
|----------|-----------|
| PATCH status to same status | 422 or 400 (document chosen behaviour) |
| PATCH status on non-existent ticket | 404 |
| POST comment on non-existent ticket | 404 |
| Missing `X-Act-As-User` on create | 400 |
| Invalid `X-Act-As-User` id | 400 |

---

## Tests Not Covered (and why)

| Gap | Reason |
|-----|--------|
| Full browser E2E (Playwright) | Time; Core satisfied by API + manual UI check |
| Concurrent update race conditions | Edge case documented; optimistic locking out of Core scope |
| Load/performance testing | Not required for Core |
| Accessibility automated scans | Stretch (responsive/a11y polish) |
| Drupal core/contrib regression | Out of project scope |

---

## Running Tests

```bash
# From project root (DDEV running)
ddev exec "cd web/modules/custom/ticket_manager && ../../vendor/bin/phpunit"

# Frontend (when added)
cd src/frontend && npm test
```

Results recorded in `test-results.md` after each run.

---

## Success Criteria

- All state machine integration tests pass
- Invalid transitions explicitly assert 422 response body
- `test-results.md` shows green run before submission
- README documents exact test command

---

## Related Documents

`acceptance-criteria.md` · `api-contract.md` · `test-results.md`
