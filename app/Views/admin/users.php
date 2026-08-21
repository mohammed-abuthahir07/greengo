<div class="two-col">
  <div class="panel reveal">
    <div class="panel-head">
      <h2>User management</h2>
    </div>
    <?php if (empty($users)): ?>
      <div class="empty-state">
        <div class="empty-visual" aria-hidden="true"></div>
        <h3>No users</h3>
        <p>Registered accounts will appear in this table.</p>
      </div>
    <?php else: ?>
    <div class="table-wrap">
      <table class="data-table">
        <thead><tr><th>Name</th><th>Phone</th><th>Role</th><th>Active</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($users as $u): ?>
          <tr>
            <td><?= e($u['full_name']) ?></td>
            <td><?= e($u['phone']) ?></td>
            <td><?= e(human_label((string)$u['role'])) ?></td>
            <td><?= (int)$u['is_active'] ? 'Yes' : 'No' ?></td>
            <td>
              <form method="post" action="<?= url('/admin/users/' . $u['id'] . '/toggle') ?>">
                <?= csrf_field() ?>
                <button class="btn btn-ghost btn-sm" type="submit">Switch status</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php endif; ?>
  </div>

  <div class="panel reveal">
    <h2>Add collector</h2>
    <p class="hint">New collectors show on the public Collectors page with their zone.</p>
    <form method="post" action="<?= url('/admin/users/collectors') ?>" class="form-stack">
      <?= csrf_field() ?>
      <label>Full name<input name="full_name" required autocomplete="name" placeholder="Collector name"></label>
      <label>Phone<input name="phone" required autocomplete="tel" placeholder="10-digit mobile"></label>
      <label>Email (optional)<input type="email" name="email" autocomplete="email" placeholder="collector@email.com"></label>
      <label>Password<input type="password" name="password" required minlength="6" autocomplete="new-password" placeholder="At least 6 characters"></label>
      <label>Zone
        <select name="zone_id">
          <option value="">Select zone</option>
          <?php foreach ($zones as $z): ?>
            <option value="<?= (int)$z['id'] ?>"><?= e($z['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </label>
      <div class="form-row">
        <label>Vehicle type<input name="vehicle_type" placeholder="Auto, Bike…"></label>
        <label>Vehicle no.<input name="vehicle_no" placeholder="TN09AB1234"></label>
      </div>
      <button class="btn btn-primary" type="submit">Add collector</button>
    </form>
  </div>
</div>
