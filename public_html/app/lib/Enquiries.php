<?php
/**
 * Contact-form submissions.
 *
 * They are written to app/data/enquiries.json *before* any email is attempted,
 * so a mail failure can never lose a lead.
 */

declare(strict_types=1);

final class Enquiries
{
    /** @return array<string,string> field => error */
    public static function validate(array $input): array
    {
        $errors = [];

        if (trim((string) ($input['name'] ?? '')) === '') {
            $errors['name'] = 'Please enter your name.';
        }

        $phone = preg_replace('/\D+/', '', (string) ($input['phone'] ?? '')) ?? '';
        if (strlen($phone) < 10) {
            $errors['phone'] = 'Please enter a 10 digit phone number.';
        }

        $email = trim((string) ($input['email'] ?? ''));
        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'That email address does not look right.';
        }

        if (trim((string) ($input['message'] ?? '')) === '') {
            $errors['message'] = 'Please tell us what you need.';
        }

        if (trim((string) ($input['website'] ?? '')) !== '') {
            $errors['spam'] = 'Rejected.';   // honeypot field, hidden from people
        }

        return $errors;
    }

    public static function add(array $input): void
    {
        $rows   = Store::read('enquiries');
        $rows[] = [
            'at'      => date('c'),
            'name'    => self::clean($input['name'] ?? ''),
            'phone'   => self::clean($input['phone'] ?? ''),
            'email'   => self::clean($input['email'] ?? ''),
            'crop'    => self::clean($input['crop'] ?? ''),
            'product' => self::clean($input['product'] ?? ''),
            'message' => self::clean($input['message'] ?? ''),
            'ip'      => $_SERVER['REMOTE_ADDR'] ?? '',
        ];

        Store::write('enquiries', $rows);
    }

    public static function all(): array
    {
        $rows = Store::read('enquiries');
        usort($rows, static fn(array $a, array $b): int => strcmp((string) $b['at'], (string) $a['at']));

        return $rows;
    }

    private static function clean(mixed $value): string
    {
        $value = trim((string) $value);
        $value = str_replace(["\r\n", "\r"], "\n", $value);

        if (function_exists('mb_substr')) {
            return mb_substr($value, 0, 2000);
        }

        return substr($value, 0, 2000);
    }
}
