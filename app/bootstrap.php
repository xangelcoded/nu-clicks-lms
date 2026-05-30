<?php
declare(strict_types=1);

require_once __DIR__ . '/helpers.php';

$debug = env_value('APP_DEBUG', 'false') === 'true';
ini_set('display_errors', $debug ? '1' : '0');
error_reporting(E_ALL);

session_name(env_value('SESSION_NAME', 'NUCLICKSSESSID'));
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// Dynamic LMS pages should not be served from a stale browser cache after logout.
if (!headers_sent()) {
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('Pragma: no-cache');
    header('Expires: 0');
}

require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/Csrf.php';
require_once __DIR__ . '/Auth.php';
require_once __DIR__ . '/Model.php';

$timeoutMinutes = (int)env_value('SESSION_TIMEOUT_MINUTES', '60');
if (!empty($_SESSION['user_id']) && $timeoutMinutes > 0) {
    $lastActivity = (int)($_SESSION['last_activity_at'] ?? time());
    if ((time() - $lastActivity) > ($timeoutMinutes * 60)) {
        $_SESSION = [];
        if (session_status() === PHP_SESSION_ACTIVE) session_destroy();
        session_start();
        flash('Your session expired. Please log in again.', 'warning');
        redirect('login.php');
    }
    $_SESSION['last_activity_at'] = time();
}

if (is_file(__DIR__ . '/Crud.php')) {
    require_once __DIR__ . '/Crud.php';
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    Csrf::verify();
}
