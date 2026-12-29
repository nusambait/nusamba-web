/* Admin panel only (loaded by AdminPanelProvider before Alpine starts): image fields, the media window and the page editor. */
document.addEventListener('alpine:init', () => {
    window.Alpine.data('nsbMediaPicker', (path, type) => ({
        get key() {
            return `${this.$wire.id}:${path}`;
        },
        browse() {
            this.$dispatch('nsb-media-open', { key: this.key, type });
        },
        chosen({ key, id }) {
            if (key === this.key) this.save(id);
        },
        async save(value) {
            await this.$wire.set(path, value);
            // Lets the page editor know that the form has changed.
            this.$root.dispatchEvent(new Event('change', { bubbles: true }));
        },
    }));

    window.Alpine.data('nsbMediaBrowser', () => ({
        key: null,
        async open({ key, type }) {
            this.key = key;
            await this.$wire.open(type);
            if (!this.$refs.dialog.open) this.$refs.dialog.showModal();
        },
        chosen(id) {
            this.$refs.dialog.close();
            this.$dispatch('nsb-media-chosen', { key: this.key, id });
        },
        close() {
            this.$refs.dialog.close();
            this.$wire.close();
        },
    }));

    /*
     * Browser side of the visual page editor (EditPageContent). The server keeps the content; this part sends typed
     * text shortly after the last key, runs actions one by one, and handles clicks in the preview frame.
     */
    const WIDTHS = { desktop: 1440, tablet: 768, phone: 390 };

    window.Alpine.data('nsbPageEditor', () => ({
        device: 'desktop',
        pane: 'preview',
        tab: 'block',
        query: '',
        dirty: false,
        saving: false,
        acting: 0,
        timer: null,
        queue: Promise.resolve(),
        stage: { width: 0, height: 0 },

        init() {
            const [front, back] = this.$refs.stage.querySelectorAll('iframe');
            this.front = front;
            this.back = back;
            back.classList.add('is-behind');
            back.setAttribute('aria-hidden', 'true');
            back.tabIndex = -1;

            this.onUnload = (e) => {
                if (this.dirty || this.saving) e.preventDefault();
            };
            addEventListener('beforeunload', this.onUnload);
            this.observer = new ResizeObserver(([entry]) => {
                this.stage = { width: entry.contentRect.width, height: entry.contentRect.height };
            });
            this.observer.observe(this.$refs.stage);

            this.$watch('$wire.selected', () => this.mark(true));
            // Lists, pickers and formatted text change the form without an "input" event.
            this.$watch('$wire.data', () => {
                if (!this.acting) this.touched();
            });
            this.refresh();
        },

        destroy() {
            removeEventListener('beforeunload', this.onUnload);
            this.observer.disconnect();
        },

        // Preview

        get frameStyle() {
            const width = WIDTHS[this.device];
            const scale = Math.min(1, this.stage.width / width) || 1;
            return `width:${width}px;height:${this.stage.height / scale}px;transform:scale(${scale});left:${Math.max(0, (this.stage.width - width * scale) / 2)}px`;
        },

        async refresh() {
            const url = await this.$wire.previewUrl();
            this.back.contentWindow.location.replace(url);
        },

        loaded(frame) {
            if (frame !== this.back || frame.contentWindow.location.href === 'about:blank') return;
            const doc = frame.contentDocument;
            const top = this.front.contentWindow.scrollY;

            doc.head.insertAdjacentHTML('beforeend', '<style>html{scroll-behavior:auto!important}body *{cursor:pointer!important}.nsb-mark{position:absolute;z-index:2147483647;pointer-events:none;border:3px solid #1b75bc;box-shadow:0 0 0 1px #fff}.nsb-mark.is-hover{border-style:dashed;border-width:2px}</style>');
            // Nothing in the frame may lead away from the page being edited; the slider buttons still work.
            doc.addEventListener('click', (e) => {
                if (e.target.closest('[data-carousel-prev], [data-carousel-next], [data-carousel-to], summary')) return;
                e.preventDefault();
                e.stopPropagation();
                const key = this.keyAt(doc, e.target);
                if (key) this.pick(key);
            }, true);
            doc.addEventListener('submit', (e) => e.preventDefault(), true);
            doc.addEventListener('keydown', (e) => this.shortcut(e));
            doc.addEventListener('mouseover', (e) => this.outline(doc, this.keyAt(doc, e.target), 'is-hover'));
            doc.addEventListener('mouseleave', () => this.outline(doc, null, 'is-hover'));

            frame.contentWindow.scrollTo(0, top);
            [this.front, this.back] = [frame, this.front];
            this.front.classList.remove('is-behind');
            this.front.removeAttribute('aria-hidden');
            this.front.tabIndex = 0;
            this.back.classList.add('is-behind');
            this.back.setAttribute('aria-hidden', 'true');
            this.back.tabIndex = -1;
            new frame.contentWindow.ResizeObserver(() => this.mark(false)).observe(doc.body);
            this.mark(this.scrollNext);
            this.scrollNext = false;
        },

        keys() {
            return [...this.$refs.list.querySelectorAll('[data-key]')].map((row) => row.dataset.key);
        },

        keyAt(doc, target) {
            return this.keys().find((key) => doc.getElementById(key)?.contains(target)) ?? null;
        },

        /** Frames the chosen block in the page. A block that is not in the page yet is shown after the next refresh. */
        mark(scroll) {
            const doc = this.front?.contentDocument;
            if (!doc?.body) return;
            const block = this.outline(doc, this.$wire.selected, 'is-chosen');
            if (scroll && !block) this.scrollNext = true;
            if (!scroll || !block) return;
            const box = block.getBoundingClientRect();
            const height = this.front.contentWindow.innerHeight;
            if (box.top > height * 0.7 || box.bottom < height * 0.3) this.front.contentWindow.scrollBy({ top: box.top - 90, behavior: 'smooth' });
        },

        outline(doc, key, kind) {
            const block = key ? doc.getElementById(key) : null;
            let line = doc.querySelector(`.nsb-mark.${kind}`);
            if (!block) {
                line?.remove();
                return null;
            }
            if (!line) {
                line = doc.createElement('div');
                line.className = `nsb-mark ${kind}`;
                doc.documentElement.append(line);
            }
            const box = block.getBoundingClientRect();
            const view = doc.defaultView;
            Object.assign(line.style, { left: `${box.left + view.scrollX}px`, top: `${box.top + view.scrollY}px`, width: `${box.width}px`, height: `${box.height}px`, boxSizing: 'border-box' });
            return block;
        },

        // Saving

        touched() {
            this.dirty = true;
            clearTimeout(this.timer);
            this.timer = setTimeout(() => this.enqueue(() => this.flush()), 700);
        },

        discardInput() {
            clearTimeout(this.timer);
            this.dirty = false;
        },

        enqueue(task) {
            this.queue = this.queue.then(task, task);
            return this.queue;
        },

        /** Runs a server call whose changes to the form are the server's own, not typing. */
        async call(method, ...args) {
            this.acting++;
            try {
                await this.$wire[method](...args);
                await new Promise((done) => setTimeout(done));
            } finally {
                this.acting--;
            }
        },

        async flush() {
            clearTimeout(this.timer);
            if (!this.dirty) return;
            this.dirty = false;
            this.saving = true;
            try {
                await this.call('sync');
            } catch (error) {
                this.dirty = true;
                throw error;
            } finally {
                this.saving = false;
            }
        },

        /** Saves typed text first, so an action never works on an older version. */
        act(method, ...args) {
            return this.enqueue(async () => {
                await this.flush();
                const keeps = ['mountAction', 'move', 'sort', 'toggleVisible'].includes(method);
                if (this.$wire.invalid && !keeps && !confirm('Isian blok ini belum benar dan belum tersimpan. Lanjutkan tanpa menyimpannya?')) return;
                await this.call(method, ...args);
            });
        },

        pick(key) {
            this.tab = 'block';
            this.pane = 'form';
            if (key !== this.$wire.selected) this.act('select', key);
        },

        // Adding blocks

        openInserter() {
            this.query = '';
            this.$refs.inserter.showModal();
            this.$nextTick(() => this.$refs.query.focus());
        },

        matches(text) {
            return this.query.toLowerCase().split(/\s+/).every((word) => text.includes(word));
        },

        insert(definition) {
            this.$refs.inserter.close();
            this.tab = 'block';
            this.pane = 'form';
            this.act('insert', definition, this.$wire.selected);
        },

        // Leaving and previewing

        async openPreview() {
            // Opened before waiting, otherwise the browser blocks it as a pop-up.
            const page = window.open('', '_blank');
            await this.enqueue(() => this.flush());
            const url = await this.$wire.previewUrl(false);
            if (page) page.location = url;
            else location.href = url;
        },

        async leave(url) {
            await this.enqueue(() => this.flush());
            if (this.$wire.invalid && !confirm('Isian blok ini belum benar dan belum tersimpan. Tetap keluar?')) return;
            location.href = url;
        },

        shortcut(e) {
            if (!(e.ctrlKey || e.metaKey) || e.key.toLowerCase() !== 'z') return;
            // Inside a field the browser undoes the typing itself.
            if (e.target.closest?.('input, textarea, [contenteditable="true"], dialog')) return;
            e.preventDefault();
            this.act(e.shiftKey ? 'redo' : 'undo');
        },
    }));
});
