<?php
/** About page. Copy lives in app/views/content/about.php and is unchanged. */

declare(strict_types=1);

require __DIR__ . '/app/bootstrap.php';

View::render('about', ['seo' => Seo::forPage('about')]);
