for (const button of document.querySelectorAll('[data-password-toggle]')) {
    const input = document.getElementById(button.dataset.passwordToggle);
    button.hidden = false;

    button.addEventListener('click', () => {
        const showing = input.type === 'password';
        input.type = showing ? 'text' : 'password';
        button.textContent = showing ? 'إخفاء' : 'إظهار';
        button.setAttribute('aria-pressed', String(showing));
    });
}
const deleteDialog = document.getElementById('delete-student-dialog');
if (deleteDialog) {
    const form = deleteDialog.querySelector('[data-delete-form]');
    const name = deleteDialog.querySelector('[data-delete-name]');

    for (const button of document.querySelectorAll('[data-delete-student]')) {
        button.addEventListener('click', () => {
            form.action = button.dataset.deleteStudent;
            name.textContent = button.dataset.studentName;
            deleteDialog.showModal();
        });
    }
}
