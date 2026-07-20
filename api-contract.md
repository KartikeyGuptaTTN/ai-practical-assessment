# API Contract

**Project:** Support Ticket Management System (Core)  
**Base URL:** `https://<ddev-host>/api` (see README)  
**Format:** JSON  
**Date:** 2026-07-20

---

## Conventions

- Request/response bodies are JSON
- Timestamps: ISO 8601 UTC strings (e.g. `2026-07-20T10:30:00Z`)
- Errors: `{ "error": string, "code": string }`
- **Act as user:** Header `X-Act-As-User: <ticket_user.id>` required on create ticket and create comment

### Enums

- **priority:** `low` | `medium` | `high`
- **status:** `open` | `in_progress` | `resolved` | `closed` | `cancelled`

---

## Endpoints

### List seeded users

| | |
|---|---|
| **Method** | `GET` |
| **Path** | `/users` |
| **Purpose** | Populate Act as user dropdown |

**Response 200:**
```json
{
  "data": [
    { "id": 1, "name": "Alex Agent", "email": "alex@example.com", "role": "agent" }
  ]
}
```

---

### List tickets

| | |
|---|---|
| **Method** | `GET` |
| **Path** | `/tickets` |
| **Purpose** | List with optional search and status filter |

**Query parameters:**

| Param | Type | Description |
|-------|------|-------------|
| `q` | string | Keyword search (title, description) — case-insensitive |
| `status` | string | Filter by status enum |

**Response 200:**
```json
{
  "data": [
    {
      "id": 1,
      "title": "Cannot login",
      "description": "User reports 500 on login page",
      "priority": "high",
      "status": "open",
      "assignedTo": { "id": 2, "name": "Sam Agent" },
      "createdBy": { "id": 1, "name": "Alex Agent" },
      "createdAt": "2026-07-20T08:00:00Z",
      "updatedAt": "2026-07-20T08:00:00Z"
    }
  ]
}
```

---

### Create ticket

| | |
|---|---|
| **Method** | `POST` |
| **Path** | `/tickets` |
| **Headers** | `X-Act-As-User: <id>` |

**Request:**
```json
{
  "title": "Printer not working",
  "description": "Floor 3 printer offline since morning",
  "priority": "medium",
  "assignedTo": 2
}
```

**Response 201:** Single ticket object (same shape as list item)

**Validation rules:**

| Field | Rule |
|-------|------|
| title | Required, 1–255 chars |
| description | Required, 1–5000 chars |
| priority | Required, valid enum |
| assignedTo | Optional, must exist in ticket_user |

**Error 400:** `{ "error": "Title is required", "code": "VALIDATION_ERROR" }`

---

### Get ticket

| | |
|---|---|
| **Method** | `GET` |
| **Path** | `/tickets/{id}` |

**Response 200:** Ticket object including nested `comments` array

```json
{
  "id": 1,
  "title": "...",
  "comments": [
    {
      "id": 10,
      "message": "Investigating",
      "createdBy": { "id": 2, "name": "Sam Agent" },
      "createdAt": "2026-07-20T09:00:00Z"
    }
  ]
}
```

**Error 404:** `{ "error": "Ticket not found", "code": "NOT_FOUND" }`

---

### Update ticket fields

| | |
|---|---|
| **Method** | `PATCH` |
| **Path** | `/tickets/{id}` |

**Request (partial):**
```json
{
  "title": "Updated title",
  "priority": "high",
  "assignedTo": 1
}
```

**Response 200:** Updated ticket object

**Note:** Does **not** change `status` — use status endpoint.

---

### Get allowed status transitions

| | |
|---|---|
| **Method** | `GET` |
| **Path** | `/tickets/{id}/transitions` |

**Response 200:**
```json
{
  "currentStatus": "open",
  "allowedTransitions": [
    { "status": "in_progress", "label": "Start progress" },
    { "status": "cancelled", "label": "Cancel" }
  ]
}
```

---

### Change ticket status

| | |
|---|---|
| **Method** | `PATCH` |
| **Path** | `/tickets/{id}/status` |

**Request:**
```json
{ "status": "in_progress" }
```

**Response 200:** Updated ticket object

**Error 422 (invalid transition):**
```json
{
  "error": "Cannot transition from open to closed",
  "code": "INVALID_TRANSITION"
}
```

---

### Add comment

| | |
|---|---|
| **Method** | `POST` |
| **Path** | `/tickets/{id}/comments` |
| **Headers** | `X-Act-As-User: <id>` |

**Request:**
```json
{ "message": "Escalated to network team" }
```

**Response 201:** Comment object

**Validation:** message required, 1–2000 chars

---

## Error Responses Summary

| Status | Code | When |
|--------|------|------|
| 400 | `VALIDATION_ERROR` | Invalid/missing input |
| 404 | `NOT_FOUND` | Ticket or user not found |
| 422 | `INVALID_TRANSITION` | State machine violation |
| 500 | `INTERNAL_ERROR` | Server error |

---

## Related Documents

`design-notes.md` · `data-model.md` · `ui-flow.md` · `test-strategy.md`
