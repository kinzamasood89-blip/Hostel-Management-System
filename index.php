<?php
declare(strict_types=1);

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/core/helpers.php';
require_once __DIR__ . '/core/Database.php';
require_once __DIR__ . '/core/Flash.php';
require_once __DIR__ . '/core/Csrf.php';
require_once __DIR__ . '/core/Validator.php';
require_once __DIR__ . '/core/Auth.php';
require_once __DIR__ . '/core/Controller.php';
require_once __DIR__ . '/core/Router.php';
require_once __DIR__ . '/core/EventDispatcher.php';

spl_autoload_register(function (string $class): void {
    $classMap = [
        'StandardFeeStrategy' => __DIR__ . '/app/strategies/FeeStrategy.php',
        'FirstAvailableStrategy' => __DIR__ . '/app/strategies/RoomAllotmentStrategy.php',
        'LeastOccupiedStrategy' => __DIR__ . '/app/strategies/RoomAllotmentStrategy.php',
    ];
    if (isset($classMap[$class]) && file_exists($classMap[$class])) {
        require_once $classMap[$class];
        return;
    }
    $dirs = [
        __DIR__ . '/app/controllers/',
        __DIR__ . '/app/dao/',
        __DIR__ . '/app/factories/',
        __DIR__ . '/app/strategies/',
        __DIR__ . '/app/observers/',
    ];
    foreach ($dirs as $dir) {
        $file = $dir . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

// HTTPS redirect if enabled in config
if (FORCE_HTTPS && (empty($_SERVER['HTTPS']) || $_SERVER['HTTPS'] === 'off')) {
    $httpsUrl = 'https://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . ($_SERVER['REQUEST_URI'] ?? '/');
    header('Location: ' . $httpsUrl, true, 301);
    exit;
}

// Security headers (NFR-02)
header('X-Frame-Options: SAMEORIGIN');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: same-origin');

// Wire Observer pattern
$dispatcher = EventDispatcher::getInstance();
$notifObserver = new NotificationObserver();
$dispatcher->attach('RoomAllocated', $notifObserver);
$dispatcher->attach('ComplaintStatusChanged', $notifObserver);
$dispatcher->attach('PaymentRecorded', $notifObserver);

try {
    Auth::startSession();
    $route = (string)($_GET['r'] ?? '');
    (new Router())->dispatch($route);
} catch (Throwable $e) {
    log_error($e);
    http_response_code(500);
    $pageTitle = 'Service Unavailable';
    require __DIR__ . '/app/views/errors/500.php';
}
