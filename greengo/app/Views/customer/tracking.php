<div class="panel reveal tracking-panel">
  <h2>Tracking pickup #<?= (int)$pickup['id'] ?></h2>
  <p><?= status_badge($pickup['status']) ?> · <?= e($pickup['request_type']) ?></p>
  <p>Collector: <strong><?= e($pickup['collector_name'] ?? 'Assigning…') ?></strong>
    <?php if (!empty($pickup['collector_phone'])): ?> · <?= e($pickup['collector_phone']) ?><?php endif; ?>
  </p>
  <div class="map-mock" data-tracking>
    <div class="pulse-dot"></div>
    <div class="route-line"></div>
    <div class="eta-chip">ETA ~18 min</div>
  </div>
  <p class="hint">Live map integration hooks ready — demo pulse shows collector en route.</p>
</div>
