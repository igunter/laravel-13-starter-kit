const nav = document.querySelector('[data-nav]');
const links = document.querySelector('[data-nav-links]');
const offcanvas = document.getElementById('offcanvas');

if (nav && links && offcanvas) {
    const openers = document.querySelectorAll('[data-offcanvas-open]');

    const setOpen = (open) => {
        offcanvas.hidden = ! open;
        openers.forEach((button) => button.setAttribute('aria-expanded', String(open)));
    };

    // Collapse the links into the offcanvas only when they no longer fit in the bar.
    const updateCollapse = () => {
        links.hidden = false;
        const collapsed = nav.scrollWidth > nav.clientWidth;

        links.hidden = collapsed;
        openers.forEach((button) => (button.hidden = ! collapsed));

        if (! collapsed) {
            setOpen(false);
        }
    };

    openers.forEach((button) => button.addEventListener('click', () => setOpen(true)));
    offcanvas.querySelectorAll('[data-offcanvas-close]').forEach((el) => el.addEventListener('click', () => setOpen(false)));
    document.addEventListener('keydown', (event) => event.key === 'Escape' && setOpen(false));

    updateCollapse();
    window.addEventListener('resize', updateCollapse);
    window.addEventListener('load', updateCollapse);
    document.fonts?.ready.then(updateCollapse);
}

document.querySelectorAll('[data-flash-dismiss]').forEach((button) => {
    button.addEventListener('click', () => button.closest('[data-flash]').remove());
});
