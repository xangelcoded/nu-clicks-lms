# Security Plan

- Password hashing using PHP `password_hash` and `password_verify`
- PDO prepared statements
- CSRF token protection on POST forms
- Role-based access control for learner, faculty/champion, admin, and partner roles
- Admin-only approvals and reports
- Learner data isolation
- Faculty review pages separated from learner pages
- File upload path validation and controlled storage folder
- HTTPS required in production
- Activity logs and audit trail
- Database backups and recovery plan
- OWASP-style review before public production launch
