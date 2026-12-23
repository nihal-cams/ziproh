/* ZIPROH – form validation and submission. Forms opt in with data-ziproh-form. */
(function () {
  "use strict";
  var emailRe = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
  var phoneRe = /^[+()\d][\d\s().+-]{6,}$/;
  var OK_EXT = /\.(pdf|doc|docx)$/i;
  var loadingLabels = {
    contact: 'Sending enquiry...',
    'career-application': 'Submitting application...',
    associate: 'Submitting application...'
  };
  var successTitles = {
    contact: 'Your enquiry has been received',
    community: 'Your community request has been received',
    partner: 'Your partnership enquiry has been received',
    'career-application': 'Your application has been received',
    associate: 'Your associate application has been received'
  };
  var modalElement = document.getElementById('submissionSuccessModal');
  var successModal = modalElement && window.bootstrap ? bootstrap.Modal.getOrCreateInstance(modalElement) : null;
  var returnFocus = null;
  if (successModal) {
    modalElement.addEventListener('keydown', function (event) {
      if (event.key !== 'Tab') return;
      var buttons = Array.from(modalElement.querySelectorAll('button:not(:disabled)'));
      var index = buttons.indexOf(document.activeElement);
      event.preventDefault();
      buttons[(index + (event.shiftKey ? -1 : 1) + buttons.length) % buttons.length].focus();
    });
    modalElement.addEventListener('shown.bs.modal', function () { modalElement.querySelector('[data-success-close]').focus(); });
    modalElement.addEventListener('hidden.bs.modal', function () { if (returnFocus && returnFocus.isConnected) returnFocus.focus(); });
  }
  function confirmed(form, message) {
    if (!successModal) { status(form, 'ok', message); return; }
    form.querySelectorAll('.form-status').forEach(function (el) { el.classList.remove('show'); el.textContent = ''; });
    document.getElementById('submissionSuccessTitle').textContent = successTitles[form.dataset.ziprohForm] || 'Your submission has been received';
    document.getElementById('submissionSuccessMessage').textContent = message;
    returnFocus = form.querySelector('[type=submit]');
    successModal.show();
  }

  function msg(el, text) {
    var fb = el.parentNode.querySelector(".invalid-feedback");
    if (!fb) { fb = document.createElement("div"); fb.className = "invalid-feedback"; el.parentNode.appendChild(fb); }
    fb.textContent = text;
  }
  function check(el) {
    var v = (el.value || "").trim(), t = el.type, err = "";
    if (t === "checkbox") { if (el.required && !el.checked) err = "Please tick this box to continue."; }
    else if (t === "file") {
      var files = el.files || [];
      var maxMB = Number(el.dataset.maxMb) || 5;
      var maxFiles = Number(el.dataset.maxFiles);
      var allowImages = ['career-application', 'become-associate', 'associate'].includes(el.form.dataset.ziprohForm);
      if (el.required && !files.length) err = "Please upload your CV.";
      else if (maxFiles && files.length > maxFiles) err = "Please select up to " + maxFiles + " documents.";
      for (var i = 0; i < files.length && !err; i++) {
        if (!OK_EXT.test(files[i].name) && !(allowImages && /\.(jpg|jpeg|png|webp)$/i.test(files[i].name))) {
          err = allowImages ? "Accepted formats: PDF, DOC, DOCX, JPG, JPEG, PNG, WebP." : "Accepted formats: PDF, DOC, DOCX.";
        }
        else if (files[i].size > maxMB * 1024 * 1024) err = "File is larger than " + maxMB + " MB.";
      }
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
    var btn = form.querySelector('[type="submit"]');
    var flashed = form.querySelector('[data-submission-receipt]');
    if (flashed && flashed.dataset.notificationStatus === 'sent') confirmed(form, flashed.textContent);
    form.setAttribute("novalidate", "");
    form.addEventListener("input", function (e) { if (e.target.classList.contains("is-invalid")) check(e.target); });
    form.addEventListener("change", function (e) {
      if (e.target.type === "radio") checkGroup(form, e.target.name);
      else if (e.target.type === "file" || e.target.type === "checkbox" || e.target.tagName === "SELECT") check(e.target);
    });
    form.addEventListener("submit", function (e) {
      e.preventDefault();
      if (btn.disabled) return;
      var ok = true, first = null;
      form.querySelectorAll("input:not([type=radio]), select, textarea").forEach(function (el) {
        if (!check(el)) { ok = false; first = first || el; }
      });
      var done = {};
      form.querySelectorAll('input[type="radio"]').forEach(function (r) {
        if (!done[r.name]) { done[r.name] = 1; if (!checkGroup(form, r.name)) { ok = false; first = first || r; } }
      });
      if (!ok) { status(form, "err", "Please correct the highlighted fields and try again."); if (first) first.focus(); return; }

      btn.disabled = true;
      btn.setAttribute('aria-busy', 'true');
      var originalLabel = btn.getAttribute('aria-label');
      var loading = document.createElement('span');
      loading.className = 'submission-loading';
      loading.textContent = loadingLabels[form.dataset.ziprohForm] || 'Submitting...';
      loading.setAttribute('aria-hidden', 'true');
      btn.setAttribute('aria-label', loading.textContent);
      btn.appendChild(loading);
      Promise.resolve().then(function () {
        return fetch(form.action, { method: "POST", body: new FormData(form), headers: { Accept: "application/json" } });
      })
        .then(async function (response) {
          if (response.status === 422) {
            var errors = (await response.json()).errors || {};
            var firstInvalid = null;
            Object.keys(errors).forEach(function (key) {
              var field = form.elements.namedItem(key) || (key.startsWith("supporting_documents") && form.elements.namedItem("supporting_documents[]"));
              if (field && !field.classList) field = field[0];
              if (field && field.type !== 'hidden') {
                field.classList.add('is-invalid');
                msg(field, errors[key][0]);
                firstInvalid = firstInvalid || field;
              }
            });
            if (firstInvalid) firstInvalid.focus();
            throw new Error(Object.values(errors)[0]?.[0] || "Please check the highlighted fields.");
          }
          if (!response.ok) throw new Error(response.status === 413 ? "The request is too large. Please reduce the attachment sizes." :
            response.status === 429 ? "Please wait a minute before trying again." :
            response.status === 419 ? "Your session expired. Refresh the page and try again." :
            "We could not confirm receipt. Please try again.");
          return response.json();
        })
        .then(function (receipt) {
          if (!receipt || typeof receipt.reference !== 'string' || typeof receipt.message !== 'string'
              || typeof receipt.submission_key !== 'string' || typeof receipt.submission_signature !== 'string') {
            throw new Error('We could not confirm receipt. Please try again.');
          }
          form.reset();
          form.elements.submission_key.defaultValue = receipt.submission_key;
          form.elements.submission_signature.defaultValue = receipt.submission_signature;
          if (receipt.notification_status === 'sent') confirmed(form, receipt.message);
          else status(form, 'ok', receipt.message);
        })
        .catch(function (error) { status(form, "err", error.message); })
        .finally(function () {
          loading.remove();
          btn.removeAttribute('aria-busy');
          if (originalLabel === null) btn.removeAttribute('aria-label');
          else btn.setAttribute('aria-label', originalLabel);
          btn.disabled = false;
        });
    });
  });
  /* Accept stable service keys and existing option-text enquiry links. */
  var helpWith = document.getElementById("help_with");
  var enquiry = null;
  try { enquiry = new URLSearchParams(window.location.search).get("enquiry"); } catch (e) { /* ignore */ }
  if (helpWith && enquiry && !helpWith.value) {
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
