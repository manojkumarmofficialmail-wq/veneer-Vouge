/* Veneer & Vogue — motion & interaction layer (progressive enhancement) */
(() => {
  'use strict';
  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => [...r.querySelectorAll(s)];
  const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const fine = matchMedia('(hover: hover) and (pointer: fine)').matches;
  const clamp = (v, a, b) => Math.min(b, Math.max(a, v));

  /* ---------- Intro curtain (once per session) ---------- */
  const intro = $('[data-intro]');
  const ready = () => document.body.classList.add('is-ready');
  if (intro) {
    let seen = false;
    try { seen = sessionStorage.getItem('vv_intro') === '1'; sessionStorage.setItem('vv_intro', '1'); } catch {}
    if (seen || reduce) { intro.classList.add('is-skip'); ready(); }
    else {
      document.documentElement.style.overflow = 'hidden';
      setTimeout(() => { intro.classList.add('is-done'); document.documentElement.style.overflow = ''; setTimeout(ready, 250); }, 1500);
      setTimeout(() => intro.remove(), 2800);
    }
  } else ready();

  /* Stagger split words */
  $$('[data-split] .w').forEach((w, i) => w.style.setProperty('--i', i));

  /* ---------- Image reveal + counters ---------- */
  const io = new IntersectionObserver(es => es.forEach(en => {
    if (!en.isIntersecting) return;
    const el = en.target;
    el.classList.add('is-in');
    if (el.dataset.count) countUp(el);
    io.unobserve(el);
  }), { threshold: 0.2 });
  $$('.reveal-img, [data-count]').forEach(el => io.observe(el));
  function countUp(el) {
    const end = +el.dataset.count, suf = el.dataset.suffix || '';
    if (reduce) { el.textContent = end + suf; return; }
    const t0 = performance.now(), dur = 1600;
    const step = t => {
      const p = clamp((t - t0) / dur, 0, 1), e = 1 - Math.pow(1 - p, 4);
      el.textContent = Math.round(end * e) + suf;
      if (p < 1) requestAnimationFrame(step);
    };
    requestAnimationFrame(step);
  }

  /* ---------- Scroll-linked effects (one rAF loop) ---------- */
  const bar = $('[data-progress]');
  const header = $('.header');
  const hero = $('.hx');
  const rows = $$('.mega-marquee__row');
  const expand = $('[data-expand]');
  const stackCards = $$('.stack__card');
  let lastY = scrollY, vel = 0, ticking = false, marqueeX = 0;

  const onFrame = () => {
    ticking = false;
    const y = scrollY, h = document.documentElement.scrollHeight - innerHeight;
    if (bar) bar.style.transform = `scaleX(${h > 0 ? y / h : 0})`;
    if (header && hero) header.classList.toggle('is-dark', y < hero.offsetHeight - 80);

    if (expand && !reduce) {
      const r = expand.getBoundingClientRect();
      const p = clamp(-r.top / (r.height - innerHeight) * 1.4, 0, 1);
      expand.style.setProperty('--p', p.toFixed(3));
    }
    if (stackCards.length && !reduce && innerWidth > 920) {
      stackCards.forEach((c, i) => {
        const next = stackCards[i + 1];
        if (!next) return;
        const d = next.getBoundingClientRect().top - c.getBoundingClientRect().top;
        const s = clamp(d / c.offsetHeight, 0, 1);
        c.style.transform = `scale(${(0.92 + 0.08 * s).toFixed(4)})`;
        c.style.filter = `brightness(${(0.6 + 0.4 * s).toFixed(3)})`;
      });
    }
  };
  const requestFrame = () => { if (!ticking) { ticking = true; requestAnimationFrame(onFrame); } };
  addEventListener('scroll', requestFrame, { passive: true });
  addEventListener('resize', requestFrame);
  onFrame();

  /* Marquee: continuous drift, accelerated by scroll velocity */
  if (rows.length && !reduce) {
    const loop = () => {
      const y = scrollY;
      vel = vel * 0.9 + (y - lastY) * 0.1;
      lastY = y;
      marqueeX -= 0.6 + Math.abs(vel) * 0.25;
      rows.forEach(r => {
        const w = r.scrollWidth / 3;
        const x = ((marqueeX * +r.dataset.velocity) % w + w) % w;
        r.style.setProperty('--x', `${-x}px`);
      });
      requestAnimationFrame(loop);
    };
    requestAnimationFrame(loop);
  }

  /* ---------- Featured rail: buttons, drag, progress ---------- */
  const rail = $('[data-rail]');
  if (rail) {
    const prog = $('[data-rail-progress]');
    const card = () => (rail.querySelector('.card')?.offsetWidth || 300) + 22;
    $('[data-rail-prev]')?.addEventListener('click', () => rail.scrollBy({ left: -card() * 2, behavior: 'smooth' }));
    $('[data-rail-next]')?.addEventListener('click', () => rail.scrollBy({ left: card() * 2, behavior: 'smooth' }));
    const upd = () => {
      const max = rail.scrollWidth - rail.clientWidth;
      const vis = rail.clientWidth / rail.scrollWidth;
      prog.style.width = `${vis * 100}%`;
      prog.style.transform = `translateX(${max > 0 ? (rail.scrollLeft / max) * ((1 - vis) / vis) * 100 : 0}%)`;
    };
    rail.addEventListener('scroll', upd, { passive: true });
    addEventListener('resize', upd); upd();
    let down = false, sx = 0, sl = 0, moved = false;
    rail.addEventListener('pointerdown', e => { if (e.pointerType !== 'mouse') return; down = true; moved = false; sx = e.clientX; sl = rail.scrollLeft; });
    addEventListener('pointermove', e => {
      if (!down) return;
      const dx = e.clientX - sx;
      if (Math.abs(dx) > 5) { moved = true; rail.classList.add('is-drag'); }
      rail.scrollLeft = sl - dx;
    });
    addEventListener('pointerup', () => { down = false; setTimeout(() => rail.classList.remove('is-drag'), 0); });
    rail.addEventListener('click', e => { if (moved) { e.preventDefault(); e.stopPropagation(); } }, true);
  }

  if (!fine || reduce) return; // desktop-only pointer effects below

  /* ---------- Custom cursor ---------- */
  const cur = $('[data-cursor]'), label = $('[data-cursor-label]');
  if (cur) {
    let mx = -100, my = -100, cx = -100, cy = -100;
    addEventListener('pointermove', e => { mx = e.clientX; my = e.clientY; cur.classList.add('is-on'); }, { passive: true });
    document.addEventListener('pointerleave', () => cur.classList.remove('is-on'));
    const follow = () => { cx += (mx - cx) * 0.2; cy += (my - cy) * 0.2; cur.style.transform = `translate(${cx}px, ${cy}px)`; requestAnimationFrame(follow); };
    requestAnimationFrame(follow);
    document.addEventListener('pointerover', e => {
      const t = e.target.closest('[data-cursor-text], .card__media, .tile');
      const l = e.target.closest('a, button, select, input, textarea, label');
      cur.classList.toggle('is-text', !!t);
      cur.classList.toggle('is-link', !t && !!l);
      if (t) label.textContent = t.dataset.cursorText || 'View';
    });
  }

  /* ---------- Magnetic buttons ---------- */
  $$('[data-magnetic]').forEach(b => {
    b.addEventListener('pointermove', e => {
      const r = b.getBoundingClientRect();
      b.style.transform = `translate(${(e.clientX - r.left - r.width / 2) * 0.25}px, ${(e.clientY - r.top - r.height / 2) * 0.35}px)`;
    });
    b.addEventListener('pointerleave', () => { b.style.transform = ''; });
  });

  /* ---------- 3D tilt ---------- */
  $$('[data-tilt]').forEach(el => {
    const target = el.querySelector('.hx__frame') || el;
    el.addEventListener('pointermove', e => {
      const r = el.getBoundingClientRect();
      const px = (e.clientX - r.left) / r.width, py = (e.clientY - r.top) / r.height;
      target.style.setProperty('--ry', `${(px - 0.5) * 14}deg`);
      target.style.setProperty('--rx', `${(0.5 - py) * 12}deg`);
      target.style.setProperty('--sx', `${px * 100}%`);
      target.style.setProperty('--sy', `${py * 100}%`);
      if (target === el) el.style.transform = `perspective(1000px) rotateX(${(0.5 - py) * 8}deg) rotateY(${(px - 0.5) * 10}deg)`;
    });
    el.addEventListener('pointerleave', () => {
      target.style.setProperty('--rx', '0deg'); target.style.setProperty('--ry', '0deg');
      if (target === el) el.style.transform = '';
    });
  });

  /* ---------- Spotlight follow ---------- */
  $$('[data-spotlight]').forEach(el => el.addEventListener('pointermove', e => {
    const r = el.getBoundingClientRect();
    el.style.setProperty('--mx', `${e.clientX - r.left}px`);
    el.style.setProperty('--my', `${e.clientY - r.top}px`);
  }));
})();
