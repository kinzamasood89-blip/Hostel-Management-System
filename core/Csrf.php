<?php
declare(strict_types=1);

final class Csrf
{
    private const KEY = '_csrf_token';

    public static function token(): string
    {
        if (empty($_SESSION[self::KEY])) {
            $_SESSION[self::KEY] = bin2hex(random_bytes(32));
        }
        return $_SESSION[self::KEY];
    }

    public static function field(): string
    {
        return '<input type="hidden" name="_csrf" value="' . e(self::token()) . '">';
    }

    public static function verify(?string $token): bool
    {
        if (empty($_SESSION[self::KEY]) || empty($token)) {
            return false;
        }
        return hash_equals($_SESSION[self::KEY], $token);
    }

    public static function requireValid(): void
    {
        $token = $_POST['_csrf'] ?? null;
        if (!self::verify(is_string($token) ? $token : null)) {
            http_response_code(403);
            die('Invalid or missing CSRF token. Please go back, refresh, and try again.');
        }
    }
}
