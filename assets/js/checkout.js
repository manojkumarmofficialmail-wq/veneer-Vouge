/* Checkout: posts the cart to the server (which re-prices it), then opens
   Razorpay Checkout if the store has keys configured, or confirms an offline order. */
(() => {
  'use strict';
  const form = document.querySelector('[data-checkout]');
  if (!form || !window.VVCart) return;
  const Cart = window.VVCart, P = window.VV_PRODUCTS, inr = window.VVinr;
  const list = document.querySelector('[data-mini-list]');
  const errEl = document.querySelector('[data-error]');
  const btn = document.querySelector('[data-pay-btn]');
  const esc = s => String(s).replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

  const renderMini = () => {
    const c = Cart.read();
    const ids = Object.keys(c);
    if (!ids.length) { location.href = window.VV_BASE + 'cart.html'; return; }
    list.innerHTML = ids.map(id => `<div class="mini-item"><img src="${esc(P[id].img)}" alt=""><span>${esc(P[id].name)} × ${c[id]}</span><strong>${inr(P[id].price * c[id])}</strong></div>`).join('');
    window.VVrenderSummary();
  };
  renderMini();
  document.addEventListener('cart:change', renderMini);

  // Remember customer details on this device (convenience)
  const SAVE = 'vv_customer';
  try { const saved = JSON.parse(localStorage.getItem(SAVE) || '{}'); for (const [k, v] of Object.entries(saved)) if (form.elements[k] && k !== 'notes') form.elements[k].value = v; } catch {}

  const showError = msg => { errEl.textContent = msg; errEl.hidden = !msg; if (msg) errEl.scrollIntoView({ behavior: 'smooth', block: 'center' }); };
  const setBusy = busy => { btn.disabled = busy; btn.dataset.label ??= btn.innerHTML; btn.innerHTML = busy ? 'Processing…' : btn.dataset.label; };
  const post = async (url, body) => {
    const r = await fetch(window.VV_BASE + url, { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(body), credentials: 'same-origin' });
    const data = await r.json().catch(() => ({ error: 'Unexpected server response.' }));
    if (!r.ok) throw new Error(data.error || 'Something went wrong.');
    return data;
  };

  form.addEventListener('submit', async e => {
    e.preventDefault();
    showError('');
    let firstBad = null;
    [...form.elements].forEach(el => {
      if (!el.willValidate) return;
      const bad = !el.checkValidity();
      el.classList.toggle('is-invalid', bad);
      if (bad && !firstBad) firstBad = el;
    });
    if (firstBad) { showError('Please fill in the highlighted fields.'); firstBad.focus(); return; }

    const fd = Object.fromEntries(new FormData(form));
    const customer = { name: fd.name, email: fd.email, phone: fd.phone, address: fd.address, city: fd.city, state: fd.state, pincode: fd.pincode, notes: fd.notes };
    try { const { notes, ...keep } = customer; localStorage.setItem(SAVE, JSON.stringify(keep)); } catch {}

    setBusy(true);
    try {
      const res = await post('api/create-order.php', { csrf: fd.csrf, customer, items: Cart.read() });

      if (res.mode !== 'razorpay') {
        if (res.warning) alert(res.warning);
        location.href = res.redirect;
        return;
      }
      if (typeof window.Razorpay !== 'function') throw new Error('Payment window failed to load. Please check your connection and try again.');

      const rzp = new window.Razorpay({
        key: res.key, amount: res.amount, currency: res.currency, order_id: res.order_id,
        name: res.name, description: res.description, prefill: res.prefill,
        notes: { order_ref: res.ref },
        theme: { color: '#2B1810' },
        handler: async (resp) => {
          setBusy(true);
          try {
            const v = await post('api/verify-payment.php', { csrf: fd.csrf, ref: res.ref, ...resp });
            location.href = v.redirect;
          } catch (err) { showError(err.message + ' Your order reference is ' + res.ref + '.'); setBusy(false); }
        },
        modal: { ondismiss: () => { setBusy(false); showError('Payment was cancelled. Your order ' + res.ref + ' is saved: you can try again or call us.'); } },
      });
      rzp.on('payment.failed', r => showError('Payment failed: ' + (r.error && r.error.description || 'please try another method.')));
      rzp.open();
    } catch (err) {
      showError(err.message);
      setBusy(false);
    }
  });
})();
