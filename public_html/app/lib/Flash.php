<?php
/** One-shot messages that survive a redirect (POST -> redirect -> GET). */
declare(strict_types=1);

final class Flash
{
    public static function set(string $type, string $message): void
    {
        Csrf::start();
        $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
    }

    public static function take(): array
    {
        Csrf::start();
        $messages = $_SESSION['flash'] ?? [];
        unset($_SESSION['flash']);

        return $messages;
    }
}
