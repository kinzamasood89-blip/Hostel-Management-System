<?php
declare(strict_types=1);

final class Flash
{
    private const KEY = '_flash_messages';

    public static function set(string $type, string $message): void
    {
        $_SESSION[self::KEY][] = ['type' => $type, 'message' => $message];
    }

    public static function getAll(): array
    {
        $msgs = $_SESSION[self::KEY] ?? [];
        unset($_SESSION[self::KEY]);
        return $msgs;
    }
}
