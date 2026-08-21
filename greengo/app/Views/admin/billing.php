<div class="panel reveal">
  <h2>Run monthly billing</h2>
  <p>Sums non-recyclable collection items for the month, applies wallet offset if opted-in, writes invoices + ledger debit.</p>
  <form method="post" action="<?= url('/admin/billing/run') ?>" class="form-stack form-inline">
    <?= csrf_field() ?>
    <label>Billing month
      <input type="month" name="billing_month" value="<?= e(date('Y-m')) ?>">
    </label>
    <button class="btn btn-primary" type="submit">Generate invoices</button>
  </form>
</div>
<div class="panel reveal">
  <h2>Invoices</h2>
  <div class="table-wrap">
    <table class="data-table">
      <thead><tr><th>Customer</th><th>Month</th><th>Amount</th><th>Offset</th><th>Net</th><th>Status</th></tr></thead>
      <tbody>
      <?php foreach ($invoices as $inv): ?>
        <tr>
          <td><?= e($inv['full_name']) ?></td>
          <td><?= e($inv['billing_month']) ?></td>
          <td><?= money($inv['total_amount']) ?></td>
          <td><?= money($inv['wallet_offset']) ?></td>
          <td><?= money($inv['net_payable']) ?></td>
          <td><?= status_badge($inv['status']) ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
