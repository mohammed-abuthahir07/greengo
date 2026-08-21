<section class="page-hero reveal">
  <h1>Offers & promotions</h1>
  <p>Seasonal bonuses, referral rewards, and loyalty discounts for clean segregation streaks.</p>
</section>

<section class="section">
  <div class="promo-row">
    <?php foreach ($promotions as $i => $promo): ?>
      <article class="promo-tile reveal" data-delay="<?= $i * 90 ?>" data-claim>
        <p class="eyebrow"><?= e(str_replace('_', ' ', $promo['type'])) ?></p>
        <h3><?= e($promo['title']) ?></h3>
        <p><?= e($promo['description']) ?></p>
        <p class="promo-value">Value: <?= e((string)$promo['value']) ?></p>
        <button type="button" class="btn btn-primary btn-sm" data-confetti>Claim vibe</button>
      </article>
    <?php endforeach; ?>
  </div>
</section>
