/*
 * Shadow under the header once the page has scrolled past the top of the content that follows it: the
 * theme's rule (header offset greater than the next element's offset).
 */
export function initHeader(root = document) {
    const header = root.querySelector('[data-site-header]');
    if (!header) return;

    let next = header.nextElementSibling;
    while (next && (next.hidden || next.matches('[data-drawer]') || getComputedStyle(next).display === 'none')) {
        next = next.nextElementSibling;
    }
    if (!next) return;

    const update = () => {
        const headerTop = header.getBoundingClientRect().top + window.scrollY;
        const nextTop = next.getBoundingClientRect().top + window.scrollY;
        header.classList.toggle('is-scrolled', headerTop > nextTop);
    };

    window.addEventListener('scroll', update, { passive: true });
}
