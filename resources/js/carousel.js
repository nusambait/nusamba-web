const OUT_DURATION = 500;
const EASE_CLASSES = ['cms-carousel-item-next', 'cms-carousel-item-prev', 'cms-carousel-item-left', 'cms-carousel-item-right'];

// Text inside a slide: hidden, then in after the slide has arrived, then out before it leaves.
function createSlideText(slide, revealTiming) {
    const parts = [...slide.querySelectorAll('[data-reveal]')].map((element) => ({
        element,
        ...revealTiming(element),
        timer: null,
        state: 'hidden',
    }));

    const setAnimation = (part, name, duration) => {
        part.element.classList.remove('cms-backstage-hidden', 'customAnimationIn', 'customAnimationOut');
        part.element.style.animationDuration = `${duration}ms`;
        part.element.classList.add('animated', name);
    };

    const hide = () => parts.forEach((part) => {
        window.clearTimeout(part.timer);
        part.timer = null;
        part.state = 'hidden';
        part.element.classList.remove('animated', 'customAnimationIn', 'customAnimationOut');
        part.element.classList.add('cms-backstage-hidden');
    });

    return {
        hide,
        inDuration: Math.max(0, ...parts.map((part) => part.delay + part.duration)),
        isShown: () => parts.some((part) => part.state !== 'hidden'),
        playIn: () => parts.forEach((part) => {
            part.state = 'waiting';
            part.timer = window.setTimeout(() => {
                part.state = 'entering';
                setAnimation(part, 'customAnimationIn', part.duration);
                part.timer = window.setTimeout(() => {
                    part.state = 'shown';
                }, part.duration);
            }, part.delay);
        }),
        // Text still waiting stays hidden, and text still entering is not restarted, so nothing jumps.
        playOut: () => parts.forEach((part) => {
            if (part.state === 'waiting') window.clearTimeout(part.timer);
            if (part.state === 'shown') setAnimation(part, 'customAnimationOut', OUT_DURATION);
        }),
    };
}

function createCarousel(root, { reducedMotion, revealTiming }) {
    const inner = root.querySelector('.cms-carousel-inner');
    const items = inner ? [...inner.children].filter((item) => item.classList.contains('cms-carousel-item')) : [];
    if (items.length < 2) return;

    const dots = [...root.querySelectorAll('[data-carousel-to]')];
    const interval = Number(root.dataset.interval) || 5000;
    const autoplay = !reducedMotion;
    const texts = items.map((item) => (reducedMotion ? null : createSlideText(item, revealTiming)));

    let index = Math.max(0, items.findIndex((item) => item.classList.contains('cms-active')));
    let busy = false;
    let queued = null;
    let afterSlide = [];
    let autoplayTimer = null;
    let textTimer = null;

    const pause = () => {
        window.clearInterval(autoplayTimer);
        autoplayTimer = null;
    };

    const cycle = (wait = interval) => {
        pause();
        if (!autoplay) return;
        autoplayTimer = window.setInterval(() => {
            if (!document.hidden) go(index + 1, 'next');
        }, wait);
    };

    // Autoplay counts from the moment the text has finished coming in.
    const showText = () => {
        const text = texts[index];
        if (!text?.inDuration) return;
        pause();
        text.playIn();
        textTimer = window.setTimeout(cycle, text.inDuration);
    };

    const finish = (to) => {
        items.forEach((item) => item.classList.remove(...EASE_CLASSES));
        items[index].classList.remove('cms-active');
        items[to].classList.add('cms-active');
        index = to;
        busy = false;

        const callbacks = afterSlide;
        afterSlide = [];
        callbacks.forEach((callback) => callback());
        showText();

        if (queued !== null) {
            const target = queued;
            queued = null;
            go(target);
        }
    };

    const slide = (to, direction) => {
        const outgoing = items[index];
        const incoming = items[to];
        const forward = direction === 'next';

        dots.forEach((dot, dotIndex) => dot.classList.toggle('cms-active', dotIndex === to));
        incoming.classList.add(forward ? 'cms-carousel-item-next' : 'cms-carousel-item-prev');
        void incoming.offsetWidth;
        const side = forward ? 'cms-carousel-item-left' : 'cms-carousel-item-right';
        outgoing.classList.add(side);
        incoming.classList.add(side);

        const duration = parseFloat(getComputedStyle(outgoing).transitionDuration) * 1000 || 0;
        if (autoplayTimer) cycle(interval + duration);
        window.setTimeout(() => finish(to), duration);
    };

    function go(target, direction) {
        const to = (target + items.length) % items.length;
        if (busy) return;
        if (to === index) {
            cycle();
            return;
        }

        busy = true;
        window.clearTimeout(textTimer);
        const text = texts[index];

        if (!text?.isShown()) {
            slide(to, direction ?? (to > index ? 'next' : 'prev'));
            return;
        }

        text.playOut();
        window.setTimeout(() => {
            text.hide();
            // Slides with text pick their side from the order of the slides, so the last one returns to the first.
            slide(to, to > index ? 'next' : 'prev');
        }, OUT_DURATION);
    }

    const next = () => go(index + 1, 'next');
    const prev = () => go(index - 1, 'prev');

    root.querySelector('[data-carousel-prev]')?.addEventListener('click', (event) => {
        event.preventDefault();
        prev();
    });
    root.querySelector('[data-carousel-next]')?.addEventListener('click', (event) => {
        event.preventDefault();
        next();
    });
    dots.forEach((dot) => dot.addEventListener('click', () => {
        const target = Number(dot.dataset.carouselTo);
        if (busy) queued = target;
        else go(target);
    }));
    root.addEventListener('keydown', (event) => {
        if (/input|textarea/i.test(event.target.tagName)) return;
        if (event.key !== 'ArrowLeft' && event.key !== 'ArrowRight') return;
        event.preventDefault();
        if (event.key === 'ArrowLeft') prev();
        else next();
    });
    root.addEventListener('mouseenter', pause);
    root.addEventListener('mouseleave', () => cycle());

    initSwipe(root, items, {
        activeIndex: () => index,
        isBusy: () => busy,
        onceSettled: (callback) => afterSlide.push(callback),
        go,
        next,
        prev,
        pause,
        cycle,
    });

    texts.forEach((text) => text?.hide());
    showText();
    if (!texts[index]?.inDuration) {
        if (document.readyState === 'complete') cycle();
        else window.addEventListener('load', () => cycle(), { once: true });
    }
}

function initSwipe(root, items, carousel) {
    let startX = null;
    let startY = 0;
    let startTime = 0;
    let axis = null;
    let dx = 0;
    let active = null;
    let neighbour = null;
    let neighbourClass = '';
    let settleTimer = null;

    const clearStyles = (item) => {
        item.style.transform = '';
        item.style.transition = '';
    };

    const removeNeighbour = () => {
        if (!neighbour) return;
        neighbour.classList.remove(neighbourClass);
        clearStyles(neighbour);
        neighbour = null;
    };

    const finishSettle = () => {
        if (settleTimer === null) return;
        window.clearTimeout(settleTimer);
        settleTimer = null;
        removeNeighbour();
    };

    const follow = () => {
        const width = root.offsetWidth;
        const sideClass = dx < 0 ? 'cms-carousel-item-next' : 'cms-carousel-item-prev';
        if (sideClass !== neighbourClass || !neighbour) {
            removeNeighbour();
            neighbour = items[(items.indexOf(active) + (dx < 0 ? 1 : -1) + items.length) % items.length];
            neighbourClass = sideClass;
            neighbour.classList.add(sideClass);
            neighbour.style.transition = 'none';
        }
        active.style.transform = `translate3d(${dx}px,0,0)`;
        neighbour.style.transform = `translate3d(${dx + (dx < 0 ? width : -width)}px,0,0)`;
    };

    const settle = (commit) => {
        const dragged = active;
        active = null;

        if (commit) {
            // Both slides glide to their end position while the text goes out; the slide change then lands there.
            const incoming = neighbour;
            const to = items.indexOf(incoming);
            neighbour = null;
            incoming.classList.remove(neighbourClass);
            incoming.classList.add(to > items.indexOf(dragged) ? 'cms-carousel-item-next' : 'cms-carousel-item-prev');
            dragged.style.transition = 'transform .5s ease-out';
            incoming.style.transition = 'transform .5s ease-out';
            dragged.style.transform = `translate3d(${dx < 0 ? -root.offsetWidth : root.offsetWidth}px,0,0)`;
            incoming.style.transform = 'translate3d(0,0,0)';
            carousel.onceSettled(() => {
                clearStyles(dragged);
                clearStyles(incoming);
                carousel.cycle();
            });
            carousel.go(to);
            return;
        }

        clearStyles(dragged);
        if (neighbour) {
            clearStyles(neighbour);
            settleTimer = window.setTimeout(() => {
                settleTimer = null;
                removeNeighbour();
            }, 650);
        }
        carousel.cycle();
    };

    root.addEventListener('touchstart', (event) => {
        if (event.touches.length !== 1) {
            if (active) settle(false);
            startX = null;
            return;
        }
        finishSettle();
        startX = event.touches[0].clientX;
        startY = event.touches[0].clientY;
        startTime = event.timeStamp;
        axis = null;
        dx = 0;
    }, { passive: true });

    root.addEventListener('touchmove', (event) => {
        if (startX === null) return;
        dx = event.touches[0].clientX - startX;
        const dy = event.touches[0].clientY - startY;
        if (axis === null) {
            if (Math.abs(dx) < 8 && Math.abs(dy) < 8) return;
            axis = Math.abs(dx) > Math.abs(dy) ? 'x' : 'y';
            if (axis === 'x') {
                carousel.pause();
                if (!carousel.isBusy()) {
                    active = items[carousel.activeIndex()];
                    active.style.transition = 'none';
                }
            }
        }
        if (axis !== 'x') return;
        if (event.cancelable) event.preventDefault();
        // Autoplay can start a change mid-drag once the text has finished coming in
        if (active && !carousel.isBusy()) follow();
    }, { passive: false });

    root.addEventListener('touchend', (event) => {
        if (startX === null || axis !== 'x') {
            startX = null;
            return;
        }
        startX = null;
        const distance = Math.abs(dx);
        const speed = distance / Math.max(1, event.timeStamp - startTime);
        const commit = distance > root.offsetWidth * 0.18 || (distance > 24 && speed > 0.35);

        if (active) {
            settle(commit && neighbour !== null);
        } else if (commit) {
            const change = dx < 0 ? carousel.next : carousel.prev;
            if (carousel.isBusy()) carousel.onceSettled(() => window.setTimeout(change));
            else change();
        } else {
            carousel.cycle();
        }
    });

    root.addEventListener('touchcancel', () => {
        if (active) settle(false);
        else if (axis === 'x') carousel.cycle();
        startX = null;
    });
}

// Reserve the tallest quote's height so the page does not jump when quotes differ in length.
function equaliseSlider(inner) {
    if (inner.querySelector('.cms-carousel-item-next, .cms-carousel-item-prev')) return;
    let tallest = 0;
    inner.style.minHeight = '';
    [...inner.children].forEach((item) => {
        const hidden = !item.classList.contains('cms-active');
        if (hidden) item.style.cssText += ';display:flex;position:absolute;visibility:hidden;width:100%';
        tallest = Math.max(tallest, item.offsetHeight);
        if (hidden) ['display', 'position', 'visibility', 'width'].forEach((property) => item.style.removeProperty(property));
    });
    inner.style.minHeight = `${tallest}px`;
}

// Hidden slides are display:none, so their background would otherwise load only when they come in, showing white.
function preloadSlideBackgrounds() {
    const urls = new Set();
    document.querySelectorAll('.cms-carousel-item:not(.cms-active)').forEach((item) => {
        const match = /url\(["']?([^"')]+)["']?\)/.exec(getComputedStyle(item).backgroundImage || '');
        if (match) urls.add(match[1]);
    });
    urls.forEach((url) => {
        const image = new Image();
        image.decoding = 'async';
        image.src = url;
    });
}

export function initCarousels(options) {
    document.querySelectorAll('[data-carousel]').forEach((root) => createCarousel(root, options));
    preloadSlideBackgrounds();

    const equalise = () => document.querySelectorAll('.cms-slider > .cms-carousel-inner').forEach(equaliseSlider);
    let resizeTimer = null;
    if (document.readyState === 'complete') equalise();
    else window.addEventListener('load', equalise, { once: true });
    window.addEventListener('resize', () => {
        window.clearTimeout(resizeTimer);
        resizeTimer = window.setTimeout(equalise, 150);
    });
}
