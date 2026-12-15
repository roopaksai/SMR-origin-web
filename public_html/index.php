<?php
/** Home page. */

declare(strict_types=1);

require __DIR__ . '/app/bootstrap.php';

$sliderScripts = [
    'js/masterslider/jquery.easing.min.js',
    'js/masterslider/masterslider.min.js',
    'js/owl-carousel/owl.carousel.min.js',
    'js/owl-carousel/custom.js',
];

View::render('home', [
    'seo' => Seo::forPage('home'),
    'styles' => [
        'js/masterslider/style/masterslider.css',
        'js/owl-carousel/owl.carousel.css',
    ],
    'scripts' => $sliderScripts,
    'init' => <<<'JS'
(function($){
  var slider = new MasterSlider();
  slider.control('arrows');
  slider.control('bullets');
  slider.setup('masterslider', {
    width:1600, height:650, space:0, speed:45,
    layout:'fullwidth', loop:true, preload:0, autoplay:true, view:"parallaxMask"
  });
})(jQuery);
JS,
    'featured' => Products::featured(),
]);
