document.addEventListener('alpine:init', () => {
    const pad = (n) => String(n).padStart(2, '0');

    // <div x-data="countdown('2026-12-05T17:00:00+01:00')"> d / h / m / s / live
    Alpine.data('countdown', (iso) => ({
        target: iso ? new Date(iso).getTime() : 0,
        d: '00', h: '00', m: '00', s: '00', live: false, timer: null,
        init() {
            this.tick();
            this.timer = setInterval(() => this.tick(), 1000);
        },
        tick() {
            const diff = this.target - Date.now();
            if (!this.target || diff <= 0) {
                this.live = !!this.target;
                this.d = this.h = this.m = this.s = '00';
                clearInterval(this.timer);
                return;
            }
            this.d = pad(Math.floor(diff / 864e5));
            this.h = pad(Math.floor((diff % 864e5) / 36e5));
            this.m = pad(Math.floor((diff % 36e5) / 6e4));
            this.s = pad(Math.floor((diff % 6e4) / 1e3));
        },
    }));

    // Share button: native share sheet on phones, copy-link everywhere else
    Alpine.data('share', (payload) => ({
        done: false,
        async go() {
            if (navigator.share) {
                try { await navigator.share(payload); } catch (e) {}
                return;
            }
            try {
                await navigator.clipboard.writeText(payload.url);
                this.done = true;
                setTimeout(() => (this.done = false), 2000);
            } catch (e) {}
        },
    }));

    // Horizontal card carousel: buttons + gentle auto-scroll (pauses on hover/touch/focus, respects reduced motion)
    Alpine.data('carousel', (interval = 5500) => ({
        paused: false, timer: null,
        init() {
            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
            this.timer = setInterval(() => { if (!this.paused && document.visibilityState === 'visible') this.next(); }, interval);
        },
        destroy() { clearInterval(this.timer); },
        step() {
            const t = this.$refs.track, first = t.firstElementChild;
            if (!first) return t.clientWidth;
            const gap = parseFloat(getComputedStyle(t).columnGap || getComputedStyle(t).gap || 0) || 0;
            return first.getBoundingClientRect().width + gap;
        },
        next() {
            const t = this.$refs.track;
            if (t.scrollLeft + t.clientWidth >= t.scrollWidth - 4) t.scrollTo({ left: 0, behavior: 'smooth' });
            else t.scrollBy({ left: this.step(), behavior: 'smooth' });
        },
        prev() {
            const t = this.$refs.track;
            if (t.scrollLeft <= 4) t.scrollTo({ left: t.scrollWidth, behavior: 'smooth' });
            else t.scrollBy({ left: -this.step(), behavior: 'smooth' });
        },
    }));

    // Share: native share sheet on phones, a small menu (WhatsApp, Facebook, X, Telegram, copy) elsewhere
    Alpine.data('shareMenu', (p) => ({
        open: false, done: false,
        get wa() { return 'https://wa.me/?text=' + encodeURIComponent(p.title + ' ' + p.url); },
        get fb() { return 'https://www.facebook.com/sharer/sharer.php?u=' + encodeURIComponent(p.url); },
        get tw() { return 'https://twitter.com/intent/tweet?text=' + encodeURIComponent(p.title) + '&url=' + encodeURIComponent(p.url); },
        get tg() { return 'https://t.me/share/url?url=' + encodeURIComponent(p.url) + '&text=' + encodeURIComponent(p.title); },
        async go() {
            if (navigator.share) { try { await navigator.share(p); } catch (e) {} return; }
            this.open = !this.open;
        },
        async copy() {
            try { await navigator.clipboard.writeText(p.url); this.done = true; this.open = false; setTimeout(() => (this.done = false), 2000); } catch (e) {}
        },
    }));

    // Latest announcements popup: shown once per day (same storage key as before)
    Alpine.data('announcementPopup', (count) => ({
        open: false, i: 0, count,
        init() {
            const key = 'announcementShownToday', today = new Date().toDateString();
            try {
                if (localStorage.getItem(key) !== today) {
                    setTimeout(() => { this.open = true; localStorage.setItem(key, today); }, 2000);
                }
            } catch (e) {}
        },
        next() { this.i = (this.i + 1) % this.count; },
        prev() { this.i = (this.i - 1 + this.count) % this.count; },
    }));
});

// Reveal-on-scroll
(function () {
    const els = document.querySelectorAll('.reveal');
    if (!('IntersectionObserver' in window)) { els.forEach((e) => e.classList.add('is-visible')); return; }
    const io = new IntersectionObserver((entries) => {
        entries.forEach((en) => { if (en.isIntersecting) { en.target.classList.add('is-visible'); io.unobserve(en.target); } });
    }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
    els.forEach((e) => io.observe(e));
})();

// "Install the app" button: appears only when the browser says the site is installable
(function () {
    let deferred = null;
    const buttons = () => document.querySelectorAll('[data-install]');
    window.addEventListener('beforeinstallprompt', (e) => {
        e.preventDefault();
        deferred = e;
        buttons().forEach((b) => b.classList.remove('hidden'));
    });
    document.addEventListener('click', async (e) => {
        if (!deferred || !e.target.closest('[data-install]')) return;
        deferred.prompt();
        await deferred.userChoice;
        deferred = null;
        buttons().forEach((b) => b.classList.add('hidden'));
    });
    window.addEventListener('appinstalled', () => buttons().forEach((b) => b.classList.add('hidden')));
})();
