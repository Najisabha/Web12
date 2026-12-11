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