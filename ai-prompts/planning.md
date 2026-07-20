# AI Prompts — Planning

Prompt history for requirement analysis and implementation planning. Each entry: **Prompt → Response summary → Accepted / Changed / Rejected → Why**

---

## Prompt 1 — Core scope clarification

**Context:** `@Doc1_Participant_Guide`, existing `PROJECT_OVERVIEW.md`

**Prompt:**
```
I am building Project Option 1 (Support Ticket Management) for an AI capability exercise.
Stack: Drupal 11 backend, React frontend, MySQL via DDEV, Cursor as AI tool.
Core only — no Stretch features.

Read the participant guide Core requirements and compare to my PROJECT_OVERVIEW.md.
List what is OUT OF SCOPE (Stretch) that I should remove from docs.
Output: bullet list + suggested corrections.
```

**Response summary:** AI listed auth, user CRUD, pagination, audit log, Swagger, Docker CI as Stretch. Flagged that Core uses seeded users only.

**Accepted:** Stretch exclusion list; seeded-user pattern  
**Changed:** Renamed "Customer/Agent/Admin RBAC" to informational roles only  
**Rejected:** Suggestion to skip state machine tests ("unit tests enough") — Core mandates integration tests for FSM

---

## Prompt 2 — Requirements analysis draft

**Prompt:**
```
Draft requirements-analysis.md for Core Support Ticket System.
Include: understanding in my own words, FR table, NFR table, assumptions,
PO clarification questions, edge cases (invalid transitions, empty states, stale UI).
No authentication. State machine rules exactly as participant guide.
```

**Response summary:** Full markdown draft with FR-01–FR-11, state machine diagram, 10 edge cases.

**Accepted:** Edge case table structure, FR numbering  
**Changed:** Removed FR items for notifications and audit trail AI added  
**Rejected:** AI assumption that customers can transition their own tickets — Core has no role RBAC

---

## Prompt 3 — Implementation plan

**Prompt:**
```
Create implementation-plan.md with phases: DB → Drupal FSM service → REST → React → tests → docs.
Include AI usage plan, risks (AI putting FSM in React, scope creep, bulk commits), milestones.
Align to 8-12 hour Core effort.
```

**Response summary:** 5-phase plan with task table and risk matrix.

**Accepted:** Phase order, risk about FSM in React  
**Changed:** Moved documentation phase to parallel with coding (rubric weights artifacts heavily)  
**Rejected:** AI suggestion to implement auth in "Phase 2.5" as quick win

---

## Prompt 4 — Assumptions validation

**Prompt:**
```
Review my assumptions in requirements-analysis.md.
For each assumption, say if it is safe for Core or if I should ask the product owner.
Do not invent features.
```

**Response summary:** Validated append-only comments, debounced search, no reopen cancelled tickets.

**Accepted:** A1–A10 assumption table  
**Changed:** Added explicit max-length limits (AI suggested; documented in api-contract)  
**Rejected:** None

---

_Add new planning prompts incrementally as work continues._
