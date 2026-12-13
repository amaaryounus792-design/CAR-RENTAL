<?php
/**
 * Global configuration file
 */
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

$scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/index.php');
$scriptPath = substr($scriptName, 0, strrpos($scriptName, '/') ?: 1);
if (basename($scriptPath) === 'admin') {
    $scriptPath = substr($scriptPath, 0, strrpos(rtrim($scriptPath, '/'), '/') ?: 0);
}
$basePath = rtrim($scriptPath, '/');
define('BASE_URL', $basePath === '' ? '/' : $basePath . '/');
define('APP_NAME', 'Elite Car');
define('APP_ROOT', dirname(__DIR__));
define('UPLOAD_DIR', APP_ROOT . '/assets/uploads/');
define('UPLOAD_URL', BASE_URL . 'assets/uploads/');
define('LOG_DIR', APP_ROOT . '/logs/');
define('SESSION_TIMEOUT', 1800); // 30 minutes

// Error reporting: show warnings locally, log to file
error_reporting(E_ALL);
ini_set('display_errors', '0');
ini_set('log_errors', '1');
if (!is_dir(LOG_DIR)) { @mkdir(LOG_DIR, 0755, true); }
ini_set('error_log', LOG_DIR . 'app-error.log');

date_default_timezone_set('Asia/Karachi');

// Session timeout enforcement
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > SESSION_TIMEOUT)) {
    session_unset();
    session_destroy();
    session_start();
}
$_SESSION['last_activity'] = time();