# Database Setup Notes

**Project:** Support Ticket Management System (Core)  
**Database:** MySQL 8 / MariaDB (DDEV)  
**Date:** 2026-07-20

---

## Prerequisites

- [DDEV](https://ddev.readthedocs.io/) installed
- Docker running
- Project cloned locally

---

## Quick Setup

```bash
# 1. Start DDEV
ddev start

# 2. Import schema (creates ticket_* tables)
ddev mysql < database/schema-or-migrations/schema.sql

# 3. Import seed data
ddev mysql < database/seed-data/seed-data.sql

# 4. Verify
ddev mysql -e "SELECT id, name, email, role FROM ticket_user;"
ddev mysql -e "SELECT id, title, status FROM ticket;"
```

---

## Files

| File | Purpose |
|------|---------|
| `database/schema-or-migrations/schema.sql` | CREATE TABLE statements, indexes, FKs |
| `database/seed-data/seed-data.sql` | Seeded users, sample tickets and comments |

---

## Environment Variables

Copy `.env.example` to `.env` (never commit `.env`):

```env
# DDEV sets these automatically; document for reference
DRUPAL_DATABASE_HOST=db
DRUPAL_DATABASE_NAME=db
DRUPAL_DATABASE_USER=db
DRUPAL_DATABASE_PASSWORD=db
DRUPAL_DATABASE_PORT=3306
```

Drupal `settings.php` reads DDEV-generated credentials when using default DDEV Drupal install.

---

## Reset Database

```bash
ddev mysql -e "DROP TABLE IF EXISTS ticket_comment, ticket, ticket_user;"
ddev mysql < database/schema-or-migrations/schema.sql
ddev mysql < database/seed-data/seed-data.sql
```

---

## Troubleshooting

| Issue | Fix |
|-------|-----|
| `Access denied` | Run `ddev restart`; use `ddev mysql` not host mysql |
| FK errors on seed | Ensure schema.sql ran successfully first |
| Tables exist | Drop tables (reset command above) and re-import |
| Drupal can't connect | `ddev describe` — verify DB credentials in settings |

---

## Relationship to Drupal

- Ticket domain tables (`ticket_*`) are separate from Drupal core tables
- Custom module `ticket_manager` accesses via Drupal Database API
- Drupal core installation uses the same MySQL instance (DDEV `db` service)

---

## Related Documents

`data-model.md` · `README.md` · `schema-or-migrations/schema.sql` · `seed-data/seed-data.sql`
