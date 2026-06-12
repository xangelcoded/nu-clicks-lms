<?php
$root = dirname(__DIR__);
$required = [
 'public/index.php','public/login.php','public/register.php',
 'database/nuclicks_production.sql','database/nuclicks_schema.sql','database/nuclicks_seed.sql','database/nuclicks_seed_demo.sql','database/nuclicks_client_demo.sql','database/nuclicks_reset.sql','database/nuclicks_reset_local.sql','database/migrations/001_initial_schema.sql','database/migrations/002_demo_seed.sql','database/backup/README.md',
 'app/Database.php','app/Auth.php','app/Model.php','app/Crud.php','app/Csrf.php','app/helpers.php','public/css/styles.css','public/js/app.js','public/api/registration-code.php',
 '.env.example','.gitignore','Dockerfile','render.yaml','README.md','TEAMMATE_README.md','CHANGELOG.md','SECURITY.md','CONTRIBUTING.md','CODE_OF_CONDUCT.md','LICENSE',
 'docs/CLIENT_HANDOFF_GUIDE.md','docs/CLIENT_TESTING_GUIDE.md','docs/DATABASE_GUIDE.md','docs/PRODUCTION_DATABASE_GUIDE.md','docs/DEPLOYMENT_GUIDE.md','docs/PHP_MYSQL_HOSTING_GUIDE.md','docs/RENDER_DEPLOYMENT_GUIDE.md','docs/NETLIFY_FRONTEND_GUIDE.md','docs/HUGGINGFACE_SPACES_GUIDE.md','docs/GITHUB_UPLOAD_GUIDE.md','docs/TEAM_COLLABORATION_GUIDE.md','docs/QA_CHECKLIST.md','docs/PRESENTATION_FLOW.md','docs/FINAL_CLIENT_READY_REPORT.md','docs/FINAL_HANDOFF_NOTES.md','docs/FINAL_QA_AUDIT_REPORT.md'
];
foreach($required as $file){ if(!file_exists($root.'/'.$file)){ fwrite(STDERR,"Missing file: $file\n"); exit(1); }}
if(file_exists($root.'/.env')){ fwrite(STDERR,"Do not include .env in GitHub/client-ready handoff package. Use .env.example instead.\n"); exit(1); }

// Runtime smoke test: bootstrap + layout must be loadable together with no duplicate function declarations.
// Run from a temp file instead of `php -r` because Windows escapeshellarg() strips double quotes.
$smoke = '<?php $_SERVER["REQUEST_METHOD"]="GET"; $_SERVER["SCRIPT_NAME"]="/nu-clicks-lms/public/index.php"; require '.var_export($root.'/app/bootstrap.php', true).'; require '.var_export($root.'/app/layout.php', true).'; echo "ok";';
$smokeFile = tempnam(sys_get_temp_dir(), 'nuclicks_smoke_');
file_put_contents($smokeFile, $smoke);
exec('php '.escapeshellarg($smokeFile).' 2>&1', $out, $code);
unlink($smokeFile);
if ($code !== 0 || trim(implode("\n", $out)) !== 'ok') { fwrite(STDERR, "Runtime bootstrap/layout smoke test failed:\n".implode("\n", $out)."\n"); exit(1); }

// Duplicate function definitions in app/ are a common PHP fatal-error source.
$functionNames = [];
$duplicates = [];
foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root.'/app', FilesystemIterator::SKIP_DOTS)) as $appFile) {
    if ($appFile->getExtension() !== 'php') continue;
    $body = file_get_contents($appFile->getPathname());
    if (preg_match_all('/^\s*function\s+([A-Za-z_][A-Za-z0-9_]*)\s*\(/m', $body, $matches)) {
        foreach ($matches[1] as $fn) {
            if (isset($functionNames[$fn])) $duplicates[] = $fn.' in '.$appFile->getFilename().' and '.$functionNames[$fn];
            $functionNames[$fn] = $appFile->getFilename();
        }
    }
}
if ($duplicates) { fwrite(STDERR, "Duplicate function declaration risk: ".implode('; ', $duplicates)."\n"); exit(1); }

$it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS));
foreach($it as $file){
    $path = $file->getPathname();
    if(str_contains($path, DIRECTORY_SEPARATOR.'.git'.DIRECTORY_SEPARATOR)) continue;
    if($file->getExtension()==='php'){
        $cmd='php -l '.escapeshellarg($path).' 2>&1'; $out=[]; exec($cmd,$out,$code); if($code!==0){ fwrite(STDERR, implode("\n",$out)."\n"); exit(1); }
    }
}
$sql = file_get_contents($root.'/database/nuclicks_production.sql');
$schema = file_get_contents($root.'/database/nuclicks_schema.sql');
$seed = file_get_contents($root.'/database/nuclicks_seed.sql');
$clientDemo = file_get_contents($root.'/database/nuclicks_client_demo.sql');
$tables = ['roles','users','user_profiles','programs','partners','barangays','classes','class_learners','class_sessions','registration_codes','course_categories','courses','modules','lessons','materials','class_course_contents','enrollments','progress_records','assessments','assessment_questions','assessment_choices','assessment_attempts','assessment_answers','scores','pretest_questions','pretest_attempts','posttest_questions','posttest_attempts','self_reflection_questions','self_reflection_submissions','final_projects','final_project_submissions','feedback','badges','user_badges','certificates','surveys','survey_questions','survey_responses','evaluations','notifications','reports','activity_logs','backup_records','settings'];
foreach($tables as $t){ if(!preg_match('/CREATE TABLE(?: IF NOT EXISTS)?\s+`?'.preg_quote($t,'/').'`?/i',$schema)){ fwrite(STDERR,"Missing table $t in schema\n"); exit(1); }}
foreach(['admin@nuclicks.edu','faculty@nuclicks.edu','learner@nuclicks.edu','partner@nuclicks.edu','NUC-BCL-2026-0001'] as $needle){ if(strpos($sql,$needle)===false || strpos($seed,$needle)===false || strpos($clientDemo,$needle)===false){ fwrite(STDERR,"Missing seed value $needle\n"); exit(1); }}
$pre = substr_count($sql, 'Pre-test '); $post = substr_count($sql, 'Post-test ');
if($pre < 100 || $post < 100){ fwrite(STDERR,"Question bank count too low: pre=$pre post=$post\n"); exit(1); }
// Pure-PHP substring search (shell grep is unavailable on Windows, where it silently skipped these checks).
function files_containing(string $needle, array $paths): array {
    $hits = [];
    foreach ($paths as $path) {
        if (is_file($path)) {
            if (str_contains((string)file_get_contents($path), $needle)) $hits[] = $path;
            continue;
        }
        if (!is_dir($path)) continue;
        foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($path, FilesystemIterator::SKIP_DOTS)) as $f) {
            $p = $f->getPathname();
            if (str_contains($p, DIRECTORY_SEPARATOR.'.git'.DIRECTORY_SEPARATOR) || str_ends_with($p, '.zip')) continue;
            if (str_contains((string)file_get_contents($p), $needle)) $hits[] = $p;
        }
    }
    return $hits;
}
foreach(['prepared for backend','ready for backend','No records yet. Data appears','Database-backed</h2><p>This management page','Import database/nuclicks_production.sql','Database connection is not ready','Video placeholder','Resource placeholders','Support email placeholder','QR placeholders'] as $bad){
  $hits = files_containing($bad, [$root.'/public', $root.'/app']);
  if($hits){ fwrite(STDERR,"Placeholder text found: $bad in ".implode(', ', $hits)."\n"); exit(1); }}
$forbidden = [
  'nu-clicks-lms/public/nu-clicks-lms/public',
  "base_url('nu-clicks-lms/public",
  "base_url('/nu-clicks-lms/public",
  'APP_URL=http://localhost/nu-clicks-lms/public/'
];
foreach ($forbidden as $bad) {
  $hits = files_containing($bad, [$root.'/app', $root.'/public', $root.'/.env.example']);
  if($hits){ fwrite(STDERR,"Forbidden duplicated path or unsafe base URL found: $bad in ".implode(', ', $hits)."\n"); exit(1); }
}
$_SERVER['SCRIPT_NAME'] = '/nu-clicks-lms/public/admin/course-management.php';
$_SERVER['REQUEST_URI'] = '/nu-clicks-lms/public/admin/course-management.php';
require_once $root.'/app/helpers.php';
$expected = 'http://localhost/nu-clicks-lms/public/admin/course-management.php';
foreach (['admin/course-management.php','/nu-clicks-lms/public/admin/course-management.php','nu-clicks-lms/public/admin/course-management.php','http://localhost/nu-clicks-lms/public/admin/course-management.php'] as $path) {
  if (base_url($path) !== $expected) { fwrite(STDERR,"base_url normalization failed for $path. Got ".base_url($path)."\n"); exit(1); }
}
if (current_app_path() !== 'admin/course-management.php') { fwrite(STDERR,"current_app_path normalization failed\n"); exit(1); }
// Root-hosted deployments (Docker/Render/Spaces): an origin-only APP_URL must not inherit /admin from SCRIPT_NAME.
$_ENV['APP_URL'] = 'http://localhost:8080';
$_SERVER['SCRIPT_NAME'] = '/admin/dashboard.php';
$_SERVER['REQUEST_URI'] = '/admin/dashboard.php';
if (base_url('login.php') !== 'http://localhost:8080/login.php') { fwrite(STDERR,"base_url failed for origin-only APP_URL. Got ".base_url('login.php')."\n"); exit(1); }
if (base_url('admin/dashboard.php') !== 'http://localhost:8080/admin/dashboard.php') { fwrite(STDERR,"base_url failed for origin-only APP_URL admin path. Got ".base_url('admin/dashboard.php')."\n"); exit(1); }
if (current_app_path() !== 'admin/dashboard.php') { fwrite(STDERR,"current_app_path failed for origin-only APP_URL\n"); exit(1); }
unset($_ENV['APP_URL']);
$out=[]; exec('node --check '.escapeshellarg($root.'/public/js/app.js').' 2>&1',$out,$code); if($code!==0){ fwrite(STDERR,implode("\n",$out)."\n"); exit(1); }
$env = file_get_contents($root.'/.env.example');
foreach(['BACKEND_API_URL','APP_ENV=local','APP_DEBUG=false','UPLOAD_MAX_SIZE_MB','SESSION_TIMEOUT_MINUTES'] as $needle){ if(strpos($env,$needle)===false){ fwrite(STDERR,"Missing env example value: $needle\n"); exit(1); }}
if (!str_contains(file_get_contents($root.'/docs/NETLIFY_FRONTEND_GUIDE.md'), 'does not directly run the full PHP/MySQL')) { fwrite(STDERR, "Netlify limitation note missing\n"); exit(1); }
if (!str_contains(file_get_contents($root.'/docs/HUGGINGFACE_SPACES_GUIDE.md'), 'not the recommended main production host')) { fwrite(STDERR, "Hugging Face limitation note missing\n"); exit(1); }
if (!str_contains(file_get_contents($root.'/docs/RENDER_DEPLOYMENT_GUIDE.md'), 'external MySQL-compatible database')) { fwrite(STDERR, "Render external database note missing\n"); exit(1); }
echo "NUCLICKS client-ready handoff QA check passed.\n";
