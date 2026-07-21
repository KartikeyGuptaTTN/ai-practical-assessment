# Support Ticket Management System

Core-scoped full-stack app for the AI Capability Exercise. Manage support tickets with comments, search, status filter, and a **server-enforced status state machine**.

**Stack:** Drupal 11 (REST API) · React (Vite + TypeScript) · MySQL (DDEV)

---

## Features (Core)

- Create, list, view, and update tickets
- Add comments
- Keyword search + filter by status, priority, and assignee
- Status transitions enforced by backend (invalid → HTTP 422)
- Seeded users with **Act as user** selector (no login UI)
- Light / dark / system theme toggle

---

## Prerequisites

- [Docker](https://docs.docker.com/get-docker/)
- [DDEV](https://ddev.readthedocs.io/en/stable/users/install/ddev-installation/)
- [Node.js](https://nodejs.org/) 20+ (for React frontend)

---

## Quick Start

```bash
# Clone and enter project
git clone <repository-url>
cd ai-practical-assessment

# Start Drupal + MySQL (project name: support-ticket-assessment)
ddev start

# Install PHP dependencies (first time only)
ddev composer install

# Install Drupal (first time only)
ddev drush site:install standard --account-name=admin --account-pass=admin --site-name="Support Ticket System" --yes

# Database setup (ticket domain tables + seeds)
ddev mysql < database/schema-or-migrations/schema.sql
ddev mysql < database/seed-data/seed-data.sql

# Enable custom module
ddev drush en ticket_manager -y
ddev drush cr

# Frontend (React)
cd src/frontend
cp .env.example .env   # optional — proxy works without it
npm install
npm run dev
```

Open **http://localhost:5173** — API calls proxy to `https://support-ticket-assessment.ddev.site/api`.

Alternatively set `VITE_API_BASE_URL` in `src/frontend/.env` to the full DDEV API URL.

---

## Environment Variables

Copy `.env.example` to `.env` in frontend directory:

```env
VITE_API_BASE_URL=https://<your-ddev-site>.ddev.site/api
```

Never commit `.env`. Database credentials are managed by DDEV automatically.

---

## Running Tests

```bash
# All ticket_manager tests (36 tests — state machine, API integration, serializer)
ddev exec "cd web/modules/custom/ticket_manager && ../../../../vendor/bin/phpunit -c phpunit.xml.dist"

# Unit tests only
ddev exec "cd web/modules/custom/ticket_manager && ../../../../vendor/bin/phpunit -c phpunit.xml.dist --testsuite ticket_manager_unit"

# Kernel API tests only
ddev exec "cd web/modules/custom/ticket_manager && ../../../../vendor/bin/phpunit -c phpunit.xml.dist --testsuite ticket_manager_kernel"

# Frontend build check
cd src/frontend && npm run build
```

See `test-strategy.md` and `test-results.md` for details.

## API Base URL

- DDEV: `https://support-ticket-assessment.ddev.site/api`
- In-container: `http://localhost/api`

---

## Project Structure

```
ai-practical-assessment/
├── README.md
├── candidate-info.md
├── tool-workflow.md
├── requirements-analysis.md
├── acceptance-criteria.md
├── implementation-plan.md
├── design-notes.md
├── api-contract.md
├── data-model.md
├── ui-flow.md
├── test-strategy.md
├── database/
│   ├── schema-or-migrations/schema.sql
│   ├── seed-data/seed-data.sql
│   └── setup-notes.md
├── ai-prompts/
├── tool-specific/cursor-workflow/
├── web/modules/custom/ticket_manager/   # Drupal REST API module
│   └── tests/                         # PHPUnit unit + kernel tests
├── src/frontend/                        # React app
```

---

## Documentation

| Document | Purpose |
|----------|---------|
| `requirements-analysis.md` | Problem understanding, assumptions, edge cases |
| `api-contract.md` | REST endpoints and payloads |
| `data-model.md` | Database entities |
| `ui-flow.md` | Frontend user journeys |
| `tool-workflow.md` | How AI is used across the lifecycle |
| `test-results.md` | Latest PHPUnit run output |
| `debugging-notes.md` | Real issues encountered and fixes |
| `code-review-notes.md` | AI-assisted review findings |
| `reflection.md` | Post-project reflection |
| `final-ai-usage-summary.md` | Rubric-aligned AI usage evidence |
| `pr-description.md` | Structured PR / submission summary |

---

## AI Tool

Built with **Cursor AI**. Prompt history: `ai-prompts/`. Persistent context: `tool-specific/cursor-workflow/`.

---

## License

Assessment project — internal use.
