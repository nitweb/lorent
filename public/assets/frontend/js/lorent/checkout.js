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
    setText('[data-co="fee"]', !n ? "—" : ship.free ? "Free" : onCart ? "At checkout" : money(ship.fee));
    setText('[data-co="zone"]', ship.label ? "(" + ship.label + ")" : "");
    /* the delivery area is picked at checkout, so the cart total leaves delivery out */
    setText('[data-co="total"]', money(onCart ? cart.total - (ship.fee || 0) : cart.total));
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
    if (note && onCheckout) note.textContent = ship.label ? ship.label + (ship.time ? ": arrives in " + ship.time + "." : ".") : "Select your delivery area to see the charge.";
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

  /* checkout: saved addresses */
  if (!onCheckout) return;
  var saved = $("[data-saved]");
  if (saved) saved.addEventListener("change", function () {
    var o = saved.options[saved.selectedIndex]; if (!o || !o.value) return;
    $("#name").value = o.dataset.name || ""; $("#phone").value = o.dataset.phone || ""; $("#address").value = o.dataset.address || "";
    if (o.dataset.zone) C.zone(o.dataset.zone);
  });
})();
