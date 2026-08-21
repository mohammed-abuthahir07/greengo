<div class="kpi-grid">
  <article class="kpi reveal">
    <p class="eyebrow">Duty</p>
    <strong><?= (int)$profile['is_on_duty'] ? 'ON DUTY' : 'OFF DUTY' ?></strong>
    <form method="post" action="<?= url('/collector/duty') ?>" style="margin-top:.75rem">
      <?= csrf_field() ?>
      <button class="btn btn-primary btn-sm" type="submit">Toggle duty</button>
    </form>
  </article>
  <article class="kpi reveal" data-delay="80">
    <p class="eyebrow">Zone</p>
    <strong><?= e($profile['zone_name'] ?? 'Unassigned') ?></strong>
  </article>
  <article class="kpi reveal" data-delay="160">
    <p class="eyebrow">Completed</p>
    <strong><?= (int)$completed ?></strong>
  </article>
</div>

<div class="two-col">
  <div class="panel reveal">
    <h2>My active jobs</h2>
    <?php foreach ($myJobs as $job): ?>
      <a class="list-item linkish" href="<?= url('/collector/jobs/' . $job['id']) ?>">
        <strong>#<?= (int)$job['id'] ?> · <?= e($job['house_code']) ?></strong>
        <p><?= e($job['customer_name']) ?> · <?= e($job['line1']) ?></p>
      </a>
    <?php endforeach; ?>
    <?php if (!$myJobs): ?><p>No assigned jobs.</p><?php endif; ?>
  </div>
  <div class="panel reveal" data-delay="100">
    <h2>Open requests nearby</h2>
    <?php foreach ($openJobs as $job): ?>
      <div class="list-item">
        <strong>#<?= (int)$job['id'] ?> · <?= e($job['request_type']) ?></strong>
        <p><?= e($job['house_code'] . ' — ' . $job['line1']) ?></p>
        <form method="post" action="<?= url('/collector/jobs/' . $job['id'] . '/accept') ?>">
          <?= csrf_field() ?>
          <button class="btn btn-primary btn-sm" type="submit">Accept</button>
        </form>
      </div>
    <?php endforeach; ?>
    <?php if (!$openJobs): ?><p>Queue is clear.</p><?php endif; ?>
  </div>
</div>
