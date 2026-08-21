<div class="promo-row">
  <?php foreach ($promotions as $promo): ?>
    <article class="promo-tile reveal">
      <p class="eyebrow"><?= e($promo['type']) ?></p>
      <h3><?= e($promo['title']) ?></h3>
      <p><?= e($promo['description']) ?></p>
      <p class="promo-value">Your referral: <strong><?= e($user['referral_code'] ?? '') ?></strong></p>
    </article>
  <?php endforeach; ?>
</div>
