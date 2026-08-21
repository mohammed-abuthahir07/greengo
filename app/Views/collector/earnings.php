<div class="kpi-grid">
  <article class="kpi reveal"><p class="eyebrow">Jobs</p><strong data-count="<?= (int)$summary['jobs'] ?>"><?= (int)$summary['jobs'] ?></strong></article>
  <article class="kpi reveal" data-delay="80"><p class="eyebrow">Recyclable kg</p><strong><?= number_format((float)$summary['recyclable_kg'], 2) ?></strong></article>
  <article class="kpi reveal" data-delay="160"><p class="eyebrow">Credited to households</p><strong><?= money($summary['credited']) ?></strong></article>
</div>
<p class="hint reveal">Totals below are the recyclable value credited to households from your completed jobs.</p>
