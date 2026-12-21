/* Careers listing to application flow. */
(function () {
  "use strict";

  var applicationForm = document.querySelector('[data-ziproh-form="career-application"]');
  var path = window.location.pathname.toLowerCase();

  if (path.endsWith("/careers")) {
    try { window.sessionStorage.setItem("ziproh-careers-visited", "1"); } catch (e) { /* storage may be unavailable */ }
  }

  if (!applicationForm) return;

  var role = new URLSearchParams(window.location.search).get("role");
  var area = document.getElementById("area");
  var match = role && area ? Array.prototype.find.call(area.options, function (option) {
    var text = option.text.trim().toLowerCase();
    var slug = text.replace(/[^a-z0-9]+/g, "-").replace(/^-|-$/g, "");
    return text === role.trim().toLowerCase() || slug === role.trim().toLowerCase();
  }) : null;

  var hasVisitedListing = false;
  try { hasVisitedListing = window.sessionStorage.getItem("ziproh-careers-visited") === "1"; } catch (e) { /* storage may be unavailable */ }
  if (!hasVisitedListing && !match) {
    window.location.replace(applicationForm.dataset.listingUrl);
    return;
  }

  if (match && !area.value) {
    area.value = match.value || match.text;
  }
})();
