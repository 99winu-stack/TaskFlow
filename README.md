# TaskFlow

> **AI-Assisted Learning Project:** This project is developed collaboratively with an AI coding agent acting as technical advisor and learning mentor (guided by [`AGENTS.md`](AGENTS.md) and `.agents/skills/`). This `README.md` was also updated by the AI agent.

TaskFlow is a personal learning project evolving from a simple notebook-style to-do list into a **solo agile project manager (Jira-light & Kanban)** — keeping a calm, notebook-inspired UI without team bloat.

---

## Goals & Approach

- **Learn by Building:** Understand software architecture, clean code, web security, database design, and agile project management from the ground up.
- **Small, Digestible Steps:** Features are built in small increments (a few connected functions at a time) rather than large monolithic blocks.
- **Learning Comments in Code:** Source files include explanatory comments covering the *why* and key technical concepts behind the code.
- **Privacy by Design:** Only code and database blueprints (`database/schema.sql`, `.env.example`) live in Git. Databases and user accounts are always created locally.

---

## Tech Stack

- **Frontend:** HTML, CSS, Vanilla JavaScript
- **Backend:** PHP 8+ (PDO, `strict_types`)
- **Database:** MySQL (`InnoDB`, `utf8mb4`)

---

## Project Architecture

TaskFlow follows a lightweight **Layered Architecture** (separating public entrypoints, PHP/DB logic, and HTML templates):

```text
TaskFlow/
├── public/              # Document root (only folder exposed to the browser)
│   ├── index.php        # Request entrypoint / controller
│   └── assets/          # CSS (notebook UI) & JS (inline editing)
├── src/                 # Backend logic & database queries (no HTML)
│   ├── db.php           # PDO connection setup
│   ├── helpers.php      # Output escaping (XSS protection), redirects, request helpers
│   └── tasks.php        # Task CRUD & default workspace bootstrap
├── templates/           # HTML views (no SQL)
│   └── home.php
├── database/
│   └── schema.sql       # MySQL table definitions (no personal data)
├── .agents/skills/      # Project-specific AI mentor & workflow skills
├── AGENTS.md            # Central rules for AI collaboration
└── .env.example         # Template for local database credentials
```

---

## Features & Roadmap

### Implemented
- Create, inline-edit, delete, and mark tasks as done (`is_done`)
- Notebook-inspired UI
- XSS-safe output escaping (`htmlspecialchars`) & SQL-injection-safe PDO Prepared Statements
- Relational MySQL schema prepared for users, projects, columns, tasks, and checklists

### Planned (Step-by-Step)
- Local user accounts (registration, login/logout, password hashing, CSRF & IDOR protection)
- Multiple projects per user ("notebooks")
- Kanban board (columns, WIP-limits, task priorities, drag & drop via Fetch/JSON)
- Task detail view with sub-checklists

---

## Local Setup

1. **Configure environment variables:**
   Copy `.env.example` to `.env` and enter your local MySQL credentials (`.env` is ignored by Git).
2. **Create the local database & tables:**
   Create an empty MySQL database matching `DB_NAME` in `.env`, then import `database/schema.sql`:
   ```bash
   mysql -u root -p taskflow < database/schema.sql
   ```
3. **Start the local development server:**
   Run PHP's built-in server from the project root using `public` as the document root:
   ```bash
   php -S localhost:8000 -t public
   ```
4. Open `http://localhost:8000` in your browser.

---

*Note: Developed with AI agent support (Antigravity) for architecture, code mentoring, and documentation.*
