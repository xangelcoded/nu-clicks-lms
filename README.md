# NUCLICKS LMS

NUCLICKS is a Mini Learning Management System for NU Lipa / CSIT Community Extension. It supports class-code registration, learner courses, faculty/champion review, admin management, badges, certificates, reports, and activity logs.

## Main Features

- Public homepage with registration code checker
- Learner, faculty/champion, admin, and partner role flows
- Real PHP/MySQL backend
- Role-based access control
- Course, class, learner, faculty, registration code, badge, and certificate management
- Course images and upload support
- Pre-test and post-test question banks
- Assessments, reflections, final projects, feedback, reports, and activity logs
- Client testing and teammate handoff documentation
- Deployment guides for PHP/MySQL hosting, VPS, optional Render Docker, optional Netlify frontend, and optional Hugging Face demo

## Tech Stack

- PHP 8+
- MySQL / MariaDB
- HTML, CSS, JavaScript
- XAMPP for local testing
- GitHub for collaboration
- Optional Docker for Render or demo hosting

## Folder Structure

| Folder | Purpose |
|---|---|
| `app/` | Backend helpers, auth, database, role guards, CRUD helpers |
| `public/` | Web entry point, dashboards, public pages, CSS, JS, public uploads |
| `assets/` | Branding and image assets when included |
| `database/` | Schema, demo seed, client demo import, reset, migrations, backup notes |
| `docs/` | Client, teammate, deployment, database, QA, and presentation guides |
| `scripts/` | Project validation/check scripts |
| `storage/` | Protected storage area |

## Local XAMPP Setup

1. Put the folder in `xampp/htdocs/nu-clicks-lms`.
2. Copy `.env.example` to `.env`.
3. Start Apache and MySQL.
4. Create database `nuclicks_db` in phpMyAdmin.
5. Import `database/nuclicks_production.sql` for local demo testing.
6. Open `http://localhost/nu-clicks-lms/public/`.

## Local Docker Setup

Alternative to XAMPP. With Docker Desktop running:

1. Run `docker compose up -d --build` in the project folder.
2. Open `http://localhost:8080`.

No `.env` is needed; `docker-compose.yml` provides the configuration. The first start automatically imports `database/nuclicks_production.sql` (schema + demo data) into a MySQL container. Uploads and the database persist in Docker volumes. To stop: `docker compose down`. To reset the demo database: `docker compose down -v`, then start again.

## Demo Accounts

| Role | Email | Password |
|---|---|---|
| Admin | admin@nuclicks.edu | password123 |
| Faculty / Champion | faculty@nuclicks.edu | password123 |
| Learner | learner@nuclicks.edu | password123 |
| Partner | partner@nuclicks.edu | password123 |

Change all demo passwords before real deployment.

## Database Files

| File | Purpose |
|---|---|
| `database/nuclicks_schema.sql` | Structure only for staging/production |
| `database/nuclicks_seed_demo.sql` | Safe demo seed data |
| `database/nuclicks_client_demo.sql` | Schema + safe client demo data |
| `database/nuclicks_production.sql` | Complete local XAMPP demo import |
| `database/nuclicks_reset_local.sql` | Local reset only, not production |

## Validation

Run:

```bash
php scripts/check.php
```

The check confirms required files, docs, SQL files, PHP syntax, JS syntax, demo seed markers, duplicated URL protection, and `.env` exclusion.

## Important Security Notes

- Never commit `.env`.
- Never commit real learner data.
- Never commit private backups.
- Use `APP_DEBUG=false` for staging/production.
- Use HTTPS before real users.
- Change demo credentials before deployment.

## Handoff Docs

Start with:

- `TEAMMATE_README.md`
- `docs/CLIENT_TESTING_GUIDE.md`
- `docs/CLIENT_HANDOFF_GUIDE.md`
- `docs/DATABASE_GUIDE.md`
- `docs/PRODUCTION_DATABASE_GUIDE.md`
- `docs/DEPLOYMENT_GUIDE.md`
- `docs/QA_CHECKLIST.md`
- `docs/PRESENTATION_FLOW.md`
- `docs/FINAL_HANDOFF_NOTES.md`
- `docs/FINAL_QA_AUDIT_REPORT.md`
