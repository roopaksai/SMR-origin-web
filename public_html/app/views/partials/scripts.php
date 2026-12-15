<?php
/**
 * Script bundle. Only what the current page needs is loaded.
 * $scripts = extra library paths, $init = inline JS for the page.
 */
$scripts = $scripts ?? [];
$init    = $init ?? '';

$common = [
    'js/universal/jquery.js',
    'js/bootstrap/bootstrap.min.js',
    'js/mainmenu/customeUI.js',
    'js/mainmenu/jquery.sticky.js',
    'js/scrolltotop/totop.js',
    'js/scripts/functions.js',
];

foreach (array_merge($common, $scripts) as $src) {
    echo '<script src="' . e(asset($src)) . '"></script>' . PHP_EOL;
}

if ($init !== '') {
    echo '<script>' . $init . '</script>' . PHP_EOL;
}
