<?php
/** Contact page + enquiry handling. */

declare(strict_types=1);

require __DIR__ . '/app/bootstrap.php';

$sent   = false;
$errors = [];
$old    = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!Csrf::check($_POST['_token'] ?? null)) {
        $errors['spam'] = 'Rejected.';
    } else {
        $errors = Enquiries::validate($_POST);
        $old    = array_map(static fn($v): string => is_string($v) ? $v : '', $_POST);

        if ($errors === []) {
            Enquiries::add($_POST);
            notify_enquiry($_POST);
            redirect('contact?sent=1', 303);
        }
    }
}

$sent = isset($_GET['sent']);

View::render('contact', [
    'seo'    => Seo::forPage('contact'),
    'sent'   => $sent,
    'errors' => $errors,
    'old'    => $old,
]);

/** Best-effort email. The enquiry is already saved either way. */
function notify_enquiry(array $input): void
{
    $to      = Settings::get('email');
    $subject = 'Website enquiry from ' . trim((string) ($input['name'] ?? ''));
    $body    = "Name: " . trim((string) ($input['name'] ?? '')) . "\n"
        . "Phone: " . trim((string) ($input['phone'] ?? '')) . "\n"
        . "Email: " . trim((string) ($input['email'] ?? '')) . "\n"
        . "Crop: " . trim((string) ($input['crop'] ?? '')) . "\n\n"
        . trim((string) ($input['message'] ?? ''));

    $headers = [
        'From: SMR Agro Nutrients <' . $to . '>',
        'Reply-To: ' . (filter_var($input['email'] ?? '', FILTER_VALIDATE_EMAIL) ?: $to),
        'Content-Type: text/plain; charset=UTF-8',
    ];

    @mail($to, $subject, $body, implode("\r\n", $headers));
}
