<?php
/** Admin home: the product list. */

declare(strict_types=1);

require dirname(__DIR__) . '/app/bootstrap.php';
Auth::require();

View::render('admin/products', [
    'title'    => 'Products',
    'products' => Products::all(),
], 'admin');
