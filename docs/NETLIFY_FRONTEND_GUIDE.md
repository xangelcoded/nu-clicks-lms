# NUCLICKS Netlify Frontend Guide

## Important Limitation

Netlify is a static hosting platform. It does not directly run the full PHP/MySQL NUCLICKS application: no PHP execution, no MySQL database, no login sessions, no uploads. Netlify is only useful here for a static preview of the public-facing design, or for a future split-frontend setup where a JavaScript frontend calls a PHP backend hosted elsewhere.

## What Works on Netlify

- Static HTML/CSS/JS preview of the public look and feel
- `public/css/styles.css`, `public/js/app.js`, images, manifest, and offline page
- Security headers configured in `netlify.toml`

## What Does Not Work on Netlify

- Login, registration, and role dashboards (PHP)
- Registration code checking against the database
- Course management, assessments, uploads, reports (PHP/MySQL)

## Steps for a Static Preview

1. Push the repository to GitHub (see `docs/GITHUB_UPLOAD_GUIDE.md`).
2. In Netlify, choose **Add new site > Import an existing project** and select the repository.
3. Netlify reads `netlify.toml`, which publishes the `public/` folder with no build command.
4. Deploy and open the Netlify URL. Expect PHP pages to download or show raw code instead of executing; only static assets render.

## Split Frontend Option (Future)

If the team later builds a static frontend that talks to a hosted PHP backend:

1. Host the PHP/MySQL backend using `docs/PHP_MYSQL_HOSTING_GUIDE.md` or `docs/RENDER_DEPLOYMENT_GUIDE.md`.
2. Set `BACKEND_API_URL` in the backend `.env` and point frontend API calls to that backend URL.
3. Configure CORS and HTTPS on the backend before connecting a public frontend.

## Recommendation

For client demos and production, deploy the full application on PHP/MySQL hosting. Use Netlify only as an optional design preview.
