document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-status-switch]').forEach(input => {
        input.addEventListener('change', () => {
            input.closest('.form-switch').querySelector('[data-switch-state]').textContent = input.checked ? 'Enabled' : 'Disabled';
        });
    });
    const form = document.querySelector('[data-insight-article-form]');
    if (!form) return;
    const sections = form.querySelector('[data-body-sections]');
    const sources = form.querySelector('[data-sources]');
    const clone = id => document.getElementById(id).content.firstElementChild.cloneNode(true);
    const setField = (input, label, name) => {
        input.name = name;
        input.id = name.replace(/[^a-z0-9]+/gi, '-');
        label.htmlFor = input.id;
    };
    const update = () => {
        [...sections.children].forEach((section, index) => {
            section.querySelector('[data-section-title]').textContent = `Section ${index + 1}`;
            setField(section.querySelector('[data-section-heading]'), section.querySelector('[data-section-label]'), `body_sections[${index}][heading]`);
            [...section.querySelector('[data-paragraphs]').children].forEach((paragraph, position) => {
                setField(paragraph.querySelector('[data-paragraph-input]'), paragraph.querySelector('[data-paragraph-label]'), `body_sections[${index}][paragraphs][${position}]`);
            });
        });
        [...sources.children].forEach((source, index) => {
            setField(source.querySelector('[data-source-input="label"]'), source.querySelector('[data-source-label]'), `source_links[${index}][label]`);
            setField(source.querySelector('[data-source-input="url"]'), source.querySelector('[data-source-url-label]'), `source_links[${index}][url]`);
            setField(source.querySelector('[data-source-input="open_in_new_tab"]'), source.querySelector('[data-source-tab-label]'), `source_links[${index}][open_in_new_tab]`);
        });
        const heading = form.querySelector('[name="sources_heading"]');
        heading.required = sources.children.length > 0;
        const label = form.querySelector('label[for="sources_heading"]');
        label.querySelector('.required-indicator')?.remove();
        if (heading.required) {
            const indicator = document.createElement('span');
            indicator.className = 'required-indicator';
            indicator.setAttribute('aria-hidden', 'true');
            indicator.textContent = '*';
            label.append(indicator);
        }
    };
    form.addEventListener('click', event => {
        const button = event.target.closest('button');
        if (!button) return;
        if (button.hasAttribute('data-add-section')) {
            if (sections.children.length >= 50) return toastr.error('A maximum of 50 sections is allowed.');
            sections.append(clone('insightSectionTemplate'));
        } else if (button.hasAttribute('data-add-paragraph')) {
            const paragraphs = button.closest('[data-body-section]').querySelector('[data-paragraphs]');
            if (paragraphs.children.length >= 30) return toastr.error('A maximum of 30 paragraphs per section is allowed.');
            paragraphs.append(clone('insightParagraphTemplate'));
        } else if (button.hasAttribute('data-add-source')) {
            if (sources.children.length >= 50) return toastr.error('A maximum of 50 sources is allowed.');
            sources.append(clone('insightSourceTemplate'));
        } else if (button.matches('[data-remove], [data-move-up], [data-move-down]')) {
            const row = button.closest('[data-paragraph], [data-body-section], [data-source]');
            if (button.hasAttribute('data-remove')) {
                if (!row.hasAttribute('data-source') && row.parentElement.children.length === 1) {
                    return toastr.error('Keep at least one section and one paragraph per section.');
                }
                row.remove();
            } else if (button.hasAttribute('data-move-up') && row.previousElementSibling) {
                row.parentElement.insertBefore(row, row.previousElementSibling);
            } else if (button.hasAttribute('data-move-down') && row.nextElementSibling) {
                row.parentElement.insertBefore(row.nextElementSibling, row);
            }
        }
        update();
    });
    if (!sections.children.length) sections.append(clone('insightSectionTemplate'));
    if (form.hasAttribute('data-new-article')) {
        const title = form.querySelector('[name="title"]');
        const slug = form.querySelector('[name="slug"]');
        let manuallyEdited = slug.value !== '';
        slug.addEventListener('input', () => { manuallyEdited = true; });
        title.addEventListener('input', () => {
            if (!manuallyEdited) slug.value = title.value.normalize('NFKD').replace(/[\u0300-\u036f]/g, '').toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '').slice(0, 180).replace(/-$/g, '');
        });
    }
    update();
});
