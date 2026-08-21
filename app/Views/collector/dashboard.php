<div class="kpi-grid">
  <article class="kpi kpi-duty <?= (int)$profile['is_on_duty'] ? 'is-on' : 'is-off' ?> reveal">
    <p class="eyebrow">Duty</p>
    <strong><?= (int)$profile['is_on_duty'] ? 'On duty' : 'Off duty' ?></strong>
    <form method="post" action="<?= url('/collector/duty') ?>" class="duty-form">
      <?= csrf_field() ?>
      <button class="btn <?= (int)$profile['is_on_duty'] ? 'btn-ghost' : 'btn-primary' ?> btn-sm" type="submit"><?= (int)$profile['is_on_duty'] ? 'Go off duty' : 'Go on duty' ?></button>
    </form>
  </article>
  <article class="kpi reveal" data-delay="80">
    <p class="eyebrow">Zone</p>
    <strong><?= e($profile['zone_name'] ?? 'Unassigned') ?></strong>
  </article>
  <article class="kpi reveal" data-delay="160">
    <p class="eyebrow">Completed</p>
    <strong data-count="<?= (int)$completed ?>"><?= (int)$completed ?></strong>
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
    <?php if (!$myJobs): ?>
      <div class="empty-state">
        <div class="empty-visual" aria-hidden="true"></div>
        <h3>No assigned jobs</h3>
        <p>Accepted pickups will show here until you complete collection.</p>
      </div>
    <?php endif; ?>
  </div>
  <div class="panel reveal" data-delay="100">
    <h2>Open requests nearby</h2>
    <?php foreach ($openJobs as $job): ?>
      <div class="list-item">
        <strong>#<?= (int)$job['id'] ?> · <?= e(human_label((string)$job['request_type'])) ?></strong>
        <p><?= e($job['house_code'] . ' — ' . $job['line1']) ?></p>
        <form method="post" action="<?= url('/collector/jobs/' . $job['id'] . '/accept') ?>">
          <?= csrf_field() ?>
          <button class="btn btn-primary btn-sm" type="submit">Accept</button>
        </form>
      </div>
    <?php endforeach; ?>
    <?php if (!$openJobs): ?>
      <div class="empty-state">
        <div class="empty-visual" aria-hidden="true"></div>
        <h3>Queue is clear</h3>
        <p>New requests in your zone will appear here while you are on duty.</p>
      </div>
    <?php endif; ?>
  </div>
</div>
