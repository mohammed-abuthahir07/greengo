<section class="contact-page">
  <section class="page-hero rates-hero contact-hero reveal">
    <div class="rates-hero-copy">
      <p class="eyebrow">Pilot support</p>
      <h1>Contact &amp; FAQ</h1>
      <p>Help for households, collectors, and municipal partners. Reach the GreenLoop desk during working hours, or find a quick answer below.</p>
      <div class="rates-chips">
        <span>Households</span>
        <span>Collectors</span>
        <span>Municipal partners</span>
      </div>
    </div>
    <div class="rates-hero-aside">
      <article class="rate-callout rate-callout-earn">
        <p class="eyebrow">Hours</p>
        <strong>Mon–Sat</strong>
        <span>8:00–20:00 IST</span>
      </article>
      <article class="rate-callout rate-callout-bill">
        <p class="eyebrow">Typical reply</p>
        <strong>Same day</strong>
        <span>On working days</span>
      </article>
    </div>
  </section>

  <section class="section contact-section">
    <div class="wrap">
      <div class="contact-layout">
        <div class="contact-channels reveal">
          <h2>Get in touch</h2>
          <p class="hint">Use email for written records. Call if a pickup is already on the way.</p>
          <a class="contact-channel" href="mailto:support@greenloop.local">
            <span class="contact-mark" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M4 7l8 6 8-6"/></svg>
            </span>
            <span>
              <span class="eyebrow">Email</span>
              <strong>support@greenloop.local</strong>
              <span class="contact-note">Best for bills, disputes, and account help</span>
            </span>
          </a>
          <a class="contact-channel" href="tel:+919000000001">
            <span class="contact-mark" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M7 3h3l1.2 3.2L9.5 8.2a12 12 0 0 0 6.3 6.3l1.8-1.7L21 14v3a2 2 0 0 1-2.2 2A16 16 0 0 1 3 5.2 2 2 0 0 1 5 3z"/></svg>
            </span>
            <span>
              <span class="eyebrow">Phone</span>
              <strong>+91 90000 00001</strong>
              <span class="contact-note">Mon–Sat, 8:00–20:00 IST</span>
            </span>
          </a>
          <div class="contact-channel is-static">
            <span class="contact-mark" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="8"/><path d="M12 8v4.4L15 15"/></svg>
            </span>
            <span>
              <span class="eyebrow">Desk hours</span>
              <strong>Monday to Saturday</strong>
              <span class="contact-note">Closed Sunday and public holidays</span>
            </span>
          </div>
        </div>

        <div class="contact-faq reveal" data-delay="80">
          <h2>Common questions</h2>
          <p class="hint">Straight answers from the same rules the app uses.</p>
          <div class="faq">
            <details open>
              <summary>When do I get paid for recyclables?</summary>
              <p>Instantly into your in-app wallet when the collector confirms the weights.</p>
            </details>
            <details>
              <summary>When is wet waste billed?</summary>
              <p>Weights add up all month. Invoices are generated when admin runs billing, typically at the start of the next month.</p>
            </details>
            <details>
              <summary>Can my wallet pay the bill?</summary>
              <p>Yes. Turn on wallet offset in Profile, and available credit is applied when billing runs.</p>
            </details>
            <details>
              <summary>How is a collector assigned?</summary>
              <p>On-duty collectors in your zone see the job and accept it. You can track them once the pickup is assigned or en route.</p>
            </details>
            <details>
              <summary>A weight looks wrong. What should I do?</summary>
              <p>Raise a dispute against that pickup from your household portal. Operations will review it.</p>
            </details>
          </div>
        </div>
      </div>

      <div class="partners-join reveal">
        <div class="partners-join-copy">
          <p class="eyebrow">Need a pickup?</p>
          <?php if (\App\Core\Auth::check()): ?>
            <h2>Request collection from your dashboard</h2>
            <p>Households can book Instant, Next-day, or Recurring pickups in a few taps.</p>
          <?php else: ?>
            <h2>Sign in to request collection</h2>
            <p>Households can request Instant, Next-day, or Recurring pickups from the dashboard.</p>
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
