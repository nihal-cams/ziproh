window.createCmsListing = function (element, options = {}) {
    if (!element) return;
    $.fn.dataTable.ext.errMode = 'none';
    $(element).on('error.dt', function () {
        toastr.error('Unable to load this listing. Please try again.');
    });
    const table = $(element).DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: element.dataset.indexUrl,

        },
        order: [[0, 'asc']],
        pageLength: 10,
        lengthMenu: [[10, 25, 50], [10, 25, 50]],
        language: { search: '', searchPlaceholder: 'Search records…', emptyTable: 'No records have been added yet.' },
        columns: [
            { data: 'display_order', name: 'display_order', width: '80px' },
            { data: 'content', name: element.dataset.contentColumn },
            { data: 'status', name: 'status', orderable: false, searchable: false },
            { data: 'actions', name: 'actions', orderable: false, searchable: false, className: 'text-end' }
        ],
        ...options
    });

    $(element).on('click', '.js-toggle-record', function () {
        const button = this;
        const originalText = button.textContent.trim();
        button.disabled = true;
        button.textContent = 'Saving…';

        $.ajax({
            url: button.dataset.toggleUrl,
            method: 'PATCH',
            headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Accept': 'application/json' }
        }).done(function (response) {
            const row = button.closest('tr');
            const status = row?.querySelector('[data-record-status]');
            const enabled = response.is_enabled === true;

            if (status) {
                status.textContent = enabled ? (status.dataset.enabledLabel || 'Enabled') : (status.dataset.disabledLabel || 'Disabled');
                status.classList.toggle('text-bg-success', enabled);
                status.classList.toggle('text-bg-secondary', !enabled);
            }
            button.textContent = enabled ? 'Disable' : 'Enable';
            button.setAttribute('aria-label', `${enabled ? 'Disable' : 'Enable'} record`);
            button.disabled = false;

            table.ajax.reload(null, false);
            toastr.success(response.message || 'Record status updated.');
        }).fail(function (xhr) {
            button.disabled = false;
            button.textContent = originalText;
            const message = xhr.responseJSON?.message || 'Unable to update this record. Please try again.';
            toastr.error(message);
        });
    });

    const deleteModal = new bootstrap.Modal(document.getElementById('contentRecordDeleteModal'));
    let deleteUrl = null;
    const confirmDelete = document.getElementById('confirmContentRecordDelete');
    const confirmDeleteContent = confirmDelete.innerHTML;

    $(element).on('click', '.js-delete-record', function () {
        deleteUrl = this.dataset.deleteUrl;
        confirmDelete.disabled = false;
        confirmDelete.innerHTML = confirmDeleteContent;
        deleteModal.show();
    });

    confirmDelete.addEventListener('click', function () {
        if (!deleteUrl) return;

        confirmDelete.disabled = true;
        confirmDelete.textContent = 'Deleting…';
        $.ajax({
            url: deleteUrl,
            method: 'DELETE',
            headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Accept': 'application/json' }
        }).done(function (response) {
            deleteModal.hide();
            table.ajax.reload(null, false);
            toastr.success(response.message || 'Record deleted.');
            deleteUrl = null;
        }).fail(function (xhr) {
            const message = xhr.responseJSON?.message || 'Unable to delete this record. Please try again.';
            toastr.error(message);
        }).always(function () {
            confirmDelete.disabled = false;
            confirmDelete.innerHTML = confirmDeleteContent;
        });
    });

    document.getElementById('contentRecordDeleteModal').addEventListener('hidden.bs.modal', function () {
        deleteUrl = null;
    });
    return table;
};

$(function () {
    const element = document.getElementById('contentRecordsTable');
    if (element && !element.hasAttribute('data-insights-listing') && !element.hasAttribute('data-custom-cms-listing')) {
        window.createCmsListing(element);
    }
});
