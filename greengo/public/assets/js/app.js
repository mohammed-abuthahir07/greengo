(() => {
  const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  // Mobile nav
  const toggle = document.querySelector('[data-nav-toggle]');
  const nav = document.querySelector('[data-nav]');
  if (toggle && nav) {
    toggle.addEventListener('click', () => nav.classList.toggle('open'));
  }

  // Scroll reveal
  const reveals = document.querySelectorAll('.reveal');
  if (reveals.length) {
    if (prefersReduced || !('IntersectionObserver' in window)) {
      reveals.forEach((el) => el.classList.add('is-visible'));
    } else {
      const io = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
          if (!entry.isIntersecting) return;
          const delay = Number(entry.target.getAttribute('data-delay') || 0);
          setTimeout(() => entry.target.classList.add('is-visible'), delay);
          io.unobserve(entry.target);
        });
      }, { threshold: 0.16 });
      reveals.forEach((el) => io.observe(el));
    }
  }

  // Count-up stats
  const counters = document.querySelectorAll('[data-count]');
  const animateCount = (el) => {
    const target = Number(el.getAttribute('data-count') || 0);
    const prefix = el.getAttribute('data-prefix') || '';
    if (prefersReduced) {
      el.textContent = prefix + target.toLocaleString('en-IN');
      return;
    }
    const duration = 1200;
    const start = performance.now();
    const tick = (now) => {
      const p = Math.min(1, (now - start) / duration);
      const eased = 1 - Math.pow(1 - p, 3);
      el.textContent = prefix + Math.round(target * eased).toLocaleString('en-IN');
      if (p < 1) requestAnimationFrame(tick);
    };
    requestAnimationFrame(tick);
  };
  if (counters.length) {
    if (!('IntersectionObserver' in window)) {
      counters.forEach(animateCount);
    } else {
      const cio = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
          if (!entry.isIntersecting) return;
          animateCount(entry.target);
          cio.unobserve(entry.target);
        });
      }, { threshold: 0.4 });
      counters.forEach((el) => cio.observe(el));
    }
  }

  // Live weight → ₹ calculator
  const weightForm = document.querySelector('[data-weight-form]');
  if (weightForm) {
    const inputs = weightForm.querySelectorAll('[data-weight-input]');
    const grand = weightForm.querySelector('[data-grand-total]');
    const fmt = (n) => '₹' + n.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    const recalc = () => {
      let total = 0;
      inputs.forEach((input) => {
        const rate = Number(input.getAttribute('data-rate') || 0);
        const weight = Number(input.value || 0);
        const line = rate * weight;
        const out = input.parentElement.querySelector('[data-line-total]');
        if (out) out.textContent = fmt(line);
        // Only sum positive; UI shows all, credit path filters recyclables server-side.
        // For preview, sum all positive amounts.
        total += line;
      });
      if (grand) grand.textContent = fmt(total);
    };
    inputs.forEach((input) => input.addEventListener('input', recalc));
    recalc();
  }

  // Confetti burst
  const canvas = document.getElementById('confetti-canvas') || (() => {
    const c = document.createElement('canvas');
    c.id = 'confetti-canvas';
    c.className = 'confetti-canvas';
    document.body.appendChild(c);
    return c;
  })();
  const ctx = canvas.getContext('2d');
  let particles = [];
  let raf = null;

  const resize = () => {
    canvas.width = window.innerWidth;
    canvas.height = window.innerHeight;
  };
  resize();
  window.addEventListener('resize', resize);

  const burst = (x = canvas.width / 2, y = canvas.height / 3) => {
    if (prefersReduced) return;
    const colors = ['#1a3c34', '#b06a3a', '#c2a045', '#3d5a80', '#3f6f5c', '#ffffff'];
    for (let i = 0; i < 90; i++) {
      particles.push({
        x, y,
        vx: (Math.random() - 0.5) * 10,
        vy: Math.random() * -8 - 2,
        g: 0.18 + Math.random() * 0.1,
        size: 4 + Math.random() * 5,
        life: 70 + Math.random() * 30,
        color: colors[i % colors.length],
        rot: Math.random() * Math.PI,
        vr: (Math.random() - 0.5) * 0.3,
      });
    }
    if (!raf) raf = requestAnimationFrame(draw);
  };

  const draw = () => {
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    particles.forEach((p) => {
      p.vy += p.g;
      p.x += p.vx;
      p.y += p.vy;
      p.rot += p.vr;
      p.life -= 1;
      ctx.save();
      ctx.translate(p.x, p.y);
      ctx.rotate(p.rot);
      ctx.fillStyle = p.color;
      ctx.fillRect(-p.size / 2, -p.size / 2, p.size, p.size * 0.6);
      ctx.restore();
    });
    particles = particles.filter((p) => p.life > 0 && p.y < canvas.height + 20);
    if (particles.length) {
      raf = requestAnimationFrame(draw);
    } else {
      raf = null;
      ctx.clearRect(0, 0, canvas.width, canvas.height);
    }
  };

  document.querySelectorAll('[data-confetti]').forEach((btn) => {
    btn.addEventListener('click', (e) => {
      const rect = e.currentTarget.getBoundingClientRect();
      burst(rect.left + rect.width / 2, rect.top + window.scrollY * 0 + rect.height / 2);
    });
  });

  // Auto-confetti if success toast mentions credited
  const toast = document.querySelector('.toast-success');
  if (toast && /credit|completed|wallet/i.test(toast.textContent || '')) {
    setTimeout(() => burst(), 250);
  }
})();
