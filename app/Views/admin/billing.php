<div class="panel reveal">
  <h2>Run monthly billing</h2>
      <p>This run calculates monthly non-recyclable collection charges, applies available wallet balance, and generates invoices and payment records.</p>
  <form method="post" action="<?= url('/admin/billing/run') ?>" class="form-stack form-inline" target="_blank">
    <?= csrf_field() ?>
    <label>Billing month
      <input type="month" name="billing_month" value="<?= e(date('Y-m')) ?>" required>
    </label>
    <button class="btn btn-primary" type="submit">Generate invoices</button>
  </form>
  <p class="hint">The PDF opens in a new tab. If bills already exist for that month, it still downloads them.</p>
</div>
<div class="panel reveal">
  <h2>Invoices</h2>
  <?php if (empty($invoices)): ?>
    <div class="empty-state">
      <div class="empty-visual" aria-hidden="true"></div>
      <h3>No invoices</h3>
      <p>Generated bills will appear here after a billing run.</p>
    </div>
  <?php else: ?>
  <div class="table-wrap">
    <table class="data-table">
      <thead><tr><th>Customer</th><th>Month</th><th>Amount</th><th>Offset</th><th>Net</th><th>Status</th><th></th></tr></thead>
      <tbody>
      <?php foreach ($invoices as $inv): ?>
        <tr>
          <td><?= e($inv['full_name']) ?></td>
          <td><?= e($inv['billing_month']) ?></td>
          <td><?= money($inv['total_amount']) ?></td>
          <td><?= money($inv['wallet_offset']) ?></td>
          <td><?= money($inv['net_payable']) ?></td>
          <td><?= status_badge($inv['status']) ?></td>
          <td><a class="btn btn-primary btn-sm" href="<?= url('/admin/invoices/' . (int)$inv['id'] . '/pdf') ?>" target="_blank" rel="noopener">PDF</a></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php endif; ?>
</div>
