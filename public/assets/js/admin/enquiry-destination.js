(function () {
  'use strict';

  document.querySelectorAll('[data-enquiry-destination]').forEach(function (field) {
    var choice = field.querySelector('[data-enquiry-choice]');
    var custom = field.querySelector('[data-enquiry-custom]');
    var input = field.querySelector('[data-enquiry-custom-input]');

    function update() {
      var isOther = choice.value === 'other';
      custom.hidden = !isOther;
      input.disabled = !isOther;
      input.required = isOther;
    }

    choice.addEventListener('change', update);
    update();
  });
})();
