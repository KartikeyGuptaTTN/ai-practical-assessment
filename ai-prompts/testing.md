# AI Prompts — Testing

---

## Prompt 1 — State machine test matrix

**Context:** `test-strategy.md`, `TicketStateMachine` transition map

**Prompt:**
```
Generate PHPUnit integration tests for ticket status API.
Test all VALID transitions return 200.
Test INVALID transitions: open→closed, open→resolved, closed→open, cancelled→in_progress, resolved→cancelled — expect 422 and code INVALID_TRANSITION.
Use Drupal Kernel test with test DB schema.
```

**Response summary:** `TicketStatusApiTest` with data providers; later expanded in Phase 4 to full 5×5 matrix at API level.

**Accepted:** Data provider pattern for valid/invalid pairs  
**Changed:** Assert response JSON body contains `code` field, not only status code  
**Rejected:** AI skipped invalid transition tests ("edge cases optional") — Core requires them

---

## Prompt 2 — Unit test for state machine

**Prompt:**
```
Write TicketStateMachineTest.php unit tests (no DB).
Cover getAllowedTransitions for each status and assertTransition throws on invalid.
```

**Response summary:** 11 unit tests with valid/invalid data providers + terminal state checks.

**Accepted:** Pure PHP tests, no kernel bootstrap  
**Validated by:** `ticket_manager_unit` suite green

---

## Prompt 3 — Missing test identification (Phase 4)

**Prompt:**
```
Given test-strategy.md and acceptance-criteria.md, what tests are still missing for Core rubric?
Implement kernel tests for: status filter, search, create validation, comment validation, 404s, closed transitions.
Do not suggest Stretch tests.
```

**Response summary:** Created `TicketApiKernelTest` and `ApiKernelTestBase` with 13 integration tests; added `TicketSerializerTest` for timezone.

**Accepted:** Filter tests, validation 400s, 404s, transitions for closed ticket  
**Rejected:** Load testing, Playwright E2E (documented as out of scope in test-strategy.md)

---

## Prompt 4 — Phase 4 test run

**Prompt:**
```
Run all PHPUnit tests and update test-results.md with output.
```

**Response summary:** 36 tests, 74 assertions, all green (2026-07-21).

**Validated by:**
```bash
ddev exec "cd web/modules/custom/ticket_manager && ../../../../vendor/bin/phpunit -c phpunit.xml.dist"
```

---

_Updated after Phase 4 testing & hardening._
