document.addEventListener('DOMContentLoaded', function () {
    const text = document.getElementById('secondary_button_text');
    const destination = document.getElementById('secondary_button_url');
    if (!text || !destination) return;

    function updateRequiredFields() {
        text.required = destination.value.trim() !== '';
        destination.required = text.value.trim() !== '';
        [text, destination].forEach(function (input) {
            input.closest('.col-md-6').querySelector('[data-secondary-required]').hidden = !input.required;
        });
    }

    text.addEventListener('input', updateRequiredFields);
    destination.addEventListener('input', updateRequiredFields);
    updateRequiredFields();
});
