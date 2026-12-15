<?php
/**
 * Local overrides. Deployed copy keeps ENVIRONMENT = 'production'.
 * This file is small on purpose: real settings live in app/data/settings.json
 * and are editable from /admin/settings.
 */

declare(strict_types=1);

define('APP_ENV', 'local');   // 'local' | 'production'
define('APP_NAME', 'SMR Agro Nutrients');
define('CANONICAL_HOST', 'www.smragronutrients.com');
