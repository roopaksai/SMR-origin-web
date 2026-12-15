<?php
/**
 * Set the admin username and password.
 *
 *     .tools\php\php.exe public_html\app\tools\set-password.php "smr admin" "new-password"
 *
 * Writes a bcrypt hash to app/data/auth.json. The plain password is never stored.
 */

declare(strict_types=1);

require dirname(__DIR__) . '/bootstrap.php';

$username = $argv[1] ?? '';
$password = $argv[2] ?? '';

if ($username === '' || $password === '') {
    fwrite(STDERR, "Usage: set-password.php <username> <password>\n");
    exit(1);
}

if (strlen($password) < 10) {
    fwrite(STDERR, "Refusing: use a password of at least 10 characters.\n");
    exit(1);
}

Store::write('auth', [
    'username' => $username,
    'hash'     => password_hash($password, PASSWORD_DEFAULT),
    'updated'  => date('c'),
]);

echo "Credentials written for \"{$username}\".\n";
