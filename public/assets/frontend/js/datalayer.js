/* PONNOFLY — datalayer.js: GA4-style ecommerce dataLayer.
   Pushes to window.dataLayer and mirrors to gtag() / fbq() when they are installed.
   spa.js re-runs this file after every AJAX page swap, so every page-level event is read again from #dl-page. */
(function () {
  'use strict';

  var cfg = window.PONNO_DL || {};
  var CURRENCY = cfg.currency || 'BDT';
  var layer = window.dataLayer = window.dataLayer || [];
  var DL = window.PonnoDL = window.PonnoDL || {};
  var first = !DL.booted;
  var page = readPage();
  var PAGE = page.page_type || '';

  DL.booted = true;
  DL.listCounts = {};

  /* ---------- helpers ---------- */

  function readPage() {
    var el = document.getElementById('dl-page');
    if (!el) return {};
    try { return JSON.parse(el.textContent) || {}; } catch (e) { return {}; }
  }

  function uid() { return 'e' + Date.now().toString(36) + Math.random().toString(36).slice(2, 8); }
  function round(n) { return Math.round((Number(n) || 0) * 100) / 100; }
  function slug(s) { return String(s || '').toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, ''); }
  function text(el) { return el ? el.textContent.replace(/\s+/g, ' ').trim() : ''; }

  function clean(o) {
    var out = {};
    Object.keys(o).forEach(function (k) { if (o[k] !== undefined && o[k] !== null && o[k] !== '') out[k] = o[k]; });
    return out;
  }

  function parse(el, attr) {
    try { return JSON.parse(el.getAttribute(attr)); } catch (e) { return null; }
  }

  function total(items) {
    return round(items.reduce(function (n, i) { return n + (Number(i.price) || 0) * (Number(i.quantity) || 1); }, 0));
  }

  function quantity(items) {
    return items.reduce(function (n, i) { return n + (Number(i.quantity) || 1); }, 0);
  }

  function lineItem(l, qty) {
    return clean({
      item_id: String(l.sku || l.product_id),
      item_name: l.name,
      item_brand: l.brand,
      item_category: l.category,
      item_variant: l.variant,
      price: round(l.unit_price),
      discount: l.old_price ? round(l.old_price - l.unit_price) : undefined,
      quantity: qty === undefined ? l.quantity : qty
    });
  }

  function cartData(summary) {
    var items = (summary.items || []).map(function (l) { return lineItem(l); });
    return clean({ currency: CURRENCY, value: total(items), coupon: summary.coupon && summary.coupon.code, items: items });
  }

  function fbContents(items) {
    return {
      content_type: 'product',
      content_ids: items.map(function (i) { return i.item_id; }),
      contents: items.map(function (i) { return { id: i.item_id, quantity: i.quantity || 1, item_price: i.price }; }),
      num_items: quantity(items)
    };
  }

  function fbParams(items, value) {
    var p = fbContents(items);
    p.value = value === undefined ? total(items) : value;
    p.currency = CURRENCY;
    if (items.length === 1) p.content_name = items[0].item_name;
    return p;
  }

  /* ---------- push + mirrors ---------- */

  function ga(name, params) {
    if (cfg.gtag && typeof window.gtag === 'function') window.gtag('event', name, params || {});
  }

  function fb(name, params, id) {
    if (cfg.fbq && typeof window.fbq === 'function') window.fbq('track', name, params || {}, { eventID: id });
  }

  /* GA4 ecommerce event: the ecommerce object is cleared first so GTM never merges two events. */
  function ecom(name, data, fbName, fbData, extra) {
    var id = data.transaction_id || uid();
    var entry = { event: name, event_id: id, ecommerce: data };
    if (extra) Object.keys(extra).forEach(function (k) { entry[k] = extra[k]; });
    layer.push({ ecommerce: null });
    layer.push(entry);
    ga(name, data);
    if (fbName) fb(fbName, fbData, id);
    return id;
  }

  function flat(name, params, fbName, fbData) {
    var id = uid();
    var entry = { event: name, event_id: id };
    Object.keys(params || {}).forEach(function (k) { entry[k] = params[k]; });
    layer.push(entry);
    ga(name, params);
    if (fbName) fb(fbName, fbData, id);
    return id;
  }

  DL.push = flat;

  /* page signals for GTM triggers only; GA4 and the pixel count their own page views */
  function signal(name, params) {
    var entry = { event: name, event_id: uid() };
    Object.keys(params).forEach(function (k) { entry[k] = params[k]; });
    layer.push(entry);
  }

  /* ---------- page ---------- */

  signal(first ? 'dl_page' : 'virtual_page_view', clean({
    page_type: PAGE,
    page_location: location.href,
    page_path: location.pathname + location.search,
    page_title: document.title,
    user_id: page.user_id ? String(page.user_id) : undefined,
    logged_in: !!page.user_id
  }));

  if (cfg.gtag && page.user_id && typeof window.gtag === 'function') window.gtag('set', 'user_id', String(page.user_id));

  (page.events || []).forEach(function (ev) {
    var fbName = ev.event === 'sign_up' ? 'CompleteRegistration' : null;
    flat(ev.event, ev.params || {}, fbName, fbName ? { status: true } : undefined);
  });

  if (page.view_item) {
    ecom('view_item', page.view_item, 'ViewContent', fbParams(page.view_item.items, page.view_item.value));
  }

  if (page.search) {
    flat('search', page.search, 'Search', { search_string: page.search.search_term });
  }

  if (page.purchase) {
    (function (order) {
      var key = 'ponno_dl_purchases', seen = [];
      try { seen = JSON.parse(localStorage.getItem(key) || '[]'); } catch (e) { }
      if (seen.indexOf(order.transaction_id) >= 0) return;
      seen.push(order.transaction_id);
      try { localStorage.setItem(key, JSON.stringify(seen.slice(-20))); } catch (e) { }
      var userData = order.user_data;
      delete order.user_data;
      ecom('purchase', order, 'Purchase', fbParams(order.items, order.value), userData ? { user_data: userData } : undefined);
    })(page.purchase);
  }

  if (window.NEBULA_CART && window.NEBULA_CART.initial && window.NEBULA_CART.initial.items && window.NEBULA_CART.initial.items.length) {
    var snapshot = cartData(window.NEBULA_CART.initial);
    if (PAGE === 'cart') ecom('view_cart', snapshot);
    if (PAGE === 'checkout') ecom('begin_checkout', snapshot, 'InitiateCheckout', fbParams(snapshot.items, snapshot.value));
  }

  /* ---------- cart (called from cart.js with the cart before and after the change) ---------- */

  function byKey(cart) {
    var map = {};
    ((cart && cart.items) || []).forEach(function (l) { map[l.key] = l; });
    return map;
  }

  DL.cartChanged = function (prev, next) {
    var before = byKey(prev), after = byKey(next), added = [], removed = [];

    Object.keys(after).forEach(function (k) {
      var diff = after[k].quantity - (before[k] ? before[k].quantity : 0);
      if (diff > 0) added.push(lineItem(after[k], diff));
    });
    Object.keys(before).forEach(function (k) {
      var diff = before[k].quantity - (after[k] ? after[k].quantity : 0);
      if (diff > 0) removed.push(lineItem(before[k], diff));
    });

    if (added.length) ecom('add_to_cart', { currency: CURRENCY, value: total(added), items: added }, 'AddToCart', fbParams(added));
    if (removed.length) ecom('remove_from_cart', { currency: CURRENCY, value: total(removed), items: removed });
  };

  /* ---------- wishlist + lead ---------- */

  DL.wishlisted = function (button) {
    var card = button && button.closest('[data-dl-item]');
    var item = card ? parse(card, 'data-dl-item') : (PAGE === 'product' && page.view_item ? page.view_item.items[0] : null);
    if (!item) return;
    item.quantity = 1;
    ecom('add_to_wishlist', { currency: CURRENCY, value: round(item.price), items: [item] }, 'AddToWishlist', fbParams([item]));
  };

  DL.lead = function (source) {
    flat('generate_lead', { lead_source: source }, 'Lead', { content_name: source });
  };

  /* ---------- product lists ---------- */

  function listName(card) {
    var host = card.closest('[data-dl-list]');
    if (host) return host.getAttribute('data-dl-list');
    if (page.list_name) return page.list_name;
    var section = card.closest('section');
    return text(section && section.querySelector('h1, h2, h3')) || 'Products';
  }

  function listItem(card) {
    var item = parse(card, 'data-dl-item');
    if (!item) return null;
    var name = card.getAttribute('data-dl-list-name') || listName(card);
    item.item_list_id = slug(name);
    item.item_list_name = name;
    if (card.getAttribute('data-dl-index')) item.index = Number(card.getAttribute('data-dl-index'));
    return item;
  }

  function viewLists() {
    var main = document.getElementById('main');
    if (!main) return;
    var groups = {}, order = [];

    Array.prototype.forEach.call(main.querySelectorAll('[data-dl-item]:not([data-dl-seen])'), function (card) {
      var name = listName(card);
      card.setAttribute('data-dl-seen', '1');
      card.setAttribute('data-dl-list-name', name);
      DL.listCounts[name] = (DL.listCounts[name] || 0) + 1;
      card.setAttribute('data-dl-index', DL.listCounts[name]);
      var item = listItem(card);
      if (!item) return;
      item.quantity = 1;
      if (!groups[name]) { groups[name] = []; order.push(name); }
      groups[name].push(item);
    });

    order.forEach(function (name) {
      ecom('view_item_list', { item_list_id: slug(name), item_list_name: name, items: groups[name] });
    });
  }

  viewLists();

  /* cards added later (infinite scroll "load more") */
  if (DL.observer) DL.observer.disconnect();
  if (window.MutationObserver && document.getElementById('main')) {
    var timer;
    DL.observer = new MutationObserver(function () {
      clearTimeout(timer);
      timer = setTimeout(viewLists, 200);
    });
    DL.observer.observe(document.getElementById('main'), { childList: true, subtree: true });
  }

  /* ---------- clicks: select_item, quick view, promotions ---------- */

  function viewPromotion(link) {
    var promo = parse(link, 'data-dl-promo');
    if (promo) ecom('view_promotion', promo);
  }

  var firstPromo = document.querySelector('[data-dl-promo]');
  if (firstPromo) viewPromotion(firstPromo);

  document.addEventListener('click', function (e) {
    var qv = e.target.closest('.qv');
    var link = e.target.closest('[data-dl-item] a[href]');
    var promo = e.target.closest('[data-dl-promo]');
    var card = (qv || link) && (qv || link).closest('[data-dl-item]');
    var item = card && listItem(card);

    if (!item && !promo) return;

    if (promo) {
      var data = parse(promo, 'data-dl-promo');
      if (data) ecom('select_promotion', data);
      return;
    }

    item.quantity = 1;

    if (qv) {
      ecom('view_item', { currency: CURRENCY, value: round(item.price), items: [item] }, 'ViewContent', fbParams([item]));
      return;
    }

    ecom('select_item', { item_list_id: item.item_list_id, item_list_name: item.item_list_name, items: [item] });
  });

  /* ---------- checkout: shipping + payment step, fired once per cart when the form is submitted ---------- */

  document.addEventListener('submit', function (e) {
    var form = document.getElementById('co');
    var cart = window.NebulaCart && window.NebulaCart.state();
    if (PAGE !== 'checkout' || e.target !== form || !cart || !cart.items.length || !form.checkValidity()) return;

    var data = cartData(cart);
    var signature = data.items.map(function (i) { return i.item_id + ':' + i.quantity; }).join('|');
    if (DL.checkoutSignature === signature) return;
    DL.checkoutSignature = signature;

    var picked = form.querySelector('input[name=pay]:checked');
    var payment = picked && picked.value === 'cod' ? 'Cash on Delivery' : (picked ? picked.value : '');
    var shipping = clean(Object.assign({}, data, { shipping_tier: cart.shipping && cart.shipping.label }));
    var paying = clean(Object.assign({}, data, { payment_type: payment }));

    ecom('add_shipping_info', shipping);
    ecom('add_payment_info', paying, 'AddPaymentInfo', fbParams(data.items, data.value));
  }, true);
})();
