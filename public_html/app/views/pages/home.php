<?php /** @var array $featured */ ?>
<div class="master-slider ms-skin-default" id="masterslider">

  <div class="ms-slide slide-1" data-delay="9">
    <div class="slide-pattern"></div>
    <img src="<?= e(asset('js/masterslider/blank.gif')) ?>" data-src="<?= e(asset('images/slide1.jpg')) ?>" alt="">
    <h2 class="ms-layer text14" style="top: 200px; font-weight:bold; color:#D7FB79;" data-type="text" data-delay="500" data-ease="easeOutExpo" data-duration="1230" data-effect="scale(1.5,1.6)"> Best Quality</h2>
    <h2 class="ms-layer text14" style="top: 270px; font-weight:bold; color:#D7FB79;" data-type="text" data-delay="500" data-ease="easeOutExpo" data-duration="1230" data-effect="scale(1.5,1.6)"> Nutrients &amp; Services</h2>
    <h3 class="ms-layer text6" style="top: 330px; font-weight:bold; color:#D7FB79;" data-type="text" data-effect="top(45)" data-duration="2000" data-delay="1500" data-ease="easeOutExpo"> We provide the best quality nutrients and services to farmers and nutrition management. </h3>
    <a class="ms-layer sbut5 orange" href="<?= e(url('products')) ?>" style="left: 800px; top: 420px;" data-type="text" data-delay="2500" data-ease="easeOutExpo" data-duration="1200" data-effect="scale(1.5,1.6)"> Get started </a>
    <a class="ms-layer sbut1 orange" href="<?= e(url('about')) ?>" style="left: 640px; top: 420px;" data-type="text" data-delay="2500" data-ease="easeOutExpo" data-duration="1200" data-effect="scale(1.5,1.6)"> Read more </a>
  </div>

  <div class="ms-slide slide-2" data-delay="9">
    <div class="slide-pattern"></div>
    <img src="<?= e(asset('js/masterslider/blank.gif')) ?>" data-src="<?= e(asset('images/slide2.jpg')) ?>" alt="">
    <h2 class="ms-layer text60" style="left:450px; top: 150px;" data-type="text" data-delay="500" data-ease="easeOutExpo" data-duration="1230" data-effect="skewleft(30,80)"> Best Quality</h2>
    <h2 class="ms-layer text62" style="left:550px; top: 210px;" data-type="text" data-delay="1000" data-ease="easeOutExpo" data-duration="1230" data-effect="skewleft(30,80)"> Nutrients</h2>
    <h2 class="ms-layer text61" style="left:620px; top: 290px;" data-type="text" data-delay="1500" data-ease="easeOutExpo" data-duration="1230" data-effect="skewleft(30,80)"> &amp; Services</h2>
    <a class="ms-layer sbut5 orange" href="<?= e(url('products')) ?>" style="left: 800px; top: 420px;" data-type="text" data-delay="2500" data-ease="easeOutExpo" data-duration="1200" data-effect="scale(1.5,1.6)"> Get started </a>
    <a class="ms-layer sbut1 orange" href="<?= e(url('about')) ?>" style="left: 640px; top: 420px;" data-type="text" data-delay="2500" data-ease="easeOutExpo" data-duration="1200" data-effect="scale(1.5,1.6)"> Read more </a>
  </div>

  <div class="ms-slide slide-3" data-delay="9">
    <div class="slide-pattern"></div>
    <img src="<?= e(asset('js/masterslider/blank.gif')) ?>" data-src="<?= e(asset('images/slide3.jpg')) ?>" alt="">
    <h2 class="ms-layer text14" style="top: 200px; font-weight:bold; color:#FFCC2A;" data-type="text" data-delay="500" data-ease="easeOutExpo" data-duration="1230" data-effect="skewleft(30,80)"> Best Quality</h2>
    <h2 class="ms-layer text14" style="top: 270px; font-weight:bold; color:#FFCC2A;" data-type="text" data-delay="1000" data-ease="easeOutExpo" data-duration="1230" data-effect="skewleft(30,80)"> Nutrients &amp; Services</h2>
    <h3 class="ms-layer text6" style="top: 330px; font-weight:bold; color:#FFCC2A;" data-type="text" data-effect="top(45)" data-duration="2000" data-delay="1500" data-ease="easeOutExpo"> We provide the best quality nutrients and services to farmers and nutrition management. </h3>
    <a class="ms-layer sbut5 orange" href="<?= e(url('products')) ?>" style="left: 800px; top: 420px;" data-type="text" data-delay="2000" data-ease="easeOutExpo" data-duration="1200" data-effect="scale(1.5,1.6)"> Get started </a>
    <a class="ms-layer sbut1 orange" href="<?= e(url('about')) ?>" style="left: 640px; top: 420px;" data-type="text" data-delay="2500" data-ease="easeOutExpo" data-duration="1200" data-effect="scale(1.5,1.6)"> Read more </a>
  </div>

</div>
<div class="clearfix"></div>

<section class="section-orange-2 section-less-padding">
  <div class="container">
    <div class="row">
      <div class="col-md-9">
        <h2 class="text-white muli h4"><?= e(Settings::get('company_name')) ?></h2>
        <p class="text-white"><?= e(Settings::get('tagline')) ?></p>
      </div>
      <div class="col-md-3">
        <div class="margin-top2"></div>
        <a class="btn btn-border white-2 btn-large pull-right" href="<?= e(url('about')) ?>">Read more</a>
      </div>
    </div>
  </div>
</section>
<div class="clearfix"></div>

<section class="sec-padding">
  <div class="container">
    <div class="row">
      <div class="col-xs-12 text-center">
        <h2 class="section-title-1 uppercase">Welcome to SMR AGRO NUTRIENTS</h2>
        <div class="title-line-8"></div>
        <p class="sub-title"><?= e(Settings::get('tagline')) ?></p>
      </div>
      <div class="clearfix"></div>

      <?php
      $boxes = [
          ['fa-users',     'Our Team',    'We provide the best quality nutrients and services to farmers and nutrition management.'],
          ['fa-leaf',      'Our Mission', 'We provide the best quality nutrients and services to farmers and nutrition management.'],
          ['fa-pie-chart', 'Our Success', 'We provide the best quality nutrients and services to farmers and nutrition management.'],
          ['fa-bell',      'Our Events',  'We provide the best quality nutrients and services to farmers and nutrition management.'],
      ];
      foreach ($boxes as [$icon, $title, $copy]):
      ?>
      <div class="col-md-3 col-sm-6">
        <div class="feature-box10 text-center bmargin">
          <div class="iconbox-small round orange2 grayoutline2"><i class="fa <?= $icon ?>"></i></div>
          <br>
          <h3 class="h4"><?= e($title) ?></h3>
          <p><?= e($copy) ?></p>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<div class="clearfix"></div>

<section>
  <div class="pagenation-holder">
    <div class="container">
      <div class="row">
        <div class="col-md-6">
          <h2 class="h3">Featured Products</h2>
        </div>
        <div class="divider-line solid light margin"></div>
      </div>
    </div>
  </div>
</section>
<div class="clearfix"></div>

<section class="sec-padding">
  <div class="container">
    <div class="row">
      <div class="col-md-12">
        <div class="carousel_holder">
          <div id="owl-demo5" class="owl-carousel">
            <?php foreach ($featured as $product): ?>
            <div class="item">
              <a href="<?= e(url('products/' . $product['slug'])) ?>">
                <img src="<?= e(asset($product['image'])) ?>" alt="<?= e($product['image_alt'] ?: $product['name']) ?>" width="300" height="300" loading="lazy">
              </a>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<div class="clearfix"></div>

<section class="parallax-section15">
  <div class="container sec-tpadding-1 sec-bpadding-1">
    <div class="row">
      <div class="col-md-8 col-centered">
        <h2 class="uppercase section-title text-white text-bold h3" style="padding-top:15px;">PROMINENT NAME IN PLANT NUTRIENTS SEGMENT</h2>
        <p class="text-white" style="font-size:18px; font-weight:bold;"><?= e(Settings::get('tagline')) ?></p>
        <br><br>
        <a class="sh-btn sh-btn-blue sh-btn-medium sh-btn-round margin" href="<?= e(url('contact')) ?>">Send Enquiry</a>
      </div>
    </div>
  </div>
</section>
<div class="clearfix"></div>
