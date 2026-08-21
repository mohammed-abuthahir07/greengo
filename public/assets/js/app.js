(() => {
  const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const mobileNavMq = window.matchMedia('(max-width: 1180px)');

  const setExpanded = (el, open) => {
    if (el) el.setAttribute('aria-expanded', open ? 'true' : 'false');
  };

  // Public mobile nav
  const toggle = document.querySelector('[data-nav-toggle]');
  const nav = document.querySelector('[data-nav]');
  const closePublicNav = () => {
    if (!nav) return;
    nav.classList.remove('open');
    setExpanded(toggle, false);
  };
  if (toggle && nav) {
    toggle.addEventListener('click', () => {
      const open = !nav.classList.contains('open');
      nav.classList.toggle('open', open);
      setExpanded(toggle, open);
    });
    nav.querySelectorAll('a').forEach((link) => {
      link.addEventListener('click', closePublicNav);
    });
    document.addEventListener('click', (e) => {
      if (!nav.classList.contains('open')) return;
      if (nav.contains(e.target) || toggle.contains(e.target)) return;
      closePublicNav();
    });
  }

  // Portal sidebar drawer
  const sidebar = document.querySelector('[data-sidebar]');
  const sidebarToggle = document.querySelector('[data-sidebar-toggle]');
  const sidebarClose = document.querySelector('[data-sidebar-close]');
  const sidebarOverlay = document.querySelector('[data-sidebar-overlay]');
  const openSidebar = () => {
    document.body.classList.add('sidebar-open');
    setExpanded(sidebarToggle, true);
    if (sidebarOverlay) sidebarOverlay.setAttribute('aria-hidden', 'false');
    if (sidebarClose) sidebarClose.focus();
  };
  const closeSidebar = () => {
    document.body.classList.remove('sidebar-open');
    setExpanded(sidebarToggle, false);
    if (sidebarOverlay) sidebarOverlay.setAttribute('aria-hidden', 'true');
  };
  if (sidebar && sidebarToggle) {
    sidebarToggle.addEventListener('click', () => {
      if (document.body.classList.contains('sidebar-open')) closeSidebar();
      else openSidebar();
    });
    if (sidebarClose) sidebarClose.addEventListener('click', closeSidebar);
    if (sidebarOverlay) sidebarOverlay.addEventListener('click', closeSidebar);
    sidebar.querySelectorAll('a').forEach((link) => {
      link.addEventListener('click', () => {
        if (mobileNavMq.matches) closeSidebar();
      });
    });
    mobileNavMq.addEventListener?.('change', (e) => {
      if (!e.matches) closeSidebar();
    });
    if (!mobileNavMq.addEventListener && mobileNavMq.addListener) {
      mobileNavMq.addListener((e) => {
        if (!e.matches) closeSidebar();
      });
    }
  }

  document.addEventListener('keydown', (e) => {
    if (e.key !== 'Escape') return;
    closePublicNav();
    closeSidebar();
    document.querySelectorAll('[data-toast]').forEach((t) => t.remove());
  });

  // Toast dismiss
  document.querySelectorAll('[data-toast]').forEach((toast) => {
    const closeBtn = toast.querySelector('[data-toast-close]');
    if (closeBtn) closeBtn.addEventListener('click', () => toast.remove());
    setTimeout(() => toast.remove(), 4200);
  });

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
        total += line;
      });
      if (grand) grand.textContent = fmt(total);
    };
    inputs.forEach((input) => input.addEventListener('input', recalc));
    recalc();
  }

  // Subtle submit loading state (does not disable the control)
  document.querySelectorAll('form').forEach((form) => {
    form.addEventListener('submit', () => {
      if (form.getAttribute('target') === '_blank') return;
      const btn = form.querySelector('button[type="submit"], button:not([type])');
      if (btn) {
        btn.classList.add('is-loading');
        btn.setAttribute('aria-busy', 'true');
      }
    });
  });

  // Confetti — only wire up if a claim button or matching toast exists
  const confettiButtons = document.querySelectorAll('[data-confetti]');
  const successToast = document.querySelector('.toast-success');
  const shouldBurstToast = successToast && /credit|completed|wallet/i.test(successToast.textContent || '');
  if (!confettiButtons.length && !shouldBurstToast) {
    return;
  }

  let canvas = null;
  let ctx = null;
  let particles = [];
  let raf = null;
  let resizeTimer = 0;

  const ensureCanvas = () => {
    if (canvas) return;
    canvas = document.getElementById('confetti-canvas');
    if (!canvas) {
      canvas = document.createElement('canvas');
      canvas.id = 'confetti-canvas';
      canvas.className = 'confetti-canvas';
      canvas.setAttribute('aria-hidden', 'true');
      document.body.appendChild(canvas);
    }
    ctx = canvas.getContext('2d', { alpha: true });
    const resize = () => {
      canvas.width = window.innerWidth;
      canvas.height = window.innerHeight;
    };
    resize();
    window.addEventListener('resize', () => {
      clearTimeout(resizeTimer);
      resizeTimer = setTimeout(resize, 150);
    }, { passive: true });
  };

  const burst = (x, y, count = 70) => {
    if (prefersReduced) return;
    ensureCanvas();
    x = x ?? canvas.width / 2;
    y = y ?? canvas.height / 3;
    const colors = ['#1a3c34', '#b06a3a', '#c2a045', '#3d5a80', '#3f6f5c', '#ffffff', '#e0c36a'];
    for (let i = 0; i < count; i++) {
      const speed = 4 + Math.random() * 9;
      const angle = -Math.PI / 2 + (Math.random() - 0.5) * Math.PI;
      particles.push({
        x, y,
        vx: Math.cos(angle) * speed * (0.45 + Math.random()),
        vy: Math.sin(angle) * speed - 2,
        g: 0.16 + Math.random() * 0.14,
        size: 3 + Math.random() * 7,
        life: 80 + Math.random() * 40,
        color: colors[i % colors.length],
        rot: Math.random() * Math.PI,
        vr: (Math.random() - 0.5) * 0.42,
        shape: i % 3 === 0 ? 'circle' : 'rect',
      });
    }
    if (!raf) raf = requestAnimationFrame(draw);
  };

  const draw = () => {
    if (!ctx) return;
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    particles.forEach((p) => {
      p.vy += p.g;
      p.x += p.vx;
      p.y += p.vy;
      p.rot += p.vr;
      p.life -= 1;
      ctx.save();
      ctx.globalAlpha = Math.max(0, Math.min(1, p.life / 30));
      ctx.translate(p.x, p.y);
      ctx.rotate(p.rot);
      ctx.fillStyle = p.color;
      if (p.shape === 'circle') {
        ctx.beginPath();
        ctx.arc(0, 0, p.size / 2, 0, Math.PI * 2);
        ctx.fill();
      } else {
        ctx.fillRect(-p.size / 2, -p.size / 2, p.size, p.size * 0.55);
      }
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

  const spawnSparks = (tile, btn) => {
    if (prefersReduced) return;
    const tileRect = tile.getBoundingClientRect();
    const btnRect = btn.getBoundingClientRect();
    const cx = btnRect.left + btnRect.width / 2 - tileRect.left;
    const cy = btnRect.top + btnRect.height / 2 - tileRect.top;
    const colors = ['#c2a045', '#b06a3a', '#1a3c34', '#3f6f5c', '#ffffff'];
    for (let i = 0; i < 12; i++) {
      const spark = document.createElement('span');
      spark.className = 'claim-spark';
      const angle = (Math.PI * 2 * i) / 12 + Math.random() * 0.2;
      const dist = 52 + Math.random() * 48;
      spark.style.left = cx + 'px';
      spark.style.top = cy + 'px';
      spark.style.background = colors[i % colors.length];
      spark.style.setProperty('--sx', Math.cos(angle) * dist + 'px');
      spark.style.setProperty('--sy', Math.sin(angle) * dist + 'px');
      tile.appendChild(spark);
      spark.addEventListener('animationend', () => spark.remove(), { once: true });
    }
  };

  confettiButtons.forEach((btn) => {
    btn.addEventListener('click', (e) => {
      const rect = e.currentTarget.getBoundingClientRect();
      const tile = btn.closest('[data-claim]');
      burst(rect.left + rect.width / 2, rect.top + rect.height / 2, tile ? 80 : 60);
      if (tile) {
        spawnSparks(tile, btn);
        tile.classList.remove('is-claimed');
        void tile.offsetWidth;
        tile.classList.add('is-claimed');
        btn.classList.add('is-claimed');
        btn.textContent = 'Claimed';
      }
    });
  });

  if (shouldBurstToast) {
    setTimeout(() => burst(), 250);
  }
})();
