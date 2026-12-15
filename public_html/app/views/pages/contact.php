<?php
/**
 * @var bool  $sent
 * @var array $errors
 * @var array $old
 */
$sent      = $sent ?? false;
$errors    = $errors ?? [];
$old       = $old ?? [];
$address   = Settings::address();
$mapQuery  = Settings::get('map_query');
?>
<section>
  <div class="pagenation-holder">
    <div class="container">
      <div class="row">
        <div class="col-md-6"><h4>Contact SMR</h4></div>
        <div class="col-md-6 text-right">
          <div class="pagenation_links"><a href="<?= e(url('')) ?>">Home</a><i> / </i>Contact Us</div>
        </div>
      </div>
    </div>
  </div>
</section>
<div class="clearfix"></div>

<section class="sec-padding">
  <div class="container">
    <div class="row">
      <div class="col-md-7">
        <h1 class="h3">Send us an enquiry</h1>
        <p>Tell us your crop and requirement. Our team replies on the phone or WhatsApp within one working day.</p>

        <?php if ($sent): ?>
          <div class="alert alert-success" role="status">
            <strong>Thank you.</strong> Your enquiry has reached us and we will contact you shortly.
          </div>
        <?php endif; ?>

        <?php if (isset($errors['spam'])): ?>
          <div class="alert alert-danger" role="alert">Your submission was rejected. Please try again.</div>
        <?php elseif ($errors !== []): ?>
          <div class="alert alert-danger" role="alert">Please correct the highlighted fields below.</div>
        <?php endif; ?>

        <form method="post" action="<?= e(url('contact')) ?>" class="smr-form" novalidate>
          <?= Csrf::field() ?>
          <input type="text" name="website" value="" class="smr-honeypot" tabindex="-1" autocomplete="off" aria-hidden="true">

          <div class="row">
            <div class="col-sm-6">
              <label for="f-name">Name *</label>
              <input type="text" id="f-name" name="name" value="<?= e($old['name'] ?? '') ?>" required>
              <?php if (isset($errors['name'])): ?><span class="smr-error"><?= e($errors['name']) ?></span><?php endif; ?>
            </div>
            <div class="col-sm-6">
              <label for="f-phone">Phone / WhatsApp *</label>
              <input type="tel" id="f-phone" name="phone" value="<?= e($old['phone'] ?? '') ?>" required>
              <?php if (isset($errors['phone'])): ?><span class="smr-error"><?= e($errors['phone']) ?></span><?php endif; ?>
            </div>
          </div>

          <div class="row">
            <div class="col-sm-6">
              <label for="f-email">Email</label>
              <input type="email" id="f-email" name="email" value="<?= e($old['email'] ?? '') ?>">
              <?php if (isset($errors['email'])): ?><span class="smr-error"><?= e($errors['email']) ?></span><?php endif; ?>
            </div>
            <div class="col-sm-6">
              <label for="f-crop">Crop</label>
              <input type="text" id="f-crop" name="crop" value="<?= e($old['crop'] ?? '') ?>" placeholder="Cotton, chilli, paddy…">
            </div>
          </div>

          <label for="f-message">Requirement *</label>
          <textarea id="f-message" name="message" rows="5" required><?= e($old['message'] ?? '') ?></textarea>
          <?php if (isset($errors['message'])): ?><span class="smr-error"><?= e($errors['message']) ?></span><?php endif; ?>

          <button type="submit" class="btn btn-orange-2 btn-xround">Send enquiry</button>
        </form>
      </div>

      <div class="col-md-5">
        <h2 class="h4">Address Info</h2>
        <ul class="address-info">
          <li><?= e(Settings::get('company_name')) ?>.,</li>
          <li><?= e(Settings::get('address_line1')) ?>, <?= e(Settings::get('address_line2')) ?>,</li>
          <li><?= e(Settings::get('address_line3')) ?></li>
          <li><i class="fa fa-phone"></i> <a href="tel:<?= e(Settings::phoneDigits()) ?>"><?= e(Settings::get('phone')) ?></a></li>
          <li><i class="fa fa-whatsapp"></i> <a href="https://wa.me/<?= e(Settings::phoneDigits('whatsapp')) ?>" target="_blank" rel="noopener">WhatsApp</a></li>
          <li><i class="fa fa-envelope"></i> <a href="mailto:<?= e(Settings::get('email')) ?>"><?= e(Settings::get('email')) ?></a></li>
        </ul>

        <div class="smr-map">
          <iframe
            src="https://www.google.com/maps?q=<?= e(rawurlencode($mapQuery)) ?>&amp;output=embed"
            title="Map showing <?= e($address) ?>"
            width="100%" height="320" style="border:0" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
      </div>
    </div>
  </div>
</section>
<div class="clearfix"></div>
