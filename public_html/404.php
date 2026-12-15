<?php
/** Fallback for any URL that does not match a route. */

declare(strict_types=1);

require __DIR__ . '/app/bootstrap.php';

abort_404();
