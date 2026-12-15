const offcanvas = document.getElementById('offcanvas');

if (offcanvas) {
    const openers = document.querySelectorAll('[data-offcanvas-open]');
    const setOpen = (open) => {
        offcanvas.hidden = ! open;
        document.body.classList.toggle('overflow-hidden', open);
        openers.forEach((button) => button.setAttribute('aria-expanded', String(open)));
    };

    openers.forEach((button) => button.addEventListener('click', () => setOpen(true)));
    offcanvas.querySelectorAll('[data-offcanvas-close]').forEach((el) => el.addEventListener('click', () => setOpen(false)));
    document.addEventListener('keydown', (event) => event.key === 'Escape' && setOpen(false));
    window.matchMedia('(min-width: 768px)').addEventListener('change', (event) => event.matches && setOpen(false));
}

document.querySelectorAll('[data-flash-dismiss]').forEach((button) => {
    button.addEventListener('click', () => button.closest('[data-flash]').remove());
});
