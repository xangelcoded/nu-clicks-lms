# NUCLICKS Deployment Guide

## Overview

NUCLICKS is a traditional PHP/MySQL application. The recommended production setup is standard PHP/MySQL hosting (shared hosting/cPanel or a VPS). Render, Netlify, and Hugging Face Spaces are optional alternatives for demos or split frontends.

## Deployment Options

| Option | Best Use | Guide |
|---|---|---|
| PHP/MySQL hosting (cPanel or VPS) | Recommended for real production | `docs/PHP_MYSQL_HOSTING_GUIDE.md` |
| Local Docker (`docker compose up -d --build`) | Local demo without XAMPP | `README.md` (Local Docker Setup) |
| Render (Docker) | Cloud demo or staging with an external database | `docs/RENDER_DEPLOYMENT_GUIDE.md` |
| Netlify | Optional static frontend preview only | `docs/NETLIFY_FRONTEND_GUIDE.md` |
| Hugging Face Spaces | Optional temporary public demo | `docs/HUGGINGFACE_SPACES_GUIDE.md` |

## Pre-Deployment Checklist

1. Run `php scripts/check.php` and confirm it passes.
2. Copy `.env.example` to `.env` on the server and fill in real values. Never upload a `.env` to GitHub.
3. Set `APP_ENV=production` and `APP_DEBUG=false`.
4. Set `APP_URL` to the real site URL.
5. Import the correct database file (see `docs/PRODUCTION_DATABASE_GUIDE.md`).
6. Point the web server document root to the `public/` folder.
7. Make `public/uploads/` and `storage/` writable by the web server.
8. Enable HTTPS.
9. Change or remove all demo accounts and demo registration codes.
10. Configure database backups.

## Post-Deployment Smoke Test

1. Open the homepage and check styles, images, and the registration code checker.
2. Register a learner with a valid registration code.
3. Log in as each role and open each dashboard.
4. Create a course with an image upload and confirm the file is saved.
5. Take a pre-test, open a lesson, and submit an assessment as a learner.
6. Review a submission as faculty/champion.
7. Open reports and activity logs as admin.
8. Log out and confirm protected pages redirect to login.

## Rollback Plan

1. Keep the previous release files until the new release is verified.
2. Keep a database backup taken immediately before each deployment.
3. To roll back, restore the previous files and re-import the pre-deployment backup.

## Related Documents

- `docs/DEPLOYMENT_GUIDE.md` (this file) for choosing a host
- `docs/PRODUCTION_DATABASE_GUIDE.md` for the database
- `docs/GITHUB_UPLOAD_GUIDE.md` for safe repository upload
- `docs/QA_CHECKLIST.md` for the full QA pass
