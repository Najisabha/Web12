for (const form of document.querySelectorAll('.admin-search')) {
    const unit = form.elements.namedItem('unit');
    const lesson = form.elements.namedItem('lesson');
    if (!unit || !lesson) continue;

    const options = Array.from(lesson.options);
    function updateLessons() {
        const selected = lesson.value;
        const matching = options.filter(option => !option.value || !unit.value || option.dataset.unit === unit.value);
        lesson.replaceChildren(...matching);
        lesson.value = matching.some(option => option.value === selected) ? selected : '';
    }
    unit.addEventListener('change', updateLessons);
    updateLessons();
}

for (const button of document.querySelectorAll('[data-password-toggle]')) {
    const input = document.getElementById(button.dataset.passwordToggle);
    button.hidden = false;

    button.addEventListener('click', () => {
        const showing = input.type === 'password';
        input.type = showing ? 'text' : 'password';
        button.setAttribute('aria-pressed', String(showing));
    });
}
if (window.bootstrap?.Tooltip) {
    for (const tool of document.querySelectorAll('.admin-tool[title]')) {
        new bootstrap.Tooltip(tool, { container: 'body', trigger: 'hover focus' });
    }
}
const deleteDialog = document.getElementById('admin-delete-dialog');
if (deleteDialog) {
    const form = deleteDialog.querySelector('[data-delete-form]');
    const name = deleteDialog.querySelector('[data-delete-name]');

    for (const button of document.querySelectorAll('[data-delete-url]')) {
        button.addEventListener('click', () => {
            form.action = button.dataset.deleteUrl;
            name.textContent = button.dataset.deleteName;
            deleteDialog.showModal();
        });
    }
}
document.getElementById('open-import')?.addEventListener('click', () => {
    document.getElementById('bank-import').showModal();
});

document.querySelector('#bank-import form[enctype]')?.addEventListener('submit', async event => {
    const form = event.currentTarget;
    const input = form.elements.workbook;
    const file = input.files[0];
    const size = 4 * 1024 * 1024;
    if (!file || file.size <= size) return;
    event.preventDefault();
    const status = form.querySelector('[role="status"]');
    const button = form.querySelector('button');
    status.hidden = false;
    button.disabled = input.disabled = true;
    try {
        const upload = 'xxxxxxxx-xxxx-4xxx-8xxx-xxxxxxxxxxxx'.replace(/x/g,
            () => (crypto.getRandomValues(new Uint8Array(1))[0] % 16).toString(16));
        for (let offset = 0; offset < file.size; offset += size) {
            const last = offset + size >= file.size;
            status.textContent = last ? 'جارٍ إتمام الاستيراد…' : 'جارٍ الرفع ' + Math.floor(offset * 100 / file.size) + '%';
            const data = new FormData(form);
            data.set('workbook', file.slice(offset, offset + size), file.name);
            data.set('offset', offset);
            data.set('last', last ? '1' : '0');
            data.set('upload', upload);
            const response = await fetch(form.action, {method: 'POST', body: data, headers: {Accept: 'application/json'}});
            if (response.status === 422) {
                status.textContent = (await response.json()).message;
                return;
            }
            if (!response.ok || response.redirected) throw new Error();
            if (last) location.assign((await response.json()).url);
        }
    } catch {
        status.textContent = 'تعذّر إتمام الاستيراد. تحقّق من الاتصال ثم حاول مجددًا.';
    } finally {
        button.disabled = input.disabled = false;
    }
});
