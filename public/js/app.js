document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (!window.confirm(form.dataset.confirm)) event.preventDefault();
        });
    });
    const periodSelect = document.querySelector('[data-navigate]');
    periodSelect?.addEventListener('change', () => {
        const target = new URL(periodSelect.dataset.navigate, window.location.origin);
        target.searchParams.set('period', periodSelect.value);
        window.location.assign(target.toString());
    });
});
