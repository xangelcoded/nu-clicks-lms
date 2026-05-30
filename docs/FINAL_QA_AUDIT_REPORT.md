# NUCLICKS Final QA Audit Report

## Automated Checks Run

Command:

```bash
php scripts/check.php
```

The validation script checks the following:

- Required application files are present.
- Required documentation files are present.
- Required SQL files are present.
- `.env` is not included in the handoff package.
- PHP files pass syntax validation.
- `bootstrap.php` and `layout.php` load together without duplicate declarations.
- Application helper functions do not have duplicate declarations under `app/`.
- Required database tables are present in `database/nuclicks_schema.sql`.
- Demo account and registration-code seed values are present.
- Pre-test and post-test banks have at least 100 seeded items each.
- Public/app files do not contain blocked setup/debug placeholder wording.
- Route helper normalization prevents duplicated `nu-clicks-lms/public` paths.
- JavaScript passes `node --check`.
- Environment examples include local, upload, timeout, debug, and separated-frontend settings.
- Netlify, Render, and Hugging Face guides include deployment limitation notes.

## Result

`NUCLICKS client-ready handoff QA check passed.`

## Manual Checks Still Required in Target Environment

These checks require XAMPP/cPanel/VPS/Render or the actual database server:

- Import `database/nuclicks_client_demo.sql` into MySQL/MariaDB.
- Log in with each demo account.
- Submit registration with a class code.
- Test form create/edit/archive actions with real MySQL writes.
- Upload/replace a course image.
- Confirm HTTPS and email/SMTP behavior in staging or production.
- Confirm backup and restore commands on the final host.
