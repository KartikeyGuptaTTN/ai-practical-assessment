# Implementation Plan

**Project:** Support Ticket Management System (Core)  
**Date:** 2026-07-20

---

## Overview

Deliver Core features in vertical slices: database → Drupal services (state machine) → REST API → React UI → integration tests → lifecycle documentation. Stretch features are excluded.

**Estimated effort:** 8–12 focused hours on Core code; remaining time on artifacts, prompts, tests, reflection.

---

## Task Breakdown

### Phase 1 — Foundation (Day 1)

| # | Task | Output | AI usage |
|---|------|--------|----------|
| 1.1 | DDEV project init, Drupal 11 install | Running Drupal + MySQL | Setup prompts in `ai-prompts/planning.md` |
| 1.2 | Apply `database/schema-or-migrations/schema.sql` + `seed-data/seed-data.sql` | Seeded users, empty ticket tables | Schema review with AI |
| 1.3 | Custom module scaffold `ticket_manager` | Module info, routing, services.yml | Cursor generates scaffold; I verify structure |
| 1.4 | Entity/storage or custom tables for Ticket, Comment | `data-model.md` implemented | AI drafts; I align with Drupal patterns |

### Phase 2 — Backend Core (Day 2–3)

| # | Task | Output | AI usage |
|---|------|--------|----------|
| 2.1 | `TicketStateMachine` service | Valid transitions map, `canTransition()`, `transition()` | AI first draft; I correct invalid edge cases |
| 2.2 | `TicketService` — CRUD + search/filter | Repository queries | Iterative prompts with SQL review |
| 2.3 | `CommentService` — add/list | Comment persistence | Standard CRUD generation |
| 2.4 | REST resources/controllers | Endpoints per `api-contract.md` | AI generates resources; I wire validation |
| 2.5 | Request validation layer | 400/422 responses | Explicit prompt for error shapes |

### Phase 3 — Frontend Core (Day 3–4)

| # | Task | Output | AI usage |
|---|------|--------|----------|
| 3.1 | Vite + React + TS scaffold | `src/frontend/` | Cursor project template |
| 3.2 | API client (`services/api.ts`) | Typed Axios wrappers | Generated from `api-contract.md` |
| 3.3 | Ticket list + search + status filter | `TicketListPage` | Component prompts with loading/empty states |
| 3.4 | Create + detail + edit | Forms with validation | AI UI; I verify error handling |
| 3.5 | StatusControl from transitions API | No client-side FSM | Critical: reject AI putting logic in React |
| 3.6 | Act as user selector | Header component | Simple; minimal AI |

### Phase 4 — Testing & Hardening (Day 4–5)

| # | Task | Output | AI usage |
|---|------|--------|----------|
| 4.1 | Kernel/Functional tests for state machine | `tests/` PHPUnit | AI generates cases; I add invalid transition matrix |
| 4.2 | Manual + documented debugging | `debugging-notes.md` | Real issues only |
| 4.3 | AI-assisted code review | `code-review-notes.md`, `review-fixes.md` | Review prompts in `ai-prompts/code-review.md` |
| 4.4 | README verification — fresh clone run | Updated README | Self-test setup |

### Phase 5 — Submission Artifacts (Day 5–7)

| # | Task | Output |
|---|------|--------|
| 5.1 | Complete `ai-prompts/` with real iterations | Traceable history |
| 5.2 | `reflection.md`, `final-ai-usage-summary.md` | Ownership narrative |
| 5.3 | `pr-description.md`, `test-results.md` | Submission package |
| 5.4 | `tool-specific/cursor-workflow/` | Persistent context evidence |

---

## Milestones

| Milestone | Done when |
|-----------|-----------|
| M1 — DB ready | Schema + seeds apply; 3+ users queryable |
| M2 — API complete | All `api-contract.md` endpoints return correct JSON |
| M3 — State machine proven | Integration tests green |
| M4 — UI complete | Core flows work in browser |
| M5 — Submission ready | README works; all required `.md` files present |

---

## AI Usage Plan

| Lifecycle phase | How AI helps | How I validate |
|-----------------|--------------|----------------|
| Requirements | Break down Core vs Stretch, edge cases | Cross-check participant guide |
| Design | API contract, schema, component tree | Trace to requirements IDs |
| Implementation | Module scaffold, tests, React components | Run locally, PHPCS, PHPUnit |
| Testing | Test case matrix for transitions | Red/green on invalid transitions |
| Debugging | Explain stack traces, suggest fixes | Reproduce bug, verify fix commit |
| Review | Security, Drupal standards, FSM location | Apply/reject with notes |
| Documentation | Draft md files | Edit for accuracy and honesty |

---

## Risks

| Risk | Impact | Mitigation |
|------|--------|------------|
| AI puts state machine in React | High — fails Core intent | `cursor-rules` + review; transitions only from API |
| Scope creep (auth, admin) | Time lost on non-scored Stretch | Strict Core checklist in `acceptance-criteria.md` |
| DDEV/Drupal setup friction | Blocks all work | Document in `database/setup-notes.md` early |
| Shallow prompt history | Low rubric score on AI Workflow (25 pts) | Commit prompts incrementally with code |
| Bulk commit at end | Authenticity flag | Small commits per phase/task |

---

## Dependency Order

```
schema.sql → entities/services → REST → frontend → integration tests → docs
```

State machine service is the **critical path** — implement and test before UI status buttons.
