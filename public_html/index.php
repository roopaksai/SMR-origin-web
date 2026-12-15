<?php
/** Home page. */

declare(strict_types=1);

require __DIR__ . '/app/bootstrap.php';

View::render('home', [
    'seo'      => Seo::forPage('home'),
    'featured' => Products::featured(),
]);
