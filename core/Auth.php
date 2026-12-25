<?php
declare(strict_types=1);

final class Auth
{
    public static function startSession(): void
    {
        if (PHP_SAPI === 'cli') {
            return;
        }
        if (session_status() === PHP_SESSION_NONE) {
            $isHttps = FORCE_HTTPS || (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
            session_set_cookie_params([
                'lifetime' => 0,
                'path' => '/',
                'secure' => $isHttps,
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
            session_start();
        }

        if (isset($_SESSION['user']) && isset($_SESSION['last_activity'])) {
            if ((time() - (int)$_SESSION['last_activity']) > SESSION_TIMEOUT) {
                $_SESSION = [];
                if (ini_get('session.use_cookies')) {
                    $params = session_get_cookie_params();
                    setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
                }
                session_destroy();
                session_start();
                Flash::set('error', 'Your session expired after 30 minutes of inactivity. Please log in again.');
                redirect('auth/login');
            }
        }
        if (isset($_SESSION['user'])) {
            $_SESSION['last_activity'] = time();
        }
    }

    public static function verifyCredentials(string $login, string $password): ?array
    {
        $userDao = new UserDAO();
        $user = $userDao->findByUsernameOrEmail(trim($login));
        if (!$user || (int)$user['is_active'] !== 1) {
            return null;
        }
        if (!password_verify($password, $user['password_hash'])) {
            return null;
        }
        return $user;
    }

    public static function loginUser(array $user): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id(true);
        }
        $_SESSION['user'] = [
            'id' => (int)$user['id'],
            'username' => $user['username'],
            'email' => $user['email'],
            'full_name' => $user['full_name'],
            'role' => $user['role_name'],
            'role_id' => (int)$user['role_id'],
        ];
        $_SESSION['last_activity'] = time();
        (new UserDAO())->updateLastLogin((int)$user['id']);
    }

    public static function logout(): void
    {
        $_SESSION = [];
        if (session_status() === PHP_SESSION_ACTIVE) {
            if (ini_get('session.use_cookies')) {
                $params = session_get_cookie_params();
                setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
            }
            session_destroy();
        }
    }

    public static function check(): bool
    {
        return !empty($_SESSION['user']);
    }

    public static function user(): ?array
    {
        return $_SESSION['user'] ?? null;
    }

    public static function id(): ?int
    {
        return isset($_SESSION['user']['id']) ? (int)$_SESSION['user']['id'] : null;
    }

    public static function role(): ?string
    {
        return $_SESSION['user']['role'] ?? null;
    }

    public static function hasRole(string $userRole, array $allowedRoles): bool
    {
        return in_array($userRole, $allowedRoles, true);
    }

    public static function requireLogin(): void
    {
        if (!self::check()) {
            Flash::set('error', 'Please log in to continue.');
            redirect('auth/login');
        }
    }

    public static function requireRole(array $allowedRoles): void
    {
        self::requireLogin();
        if (!self::hasRole((string)self::role(), $allowedRoles)) {
            http_response_code(403);
            $pageTitle = '403 Forbidden';
            $message = 'You do not have permission to access this page.';
            require dirname(__DIR__) . '/app/views/layout/header.php';
            require dirname(__DIR__) . '/app/views/errors/403.php';
            require dirname(__DIR__) . '/app/views/layout/footer.php';
            exit;
        }
    }
}
