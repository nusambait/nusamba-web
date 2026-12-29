import { initCarousels } from './carousel';
import { initDrawer } from './nav/drawer';
import { initHeader } from './nav/header';
import { initMenu } from './nav/menu';

document.documentElement.classList.add('js');

const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
const phoneLayout = window.matchMedia('(max-width: 767px)').matches;

function revealTiming(element) {
    const authoredDelay = parseInt(element.dataset.revealDelay || '0', 10);
    const authoredDuration = parseInt(element.dataset.revealDuration || '700', 10);

    return {
        delay: phoneLayout ? 0 : Math.round(authoredDelay * 0.4),
        duration: Math.min(authoredDuration, 700),
    };
}

function playReveal(item, state) {
    const { element } = item;
    item.state = state;
    element.classList.remove('cms-backstage-hidden', 'customAnimationIn', 'customAnimationOut');
    element.style.animationDuration = `${state === 'in' ? item.duration : 500}ms`;
    element.style.animationDelay = state === 'in' ? `${item.delay}ms` : '0ms';
    element.classList.add('animated', state === 'in' ? 'customAnimationIn' : 'customAnimationOut');
}

function initReveal() {
    if (prefersReducedMotion) return;

    // Slides animate their own text with each slide change.
    const items = [...document.querySelectorAll('[data-reveal]')]
        .filter((element) => !element.closest('.cms-carousel'))
        .map((element) => {
            element.classList.add('cms-backstage-hidden');
            return { element, ...revealTiming(element), state: 'out', top: 0, height: 0 };
        });
    if (!items.length) return;

    // Positions come from the layout, not from the animated box, so an animation can never retrigger itself.
    const measure = () => items.forEach((item) => {
        let top = 0;
        for (let node = item.element; node; node = node.offsetParent) top += node.offsetTop;
        item.top = top;
        item.height = item.element.offsetHeight;
    });

    let ticking = false;

    const update = () => {
        ticking = false;
        const y = window.pageYOffset;
        const view = window.innerHeight;
        const atEnd = y + view >= document.documentElement.scrollHeight - 2;

        items.forEach((item) => {
            const top = item.top - y;
            const bottom = top + item.height;
            const visible = bottom > 0 && top < view;

            if (item.state === 'out') {
                const inside = top < view * 0.85 && bottom > view * 0.15;
                if (inside || (atEnd && visible)) playReveal(item, 'in');
            } else if (bottom < 40 || top > view - 40) {
                playReveal(item, 'out');
            }
        });
    };

    const requestUpdate = () => {
        if (ticking) return;
        ticking = true;
        window.requestAnimationFrame(update);
    };

    const refresh = () => {
        measure();
        requestUpdate();
    };

    refresh();
    window.addEventListener('scroll', requestUpdate, { passive: true });
    window.addEventListener('resize', refresh);
    window.addEventListener('load', refresh);
    new ResizeObserver(refresh).observe(document.body);
}

function initRiplayTabs() {
    document.querySelectorAll('[data-riplay-target]').forEach((link) => {
        link.addEventListener('click', (event) => {
            event.preventDefault();
            document.querySelectorAll('[data-riplay-target]').forEach((candidate) => {
                candidate.classList.toggle('active', candidate === link);
            });
            document.querySelectorAll('.riplay-panel').forEach((panel) => {
                panel.hidden = panel.id !== link.dataset.riplayTarget;
            });
        });
    });
}

function initJobPreselect() {
    document.querySelectorAll('[data-job-id]').forEach((button) => {
        button.addEventListener('click', () => {
            const select = document.getElementById('position');
            if (select) select.value = button.dataset.jobId;
        });
    });
}

function initFileUpload() {
    const input = document.getElementById('fileUpload');
    const box = input?.closest('.upload-box');
    if (!box) return;

    const list = document.createElement('ul');
    list.className = 'file-list';
    box.after(list);

    const render = () => {
        list.replaceChildren(...[...input.files].map((file) => {
            const item = document.createElement('li');
            item.textContent = file.name;
            return item;
        }));
    };

    input.addEventListener('click', (event) => event.stopPropagation());
    input.addEventListener('change', render);
    ['dragover', 'dragenter'].forEach((type) => box.addEventListener(type, (event) => {
        event.preventDefault();
        box.classList.add('is-drag');
    }));
    ['dragleave', 'drop'].forEach((type) => box.addEventListener(type, () => box.classList.remove('is-drag')));
    box.addEventListener('drop', (event) => {
        event.preventDefault();
        input.files = event.dataTransfer.files;
        render();
    });
}

function initPlaceholderLinks() {
    document.querySelectorAll('a[href="#"]').forEach((link) => {
        if (!link.matches('[data-carousel-prev], [data-carousel-next], [data-carousel-to]')) {
            link.addEventListener('click', (event) => event.preventDefault());
        }
    });
}

// Desktop moves a fixed background. Touch and narrow screens move a taller layer behind the section instead,
// because iOS has no fixed backgrounds.
function initParallax() {
    if (prefersReducedMotion) return;

    const layered = window.matchMedia('(max-width: 1199px), (hover: none) and (pointer: coarse)');
    const layerSpeed = 0.25;

    document.querySelectorAll('[data-parallax]').forEach((section) => {
        const imageWidth = Number(section.dataset.imageWidth);
        const imageHeight = Number(section.dataset.imageHeight);
        let ticking = false;

        const move = () => {
            ticking = false;
            const rect = section.getBoundingClientRect();
            const view = window.innerHeight;

            if (layered.matches) {
                if (rect.bottom < 0 || rect.top > view) return;
                const shift = (rect.top + rect.height / 2 - view / 2) * -layerSpeed;
                section.style.setProperty('--testi-shift', `${shift.toFixed(1)}px`);
                return;
            }

            const progress = Math.min(1, Math.max(0, (view - rect.top) / (view + rect.height)));
            section.style.backgroundPosition = `50% 0, 50% ${(progress * -0.2 * view).toFixed(1)}px`;
        };

        const setup = () => {
            const view = window.innerHeight;
            section.classList.toggle('has-touch-parallax', layered.matches);

            if (layered.matches) {
                section.style.backgroundAttachment = '';
                section.style.backgroundSize = '';
                section.style.backgroundPosition = '';
                const bleed = Math.ceil((view + section.offsetHeight) / 2 * layerSpeed) + 2;
                section.style.setProperty('--testi-bleed', `${bleed}px`);
            } else {
                const scale = Math.max(window.innerWidth / imageWidth, view * 1.2 / imageHeight);
                section.style.backgroundAttachment = 'fixed';
                section.style.backgroundSize = `auto, ${Math.ceil(imageWidth * scale)}px ${Math.ceil(imageHeight * scale)}px`;
            }
            move();
        };

        setup();
        window.addEventListener('load', setup);
        window.addEventListener('resize', setup);
        window.addEventListener('scroll', () => {
            if (ticking) return;
            ticking = true;
            window.requestAnimationFrame(move);
        }, { passive: true });
    });
}

document.addEventListener('DOMContentLoaded', () => {
    initHeader();
    initMenu();
    initDrawer();
    initReveal();
    initCarousels({ reducedMotion: prefersReducedMotion, revealTiming });
    initRiplayTabs();
    initJobPreselect();
    initFileUpload();
    initPlaceholderLinks();
    initParallax();
});
