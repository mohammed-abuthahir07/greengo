<div class="panel reveal">
  <h2>User management</h2>
  <div class="table-wrap">
    <table class="data-table">
      <thead><tr><th>Name</th><th>Phone</th><th>Role</th><th>Active</th><th></th></tr></thead>
      <tbody>
      <?php foreach ($users as $u): ?>
        <tr>
          <td><?= e($u['full_name']) ?></td>
          <td><?= e($u['phone']) ?></td>
          <td><?= e($u['role']) ?></td>
          <td><?= (int)$u['is_active'] ? 'Yes' : 'No' ?></td>
          <td>
            <form method="post" action="<?= url('/admin/users/' . $u['id'] . '/toggle') ?>">
              <?= csrf_field() ?>
              <button class="btn btn-ghost btn-sm" type="submit">Toggle</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
