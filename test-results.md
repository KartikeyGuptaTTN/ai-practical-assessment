# Test Results

**Project:** Support Ticket Management System (Core)  
**Last updated:** 2026-07-21

---

## Commands

```bash
# All ticket_manager tests (unit + kernel API)
ddev exec "cd web/modules/custom/ticket_manager && ../../../../vendor/bin/phpunit -c phpunit.xml.dist"

# Unit tests only (state machine + serializer)
ddev exec "cd web/modules/custom/ticket_manager && ../../../../vendor/bin/phpunit -c phpunit.xml.dist --testsuite ticket_manager_unit"

# Kernel API integration tests
ddev exec "cd web/modules/custom/ticket_manager && ../../../../vendor/bin/phpunit -c phpunit.xml.dist --testsuite ticket_manager_kernel"

# Frontend production build check
cd src/frontend && npm run build
```

---

## Latest Run

**Date:** 2026-07-21  
**Environment:** DDEV (`support-ticket-assessment`)  
**Phase:** 4 — Testing & Hardening

### PHPUnit — All Tests

```
PHPUnit 11.5.56 by Sebastian Bergmann and contributors.

....................................                              36 / 36 (100%)

OK, but there were issues!
Tests: 36, Assertions: 74, PHPUnit Deprecations: 54.
```

### Coverage

| Area | Status | Notes |
|------|--------|-------|
| Valid transitions (5 paths) | ✅ Pass | Unit: `TicketStateMachineTest` |
| Invalid transitions (5 cases) | ✅ Pass | Unit + Kernel data provider |
| Valid API transitions (5 paths) | ✅ Pass | Kernel `TicketStatusApiTest` |
| Invalid API transitions (5 cases) | ✅ Pass | Kernel `TicketStatusApiTest` |
| Create validation (missing header/title/assignee) | ✅ Pass | Kernel `TicketApiKernelTest` |
| List filters (status, q, priority, assignee) | ✅ Pass | Kernel `TicketApiKernelTest` |
| Comment validation + 404 | ✅ Pass | Kernel `TicketApiKernelTest` |
| Transitions for closed ticket | ✅ Pass | Kernel `TicketApiKernelTest` |
| Status update 404 | ✅ Pass | Kernel `TicketApiKernelTest` |
| Timezone serialization IST → UTC | ✅ Pass | Unit `TicketSerializerTest` |
| Terminal states | ✅ Pass | Unit `TicketStateMachineTest` |
| Frontend production build | ✅ Pass | `npm run build` (Phase 4 smoke check) |

### Frontend Tests

Component tests (Vitest) not added — lower priority per `test-strategy.md`. UI verified manually in browser.

---

## Manual API Verification

```bash
ddev exec "curl -s http://localhost/api/users"
ddev exec "curl -s http://localhost/api/tickets"
ddev exec "curl -s 'http://localhost/api/tickets?status=open'"
ddev exec "curl -s 'http://localhost/api/tickets?q=printer'"
ddev exec "curl -s -X PATCH http://localhost/api/tickets/1/status -H 'Content-Type: application/json' -d '{\"status\":\"closed\"}'"
# Expected: {"error":"Cannot transition from open to closed","code":"INVALID_TRANSITION"}
```

---

## Related Documents

`test-strategy.md` · `acceptance-criteria.md` · `README.md`
