<?php
declare(strict_types=1);

define('APP_ROOT', dirname(__DIR__));
session_start([
    'cookie_httponly' => true,
    'cookie_samesite' => 'Lax',
]);

$configFile = APP_ROOT . '/config.php';
if (!is_file($configFile)) {
    http_response_code(500);
    exit('config.php tiada. Salin config.sample.php kepada config.php dan isi maklumat anda.');
}
$GLOBALS['config'] = require $configFile;

function cfg(string $key, $default = null)
{
    return $GLOBALS['config'][$key] ?? $default;
}

/** Sambungan PDO (dikongsi). */
function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $dsn = sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', cfg('db_host'), cfg('db_name'));
        $pdo = new PDO($dsn, cfg('db_user'), cfg('db_pass'), [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    }
    return $pdo;
}

/** Escape output HTML (elak XSS). */
function e($v): string
{
    return htmlspecialchars((string)$v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function csrf_check(?string $token): bool
{
    return is_string($token) && hash_equals($_SESSION['csrf'] ?? '', $token);
}

/** URL selamat sahaja (http/https) untuk pautan fail. */
function safe_url(?string $url): string
{
    return ($url && preg_match('#^https?://#i', $url)) ? $url : '';
}
