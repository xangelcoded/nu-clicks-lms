<?php
declare(strict_types=1);

final class Model {
    public static function all(string $table, string $order = 'id DESC'): array {
        $allowed = ['users','roles','courses','classes','lessons','materials','activity_logs','reports','badges','certificates','surveys','notifications','program_documents','partners','barangays'];
        if (!in_array($table, $allowed, true)) return [];
        return Database::pdo()->query("SELECT * FROM {$table} ORDER BY {$order}")->fetchAll();
    }
    public static function dashboardStats(): array {
        $pdo = Database::pdo();
        return [
            'learners'=>(int)$pdo->query("SELECT COUNT(*) FROM users JOIN roles ON roles.id=users.role_id WHERE roles.slug='learner'")->fetchColumn(),
            'faculty'=>(int)$pdo->query("SELECT COUNT(*) FROM users JOIN roles ON roles.id=users.role_id WHERE roles.slug='faculty'")->fetchColumn(),
            'partners'=>(int)$pdo->query("SELECT COUNT(*) FROM users JOIN roles ON roles.id=users.role_id WHERE roles.slug='partner'")->fetchColumn(),
            'courses'=>(int)$pdo->query("SELECT COUNT(*) FROM courses WHERE status='published'")->fetchColumn(),
            'certificates'=>(int)$pdo->query("SELECT COUNT(*) FROM certificates WHERE status='verified'")->fetchColumn(),
            'pending_users'=>(int)$pdo->query("SELECT COUNT(*) FROM users WHERE status='pending'")->fetchColumn(),
            'pending_reflections'=>(int)$pdo->query("SELECT COUNT(*) FROM self_reflection_submissions WHERE status IN ('pending','needs_revision')")->fetchColumn(),
            'pending_projects'=>(int)$pdo->query("SELECT COUNT(*) FROM final_project_submissions WHERE status IN ('submitted','under_review','needs_revision')")->fetchColumn(),
            'avg_score'=>(float)$pdo->query("SELECT COALESCE(AVG(score),0) FROM assessment_attempts")->fetchColumn(),
            'pretest_questions'=>(int)$pdo->query("SELECT COUNT(*) FROM pretest_questions WHERE status='published'")->fetchColumn(),
            'posttest_questions'=>(int)$pdo->query("SELECT COUNT(*) FROM posttest_questions WHERE status='published'")->fetchColumn(),
        ];
    }
    public static function fallbackCourses(): array {
        return [
            ['id'=>1,'category_name'=>'Digital Foundations','course_code'=>'SOCMED+','title'=>'Clicks and Consequences: Understanding the Social Media Landscape and the Internet','slug'=>'socmed-clicks-consequences','pathway_level'=>'Level 1','level_label'=>'Digital Foundations','duration_hours'=>3,'course_type'=>'Lec/Lab','image_path'=>'course-internet.png','description'=>'Learn safe internet use, social media responsibility, and basic online citizenship.','outcomes'=>'Practice responsible online participation and identify safe digital habits.','badge_name'=>'Digital Explorer Badge','status'=>'published','sort_order'=>1],
            ['id'=>2,'category_name'=>'Digital Foundations','course_code'=>'PCTRBLE','title'=>'Basic PC Troubleshooting Techniques','slug'=>'basic-pc-troubleshooting','pathway_level'=>'Level 1','level_label'=>'Digital Foundations','duration_hours'=>3,'course_type'=>'Lec/Lab','image_path'=>'course-computer.png','description'=>'Learn basic computer operations, hardware, software, virus awareness, and troubleshooting steps.','outcomes'=>'Recognize common issues and apply beginner-friendly troubleshooting steps.','badge_name'=>'Digital Explorer Badge','status'=>'published','sort_order'=>2],
            ['id'=>3,'category_name'=>'Productivity Tools Mastery','course_code'=>'MSTROF1','title'=>'Mastering Microsoft Office for Everyday Tasks: MS Word 1','slug'=>'ms-word-everyday-tasks','pathway_level'=>'Level 2','level_label'=>'Productivity Tools Mastery','duration_hours'=>3,'course_type'=>'Lec/Lab','image_path'=>'course-office.png','description'=>'Create and format documents for school, work, and community tasks.','outcomes'=>'Prepare clean documents with headings, tables, and formatting.','badge_name'=>'Digital Specialist Badge','status'=>'published','sort_order'=>3],
            ['id'=>4,'category_name'=>'Digital Safety and Innovation','course_code'=>'SECURE1','title'=>'Data Privacy and Cybersecurity','slug'=>'data-privacy-cybersecurity','pathway_level'=>'Level 3','level_label'=>'Digital Safety and Innovation','duration_hours'=>3,'course_type'=>'Lec/Lab','image_path'=>'course-safety.png','description'=>'Understand privacy, passwords, phishing, and safe browsing habits.','outcomes'=>'Protect accounts and personal information online.','badge_name'=>'Digital Innovator Badge','status'=>'published','sort_order'=>4],
        ];
    }
    public static function courses(bool $publishedOnly = true): array {
        try {
            $sql = "SELECT c.*, cc.name AS category_name FROM courses c LEFT JOIN course_categories cc ON cc.id=c.category_id" . ($publishedOnly ? " WHERE c.status='published'" : "") . " ORDER BY c.pathway_level, c.sort_order, c.id";
            return Database::pdo()->query($sql)->fetchAll();
        } catch (Throwable $e) { return self::fallbackCourses(); }
    }
    public static function course(int $id): ?array {
        try {
            $stmt = Database::pdo()->prepare('SELECT c.*, cc.name AS category_name FROM courses c LEFT JOIN course_categories cc ON cc.id=c.category_id WHERE c.id=? LIMIT 1');
            $stmt->execute([$id]); return $stmt->fetch() ?: null;
        } catch (Throwable $e) {
            foreach (self::fallbackCourses() as $course) if ((int)$course['id'] === $id) return $course;
            return self::fallbackCourses()[0] ?? null;
        }
    }
    public static function courseBySlug(string $slug): ?array {
        $stmt = Database::pdo()->prepare('SELECT c.*, cc.name AS category_name FROM courses c LEFT JOIN course_categories cc ON cc.id=c.category_id WHERE c.slug=? LIMIT 1');
        $stmt->execute([$slug]); return $stmt->fetch() ?: null;
    }
    public static function lessons(int $courseId): array { try { $s=Database::pdo()->prepare('SELECT * FROM lessons WHERE course_id=? ORDER BY sort_order,id'); $s->execute([$courseId]); return $s->fetchAll(); } catch (Throwable $e) { return [['id'=>1,'course_id'=>$courseId,'sort_order'=>1,'title'=>'Course overview','content_type'=>'reading','content_summary'=>'Learn the course goals and required activities.'],['id'=>2,'course_id'=>$courseId,'sort_order'=>2,'title'=>'Guided practice','content_type'=>'activity','content_summary'=>'Complete beginner-friendly practice tasks.']]; } }
    public static function materials(int $courseId): array { try { $s=Database::pdo()->prepare('SELECT * FROM materials WHERE course_id=? ORDER BY id'); $s->execute([$courseId]); return $s->fetchAll(); } catch (Throwable $e) { return [['title'=>'Learning guide','description'=>'Download or review the supporting learning guide for this course.','external_url'=>'#']]; } }
    public static function modules(int $courseId): array { $s=Database::pdo()->prepare('SELECT * FROM modules WHERE course_id=? ORDER BY sort_order,id'); $s->execute([$courseId]); return $s->fetchAll(); }
    public static function registrationCode(string $code): ?array {
        $stmt=Database::pdo()->prepare('SELECT rc.*, c.name AS class_name, p.name AS program_name FROM registration_codes rc LEFT JOIN classes c ON c.id=rc.class_id LEFT JOIN programs p ON p.id=c.program_id WHERE rc.code=? LIMIT 1');
        $stmt->execute([strtoupper(trim($code))]); return $stmt->fetch() ?: null;
    }
    public static function validateRegistrationCode(string $code): array {
        $row = self::registrationCode($code);
        if (!$row) return ['valid'=>false,'status'=>'invalid','message'=>'Registration code was not found.'];
        if ($row['status'] === 'used') return ['valid'=>false,'status'=>'used','message'=>'This registration code has already been used.'];
        if ($row['status'] === 'revoked') return ['valid'=>false,'status'=>'revoked','message'=>'This registration code has been revoked. Request a new code from your coordinator.'];
        if ($row['status'] === 'expired' || ($row['expires_at'] && strtotime($row['expires_at']) < time())) return ['valid'=>false,'status'=>'expired','message'=>'This registration code is expired. Request a new code from your coordinator.'];
        return ['valid'=>true,'status'=>'active','message'=>'Registration code is valid.','code'=>$row];
    }
    public static function registerLearner(array $data): int {
        $pdo=Database::pdo();
        $check = self::validateRegistrationCode($data['registration_code']);
        if (!$check['valid']) throw new RuntimeException($check['message']);
        $roleId=(int)$pdo->query("SELECT id FROM roles WHERE slug='learner'")->fetchColumn();
        $pdo->beginTransaction();
        $stmt=$pdo->prepare('INSERT INTO users (role_id,name,email,password_hash,status,community,contact_number,created_at,updated_at) VALUES (?,?,?,?,"pending",?,?,NOW(),NOW())');
        $stmt->execute([$roleId,$data['name'],$data['email'],password_hash($data['password'], PASSWORD_DEFAULT),$data['community'] ?? null,$data['contact_number'] ?? null]);
        $userId=(int)$pdo->lastInsertId();
        $pdo->prepare('INSERT INTO user_profiles (user_id, learner_id, barangay, registration_code, created_at, updated_at) VALUES (?, ?, ?, ?, NOW(), NOW())')->execute([$userId,'NUC-LRN-' . str_pad((string)$userId,4,'0',STR_PAD_LEFT),$data['community'] ?? null,strtoupper($data['registration_code'])]);
        $pdo->prepare('UPDATE registration_codes SET learner_id=?, status="used", used_at=NOW() WHERE code=?')->execute([$userId,strtoupper($data['registration_code'])]);
        $pdo->commit(); app_log('registration_submit', 'Learner registered and is pending approval', $userId); return $userId;
    }
    public static function pendingUsers(): array { return Database::pdo()->query("SELECT users.*, roles.name AS role_name FROM users JOIN roles ON roles.id=users.role_id WHERE users.status='pending' ORDER BY users.created_at DESC")->fetchAll(); }
    public static function updateUserStatus(int $id, string $status, int $adminId): void { $stmt=Database::pdo()->prepare('UPDATE users SET status=?, approved_by=?, approved_at=IF(?="approved",NOW(),approved_at) WHERE id=?'); $stmt->execute([$status,$adminId,$status,$id]); app_log('user_' . $status, 'Updated user status to ' . $status, $adminId); }
    public static function enroll(int $userId, int $courseId): void { $pdo=Database::pdo(); $pdo->prepare('INSERT IGNORE INTO enrollments (learner_id, course_id, status, progress_percent, enrolled_at, created_at, updated_at) VALUES (?, ?, "active", 0, NOW(), NOW(), NOW())')->execute([$userId,$courseId]); app_log('course_enroll','Enrolled in course ID '.$courseId,$userId); }
    public static function learnerCourses(int $userId): array { $stmt=Database::pdo()->prepare('SELECT e.*, c.title,c.slug,c.course_code,c.pathway_level,c.duration_hours,c.image_path,c.description,c.badge_name FROM enrollments e JOIN courses c ON c.id=e.course_id WHERE e.learner_id=? ORDER BY c.pathway_level,c.sort_order'); $stmt->execute([$userId]); return $stmt->fetchAll(); }
    public static function markLesson(int $userId, int $courseId, int $lessonId): void {
        $pdo=Database::pdo(); self::enroll($userId,$courseId); $eid=(int)$pdo->prepare('SELECT id FROM enrollments WHERE learner_id=? AND course_id=? LIMIT 1')->execute([$userId,$courseId]);
        $stmt=$pdo->prepare('SELECT id FROM enrollments WHERE learner_id=? AND course_id=? LIMIT 1'); $stmt->execute([$userId,$courseId]); $enrollmentId=(int)$stmt->fetchColumn();
        $pdo->prepare('INSERT INTO progress_records (enrollment_id, lesson_id, status, completed_at, created_at, updated_at) VALUES (?, ?, "completed", NOW(), NOW(), NOW()) ON DUPLICATE KEY UPDATE status="completed", completed_at=NOW(), updated_at=NOW()')->execute([$enrollmentId,$lessonId]);
        self::recalculateProgress($userId,$courseId); app_log('lesson_complete','Completed lesson ID '.$lessonId,$userId);
    }
    public static function recalculateProgress(int $userId, int $courseId): void {
        $pdo=Database::pdo(); $stmt=$pdo->prepare('SELECT id FROM enrollments WHERE learner_id=? AND course_id=?'); $stmt->execute([$userId,$courseId]); $eid=(int)$stmt->fetchColumn(); if(!$eid) return;
        $totalStmt=$pdo->prepare('SELECT COUNT(*) FROM lessons WHERE course_id=?'); $totalStmt->execute([$courseId]); $total=(int)$totalStmt->fetchColumn();
        $doneStmt=$pdo->prepare('SELECT COUNT(*) FROM progress_records WHERE enrollment_id=? AND status="completed"'); $doneStmt->execute([$eid]); $done=(int)$doneStmt->fetchColumn();
        $progress=$total>0?round(($done/$total)*100,2):0; $pdo->prepare('UPDATE enrollments SET progress_percent=?, status=IF(? >= 100,"completed","in_progress"), completed_at=IF(? >= 100,NOW(),completed_at), updated_at=NOW() WHERE id=?')->execute([$progress,$progress,$progress,$eid]);
    }
    public static function assessmentForCourse(int $courseId): ?array { $s=Database::pdo()->prepare('SELECT * FROM assessments WHERE course_id=? AND status="published" ORDER BY id LIMIT 1'); $s->execute([$courseId]); return $s->fetch() ?: null; }
    public static function assessmentQuestions(int $assessmentId): array {
        $pdo=Database::pdo(); $q=$pdo->prepare('SELECT * FROM assessment_questions WHERE assessment_id=? ORDER BY sort_order,id'); $q->execute([$assessmentId]); $questions=$q->fetchAll(); $c=$pdo->prepare('SELECT * FROM assessment_choices WHERE question_id=? ORDER BY id');
        foreach($questions as &$question){$c->execute([$question['id']]); $question['choices']=$c->fetchAll();} return $questions;
    }
    public static function saveAssessmentAttempt(int $userId, int $assessmentId, array $answers): array {
        $pdo=Database::pdo(); $a=$pdo->prepare('SELECT * FROM assessments WHERE id=?'); $a->execute([$assessmentId]); $assessment=$a->fetch(); if(!$assessment) throw new RuntimeException('Assessment not found.');
        $questions=self::assessmentQuestions($assessmentId); $total=count($questions); $correct=0; $choiceStmt=$pdo->prepare('SELECT is_correct FROM assessment_choices WHERE id=? AND question_id=?');
        foreach($questions as $q){$cid=(int)($answers[$q['id']] ?? 0); $choiceStmt->execute([$cid,$q['id']]); if((int)$choiceStmt->fetchColumn()===1) $correct++;}
        $score=$total?round($correct/$total*100,2):0; $passed=$score>=(float)$assessment['passing_score'];
        $pdo->prepare('INSERT INTO assessment_attempts (assessment_id, learner_id, score, passed, submitted_at, created_at, updated_at) VALUES (?,?,?,?,NOW(),NOW(),NOW())')->execute([$assessmentId,$userId,$score,$passed?1:0]);
        $pdo->prepare('UPDATE enrollments SET quiz_score=?, updated_at=NOW() WHERE learner_id=? AND course_id=?')->execute([$score,$userId,$assessment['course_id']]);
        app_log('assessment_submit','Submitted assessment '.$assessmentId.' score '.$score,$userId); return ['score'=>$score,'passed'=>$passed,'correct'=>$correct,'total'=>$total];
    }
    public static function testQuestions(string $type, int $limit=50): array {
        $table = $type === 'posttest' ? 'posttest_questions' : 'pretest_questions';
        return Database::pdo()->query("SELECT * FROM {$table} WHERE status='published' ORDER BY RAND() LIMIT " . (int)$limit)->fetchAll();
    }
    public static function saveBankAttempt(string $type, int $userId, array $answers, array $questionIds): array {
        $table = $type === 'posttest' ? 'posttest_questions' : 'pretest_questions'; $attemptTable = $type === 'posttest' ? 'posttest_attempts' : 'pretest_attempts';
        $pdo=Database::pdo(); $placeholders=implode(',', array_fill(0, count($questionIds), '?')); $stmt=$pdo->prepare("SELECT id, correct_option FROM {$table} WHERE id IN ($placeholders)"); $stmt->execute($questionIds); $correctMap=[]; foreach($stmt->fetchAll() as $row){$correctMap[(int)$row['id']]=$row['correct_option'];}
        $correct=0; foreach($questionIds as $qid){ if(($answers[$qid] ?? '') === ($correctMap[(int)$qid] ?? null)) $correct++; }
        $total=count($questionIds); $score=$total?round($correct/$total*100,2):0; $passed=$score>=75;
        $pdo->prepare("INSERT INTO {$attemptTable} (learner_id, score, passed, questions_taken, answer_snapshot, submitted_at, created_at, updated_at) VALUES (?, ?, ?, ?, ?, NOW(), NOW(), NOW())")->execute([$userId,$score,$passed?1:0,$total,json_encode(['questions'=>$questionIds,'answers'=>$answers])]);
        app_log($type.'_submit', ucfirst($type).' score '.$score, $userId); return ['score'=>$score,'passed'=>$passed,'correct'=>$correct,'total'=>$total];
    }
    public static function reflectionQuestion(int $courseId): ?array { $s=Database::pdo()->prepare('SELECT * FROM self_reflection_questions WHERE course_id=? AND status="published" ORDER BY id LIMIT 1'); $s->execute([$courseId]); return $s->fetch() ?: null; }
    public static function submitReflection(int $userId,int $questionId,int $courseId,string $answer): void { Database::pdo()->prepare('INSERT INTO self_reflection_submissions (question_id, learner_id, course_id, answer_text, status, submitted_at, created_at, updated_at) VALUES (?,?,?,?,"pending",NOW(),NOW(),NOW())')->execute([$questionId,$userId,$courseId,trim($answer)]); app_log('reflection_submit','Submitted reflection for course '.$courseId,$userId); }
    public static function reflectionsForReview(): array { return Database::pdo()->query('SELECT s.*, u.name AS learner_name, c.title AS course_title, q.question_text FROM self_reflection_submissions s JOIN users u ON u.id=s.learner_id JOIN courses c ON c.id=s.course_id JOIN self_reflection_questions q ON q.id=s.question_id ORDER BY s.submitted_at DESC')->fetchAll(); }
    public static function gradeReflection(int $id, string $status, float $score, string $feedback, int $facultyId): void { Database::pdo()->prepare('UPDATE self_reflection_submissions SET status=?, score=?, faculty_feedback=?, checked_by=?, checked_at=NOW(), updated_at=NOW() WHERE id=?')->execute([$status,$score,$feedback,$facultyId,$id]); app_log('reflection_grade','Reviewed reflection '.$id,$facultyId); }
    public static function learnerReflections(int $userId): array { $s=Database::pdo()->prepare('SELECT s.*, c.title AS course_title, q.question_text FROM self_reflection_submissions s JOIN courses c ON c.id=s.course_id JOIN self_reflection_questions q ON q.id=s.question_id WHERE s.learner_id=? ORDER BY s.submitted_at DESC'); $s->execute([$userId]); return $s->fetchAll(); }
    public static function finalProject(int $courseId): ?array { $s=Database::pdo()->prepare('SELECT * FROM final_projects WHERE course_id=? AND status="published" ORDER BY id LIMIT 1'); $s->execute([$courseId]); return $s->fetch() ?: null; }
    public static function submitProject(int $userId,int $projectId,int $courseId,string $type,?string $file,?string $external,?string $github,?string $notes): void { Database::pdo()->prepare('INSERT INTO final_project_submissions (final_project_id, learner_id, course_id, submission_type, file_path, external_link, github_link, notes, status, submitted_at, created_at, updated_at) VALUES (?,?,?,?,?,?,?,?,"submitted",NOW(),NOW(),NOW())')->execute([$projectId,$userId,$courseId,$type,$file,$external,$github,$notes]); app_log('project_submit','Submitted final project '.$projectId,$userId); }
    public static function projectsForReview(): array { return Database::pdo()->query('SELECT s.*, u.name AS learner_name, c.title AS course_title, p.title AS project_title FROM final_project_submissions s JOIN users u ON u.id=s.learner_id JOIN courses c ON c.id=s.course_id JOIN final_projects p ON p.id=s.final_project_id ORDER BY s.submitted_at DESC')->fetchAll(); }
    public static function gradeProject(int $id, string $status, float $score, string $feedback, int $facultyId): void { Database::pdo()->prepare('UPDATE final_project_submissions SET status=?, score=?, faculty_feedback=?, checked_by=?, checked_at=NOW(), updated_at=NOW() WHERE id=?')->execute([$status,$score,$feedback,$facultyId,$id]); app_log('project_grade','Reviewed final project '.$id,$facultyId); }
    public static function learnerProjects(int $userId): array { $s=Database::pdo()->prepare('SELECT s.*, c.title AS course_title, p.title AS project_title FROM final_project_submissions s JOIN courses c ON c.id=s.course_id JOIN final_projects p ON p.id=s.final_project_id WHERE s.learner_id=? ORDER BY s.submitted_at DESC'); $s->execute([$userId]); return $s->fetchAll(); }
    public static function verifyCertificate(string $code): ?array { $s=Database::pdo()->prepare('SELECT cert.*, u.name AS learner_name, c.title AS course_title, b.name AS badge_name FROM certificates cert JOIN users u ON u.id=cert.learner_id LEFT JOIN courses c ON c.id=cert.course_id LEFT JOIN badges b ON b.id=cert.badge_id WHERE cert.certificate_code=? LIMIT 1'); $s->execute([strtoupper(trim($code))]); return $s->fetch() ?: null; }
    public static function userCertificates(int $userId): array { $s=Database::pdo()->prepare('SELECT cert.*, c.title AS course_title, b.name AS badge_name FROM certificates cert LEFT JOIN courses c ON c.id=cert.course_id LEFT JOIN badges b ON b.id=cert.badge_id WHERE cert.learner_id=? ORDER BY issued_at DESC'); $s->execute([$userId]); return $s->fetchAll(); }
    public static function userBadges(int $userId): array { $s=Database::pdo()->prepare('SELECT ub.*, b.name,b.description,b.badge_type,b.image_path,b.criteria,c.title AS course_title FROM user_badges ub JOIN badges b ON b.id=ub.badge_id LEFT JOIN courses c ON c.id=ub.course_id WHERE ub.user_id=? ORDER BY ub.earned_at DESC'); $s->execute([$userId]); return $s->fetchAll(); }
    public static function notifications(int $userId): array { $s=Database::pdo()->prepare('SELECT * FROM notifications WHERE user_id=? ORDER BY created_at DESC LIMIT 20'); $s->execute([$userId]); return $s->fetchAll(); }
    public static function updateProfile(int $userId, array $data): void { Database::pdo()->prepare('UPDATE users SET name=?, contact_number=?, community=?, avatar_path=COALESCE(?, avatar_path), updated_at=NOW() WHERE id=?')->execute([$data['name'],$data['contact_number'] ?? null,$data['community'] ?? null,$data['avatar_path'] ?? null,$userId]); app_log('profile_update','Updated profile',$userId); }
    public static function addCourse(array $data, int $adminId): void { Database::pdo()->prepare('INSERT INTO courses (category_id, course_code, title, slug, pathway_level, level_label, duration_hours, course_type, image_path, description, outcomes, badge_name, status, sort_order, created_by, created_at, updated_at) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,NOW(),NOW())')->execute([$data['category_id'],$data['course_code'],$data['title'],$data['slug'],$data['pathway_level'],$data['level_label'],$data['duration_hours'],$data['course_type'],$data['image_path'],$data['description'],$data['outcomes'],$data['badge_name'],$data['status'],$data['sort_order'],$adminId]); app_log('course_create','Created course '.$data['title'],$adminId); }
    public static function addQuestionBank(string $type, array $d, int $adminId): void { $table=$type==='posttest'?'posttest_questions':'pretest_questions'; Database::pdo()->prepare("INSERT INTO {$table} (category, question_text, option_a, option_b, option_c, option_d, correct_option, difficulty, status, created_by, created_at, updated_at) VALUES (?,?,?,?,?,?,?,?,".'"published"'.",?,NOW(),NOW())")->execute([$d['category'],$d['question_text'],$d['option_a'],$d['option_b'],$d['option_c'],$d['option_d'],$d['correct_option'],$d['difficulty'],$adminId]); app_log('question_create','Added '.$type.' question',$adminId); }
}
