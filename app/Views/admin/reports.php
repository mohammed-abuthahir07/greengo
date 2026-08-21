<div class="kpi-grid">
  <article class="kpi reveal"><p class="eyebrow">Collected pickups</p><strong data-count="<?= (int)$pickupStats['collected'] ?>"><?= (int)$pickupStats['collected'] ?></strong></article>
  <article class="kpi kpi-wallet reveal"><p class="eyebrow">Wallet payouts</p><strong><?= money($paidOut) ?></strong></article>
</div>
<div class="panel reveal">
  <div class="panel-head">
    <h2>Collection by category</h2>
    <div class="chip-row">
      <a class="btn btn-ghost btn-sm" href="<?= url('/admin/reports/csv') ?>">Download CSV</a>
      <a class="btn btn-primary btn-sm" href="<?= url('/admin/reports/pdf') ?>" target="_blank" rel="noopener">Download PDF</a>
    </div>
  </div>
  <?php if (empty($byCategory)): ?>
    <div class="empty-state">
      <div class="empty-visual" aria-hidden="true"></div>
      <h3>No collection data</h3>
      <p>Category totals appear after collectors confirm weights.</p>
    </div>
  <?php else: ?>
    <?php
      $kgValues = array_map(static fn($r) => (float)$r['kg'], $byCategory);
      $maxKg = max($kgValues ?: [1]);
    ?>
    <div class="bars" aria-hidden="true">
      <?php foreach ($byCategory as $row): ?>
        <?php $pct = $maxKg > 0 ? (int)round(((float)$row['kg'] / $maxKg) * 100) : 0; ?>
        <div class="bar-item">
          <span class="bar-label"><?= e($row['name']) ?></span>
          <div class="bar-track"><span class="bar-fill" style="--bar: <?= $pct ?>%"></span></div>
          <span class="bar-value"><?= number_format((float)$row['kg'], 2) ?> kg</span>
        </div>
      <?php endforeach; ?>
    </div>
    <div class="table-wrap">
      <table class="data-table">
        <thead><tr><th>Category</th><th>kg</th><th>Amount</th></tr></thead>
        <tbody>
        <?php foreach ($byCategory as $row): ?>
          <tr>
            <td><?= e($row['name']) ?></td>
            <td><?= number_format((float)$row['kg'], 2) ?></td>
            <td><?= money($row['amount']) ?></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>
