# AI Prompts — Documentation

---

## Prompt 1 — Repository artifact structure

**Prompt:**
```
I need all .md files for AI Capability Exercise participant guide repository structure.
Project: Support Ticket Core, Drupal 11 + React + MySQL DDEV, Cursor AI.
Core only, no Stretch. No auth — seeded users + Act as user.
Generate content aligned to facilitator rubric (100 pts).
Do not assume Supabase — use MySQL via DDEV.
```

**Response summary:** Generated full artifact set with rubric-aligned sections.

**Accepted:** File list, rubric self-check in final-ai-usage-summary  
**Changed:** Stripped auth/admin from ui-flow and requirements  
**Rejected:** Generic placeholder-only reflection — edited for specific project decisions

---

## Prompt 2 — README setup instructions

**Prompt:**
```
Write README.md quick start: ddev start, import schema.sql and seed-data.sql,
composer install, enable module, npm run dev for frontend.
Include test command for PHPUnit state machine tests.
No secrets in repo.
```

**Response summary:** README with commands and project structure table.

**Accepted:** Command sequence, link to setup-notes  
**Changed:** Updated for 36 PHPUnit tests and frontend build check (Phase 4)

---

## Prompt 3 — Acceptance criteria checklist

**Prompt:**
```
Convert participant Core acceptance criteria into acceptance-criteria.md checkbox format.
Add validation, error handling, testing, documentation sections.
Explicitly mark Stretch items as NOT required.
```

**Response summary:** Full checklist with strikethrough Stretch section.

**Accepted:** Entire structure  
**Rejected:** None

---

## Prompt 4 — Reflection and submission package (Phase 5)

**Prompt:**
```
Complete Phase 5 submission artifacts:
- Update reflection.md with honest implementation narrative
- Update final-ai-usage-summary.md with rubric evidence
- Update pr-description.md with all implemented features checked
- Complete ai-prompts/ with real iterations from implementation
- Update tool-specific/cursor-workflow/tasks.md to done state
```

**Response summary:** Filled pending placeholders with real prompts, fixes, test counts, and UI enhancements documented.

**Accepted:** Phase 5 artifact completion  
**Changed:** Documented priority/assignee filters and theme toggle as post-Core UI enhancements

---

_Add documentation prompts as artifacts are updated during implementation._
