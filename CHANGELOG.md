# Changelog

All notable changes to the NUCLICKS LMS package are documented in this file.

## [1.0.0] - 2026-06-12

### Added

- Initial client-ready NUCLICKS LMS handoff package for NU Lipa / CSIT Community Extension.
- Public homepage with registration code checker.
- Learner, faculty/champion, admin, and partner role dashboards with role-based access control.
- PHP/MySQL backend with auth, CSRF protection, session timeout, and CRUD helpers.
- Course, class, learner, faculty, registration code, badge, and certificate management.
- Course images and upload support.
- Pre-test and post-test question banks, assessments, reflections, final projects, feedback, surveys, evaluations, reports, notifications, and activity logs.
- Database schema, demo seed, client demo import, local reset scripts, and migrations.
- Client testing, teammate handoff, database, QA, and presentation documentation.
- Deployment guides for PHP/MySQL hosting, VPS, optional Render Docker, optional Netlify frontend, and optional Hugging Face demo.
- Project validation script (`scripts/check.php`).

### Security

- `.env` excluded from the repository; `.env.example` provided instead.
- Demo accounts documented as demo-only and flagged for replacement before production.
- `APP_DEBUG=false` default for staging/production guidance.
