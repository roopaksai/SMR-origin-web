<?php
/**
 * @var bool  $sent
 * @var array $errors
 * @var array $old
 */
$sent     = $sent ?? false;
$errors   = $errors ?? [];
$old      = $old ?? [];
$address  = Settings::address();
$mapQuery = Settings::get('map_query');

// The first field with a problem gets the cursor, so keyboard and screen
// reader users land on it without hunting.
$firstError = '';
foreach (['name', 'phone', 'email', 'message'] as $key) {
    if (isset($errors[$key])) {
        $firstError = $key;
        break;
    }
}
$invalid = static fn(string $key): string => isset($errors[$key]) ? ' is-invalid' : '';
$focus   = static fn(string $key): string => $key === $firstError ? ' autofocus' : '';
$aria    = static fn(string $key): string => isset($errors[$key]) ? ' aria-invalid="true" aria-describedby="err-' . $key . '"' : '';

$waDigits = Settings::phoneDigits('whatsapp');
?>
<section class="page-head">
  <div class="container">
    <nav class="crumbs" aria-label="Breadcrumb">
      <a href="<?= e(url('')) ?>">Home</a>
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>
      <span aria-current="page">Contact Us</span>
    </nav>
    <h1>Contact <span style="color: var(--green-600);">SMR</span></h1>
    <p>Product enquiries, dealership and technical support from our office in Waddepalli, Telangana.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="contact-grid">
      <div class="form-card">
        <h2>Send us an enquiry</h2>
        <p>Tell us your crop and requirement. Our team replies on the phone or WhatsApp within one working day.</p>

        <?php if ($sent): ?>
        <div class="alert alert--ok" role="status">
          <strong>Thank you.</strong> Your enquiry has reached us and we will contact you shortly.
        </div>
        <?php endif; ?>

        <?php if (isset($errors['spam'])): ?>
        <div class="alert alert--error" role="alert">Your submission was rejected. Please try again.</div>
        <?php elseif ($errors !== []): ?>
        <div class="alert alert--error" role="alert">Please correct the highlighted fields below.</div>
        <?php endif; ?>

        <form method="post" action="<?= e(url('contact')) ?>#enquiry" id="enquiry" novalidate>
          <?= Csrf::field() ?>
          <input type="text" name="website" value="" class="honeypot" tabindex="-1" autocomplete="off" aria-hidden="true">

          <div class="field-row">
            <div class="field<?= $invalid('name') ?>">
              <label for="f-name">Name <span class="req" aria-hidden="true">*</span></label>
              <input type="text" id="f-name" name="name" value="<?= e($old['name'] ?? '') ?>" required<?= $focus('name') ?><?= $aria('name') ?>>
              <?php if (isset($errors['name'])): ?><span class="field__error" id="err-name"><?= e($errors['name']) ?></span><?php endif; ?>
            </div>
            <div class="field<?= $invalid('phone') ?>">
              <label for="f-phone">Phone / WhatsApp <span class="req" aria-hidden="true">*</span></label>
              <input type="tel" id="f-phone" name="phone" value="<?= e($old['phone'] ?? '') ?>" required<?= $focus('phone') ?><?= $aria('phone') ?>>
              <?php if (isset($errors['phone'])): ?><span class="field__error" id="err-phone"><?= e($errors['phone']) ?></span><?php endif; ?>
            </div>
          </div>

          <div class="field-row">
            <div class="field<?= $invalid('email') ?>">
              <label for="f-email">Email</label>
              <input type="email" id="f-email" name="email" value="<?= e($old['email'] ?? '') ?>"<?= $focus('email') ?><?= $aria('email') ?>>
              <?php if (isset($errors['email'])): ?><span class="field__error" id="err-email"><?= e($errors['email']) ?></span><?php endif; ?>
            </div>
            <div class="field">
              <label for="f-crop">Crop</label>
              <input type="text" id="f-crop" name="crop" value="<?= e($old['crop'] ?? '') ?>" placeholder="Cotton, chilli, paddy…">
            </div>
          </div>

          <div class="field<?= $invalid('message') ?>">
            <label for="f-message">Requirement <span class="req" aria-hidden="true">*</span></label>
            <textarea id="f-message" name="message" rows="5" required<?= $focus('message') ?><?= $aria('message') ?>><?= e($old['message'] ?? '') ?></textarea>
            <?php if (isset($errors['message'])): ?><span class="field__error" id="err-message"><?= e($errors['message']) ?></span><?php endif; ?>
          </div>

          <div class="field" style="margin-top:22px">
            <button type="submit" class="btn">Send enquiry</button>
          </div>
        </form>
      </div>

      <div>
        <div class="info-card">
          <h2>Address Info</h2>
          <ul class="info-list">
            <li>
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 1 1 16 0z"/><circle cx="12" cy="10" r="3"/></svg>
              <span>
                <strong>Corporate office</strong>
                <?= e(Settings::get('company_name')) ?>,<br>
                <?= e(Settings::get('address_line1')) ?>, <?= e(Settings::get('address_line2')) ?>,<br>
                <?= e(Settings::get('address_line3')) ?>
              </span>
            </li>
            <li>
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
              <span><strong>Phone</strong><a href="tel:<?= e(Settings::phoneDigits()) ?>"><?= e(Settings::get('phone')) ?></a></span>
            </li>
            <?php if ($waDigits !== ''): ?>
            <li>
              <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm5.3 14.1c-.2.6-1.3 1.2-1.8 1.2-.5.1-1 .1-1.7-.1a12 12 0 0 1-6.9-6.1c-.5-.9-.7-1.7-.5-2.4.1-.5.6-1.1 1-1.3.2-.1.5-.1.7 0 .2.1.8 1.3.9 1.5.1.2 0 .4-.1.6l-.5.6c-.1.2-.2.3 0 .6a9 9 0 0 0 3.9 3.3c.3.1.5.1.7-.1l.8-.9c.2-.2.4-.2.6-.1l1.6.8c.2.1.4.2.4.4s0 .8-.1 1z"/></svg>
              <span><strong>WhatsApp</strong><a href="https://wa.me/<?= e($waDigits) ?>" target="_blank" rel="noopener">Chat with us</a></span>
            </li>
            <?php endif; ?>
            <li>
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/></svg>
              <span><strong>Email</strong><a href="mailto:<?= e(Settings::get('email')) ?>"><?= e(Settings::get('email')) ?></a></span>
            </li>
          </ul>
        </div>

        <div class="map">
          <iframe
            src="https://www.google.com/maps?q=<?= e(rawurlencode($mapQuery)) ?>&amp;output=embed"
            title="Map showing <?= e($address) ?>"
            width="100%" height="300" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
      </div>
    </div>
  </div>
</section>
