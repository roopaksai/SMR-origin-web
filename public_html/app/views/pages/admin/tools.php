<?php
/** @var array $checks  list of [label, ok(bool|null), detail] */
$checks = $checks ?? [];
$badge  = static fn(?bool $ok): string => $ok === null
    ? 'badge badge-draft'
    : ($ok ? 'badge badge-live' : 'badge badge-draft');
$text = static fn(?bool $ok): string => $ok === null ? 'Info' : ($ok ? 'OK' : 'Check');
?>
<h1>Health check</h1>
<p class="lead">Run this after uploading to the hosting account. Everything here must say OK.</p>

<div class="table-wrap">
  <table class="grid">
    <thead><tr><th style="width:260px">Item</th><th style="width:100px">Status</th><th>Detail</th></tr></thead>
    <tbody>
      <?php foreach ($checks as [$label, $ok, $detail]): ?>
      <tr>
        <td><strong><?= e($label) ?></strong></td>
        <td><span class="<?= $badge($ok) ?>"><?= $text($ok) ?></span></td>
        <td class="muted"><?= e($detail) ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
