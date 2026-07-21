# Code Review Notes

**Project:** Support Ticket Management System (Core)  
**Reviewer:** AI-assisted (Cursor) + self-review  
**Date:** 2026-07-21

---

## AI-Assisted Review Summary

Review performed against: Drupal coding standards, Core scope, state machine placement, validation at API boundary, no secrets in repo.

**Prompt used:** See `ai-prompts/code-review.md` — "Review ticket_manager module as senior Drupal developer"

---

## Findings

| # | Severity | Area | Finding | Action |
|---|----------|------|---------|--------|
| 1 | High | Architecture | `TicketStateMachine` correctly isolated in PHP service; React uses transitions API only | ✅ Verified — no client FSM |
| 2 | High | API | Error responses use `{ error, code }` via `ApiExceptionSubscriber` | ✅ Verified |
| 3 | Medium | API | MySQL naive datetimes were serialized as UTC (timezone bug) | ✅ Fixed — see `review-fixes.md` |
| 4 | Medium | API | PDO returns numeric IDs as strings; typed `userRef()` expected int | ✅ Fixed with `toIntOrNull()` |
| 5 | Medium | Drupal | `TicketController::create()` clashed with `ControllerBase::create()` | ✅ Renamed to `createTicket()` |
| 6 | Low | Frontend | Status transitions fetched from API; no hardcoded transition map | ✅ Verified in `StatusControl.tsx` |
| 7 | Low | Frontend | `X-Act-As-User` sent on create/comment only (per contract) | ✅ Verified |
| 8 | Low | Scope | No auth middleware or admin routes added | ✅ Verified |

---

## My Review Observations

1. **State machine location** — `TicketStateMachine` is the single source of truth; controllers delegate to `TicketService` → state machine.
2. **Act as user header** — `TicketValidator::assertActAsUser()` enforced on create ticket and add comment.
3. **SQL safety** — All queries use Drupal Database API with `condition()` / placeholders; search uses `escapeLike()`.
4. **Scope** — Core features only; priority/assignee filters and theme toggle are UI enhancements, not auth/admin creep.
5. **Tests** — 36 PHPUnit tests cover state machine matrix, API validation, filters, and serializer timezone behaviour.

---

## Changes Made After Review

See `review-fixes.md` for applied changes with before/after notes.

---

## Suggestions Rejected (and why)

| AI suggestion | Why rejected |
|---------------|--------------|
| Add JWT authentication | Stretch / out of Core scope |
| Put transition logic in React for "faster UX" | Violates backend-enforced FSM requirement |
| Use Drupal User entity for ticket users | Unnecessary complexity; seeded `ticket_user` table matches spec |
| Add pagination to ticket list | Stretch feature |
| Header live clock for "current time" | User wanted ticket **Updated** timestamps, not a clock widget |

---

## Related Documents

`ai-prompts/code-review.md` · `review-fixes.md` · `tool-workflow.md`
