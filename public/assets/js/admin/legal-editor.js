$(function () {
    $('[data-legal-editor]').each(function () {
        const field = $(this);
        const form = this.form;
        const label = field.data('editor-label') || 'Policy Content';
        field.summernote({
            height: 420,
            dialogsInBody: true,
            styleTags: ['p', 'h2', 'h3', 'h4', 'h5', 'h6'],
            toolbar: [
                ['style', ['style']],
                ['font', ['bold', 'italic', 'underline', 'clear']],
                ['para', ['ul', 'ol']],
                ['insert', ['link', 'table']],
                ['history', ['undo', 'redo']],
                ['view', ['fullscreen']]
            ],
            callbacks: {
                onInit: function () {
                    const editable = field.next('.note-editor').find('.note-editable');
                    editable.attr({
                        'aria-label': label,
                        'aria-required': 'true',
                        'aria-describedby': field.attr('aria-describedby')
                    });
                    if (field.hasClass('is-invalid')) {
                        editable.attr('aria-invalid', 'true');
                    }
                    // Summernote hides the textarea; validate the visible editor instead.
                    field.prop('required', false);
                }
            }
        });

        form.addEventListener('submit', function (event) {
            field.val(field.summernote('code'));
            if (field.summernote('isEmpty')) {
                event.preventDefault();
                toastr.error('Enter ' + label.toLowerCase() + ' before saving.');
                field.summernote('focus');
            }
        });
    });
});
