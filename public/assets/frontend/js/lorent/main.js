/* LORENT — storefront behaviour (vanilla). Cart, wishlist and search talk to the Laravel JSON endpoints. */
(function () {
  "use strict";
  var $ = function (s, c) { return (c || document).querySelector(s); };
  var $$ = function (s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); };
  var CFG = window.LORENT || {}, CART = CFG.cart || {}, WISH = CFG.wish || {};
  var csrf = (document.querySelector('meta[name="csrf-token"]') || {}).content || "";

  function money(n) { n = +n || 0; return "৳" + n.toLocaleString("en-US", { maximumFractionDigits: 2 }); }
  function esc(s) { return String(s == null ? "" : s).replace(/[&<>"]/g, function (c) { return { "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;" }[c]; }); }

  var toastTimer;
  function toast(msg, bad) {
    var t = $("#lrToast"); if (!t || !msg) return;
    t.textContent = msg; t.classList.toggle("is-err", !!bad); t.classList.add("is-show");
    clearTimeout(toastTimer); toastTimer = setTimeout(function () { t.classList.remove("is-show"); }, 2600);
  }

  var overlay = $("#overlay"), drawer = $("#drawer"), search = $("#search"), bagEl = $("#bag");
  function closeAll() {
    [drawer, search, overlay, bagEl].forEach(function (el) { el && el.classList.remove("is-open"); });
    document.body.style.overflow = "";
  }
  function open(el, withOverlay) {
    if (!el) return;
    closeAll(); el.classList.add("is-open");
    if (withOverlay && overlay) overlay.classList.add("is-open");
    document.body.style.overflow = "hidden";
  }
  $$("[data-open-drawer]").forEach(function (b) { b.addEventListener("click", function () { open(drawer, true); }); });
  $$("[data-open-search]").forEach(function (b) {
    b.addEventListener("click", function () { open(search, false); var i = $("#searchInput"); i && setTimeout(function () { i.focus(); }, 250); });
  });
  $$("[data-open-bag]").forEach(function (b) { b.addEventListener("click", function (e) { e.preventDefault(); open(bagEl, true); }); });
  $$("[data-close]").forEach(function (b) { b.addEventListener("click", closeAll); });
  overlay && overlay.addEventListener("click", closeAll);
  document.addEventListener("keydown", function (e) { if (e.key === "Escape") closeAll(); });

  var hero = $(".hero__rail"), dots = $$(".dots i");
  if (hero && dots.length) {
    hero.addEventListener("scroll", function () {
      var i = Math.round(hero.scrollLeft / hero.clientWidth);
      dots.forEach(function (d, n) { d.classList.toggle("is-active", n === i); });
    }, { passive: true });
  }

  /* cart state: the server is the source of truth */
  var state = CART.initial || { count: 0, items: [], subtotal: 0 };
  var listeners = [];
  function api(url, method, body) {
    var opts = { method: method, credentials: "same-origin", headers: { "Accept": "application/json", "X-CSRF-TOKEN": csrf, "X-Requested-With": "XMLHttpRequest" } };
    if (body) { opts.headers["Content-Type"] = "application/json"; opts.body = JSON.stringify(body); }
    return fetch(url, opts).then(function (r) { return r.json().catch(function () { return { ok: false, message: "Something went wrong. Please try again." }; }); })
      .catch(function () { return { ok: false, message: "Network error. Please try again." }; });
  }
  function setCart(next, quiet) {
    var prev = state; state = next || state;
    paintBag();
    if (!quiet && window.PonnoDL && window.PonnoDL.cartChanged) { try { window.PonnoDL.cartChanged(prev, state); } catch (e) {} }
    listeners.forEach(function (fn) { fn(state, prev); });
  }
  function act(url, method, body, opts) {
    opts = opts || {};
    return api(url, method, body).then(function (res) {
      if (res.cart) setCart(res.cart, opts.quiet);
      if (res.ok === false) toast(res.message, true);
      else if (opts.message) toast(res.message);
      return res;
    });
  }
  window.LorentCart = {
    get: function () { return state; },
    onChange: function (fn) { listeners.push(fn); },
    api: api, act: act, money: money, esc: esc, toast: toast,
    setQty: function (key, qty) { return act(CART.item + "/" + encodeURIComponent(key), "PATCH", { quantity: qty }); },
    remove: function (key) { return act(CART.item + "/" + encodeURIComponent(key), "DELETE"); },
    coupon: function (code) { return act(CART.coupon, "POST", { code: code }); },
    zone: function (zone) { return act(CART.zone, "PUT", { zone: zone }); }
  };

  function paintBag() {
    var n = state.count || 0;
    $$("[data-bag-count]").forEach(function (b) { b.textContent = n; b.hidden = !n; });
    var side = $("#side");
    if (!side) {
      side = document.createElement("a"); side.id = "side"; side.className = "float-bag"; side.href = CART.page || "#";
      document.body.appendChild(side);
      side.addEventListener("click", function (e) { if (bagEl) { e.preventDefault(); open(bagEl, true); } });
    }
    side.hidden = false;
    side.innerHTML = '<span><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 8h12l1 12H5L6 8z"/><path d="M9 8V6a3 3 0 0 1 6 0v2"/></svg>' + n + (n === 1 ? " Item" : " Items") + "</span><b>" + money(state.subtotal) + "</b>";
    if (!bagEl) return;
    var items = state.items || [];
    $("[data-bag-items]").innerHTML = items.length ? items.map(function (i) {
      return '<article class="cart-item"><a href="' + esc(i.url) + '"><img src="' + esc(i.image) + '" alt=""></a><div><h3><a href="' + esc(i.url) + '">' + esc(i.name) + '</a></h3>' +
        (i.variant ? '<small>' + esc(i.variant) + '</small>' : '') + '<p class="price">' + money(i.unit_price) + (i.old_price > i.unit_price ? ' <s>' + money(i.old_price) + '</s>' : '') + '</p>' +
        '<div class="bag__row"><div class="qty"><button type="button" data-bag-step="-1" data-key="' + esc(i.key) + '" data-qty="' + i.quantity + '" aria-label="Decrease">–</button><span>' + i.quantity +
        '</span><button type="button" data-bag-step="1" data-key="' + esc(i.key) + '" data-qty="' + i.quantity + '" aria-label="Increase">+</button></div>' +
        '<button type="button" class="bag__rm" data-bag-remove="' + esc(i.key) + '">Remove</button></div></div></article>';
    }).join("") : '<p class="bag__empty">Your bag is empty.</p>';
    $("[data-bag-total]").textContent = money(state.subtotal);
    $("[data-bag-foot]").hidden = !items.length;
  }
  paintBag();
  window.addEventListener("pageshow", function (e) {
    if (e.persisted && CART.page) api(CART.page.replace(/\/$/, "") + "/summary", "GET").then(function (r) { if (r && r.items) setCart(r, true); });
  });

  /* wishlist */
  var wished = (WISH.ids || []).map(Number);
  function paintWish() {
    $$("[data-wish]").forEach(function (b) {
      var on = wished.indexOf(+b.getAttribute("data-product-id")) > -1;
      b.classList.toggle("is-on", on); b.setAttribute("aria-pressed", on ? "true" : "false");
    });
  }
  function toggleWish(btn) {
    var id = +btn.getAttribute("data-product-id");
    if (!id) return;
    if (WISH.guest) { location.href = WISH.login; return; }
    btn.disabled = true;
    api(WISH.toggle, "POST", { product_id: id }).then(function (res) {
      btn.disabled = false;
      if (res.wished == null) { toast(res.message || "Could not update wishlist", true); return; }
      var on = !!res.wished;
      wished = wished.filter(function (x) { return x !== id; }); if (on) wished.push(id);
      paintWish();
      toast(res.message);
      if (on && window.PonnoDL && window.PonnoDL.wishlisted) { try { window.PonnoDL.wishlisted(btn); } catch (e) {} }
      var grid = $("[data-wishlist-grid]");
      if (grid && !on) {
        var card = btn.closest(".p-card"); card && card.remove();
        var left = grid.querySelectorAll(".p-card").length, cnt = $("[data-wl-count]"), empty = $("[data-wl-empty]");
        if (cnt) cnt.textContent = left;
        if (empty) empty.hidden = !!left;
        grid.hidden = !left;
      }
    });
  }
  paintWish();

  /* product page: variants, price, stock, quantity */
  var pdp = $("[data-pdp]"), variants = [], sel = { color: null, size: null }, qtyEl = $("[data-qty]"), current = null;
  if (pdp) {
    try { variants = JSON.parse($("#pdp-variants").textContent) || []; } catch (e) {}
    $$("[data-opt]").forEach(function (g) {
      var a = $(".size.is-active", g); if (a) sel[g.getAttribute("data-opt")] = a.getAttribute("data-value");
    });
  }
  function pick() {
    var m = variants.filter(function (v) { return (!sel.color || v.color === sel.color) && (!sel.size || v.size === sel.size); });
    return m.length ? m[0] : null;
  }
  function paintPdp() {
    if (!pdp) return;
    var track = pdp.getAttribute("data-track") === "1", flash = +pdp.getAttribute("data-flash") || 0, low = +pdp.getAttribute("data-low") || 10;
    current = variants.length ? pick() : null;
    $$("[data-opt]").forEach(function (g) {
      var kind = g.getAttribute("data-opt"), other = kind === "size" ? "color" : "size";
      $$(".size", g).forEach(function (b) {
        var val = b.getAttribute("data-value");
        var any = variants.some(function (v) { return v[kind] === val && (!sel[other] || v[other] === sel[other]) && (!track || v.stock > 0); });
        b.classList.toggle("is-out", !any);
      });
    });
    var base = current ? +current.price : +pdp.getAttribute("data-base-price"), oldBase = +pdp.getAttribute("data-base-old") || 0;
    var price = flash ? Math.round(base * (100 - flash)) / 100 : base, old = Math.max(oldBase, flash ? base : 0), has = old > price;
    $("#p-price").textContent = money(price);
    var o = $("#p-old"), b = $("#p-badge");
    if (o) { o.hidden = !has; o.textContent = money(old); }
    if (b) { b.hidden = !has; if (has) b.textContent = Math.round((1 - price / old) * 100) + "% OFF"; }
    var stock = current ? +current.stock : +pdp.getAttribute("data-base-stock"), chip = $("#stock-chip"), ok = !track || stock > 0;
    if (chip) chip.textContent = !ok ? "Out of stock" : (track && stock <= low ? "Only " + stock + " left" : "In stock");
    var btn = $("#add-main"); if (btn) { btn.disabled = !ok; btn.setAttribute("data-variant-id", current ? current.id : 0); }
    var bn = $("#buy-now"); if (bn) bn.disabled = !ok;
    var st = $("[data-sticky-add]"); if (st) st.disabled = !ok;
    var cn = $("[data-color-name]"); if (cn && sel.color) cn.textContent = sel.color;
  }
  $$("[data-opt]").forEach(function (g) {
    g.addEventListener("click", function (e) {
      var s = e.target.closest(".size"); if (!s || s.classList.contains("is-out")) return;
      $$(".size", g).forEach(function (x) { x.classList.remove("is-active"); });
      s.classList.add("is-active"); sel[g.getAttribute("data-opt")] = s.getAttribute("data-value");
      var err = $("[data-size-err]"); if (err) err.hidden = true;
      g.classList.remove("is-error"); paintPdp();
    });
  });
  $$("[data-qty-step]").forEach(function (b) {
    b.addEventListener("click", function () {
      var cap = current && pdp && pdp.getAttribute("data-track") === "1" ? Math.max(1, +current.stock) : 20;
      qtyEl.textContent = Math.min(cap, Math.max(1, (parseInt(qtyEl.textContent, 10) || 1) + parseInt(b.getAttribute("data-qty-step"), 10)));
    });
  });
  function pdpAdd(buyNow) {
    if (variants.length && !current) {
      var g = $("[data-opt]");
      if (g) { g.classList.add("is-error"); g.scrollIntoView({ behavior: "smooth", block: "center" }); }
      var err = $("[data-size-err]"); if (err) err.hidden = false;
      return;
    }
    var qty = qtyEl ? parseInt(qtyEl.textContent, 10) || 1 : 1;
    act(CART.add, "POST", { product_id: +pdp.getAttribute("data-product-id"), variant_id: current ? current.id : null, quantity: qty }).then(function (res) {
      if (res.ok === false) return;
      if (buyNow) location.href = CART.checkout; else open(bagEl, true);
    });
  }
  function step(t) {
    var qty = (parseInt(t.getAttribute("data-qty"), 10) || 1) + parseInt(t.getAttribute("data-bag-step"), 10);
    if (qty < 1) return window.LorentCart.remove(t.getAttribute("data-key"));
    window.LorentCart.setQty(t.getAttribute("data-key"), qty);
  }
  window.LorentCart.step = step;

  /* product card: add straight to the bag, asking for the option first when there is more than one */
  function quickAdd(productId, variantId, buy) {
    act(CART.add, "POST", { product_id: productId, variant_id: variantId, quantity: 1 }).then(function (res) {
      if (res.ok === false) return;
      if (buy) location.href = CART.checkout; else open(bagEl, true);
    });
  }
  function closePick() { $$(".qpick").forEach(function (p) { p.remove(); }); }
  function quickPick(btn) {
    var card = btn.closest(".p-card"), id = +btn.getAttribute("data-quick-pick"), buy = btn.hasAttribute("data-buy"), list = [];
    try { list = JSON.parse(card.getAttribute("data-variants")) || []; } catch (e) {}
    closePick();
    if (!list.length) { toast("Sorry, this item is out of stock.", true); return; }
    if (list.length === 1) { quickAdd(id, list[0].id, buy); return; }
    var panel = document.createElement("div");
    panel.className = "qpick";
    panel.innerHTML = '<div class="qpick__head"><span>Select option</span><button type="button" data-pick-close aria-label="Close">&times;</button></div><div class="qpick__list">' +
      list.map(function (v) { return '<button type="button" data-pick="' + v.id + '" data-product="' + id + '"' + (buy ? " data-buy" : "") + ">" + esc(v.label) + "</button>"; }).join("") + "</div>";
    $(".p-card__img", card).appendChild(panel);
  }

  /* navigator.clipboard only exists on https, so fall back to a hidden textarea */
  function copyText(btn) {
    var text = btn.getAttribute("data-copy");
    function done() {
      var label = btn.getAttribute("data-label") || btn.textContent;
      btn.setAttribute("data-label", label);
      btn.textContent = "Copied";
      setTimeout(function () { btn.textContent = label; }, 2000);
    }
    function fallback() {
      var area = document.createElement("textarea"), ok = false;
      area.value = text; area.style.position = "fixed"; area.style.opacity = "0";
      document.body.appendChild(area); area.select();
      try { ok = document.execCommand("copy"); } catch (e) {}
      area.remove();
      if (ok) done(); else toast("Could not copy. Please copy it by hand.", true);
    }
    if (navigator.clipboard && window.isSecureContext) navigator.clipboard.writeText(text).then(done, fallback);
    else fallback();
  }

  document.addEventListener("click", function (e) {
    var t;
    if ((t = e.target.closest("[data-quick-bag]"))) {
      e.preventDefault();
      quickAdd(+t.getAttribute("data-quick-bag"), null, t.hasAttribute("data-buy"));
    } else if ((t = e.target.closest("[data-quick-pick]"))) {
      e.preventDefault(); quickPick(t);
    } else if ((t = e.target.closest("[data-pick]"))) {
      e.preventDefault(); closePick();
      quickAdd(+t.getAttribute("data-product"), +t.getAttribute("data-pick"), t.hasAttribute("data-buy"));
    } else if ((t = e.target.closest("[data-pick-close]"))) {
      e.preventDefault(); closePick();
    } else if ((t = e.target.closest("#add-main,[data-sticky-add]"))) {
      e.preventDefault(); pdpAdd(false);
    } else if ((t = e.target.closest("#buy-now"))) {
      e.preventDefault(); pdpAdd(true);
    } else if ((t = e.target.closest("[data-wish]"))) {
      e.preventDefault(); toggleWish(t);
    } else if ((t = e.target.closest("[data-bag-step]"))) {
      step(t);
    } else if ((t = e.target.closest("[data-bag-remove]"))) {
      window.LorentCart.remove(t.getAttribute("data-bag-remove"));
    } else if ((t = e.target.closest("[data-copy]"))) {
      copyText(t);
    }
  });
  paintPdp();

  var top = $("[data-totop]");
  if (top) {
    var tick = function () { top.classList.toggle("is-show", window.scrollY > 400); };
    window.addEventListener("scroll", tick, { passive: true }); tick();
    top.addEventListener("click", function () { window.scrollTo({ top: 0, behavior: "smooth" }); });
  }

  var filters = $("#shop-filters");
  if (filters) filters.addEventListener("change", function () { filters.submit(); });

  /* listing: load more / infinite scroll */
  (function () {
    var box = $("[data-infinite]"), grid = $("#shop-grid");
    if (!box || !grid) return;
    var busy = false;
    function load() {
      var next = box.getAttribute("data-next");
      if (busy || !next) return;
      busy = true; box.classList.add("is-loading");
      fetch(next, { headers: { "Accept": "application/json", "X-Requested-With": "XMLHttpRequest" }, credentials: "same-origin" })
        .then(function (r) { return r.json(); })
        .then(function (d) {
          var tmp = document.createElement("div"); tmp.innerHTML = d.html;
          while (tmp.firstChild) grid.appendChild(tmp.firstChild);
          var total = +d.total || +box.getAttribute("data-total"), shown = +d.shown || grid.querySelectorAll(".p-card").length;
          if (d.next) box.setAttribute("data-next", d.next); else { box.removeAttribute("data-next"); var m = $("[data-more]", box); m && m.remove(); }
          var c = $(".count", box); if (c) c.textContent = "Showing 1 – " + shown + " of " + total + " items";
          var bar = $(".count-bar i", box); if (bar && total) bar.style.width = (shown / total * 100) + "%";
          paintWish();
        })
        .catch(function () { toast("Could not load more products", true); })
        .then(function () { busy = false; box.classList.remove("is-loading"); if (box.getAttribute("data-next") && box.getBoundingClientRect().top < window.innerHeight + 300) load(); });
    }
    var more = $("[data-more]", box);
    if (more) more.addEventListener("click", function (e) { e.preventDefault(); load(); });
    window.addEventListener("scroll", function () { if (box.getBoundingClientRect().top < window.innerHeight + 300) load(); }, { passive: true });
  })();

  /* product page extras */
  (function () {
    var sticky = $("[data-sticky]"), main = $("[data-main-bag]");
    if (sticky && main && "IntersectionObserver" in window) {
      new IntersectionObserver(function (en) {
        var show = !en[0].isIntersecting;
        sticky.classList.toggle("is-show", show); document.body.classList.toggle("has-sticky", show);
      }, { threshold: 0 }).observe(main);
    }
    var desc = $("[data-desc]"), more = $("[data-readmore]");
    if (desc && more) {
      var p = $("p", desc);
      if (p && p.scrollHeight <= p.clientHeight + 2) more.hidden = true;
      more.addEventListener("click", function () { var o = desc.classList.toggle("is-open"); more.textContent = o ? "Read less" : "Read more"; });
    }
    $$(".block--pdp").forEach(function (b) {
      var r = $("[data-pdp-rail]", b), btns = $$("[data-rail-go]", b);
      if (!r || !btns.length) return;
      if (r.querySelectorAll(":scope > :not([data-clone])").length < 5) { btns[0].parentNode.hidden = true; return; }
      btns.forEach(function (x) { x.addEventListener("click", function () { r.step && r.step(parseInt(x.getAttribute("data-rail-go"), 10)); }); });
    });
    $$("[data-share]").forEach(function (a) { a.href = a.getAttribute("data-share").replace(/\{url\}/g, encodeURIComponent(location.href)); });
  })();
})();

/* --- desktop rail arrows --- */
(function(){
  document.querySelectorAll(".rail-wrap").forEach(function(w){
    var r=w.querySelector("[data-rail]");
    /* arrows only from 5 items (counted before the loop adds clones) */
    if(r.children.length<5) w.querySelectorAll(".arrow").forEach(function(b){b.hidden=true;});
    w.querySelector("[data-rail-prev]").addEventListener("click",function(){r.step&&r.step(-1);});
    w.querySelector("[data-rail-next]").addEventListener("click",function(){r.step&&r.step(1);});
  });
})();

/* --- filter dropdowns --- */
(function(){
  var dds=Array.prototype.slice.call(document.querySelectorAll(".dd"));
  dds.forEach(function(d){d.addEventListener("toggle",function(){ if(d.open) dds.forEach(function(o){ if(o!==d) o.open=false; }); });});
  document.addEventListener("click",function(e){ if(!e.target.closest(".dd")) dds.forEach(function(o){o.open=false;}); });
})();

/* --- seamless loop slider: items are repositioned with transforms, so there is no scroll jump at the end --- */
window.LorentLoop = function (el, o) {
  o = o || {};
  var n0 = el.children.length, items, n, step, view, p = 0, raf = 0, drag = null, moved = false, K = 2;
  var mq = window.matchMedia("(max-width:767px)");
  function eager(x) { Array.prototype.forEach.call(x.querySelectorAll("img"), function (i) { i.loading = "eager"; i.draggable = false; }); if (x.tagName === "IMG") { x.loading = "eager"; x.draggable = false; } }
  function measure() {
    items = el.children; step = items[1].offsetLeft - items[0].offsetLeft; view = el.clientWidth;
    /* add whole copies until the wrap point is always outside the screen */
    while (step > 0 && el.children.length < Math.ceil(view / step) + 4) {
      Array.prototype.slice.call(el.children, 0, n0).forEach(function (x) {
        var c = x.cloneNode(true); c.setAttribute("data-clone", ""); c.setAttribute("aria-hidden", "true");
        c.tabIndex = -1; Array.prototype.forEach.call(c.querySelectorAll("a,button"), function (a) { a.tabIndex = -1; });
        el.appendChild(c);
      });
    }
    n = items.length;
  }
  function mod(a, m) { return ((a % m) + m) % m; }
  function paint() {
    var centre = o.centre && mq.matches;
    for (var i = 0; i < n; i++) {
      var r = mod(i - p + K, n) - K, x = (r - (i - p)) * step - p * step;
      items[i].style.transform = "translate3d(" + x + "px,0,0)" + (centre ? " scale(" + (1 - .16 * Math.min(1, Math.abs(r))) + ")" : "");
    }
    if (o.onChange) o.onChange(mod(Math.round(p), n0));
  }
  function stop() { cancelAnimationFrame(raf); }
  function to(target, ms) {
    stop();
    var from = p, t0 = null;
    if (window.matchMedia("(prefers-reduced-motion:reduce)").matches) ms = 1;
    raf = requestAnimationFrame(function f(t) {
      if (t0 === null) t0 = t;
      var k = Math.min(1, (t - t0) / (ms || 450));
      p = from + (target - from) * (1 - Math.pow(1 - k, 3)); paint();
      if (k < 1) raf = requestAnimationFrame(f);
    });
  }
  el.addEventListener("pointerdown", function (e) {
    if (e.button) return;
    stop(); moved = false;
    drag = { x: e.clientX, y: e.clientY, p: p, lx: e.clientX, lt: e.timeStamp, v: 0, on: false };
  });
  window.addEventListener("pointermove", function (e) {
    if (!drag) return;
    var dx = e.clientX - drag.x;
    if (!drag.on) { if (Math.abs(dx) < 6 || Math.abs(dx) < Math.abs(e.clientY - drag.y)) return; drag.on = moved = true; }
    drag.v = (e.clientX - drag.lx) / Math.max(1, e.timeStamp - drag.lt); drag.lx = e.clientX; drag.lt = e.timeStamp;
    p = drag.p - dx / step; paint();
  });
  function end(e) {
    if (!drag) return;
    var d = drag; drag = null;
    var base = Math.round(d.p), t = Math.round(p);
    if (d.on) {
      var v = e.timeStamp - d.lt > 100 ? 0 : d.v;
      if (o.free) t = Math.round(p - v * 220 / step);
      else {
        var dx = d.lx - d.x, dir = Math.abs(v) > .3 ? (v < 0 ? 1 : -1) : Math.abs(dx) > 40 ? (dx < 0 ? 1 : -1) : 0;
        t = base + dir;
      }
    }
    to(t, 420);
  }
  window.addEventListener("pointerup", end);
  window.addEventListener("pointercancel", end);
  el.addEventListener("click", function (e) { if (moved) { e.preventDefault(); e.stopPropagation(); moved = false; } }, true);
  el.addEventListener("dragstart", function (e) { e.preventDefault(); });
  el.addEventListener("focusin", function (e) {
    var item = e.target; while (item.parentNode !== el) item = item.parentNode;
    el.scrollLeft = 0;
    if (e.target.matches(":focus-visible")) to(Array.prototype.indexOf.call(el.children, item));
  });
  el.classList.add("is-loop");
  if (o.centre) el.classList.add("rail--center");
  measure(); eager(el); paint();
  window.addEventListener("resize", function () { stop(); p = Math.round(p); measure(); eager(el); paint(); });
  return { step: function (d) { to(Math.round(p) + d); }, go: function (i) { var c = Math.round(p), diff = mod(i - c, n0); if (diff > n0 / 2) diff -= n0; to(c + diff); } };
};

Array.prototype.forEach.call(document.querySelectorAll("[data-rail],[data-pdp-rail],.rail--circles"), function (rail) {
  var circle = rail.classList.contains("rail--circles");
  /* 2-4 items slide only on phones; on wider screens they all fit, so no loop and no duplicates */
  var min = !circle && window.matchMedia("(max-width:767px)").matches ? 2 : 5;
  if (rail.children.length < min) return;
  rail.step = window.LorentLoop(rail, { centre: !circle, free: circle }).step;
});

/* --- product gallery (uses the same loop slider) --- */
(function () {
  var pg = document.querySelector("[data-pg]");
  if (!pg) return;
  var q = function (s) { return pg.querySelector(s); };
  var track = q("[data-pg-track]"), n = track.children.length, last = -1;
  if (n < 2) { var nv = pg.querySelectorAll("[data-pg-prev],[data-pg-next]"); Array.prototype.forEach.call(nv, function (b) { b.hidden = true; }); return; }
  var count = q("[data-pg-count]"), cur = q("[data-pg-cur]"), prog = q("[data-pg-prog]");
  var thumbs = Array.prototype.slice.call(document.querySelectorAll("[data-goto]")), colorName = document.querySelector("[data-color-name]");
  if (prog) prog.style.width = (100 / n) + "%";
  var loop = window.LorentLoop(track, { onChange: function (i) {
    if (i === last) return; last = i;
    if (count) count.textContent = (i + 1) + " | " + n;
    if (cur) cur.textContent = (i + 1) + " / " + n;
    if (prog) prog.style.transform = "translateX(" + (i * 100) + "%)";
    var active = null;
    thumbs.forEach(function (t) { if (+t.getAttribute("data-goto") <= i) active = t; });
    thumbs.forEach(function (t) { t.classList.toggle("is-active", t === active); });
    if (active && colorName) colorName.textContent = active.getAttribute("data-color");
  } });
  q("[data-pg-prev]").addEventListener("click", function () { loop.step(-1); });
  q("[data-pg-next]").addEventListener("click", function () { loop.step(1); });
  thumbs.forEach(function (t) { t.addEventListener("click", function () { loop.go(+t.getAttribute("data-goto")); }); });
  pg.addEventListener("keydown", function (e) {
    if (e.key === "ArrowLeft") loop.step(-1); else if (e.key === "ArrowRight") loop.step(1);
  });
})();

/* legal sidebar: clicked link stays active until the user scrolls */
(function(){var l=[].slice.call(document.querySelectorAll(".toc a"));if(!l.length)return;var lock=false;
function set(a){l.forEach(function(x){x.classList.toggle("on",x===a)})}
l.forEach(function(a){a.addEventListener("click",function(){lock=true;set(a)})});
["wheel","touchmove","keydown","mousedown"].forEach(function(e){addEventListener(e,function(v){if(!(v.target.closest&&v.target.closest(".toc")))lock=false},{passive:true})});
document.addEventListener("scroll",function(){if(lock)return;var c=l[0];l.forEach(function(a){var s=document.querySelector(a.getAttribute("href"));if(s&&s.getBoundingClientRect().top<innerHeight*.35)c=a});set(c)},{passive:true,capture:true})})();
