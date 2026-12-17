<?php

if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) {
    http_response_code(404);
    exit;
}

ini_set('display_errors', '0');
require __DIR__ . '/database.php';

header('Cache-Control: no-store');
header('X-Robots-Tag: noindex, nofollow');
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Referrer-Policy: same-origin');
session_cache_limiter('');
ini_set('session.use_strict_mode', '1');
ini_set('session.use_only_cookies', '1');
ini_set('session.gc_maxlifetime', '1800');
session_name('VIPADMIN');
$adminCookiePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/') . '/';
$adminCookieSecure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (int) ($_SERVER['SERVER_PORT'] ?? 0) === 443;
if (PHP_VERSION_ID >= 70300) {
    session_set_cookie_params([
        'path' => $adminCookiePath,
        'secure' => $adminCookieSecure,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
} else {
    // PHP 7.2 accepts cookie flags only through the positional signature.
    session_set_cookie_params(0, $adminCookiePath . '; SameSite=Lax', '', $adminCookieSecure, true);
}
session_start();

if (isset($_SESSION['admin_id']) && time() - $_SESSION['last_activity'] >= 1800) {
    $_SESSION = [];
    session_regenerate_id(true);
    $_SESSION['expired'] = true;
}
if (!isset($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

function adminAssetUrl(string $path): string
{
    return '../' . $path . '?v=' . filemtime(dirname(__DIR__, 2) . '/' . $path);
}

function adminEscape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function adminRedirect(string $page): void
{
    header('Location: ' . $page, true, 303);
    exit;
}

function adminCsrfValid(): bool
{
    $token = $_POST['csrf'] ?? null;
    return is_string($token) && hash_equals($_SESSION['csrf'], $token);
}

function adminRequireUser(): array
{
    if (empty($_SESSION['admin_id'])) {
        adminRedirect('login.php');
    }

    try {
        $query = adminDb()->prepare('SELECT id, username, email, password_hash, session_version FROM admin_users WHERE id = ?');
        $query->execute([$_SESSION['admin_id']]);
        $admin = $query->fetch();
    } catch (Throwable $exception) {
        error_log('VIP admin database error: ' . $exception->getCode());
        http_response_code(503);
        exit('The admin panel is temporarily unavailable.');
    }

    if (!$admin || (int) $admin['session_version'] !== $_SESSION['session_version']) {
        $_SESSION = [];
        session_regenerate_id(true);
        adminRedirect('login.php');
    }

    $_SESSION['last_activity'] = time();
    return $admin;
}

function adminLoginAllowed(PDO $db, string $ip): bool
{
    $now = time();
    if (random_int(1, 100) === 1) {
        $cleanup = $db->prepare('DELETE FROM admin_login_limits WHERE expires_at <= ?');
        $cleanup->execute([$now]);
    }

    // Count attempts atomically, including requests from separate browser sessions.
    $db->beginTransaction();
    try {
        $attempt = $db->prepare(
            'INSERT INTO admin_login_limits (ip, attempts, expires_at) VALUES (?, 1, ?)
             ON DUPLICATE KEY UPDATE
                 attempts = IF(expires_at <= ?, 1, LEAST(attempts + 1, 9)),
                 expires_at = IF(expires_at <= ?, ?, expires_at)'
        );
        $attempt->execute([$ip, $now + 900, $now, $now, $now + 900]);
        $read = $db->prepare('SELECT attempts FROM admin_login_limits WHERE ip = ?');
        $read->execute([$ip]);
        $allowed = (int) $read->fetchColumn() <= 8;
        $db->commit();
        return $allowed;
    } catch (Throwable $exception) {
        $db->rollBack();
        throw $exception;
    }
}
