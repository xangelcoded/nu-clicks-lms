# NUCLICKS Production Database Guide

## Purpose

This guide explains how to prepare the real production database, which SQL files to use, and how to keep production data safe. For the table-by-table explanation, see `docs/DATABASE_GUIDE.md`.

## Which SQL File to Use

| Environment | File | Contains |
|---|---|---|
| Production | `database/nuclicks_schema.sql` | Structure only, no demo data |
| Staging / client testing | `database/nuclicks_client_demo.sql` | Schema + safe demo data |
| Local XAMPP demo | `database/nuclicks_production.sql` | Complete local demo import |
| Local reset only | `database/nuclicks_reset_local.sql` | Drops and rebuilds local demo data |

Production should start from `nuclicks_schema.sql` so no demo accounts, demo codes, or demo scores exist in the real system.

## Production Setup Steps

1. Create a dedicated MySQL/MariaDB database, for example `nuclicks_db`.
2. Create a dedicated database user with a strong password. Do not use `root` in production.
3. Grant that user privileges only on the NUCLICKS database, not on the whole server.
4. Import `database/nuclicks_schema.sql`.
5. Copy `.env.example` to `.env` on the server and fill in the production `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD`.
6. Set `APP_ENV=production` and `APP_DEBUG=false`.
7. Create the first real admin account, then verify login.
8. Remove or never import demo accounts (`admin@nuclicks.edu`, `faculty@nuclicks.edu`, `learner@nuclicks.edu`, `partner@nuclicks.edu`) and demo registration codes such as `NUC-BCL-2026-0001`.

## Import Order

Parent tables and parent records must exist before child records:

- `roles` before `users`
- `classes` before `registration_codes` and `class_learners`
- `courses` before `modules`, `modules` before `lessons`
- `assessments` before `assessment_questions` before `assessment_choices`

The provided SQL files already follow this order. Keep the same order if data is migrated manually.

## Backups

1. Schedule automatic daily backups using the hosting panel or `mysqldump`.
2. Keep at least 7 daily backups and 4 weekly backups.
3. Store backups outside the web root and outside the Git repository.
4. Test a restore on a separate database at least once before launch.
5. Record completed backups in the `backup_records` table or the hosting panel log.

Example manual backup command:

```bash
mysqldump -u nuclicks_user -p nuclicks_db > nuclicks_backup_YYYY-MM-DD.sql
```

## Production Warnings

- Never run `nuclicks_reset.sql` or `nuclicks_reset_local.sql` against production. They drop data.
- Never commit production `.env`, real learner data, or private backups to GitHub.
- Change all demo passwords before real users are enrolled.
- Restrict remote database access to the application server only.
- Use HTTPS before collecting real learner information.
