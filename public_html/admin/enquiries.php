<?php
/** Contact-form inbox. */

declare(strict_types=1);

require dirname(__DIR__) . '/app/bootstrap.php';
Auth::require();

View::render('admin/enquiries', [
    'title'     => 'Enquiries',
    'enquiries' => Enquiries::all(),
], 'admin');
