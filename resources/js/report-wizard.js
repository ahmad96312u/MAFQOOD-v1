import { translate } from './i18n.js';
document.querySelectorAll('[data-report-wizard]').forEach((form) => {
    const panels = [...form.querySelectorAll('[data-wizard-step]')];
    const next = form.querySelector('[data-wizard-next]');
    const back = form.querySelector('[data-wizard-back]');
    const publish = form.querySelector('[data-wizard-publish]');
    const status = form.querySelector('[data-wizard-status]');
    const upload = form.querySelector('#report-images');
    const uploadError = form.querySelector('[data-wizard-files-error]');
    let current = 0;

    function showStep(index, focus = true) {
        current = index;
        panels.forEach((panel, position) => { panel.hidden = position !== index; });
        form.querySelectorAll('[data-step-indicator]').forEach((indicator, position) => {
            indicator.classList.toggle('is-complete', position < index);
            if (position === index) indicator.setAttribute('aria-current', 'step');
            else indicator.removeAttribute('aria-current');
        });
        back.hidden = index === 0;
        next.hidden = index === panels.length - 1;
        publish.hidden = !next.hidden;
        status.textContent = translate('step_progress', { step: index + 1, total: panels.length });
        if (focus) panels[index].querySelector('legend').focus();
    }

    function applyType() {
        const type = form.querySelector('[name=type]:checked')?.value;
        form.querySelectorAll('[data-report-type]').forEach((section) => {
            section.hidden = section.dataset.reportType !== type;
            section.querySelectorAll('input,textarea,select').forEach((field) => {
                field.disabled = section.hidden;
                if (field.hasAttribute('data-found-required')) field.required = !section.hidden;
            });
        });
    }

    function firstInvalid(panel) {
        return [...panel.querySelectorAll('input,select,textarea')].find((field) => !field.disabled && !field.checkValidity());
    }

    function checkUploads() {
        const files = [...(upload.files || [])];
        const total = Number(form.dataset.existingImages) - form.querySelectorAll('[data-remove-image]:checked').length + files.length;
        const error = total > 5 ? translate('max_images')
            : files.some((file) => file.size > 4 * 1024 * 1024) ? translate('max_image_size') : '';
        upload.setCustomValidity(error);
        uploadError.textContent = error;
        uploadError.hidden = !error;
    }

    form.noValidate = true;
    form.classList.add('is-enhanced');
    form.querySelectorAll('[name=type]').forEach((radio) => radio.addEventListener('change', applyType));
    form.querySelectorAll('[data-remove-image]').forEach((field) => field.addEventListener('change', checkUploads));
    upload.addEventListener('change', checkUploads);
    next.addEventListener('click', () => {
        const invalid = firstInvalid(panels[current]);
        if (invalid) invalid.reportValidity();
        else showStep(current + 1);
    });
    back.addEventListener('click', () => showStep(Math.max(0, current - 1)));
    form.addEventListener('submit', (event) => {
        if (current === 0) {
            event.preventDefault();
            next.click();
            return;
        }
        checkUploads();
        for (let index = 0; index < panels.length; index++) {
            const invalid = firstInvalid(panels[index]);
            if (invalid) {
                event.preventDefault();
                showStep(index, false);
                invalid.reportValidity();
                invalid.focus();
                return;
            }
        }
    });
    applyType();
    const errorPanel = panels.findIndex((panel) => panel.querySelector('[aria-invalid=true], .site-field-error:not([hidden])'));
    showStep(errorPanel >= 0 ? errorPanel : 0, false);
});
