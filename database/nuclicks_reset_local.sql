-- NUCLICKS LOCAL RESET SCRIPT
-- WARNING: This drops NUCLICKS demo tables. Use only for local/demo reset.
CREATE DATABASE IF NOT EXISTS nuclicks_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE nuclicks_db;
SET FOREIGN_KEY_CHECKS=0;
DROP TABLE IF EXISTS activity_logs, backup_records, failed_jobs, jobs, settings, reports, program_documents, evaluations, survey_responses, survey_questions, surveys, notifications, feedback, user_badges, badges, certificates, final_project_submissions, final_projects, self_reflection_submissions, self_reflection_questions, posttest_attempts, posttest_questions, pretest_attempts, pretest_questions, assessment_answers, assessment_attempts, assessment_choices, assessment_questions, assessments, scores, answers, questions, progress_records, class_course_contents, materials, lessons, modules, enrollments, class_learners, class_sessions, registration_codes, classes, courses, course_categories, user_profiles, users, roles, barangays, partners, programs;
SET FOREIGN_KEY_CHECKS=1;
