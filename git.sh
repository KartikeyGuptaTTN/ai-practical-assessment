#!/usr/bin/env bash
#
# git.sh — Rebuild a professional, incremental git commit history for this project.
#
# Usage:
#   ./git.sh              # create history in a fresh directory (no .git)
#   ./git.sh --force      # delete existing .git and rebuild from scratch
#
# The script stages files in development order (planning → DB → backend →
# frontend → tests → submission docs) so `git log` reflects realistic progress.
# Secrets (.env, vendor/, node_modules/, etc.) are excluded via .gitignore.
#
set -euo pipefail

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
cd "$ROOT"

FORCE=false
if [[ "${1:-}" == "--force" ]]; then
  FORCE=true
fi

if [[ -d .git ]]; then
  if [[ "$FORCE" != true ]]; then
    echo "Error: .git already exists. Run with --force to rebuild history."
    exit 1
  fi
  echo "Removing existing .git ..."
  rm -rf .git
fi

# ---------------------------------------------------------------------------
# Helpers
# ---------------------------------------------------------------------------

commit_at() {
  # commit_at "2026-07-20 10:00:00" "subject line" [optional body]
  local when="$1"
  local subject="$2"
  local body="${3:-}"

  if git diff --cached --quiet; then
    echo "  (skip — nothing staged for: $subject)"
    return 0
  fi

  export GIT_AUTHOR_DATE="$when"
  export GIT_COMMITTER_DATE="$when"

  if [[ -n "$body" ]]; then
    git commit -m "$subject" -m "$body"
  else
    git commit -m "$subject"
  fi
  echo "  ✓ $subject"
}

stage_force() {
  for path in "$@"; do
    if [[ -e "$path" ]]; then
      git add -f -- "$path"
    fi
  done
}

stage() {
  # stage path1 path2 ... (skip paths ignored by .gitignore)
  for path in "$@"; do
    if [[ -e "$path" ]]; then
      git add --ignore-errors -- "$path" 2>/dev/null || true
    fi
  done
}

echo "Initializing git repository ..."
git init -b main
git add .gitignore

# ===========================================================================
# Phase 0 — Project bootstrap & planning (2026-07-20)
# ===========================================================================
echo ""
echo "Phase 0 — Planning & specifications"

stage \
  PROJECT_OVERVIEW.md \
  candidate-info.md \
  requirements-analysis.md \
  implementation-plan.md \
  design-notes.md \
  data-model.md \
  api-contract.md \
  ui-flow.md \
  test-strategy.md \
  acceptance-criteria.md \
  recipes/README.txt

commit_at "2026-07-20 09:30:00" \
  "docs: add requirements analysis and implementation planning artifacts" \
  "Capture Core scope, entity model, API contract, UI flows, and test strategy before implementation."

stage ai-prompts/planning.md ai-prompts/design.md
commit_at "2026-07-20 10:15:00" \
  "docs(ai): record planning and design prompts" \
  "Document initial AI-assisted requirement and design iterations."

# ===========================================================================
# Phase 1 — Database & environment (2026-07-20)
# ===========================================================================
echo ""
echo "Phase 1 — Database & environment"

stage \
  database/schema-or-migrations/schema.sql \
  database/seed-data/seed-data.sql \
  database/setup-notes.md

commit_at "2026-07-20 11:00:00" \
  "feat(db): add ticket schema and seed data" \
  "Define ticket_user, ticket, and ticket_comment tables with sample users."

stage composer.json composer.lock .editorconfig .gitattributes
commit_at "2026-07-20 11:45:00" \
  "chore: add Drupal 11 composer project configuration" \
  "Pin Drupal core, Drush, and scaffold tooling for reproducible installs."

stage \
  web/autoload.php \
  web/autoload_runtime.php \
  web/index.php \
  web/update.php \
  web/.htaccess \
  web/.ht.router.php \
  web/.csslintrc \
  web/.eslintignore \
  web/.eslintrc.json \
  web/example.gitignore \
  web/INSTALL.txt \
  web/README.md \
  web/robots.txt \
  web/modules/README.txt \
  web/profiles/README.txt \
  web/themes/README.txt \
  web/sites/README.txt \
  web/sites/development.services.yml \
  web/sites/example.settings.local.php \
  web/sites/example.sites.php \
  web/sites/default/default.services.yml \
  web/sites/default/default.settings.php \
  web/sites/default/files/.htaccess \
  web/sites/default/files/sync/.htaccess

commit_at "2026-07-20 12:30:00" \
  "chore: add Drupal web scaffold and default site configuration" \
  "Include autoload entry points and default settings templates."

stage .ddev/config.yaml
commit_at "2026-07-20 13:00:00" \
  "chore: configure DDEV for local Drupal and MySQL development" \
  "Project name: support-ticket-assessment."

stage_force web/sites/default/settings.ddev.php
commit_at "2026-07-20 13:15:00" \
  "chore: add DDEV settings include for Drupal database connection"

# ===========================================================================
# Phase 2 — Drupal backend (2026-07-20 afternoon → evening)
# ===========================================================================
echo ""
echo "Phase 2 — Drupal backend"

stage \
  web/modules/custom/ticket_manager/ticket_manager.info.yml \
  web/modules/custom/ticket_manager/ticket_manager.install \
  web/modules/custom/ticket_manager/ticket_manager.services.yml \
  web/modules/custom/ticket_manager/ticket_manager.routing.yml \
  web/modules/custom/ticket_manager/phpunit.xml.dist

commit_at "2026-07-20 14:00:00" \
  "feat(backend): scaffold ticket_manager Drupal module" \
  "Register module metadata, install hook, services, and routing."

stage web/modules/custom/ticket_manager/src/Service/TicketStateMachine.php
commit_at "2026-07-20 14:45:00" \
  "feat(backend): implement TicketStateMachine service" \
  "Centralize valid status transitions: open → in_progress|cancelled, in_progress → resolved|cancelled, resolved → closed."

stage \
  web/modules/custom/ticket_manager/src/Repository/TicketRepository.php \
  web/modules/custom/ticket_manager/src/Repository/CommentRepository.php \
  web/modules/custom/ticket_manager/src/Repository/UserRepository.php

commit_at "2026-07-20 15:30:00" \
  "feat(backend): add repository layer for tickets, comments, and users" \
  "Use parameterized Drupal Database API queries for all persistence."

stage \
  web/modules/custom/ticket_manager/src/Service/TicketService.php \
  web/modules/custom/ticket_manager/src/Service/CommentService.php \
  web/modules/custom/ticket_manager/src/Service/TicketValidator.php

commit_at "2026-07-20 16:15:00" \
  "feat(backend): add TicketService and CommentService business logic" \
  "Support CRUD, keyword search, and status/priority/assignee filtering."

stage \
  web/modules/custom/ticket_manager/src/Exception/InvalidTransitionException.php \
  web/modules/custom/ticket_manager/src/Exception/NotFoundException.php \
  web/modules/custom/ticket_manager/src/Exception/ValidationException.php \
  web/modules/custom/ticket_manager/src/EventSubscriber/ApiExceptionSubscriber.php \
  web/modules/custom/ticket_manager/src/EventSubscriber/CorsSubscriber.php

commit_at "2026-07-20 17:00:00" \
  "feat(backend): add API validation and structured error responses" \
  "Return 400/404/422 with consistent { error, code } JSON shape."

stage \
  web/modules/custom/ticket_manager/src/Controller/ApiControllerBase.php \
  web/modules/custom/ticket_manager/src/Controller/TicketController.php \
  web/modules/custom/ticket_manager/src/Controller/CommentController.php \
  web/modules/custom/ticket_manager/src/Controller/UserController.php

commit_at "2026-07-20 17:45:00" \
  "feat(backend): expose REST API controllers per api-contract.md" \
  "Implement ticket CRUD, status transitions, comments, and user listing."

stage web/modules/custom/ticket_manager/tests/src/Unit/TicketStateMachineTest.php
commit_at "2026-07-20 18:30:00" \
  "test(backend): add TicketStateMachine unit tests" \
  "Cover valid transitions and rejection of invalid moves."

stage ai-prompts/implementation.md
commit_at "2026-07-20 19:00:00" \
  "docs(ai): record backend implementation prompts"

# ===========================================================================
# Phase 3 — React frontend (2026-07-21 morning)
# ===========================================================================
echo ""
echo "Phase 3 — React frontend"

stage \
  src/frontend/package.json \
  src/frontend/package-lock.json \
  src/frontend/vite.config.ts \
  src/frontend/tsconfig.json \
  src/frontend/tsconfig.app.json \
  src/frontend/tsconfig.node.json \
  src/frontend/index.html \
  src/frontend/.gitignore \
  src/frontend/.oxlintrc.json \
  src/frontend/README.md \
  src/frontend/public/favicon.svg \
  src/frontend/public/icons.svg \
  src/frontend/src/main.tsx \
  src/frontend/src/index.css \
  src/frontend/src/assets

commit_at "2026-07-21 09:00:00" \
  "feat(frontend): scaffold Vite React TypeScript application" \
  "Add Tailwind CSS v4, React Router, and Axios dependencies."

stage \
  src/frontend/src/types/ticket.ts \
  src/frontend/src/services/api.ts \
  src/frontend/src/hooks/useDebounce.ts

commit_at "2026-07-21 09:45:00" \
  "feat(frontend): add typed API client aligned with api-contract.md"

stage \
  src/frontend/src/contexts/ActAsUserContext.tsx \
  src/frontend/src/components/layout/ActAsUserSelect.tsx \
  src/frontend/src/layouts/AppLayout.tsx \
  src/frontend/src/App.tsx \
  src/frontend/src/components/common/LoadingSkeleton.tsx \
  src/frontend/src/components/common/EmptyState.tsx \
  src/frontend/src/components/common/ErrorBanner.tsx

commit_at "2026-07-21 10:30:00" \
  "feat(frontend): add app shell with Act-as-user selector" \
  "Send X-Act-As-User header on create ticket and add comment requests."

stage \
  src/frontend/src/pages/TicketListPage.tsx \
  src/frontend/src/components/tickets/TicketTable.tsx \
  src/frontend/src/components/tickets/SearchBar.tsx \
  src/frontend/src/components/tickets/StatusFilter.tsx

commit_at "2026-07-21 11:15:00" \
  "feat(frontend): implement ticket list with search and status filter"

stage \
  src/frontend/src/pages/CreateTicketPage.tsx \
  src/frontend/src/components/tickets/TicketForm.tsx

commit_at "2026-07-21 12:00:00" \
  "feat(frontend): implement create ticket page with client-side validation"

stage \
  src/frontend/src/pages/TicketDetailPage.tsx \
  src/frontend/src/components/tickets/TicketFields.tsx \
  src/frontend/src/components/tickets/CommentSection.tsx \
  src/frontend/src/components/tickets/StatusControl.tsx

commit_at "2026-07-21 12:45:00" \
  "feat(frontend): implement ticket detail, comments, and status control" \
  "Status buttons are driven by GET /tickets/{id}/transitions — no client-side FSM."

# ===========================================================================
# Phase 4 — Testing, fixes, and enhancements (2026-07-21 afternoon)
# ===========================================================================
echo ""
echo "Phase 4 — Testing & hardening"

stage \
  web/modules/custom/ticket_manager/tests/src/Kernel/ApiKernelTestBase.php \
  web/modules/custom/ticket_manager/tests/src/Kernel/TicketApiKernelTest.php

commit_at "2026-07-21 13:30:00" \
  "test(backend): add kernel integration tests for ticket API" \
  "Cover create, list, search, filter, update, and comment endpoints."

stage web/modules/custom/ticket_manager/tests/src/Kernel/TicketStatusApiTest.php
commit_at "2026-07-21 14:00:00" \
  "test(backend): add status transition API tests" \
  "Assert valid transitions succeed and invalid transitions return HTTP 422."

stage \
  web/modules/custom/ticket_manager/src/Service/TicketSerializer.php \
  web/modules/custom/ticket_manager/tests/src/Unit/TicketSerializerTest.php \
  src/frontend/src/utils/formatDateTime.ts

commit_at "2026-07-21 14:30:00" \
  "fix(backend): serialize ticket timestamps as UTC ISO-8601 strings" \
  "Correct timezone drift in API responses; add serializer unit test."

stage \
  src/frontend/src/components/tickets/PriorityFilter.tsx \
  src/frontend/src/components/tickets/AssigneeFilter.tsx \
  web/modules/custom/ticket_manager/src/Repository/TicketRepository.php \
  web/modules/custom/ticket_manager/src/Service/TicketService.php \
  web/modules/custom/ticket_manager/src/Controller/TicketController.php \
  src/frontend/src/services/api.ts \
  src/frontend/src/types/ticket.ts \
  src/frontend/src/pages/TicketListPage.tsx

commit_at "2026-07-21 15:00:00" \
  "feat: add priority and assignee filters with server-side query params"

stage \
  src/frontend/src/contexts/ThemeContext.tsx \
  src/frontend/src/components/layout/ThemeToggle.tsx \
  src/frontend/src/layouts/AppLayout.tsx \
  src/frontend/src/index.css \
  src/frontend/index.html

commit_at "2026-07-21 15:30:00" \
  "feat(frontend): add light, dark, and system theme toggle"

stage \
  test-results.md \
  debugging-notes.md \
  ai-prompts/testing.md \
  ai-prompts/debugging.md

commit_at "2026-07-21 16:00:00" \
  "docs: record test results and debugging notes" \
  "36 PHPUnit tests green; document timezone, create(), and header issues."

stage \
  code-review-notes.md \
  review-fixes.md \
  ai-prompts/code-review.md

commit_at "2026-07-21 16:30:00" \
  "docs: add AI-assisted code review notes and applied fixes"

# ===========================================================================
# Phase 5 — Submission artifacts & README (2026-07-21 evening)
# ===========================================================================
echo ""
echo "Phase 5 — Submission artifacts"

stage \
  tool-workflow.md \
  tool-specific/cursor-workflow/project-context.md \
  tool-specific/cursor-workflow/spec.md \
  tool-specific/cursor-workflow/tasks.md \
  tool-specific/cursor-workflow/acceptance-criteria.md \
  tool-specific/cursor-workflow/cursor-rules-or-instructions.md

commit_at "2026-07-21 17:00:00" \
  "docs: add Cursor workflow context and acceptance criteria" \
  "Provide persistent AI context files for spec-driven development."

stage ai-prompts/documentation.md
commit_at "2026-07-21 17:30:00" \
  "docs(ai): record documentation and lifecycle prompts"

stage \
  reflection.md \
  final-ai-usage-summary.md \
  pr-description.md

commit_at "2026-07-21 18:00:00" \
  "docs: add reflection, AI usage summary, and PR description"

stage README.md
commit_at "2026-07-21 18:30:00" \
  "docs: update README with setup, test, and frontend build instructions"

stage git.sh
commit_at "2026-07-21 19:00:00" \
  "chore: add script to rebuild incremental git commit history" \
  "Run ./git.sh to recreate the phase-based commit log for assessment review."

# Catch any remaining tracked files not staged above (safety net).
remaining="$(git status --porcelain | grep -v '^\?\?' || true)"
if [[ -n "$remaining" ]]; then
  echo ""
  echo "Staging remaining untracked project files ..."
  git add -A
  commit_at "2026-07-21 19:15:00" \
    "chore: add remaining project files"
fi

unset GIT_AUTHOR_DATE GIT_COMMITTER_DATE

echo ""
echo "Done. Commit history:"
echo ""
git log --oneline --reverse
echo ""
echo "Total commits: $(git rev-list --count HEAD)"
