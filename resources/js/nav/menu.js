/*
 * Desktop menu (>= 992px). Submenus open on hover through CSS; this keeps aria-expanded in step with
 * hover and adds click and keyboard opening. Only one submenu is open at a time.
 */
export function initMenu(root = document) {
    const nav = root.querySelector('[data-menu]');
    if (!nav) return;

    const triggers = [...nav.querySelectorAll('[data-menu-trigger]')];
    const panelOf = (trigger) => document.getElementById(trigger.getAttribute('aria-controls'));
    const linksOf = (trigger) => [...panelOf(trigger).querySelectorAll('a[href]')];

    function setOpen(trigger, open) {
        trigger.setAttribute('aria-expanded', String(open));
    }

    function closeAll(except = null) {
        triggers.forEach((trigger) => {
            if (trigger !== except) setOpen(trigger, false);
        });
    }

    triggers.forEach((trigger) => {
        const item = trigger.closest('[data-menu-item]');

        item.addEventListener('mouseenter', () => {
            closeAll(trigger);
            setOpen(trigger, true);
        });
        item.addEventListener('mouseleave', () => setOpen(trigger, false));

        trigger.addEventListener('click', () => {
            const open = trigger.getAttribute('aria-expanded') !== 'true';
            closeAll(trigger);
            setOpen(trigger, open);
        });

        trigger.addEventListener('keydown', (event) => {
            if (event.key === 'ArrowDown') {
                event.preventDefault();
                closeAll(trigger);
                setOpen(trigger, true);
                linksOf(trigger)[0]?.focus();
            }
        });

        panelOf(trigger).addEventListener('keydown', (event) => {
            const links = linksOf(trigger);
            const index = links.indexOf(document.activeElement);
            if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
                event.preventDefault();
                const step = event.key === 'ArrowDown' ? 1 : -1;
                links[(index + step + links.length) % links.length]?.focus();
            }
        });

        item.addEventListener('focusout', (event) => {
            if (!item.contains(event.relatedTarget)) setOpen(trigger, false);
        });
    });

    document.addEventListener('keydown', (event) => {
        if (event.key !== 'Escape') return;
        const open = triggers.find((trigger) => trigger.getAttribute('aria-expanded') === 'true');
        if (!open) return;
        setOpen(open, false);
        if (nav.contains(document.activeElement)) open.focus();
    });

    document.addEventListener('click', (event) => {
        if (!nav.contains(event.target)) closeAll();
    });
}
