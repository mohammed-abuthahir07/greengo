<div class="two-col">
  <div class="panel reveal">
    <h2>Rate history</h2>
    <?php if (empty($rates)): ?>
      <div class="empty-state">
        <div class="empty-visual" aria-hidden="true"></div>
        <h3>No rates</h3>
        <p>Add a rate version to publish ₹/kg for a category.</p>
      </div>
    <?php else: ?>
    <div class="table-wrap">
      <table class="data-table">
        <thead><tr><th>Category</th><th>Zone</th><th>Rate</th><th>From</th><th>To</th></tr></thead>
        <tbody>
        <?php foreach ($rates as $r): ?>
          <tr>
            <td><?= e($r['category_name']) ?></td>
            <td><?= e($r['zone_name'] ?? 'All zones') ?></td>
            <td><?= money($r['rate_per_unit']) ?></td>
            <td><?= e($r['effective_from']) ?></td>
            <td><?= e($r['effective_to'] ?? 'Current') ?></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php endif; ?>
  </div>
  <div class="panel reveal">
    <h2>Add rate version</h2>
    <form method="post" action="<?= url('/admin/rates') ?>" class="form-stack">
      <?= csrf_field() ?>
      <label>Category
        <select name="waste_category_id" required>
          <?php foreach ($categories as $c): ?>
            <option value="<?= (int)$c['id'] ?>"><?= e($c['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </label>
      <label>Zone (optional)
        <select name="zone_id">
          <option value="">All zones</option>
          <?php foreach ($zones as $z): ?>
            <option value="<?= (int)$z['id'] ?>"><?= e($z['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </label>
      <label>Rate per kg<input type="number" step="0.01" name="rate_per_unit" required></label>
      <label>Effective from<input type="date" name="effective_from" value="<?= e(date('Y-m-d')) ?>"></label>
      <label>Notes<input name="notes"></label>
      <button class="btn btn-primary" type="submit">Save version</button>
    </form>
  </div>
</div>
