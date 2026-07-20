# AI Prompts — Design

---

## Prompt 1 — API contract from entities

**Context:** `data-model.md` draft, participant Core features

**Prompt:**
```
Generate api-contract.md for Drupal REST JSON API.
Entities: ticket_user (seeded), ticket, comment.
Endpoints: list/create/get/patch ticket, patch status, get transitions, add comment, list users.
Status machine: open→in_progress|cancelled; in_progress→resolved|cancelled; resolved→closed.
Invalid transitions return 422 with code INVALID_TRANSITION.
Act as user: header X-Act-As-User on create ticket and create comment.
Include request/response examples and validation rules.
```

**Response summary:** Full endpoint spec with JSON examples.

**Accepted:** Endpoint list, error shape, 422 for transitions  
**Changed:** Split status update to separate PATCH /status endpoint (AI combined with field PATCH)  
**Rejected:** AI added `DELETE /tickets/{id}` — not in Core

---

## Prompt 2 — Database schema

**Prompt:**
```
Write MySQL schema.sql and seed-data.sql for data-model.md.
3 seeded users, 4 sample tickets covering open/in_progress/resolved/cancelled statuses.
Use InnoDB, FK constraints, indexes on status and updated_at.
```

**Response summary:** CREATE TABLE statements + INSERT seeds.

**Accepted:** Table structure, FK on delete cascade for comments  
**Changed:** role ENUM to agent/admin only (AI had 'customer' — not needed without auth)  
**Rejected:** AI added `deleted_at` soft delete column — not in Core spec

---

## Prompt 3 — UI flow (Core only)

**Context:** `@requirements-analysis.md`, `@api-contract.md`

**Prompt:**
```
Write ui-flow.md for React client. Routes: /, /tickets/new, /tickets/:id only.
No login, no admin pages. Act as user selector in header.
Document loading, empty, error states. StatusControl uses GET /transitions only.
```

**Response summary:** User flows and component tree without auth.

**Accepted:** Three routes, Act as user flow, error state table  
**Changed:** Simplified component tree (AI over-nested with admin folders)  
**Rejected:** AI re-added `/login` route "for future Stretch"

---

## Prompt 4 — Design notes architecture

**Prompt:**
```
Create design-notes.md with ASCII architecture diagram.
Emphasize: TicketStateMachine is single source of truth in PHP.
Document validation and error handling strategy across stack.
```

**Response summary:** Layer diagram, service responsibilities, error code table.

**Accepted:** Architecture diagram, FSM pseudocode  
**Changed:** Clarified ticket_user is separate from Drupal core users  
**Rejected:** None

---

_Add design prompts as API/schema iterates during implementation._
