/* LORENT — cart page and checkout: renders from the server cart and posts changes back. */
(function () {
  "use strict";
  var C = window.LorentCart, CFG = window.LORENT || {};
  if (!C) return;
  var $ = function (s, c) { return (c || document).querySelector(s); };
  var $$ = function (s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); };
  var money = C.money, esc = C.esc;
  var onCart = !!$("[data-co-items]"), onCheckout = !!$("#coForm");
  document.body.setAttribute("data-cart-page", onCart ? "1" : "");

  function setText(sel, v) { $$(sel).forEach(function (el) { el.textContent = v; }); }
  function paint(cart) {
    var items = cart.items || [], n = cart.count || 0;
    var list = $("[data-co-items]");
    if (list) {
      list.innerHTML = items.length ? items.map(function (i) {
        return '<article class="co-card co-item"><a href="' + esc(i.url) + '"><img src="' + esc(i.image) + '" alt=""></a><div><h3><a href="' + esc(i.url) + '">' + esc(i.name) + "</a></h3>" +
          (i.variant ? "<small>" + esc(i.variant) + "</small>" : "") +
          '<div class="co-qty"><button type="button" data-bag-step="-1" data-key="' + esc(i.key) + '" data-qty="' + i.quantity + '" aria-label="Decrease">−</button><span>' + i.quantity +
          '</span><button type="button" data-bag-step="1" data-key="' + esc(i.key) + '" data-qty="' + i.quantity + '" aria-label="Increase"' + (i.max_quantity && i.quantity >= i.max_quantity ? " disabled" : "") + ">+</button></div></div>" +
          '<button type="button" class="co-x" data-bag-remove="' + esc(i.key) + '" aria-label="Remove">✕</button>' +
          "<p><b>" + money(i.line_total) + "</b><small>" + money(i.unit_price) + " each " + (i.old_price > i.unit_price ? "<s>" + money(i.old_price) + "</s>" : "") + "</small></p></article>";
      }).join("") : '<p class="co-card">Your cart is empty. <a href="' + esc(CFG.searchPage.replace(/search$/, "shop")) + '"><b>Browse products</b></a></p>';
    }
    var mini = $("[data-co-mini]");
    if (mini) {
      mini.innerHTML = items.map(function (i) {
        return '<div class="co-mini"><span><img src="' + esc(i.image) + '" alt=""><i>' + i.quantity + "</i></span><p>" + esc(i.name) + (i.variant ? "<small>" + esc(i.variant) + "</small>" : "") + "</p><b>" + money(i.line_total) + "</b></div>";
      }).join("") || "<p>Your cart is empty.</p>";
    }
    setText("[data-co-count]", "(" + n + (n === 1 ? " item)" : " items)"));
    setText('[data-co="sub"]', money(cart.subtotal));
    setText('[data-co="save"]', "-" + money(cart.savings));
    setText('[data-co="coupon"]', "-" + money(cart.discount));
    var ship = cart.shipping || {};
    setText('[data-co="fee"]', !n ? "—" : ship.free ? "Free" : money(ship.fee));
    setText('[data-co="zone"]', ship.label ? "(" + ship.label + ")" : "");
    setText('[data-co="total"]', money(cart.total));
    var row = function (name, show) { $$('[data-co-row="' + name + '"]').forEach(function (r) { r.hidden = !show; }); };
    row("save", cart.savings > 0); row("coupon", cart.discount > 0);
    var free = $('[data-co="free"]');
    if (free) {
      var msg = ship.free && n ? "You get free delivery on this order." : cart.free_delivery_remaining > 0 ? "Add " + money(cart.free_delivery_remaining) + " more for free delivery." : "";
      if (cart.min_order && !cart.meets_min_order) msg = "Minimum order is " + money(cart.min_order) + ".";
      free.textContent = msg; free.hidden = !msg;
    }
    $$("input[name=zone]").forEach(function (r) { r.checked = r.value === ship.zone; });
    var go = $("[data-co-go]"); if (go) go.classList.toggle("is-off", !cart.can_checkout);
    var sub = $("[data-co-submit]"); if (sub) sub.disabled = !cart.can_checkout;
    var cp = $("#coupon"); if (cp && cart.coupon && document.activeElement !== cp) cp.value = cart.coupon.code;
    var notes = $("[data-co-notices]");
    if (notes) { notes.innerHTML = (cart.notices || []).map(function (m) { return "<p>" + esc(m) + "</p>"; }).join(""); notes.hidden = !(cart.notices || []).length; }
    var note = $("[data-co-note]");
    if (note && onCheckout) note.textContent = ship.label ? ship.label + (ship.time ? ": arrives in " + ship.time + "." : ".") : "Select your district to see the delivery charge.";
  }
  C.onChange(paint);
  paint(C.get());

  document.addEventListener("change", function (e) {
    if (e.target.name === "zone") C.zone(e.target.value);
  });
  document.addEventListener("click", function (e) {
    if (e.target.closest("#applyCoupon")) {
      var code = $("#coupon").value.trim(), msg = $("#couponMsg");
      if (!code) return;
      C.coupon(code).then(function (res) { if (msg) msg.textContent = res.ok === false ? res.message : "Coupon applied."; });
    }
    var go = e.target.closest("[data-co-go]");
    if (go && go.classList.contains("is-off")) e.preventDefault();
  });

  /* checkout: district / area combos */
  if (!onCheckout) return;
  var geo = window.BD_GEO || [], district = null;
  var ALIAS = { "jhalokati": "jhalokathi", "khagrachari": "khagrachhari" };
  var key = function (s) { s = String(s || "").trim().toLowerCase(); return ALIAS[s] || s; };
  var districts = CFG.districts || [];
  function geoOf(name) { return geo.filter(function (d) { return key(d[0]) === key(name); })[0] || null; }
  function canonical(name) { return districts.filter(function (d) { return key(d) === key(name); })[0] || name; }

  function combo(input, list, items, onPick) {
    var shown = [], cur = 0, value = null;
    function close() { list.hidden = true; input.setAttribute("aria-expanded", "false"); input.removeAttribute("aria-activedescendant"); }
    function mark(i) {
      cur = i;
      Array.prototype.forEach.call(list.children, function (li, n) { li.setAttribute("aria-selected", n === i); });
      var li = list.children[i];
      if (li && shown.length) { input.setAttribute("aria-activedescendant", li.id); li.scrollIntoView({ block: "nearest" }); }
    }
    function openList(q) {
      if (input.disabled) return;
      q = q.trim().toLowerCase();
      var all = items();
      shown = all.filter(function (x) { return x.v.toLowerCase().indexOf(q) === 0; }).concat(all.filter(function (x) { return x.v.toLowerCase().indexOf(q) > 0; }));
      list.textContent = "";
      shown.forEach(function (x, n) {
        var li = document.createElement("li"), s = document.createElement("small");
        li.id = list.id + "-" + n; li.setAttribute("role", "option"); li.textContent = x.v;
        s.textContent = x.note || ""; li.appendChild(s);
        li.addEventListener("mousedown", function (e) { e.preventDefault(); pick(n); });
        list.appendChild(li);
      });
      if (!shown.length) list.innerHTML = '<li class="combo__none">No match found</li>';
      list.hidden = false; input.setAttribute("aria-expanded", "true"); mark(0);
    }
    function setValue(v) { var changed = v !== value; value = v; if (changed) onPick(v); }
    function pick(n) { if (!shown[n]) return; input.value = shown[n].v; setValue(shown[n].v); close(); }
    input.addEventListener("focus", function () { openList(""); });
    input.addEventListener("click", function () { if (list.hidden) openList(""); });
    input.addEventListener("input", function () {
      var typed = input.value.trim().toLowerCase();
      var hit = items().filter(function (x) { return x.v.toLowerCase() === typed; })[0];
      setValue(hit ? hit.v : null); openList(input.value);
    });
    input.addEventListener("blur", function () { close(); });
    input.addEventListener("keydown", function (e) {
      if (list.hidden) { if (e.key === "ArrowDown") { e.preventDefault(); openList(""); } return; }
      if (e.key === "ArrowDown") { e.preventDefault(); mark(Math.min(cur + 1, shown.length - 1)); }
      else if (e.key === "ArrowUp") { e.preventDefault(); mark(Math.max(cur - 1, 0)); }
      else if (e.key === "Enter") { e.preventDefault(); pick(cur); }
      else if (e.key === "Escape") close();
    });
    return { reset: function () { value = null; input.value = ""; }, set: function (v) { value = v; input.value = v; } };
  }

  var dIn = $("#district"), aIn = $("#area"), areaCombo;
  function zoneFor(name) { return (CFG.zoneOf || {})[canonical(name)] || null; }
  function chooseDistrict(name) {
    district = geoOf(name);
    areaCombo.reset();
    aIn.disabled = !district;
    aIn.placeholder = district ? "Search or select area" : "Select district first";
    if (district) {
      dIn.value = canonical(district[0]);
      var z = zoneFor(district[0]);
      if (z) C.zone(z);
    }
  }
  var dCombo = combo(dIn, $("#districtList"),
    function () { return geo.filter(function (d) { return !districts.length || districts.some(function (x) { return key(x) === key(d[0]); }); }).map(function (d) { return { v: canonical(d[0]), note: d[1] }; }); },
    chooseDistrict);
  areaCombo = combo(aIn, $("#areaList"), function () { return district ? district[2].map(function (a) { return { v: a }; }) : []; }, function () {});
  if (dIn.value && geoOf(dIn.value)) {
    var keepArea = aIn.value;
    district = geoOf(dIn.value); dCombo.set(canonical(district[0])); aIn.disabled = false; areaCombo.set(keepArea);
  } else { aIn.disabled = !dIn.value; }

  var saved = $("[data-saved]");
  if (saved) saved.addEventListener("change", function () {
    var o = saved.options[saved.selectedIndex]; if (!o || !o.value) return;
    $("#name").value = o.dataset.name || ""; $("#phone").value = o.dataset.phone || ""; $("#address").value = o.dataset.address || "";
    if (geoOf(o.dataset.district)) { dIn.value = canonical(o.dataset.district); dCombo.set(dIn.value); chooseDistrict(dIn.value); aIn.disabled = false; areaCombo.set(o.dataset.area || ""); }
  });

  $("#coForm").addEventListener("submit", function (e) {
    var bad = !geoOf(dIn.value) && !!geo.length;
    if (bad) { e.preventDefault(); dIn.focus(); C.toast("Please choose your district from the list", true); }
  });
})();
