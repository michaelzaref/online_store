

import Alpine from 'alpinejs';

window.Alpine = Alpine;

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-toast-dismiss]').forEach((btn) => {
        btn.addEventListener('click', () => btn.closest('[role="alert"]')?.remove());
    });

    document.querySelectorAll('[data-qty-form]').forEach((form) => {
        const input = form.querySelector('[data-qty-input]');
        const display = form.querySelector('.qty-value');
        const min = parseInt(input.min, 10) || 1;
        const max = parseInt(input.max, 10) || 99;

        const submit = () => form.requestSubmit();

        form.querySelector('[data-qty-minus]')?.addEventListener('click', () => {
            const val = Math.max(min, parseInt(input.value, 10) - 1);
            input.value = val;
            if (display) display.textContent = val;
            submit();
        });

        form.querySelector('[data-qty-plus]')?.addEventListener('click', () => {
            const val = Math.min(max, parseInt(input.value, 10) + 1);
            input.value = val;
            if (display) display.textContent = val;
            submit();
        });
    });
});

Alpine.start();
