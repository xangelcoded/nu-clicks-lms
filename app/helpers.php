<?php
declare(strict_types=1);

function env_value(string $key, ?string $default = null): ?string {
    static $env = null;
    if ($env === null) {
        $env = [];
        foreach ([dirname(__DIR__) . '/.env.example', dirname(__DIR__) . '/.env'] as $file) {
            if (!is_file($file)) continue;
            foreach (file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
                $line = trim($line);
                if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) continue;
                [$k, $v] = explode('=', $line, 2);
                $env[trim($k)] = trim($v, " \t\n\r\0\x0B\"'");
            }
        }
    }
    return $_ENV[$key] ?? getenv($key) ?: ($env[$key] ?? $default);
}

function e(?string $value): string { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }

function project_base_path(): string {
    $configured = rtrim((string)env_value('APP_URL', ''), '/');
    if ($configured !== '') {
        // Trust APP_URL fully: an origin-only URL (Docker/Render/Spaces) means the app
        // lives at the site root. Falling through to SCRIPT_NAME guessing would wrongly
        // treat subdirectories like /admin as the base path.
        $parts = parse_url($configured);
        return rtrim($parts['path'] ?? '', '/');
    }
    $script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
    $pos = strpos($script, '/public/');
    if ($pos !== false) return rtrim(substr($script, 0, $pos + 7), '/');
    $dir = rtrim(str_replace('\\', '/', dirname($script)), '/');
    return ($dir === '.' || $dir === '/') ? '' : $dir;
}

function normalize_app_path(string $path = ''): string {
    $path = trim($path);
    if ($path === '') return '';
    if (preg_match('#^https?://#i', $path)) {
        $parts = parse_url($path);
        $path = (string)($parts['path'] ?? '');
        if (!empty($parts['query'])) $path .= '?' . $parts['query'];
    }
    $path = str_replace('\\', '/', $path);
    $path = preg_replace('#/+#', '/', $path);
    $base = project_base_path();
    $baseNoSlash = trim($base, '/');

    if ($baseNoSlash !== '') {
        $double = $baseNoSlash . '/' . $baseNoSlash . '/';
        while (str_starts_with(ltrim($path, '/'), $double)) {
            $path = substr(ltrim($path, '/'), strlen($baseNoSlash) + 1);
        }
        if (str_starts_with(ltrim($path, '/'), $baseNoSlash . '/')) {
            $path = substr(ltrim($path, '/'), strlen($baseNoSlash) + 1);
        }
    }
    $path = preg_replace('#^(nu-clicks-lms/public/)+#', '', ltrim($path, '/'));
    $path = preg_replace('#^public/#', '', $path);
    return ltrim($path, '/');
}

function base_url(string $path = ''): string {
    $configured = rtrim((string)env_value('APP_URL', ''), '/');
    if ($configured !== '') {
        $parts = parse_url($configured);
        $origin = ($parts['scheme'] ?? 'http') . '://' . ($parts['host'] ?? 'localhost') . (isset($parts['port']) ? ':' . $parts['port'] : '');
        $base = $origin . project_base_path();
    } else {
        $base = project_base_path();
    }
    $clean = normalize_app_path($path);
    return $clean === '' ? $base : rtrim($base, '/') . '/' . $clean;
}

function current_app_path(): string {
    $request = $_SERVER['REQUEST_URI'] ?? ($_SERVER['SCRIPT_NAME'] ?? '');
    return normalize_app_path($request);
}

function redirect(string $path): never {
    $target = base_url($path);
    header('Location: ' . $target);
    exit;
}

function flash(?string $message = null, string $type = 'success'): ?array {
    if ($message !== null) { $_SESSION['flash'] = ['message' => $message, 'type' => $type]; return null; }
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}

function app_log(string $action, string $details, ?int $userId = null): void {
    try {
        $pdo = Database::pdo();
        $stmt = $pdo->prepare('INSERT INTO activity_logs (user_id, action, details, ip_address, user_agent, created_at) VALUES (?, ?, ?, ?, ?, NOW())');
        $stmt->execute([$userId ?? (Auth::user()['id'] ?? null), $action, $details, $_SERVER['REMOTE_ADDR'] ?? null, substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 250)]);
    } catch (Throwable $e) {
        $line = '[' . date('c') . '] ' . $action . ' ' . $details . PHP_EOL;
        @file_put_contents(dirname(__DIR__) . '/storage/logs/app.log', $line, FILE_APPEND);
    }
}


function csrf_field(): string { return Csrf::field(); }
function log_activity(string $action, string $details, ?int $userId = null): void { app_log($action, $details, $userId); }

function validate_upload(array $file, array $allowedMimeTypes, int $maxBytes): array {
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) return ['ok' => false, 'error' => 'Upload failed. Please choose a valid file.'];
    if (($file['size'] ?? 0) > $maxBytes) return ['ok' => false, 'error' => 'File is too large.'];
    $mime = null;
    if (class_exists('finfo')) {
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file((string)$file['tmp_name']);
    }
    if ($mime === null || $mime === false || !in_array($mime, $allowedMimeTypes, true)) return ['ok' => false, 'error' => 'File type is not allowed.'];
    return ['ok' => true, 'mime' => $mime];
}

function badge_class(string $status): string {
    $map = ['approved'=>'good','verified'=>'good','completed'=>'good','graded'=>'good','active'=>'good','published'=>'good','pending'=>'warn','submitted'=>'warn','under_review'=>'warn','in_progress'=>'warn','needs_revision'=>'bad','declined'=>'bad','rejected'=>'bad','revoked'=>'bad','draft'=>'neutral','archived'=>'neutral','locked'=>'neutral','failed'=>'bad','passed'=>'good'];
    return $map[$status] ?? 'neutral';
}
