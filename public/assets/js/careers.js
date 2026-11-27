/* Careers listing to application flow. */
(function () {
  "use strict";

  var applicationForm = document.querySelector('[data-ziproh-form="join-us"]');
  var path = window.location.pathname.toLowerCase();

  if (path.endsWith("/careers.html") || path.endsWith("/join-us.html")) {
    try { window.sessionStorage.setItem("ziproh-careers-visited", "1"); } catch (e) { /* storage may be unavailable */ }
  }

  if (!applicationForm) return;

  var hasVisitedListing = false;
  try { hasVisitedListing = window.sessionStorage.getItem("ziproh-careers-visited") === "1"; } catch (e) { /* storage may be unavailable */ }
  if (!hasVisitedListing) {
    window.location.replace("careers.html");
    return;
  }

  var role = new URLSearchParams(window.location.search).get("role");
  var area = document.getElementById("area");
  if (role && area) {
    var match = Array.prototype.find.call(area.options, function (option) {
      return option.text.trim().toLowerCase() === role.trim().toLowerCase();
    });
    if (match) area.value = match.value || match.text;
  }
})();
