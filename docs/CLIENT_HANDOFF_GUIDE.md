# NUCLICKS Client Handoff Guide

## Project Overview

NUCLICKS is a Mini Learning Management System for NU Lipa / CSIT Community Extension. It supports community digital literacy training through class-code registration, course learning, assessments, reflections, final projects, badges, certificates, reports, and activity logs.

## What the Client Can Review

- Public homepage and course catalog
- Registration code checker
- Learner journey from course progress to certificate
- Faculty/champion review workflow
- Admin management pages
- Reports and activity history
- Course images and content layout
- Certificate verification flow

## Demo Data

The handoff package includes safe demo users, demo classes, demo courses, demo registration codes, pre-test/post-test banks, badges, certificates, and reports. Demo data is for review and presentation only.

## Demo Accounts

| Role | Email | Password |
|---|---|---|
| Admin | admin@nuclicks.edu | password123 |
| Faculty / Champion | faculty@nuclicks.edu | password123 |
| Learner | learner@nuclicks.edu | password123 |
| Partner | partner@nuclicks.edu | password123 |

## Acceptance Checklist

Before client sign-off, confirm:

- Homepage loads correctly.
- Registration code checker works.
- Login/logout works.
- Admin can manage users, courses, classes, and registration codes.
- Faculty can view assigned classes and review learner work.
- Learner can view course progress, assessments, reflection, final project, badges, and certificates.
- Reports and activity logs are visible to admin.
- No role sees buttons or pages they cannot access.
- No placeholder pages are exposed to client users.
- No private credentials or real learner data are included.

## Issue Reporting

Report issues using:

- Page tested
- Role used
- Issue encountered
- Expected behavior
- Actual behavior
- Screenshot
- Priority level

## Client Testing Timeline

Recommended client testing period: 3 to 5 days for a classroom-sized pilot review.

## Future Production Notes

Before real users, update passwords, configure SMTP, enable HTTPS, create production database credentials, set backup schedules, and confirm data privacy requirements.
