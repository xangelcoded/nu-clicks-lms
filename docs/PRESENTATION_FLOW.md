# NUCLICKS Presentation Flow

## Purpose

A step-by-step flow for presenting NUCLICKS to the client or panel. The flow shows every role in a natural story: a learner joins a community class, learns, gets assessed, and earns recognition, while faculty, admin, and partner monitor it.

## Before the Presentation

1. Import `database/nuclicks_production.sql` (local XAMPP) or `database/nuclicks_client_demo.sql` (hosted demo).
2. Run `php scripts/check.php` and confirm it passes.
3. Open the homepage once to confirm styles, images, and the registration code checker load.
4. Keep the demo accounts table ready (below) and log out of all sessions.
5. Prepare one valid demo registration code, for example `NUC-BCL-2026-0001`.

## Demo Accounts

| Role | Email | Password |
|---|---|---|
| Admin | `admin@nuclicks.edu` | `password123` |
| Faculty / Champion | `faculty@nuclicks.edu` | `password123` |
| Learner | `learner@nuclicks.edu` | `password123` |
| Partner | `partner@nuclicks.edu` | `password123` |

## Suggested Flow (15–20 minutes)

### 1. Public Homepage (2 min)

- Show the homepage, branding, and program description.
- Use the registration code checker with `NUC-BCL-2026-0001` to show instant validation.

### 2. Learner Journey (5 min)

- Register a new learner with the valid registration code, or log in as `learner@nuclicks.edu`.
- Show the learner dashboard: enrolled class, courses, and progress.
- Take the pre-test to show the question bank.
- Open a course, a module, and a lesson with materials and images.
- Submit an assessment and a self-reflection; mention final project submission.

### 3. Faculty / Champion Review (3 min)

- Log in as `faculty@nuclicks.edu`.
- Show class lists, learner progress, and submitted work.
- Review and score a submission, and give feedback.

### 4. Admin Management (4 min)

- Log in as `admin@nuclicks.edu`.
- Show management pages: classes, registration codes, courses, learners, faculty.
- Create or edit one registration code live to show real database writes.
- Show badges, certificates, reports, and activity logs.

### 5. Partner View (2 min)

- Log in as `partner@nuclicks.edu`.
- Show the partner's monitoring view of community classes and outcomes.

### 6. Close (2 min)

- Show the documentation set in `docs/` (testing guide, deployment guides, QA checklist).
- State the security posture: demo data only, `.env` excluded, passwords to be changed before production.
- End with next steps: hosting choice, real accounts, and data migration plan.

## Q&A Preparation

- Database design questions: answer from `docs/DATABASE_GUIDE.md` and `docs/DATABASE_SCHEMA_GUIDE.md`.
- Hosting questions: answer from `docs/DEPLOYMENT_GUIDE.md`.
- Security questions: answer from `SECURITY.md` and `docs/SECURITY.md`.
- Roles and permissions questions: answer from `docs/ROLE_ACCESS_MATRIX.md`.
