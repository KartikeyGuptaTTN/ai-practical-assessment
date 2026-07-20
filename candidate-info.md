# Candidate Information

**Name:** Kartikey Gupta  
**Role:** Software Engineer  
**Primary Technology Stack:** Drupal 11, PHP 8.3+, React, TypeScript, MySQL/MariaDB (DDEV), REST API

**Primary AI Tool Used:** Cursor AI  
**Project Option Selected:** Support Ticket Management System (Backend-Heavy — Core)

**Assessment Start Date:** 2026-07-16  
**Submission Date:** _(To be updated upon submission)_

---

## Project Summary

Support Ticket Management System is a Core-scoped full-stack application for managing support tickets through a defined lifecycle. Internal users create tickets, update fields, add comments, search and filter by status, and progress tickets through a server-enforced state machine.

The backend is **Drupal 11** with custom modules exposing REST APIs. The frontend is a lightweight **React (Vite + TypeScript)** client. Data persists in **MySQL/MariaDB** via **DDEV**. Users are **seeded only** (no authentication UI); the frontend provides an **Act as user** selector so `createdBy` and `assignee` map to real seeded records.

AI (Cursor) is used across the lifecycle — requirement analysis, planning, implementation, testing, debugging, code review, and documentation — with prompts and corrections documented in `ai-prompts/` and `tool-specific/cursor-workflow/`.

---

## Tools Used

| Category | Tools |
|----------|-------|
| **AI Development** | Cursor AI |
| **Backend** | Drupal 11, PHP 8.3+, Composer |
| **Frontend** | React, Vite, TypeScript, Tailwind CSS, Axios |
| **Database** | MySQL / MariaDB (DDEV) |
| **Development Environment** | DDEV, Docker |
| **Version Control** | Git |
| **Testing** | PHPUnit (Drupal Kernel/Functional), Vitest/React Testing Library |
| **Code Quality** | PHPCS (Drupal standards), ESLint, Prettier |
| **Documentation** | Markdown |

---

## Setup Summary

1. Clone the repository and run `ddev start` for Drupal + MySQL.
2. Import schema and seed data: see `database/setup-notes.md`.
3. Install Drupal dependencies with Composer; enable custom ticket module.
4. Start the React dev server (`npm run dev` in `src/frontend/`).
5. Open the app; select a seeded user from **Act as user** to create and manage tickets.

Full instructions are in `README.md`.
