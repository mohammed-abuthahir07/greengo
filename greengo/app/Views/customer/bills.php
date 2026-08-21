<div class="kpi-grid">
  <article class="kpi reveal">
    <p class="eyebrow">Running accrual (<?= e(date('Y-m')) ?>)</p>
    <strong><?= money($accrual['total_amount'] ?? 0) ?></strong>
    <span><?= number_format((float)($accrual['total_weight'] ?? 0), 2) ?> kg non-recyclable</span>
  </article>
</div>
<div class="panel reveal">
  <h2>Invoices</h2>
  <div class="table-wrap">
    <table class="data-table">
      <thead><tr><th>Month</th><th>Weight</th><th>Amount</th><th>Wallet offset</th><th>Net</th><th>Status</th></tr></thead>
      <tbody>
      <?php foreach ($invoices as $inv): ?>
        <tr>
          <td><?= e($inv['billing_month']) ?></td>
          <td><?= number_format((float)$inv['total_weight_kg'], 2) ?> kg</td>
          <td><?= money($inv['total_amount']) ?></td>
          <td><?= money($inv['wallet_offset']) ?></td>
          <td><?= money($inv['net_payable']) ?></td>
          <td><?= status_badge($inv['status']) ?></td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$invoices): ?><tr><td colspan="6">No invoices yet. Accrual continues until billing runs.</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
