<?php
$typeLabels = [
    'WALLET_BONUS_PERCENT' => 'Wallet bonus',
    'FLAT_BONUS' => 'Flat bonus',
    'BILL_DISCOUNT_PERCENT' => 'Bill discount',
    'REFERRAL' => 'Referral',
];
$valueHints = [
    'WALLET_BONUS_PERCENT' => 'Added to your wallet',
    'FLAT_BONUS' => 'Flat wallet credit',
    'BILL_DISCOUNT_PERCENT' => 'Off the monthly bill',
    'REFERRAL' => 'Referral reward',
];
$kinds = [
    'WALLET_BONUS_PERCENT' => 'wallet',
    'FLAT_BONUS' => 'flat',
    'BILL_DISCOUNT_PERCENT' => 'bill',
    'REFERRAL' => 'referral',
];
$liveCount = count($promotions);
$typeCount = count(array_unique(array_column($promotions ?: [], 'type')));
?>
<section class="offers-page">
  <section class="page-hero rates-hero offers-hero reveal">
    <div class="rates-hero-copy">
      <p class="eyebrow">Live rewards</p>
      <h1>Offers &amp; promotions</h1>
      <p>Seasonal bonuses, referral rewards, and loyalty discounts. Operations publish these from the admin desk — they appear here as soon as they go live.</p>
      <div class="rates-chips">
        <span>Wallet bonus</span>
        <span>Referral rewards</span>
        <span>Bill discounts</span>
      </div>
    </div>
    <div class="rates-hero-aside">
      <article class="rate-callout rate-callout-earn">
        <p class="eyebrow">Live now</p>
        <strong><?= (int)$liveCount ?></strong>
        <span><?= $liveCount === 1 ? 'Active offer' : 'Active offers' ?></span>
      </article>
      <article class="rate-callout rate-callout-bill">
        <p class="eyebrow">Reward types</p>
        <strong><?= (int)$typeCount ?></strong>
        <span><?= $typeCount === 1 ? 'Type of reward' : 'Types of reward' ?></span>
      </article>
    </div>
  </section>

  <section class="section offers-section">
    <div class="wrap">
      <div class="section-head reveal">
        <h2>Current offers</h2>
        <p>These are the same promotions households see in the app. Claim vibe is a short celebration; the reward is applied when billing or settlement runs.</p>
      </div>

      <?php if (empty($promotions)): ?>
        <div class="panel reveal">
          <div class="empty-state">
            <div class="empty-visual" aria-hidden="true"></div>
            <h3>No offers yet</h3>
            <p>Promotions will appear here when an admin publishes them.</p>
          </div>
        </div>
      <?php else: ?>
        <div class="promo-row">
          <?php foreach ($promotions as $i => $promo): ?>
            <?php
              $type = (string)$promo['type'];
              $kind = $kinds[$type] ?? 'wallet';
              $label = $typeLabels[$type] ?? ucwords(strtolower(str_replace('_', ' ', $type)));
              $hint = $valueHints[$type] ?? 'Promotion value';
              $raw = (float)$promo['value'];
              $num = abs($raw - round($raw)) < 0.001
                ? (string)(int)round($raw)
                : rtrim(rtrim(number_format($raw, 2, '.', ''), '0'), '.');
              $figure = str_contains($type, 'PERCENT') ? $num . '%' : '₹' . $num;
              $until = !empty($promo['ends_at']) ? date('j M', strtotime((string)$promo['ends_at'])) : '';
            ?>
            <article class="promo-tile is-<?= e($kind) ?> reveal" data-delay="<?= $i * 90 ?>" data-claim>
              <div class="promo-body">
                <div class="promo-top">
                  <p class="eyebrow"><?= e($label) ?></p>
                  <?php if ($until !== ''): ?>
                    <span class="promo-until">Until <?= e($until) ?></span>
                  <?php endif; ?>
                </div>
                <p class="promo-figure"><?= e($figure) ?></p>
                <p class="promo-figure-hint"><?= e($hint) ?></p>
                <h3><?= e($promo['title']) ?></h3>
                <p class="promo-copy"><?= e($promo['description']) ?></p>
              </div>
              <div class="promo-actions">
                <button type="button" class="btn btn-primary claim-vibe" data-confetti>Claim vibe</button>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <div class="partners-join reveal">
        <div class="partners-join-copy">
          <p class="eyebrow">In the household app</p>
          <?php if (\App\Core\Auth::check()): ?>
            <h2>See offers on your dashboard</h2>
            <p>Referral codes, wallet bonuses, and bill discounts sit next to your pickups.</p>
          <?php else: ?>
            <h2>Sign in to use these rewards</h2>
            <p>Create a household account to apply wallet bonuses and bill discounts at settlement.</p>
          <?php endif; ?>
        </div>
        <?php if (\App\Core\Auth::check()): ?>
          <a class="btn btn-copper" href="<?= url(role_home(\App\Core\Auth::role())) ?>">Go to dashboard</a>
        <?php else: ?>
          <a class="btn btn-copper" href="<?= url('/login') ?>">Sign in</a>
        <?php endif; ?>
      </div>
    </div>
  </section>
</section>
