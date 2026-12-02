/* Veneer & Vogue — storefront interactions */
(() => {
  'use strict';
  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => [...r.querySelectorAll(s)];
  const P = window.VV_PRODUCTS || {};
  const SHIP = window.VV_SHIP || { flat: 0, freeAbove: 0, maxQty: 10 };
  const KEY = 'vv_cart';

  const inr = n => '₹' + Math.round(n).toLocaleString('en-IN');
  const esc = s => String(s).replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

  /* ---------------- Cart store ---------------- */
  const Cart = {
    read() {
      try {
        const raw = JSON.parse(localStorage.getItem(KEY) || '{}');
        const out = {};
        for (const [id, q] of Object.entries(raw)) if (P[id] && q > 0) out[id] = Math.min(SHIP.maxQty, q | 0);
        return out;
      } catch { return {}; }
    },
    write(c) { try { localStorage.setItem(KEY, JSON.stringify(c)); } catch {} Cart.emit(); },
    add(id, qty = 1) { const c = Cart.read(); c[id] = Math.min(SHIP.maxQty, (c[id] || 0) + qty); Cart.write(c); },
    set(id, qty) { const c = Cart.read(); if (qty <= 0) delete c[id]; else c[id] = Math.min(SHIP.maxQty, qty); Cart.write(c); },
    count() { return Object.values(Cart.read()).reduce((a, b) => a + b, 0); },
    totals() {
      const c = Cart.read();
      const sub = Object.entries(c).reduce((s, [id, q]) => s + P[id].price * q, 0);
      const ship = sub === 0 || sub >= SHIP.freeAbove ? 0 : SHIP.flat;
      return { sub, ship, total: sub + ship };
    },
    emit() { document.dispatchEvent(new CustomEvent('cart:change')); },
  };
  window.VVCart = Cart;
  window.VVinr = inr;

  /* ---------------- Badge ---------------- */
  const badge = $('[data-cart-count]');
  const renderBadge = (bump) => {
    if (!badge) return;
    const n = Cart.count();
    badge.textContent = n;
    badge.hidden = n === 0;
    if (bump) { badge.classList.remove('bump'); void badge.offsetWidth; badge.classList.add('bump'); }
  };
  renderBadge(false);
  document.addEventListener('cart:change', () => renderBadge(true));
  window.addEventListener('storage', e => e.key === KEY && renderBadge(false));

  /* ---------------- Toast ---------------- */
  const toastEl = $('[data-toast]');
  let toastT;
  const toast = (html) => {
    if (!toastEl) return;
    toastEl.innerHTML = html;
    toastEl.classList.add('is-on');
    clearTimeout(toastT);
    toastT = setTimeout(() => toastEl.classList.remove('is-on'), 3800);
  };
  window.VVtoast = toast;

  /* ---------------- Add to cart / buy now ---------------- */
  const qtyInput = $('[data-qty-input]');
  const pickedQty = () => Math.max(1, Math.min(SHIP.maxQty, parseInt(qtyInput?.value, 10) || 1));
  document.addEventListener('click', e => {
    const add = e.target.closest('[data-add]');
    if (add) {
      e.preventDefault();
      const id = add.dataset.add;
      if (!P[id]) return;
      Cart.add(id, add.hasAttribute('data-with-qty') ? pickedQty() : 1);
      toast(`<img src="${esc(P[id].img)}" alt=""><span><strong>${esc(P[id].name)}</strong><br>added to your cart</span><a href="${esc(window.VV_BASE)}cart.html">View cart →</a>`);
      return;
    }
    const buy = e.target.closest('[data-buy-now]');
    if (buy && P[buy.dataset.buyNow]) {
      const c = Cart.read();
      if (!c[buy.dataset.buyNow]) Cart.add(buy.dataset.buyNow, pickedQty());
      location.href = window.VV_BASE + 'checkout.html';
    }
  });

  /* ---------------- Quantity steppers (product page) ---------------- */
  $$('[data-qty]').forEach(box => {
    const input = $('input', box);
    box.addEventListener('click', e => {
      const b = e.target.closest('[data-step]');
      if (!b) return;
      input.value = Math.max(1, Math.min(SHIP.maxQty, (parseInt(input.value, 10) || 1) + +b.dataset.step));
    });
  });

  /* ---------------- Header: scroll + mobile menu ---------------- */
  const header = $('.header');
  const onScroll = () => header && header.classList.toggle('is-scrolled', scrollY > 10);
  onScroll(); addEventListener('scroll', onScroll, { passive: true });
  const menuBtn = $('[data-menu]'), nav = $('#nav');
  menuBtn?.addEventListener('click', () => {
    const open = nav.classList.toggle('is-open');
    menuBtn.setAttribute('aria-expanded', open);
  });

  /* ---------------- Reveal on scroll ---------------- */
  const reveals = $$('.reveal');
  if ('IntersectionObserver' in window) {
    const io = new IntersectionObserver(entries => entries.forEach(en => {
      if (en.isIntersecting) { en.target.classList.add('is-in'); io.unobserve(en.target); }
    }), { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });
    reveals.forEach(el => io.observe(el));
  } else reveals.forEach(el => el.classList.add('is-in'));

  /* Gentle parallax on the mural banner */
  const banner = $('.mural-banner img');
  if (banner && !matchMedia('(prefers-reduced-motion: reduce)').matches) {
    addEventListener('scroll', () => {
      const r = banner.parentElement.getBoundingClientRect();
      if (r.bottom > 0 && r.top < innerHeight) banner.style.transform = `translateY(${(r.top / innerHeight) * -40}px)`;
    }, { passive: true });
  }

  /* ---------------- Shop: filter / search / sort ---------------- */
  const grid = $('[data-grid]');
  if (grid) {
    const cards = $$('.card', grid);
    const original = cards.slice();
    const chips = $$('[data-filter]');
    const search = $('[data-search]');
    const sort = $('[data-sort]');
    const countEl = $('[data-count]');
    const emptyEl = $('[data-empty]');
    let cat = (chips.find(c => c.classList.contains('is-active')) || {}).dataset?.filter || '';

    const apply = () => {
      const q = (search.value || '').trim().toLowerCase();
      let shown = 0;
      cards.forEach(c => {
        const ok = (!cat || c.dataset.cat === cat) && (!q || c.dataset.name.includes(q));
        c.hidden = !ok;
        if (ok) { shown++; c.classList.add('is-in'); }
      });
      const order = sort.value === 'asc' ? [...cards].sort((a, b) => a.dataset.price - b.dataset.price)
                  : sort.value === 'desc' ? [...cards].sort((a, b) => b.dataset.price - a.dataset.price)
                  : original;
      order.forEach(c => grid.appendChild(c));
      countEl.textContent = `${shown} piece${shown === 1 ? '' : 's'}`;
      emptyEl.hidden = shown > 0;
    };
    chips.forEach(ch => ch.addEventListener('click', () => {
      chips.forEach(c => c.classList.remove('is-active'));
      ch.classList.add('is-active');
      cat = ch.dataset.filter;
      const u = new URL(location.href);
      cat ? u.searchParams.set('cat', cat) : u.searchParams.delete('cat');
      history.replaceState(null, '', u);
      apply();
    }));
    search.addEventListener('input', apply);
    sort.addEventListener('change', apply);
    if (location.hash === '#search') setTimeout(() => search.focus(), 300);
    apply();
  }

  /* ---------------- Product gallery ---------------- */
  const gal = $('[data-gallery]');
  if (gal) {
    const main = $('[data-main]', gal), frame = $('.pdp__main', gal);
    $$('[data-thumb]', gal).forEach(t => t.addEventListener('click', () => {
      $$('[data-thumb]', gal).forEach(x => x.classList.remove('is-active'));
      t.classList.add('is-active');
      main.style.opacity = 0;
      setTimeout(() => { main.src = t.dataset.thumb; main.style.opacity = 1; }, 180);
    }));
    frame.addEventListener('click', () => frame.classList.toggle('is-zoom'));
    frame.addEventListener('mousemove', e => {
      if (!frame.classList.contains('is-zoom')) return;
      const r = frame.getBoundingClientRect();
      main.style.transformOrigin = `${((e.clientX - r.left) / r.width) * 100}% ${((e.clientY - r.top) / r.height) * 100}%`;
    });
  }

  /* ---------------- Summary renderer (cart + checkout) ---------------- */
  const renderSummary = () => {
    const t = Cart.totals();
    $$('[data-sum-sub]').forEach(el => el.textContent = inr(t.sub));
    $$('[data-sum-ship]').forEach(el => el.textContent = t.ship ? inr(t.ship) : 'Free');
    $$('[data-sum-total]').forEach(el => el.textContent = inr(t.total));
    const hint = $('[data-free-hint]');
    if (hint) hint.textContent = t.ship ? `Add ${inr(SHIP.freeAbove - t.sub)} more for free shipping.` : 'You’ve unlocked free, insured shipping.';
    const amt = $('[data-pay-amount]');
    if (amt) amt.textContent = '· ' + inr(t.total);
  };
  window.VVrenderSummary = renderSummary;

  /* ---------------- Cart page ---------------- */
  const list = $('[data-cart-list]');
  if (list) {
    const render = () => {
      const c = Cart.read();
      const ids = Object.keys(c);
      $('[data-cart-empty]').hidden = ids.length > 0;
      $('[data-cart-summary]').hidden = ids.length === 0;
      list.innerHTML = ids.map(id => {
        const p = P[id];
        return `<div class="cart-item">
          <a href="${esc(p.url)}"><img src="${esc(p.img)}" alt=""></a>
          <div>
            <h3><a href="${esc(p.url)}">${esc(p.name)}</a></h3>
            <span class="muted small">${p.stock === 'ready' ? 'Ready to ship' : 'Made to order'} · ${inr(p.price)} each</span>
            <div class="cart-item__meta">
              <div class="qty qty--sm"><button type="button" data-dec="${esc(id)}" aria-label="Decrease">−</button><input value="${c[id]}" readonly aria-label="Quantity"><button type="button" data-inc="${esc(id)}" aria-label="Increase">+</button></div>
              <button class="link-btn" data-remove="${esc(id)}">Remove</button>
            </div>
          </div>
          <div class="cart-item__price">${inr(p.price * c[id])}</div>
        </div>`;
      }).join('');
      renderSummary();
    };
    list.addEventListener('click', e => {
      const c = Cart.read(), b = e.target.closest('button');
      if (!b) return;
      if (b.dataset.inc) Cart.set(b.dataset.inc, (c[b.dataset.inc] || 0) + 1);
      if (b.dataset.dec) Cart.set(b.dataset.dec, (c[b.dataset.dec] || 0) - 1);
      if (b.dataset.remove) Cart.set(b.dataset.remove, 0);
    });
    document.addEventListener('cart:change', render);
    render();
  }
})();
