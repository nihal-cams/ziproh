$(function () {
    const listing = document.querySelector('[data-additional-pages-listing]');
    if (listing) {
        window.createCmsListing(listing, {
            columns: [
                { data: 'display_order', name: 'display_order' },
                { data: 'name', name: 'name' },
                { data: 'public_url', name: 'slug', render: function (value, type) {
                    if (type !== 'display') return value;
                    const link = document.createElement('a');
                    link.href = value;
                    link.textContent = new URL(value).pathname;
                    link.target = '_blank';
                    link.rel = 'noopener noreferrer';
                    return link.outerHTML;
                } },
                { data: 'status', name: 'status', orderable: false, searchable: false },
                { data: 'actions', name: 'actions', orderable: false, searchable: false, className: 'text-end' }
            ]
        });
    }

    const name = document.querySelector('input[name="name"]');
    const slug = document.querySelector('input[name="slug"]');
    if (name && slug) {
        let generateSlug = !slug.value;
        slug.addEventListener('input', () => { generateSlug = false; });
        name.addEventListener('input', () => {
            if (generateSlug) {
                slug.value = name.value.normalize('NFKD').replace(/[\u0300-\u036f]/g, '')
                    .toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '').slice(0, 170).replace(/-+$/g, '');
            }
        });
    }
});
