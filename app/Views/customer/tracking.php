<div class="panel reveal tracking-panel">
  <h2>Tracking pickup #<?= (int)$pickup['id'] ?></h2>
  <div class="job-meta">
    <span><?= status_badge($pickup['status']) ?></span>
    <span><?= e(human_label((string)$pickup['request_type'])) ?></span>
  </div>
  <p>Collector: <strong><?= e($pickup['collector_name'] ?? 'Assigning…') ?></strong>
    <?php if (!empty($pickup['collector_phone'])): ?> · <?= e($pickup['collector_phone']) ?><?php endif; ?>
  </p>
  <div class="map-mock" data-tracking>
    <div class="pulse-dot"></div>
    <div class="route-line"></div>
    <div class="eta-chip">ETA ~18 min</div>
  </div>
  <p class="hint">Your collector’s live location will show here while they are on the way.</p>
</div>
