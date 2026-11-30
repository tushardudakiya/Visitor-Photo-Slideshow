<?php
declare(strict_types=1);

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function redirect(string $path): never
{
    header('Location: ' . app_url($path));
    exit;
}

function app_url(string $path = ''): string
{
    $base = rtrim(env_value('APP_URL', ''), '/');
    if ($base === '') {
        $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/');
        $base = '';
        foreach (['/visitor/', '/admin/', '/api/', '/slideshow/', '/scripts/'] as $marker) {
            $position = strpos($scriptName, $marker);
            if ($position !== false) {
                $base = substr($scriptName, 0, $position);
                break;
            }
        }
        if ($base === '' && !str_contains($scriptName, '/visitor/') && !str_contains($scriptName, '/admin/') && !str_contains($scriptName, '/api/') && !str_contains($scriptName, '/slideshow/')) {
            $base = rtrim(str_replace('\\', '/', dirname($scriptName)), '/.');
        }
    }
    return $base . '/' . ltrim($path, '/');
}

function flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function get_flash(): ?array
{
    $value = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return is_array($value) ? $value : null;
}

function visitor_id(): ?int
{
    return isset($_SESSION['visitor_id']) ? (int)$_SESSION['visitor_id'] : null;
}

function require_visitor(): int
{
    $id = visitor_id();
    if (!$id) {
        flash('warning', 'Please register or enter your recovery code first.');
        redirect('visitor/index.php');
    }
    return $id;
}

function require_admin(): void
{
    if (empty($_SESSION['admin_id'])) {
        flash('warning', 'Please sign in as an administrator.');
        redirect('admin/login.php');
    }
}

function setting(string $key, string $default): string
{
    $stmt = db()->prepare('SELECT setting_value FROM vps_settings WHERE setting_key = ?');
    $stmt->execute([$key]);
    $value = $stmt->fetchColumn();
    return $value === false ? $default : (string)$value;
}

function storage_dir(): string
{
    $dir = env_value('UPLOAD_DIR', dirname(BASE_PATH) . DIRECTORY_SEPARATOR . 'visitor-photo-storage');
    return rtrim($dir, '/\\');
}

function format_bytes(int $bytes): string
{
    return number_format($bytes / 1024 / 1024, 2) . ' MB';
}
