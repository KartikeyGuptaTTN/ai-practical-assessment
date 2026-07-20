# UI Flow

**Version:** 2.0 · **Date:** 2026-07-20  
**Stack:** React (Vite), TypeScript, Tailwind CSS, Axios, React Router  
**Scope:** Core only — no authentication, no admin pages

The frontend is a thin REST client for Drupal 11. All workflow rules are server-side; the UI renders API responses only.

---

## Global: Act as User

There is **no login**. A header control **Act as user** lists seeded users from `GET /api/users`.

```
App load → fetch seeded users → default to first user (or last selected from sessionStorage)
User changes selection → store in sessionStorage → used as createdBy on create and comment author
```

All create/comment requests send `X-Act-As-User: <userId>` (or equivalent body field — see `api-contract.md`).

---

## Pages

| Route | Page | Description |
|-------|------|-------------|
| `/` | Ticket list | Search, status filter, table, link to create |
| `/tickets/new` | Create ticket | Form with validation |
| `/tickets/:id` | Ticket detail | Fields, edit, status transitions, comments |

---

## User Flows

### 1. View and Search Tickets

```
/ loads → GET /api/tickets (loading skeleton)
  → Table: title, status, priority, assignee, updatedAt
  → Type in search (300ms debounce) → GET /api/tickets?q=...&status=...
  → Select status filter → same endpoint with status param
  → Click row → /tickets/:id
  → Empty list → EmptyState "No tickets yet" + "Create ticket" CTA
  → No search results → "No tickets match your search"
```

### 2. Create a Ticket

```
Click "New ticket" → /tickets/new
  → Fields: title*, description*, priority (default medium), assignee (dropdown, optional)
  → Act as user must be set (header) — createdBy from selection
  → Submit → client validation → POST /api/tickets
  → Success → redirect to / with new ticket visible
  → 400 → inline field errors from API
```

### 3. View and Edit Ticket

```
/tickets/:id → GET /api/tickets/:id + comments
  → Display all fields and comment thread (oldest first)
  → "Edit" toggles inline form for title, description, priority, assignee
  → Save → PATCH /api/tickets/:id → refresh view
  → 400/422 → ErrorBanner with API message
```

### 4. Change Status (Core signature flow)

```
Detail page → GET /api/tickets/:id/transitions
  → Render one button per allowed transition (e.g. "Start progress", "Cancel")
  → Click → PATCH /api/tickets/:id/status { "status": "in_progress" }
  → Success → refresh ticket + transitions
  → 422 invalid transition → ErrorBanner "Cannot move from Open to Closed"
  → Terminal (closed/cancelled) → no buttons, text "No further transitions"
```

### 5. Add Comment

```
Detail page → comment textarea + "Post comment"
  → Empty → inline "Comment cannot be empty"
  → POST /api/tickets/:id/comments { message, createdBy from Act as user }
  → Success → append to list, clear textarea
```

---

## Component Structure

```
src/frontend/
├── main.tsx
├── App.tsx
├── layouts/AppLayout.tsx          # Header + ActAsUserSelect + outlet
├── pages/
│   ├── TicketListPage.tsx
│   ├── CreateTicketPage.tsx
│   └── TicketDetailPage.tsx
├── components/
│   ├── layout/ActAsUserSelect.tsx
│   ├── tickets/
│   │   ├── TicketTable.tsx
│   │   ├── SearchBar.tsx
│   │   ├── StatusFilter.tsx
│   │   ├── TicketForm.tsx
│   │   ├── StatusControl.tsx
│   │   ├── CommentSection.tsx
│   │   └── TicketFields.tsx
│   └── common/
│       ├── ErrorBanner.tsx
│       ├── EmptyState.tsx
│       └── LoadingSkeleton.tsx
├── services/api.ts
├── hooks/useDebounce.ts
└── types/ticket.ts
```

---

## Loading & Error States (Core requirement)

| State | UI behaviour |
|-------|----------------|
| Initial load | Table skeleton |
| Fetch in progress (search/filter) | Skeleton or subtle loading indicator |
| Success with data | Populated table / detail |
| Empty list | Contextual empty state + CTA |
| API 400 | Field-level or banner validation message |
| API 422 | Banner near status action (invalid transition) |
| API 500 / network | Generic error + optional retry |

---

## API Integration Summary

See `api-contract.md` for full payloads. The UI **never** computes valid transitions locally.

---

## Out of Scope (UI)

- `/login`, session management, protected routes
- Admin user/role management pages
- Priority/assignee filters, pagination, audit timeline
- Kanban, drag-and-drop, notifications

---

## Related Documents

`api-contract.md` · `design-notes.md` · `acceptance-criteria.md`
