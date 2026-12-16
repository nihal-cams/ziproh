/* ZIPROH – site behaviour: header, dropdowns, reveal-on-scroll, testimonial slider, insights filter, case summaries */
(function () {
  "use strict";
  var $ = function (s, c) { return (c || document).querySelector(s); };
  var $$ = function (s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); };
  var desktop = function () { return window.matchMedia("(min-width: 992px)").matches; };
  /* header switches from hamburger to full nav at 1200px (Bootstrap navbar-expand-xl) */
  var navDesktop = function () { return window.matchMedia("(min-width: 1200px)").matches; };

  /* header shadow on scroll */
  var header = $(".site-header");
  if (header) {
    var onScroll = function () { header.classList.toggle("is-scrolled", window.scrollY > 8); };
    onScroll(); window.addEventListener("scroll", onScroll, { passive: true });
  }

  /* dropdowns: hover on desktop, tap / keyboard everywhere */
  var subs = $$(".main-nav .has-sub");
  function setOpen(li, open) {
    if (!open) li._pinned = false;
    li.classList.toggle("show", open);
    var menu = $(".dropdown-menu", li), btn = $(".nav-caret", li);
    if (menu) menu.classList.toggle("show", open);
    if (btn) btn.setAttribute("aria-expanded", open ? "true" : "false");
    var link = $(".nav-link", li); if (link) link.setAttribute("aria-expanded", open ? "true" : "false");
  }
  function closeAll(except) { subs.forEach(function (li) { if (li !== except) setOpen(li, false); }); }
  subs.forEach(function (li) {
    var btn = $(".nav-caret", li), link = $(".nav-link", li), timer;
    /* parent item never navigates: clicking the label or the caret opens its dropdown.
       Desktop: hover already opens it, so a click keeps it open. Tablet/mobile: click toggles. */
    function toggle(e) {
      e.preventDefault(); e.stopPropagation();
      var willOpen = navDesktop() ? true : !li.classList.contains("show");
      clearTimeout(timer); closeAll(li); setOpen(li, willOpen);
      li._pinned = willOpen; /* opened by click: stays open until another click, Escape or another menu */
    }
    btn.addEventListener("click", toggle);
    if (link) {
      link.setAttribute("aria-haspopup", "true"); link.setAttribute("aria-expanded", "false");
      link.addEventListener("click", toggle);
    }
    li.addEventListener("mouseenter", function () { if (navDesktop()) { clearTimeout(timer); closeAll(li); setOpen(li, true); } });
    li.addEventListener("mouseleave", function () { if (navDesktop() && !li._pinned) { timer = setTimeout(function () { setOpen(li, false); }, 120); } });
    li.addEventListener("focusout", function (e) { if (!li.contains(e.relatedTarget)) setOpen(li, false); });
  });
  document.addEventListener("click", function (e) { if (!e.target.closest(".has-sub")) closeAll(); });
  document.addEventListener("keydown", function (e) { if (e.key === "Escape") closeAll(); });

  /* reveal on scroll */
  var rev = $$(".reveal");
  if ("IntersectionObserver" in window && rev.length) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) { if (en.isIntersecting) { en.target.classList.add("in"); io.unobserve(en.target); } });
    }, { threshold: 0.12, rootMargin: "0px 0px -40px 0px" });
    rev.forEach(function (el) { io.observe(el); });
  } else { rev.forEach(function (el) { el.classList.add("in"); }); }

  /* testimonial slider – cross-fade, arrows, swipe, auto-play (pauses on hover/focus/hidden tab) */
  var testi = $(".testi");
  if (testi) {
    var slides = [], idx = 0, timer = null;
    var delay = parseInt(testi.getAttribute("data-testi-autoplay"), 10) || 0;
    var reduce = window.matchMedia && matchMedia("(prefers-reduced-motion: reduce)").matches;
    var show = function (n) {
      slides = $$(".testi__slide", testi);
      idx = (n + slides.length) % slides.length;
      slides.forEach(function (s, i) {
        s.classList.toggle("is-active", i === idx);
        s.setAttribute("aria-hidden", i === idx ? "false" : "true");
      });
      $$(".testi__tile", testi).forEach(function (t, i) { t.classList.toggle("is-active", i === idx); });
      var dots = $(".testi__dots", testi);
      if (dots) {
        if (dots.children.length !== slides.length) {
          dots.innerHTML = "";
          if (slides.length > 1) slides.forEach(function (_, i) {
            var d = document.createElement("button");
            d.type = "button"; d.setAttribute("aria-label", "Show testimonial " + (i + 1));
            d.addEventListener("click", function () { show(i); play(); });
            dots.appendChild(d);
          });
        }
        Array.prototype.forEach.call(dots.children, function (d, i) { d.classList.toggle("is-active", i === idx); });
      }
    };
    var stop = function () { if (timer) { clearInterval(timer); timer = null; } };
    var play = function () {
      stop();
      if (delay && !reduce && $$(".testi__slide", testi).length > 1 && !document.hidden) timer = setInterval(function () { show(idx + 1); }, delay);
    };
    $$("[data-testi]", testi).forEach(function (b) {
      b.addEventListener("click", function () { show(idx + (b.dataset.testi === "next" ? 1 : -1)); play(); });
    });
    testi.addEventListener("mouseenter", stop);
    testi.addEventListener("mouseleave", play);
    testi.addEventListener("focusin", function (e) { if (e.target.matches && e.target.matches(":focus-visible")) stop(); });
    testi.addEventListener("focusout", play);
    document.addEventListener("visibilitychange", function () { document.hidden ? stop() : play(); });
    var x0 = null;
    testi.addEventListener("touchstart", function (e) { x0 = e.touches[0].clientX; }, { passive: true });
    testi.addEventListener("touchend", function (e) {
      if (x0 === null) return;
      var dx = e.changedTouches[0].clientX - x0; x0 = null;
      if (Math.abs(dx) > 50) { show(idx + (dx < 0 ? 1 : -1)); play(); }
    });
    testi.addEventListener("keydown", function (e) {
      if (e.key === "ArrowRight") { show(idx + 1); play(); } else if (e.key === "ArrowLeft") { show(idx - 1); play(); }
    });
    show(0); play();
  }

  /* insights filter */
  var chips = $$("[data-filter]");
  if (chips.length) {
    var cards = $$("[data-cat]"), empty = $(".insight-empty");
    var apply = function (f) {
      var n = 0;
      cards.forEach(function (c) {
        var ok = f === "all" || c.dataset.cat === f;
        c.hidden = !ok; if (ok) { n++; c.classList.add("in"); }
      });
      if (empty) empty.classList.toggle("show", n === 0);
    };
    chips.forEach(function (ch) {
      ch.addEventListener("click", function () {
        chips.forEach(function (x) { x.classList.toggle("is-active", x === ch); x.setAttribute("aria-pressed", x === ch ? "true" : "false"); });
        apply(ch.dataset.filter);
      });
    });
  }

  /* case-study summaries: open the card named in the URL hash */
  function openCaseFromHash() {
    var h = location.hash; if (!h || h.indexOf("#case-") !== 0) return;
    var col = document.getElementById(h.slice(1)); if (!col) return;
    var panel = $(".collapse", col);
    if (panel && window.bootstrap) { window.bootstrap.Collapse.getOrCreateInstance(panel, { toggle: false }).show(); }
    setTimeout(function () { col.scrollIntoView({ behavior: "smooth", block: "center" }); }, 150);
  }

  /* keep the toggle button state in sync with Bootstrap collapse */
  $$(".case-toggle").forEach(function (btn) {
    var label = $("span", btn), target = $(btn.getAttribute("data-bs-target"));
    if (!target) return;
    target.addEventListener("show.bs.collapse", function () { if (label) label.textContent = btn.dataset.collapseLabel || "Collapse Summary"; });
    target.addEventListener("hide.bs.collapse", function () { if (label) label.textContent = btn.dataset.expandLabel || "Expand Summary"; });
  });
  openCaseFromHash(); window.addEventListener("hashchange", openCaseFromHash);

  /* home hero carousel */
  (function () {
    var root = $("#heroCarousel"); if (!root) return;
    var track = $(".hero-track", root), slides = $$(".hero-slide", root);
    var prevBtn = $(".hero-prev", root), nextBtn = $(".hero-next", root), ctrlWrap = $(".hero-controls-wrap", root), dotsBox = $(".hero-dots", root);
    if (!slides.length) return;
    var n = slides.length, cur = 0, timer = null, DELAY = 6500;
    var multi = n > 1;
    /* navigation (arrows + dots) only exists when there is more than one banner */
    root.classList.toggle("is-single", !multi);
    [prevBtn, nextBtn, ctrlWrap].forEach(function (el) { if (el) el.hidden = !multi; });
    if (dotsBox && multi && $$(".hero-dot", dotsBox).length !== n) {
      dotsBox.innerHTML = "";
      slides.forEach(function (_, k) {
        var d = document.createElement("button");
        d.type = "button"; d.className = "hero-dot"; d.setAttribute("role", "tab");
        d.setAttribute("aria-label", "Slide " + (k + 1));
        dotsBox.appendChild(d);
      });
    }
    var dots = $$(".hero-dot", root);
    var reduce = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    function show(i) {
      cur = (i + n) % n;
      slides.forEach(function (s, k) {
        var on = k === cur;
        s.classList.toggle("is-active", on);
        s.setAttribute("aria-hidden", on ? "false" : "true");
        $$("a", s).forEach(function (a) { a.tabIndex = on ? 0 : -1; });
      });
      fit();
      dots.forEach(function (d, k) { d.classList.toggle("is-active", k === cur); d.setAttribute("aria-selected", k === cur ? "true" : "false"); });
    }
    function fit() {
      var stacked = !desktop();
      track.style.alignItems = stacked ? "start" : "";
      track.style.height = stacked ? slides[cur].offsetHeight + "px" : "";
    }
    window.addEventListener("resize", fit);
    window.addEventListener("load", fit);
    function stop() { clearInterval(timer); timer = null; }
    function start() { stop(); if (!reduce && n > 1 && !document.hidden) timer = setInterval(function () { show(cur + 1); }, DELAY); }
    if (prevBtn) prevBtn.addEventListener("click", function () { show(cur - 1); start(); });
    if (nextBtn) nextBtn.addEventListener("click", function () { show(cur + 1); start(); });
    dots.forEach(function (d, k) { d.addEventListener("click", function () { show(k); start(); }); });
    if (multi) {
      root.addEventListener("mouseenter", stop);
      root.addEventListener("mouseleave", start);
      root.addEventListener("focusin", stop);
      root.addEventListener("focusout", start);
      root.addEventListener("keydown", function (e) {
        if (e.key === "ArrowLeft") { show(cur - 1); start(); } else if (e.key === "ArrowRight") { show(cur + 1); start(); }
      });
      var sx = null, sy = null;
      root.addEventListener("touchstart", function (e) { sx = e.touches[0].clientX; sy = e.touches[0].clientY; stop(); }, { passive: true });
      root.addEventListener("touchend", function (e) {
        if (sx !== null) {
          var dx = e.changedTouches[0].clientX - sx, dy = e.changedTouches[0].clientY - sy;
          if (Math.abs(dx) > 45 && Math.abs(dx) > Math.abs(dy)) show(cur + (dx < 0 ? 1 : -1));
        }
        sx = null; start();
      }, { passive: true });
      document.addEventListener("visibilitychange", function () { document.hidden ? stop() : start(); });
    }
    show(0); start();
  })();

  /* academy courses: card -> PDF popup (click, close button, backdrop, Esc; focus kept inside) */
  (function () {
    var modal = $("#pdfModal"); if (!modal) return;
    var frame = $(".pdf-modal__frame", modal), title = $(".pdf-modal__title", modal), openLink = $(".pdf-modal__open", modal);
    var fallback = $(".pdf-modal__fallback", modal), fallbackLink = $("a", fallback), closeBtn = $(".pdf-modal__close", modal);
    var cards = $$(".course-card"), lastFocus = null;
    /* browsers without a built-in PDF viewer (e.g. Chrome on Android) get an open/download button instead of a blank frame */
    var inline = navigator.pdfViewerEnabled !== false;
    function open(card) {
      var url = card.getAttribute("data-pdf"), name = card.getAttribute("data-pdf-title");
      lastFocus = card;
      title.textContent = name;
      modal.setAttribute("aria-label", name + " details");
      frame.title = name + " (PDF)";
      openLink.href = fallbackLink.href = url;
      fallback.hidden = inline;
      frame.hidden = !inline;
      if (inline) frame.src = url + "#view=FitH";
      modal.hidden = false;
      document.body.classList.add("pdf-open");
      closeBtn.focus();
    }
    function close() {
      if (modal.hidden) return;
      modal.hidden = true;
      document.body.classList.remove("pdf-open");
      frame.src = "about:blank";
      if (lastFocus) lastFocus.focus();
    }
    cards.forEach(function (c) { c.addEventListener("click", function () { open(c); }); });
    closeBtn.addEventListener("click", close);
    modal.addEventListener("click", function (e) { if (!e.target.closest(".pdf-modal__box")) close(); });
    document.addEventListener("keydown", function (e) {
      if (modal.hidden) return;
      if (e.key === "Escape") close();
    });
    document.addEventListener("focusin", function (e) {
      if (!modal.hidden && !modal.contains(e.target)) closeBtn.focus();
    });
  })();
})();
