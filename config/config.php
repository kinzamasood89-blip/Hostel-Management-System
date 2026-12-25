<?php
declare(strict_types=1);

define('DB_HOST', '127.0.0.1');
define('DB_PORT', '3308');
define('DB_NAME', 'hostel_db');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

define('APP_NAME', 'Hostel Management System');
define('APP_SUBTITLE', 'University of Chakwal');
define('FORCE_HTTPS', false);
define('SESSION_TIMEOUT', 1800); // 30 minutes
define('ITEMS_PER_PAGE', 20);

define('STORAGE_PATH', dirname(__DIR__) . '/storage');
define('BACKUP_PATH', STORAGE_PATH . '/backups');
define('MAIL_LOG', STORAGE_PATH . '/mail.log');
define('ERROR_LOG', STORAGE_PATH . '/error.log');

// Fee rates by room capacity (PKR per semester)
define('FEE_RATES', [
    1 => 25000.00,
    2 => 18000.00,
    3 => 14000.00,
    4 => 11000.00,
]);
define('DEFAULT_FEE_RATE', 15000.00);

// Auto-detect BASE_URL for web requests
if (PHP_SAPI !== 'cli' && isset($_SERVER['HTTP_HOST'])) {
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php'));
    $base = rtrim($scriptDir, '/');
    define('BASE_URL', $scheme . '://' . $_SERVER['HTTP_HOST'] . $base);
} else {
    define('BASE_URL', 'http://localhost/hostel');
}
