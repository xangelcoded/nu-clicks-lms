<?php
declare(strict_types=1);

final class Auth {
    public static function user(): ?array {
        if (empty($_SESSION['user_id'])) return null;
        static $user = null;
        if ($user && (int)$user['id'] === (int)$_SESSION['user_id']) return $user;
        $stmt = Database::pdo()->prepare('SELECT users.*, roles.slug AS role_slug, roles.name AS role_name FROM users JOIN roles ON roles.id=users.role_id WHERE users.id=? LIMIT 1');
        $stmt->execute([(int)$_SESSION['user_id']]);
        $user = $stmt->fetch() ?: null;
        return $user;
    }
    public static function check(): bool { return self::user() !== null; }
    public static function role(): ?string { return self::user()['role_slug'] ?? null; }
    public static function requireRole(array|string $roles): void {
        if (!self::check()) { flash('Please log in to continue.', 'warning'); redirect('login.php'); }
        $roles = is_array($roles) ? $roles : [$roles];
        if (!in_array(self::role(), $roles, true)) {
            http_response_code(403);
            render_public('Access Denied', '<section class="section"><div class="container"><div class="card"><h1>Access denied</h1><p>This page is not available for your account role. Use the sidebar links shown for your role.</p><a class="btn btn-primary" href="'.base_url('dashboard.php').'">Go to my dashboard</a></div></div></section>');
            exit;
        }
    }
    public static function login(string $email, string $password): bool {
        $stmt = Database::pdo()->prepare('SELECT users.*, roles.slug AS role_slug FROM users JOIN roles ON roles.id=users.role_id WHERE users.email=? LIMIT 1');
        $stmt->execute([strtolower(trim($email))]);
        $user = $stmt->fetch();
        if (!$user || !password_verify($password, $user['password_hash'])) return false;
        if ($user['status'] !== 'approved') { flash('Your account is not yet approved. Please contact the NUCLICKS administrator.', 'warning'); return false; }
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int)$user['id'];
        Database::pdo()->prepare('UPDATE users SET last_login_at=NOW() WHERE id=?')->execute([$user['id']]);
        app_log('login', 'User logged in', (int)$user['id']);
        return true;
    }
    public static function logout(): void {
        $uid = (int)($_SESSION['user_id'] ?? 0);
        if ($uid > 0) app_log('logout', 'User logged out', $uid);
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            $expire = time() - 42000;
            setcookie(session_name(), '', $expire, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
            // Also clear common XAMPP paths in case the session cookie was created before APP_URL was corrected.
            setcookie(session_name(), '', $expire, '/');
            $base = project_base_path();
            if ($base !== '') setcookie(session_name(), '', $expire, $base);
        }
        if (session_status() === PHP_SESSION_ACTIVE) session_destroy();
    }
    public static function redirectToDashboard(): never {
        $role = self::role();
        if ($role === 'admin') redirect('admin/dashboard.php');
        if ($role === 'faculty') redirect('faculty/dashboard.php');
        if ($role === 'partner') redirect('partner/dashboard.php');
        redirect('learner/dashboard.php');
    }
}
