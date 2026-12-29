/*
 * Mobile menu panel (< 992px), sliding in from the left over 0.5s. The scroll lock leaves the scroll position
 * alone: moving it would replay the reveal animations and parallax behind the panel.
 */
const DESKTOP = '(min-width: 992px)';
const FOCUSABLE = 'a[href], button:not([disabled]), [tabindex]:not([tabindex="-1"])';
const SLIDE_MS = 500;
const SUB_MS = 200;

export function initDrawer(root = document) {
    const drawer = root.querySelector('[data-drawer]');
    const toggle = root.querySelector('[data-drawer-toggle]');
    if (!drawer || !toggle) return;

    const panel = drawer.querySelector('[data-drawer-panel]');
    const mq = window.matchMedia(DESKTOP);
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

    let hideTimer = 0;

    const isOpen = () => toggle.getAttribute('aria-expanded') === 'true';

    function lockScroll() {
        document.documentElement.style.overflow = 'hidden';
    }

    function unlockScroll() {
        document.documentElement.style.overflow = '';
    }

    // Everything outside the drawer is made inert, so focus cannot leave it.
    let inerted = [];
    function setOutsideInert(on) {
        if (!on) {
            inerted.forEach((el) => { el.inert = false; });
            inerted = [];
            return;
        }
        for (const sibling of drawer.parentElement.children) {
            if (sibling !== drawer && !sibling.inert && !['SCRIPT', 'STYLE', 'TEMPLATE'].includes(sibling.tagName)) {
                sibling.inert = true;
                inerted.push(sibling);
            }
        }
    }

    function open() {
        if (isOpen()) return;
        clearTimeout(hideTimer);
        drawer.hidden = false;
        lockScroll();
        setOutsideInert(true);
        toggle.setAttribute('aria-expanded', 'true');
        toggle.setAttribute('aria-label', toggle.dataset.labelClose);
        // Two frames, so the transition starts from the closed position.
        requestAnimationFrame(() => requestAnimationFrame(() => drawer.classList.add('is-open')));
        (panel.querySelector('.drawer__close') ?? panel).focus({ preventScroll: true });
    }

    function close({ returnFocus = true } = {}) {
        if (!isOpen()) return;
        drawer.classList.remove('is-open');
        toggle.setAttribute('aria-expanded', 'false');
        toggle.setAttribute('aria-label', toggle.dataset.labelOpen);
        unlockScroll();
        setOutsideInert(false);
        if (returnFocus) toggle.focus({ preventScroll: true });

        const finish = () => {
            if (!isOpen()) drawer.hidden = true;
        };
        if (reducedMotion.matches) {
            finish();
        } else {
            hideTimer = setTimeout(finish, SLIDE_MS);
        }
    }

    toggle.addEventListener('click', () => (isOpen() ? close() : open()));

    drawer.addEventListener('click', (event) => {
        if (event.target.closest('[data-drawer-close]')) {
            close();
            return;
        }
        if (event.target.closest('a[href]')) close({ returnFocus: false });
    });

    document.addEventListener('keydown', (event) => {
        if (!isOpen()) return;
        if (event.key === 'Escape') {
            event.preventDefault();
            close();
            return;
        }
        if (event.key !== 'Tab') return;
        const focusables = [...panel.querySelectorAll(FOCUSABLE)].filter(
            (el) => !el.closest('[hidden]') && el.getClientRects().length > 0,
        );
        if (focusables.length === 0) return;
        event.preventDefault();
        const current = focusables.indexOf(document.activeElement);
        const step = event.shiftKey ? -1 : 1;
        const next = current === -1
            ? (event.shiftKey ? focusables.length - 1 : 0)
            : (current + step + focusables.length) % focusables.length;
        focusables[next].focus();
    });

    mq.addEventListener('change', (event) => {
        if (event.matches) close({ returnFocus: false });
    });

    // Restoring from the back/forward cache must not leave the page locked.
    window.addEventListener('pageshow', (event) => {
        if (event.persisted && isOpen()) close({ returnFocus: false });
    });

    drawer.querySelectorAll('[data-accordion-trigger]').forEach((button) => {
        const sub = document.getElementById(button.getAttribute('aria-controls'));
        let subTimer = 0;
        button.addEventListener('click', () => {
            const expanded = button.getAttribute('aria-expanded') === 'true';
            button.setAttribute('aria-expanded', String(!expanded));
            clearTimeout(subTimer);
            if (reducedMotion.matches) {
                sub.hidden = expanded;
                return;
            }
            if (expanded) {
                sub.style.maxHeight = `${sub.scrollHeight}px`;
                requestAnimationFrame(() => { sub.style.maxHeight = '0px'; });
                subTimer = setTimeout(() => { sub.hidden = true; sub.style.maxHeight = ''; }, SUB_MS);
            } else {
                sub.hidden = false;
                sub.style.maxHeight = '0px';
                requestAnimationFrame(() => { sub.style.maxHeight = `${sub.scrollHeight}px`; });
                subTimer = setTimeout(() => { sub.style.maxHeight = ''; }, SUB_MS);
            }
        });
    });
}
