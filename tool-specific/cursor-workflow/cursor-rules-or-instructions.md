# Cursor Rules & Instructions

Use these instructions when prompting Cursor for this project. Add to `.cursor/rules` or reference via `@tool-specific/cursor-workflow/cursor-rules-or-instructions.md`.

---

## Project Identity

You are helping build the **Support Ticket Management System (Core)** for an AI capability assessment.
Stack: **Drupal 11 + React + MySQL (DDEV)**. Tool: **Cursor**.

---

## Hard Constraints

1. **Core only** — no authentication, no user management UI, no pagination, no audit log
2. **State machine in PHP only** — `TicketStateMachine` service; never in React or SQL triggers
3. **API contract is source of truth** — follow `api-contract.md` exactly
4. **Seeded users** — `X-Act-As-User` header; no login pages
5. **No secrets** — never output real passwords or API keys; use `.env.example`
6. **Drupal standards** — PHPCS-compatible PHP, dependency injection, services in `.services.yml`

---

## Code Generation Rules

### Drupal
- Custom module name: `ticket_manager`
- Business logic in services, not controllers
- Controllers: parse request → call service → return JsonResponse
- Use `InvalidTransitionException` → map to 422 in exception handler or controller
- Database: Drupal Database API with `:placeholders`

### React
- TypeScript strict mode
- Tailwind for styling — simple table/form layout
- `StatusControl`: fetch transitions from API only
- Show loading skeleton, empty state, error banner per `ui-flow.md`
- No admin routes, no `/login`

### Tests
- PHPUnit for state machine — mandatory integration tests
- Test invalid transitions assert status 422 AND `code: INVALID_TRANSITION`
- Do not skip "negative" test cases

---

## Prompting Conventions

When I @ reference files, treat them as authoritative over your defaults.

Before generating code, confirm:
- Which Core requirement ID (FR-xx) is being implemented
- Which endpoint from `api-contract.md`

After generating code, suggest:
- Manual test step
- PHPUnit test to add

---

## Anti-Patterns (Reject / Fix Immediately)

| Anti-pattern | Why |
|--------------|-----|
| `ALLOWED_TRANSITIONS` in `.tsx` files | Violates backend FSM rule |
| JWT / session auth | Stretch — not requested |
| `DELETE` endpoints | Not in Core spec |
| Raw SQL `"SELECT ... " . $var` | SQL injection risk |
| Bulk-generated docs at end only | Fails rubric git-history check |
| Fabricated debugging stories | Facilitator cross-checks commits |

---

## File Ownership

| Concern | Primary file |
|---------|--------------|
| Requirements | `requirements-analysis.md` |
| API | `api-contract.md` |
| Schema | `database/schema-or-migrations/schema.sql`, `data-model.md` |
| UI behaviour | `ui-flow.md` |
| AI prompts | `ai-prompts/*.md` |
| Context | this folder |

---

## When Unsure

Ask before implementing. Do not assume Stretch features "for completeness."
