<div class="panel reveal narrow">
  <h2>Request a pickup</h2>
  <p class="hint">Choose an address and timing. Collectors on duty in your zone can accept the job.</p>
  <form method="post" action="<?= url('/app/pickup') ?>" class="form-stack">
    <?= csrf_field() ?>
    <label>Address
      <select name="address_id" required>
        <?php foreach ($addresses as $a): ?>
          <option value="<?= (int)$a['id'] ?>"><?= e($a['house_code'] . ' — ' . $a['line1']) ?></option>
        <?php endforeach; ?>
      </select>
    </label>
    <label>Type
      <select name="request_type">
        <option value="INSTANT">Instant / on-demand</option>
        <option value="NEXT_DAY">Next day</option>
        <option value="RECURRING">Recurring (weekly Mon)</option>
      </select>
    </label>
    <label>Notes<textarea name="notes" rows="3" placeholder="Gate code, preferred window…"></textarea></label>
    <button class="btn btn-primary" type="submit">Submit request</button>
  </form>
</div>
