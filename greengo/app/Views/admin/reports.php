<div class="kpi-grid">
  <article class="kpi reveal"><p class="eyebrow">Collected pickups</p><strong><?= (int)$pickupStats['collected'] ?></strong></article>
  <article class="kpi reveal"><p class="eyebrow">Wallet payouts</p><strong><?= money($paidOut) ?></strong></article>
</div>
<div class="panel reveal">
  <h2>Collection by category</h2>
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
  <p class="hint">Export hooks: CSV/PDF can plug into this report query via `feature_flags.pdf_invoices`.</p>
</div>
