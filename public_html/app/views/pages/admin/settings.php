<?php
/** @var array $values */
$field = static function (string $key, string $label, string $hint = '', string $type = 'text') use ($values): string {
    $html  = '<label for="s-' . $key . '">' . e($label);
    $html .= $hint !== '' ? ' <span class="hint">' . e($hint) . '</span>' : '';
    $html .= '</label>';
    $html .= '<input type="' . $type . '" id="s-' . $key . '" name="' . $key . '" value="' . e((string) ($values[$key] ?? '')) . '">';

    return $html;
};
?>
<h1>Site settings</h1>
<p class="lead">These values appear in the header, the footer and the contact page. Changing one here updates every page.</p>

<form method="post" action="<?= e(url('admin/settings.php')) ?>">
  <?= Csrf::field() ?>

  <div class="card">
    <h2 style="margin-top:0">Company</h2>
    <?= $field('company_name', 'Company name') ?>
    <?= $field('tagline', 'Tagline') ?>
  </div>

  <div class="card">
    <h2 style="margin-top:0">Contact</h2>
    <div class="row-2">
      <div><?= $field('phone', 'Phone', 'shown in the top bar') ?></div>
      <div><?= $field('whatsapp', 'WhatsApp number', 'used for the wa.me link') ?></div>
    </div>
    <?= $field('email', 'Email', 'enquiries are also sent to this address') ?>
  </div>

  <div class="card">
    <h2 style="margin-top:0">Address</h2>
    <?= $field('address_line1', 'Address line 1') ?>
    <?= $field('address_line2', 'Address line 2') ?>
    <?= $field('address_line3', 'Address line 3') ?>
    <?= $field('map_query', 'Map search text', 'what Google Maps should look for') ?>
  </div>

  <div class="card">
    <h2 style="margin-top:0">Social links</h2>
    <p class="muted">Leave empty to hide the icon.</p>
    <div class="row-2">
      <div><?= $field('facebook', 'Facebook URL') ?></div>
      <div><?= $field('twitter', 'X / Twitter URL') ?></div>
    </div>
    <div class="row-2">
      <div><?= $field('youtube', 'YouTube URL') ?></div>
      <div><?= $field('linkedin', 'LinkedIn URL') ?></div>
    </div>
  </div>

  <div class="actions"><button type="submit" class="btn">Save settings</button></div>
</form>
