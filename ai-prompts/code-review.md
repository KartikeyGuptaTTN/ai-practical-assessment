# AI Prompts — Code Review

---

## Prompt 1 — Full module review

**Prompt:**
```
Review the ticket_manager Drupal module as a senior Drupal developer.
Check:
1. State machine only in TicketStateMachine (not controllers/repos)
2. All DB queries use parameterized API
3. Validation at API boundary matches api-contract.md
4. No secrets, no auth code (Core scope)
5. Drupal coding standards

List findings by severity with file:line references.
```

**Response summary:** Confirmed FSM isolation, `ApiExceptionSubscriber` error mapping, validator at service boundary. Flagged PDO string-to-int casting and timezone serialization as medium issues.

**Findings applied:** See `code-review-notes.md`  
**Fixes:** See `review-fixes.md`

---

## Prompt 2 — React review

**Prompt:**
```
Review src/frontend for:
- No hardcoded status transitions
- Proper loading/empty/error states per ui-flow.md
- Act as user header sent on create/comment
- No admin or auth routes
List issues only, no rewrites unless critical.
```

**Response summary:** `StatusControl` correctly fetches transitions API. `ActAsUserContext` sends header on create/comment only. Loading/empty/error states present on list, detail, forms. No auth routes.

**Accepted:** Architecture compliant with `design-notes.md`  
**Changed:** Added dark mode `dark:` variants post-review (UI polish, not scope creep)

---

## Prompt 3 — Security pass

**Prompt:**
```
Security review for Core ticket API: SQL injection, XSS in React rendering,
missing input validation, sensitive data in logs.
Stack: Drupal 11 + React. No auth by design.
```

**Response summary:** DB API uses placeholders and `escapeLike()` for search. React renders ticket text as text nodes (no `dangerouslySetInnerHTML`). Validation on all mutating endpoints. No secrets in repo.

**Accepted:** No critical findings  
**Rejected:** Rate limiting and JWT suggestions (Stretch)

---

## Rejected AI Review Suggestions

| Suggestion | Reason |
|------------|--------|
| Add rate limiting | Stretch / not Core |
| Add JWT | Stretch |
| Put transition logic in React | Violates FSM requirement |
| Header live clock for timestamps | Wrong feature — user wanted Updated column fix |
| Sanitize with eval | Insecure — rejected immediately |

---

_Review prompts run after Phases 2–4 implementation; findings logged 2026-07-21._
