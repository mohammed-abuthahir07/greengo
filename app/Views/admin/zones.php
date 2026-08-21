<div class="two-col">
  <div class="panel reveal">
    <h2>Zones / wards</h2>
    <?php if (empty($zones)): ?>
      <div class="empty-state">
        <div class="empty-visual" aria-hidden="true"></div>
        <h3>No zones</h3>
        <p>Create a zone to start assigning collectors and households.</p>
      </div>
    <?php else: ?>
    <div class="table-wrap">
      <table class="data-table">
        <thead><tr><th>Name</th><th>City</th><th>State</th><th>Active</th></tr></thead>
        <tbody>
        <?php foreach ($zones as $z): ?>
          <tr>
            <td><?= e($z['name']) ?></td>
            <td><?= e($z['city']) ?></td>
            <td><?= e($z['state']) ?></td>
            <td><?= (int)$z['is_active'] ? 'Yes' : 'No' ?></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php endif; ?>
  </div>
  <div class="panel reveal">
    <h2>Add zone</h2>
    <form method="post" action="<?= url('/admin/zones') ?>" class="form-stack">
      <?= csrf_field() ?>
      <label>Name<input name="name" required></label>
      <label>City<input name="city" required></label>
      <label>State<input name="state" value="Tamil Nadu"></label>
      <button class="btn btn-primary" type="submit">Create</button>
    </form>
  </div>
</div>
