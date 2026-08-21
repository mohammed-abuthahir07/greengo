<div class="kpi-grid">
  <article class="kpi reveal">
    <p class="eyebrow">This month so far (<?= e(date('Y-m')) ?>)</p>
    <strong><?= money($accrual['total_amount'] ?? 0) ?></strong>
    <span><?= number_format((float)($accrual['total_weight'] ?? 0), 2) ?> kg non-recyclable</span>
  </article>
</div>
<div class="panel reveal">
  <h2>Invoices</h2>
  <?php if (!$invoices): ?>
    <div class="empty-state">
      <div class="empty-visual" aria-hidden="true"></div>
      <h3>No invoices yet</h3>
      <p>Charges keep adding up until admin runs billing.</p>
    </div>
  <?php else: ?>
  <div class="table-wrap">
    <table class="data-table">
      <thead><tr><th>Month</th><th>Weight</th><th>Amount</th><th>Wallet offset</th><th>Net</th><th>Status</th><th></th></tr></thead>
      <tbody>
      <?php foreach ($invoices as $inv): ?>
        <tr>
          <td><?= e($inv['billing_month']) ?></td>
          <td><?= number_format((float)$inv['total_weight_kg'], 2) ?> kg</td>
          <td><?= money($inv['total_amount']) ?></td>
          <td><?= money($inv['wallet_offset']) ?></td>
          <td><?= money($inv['net_payable']) ?></td>
          <td><?= status_badge($inv['status']) ?></td>
          <td><a class="btn btn-primary btn-sm" href="<?= url('/app/bills/' . (int)$inv['id'] . '/pdf') ?>" target="_blank" rel="noopener">PDF</a></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php endif; ?>
</div>
