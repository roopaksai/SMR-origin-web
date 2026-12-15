<?php /** @var array $enquiries */ ?>
<h1>Enquiries</h1>
<p class="lead">
  Every contact-form submission is stored here, even if the email failed. <?= count($enquiries) ?> total.
</p>

<?php if ($enquiries === []): ?>
<div class="card"><p class="muted" style="margin:0">No enquiries yet.</p></div>
<?php else: ?>
<div class="table-wrap">
  <table class="grid">
    <thead>
      <tr>
        <th style="width:150px">Received</th>
        <th style="width:160px">Name</th>
        <th style="width:150px">Phone</th>
        <th>Message</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($enquiries as $row): ?>
      <tr>
        <td class="muted"><?= e(date('d M Y, H:i', strtotime((string) $row['at']))) ?></td>
        <td>
          <strong><?= e($row['name']) ?></strong>
          <?php if (($row['email'] ?? '') !== ''): ?><div class="muted"><?= e($row['email']) ?></div><?php endif; ?>
          <?php if (($row['crop'] ?? '') !== ''): ?><div class="muted">Crop: <?= e($row['crop']) ?></div><?php endif; ?>
        </td>
        <td><a href="tel:<?= e(preg_replace('/\D+/', '', (string) $row['phone'])) ?>"><?= e($row['phone']) ?></a></td>
        <td><?= nl2br(e($row['message'])) ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php endif; ?>
