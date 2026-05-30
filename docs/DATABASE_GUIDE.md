# NUCLICKS Database Guide

## Simple Explanation

The database stores the memory of the LMS. It saves users, roles, classes, registration codes, courses, lessons, assessments, scores, reflections, final projects, badges, certificates, reports, notifications, backups, and activity logs.

## Table Groups

| Group | Tables | Purpose |
|---|---|---|
| User and Access | `roles`, `users`, `user_profiles` | Login, profile, and role access |
| Community and Class | `programs`, `partners`, `barangays`, `classes`, `class_learners`, `class_sessions`, `registration_codes` | Program batches, communities, and registration flow |
| Course Content | `course_categories`, `courses`, `modules`, `lessons`, `materials`, `class_course_contents` | Course pathway and learning materials |
| Learning Progress | `enrollments`, `progress_records`, `scores` | Learner progress and scores |
| Assessments | `assessments`, `assessment_questions`, `assessment_choices`, `assessment_attempts`, `assessment_answers`, `pretest_questions`, `pretest_attempts`, `posttest_questions`, `posttest_attempts` | Quizzes, pre-test, post-test, attempts, and answers |
| Submissions and Feedback | `self_reflection_questions`, `self_reflection_submissions`, `final_projects`, `final_project_submissions`, `feedback` | Reflection and final project review |
| Recognition | `badges`, `user_badges`, `certificates` | Achievements and verification |
| Reports and System | `surveys`, `survey_questions`, `survey_responses`, `evaluations`, `reports`, `notifications`, `activity_logs`, `backup_records`, `settings` | Monitoring, reports, logs, and configuration |

## Key Relationships

- `roles -> users`
- `classes -> registration_codes`
- `classes -> class_learners -> users`
- `courses -> modules -> lessons`
- `users -> enrollments -> courses`
- `assessments -> assessment_questions -> assessment_choices`
- `users -> self_reflection_submissions`
- `users -> final_project_submissions`
- `users -> user_badges -> badges`
- `users -> certificates`

## Why This Is Organized

The design avoids repeating data. A course is saved once in `courses`, then learners connect to it through `enrollments`. A class is saved once in `classes`, then learners connect through `class_learners`. This keeps data easier to update and more consistent.

## Import Order

For clean imports, parent tables and parent records must exist before child records. Example: `classes` must exist before `registration_codes`; `courses` must exist before `modules`; `modules` must exist before `lessons`.

## Demo Data

Demo seed includes accounts, classes, courses, images, registration codes, pre-test/post-test banks, assessments, reflections, projects, certificates, reports, activity logs, and backups.
