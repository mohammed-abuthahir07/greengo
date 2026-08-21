<div class="two-col">
  <div class="panel reveal">
    <h2>Assigned</h2>
    <?php foreach ($myJobs as $job): ?>
      <a class="list-item linkish" href="<?= url('/collector/jobs/' . $job['id']) ?>">
        <strong>#<?= (int)$job['id'] ?></strong>
        <p><?= e($job['customer_name']) ?> · <?= e($job['house_code']) ?></p>
      </a>
    <?php endforeach; ?>
    <?php if (!$myJobs): ?>
      <div class="empty-state">
        <div class="empty-visual" aria-hidden="true"></div>
        <h3>No assigned pickups</h3>
        <p>Accept a job from the open queue to start collection.</p>
      </div>
    <?php endif; ?>
  </div>
  <div class="panel reveal">
    <h2>Open queue</h2>
    <?php foreach ($openJobs as $job): ?>
      <div class="list-item">
        <strong>#<?= (int)$job['id'] ?> · <?= e(human_label((string)$job['request_type'])) ?></strong>
        <p><?= e($job['line1']) ?></p>
        <form method="post" action="<?= url('/collector/jobs/' . $job['id'] . '/accept') ?>">
          <?= csrf_field() ?>
          <button class="btn btn-primary btn-sm" type="submit">Accept</button>
        </form>
      </div>
    <?php endforeach; ?>
    <?php if (!$openJobs): ?>
      <div class="empty-state">
        <div class="empty-visual" aria-hidden="true"></div>
        <h3>No open requests</h3>
        <p>The zone queue is empty right now.</p>
      </div>
    <?php endif; ?>
  </div>
</div>
