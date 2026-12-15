<?php
/**
 * Single-account admin authentication.
 *
 * Credentials live in app/data/auth.json as a bcrypt hash. The plain password
 * is never stored anywhere. Failed attempts are delayed rather than locked out,
 * as requested.
 */

declare(strict_types=1);

final class Auth
{
    private const FILE = 'auth';

    public static function attempt(string $username, string $password): bool
    {
        Csrf::start();

        $record   = Store::read(self::FILE);
        $hash     = (string) ($record['hash'] ?? '');
        $expected = (string) ($record['username'] ?? '');

        $okUsername = hash_equals($expected, trim($username));
        $okPassword = $hash !== '' && password_verify($password, $hash);

        if ($okUsername && $okPassword) {
            session_regenerate_id(true);
            $_SESSION['admin']      = $expected;
            $_SESSION['admin_time'] = time();
            unset($_SESSION['admin_fails']);

            return true;
        }

        // Slow brute force down without locking the owner out.
        $fails = (int) ($_SESSION['admin_fails'] ?? 0) + 1;
        $_SESSION['admin_fails'] = $fails;
        usleep(min($fails, 5) * 400000);

        error_log('SMR admin: failed login for "' . $username . '" from ' . ($_SERVER['REMOTE_ADDR'] ?? '?'));

        return false;
    }

    public static function check(): bool
    {
        Csrf::start();

        return !empty($_SESSION['admin']);
    }

    public static function user(): string
    {
        Csrf::start();

        return (string) ($_SESSION['admin'] ?? '');
    }

    public static function logout(): void
    {
        Csrf::start();
        $_SESSION = [];
        session_destroy();
    }

    /** Every admin screen calls this first. */
    public static function require(): void
    {
        if (!self::check()) {
            header('Location: ' . url('admin/login.php'), true, 302);
            exit;
        }
    }

    /** @return array<string,string> errors, empty on success */
    public static function changePassword(string $current, string $new, string $confirm): array
    {
        $record = Store::read(self::FILE);

        if (!password_verify($current, (string) ($record['hash'] ?? ''))) {
            return ['current' => 'The current password is not correct.'];
        }

        if (strlen($new) < 10) {
            return ['new' => 'Use at least 10 characters.'];
        }

        if ($new !== $confirm) {
            return ['confirm' => 'The two new passwords do not match.'];
        }

        Store::write(self::FILE, [
            'username' => $record['username'] ?? '',
            'hash'     => password_hash($new, PASSWORD_DEFAULT),
            'updated'  => date('c'),
        ]);

        return [];
    }
}
