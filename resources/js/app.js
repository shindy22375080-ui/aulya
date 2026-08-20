import * as bootstrap from 'bootstrap';
window.bootstrap = bootstrap;

document.addEventListener('DOMContentLoaded', () => {
    const toggle = document.getElementById('adminSidebarToggle');
    const sidebar = document.getElementById('adminSidebar');
    const backdrop = document.getElementById('adminBackdrop');

    if (toggle && sidebar) {
        const close = () => {
            sidebar.classList.remove('show');
            backdrop?.classList.remove('show');
        };
        toggle.addEventListener('click', () => {
            sidebar.classList.toggle('show');
            backdrop?.classList.toggle('show');
        });
        backdrop?.addEventListener('click', close);
    }

    document.querySelectorAll('[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (e) => {
            if (!confirm(form.dataset.confirm || 'Yakin ingin melanjutkan?')) {
                e.preventDefault();
            }
        });
    });
});
