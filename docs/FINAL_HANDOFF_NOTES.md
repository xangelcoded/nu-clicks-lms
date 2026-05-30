# NUCLICKS Final Handoff Notes

## Package Status

This package is prepared as a client-ready PHP/MySQL Mini LMS handoff for NU Lipa / CSIT Community Extension. It includes the application code, deployable database files, safe client demo seed data, role-based portals, course images, upload handling, documentation, GitHub workflow, QA checklist, and hosting/deployment guides.


## Demo Accounts

| Role | Email | Password |
|---|---|---|
| Admin | `admin@nuclicks.edu` | `password123` |
| Faculty / Champion | `faculty@nuclicks.edu` | `password123` |
| Learner | `learner@nuclicks.edu` | `password123` |
| Partner | `partner@nuclicks.edu` | `password123` |

These are safe demo accounts only. Change or remove them before real production use.

## Database Files

| File | Use |
|---|---|
| `database/nuclicks_schema.sql` | Production/staging schema only |
| `database/nuclicks_seed_demo.sql` | Demo seed data only |
| `database/nuclicks_client_demo.sql` | Schema + safe demo data for client testing |
| `database/nuclicks_production.sql` | Complete local demo import package |
| `database/nuclicks_reset_local.sql` | Local/demo reset only; not for production |

## Required Final Checks Before Showing to Client

1. Copy `.env.example` to `.env` in the deployment environment.
2. Set `APP_URL` for the actual local/staging URL.
3. Create/import the database.
4. Run `php scripts/check.php`.
5. Log in with all demo roles.
6. Test registration code `NUC-BCL-2026-0001`.
7. Test course image loading and course image upload.
8. Confirm no real learner data or real credentials are committed.

## Production Reminder

For real deployment, import `database/nuclicks_schema.sql` first, create a fresh secure admin account, configure HTTPS, configure backups, configure SMTP, and do not use demo accounts or demo learner data.
