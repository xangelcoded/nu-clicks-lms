# API Contract

POST /api/auth/login
POST /api/auth/register
GET /api/courses
GET /api/courses/{id}
POST /api/enrollments
POST /api/reflections
PATCH /api/reflections/{id}/grade
POST /api/final-projects
PATCH /api/final-projects/{id}/grade
GET /api/certificates/{id}/verify
GET /api/admin/reports

Sample response: `{ "status": "success", "data": {} }`
