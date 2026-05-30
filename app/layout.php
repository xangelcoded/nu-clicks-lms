<?php
declare(strict_types=1);

function asset_url(string $path): string { return base_url('assets/' . ltrim($path, '/')); }
function image_url(string $file): string {
    $file = trim(str_replace('\\', '/', $file));
    if ($file === '') return base_url('assets/images/course-computer.png');
    if (preg_match('#^https?://#i', $file)) return $file;
    $file = ltrim($file, '/');
    if (str_starts_with($file, 'assets/img/')) $file = 'assets/images/' . substr($file, strlen('assets/img/'));
    if (str_starts_with($file, 'assets/images/')) return base_url($file);
    if (str_starts_with($file, 'storage/') || str_starts_with($file, 'uploads/')) return base_url($file);
    return base_url('assets/images/' . $file);
}
function course_image_url(?string $file): string { return image_url($file ?: 'course-computer.png'); }

function flash_markup(): string {
    $f = flash();
    if (!$f) return '';
    return '<div class="flash ' . e($f['type']) . '" role="status" aria-live="polite">' . e($f['message']) . '</div>';
}

function public_header(): string {
    $logo = image_url('logo.png');
    return '<header class="site-header"><div class="container nav-shell"><a class="brand" href="'.base_url('index.php').'"><img src="'.$logo.'" alt="NUCLICKS logo"><span>NUCLICKS<small>Digital Literacy LMS</small></span></a><nav class="public-nav" data-public-nav><a class="nav-link" href="'.base_url('index.php').'">Home</a><div class="dropdown"><button class="dropdown-btn" type="button" aria-haspopup="true" aria-expanded="false">About ▾</button><div class="dropdown-menu"><a href="'.base_url('pages/about.php').'">About NUCLICKS</a><a href="'.base_url('pages/about.php#history').'">History</a><a href="'.base_url('pages/how-it-works.php').'">How It Works</a><a href="'.base_url('pages/about.php#partners').'">Partners</a><a href="'.base_url('pages/contact.php').'">Contact</a></div></div><a class="nav-link" href="'.base_url('pages/courses.php').'">Courses</a><div class="dropdown"><button class="dropdown-btn" type="button" aria-haspopup="true" aria-expanded="false">Certificates ▾</button><div class="dropdown-menu"><a href="'.base_url('pages/certificates.php').'">Certificates and Badges</a><a href="'.base_url('pages/verify-certificate.php').'">Verify Certificate</a></div></div><button class="nav-link" type="button" data-accessibility>Accessibility</button></nav><div class="nav-actions"><button class="menu-toggle" type="button" data-menu-toggle>Menu</button><a class="btn btn-soft" href="'.base_url('login.php').'">Login</a><a class="btn btn-gold" href="'.base_url('register.php').'">Register</a></div></div></header>';
}

function accessibility_panel(): string {
    return '<div class="accessibility-panel" data-accessibility-panel role="dialog" aria-label="Accessibility options"><strong>Accessibility Options</strong><p class="muted">Adjust the interface for easier reading and keyboard use.</p><div class="grid" style="gap:8px;margin-top:10px"><button class="btn btn-soft" type="button" data-big-text>Increase text size</button><button class="btn btn-soft" type="button" data-high-contrast>High contrast mode</button><button class="btn btn-soft" type="button" data-reduce-motion>Reduce motion</button><button class="btn btn-soft" type="button" data-keyboard-help>Keyboard navigation help</button></div></div>';
}

function public_footer(): string {
    return '<footer class="footer"><div class="container footer-grid"><div><a class="brand" href="'.base_url('index.php').'"><img src="'.image_url('logo.png').'" alt="NUCLICKS logo"><span>NUCLICKS<small>Click to Transform ALS Learning</small></span></a><p>Community-driven digital literacy and empowerment platform for ALS learners and partner communities.</p></div><div><h3>Program</h3><a href="'.base_url('pages/about.php').'">About</a><a href="'.base_url('pages/courses.php').'">Courses</a><a href="'.base_url('pages/how-it-works.php').'">How It Works</a></div><div><h3>Support</h3><a href="'.base_url('pages/help-center.php').'">Help Center</a><a href="'.base_url('pages/contact.php').'">Contact</a><a href="'.base_url('pages/verify-certificate.php').'">Verify Certificate</a></div><div><h3>Legal</h3><a href="'.base_url('pages/privacy.php').'">Privacy</a><a href="'.base_url('pages/terms.php').'">Terms</a><a href="'.base_url('pages/faq.php').'">FAQ</a></div></div></footer>';
}

function render_public(string $title, string $content, string $description = 'NUCLICKS Mini LMS for community computer literacy training.'): void {
    echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="description" content="'.e($description).'"><meta name="theme-color" content="#00205B"><meta property="og:title" content="'.e($title).' | NUCLICKS"><meta property="og:description" content="'.e($description).'"><meta property="og:type" content="website"><meta property="og:image" content="'.image_url('campus-wide.png').'"><meta name="twitter:card" content="summary_large_image"><title>'.e($title).' | NUCLICKS</title><link rel="icon" href="'.image_url('favicon.png').'" type="image/png"><link rel="manifest" href="'.base_url('manifest.webmanifest').'"><link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Space+Grotesk:wght@600;700;800&display=swap" rel="stylesheet"><link rel="stylesheet" href="'.base_url('css/styles.css').'"></head><body><a href="#main" class="skip-link">Skip to content</a>'.public_header().flash_markup().'<main id="main">'.$content.'</main>'.public_footer().accessibility_panel().'<script src="'.base_url('js/app.js').'"></script></body></html>';
}

function nav_items(string $role): array {
    return [
        'learner'=>[
            ['Dashboard','learner/dashboard.php'],['Browse Courses','learner/browse-courses.php'],['My Courses','learner/my-courses.php'],['Journey','learner/journey.php'],['Assessment','learner/assessment.php'],['Reflections','learner/self-reflection.php'],['Final Project','learner/final-project.php'],['Badges','learner/badge-wallet.php'],['Certificates','learner/certificates.php'],['Feedback','learner/feedback.php'],['Notifications','learner/notifications.php'],['Profile','learner/profile.php']
        ],
        'faculty'=>[
            ['Dashboard','faculty/dashboard.php'],['My Classes','faculty/classes.php'],['Course Builder','faculty/course-builder.php'],['Learning Path Builder','faculty/learning-path-builder.php'],['Content Library','faculty/content-library.php'],['Learner Progress','faculty/progress.php'],['Assessment Records','faculty/assessment-records.php'],['Reflection Review','faculty/reflection-review.php'],['Project Review','faculty/project-review.php'],['Feedback','faculty/feedback.php'],['Notifications','faculty/notifications.php'],['Profile','faculty/profile.php']
        ],
        'admin'=>[
            ['Dashboard','admin/dashboard.php'],['User Approval','admin/user-approval.php'],['Learners','admin/manage-learners.php'],['Champions / Faculty','admin/manage-champions.php'],['Partners','admin/partners.php'],['Barangays','admin/barangays.php'],['Programs','admin/program-of-study.php'],['Classes','admin/class-management.php'],['Registration Codes','admin/registration-codes.php'],['Courses','admin/course-management.php'],['Learning Paths','admin/learning-path-management.php'],['Lessons','admin/lesson-management.php'],['Materials','admin/material-library.php'],['Assessments','admin/assessment-management.php'],['Pre-test Bank','admin/pretest-bank.php'],['Post-test Bank','admin/posttest-bank.php'],['Reflections','admin/reflection-management.php'],['Final Projects','admin/project-management.php'],['Badges','admin/badge-management.php'],['Certificates','admin/certificate-management.php'],['Surveys','admin/survey.php'],['Reports','admin/reports.php'],['Audit Logs','admin/audit-logs.php'],['Database Health','admin/database-health.php'],['Backup / Maintenance','admin/backup-maintenance.php'],['Settings','admin/settings.php'],['Profile','admin/profile.php']
        ],
        'partner'=>[
            ['Dashboard','partner/dashboard.php'],['Participation Report','partner/reports.php'],['Profile','partner/profile.php']
        ]
    ][$role] ?? [];
}

function side_nav(string $role): string {
    $html = '<nav class="side-nav" aria-label="'.e(ucfirst($role)).' navigation">';
    $current = trim(str_replace('\\','/', $_SERVER['SCRIPT_NAME'] ?? ''), '/');
    foreach (nav_items($role) as [$label,$url]) {
        $active = str_ends_with($current, $url) ? ' active' : '';
        $html .= '<a class="'.$active.'" href="'.base_url($url).'">'.e($label).'</a>';
    }
    $html .= '<a class="logout" href="'.base_url('logout.php').'">Logout</a></nav>';
    return $html;
}

function render_app(string $title, string $content, string $role): void {
    $user = Auth::user();
    $avatar = !empty($user['avatar_path']) ? image_url($user['avatar_path']) : image_url($role === 'admin' ? 'avatar-admin.png' : ($role === 'faculty' ? 'avatar-faculty.png' : ($role === 'partner' ? 'icon-class.png' : 'avatar-learner.png')));
    $crumb = ucfirst($role) . ' / ' . $title;
    echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>'.e($title).' | NUCLICKS</title><link rel="icon" href="'.image_url('favicon.png').'"><link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Space+Grotesk:wght@600;700;800&display=swap" rel="stylesheet"><link rel="stylesheet" href="'.base_url('css/styles.css').'"></head><body><a href="#main" class="skip-link">Skip to content</a><div class="dashboard-shell"><aside class="sidebar" data-sidebar><a class="brand" href="'.base_url($role.'/dashboard.php').'"><img src="'.image_url('logo.png').'" alt="NUCLICKS logo"><span>NUCLICKS<small>'.e($user['role_name'] ?? $role).'</small></span></a>'.side_nav($role).'</aside><div class="main-panel"><header class="topbar"><div><button class="btn btn-soft mobile-sidebar-toggle" data-sidebar-toggle type="button">Menu</button><span class="breadcrumb">'.e($crumb).'</span><strong>'.e($title).'</strong></div><div class="actions"><button class="btn btn-soft" type="button" data-command-open>Search</button><button class="btn btn-soft" type="button" data-accessibility>Accessibility</button><img src="'.$avatar.'" alt="Profile" class="avatar"><a class="btn btn-gold" href="'.base_url('logout.php').'">Logout</a></div></header>'.flash_markup().'<main id="main" class="content">'.$content.'</main></div></div>'.accessibility_panel().'<div class="command-palette" data-command-palette><div class="command-box"><button class="drawer-close" data-command-close type="button">×</button><h2>Command Search</h2><input data-command-input placeholder="Search courses, learners, classes, reports..."><div class="command-results"><a href="'.base_url('admin/course-management.php').'">Add or manage courses</a><a href="'.base_url('admin/manage-learners.php').'">Manage learners</a><a href="'.base_url('admin/registration-codes.php').'">Generate registration codes</a><a href="'.base_url('admin/reports.php').'">Open reports</a><a href="'.base_url('pages/verify-certificate.php').'">Verify certificate</a></div></div></div><script src="'.base_url('js/app.js').'"></script></body></html>';
}

function hero_block(string $title, string $lead, string $eyebrow = 'NUCLICKS 2.0'): string {
    return '<section class="page-hero"><div class="container"><span class="eyebrow">'.e($eyebrow).'</span><h1>'.e($title).'</h1><p class="lead">'.e($lead).'</p></div></section>';
}

function course_card(array $c): string {
    $img = course_image_url($c['image_path'] ?? null);
    return '<article class="card course-card" data-filter-card><img src="'.$img.'" alt="'.e($c['title']).'"><div class="body"><div class="actions"><span class="pill gold">'.e($c['course_code'] ?? '').'</span><span class="pill">'.e((string)$c['duration_hours']).' hours</span></div><h3>'.e($c['title']).'</h3><p>'.e($c['description']).'</p><div><span class="status good">'.e($c['badge_name'] ?: 'Badge eligible').'</span></div><a class="btn btn-primary" href="'.base_url('pages/course-details.php?id='.(int)$c['id']).'">View course</a></div></article>';
}
