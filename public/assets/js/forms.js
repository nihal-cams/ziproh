/* ZIPROH – form validation and submission. Forms opt in with data-ziproh-form. */
(function () {
  "use strict";
  var cfg = window.ZIPROH_CONFIG || {};
  var emailRe = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
  var phoneRe = /^[+()\d][\d\s().+-]{6,}$/;
  var MAX = 5 * 1024 * 1024, OK_EXT = /\.(pdf|doc|docx)$/i;

  function msg(el, text) {
    var fb = el.parentNode.querySelector(".invalid-feedback");
    if (!fb) { fb = document.createElement("div"); fb.className = "invalid-feedback"; el.parentNode.appendChild(fb); }
    fb.textContent = text;
  }
  function check(el) {
    var v = (el.value || "").trim(), t = el.type, err = "";
    if (t === "checkbox") { if (el.required && !el.checked) err = "Please tick this box to continue."; }
    else if (t === "file") {
      var f = el.files && el.files[0];
      if (el.required && !f) err = "Please upload your CV.";
      else if (f && !OK_EXT.test(f.name)) err = "Accepted formats: PDF, DOC, DOCX.";
      else if (f && f.size > MAX) err = "File is larger than 5MB.";
    }
    else if (el.required && !v) err = "This field is required.";
    else if (v && t === "email" && !emailRe.test(v)) err = "Enter a valid email address.";
    else if (v && t === "tel" && !phoneRe.test(v)) err = "Enter a valid telephone number.";
    else if (v && t === "url" && !/^https?:\/\/\S+\.\S+/.test(v)) err = "Enter a full link starting with https://";
    el.classList.toggle("is-invalid", !!err);
    if (err) msg(el, err);
    return !err;
  }
  function checkGroup(form, name) {
    var group = form.querySelectorAll('input[type="radio"][name="' + name + '"]');
    if (!group.length || !group[0].required) return true;
    var ok = Array.prototype.some.call(group, function (r) { return r.checked; });
    var box = form.querySelector('[data-group="' + name + '"]');
    if (box) box.classList.toggle("show", !ok);
    return ok;
  }
  function status(form, kind, text) {
    var s = form.querySelector(".form-status"); if (!s) return;
    s.className = "form-status show " + kind; s.textContent = text; s.setAttribute("role", "status");
    s.scrollIntoView({ behavior: "smooth", block: "nearest" });
  }

  document.querySelectorAll("form[data-ziproh-form]").forEach(function (form) {
    form.setAttribute("novalidate", "");
    form.addEventListener("input", function (e) { if (e.target.classList.contains("is-invalid")) check(e.target); });
    form.addEventListener("change", function (e) {
      if (e.target.type === "radio") checkGroup(form, e.target.name);
      else if (e.target.type === "file" || e.target.type === "checkbox" || e.target.tagName === "SELECT") check(e.target);
    });
    form.addEventListener("submit", function (e) {
      e.preventDefault();
      var ok = true, first = null;
      form.querySelectorAll("input:not([type=radio]), select, textarea").forEach(function (el) {
        if (!check(el)) { ok = false; first = first || el; }
      });
      var done = {};
      form.querySelectorAll('input[type="radio"]').forEach(function (r) {
        if (!done[r.name]) { done[r.name] = 1; if (!checkGroup(form, r.name)) { ok = false; first = first || r; } }
      });
      if (!ok) { status(form, "err", "Please correct the highlighted fields and try again."); if (first) first.focus(); return; }

      var kind = form.dataset.ziprohForm, btn = form.querySelector("[type=submit]");
      var data = new FormData(form); data.append("_form", kind);

      var success = form.dataset.success || "Thank you. Your message has been received and the right ZIPROH team will be in touch.";
      var finish = function () { status(form, "ok", success); form.reset(); };
      if (!cfg.formEndpoint) { finish(); return; }
      if (btn) btn.disabled = true;
      fetch(cfg.formEndpoint, { method: "POST", body: data, headers: { Accept: "application/json" } })
        .then(function (r) { if (!r.ok) throw new Error(r.status); finish(); })
        .catch(function () { status(form, "err", "Sorry, we could not send your message. Please email " + (cfg.adminEmail || "admin@ziproh.com") + " instead."); })
        .then(function () { if (btn) btn.disabled = false; });
    });
  });
  /* Accept stable service keys and existing option-text enquiry links. */
  var helpWith = document.getElementById("help_with");
  var enquiry = null;
  try { enquiry = new URLSearchParams(window.location.search).get("enquiry"); } catch (e) { /* ignore */ }
  if (helpWith && enquiry) {
    var want = enquiry.trim().toLowerCase();
    Array.prototype.some.call(helpWith.options, function (o) {
      if (o.value !== "" && ((o.getAttribute("data-enquiry-key") || "").toLowerCase() === want || o.text.trim().toLowerCase() === want)) {
        helpWith.value = o.value || o.text;
        return true;
      }
      return false;
    });
  }
})();
