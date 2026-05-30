<?php
declare(strict_types=1);

final class Crud {
    public static function configs(): array {
        $status = ['draft'=>'Draft','published'=>'Published','active'=>'Active','pending'=>'Pending','approved'=>'Approved','completed'=>'Completed','archived'=>'Archived','revoked'=>'Revoked','expired'=>'Expired','used'=>'Used','verified'=>'Verified'];
        return [
            'learners'=>self::userConfig('Learners','learner'),
            'faculty'=>self::userConfig('Champions / Faculty','faculty'),
            'partners_users'=>self::userConfig('Partner Accounts','partner'),
            'roles'=>['table'=>'roles','title'=>'Roles','description'=>'Manage account roles and allowed workspace access.','list'=>['name'=>'Role','slug'=>'Slug','description'=>'Description'],'fields'=>['name'=>['Role name'],'slug'=>['Slug'],'description'=>['Description','textarea']]],
            'programs'=>['table'=>'programs','title'=>'Programs','description'=>'NUCLICKS programs and pathways.','list'=>['name'=>'Program','total_hours'=>'Hours','academic_year'=>'Academic Year','status'=>'Status'],'fields'=>['name'=>['Program name'],'slug'=>['Slug'],'description'=>['Description','textarea'],'total_hours'=>['Total hours','number'],'school'=>['School'],'department'=>['Department'],'academic_year'=>['Academic year'],'status'=>['Status','select',['active'=>'Active','draft'=>'Draft','archived'=>'Archived']]]],
            'partners'=>['table'=>'partners','title'=>'Partners','description'=>'School, barangay, student organization, and community partners.','list'=>['name'=>'Partner','partner_type'=>'Type','contact_person'=>'Contact','status'=>'Status'],'fields'=>['name'=>['Partner name'],'partner_type'=>['Type'],'contact_person'=>['Contact person'],'email'=>['Email','email'],'phone'=>['Phone'],'logo_path'=>['Logo path'],'status'=>['Status','select',['active'=>'Active','inactive'=>'Inactive']]]],
            'barangays'=>['table'=>'barangays','title'=>'Barangays','description'=>'Barangay and community tracking records.','list'=>['name'=>'Barangay / Community','city'=>'City','province'=>'Province','partner_id'=>'Partner ID'],'fields'=>['name'=>['Barangay / Community'],'city'=>['City'],'province'=>['Province'],'partner_id'=>['Partner ID','number']]],
            'classes'=>['table'=>'classes','title'=>'Classes','description'=>'Class batches, assigned faculty/champions, partners, barangays, and status.','list'=>['class_code'=>'Code','name'=>'Class','schedule_text'=>'Schedule','status'=>'Status'],'fields'=>['program_id'=>['Program ID','number'],'partner_id'=>['Partner ID','number'],'barangay_id'=>['Barangay ID','number'],'faculty_id'=>['Faculty User ID','number'],'name'=>['Class name'],'class_code'=>['Class code'],'schedule_text'=>['Schedule notes'],'status'=>['Status','select',['active'=>'Active','completed'=>'Completed','archived'=>'Archived']]]],
            'registration_codes'=>['table'=>'registration_codes','title'=>'Registration Codes','description'=>'Manage class codes used for learner registration.','list'=>['code'=>'Code','class_id'=>'Class ID','learner_id'=>'Learner ID','status'=>'Status','expires_at'=>'Expires'],'fields'=>['code'=>['Code'],'class_id'=>['Class ID','number'],'learner_id'=>['Learner ID','number'],'status'=>['Status','select',['active'=>'Active','used'=>'Used','expired'=>'Expired','revoked'=>'Revoked']],'expires_at'=>['Expires at','datetime-local']]],
            'courses'=>['table'=>'courses','title'=>'Courses','description'=>'Manage official NUCLICKS courses and course cards.','list'=>['course_code'=>'Code','title'=>'Course','pathway_level'=>'Pathway','duration_hours'=>'Hours','status'=>'Status'],'fields'=>['category_id'=>['Category ID','number'],'course_code'=>['Course code'],'title'=>['Title'],'slug'=>['Slug'],'pathway_level'=>['Pathway level'],'level_label'=>['Level label'],'duration_hours'=>['Duration hours','number'],'course_type'=>['Course type'],'image_path'=>['Image filename'],'description'=>['Description','textarea'],'outcomes'=>['Learning outcomes','textarea'],'badge_name'=>['Badge eligibility'],'status'=>['Status','select',['published'=>'Published','draft'=>'Draft','archived'=>'Archived']],'sort_order'=>['Sort order','number']]],
            'modules'=>['table'=>'modules','title'=>'Learning Paths / Modules','description'=>'Manage course modules and lesson groups.','list'=>['course_id'=>'Course ID','title'=>'Module','sort_order'=>'Order','status'=>'Status'],'fields'=>['course_id'=>['Course ID','number'],'title'=>['Module title'],'description'=>['Description','textarea'],'sort_order'=>['Sort order','number'],'status'=>['Status','select',['published'=>'Published','unlocked'=>'Unlocked','locked'=>'Locked']]]],
            'lessons'=>['table'=>'lessons','title'=>'Lessons','description'=>'Reading pages, videos, activities, and lesson ordering.','list'=>['course_id'=>'Course ID','title'=>'Lesson','content_type'=>'Type','sort_order'=>'Order','status'=>'Status'],'fields'=>['course_id'=>['Course ID','number'],'module_id'=>['Module ID','number'],'title'=>['Lesson title'],'content_type'=>['Type','select',['reading'=>'Reading','video'=>'Video','activity'=>'Activity','download'=>'Download']],'content_summary'=>['Summary','textarea'],'content_body'=>['Reading body','textarea'],'video_url'=>['Video URL'],'sort_order'=>['Sort order','number'],'status'=>['Status','select',['published'=>'Published','draft'=>'Draft','archived'=>'Archived']]]],
            'materials'=>['table'=>'materials','title'=>'Materials','description'=>'Downloadable resources, external links, worksheets, and video resources.','list'=>['course_id'=>'Course ID','title'=>'Material','material_type'=>'Type','status'=>'Status'],'fields'=>['course_id'=>['Course ID','number'],'title'=>['Title'],'material_type'=>['Type','select',['document'=>'Document','video'=>'Video','link'=>'Link','file'=>'File','worksheet'=>'Worksheet']],'description'=>['Description','textarea'],'file_path'=>['File path'],'external_url'=>['External URL'],'status'=>['Status','select',['published'=>'Published','draft'=>'Draft','archived'=>'Archived']]]],
            'class_course_contents'=>['table'=>'class_course_contents','title'=>'Class Content','description'=>'Manage class-specific readings, videos, links, and lesson instructions.','list'=>['class_id'=>'Class ID','course_id'=>'Course ID','lesson_id'=>'Lesson ID','title'=>'Content','status'=>'Status'],'fields'=>['class_id'=>['Class ID','number'],'course_id'=>['Course ID','number'],'lesson_id'=>['Lesson ID','number'],'title'=>['Title'],'content_type'=>['Type','select',['reading'=>'Reading','video'=>'Video','activity'=>'Activity','resource'=>'Resource']],'content_body'=>['Instructions','textarea'],'video_url'=>['Video URL'],'external_url'=>['External URL'],'sort_order'=>['Sort order','number'],'status'=>['Status','select',['published'=>'Published','draft'=>'Draft','archived'=>'Archived']]]],
            'assessments'=>['table'=>'assessments','title'=>'Assessments','description'=>'Course quizzes and final assessments.','list'=>['course_id'=>'Course ID','title'=>'Assessment','passing_score'=>'Passing','status'=>'Status'],'fields'=>['course_id'=>['Course ID','number'],'title'=>['Assessment title'],'description'=>['Description','textarea'],'passing_score'=>['Passing score','number'],'status'=>['Status','select',['published'=>'Published','draft'=>'Draft','archived'=>'Archived']]]],
            'assessment_questions'=>['table'=>'assessment_questions','title'=>'Assessment Questions','description'=>'Question builder for course assessments.','list'=>['assessment_id'=>'Assessment ID','question_text'=>'Question','points'=>'Points','status'=>'Status'],'fields'=>['assessment_id'=>['Assessment ID','number'],'question_text'=>['Question','textarea'],'points'=>['Points','number'],'sort_order'=>['Sort order','number'],'status'=>['Status','select',['published'=>'Published','draft'=>'Draft','archived'=>'Archived']]]],
            'assessment_choices'=>['table'=>'assessment_choices','title'=>'Answer Choices','description'=>'Answer choices and correct-answer selector.','list'=>['question_id'=>'Question ID','choice_text'=>'Choice','is_correct'=>'Correct'],'fields'=>['question_id'=>['Question ID','number'],'choice_text'=>['Choice text'],'is_correct'=>['Correct?','select',['0'=>'No','1'=>'Yes']]]],
            'pretest_questions'=>self::bankConfig('pretest_questions','Pre-test Bank'),
            'posttest_questions'=>self::bankConfig('posttest_questions','Post-test Bank'),
            'reflections'=>['table'=>'self_reflection_questions','title'=>'Reflection Prompts','description'=>'Written reflection prompts separated from quizzes.','list'=>['course_id'=>'Course ID','question_text'=>'Prompt','min_words'=>'Min words','status'=>'Status'],'fields'=>['course_id'=>['Course ID','number'],'question_text'=>['Prompt','textarea'],'min_words'=>['Minimum words','number'],'status'=>['Status','select',['published'=>'Published','draft'=>'Draft','archived'=>'Archived']]]],
            'reflection_submissions'=>['table'=>'self_reflection_submissions','title'=>'Reflection Submissions','description'=>'Learner reflection review records.','list'=>['learner_id'=>'Learner ID','course_id'=>'Course ID','status'=>'Status','score'=>'Score','checked_by'=>'Checked by'],'fields'=>['question_id'=>['Question ID','number'],'learner_id'=>['Learner ID','number'],'course_id'=>['Course ID','number'],'answer_text'=>['Answer','textarea'],'status'=>['Status','select',['pending'=>'Pending','reviewed'=>'Reviewed','needs_revision'=>'Needs Revision','graded'=>'Graded']],'score'=>['Score','number'],'faculty_feedback'=>['Faculty feedback','textarea'],'checked_by'=>['Checked by','number']]],
            'projects'=>['table'=>'final_projects','title'=>'Final Project Requirements','description'=>'Course final project requirements and submission rules.','list'=>['course_id'=>'Course ID','title'=>'Project','accepted_submission_type'=>'Accepted Type','status'=>'Status'],'fields'=>['course_id'=>['Course ID','number'],'title'=>['Title'],'instructions'=>['Instructions','textarea'],'accepted_submission_type'=>['Accepted submission type'],'status'=>['Status','select',['published'=>'Published','draft'=>'Draft','archived'=>'Archived']]]],
            'project_submissions'=>['table'=>'final_project_submissions','title'=>'Final Project Submissions','description'=>'Learner final project submissions, review status, and faculty feedback.','list'=>['learner_id'=>'Learner ID','course_id'=>'Course ID','submission_type'=>'Type','status'=>'Status','score'=>'Score'],'fields'=>['final_project_id'=>['Requirement ID','number'],'learner_id'=>['Learner ID','number'],'course_id'=>['Course ID','number'],'submission_type'=>['Type'],'file_path'=>['File path'],'external_link'=>['External link'],'github_link'=>['GitHub link'],'notes'=>['Notes','textarea'],'status'=>['Status','select',['submitted'=>'Submitted','under_review'=>'Under Review','needs_revision'=>'Needs Revision','approved'=>'Approved','rejected'=>'Rejected','graded'=>'Graded']],'score'=>['Score','number'],'faculty_feedback'=>['Feedback','textarea'],'checked_by'=>['Checked by','number']]],
            'badges'=>['table'=>'badges','title'=>'Badges','description'=>'Digital Explorer, Specialist, Innovator, and NDLA badges.','list'=>['name'=>'Badge','badge_type'=>'Type','criteria'=>'Criteria'],'fields'=>['name'=>['Badge name'],'badge_type'=>['Type'],'description'=>['Description','textarea'],'image_path'=>['Image path'],'criteria'=>['Criteria','textarea']]],
            'certificates'=>['table'=>'certificates','title'=>'Certificates','description'=>'Certificate verification records.','list'=>['certificate_code'=>'Certificate Code','learner_id'=>'Learner ID','status'=>'Status','issued_at'=>'Issued'],'fields'=>['certificate_code'=>['Certificate code'],'learner_id'=>['Learner ID','number'],'course_id'=>['Course ID','number'],'badge_id'=>['Badge ID','number'],'status'=>['Status','select',['verified'=>'Verified','invalid'=>'Invalid','revoked'=>'Revoked']],'issued_by'=>['Issued by'],'issued_at'=>['Issued at','datetime-local']]],
            'surveys'=>['table'=>'surveys','title'=>'Surveys','description'=>'Program survey builder and feedback forms.','list'=>['title'=>'Survey','status'=>'Status','updated_at'=>'Updated'],'fields'=>['title'=>['Survey title'],'description'=>['Description','textarea'],'status'=>['Status','select',['published'=>'Published','draft'=>'Draft','archived'=>'Archived']]]],
            'reports'=>['table'=>'reports','title'=>'Reports','description'=>'Saved reports, exports, and analytics records.','list'=>['title'=>'Report','report_type'=>'Type','generated_by'=>'Generated by','created_at'=>'Created'],'fields'=>['title'=>['Report title'],'report_type'=>['Type'],'summary'=>['Summary','textarea'],'generated_by'=>['Generated by','number']]],
            'activity_logs'=>['table'=>'activity_logs','title'=>'Audit Logs','description'=>'Security and platform activity trail.','readonly'=>true,'list'=>['user_id'=>'User ID','action'=>'Action','details'=>'Details','created_at'=>'Created'],'fields'=>[]],
            'notifications'=>['table'=>'notifications','title'=>'Notifications','description'=>'Learner, faculty, admin, and partner notifications.','list'=>['user_id'=>'User ID','title'=>'Title','message'=>'Message','created_at'=>'Created'],'fields'=>['user_id'=>['User ID','number'],'title'=>['Title'],'message'=>['Message','textarea']]],
            'feedback'=>['table'=>'feedback','title'=>'Feedback','description'=>'Faculty feedback to learners.','list'=>['learner_id'=>'Learner','faculty_id'=>'Faculty','course_id'=>'Course','feedback_type'=>'Type'],'fields'=>['learner_id'=>['Learner ID','number'],'faculty_id'=>['Faculty ID','number'],'course_id'=>['Course ID','number'],'message'=>['Message','textarea'],'feedback_type'=>['Type']]],
            'backup_records'=>['table'=>'backup_records','title'=>'Backup Records','description'=>'Backup and restore history.','list'=>['backup_name'=>'Backup','backup_type'=>'Type','status'=>'Status','created_at'=>'Created'],'fields'=>['backup_name'=>['Backup name'],'backup_type'=>['Type','select',['manual'=>'Manual','scheduled'=>'Scheduled','pre-deployment'=>'Pre-deployment','restore-point'=>'Restore point']],'file_path'=>['File path'],'status'=>['Status','select',['created'=>'Created','verified'=>'Verified','restored'=>'Restored','failed'=>'Failed']],'notes'=>['Notes','textarea'],'created_by'=>['Created by','number']]],
            'settings'=>['table'=>'settings','title'=>'Settings','description'=>'Platform-level settings.','list'=>['setting_key'=>'Key','setting_value'=>'Value','updated_at'=>'Updated'],'fields'=>['setting_key'=>['Setting key'],'setting_value'=>['Setting value','textarea']]],
            'evaluations'=>['table'=>'evaluations','title'=>'Evaluations','description'=>'Program evaluation records and files.','list'=>['title'=>'Evaluation','file_path'=>'File','created_at'=>'Created'],'fields'=>['title'=>['Title'],'description'=>['Description','textarea'],'file_path'=>['File path']]],
        ];
    }

    private static function userConfig(string $title, string $slug): array {
        return ['table'=>'users','title'=>$title,'description'=>'Approved, pending, and archived account records.','where'=>"role_id=(SELECT id FROM roles WHERE slug='{$slug}')",'list'=>['name'=>'Name','email'=>'Email','status'=>'Status','community'=>'Community','updated_at'=>'Updated'],'fields'=>['name'=>['Name'],'email'=>['Email','email'],'password'=>['Password','password'],'status'=>['Status','select',['pending'=>'Pending','approved'=>'Approved','declined'=>'Declined','suspended'=>'Suspended']],'community'=>['Community'],'contact_number'=>['Contact number'],'focus_area'=>['Focus area']],'fixed'=>['role_id_sql'=>"(SELECT id FROM roles WHERE slug='{$slug}')"]];
    }

    private static function bankConfig(string $table, string $title): array {
        return ['table'=>$table,'title'=>$title,'description'=>$title.' for learner assessments and review.','list'=>['category'=>'Category','question_text'=>'Question','correct_option'=>'Answer','difficulty'=>'Difficulty','status'=>'Status'],'fields'=>['category'=>['Category'],'question_text'=>['Question','textarea'],'option_a'=>['Option A'],'option_b'=>['Option B'],'option_c'=>['Option C'],'option_d'=>['Option D'],'correct_option'=>['Correct answer','select',['A'=>'A','B'=>'B','C'=>'C','D'=>'D']],'difficulty'=>['Difficulty','select',['easy'=>'Easy','medium'=>'Medium','hard'=>'Hard']],'status'=>['Status','select',['published'=>'Published','draft'=>'Draft','archived'=>'Archived']],'created_by'=>['Created by','number']]];
    }

    public static function render(string $key, string $role='admin', ?string $overrideTitle=null): void {
        $cfg = self::configs()[$key] ?? null;
        if (!$cfg) { render_app('Missing Management Page','<div class="empty">This management page is not configured.</div>',$role); return; }
        self::handle($cfg);
        $title = $overrideTitle ?: $cfg['title'];
        $rows = self::rows($cfg);
        $content = self::workspace($key, $cfg, $rows, $title);
        render_app($title, $content, $role);
    }

    private static function handle(array $cfg): void {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST' || !empty($cfg['readonly'])) return;
        $pdo = Database::pdo(); $table = $cfg['table']; $action = $_POST['action'] ?? 'create'; $id = (int)($_POST['id'] ?? 0);
        if ($action === 'archive' || $action === 'delete') {
            if ($id > 0) {
                if (self::hasColumn($table,'status')) $pdo->prepare("UPDATE {$table} SET status='archived' WHERE id=?")->execute([$id]);
                else $pdo->prepare("DELETE FROM {$table} WHERE id=?")->execute([$id]);
                app_log($table.'_'.$action, ucfirst($action).' record '.$id, (int)(Auth::user()['id'] ?? 0));
                flash('Saved successfully.', 'success');
            }
            redirect(current_app_path());
        }
        $data = [];
        foreach ($cfg['fields'] as $name=>$meta) {
            if ($name === 'password') continue;
            $val = $_POST[$name] ?? null;
            if ($val === '') $val = null;
            $data[$name] = $val;
        }
        if ($table === 'courses') {
            if (empty($data['slug']) && !empty($data['title'])) $data['slug'] = strtolower(trim(preg_replace('/[^a-z0-9]+/','-', $data['title']), '-'));
            if (!empty($_FILES['course_image']['name']) && (int)($_FILES['course_image']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
                $upload = self::storeCourseImage($_FILES['course_image']);
                if ($upload !== null) $data['image_path'] = $upload;
            }
        }
        if ($table === 'users') {
            if (!empty($cfg['fixed']['role_id_sql'])) $data['role_id'] = new SqlExpression($cfg['fixed']['role_id_sql']);
            if ($action === 'create') $data['password_hash'] = password_hash($_POST['password'] ?: 'password123', PASSWORD_DEFAULT);
        }
        if ($action === 'update' && $id > 0) {
            if ($table === 'users' && !empty($_POST['password'])) $data['password_hash'] = password_hash($_POST['password'], PASSWORD_DEFAULT);
            self::update($table, $id, $data);
            app_log($table.'_update', 'Updated item '.$id, (int)(Auth::user()['id'] ?? 0));
            flash('Saved successfully.', 'success');
        } else {
            if ($table === 'users' && empty($data['password_hash'])) $data['password_hash'] = password_hash('password123', PASSWORD_DEFAULT);
            self::insert($table, $data);
            app_log($table.'_create', 'Added item in '.$table, (int)(Auth::user()['id'] ?? 0));
            flash('Added successfully.', 'success');
        }
        redirect(current_app_path());
    }

    private static function storeCourseImage(array $file): ?string {
        $maxMb = max(1, (int)env_value('UPLOAD_MAX_SIZE_MB', '5'));
        $maxBytes = $maxMb * 1024 * 1024;
        $allowedMimeTypes = ['image/jpeg', 'image/png', 'image/webp'];
        $check = validate_upload($file, $allowedMimeTypes, $maxBytes);
        if (!$check['ok']) { flash($check['error'], 'warning'); return null; }
        $mimeToExt = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
        $ext = $mimeToExt[$check['mime']] ?? 'jpg';
        $dir = dirname(__DIR__) . '/public/uploads/course-images';
        if (!is_dir($dir)) @mkdir($dir, 0775, true);
        $name = 'course-' . date('YmdHis') . '-' . bin2hex(random_bytes(4)) . '.' . $ext;
        $target = $dir . '/' . $name;
        if (!move_uploaded_file((string)$file['tmp_name'], $target)) { flash('Course image could not be saved. Please try again.', 'warning'); return null; }
        return 'uploads/course-images/' . $name;
    }

    private static function insert(string $table, array $data): void {
        $cols = array_keys($data); $vals=[]; $params=[];
        foreach($data as $v){ if($v instanceof SqlExpression){$vals[]=(string)$v;} else {$vals[]='?'; $params[]=$v;} }
        Database::pdo()->prepare("INSERT INTO {$table} (".implode(',',$cols).") VALUES (".implode(',',$vals).")")->execute($params);
    }
    private static function update(string $table, int $id, array $data): void {
        $sets=[]; $params=[];
        foreach($data as $k=>$v){ if($v instanceof SqlExpression){$sets[]="$k=".(string)$v;} else {$sets[]="$k=?"; $params[]=$v;} }
        if(!$sets) return; $params[]=$id;
        Database::pdo()->prepare("UPDATE {$table} SET ".implode(',',$sets)." WHERE id=?")->execute($params);
    }
    private static function hasColumn(string $table, string $column): bool {
        static $cache=[]; $key=$table.'.'.$column; if(isset($cache[$key])) return $cache[$key];
        $s=Database::pdo()->prepare('SHOW COLUMNS FROM `'.$table.'` LIKE ?'); $s->execute([$column]); return $cache[$key]=(bool)$s->fetch();
    }
    private static function rows(array $cfg): array {
        $sql = 'SELECT * FROM '.$cfg['table'];
        if (!empty($cfg['where'])) $sql .= ' WHERE '.$cfg['where'];
        $sql .= ' ORDER BY id DESC LIMIT 200';
        return Database::pdo()->query($sql)->fetchAll();
    }

    private static function workspace(string $key, array $cfg, array $rows, string $title): string {
        $tableId = 'table_'.$key;
        $html = '<div class="section-title"><div><h1>'.e($title).'</h1><p>'.e($cfg['description'] ?? 'Manage this section in NUCLICKS.').'</p></div><div class="actions">'.(empty($cfg['readonly'])?'<button class="btn btn-gold" type="button" data-drawer-open="#drawer_'.$key.'">Add New</button>':'').'<button class="btn btn-soft" data-export="#'.$tableId.'" type="button">Export CSV</button><button class="btn btn-soft" data-print type="button">Print / Save PDF</button></div></div>';
        $html .= '<div class="data-card"><div class="toolbar"><div class="left"><input data-table-search="#'.$tableId.'" placeholder="Search this list"><select><option>All statuses</option><option>Active</option><option>Pending</option><option>Archived</option></select><button class="btn btn-soft" type="button" data-density="#'.$tableId.'">Comfortable / Compact</button><button class="btn btn-soft" type="button" data-card-view="#'.$tableId.'">Card view</button></div><div class="right"><span class="pill">'.count($rows).' items</span></div></div><div class="table-scroll"><table id="'.$tableId.'" class="data-table responsive"><thead><tr>';
        foreach($cfg['list'] as $col=>$label) $html.='<th>'.e($label).'</th>';
        $html.='<th class="action-cell">Actions</th></tr></thead><tbody>';
        if(!$rows){ $html.='<tr><td colspan="'.(count($cfg['list'])+1).'"><div class="empty"><strong>Nothing here yet.</strong><br>Add the first item to start building this section.</div></td></tr>'; }
        foreach($rows as $row){ $html.='<tr>'; foreach($cfg['list'] as $col=>$label){ $val=$row[$col] ?? ''; $class=''; if($col==='status') $val='<span class="status '.badge_class((string)$val).'">'.e((string)$val).'</span>'; else $val='<span class="cell-clamp">'.e((string)$val).'</span>'; $html.='<td data-label="'.e($label).'">'.$val.'</td>'; }
            $json=e(json_encode(array_intersect_key($row, $cfg['fields'] + ['id'=>1]), JSON_HEX_APOS|JSON_HEX_AMP|JSON_HEX_TAG|JSON_HEX_QUOT));
            $html.='<td data-label="Actions"><div class="actions">'.(empty($cfg['readonly'])?'<button class="btn btn-soft" type="button" data-edit-json="'.$json.'" data-target="#form_'.$key.'">Edit</button><form method="post" data-confirm="Archive this item?">'.Csrf::field().'<input type="hidden" name="action" value="archive"><input type="hidden" name="id" value="'.(int)$row['id'].'"><button class="btn btn-danger" type="submit">Archive</button></form>':'<span class="pill">View only</span>').'</div></td></tr>'; }
        $html.='</tbody></table></div></div>';
        if(empty($cfg['readonly'])) $html .= self::drawer($key,$cfg);
        return $html;
    }
    private static function drawer(string $key, array $cfg): string {
        $enctype = $key === 'courses' ? ' enctype="multipart/form-data"' : '';
        $html='<div class="drawer-backdrop" id="drawer_'.$key.'"><aside class="drawer"><button class="drawer-close" type="button" data-drawer-close>×</button><h2>'.e($cfg['title']).'</h2><p class="muted">Add or edit this item. Complete the required details before saving.</p><form id="form_'.$key.'" method="post" class="grid"'.$enctype.'>'.Csrf::field().'<input type="hidden" name="action" value="create"><input type="hidden" name="id" value="">';
        foreach($cfg['fields'] as $name=>$meta){ $label=$meta[0] ?? ucfirst($name); $type=$meta[1] ?? 'text'; $opts=$meta[2] ?? null; $html.='<div><label>'.e($label).'</label>'; if($type==='textarea') $html.='<textarea name="'.e($name).'" rows="4"></textarea>'; elseif($type==='select' && is_array($opts)){ $html.='<select name="'.e($name).'">'; foreach($opts as $v=>$l)$html.='<option value="'.e((string)$v).'">'.e((string)$l).'</option>'; $html.='</select>'; } else { $inputType=in_array($type,['number','email','password','datetime-local'],true)?$type:'text'; $html.='<input type="'.$inputType.'" name="'.e($name).'">'; } if($key==='courses' && $name==='image_path') $html.='<small class="muted">Use an existing image filename or upload a new course image below.</small>'; $html.='</div>'; }
        if ($key === 'courses') $html .= '<div><label>Upload course image</label><input type="file" name="course_image" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"><small class="muted">JPG, PNG, or WebP. Recommended size: 1200 × 720 px. Maximum size follows UPLOAD_MAX_SIZE_MB in .env.</small></div>';
        $html.='<div class="actions"><button class="btn btn-gold" type="submit">Save</button><button class="btn btn-soft" type="button" data-drawer-close>Cancel</button></div></form></aside></div>';
        return $html;
    }
}
final class SqlExpression { public function __construct(private string $sql){} public function __toString(): string { return $this->sql; } }
