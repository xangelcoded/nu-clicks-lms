# NUCLICKS Client Testing Guide

This guide is for client reviewers who will test the NUCLICKS LMS before real deployment.

## Staging / Demo URL

Use this placeholder until the team publishes the staging site:

```text
https://staging.nuclicks.org
```

For local testing, use:

```text
http://localhost/nu-clicks-lms/public/
```

## Demo Accounts

All demo passwords are for testing only and must be changed before real deployment.

| Role | Email | Password | What to test |
|---|---|---|---|
| Admin | admin@nuclicks.edu | password123 | Full system review |
| Faculty / Champion | faculty@nuclicks.edu | password123 | Class, progress, and review workflow |
| Learner | learner@nuclicks.edu | password123 | Learning journey workflow |
| Partner | partner@nuclicks.edu | password123 | Partner/community view if enabled |

## Recommended Client Testing Flow

1. Open the homepage.
2. Check a registration code such as `NUC-BCL-2026-0001`.
3. Log in as the learner.
4. Open the learner dashboard and journey page.
5. Continue a course and open an assessment.
6. Submit a reflection.
7. Submit or view the final project page.
8. Log out and log in as faculty/champion.
9. Review learner progress, reflection review, and project review.
10. Send feedback.
11. Log out and log in as admin.
12. Review users, classes, courses, registration codes, certificates, reports, and activity logs.

## Expected Behavior

- Login and logout should work for all roles.
- Each role should only see pages meant for that role.
- Registration codes should show clear valid, invalid, used, expired, or revoked states.
- Course cards should show images and readable titles.
- Form fields, buttons, and messages should stay inside their cards.
- Course, learner, faculty, and class changes should be saved in MySQL.
- Reports and activity logs should show realistic demo data.

## What Not to Test as Production Data

- Do not enter real learner personal data in the demo database.
- Do not use demo passwords for real users.
- Do not upload private documents during demo testing.
- Do not treat the demo seed as real production data.

## Feedback Format

Use this format when reporting issues:

| Field | Details |
|---|---|
| Page tested | Example: Learner Dashboard |
| Role used | Admin / Faculty / Learner / Partner |
| Issue encountered | What happened? |
| Expected behavior | What should happen? |
| Actual behavior | What happened instead? |
| Screenshot attached | Yes / No |
| Priority | Low / Medium / High / Critical |

## Known Limitations

- Email sending requires SMTP configuration in `.env`.
- Production certificate QR verification can be improved in a future version.
- Real deployment should use production credentials and HTTPS.
- Private backups and real learner data must never be committed to GitHub.

## Support Contact Placeholder

Project contact: `NUCLICKS Project Team`
