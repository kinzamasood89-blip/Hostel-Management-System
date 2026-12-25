<?php
declare(strict_types=1);

final class Router
{
    private array $map = [
        'auth' => 'AuthController',
        'dashboard' => 'DashboardController',
        'student' => 'StudentController',
        'room' => 'RoomController',
        'allocation' => 'AllocationController',
        'fee' => 'FeeController',
        'attendance' => 'AttendanceController',
        'complaint' => 'ComplaintController',
        'visitor' => 'VisitorController',
        'movement' => 'MovementController',
        'facility' => 'FacilityController',
        'report' => 'ReportController',
        'notification' => 'NotificationController',
        'backup' => 'BackupController',
        'user' => 'UserController',
    ];

    public function dispatch(string $route): void
    {
        $route = trim($route, '/');
        if ($route === '') {
            $route = Auth::check() ? 'dashboard/index' : 'auth/login';
        }
        $parts = explode('/', $route);
        $ctrlKey = strtolower($parts[0] ?? 'dashboard');
        $action = $parts[1] ?? 'index';
        $action = preg_replace('/[^a-zA-Z0-9_]/', '', $action);

        if (!isset($this->map[$ctrlKey])) {
            http_response_code(404);
            $pageTitle = '404 Not Found';
            require dirname(__DIR__) . '/app/views/errors/404.php';
            return;
        }

        $ctrlClass = $this->map[$ctrlKey];
        $controller = new $ctrlClass();
        if (!method_exists($controller, $action)) {
            http_response_code(404);
            $pageTitle = '404 Not Found';
            require dirname(__DIR__) . '/app/views/errors/404.php';
            return;
        }

        $controller->$action();
    }
}
