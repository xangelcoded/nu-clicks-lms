# NUCLICKS Render Deployment Guide

## Best Use Case

Use Render when the team wants a cloud-hosted demo or staging copy of the full PHP application using Docker, without managing a VPS. Render runs the included `Dockerfile` (PHP 8 + Apache with the document root set to `public/`).

## Important Database Note

Render does not provide managed MySQL. NUCLICKS on Render requires an external MySQL-compatible database (for example a managed MySQL/MariaDB service or the MySQL of an existing hosting account that allows remote connections). Create that database first, import `database/nuclicks_schema.sql` (or `database/nuclicks_client_demo.sql` for a demo), and keep its credentials ready.

## Steps

1. Push the project to GitHub (see `docs/GITHUB_UPLOAD_GUIDE.md`).
2. Create the external MySQL-compatible database and import the schema or client demo SQL.
3. In Render, choose **New > Web Service** and connect the GitHub repository.
4. Render detects `render.yaml` and the `Dockerfile`. Keep the Docker environment.
5. Fill in the environment variables marked `sync: false` in `render.yaml`:
   - `APP_URL` = the Render URL, for example `https://nuclicks.onrender.com`
   - `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` = the external database credentials
6. Keep `APP_ENV=production` and `APP_DEBUG=false` as set in `render.yaml`.
7. Deploy and wait for the build to finish.
8. Open the Render URL and run the smoke test from `docs/DEPLOYMENT_GUIDE.md`.

## Render Limitations

- The container filesystem is ephemeral. Files uploaded at runtime (course images, submissions) are lost on redeploy or restart unless a persistent disk is attached to `public/uploads/` and `storage/`.
- The free/starter tiers may sleep or limit hours; first load after idle is slow.
- Allow Render's outbound connections in the external database's firewall/remote access settings.

## When Not to Use Render

If the school or partner already has PHP/MySQL hosting, prefer `docs/PHP_MYSQL_HOSTING_GUIDE.md`. It keeps the application and database on one host, with persistent uploads and simpler backups.
