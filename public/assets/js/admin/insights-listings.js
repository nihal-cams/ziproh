$(function () {
    const element = document.querySelector('[data-insights-listing]');
    if (!element) return;
    const actions = { data: 'actions', name: 'actions', orderable: false, searchable: false, className: 'text-end' };
    const status = { data: 'status', name: 'status', orderable: false, searchable: false };
    const columns = element.dataset.insightsListing === 'articles' ? [
        { data: 'display_order', name: 'display_order' },
        { data: 'image_path', name: 'image_path', orderable: false, searchable: false },
        { data: 'title', name: 'title' },
        { data: 'category.name', name: 'category.name' }, status,
        { data: 'display_date', name: 'display_date' }, actions
    ] : [
        { data: 'display_order', name: 'display_order' },
        { data: 'name', name: 'name' },
        { data: 'articles_count', name: 'articles_count', searchable: false }, status, actions
    ];
    const table = window.createCmsListing(element, {
        columns,
        ajax: { url: element.dataset.indexUrl, data: data => {
            document.querySelectorAll('[data-listing-filters] select').forEach(select => { data[select.name] = select.value; });
        } }
    });
    document.querySelectorAll('[data-listing-filters] select').forEach(select => select.addEventListener('change', () => table.ajax.reload()));
});
