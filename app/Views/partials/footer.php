<footer class="site-footer">
  <div class="footer-inner">
    <div class="footer-top">
      <div class="footer-brand">
        <a class="brand brand-footer" href="<?= url('/') ?>">
          <span class="brand-mark" aria-hidden="true"></span>
          <span class="brand-text">GreenLoop</span>
        </a>
        <p class="footer-tagline">Waste pickup that pays households for recyclables and bills wet waste like a utility.</p>
      </div>
      <a class="btn btn-copper btn-sm footer-cta" href="<?= url('/register') ?>">Get started</a>
    </div>
    <div class="footer-grid">
      <div class="footer-col">
        <h4>Explore</h4>
        <a href="<?= url('/how-it-works') ?>">How it works</a>
        <a href="<?= url('/pricing') ?>">Rate card</a>
        <a href="<?= url('/offers') ?>">Offers</a>
        <?php if (\App\Core\Auth::check()): ?>
          <a href="<?= url('/partners') ?>">Collectors</a>
        <?php endif; ?>
        <a href="<?= url('/impact') ?>">Impact</a>

      </div>
      <div class="footer-col">
        <h4>Portals</h4>
        <a href="<?= url('/login') ?>">Customer login</a>
        <a href="<?= url('/login') ?>">Collector login</a>
        <a href="<?= url('/login') ?>">Admin login</a>
        <a href="<?= url('/contact') ?>">Contact & FAQ</a>
      </div>
      <div class="footer-col footer-col-support">
        <h4>Support</h4>
        <p class="footer-meta">Email<br><a href="mailto:support@greenloop.local">support@greenloop.local</a></p>
        <p class="footer-meta">Phone<br><a href="tel:+919000000001">+91 90000 00001</a></p>
        <p class="footer-meta">Hours<br><span>Mon–Sat, 8:00–20:00 IST</span></p>
      </div>
    </div>
    <div class="footer-bottom">
      <p class="footer-copy">© <?= date('Y') ?> GreenLoop · Pilot for Tamil Nadu civic collection</p>
      <p class="footer-note">Segregate. Request. Earn.</p>
    </div>
  </div>
</footer>
