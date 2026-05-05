document.querySelectorAll('[data-confirm]').forEach((button) => {
    button.addEventListener('click', (event) => {
        const message = button.getAttribute('data-confirm') || '¿Confirmas esta acción?';
        if (!window.confirm(message)) {
            event.preventDefault();
        }
    });
});

document.querySelectorAll('[data-filter-target]').forEach((input) => {
    input.addEventListener('input', () => {
        const target = document.querySelector(input.dataset.filterTarget);
        if (!target) return;
        const term = input.value.trim().toLowerCase();
        target.querySelectorAll('tbody tr').forEach((row) => {
            row.style.display = row.innerText.toLowerCase().includes(term) ? '' : 'none';
        });
    });
});
