<?php if (empty($promotions)): ?>
  <div class="panel reveal">
    <div class="empty-state">
      <div class="empty-visual" aria-hidden="true"></div>
      <h3>No offers</h3>
      <p>Live promotions will appear here when they are published for your zone.</p>
    </div>
  </div>
<?php else: ?>
<?php
  $typeLabels = [
      'WALLET_BONUS_PERCENT' => 'Wallet bonus',
      'FLAT_BONUS' => 'Flat bonus',
      'BILL_DISCOUNT_PERCENT' => 'Bill discount',
      'REFERRAL' => 'Referral',
  ];
  $kinds = [
      'WALLET_BONUS_PERCENT' => 'wallet',
      'FLAT_BONUS' => 'flat',
      'BILL_DISCOUNT_PERCENT' => 'bill',
      'REFERRAL' => 'referral',
  ];
?>
<div class="promo-row">
  <?php foreach ($promotions as $promo): ?>
    <?php
      $type = (string)$promo['type'];
      $kind = $kinds[$type] ?? 'wallet';
      $label = $typeLabels[$type] ?? ucwords(strtolower(str_replace('_', ' ', $type)));
      $raw = (float)$promo['value'];
      $num = abs($raw - round($raw)) < 0.001
        ? (string)(int)round($raw)
        : rtrim(rtrim(number_format($raw, 2, '.', ''), '0'), '.');
      $figure = str_contains($type, 'PERCENT') ? $num . '%' : '₹' . $num;
    ?>
    <article class="promo-tile is-<?= e($kind) ?> reveal">
      <div class="promo-body">
        <p class="eyebrow"><?= e($label) ?></p>
        <p class="promo-figure"><?= e($figure) ?></p>
        <h3><?= e($promo['title']) ?></h3>
        <p class="promo-copy"><?= e($promo['description']) ?></p>
        <?php if (!empty($user['referral_code'])): ?>
          <p class="promo-value">Your referral: <strong><?= e($user['referral_code']) ?></strong></p>
        <?php endif; ?>
      </div>
    </article>
  <?php endforeach; ?>
</div>
<?php endif; ?>
