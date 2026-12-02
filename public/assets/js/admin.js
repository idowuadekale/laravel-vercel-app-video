document.addEventListener('alpine:init', () => {
    // Rich text field (Quill). Writes clean HTML into the hidden input; blocks submit when required + empty.
    Alpine.data('richEditor', (initial = '', required = false) => ({
        q: null,
        error: false,
        init() {
            this.q = new Quill(this.$refs.editor, {
                theme: 'snow',
                placeholder: 'Type your content here...',
                modules: { toolbar: [['bold', 'italic', 'underline'], ['link'], ['clean']] },
            });
            if (initial) this.q.clipboard.dangerouslyPasteHTML(initial);

            const sync = () => {
                const has = this.q.getText().trim().length > 0;
                this.$refs.input.value = has ? this.q.root.innerHTML : '';
                if (has) this.error = false;
            };
            this.q.on('text-change', sync);
            sync();

            const form = this.$el.closest('form');
            if (form && required) {
                form.addEventListener('submit', (e) => {
                    if (!this.$refs.input.value) {
                        e.preventDefault();
                        this.error = true;
                        this.$el.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }
                });
            }
        },
    }));

    // Newsletter sender: calls the server in small batches until everyone has been emailed (resumable, never duplicates)
    Alpine.data('newsletterSender', (cfg) => ({
        open: false, phase: 'confirm', total: cfg.total, sent: cfg.sent, failed: 0, error: '', running: false,
        get remaining() { return Math.max(0, this.total - this.sent - this.failed); },
        get pct() { return this.total ? Math.min(100, Math.round(((this.sent + this.failed) / this.total) * 100)) : 100; },
        close() {
            if (this.running) return;
            const reload = this.phase === 'done';
            this.open = false;
            if (reload) location.reload();
        },
        async post(url) {
            const res = await fetch(url, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content, Accept: 'application/json' },
            });
            if (!res.ok) throw new Error('Server error (' + res.status + ')');
            return res.json();
        },
        async start() {
            this.phase = 'sending'; this.running = true; this.error = '';
            try {
                while (true) {
                    const d = await this.post(cfg.url);
                    this.total = d.total; this.sent = d.sent; this.failed = d.failed;
                    if (d.remaining <= 0) break;
                    if (d.processed === 0) throw new Error('No progress was made');
                }
                this.phase = 'done';
            } catch (e) {
                this.error = (e.message || 'Network problem') + '. Press Resume to continue where it stopped.';
                this.phase = 'paused';
            }
            this.running = false;
        },
        async retry() {
            try { await this.post(cfg.retryUrl); this.failed = 0; await this.start(); }
            catch (e) { this.error = e.message; this.phase = 'paused'; }
        },
    }));

    // QR code box for a program's check-in link (needs qr.js)
    Alpine.data('qrBox', (url, slug) => ({
        svg: '', big: '', copied: false,
        init() {
            if (window.QR) {
                this.svg = QR.svg(url, { size: 224, margin: 2 });
                this.big = QR.svg(url, { size: 448, margin: 2 });
            }
        },
        async copy() {
            try { await navigator.clipboard.writeText(url); this.copied = true; setTimeout(() => (this.copied = false), 2000); } catch (e) {}
        },
        print() { window.print(); },
        download() {
            if (!window.QR) return;
            const img = new Image();
            img.onload = () => {
                const c = document.createElement('canvas');
                c.width = c.height = 1024;
                const g = c.getContext('2d');
                g.fillStyle = '#fff';
                g.fillRect(0, 0, 1024, 1024);
                g.drawImage(img, 0, 0, 1024, 1024);
                c.toBlob((blob) => {
                    const a = document.createElement('a');
                    a.href = URL.createObjectURL(blob);
                    a.download = 'checkin-qr-' + slug + '.png';
                    a.click();
                    setTimeout(() => URL.revokeObjectURL(a.href), 1000);
                });
            };
            img.src = 'data:image/svg+xml;charset=utf-8,' + encodeURIComponent(QR.svg(url, { size: 1024, margin: 4 }));
        },
    }));

    // Filters without page reloads: wrap a filter form (x-ref="form") and a #live-results area in x-data="liveList()".
    // Text searches start after 3 letters; selects and dates apply at once; pagination links load in place.
    Alpine.data('liveList', () => ({
        loading: false,
        onInput(e) {
            const el = e.target;
            if (el.matches('input[type=search], input[type=text]')) {
                const len = el.value.trim().length;
                if (len > 0 && len < 3) return;
            }
            this.run();
        },
        onChange(e) {
            if (e.target.matches('select, input[type=date], input[type=checkbox]')) this.run();
        },
        async run(url) {
            const form = this.$refs.form;
            if (!url) {
                const params = new URLSearchParams(new FormData(form));
                [...params.keys()].forEach((k) => { if (!params.get(k)) params.delete(k); });
                const qs = params.toString();
                url = form.getAttribute('action') + (qs ? '?' + qs : '');
            }
            this.loading = true;
            try {
                const res = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
                const doc = new DOMParser().parseFromString(await res.text(), 'text/html');
                const fresh = doc.querySelector('#live-results');
                if (fresh) {
                    document.querySelector('#live-results').innerHTML = fresh.innerHTML;
                    history.replaceState(null, '', url);
                }
            } catch (e) { /* keep the current list */ }
            this.loading = false;
        },
        link(e) {
            const a = e.target.closest('a');
            if (!a || !a.closest('#live-results') || a.target === '_blank' || a.hasAttribute('data-nolive')) return;
            const u = new URL(a.href, location.origin);
            if (u.origin !== location.origin || u.pathname !== location.pathname) return;
            e.preventDefault();
            this.run(u.href);
        },
    }));

    // Unsplash image picker (searches through our own endpoint, the API key stays on the server)
    Alpine.data('unsplashPicker', (cfg) => ({
        open: false, q: '', loading: false, error: '', results: [],
        url: cfg.value || '', preview: cfg.preview || '',
        async search() {
            if (!this.q.trim()) return;
            this.loading = true; this.error = '';
            try {
                const res = await fetch(cfg.endpoint + '?q=' + encodeURIComponent(this.q), { headers: { Accept: 'application/json' } });
                const data = await res.json();
                if (!res.ok) throw new Error(data.error || 'Search failed');
                this.results = data.results;
                if (!data.results.length) this.error = 'No images found. Try another word.';
            } catch (e) {
                this.error = e.message || 'Could not reach the image service.';
            }
            this.loading = false;
        },
        pick(img) { this.url = img.url; this.preview = img.thumb; this.open = false; },
        clear() { this.url = ''; this.preview = ''; },
    }));
});
