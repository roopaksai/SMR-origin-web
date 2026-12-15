<?php
/**
 * Photo galleries. /gallery shows the factory photos, /gallery/events the
 * event photos. Both are built from whatever is in the folder.
 */

declare(strict_types=1);

require __DIR__ . '/app/bootstrap.php';

$view = (string) ($_GET['view'] ?? '');

if ($view === 'events') {
    $data = [
        'seo'     => Seo::forPage('gallery', 'Event Gallery | SMR Agro Nutrients'),
        'folder'  => 'images/img_gal/events',
        'heading' => 'Event Gallery',
        'crumb'   => 'Events',
        'lead'    => 'EVENTS',
    ];
} else {
    $data = [
        'seo'     => Seo::forPage('gallery'),
        'folder'  => 'images/img_gal/opening',
        'heading' => 'Image Gallery',
        'crumb'   => 'Gallery',
        'lead'    => 'NEW FACTORY',
    ];
}

$data['styles']  = ['js/cubeportfolio/cubeportfolio.min.css'];
$data['scripts'] = [
    'js/cubeportfolio/jquery.cubeportfolio.min.js',
    'js/cubeportfolio/main.js',
];

View::render('gallery', $data);
