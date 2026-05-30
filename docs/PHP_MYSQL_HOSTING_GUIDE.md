# NUCLICKS PHP/MySQL Hosting Guide

## Best Use Case

Use PHP/MySQL hosting when deploying the complete traditional NUCLICKS LMS with login, forms, uploads, dashboards, and MySQL database writes.

## Shared Hosting / cPanel Steps

1. Upload the project files to the hosting account.
2. Set the document root to the `public/` folder if the hosting panel allows it.
3. If the document root cannot be changed, protect `app/`, `database/`, `docs/`, `scripts/`, and `storage/` from direct web access.
4. Create a MySQL database and user in the hosting panel.
5. Import `database/nuclicks_schema.sql` for production, or `database/nuclicks_client_demo.sql` for client testing.
6. Copy `.env.example` to `.env` and fill in production values.
7. Set `APP_DEBUG=false`.
8. Configure writable upload folders.
9. Enable HTTPS.
10. Test login, registration code validation, course images, uploads, and forms.

## VPS Steps

1. Install PHP, MySQL/MariaDB, Apache or Nginx.
2. Create a database and database user.
3. Configure the web server document root to `public/`.
4. Upload the project files.
5. Configure `.env` with production values.
6. Import the schema.
7. Set folder permissions for uploads and storage.
8. Enable HTTPS using a certificate provider.
9. Set a database backup schedule.
10. Test all role dashboards.

## Production Warnings

- Do not upload real `.env` to GitHub.
- Do not use demo passwords.
- Do not commit private backups.
- Keep non-public folders outside direct web access when possible.
- Confirm file upload validation and size limits.
