# Acceptance Criteria (Cursor Workflow)

Mirror of root `acceptance-criteria.md` for spec-driven development in Cursor.

---

## Must Pass Before Submission

### Application
- [x] Create ticket via UI
- [x] List tickets from database
- [x] Ticket detail with comments
- [x] Update fields (not status on PATCH /tickets/{id})
- [x] Valid status transitions work
- [x] Invalid transitions → 422 + clear UI error
- [x] Keyword search works
- [x] Status filter works
- [x] Data persists after restart

### Tests
- [x] FSM integration tests pass (36 PHPUnit tests)
- [x] `test-results.md` has green output

### AI Evidence
- [x] `ai-prompts/` shows iteration, not single-shot
- [x] Documented AI mistakes + corrections (timezone, create(), header clock)
- [x] `tool-workflow.md` complete
- [x] `reflection.md` honest and specific

### Security
- [x] No secrets in git
- [x] Parameterized DB queries

---

## Explicitly Excluded

- [x] ~~Login / auth~~
- [x] ~~User admin UI~~
- [x] ~~Pagination~~
- [x] ~~Audit log~~

---

When implementing, ask: **"Does this checkbox map to Core participant guide?"** If not, skip.
