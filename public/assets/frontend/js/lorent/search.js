/* LORENT — search overlay (live suggestions from the Laravel endpoint) and password eye toggles. */
(function () {
  "use strict";
  var CFG = window.LORENT || {};
  var box = document.getElementById("search"), inp = document.getElementById("searchInput");
  function esc(s) { return String(s == null ? "" : s).replace(/[&<>"]/g, function (c) { return { "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;" }[c]; }); }

  if (box && inp && CFG.suggest) {
    var out = document.createElement("div"); out.className = "sres"; out.setAttribute("aria-live", "polite");
    box.querySelector("form").after(out);
    var t, n = 0;
    var run = function () {
      var q = inp.value.trim(), id = ++n;
      box.classList.toggle("has-q", !!q);
      if (q.length < 2) { out.innerHTML = ""; return; }
      out.innerHTML = "<p>Searching…</p>";
      fetch(CFG.suggest + "?q=" + encodeURIComponent(q), { headers: { "Accept": "application/json" }, credentials: "same-origin" })
        .then(function (r) { return r.json(); })
        .then(function (d) {
          if (id !== n) return;
          var list = d.products || [];
          out.innerHTML = list.length
            ? list.map(function (p) {
                return '<a href="' + esc(p.url) + '"><img src="' + esc(p.image) + '" alt=""><span><b>' + esc(p.name) + "</b><strong>" + esc(p.price) + "</strong><small>" + esc(p.category || "") + "</small></span></a>";
              }).join("") + '<a class="all" href="' + esc(CFG.searchPage) + "?q=" + encodeURIComponent(q) + '">See all ' + (d.total || list.length) + ((d.total || list.length) > 1 ? " results" : " result") + " for “" + esc(q) + "”</a>"
            : "<p>No products found for “" + esc(q) + "”.</p>";
        })
        .catch(function () { if (id === n) out.innerHTML = "<p>Search is unavailable right now.</p>"; });
    };
    inp.addEventListener("input", function () { clearTimeout(t); t = setTimeout(run, 250); });
    var place = function () { var h = document.querySelector("header:not(.ph)"); box.style.top = Math.max(8, h ? h.getBoundingClientRect().bottom + 8 : 8) + "px"; };
    document.querySelectorAll("[data-open-search]").forEach(function (b) { b.addEventListener("click", place); });
    document.addEventListener("click", function (e) { if (!e.target.closest("#search,[data-open-search]")) box.classList.remove("is-open"); });
  }

  document.querySelectorAll("[data-eye]").forEach(function (b) {
    b.addEventListener("click", function () { var i = document.getElementById(b.dataset.eye); if (i) i.type = i.type === "password" ? "text" : "password"; });
  });
})();
