# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## What this is

NUCLICKS is a Mini Learning Management System for NU Lipa / CSIT community digital-literacy training. It is a **plain PHP 8 + MySQL/MariaDB app with no framework, no Composer, and no build step** — PDO and the standard library only. The frontend is server-rendered HTML (PHP heredoc/string concatenation) with one hand-written CSS file and one vanilla JS file. There is no SPA, no bundler, and no package dependencies (`package.json` exists only for a frontend lint workflow).

Four user roles drive the whole app: `learner`, `faculty` (a.k.a. champion), `admin`, `partner`.

## Commands

```bash
# Validation / QA gate — run this before any handoff or commit. It is the closest thing to a test suite.
php scripts/check.php

# Local run via Docker (no .env needed; imports database/nuclicks_production.sql on first boot)
docker compose up -d --build      # then open http://localhost:8080
docker compose down               # stop
docker compose down -v            # stop + wipe DB to re-seed from scratch

# Local run via XAMPP: place repo at xampp/htdocs/nu-clicks-lms, copy .env.example -> .env,
# create DB nuclicks_db, import database/nuclicks_production.sql, open
# http://localhost/nu-clicks-lms/public/

# Lint a single PHP file
php -l path/to/file.php

# Lint the JS (check.php also does this)
node --check public/js/app.js
```

There is **no unit-test framework**. `scripts/check.php` is the test suite: it verifies required files exist, lints every `.php` and the JS, runs a bootstrap+layout smoke test, asserts schema tables and seed markers are present, checks question-bank counts (≥100 each for pre/post), and — importantly — asserts `base_url()` / `current_app_path()` URL normalization for both subdirectory (XAMPP) and root-hosted (Docker/Render) layouts. **When you touch `app/helpers.php` URL logic, `app/bootstrap.php`, `app/layout.php`, the schema, or seed files, re-run `php scripts/check.php`** — those areas have explicit assertions that will catch regressions.

## Architecture

### Request lifecycle
Every page lives under `public/` and starts with the same two requires:
```php
require_once __DIR__.'/../../app/bootstrap.php';   // env, session, DB, CSRF, Auth, Model, Crud
require_once __DIR__.'/../../app/layout.php';        // render_public() / render_app() + UI helpers
Auth::requireRole('admin');                          // role guard (omit for public pages)
```
`app/bootstrap.php` is the front controller: it loads `.env`, starts the session, sets no-cache headers, enforces the idle-timeout logout, and — critically — **calls `Csrf::verify()` on every POST automatically**. Because of this, any POST handler in a page can assume CSRF has already passed; you only need to emit `Csrf::field()` (or `csrf_field()`) inside forms.

`public/index.php` (repo root `/index.php` too) only exists to redirect stray requests to the real web root at `public/`. The Apache document root is `public/` in Docker; under XAMPP the app lives in a subdirectory.

### The `app/` layer (the only "framework")
- **`Database.php`** — single static PDO singleton (`Database::pdo()`), exceptions on, emulated prepares off.
- **`Auth.php`** — session auth against `users` JOIN `roles`. `Auth::requireRole()` redirects to login or renders a 403; `Auth::redirectToDashboard()` routes each role to its dashboard. Login refuses non-`approved` accounts.
- **`Csrf.php`** — token in session; `verify()` returns 419 on mismatch. Invoked globally from bootstrap on POST.
- **`Model.php`** — **all learner/course/assessment domain logic and queries live here** as static methods (enrollment, progress recalculation, assessment scoring, reflection/project submission + grading, certificate verification, registration-code validation). Read this file first when working on any learner-facing feature. Note its `fallbackCourses()`/try-catch pattern: several read methods return hard-coded demo data if the DB query throws, so public pages render even without a database.
- **`helpers.php`** — `env_value()`, HTML escaping `e()`, flash messages, `app_log()` (writes to `activity_logs`, falls back to a file), upload validation, and the **URL normalization functions** (`base_url`, `normalize_app_path`, `project_base_path`, `current_app_path`). The URL functions are deliberately defensive: they collapse doubled `nu-clicks-lms/public/` segments and respect an origin-only `APP_URL` for root-hosted deploys. Do not "simplify" them without re-running `check.php`.
- **`layout.php`** — `render_public()` (marketing/public shell) and `render_app()` (authenticated dashboard shell with role sidebar). `nav_items()` is the single source of truth for each role's sidebar links. UI is emitted as concatenated HTML strings — match that style.
- **`Crud.php`** — a **config-driven admin CRUD generator**. `Crud::configs()` maps ~40 admin sections (courses, classes, users, question banks, certificates, settings, …) to a table name + field/list definitions. An admin page is typically a one-liner: `Crud::render('courses','admin')`. `Crud::render()` handles the POST (create/update/archive), renders the table, search, CSV export, and the add/edit drawer — all from the config. To add a new admin management screen, add an entry to `configs()` and a thin `public/admin/*.php` that calls `Crud::render('<key>','admin')`. Records with a `status` column are soft-archived (`status='archived'`); others are hard-deleted. `SqlExpression` lets a config inject raw SQL (e.g. role-id subqueries) safely past the prepared-statement binder.

### Page conventions
- Authenticated pages call `Auth::requireRole(...)` then build an HTML string and pass it to `render_app($title, $content, $role)`.
- Public pages use `render_public($title, $content)`.
- POST handling is inline at the top of the page file (see `public/learner/assessment.php` for the assessment-scoring pattern), then the page redirects or renders a result.
- JSON endpoints live in `public/api/` and `echo json_encode(...)` directly (see `public/api/registration-code.php`).
- Always escape output with `e()`; always build internal links with `base_url('path/to.php')` (never hard-code `/nu-clicks-lms/...` — `check.php` forbids it).

### Database files (in `database/`)
Multiple SQL bundles for different purposes — pick deliberately:
| File | Use |
|---|---|
| `nuclicks_schema.sql` | structure only (staging/production) |
| `nuclicks_seed.sql` / `nuclicks_seed_demo.sql` | seed data |
| `nuclicks_client_demo.sql` | schema + safe client demo data |
| `nuclicks_production.sql` | full local/Docker demo import (schema + data) — what Docker auto-imports |
| `nuclicks_reset*.sql` | local resets (not for production) |
| `migrations/00*.sql` | ordered schema + seed migrations |

The canonical table list (~44 tables) is enumerated in `scripts/check.php`; the schema must keep `CREATE TABLE` statements for all of them.

## Conventions & guardrails
- **Config / secrets:** all config comes through `env_value()`, which reads `.env` (falling back to `.env.example`) plus real env vars; env vars win, so Docker/Render override `.env.example` without a `.env`. Never commit `.env`.
- **Demo credentials** (all `password123`): `admin@nuclicks.edu`, `faculty@nuclicks.edu`, `learner@nuclicks.edu`, `partner@nuclicks.edu`. These exist in seed data for demos — must be changed before real deployment.
- **No placeholder text** in `public/` or `app/`: `check.php` fails the build if it finds strings like "ready for backend", "Video placeholder", etc. Ship real, working UI, not stubs.
- **Status → badge color** mapping is centralized in `badge_class()` (helpers.php); reuse it instead of inlining status colors.
- **Deployment targets** are documented in `docs/` (PHP/MySQL shared hosting is the primary target; Docker/Render and Netlify/Hugging Face are optional/secondary). `render.yaml`, `Dockerfile`, `netlify.toml` support these.
