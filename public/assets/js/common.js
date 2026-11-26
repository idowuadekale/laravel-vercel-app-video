/* Shared by the public site and the admin: click-to-zoom on images, photo optimiser, offline notice. */
(function () {
    'use strict';

    // ---------- photo optimiser: resize + recompress in the browser before upload ----------
    async function compressImage(file, opts) {
        opts = Object.assign({ max: 1600, quality: 0.82, keepUnder: 350 * 1024 }, opts || {});
        if (!file || !/^image\/(jpeg|png|webp)$/.test(file.type)) return file;
        try {
            let bmp;
            try { bmp = await createImageBitmap(file, { imageOrientation: 'from-image' }); } catch (e) { bmp = await createImageBitmap(file); }
            const scale = Math.min(1, opts.max / Math.max(bmp.width, bmp.height));
            if (scale === 1 && file.size <= opts.keepUnder) return file;
            const w = Math.round(bmp.width * scale), h = Math.round(bmp.height * scale);
            const canvas = document.createElement('canvas');
            canvas.width = w; canvas.height = h;
            const ctx = canvas.getContext('2d');
            ctx.fillStyle = '#fff'; ctx.fillRect(0, 0, w, h);
            ctx.drawImage(bmp, 0, 0, w, h);
            const blob = await new Promise((resolve) => canvas.toBlob(resolve, 'image/jpeg', opts.quality));
            if (!blob || (scale === 1 && blob.size >= file.size)) return file;
            return new File([blob], file.name.replace(/\.[^.]+$/, '') + '.jpg', { type: 'image/jpeg', lastModified: Date.now() });
        } catch (e) {
            return file;
        }
    }
    window.compressImage = compressImage;

    const fmt = (b) => (b >= 1048576 ? (b / 1048576).toFixed(1) + ' MB' : Math.max(1, Math.round(b / 1024)) + ' KB');

    document.addEventListener('alpine:init', () => {
        // <input type="file"> with preview + automatic optimising
        Alpine.data('imageInput', (current) => ({
            preview: current || '', original: current || '', info: '', busy: false,
            async pick(e) {
                const input = e.target, file = input.files[0];
                if (!file) return;
                this.busy = true; this.info = 'Optimising photo...';
                const out = await compressImage(file);
                if (out !== file) {
                    try { const dt = new DataTransfer(); dt.items.add(out); input.files = dt.files; } catch (err) {}
                }
                this.preview = URL.createObjectURL(input.files[0]);
                this.info = 'Ready (' + fmt(input.files[0].size) + ')';
                this.busy = false;
            },
            reset(input) { input.value = ''; this.preview = this.original; this.info = ''; },
        }));
    });

    // ---------- click any image to view it full size ----------
    let box;
    const big = (src) => (src.indexOf('res.cloudinary.com') > -1 ? src.replace(/w_\d+/, 'w_1600') : src);
    function closeZoom() {
        if (!box) return;
        box.style.display = 'none';
        box.querySelector('img').removeAttribute('src');
        document.documentElement.style.overflow = '';
    }
    function openZoom(src, alt) {
        if (!box) {
            box = document.createElement('div');
            box.id = 'zoom-box';
            box.setAttribute('role', 'dialog');
            box.setAttribute('aria-modal', 'true');
            box.style.cssText = 'position:fixed;inset:0;z-index:100;display:none;align-items:center;justify-content:center;padding:1rem;background:rgba(14,16,49,.93);cursor:zoom-out';
            box.innerHTML = '<button type="button" aria-label="Close" style="position:absolute;top:1rem;right:1rem;width:2.75rem;height:2.75rem;border-radius:9999px;border:0;background:rgba(255,255,255,.14);color:#fff;font-size:1.6rem;line-height:1;cursor:pointer">&times;</button>' +
                '<img alt="" style="max-width:100%;max-height:88vh;border-radius:1rem;box-shadow:0 25px 50px rgba(0,0,0,.5);object-fit:contain"><p style="position:absolute;left:0;right:0;bottom:1rem;margin:0;padding:0 1rem;text-align:center;color:rgba(255,255,255,.85);font:500 .9rem Inter,system-ui,sans-serif"></p>';
            document.body.appendChild(box);
            box.addEventListener('click', closeZoom);
        }
        const img = box.querySelector('img');
        img.src = big(src); img.alt = alt || '';
        box.querySelector('p').textContent = alt || '';
        box.style.display = 'flex';
        document.documentElement.style.overflow = 'hidden';
    }
    document.addEventListener('click', (e) => {
        const img = e.target.closest && e.target.closest('img');
        if (!img || img.closest('a, button, [data-nozoom], #zoom-box, header, footer, nav')) return;
        if (img.naturalWidth && img.naturalWidth < 48) return;
        if (/lasu_cns_logo|favicon|\/icons\//.test(img.currentSrc || img.src)) return;
        openZoom(img.currentSrc || img.src, img.alt);
    });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeZoom(); });

    // ---------- offline / back online notice ----------
    let note;
    function notice(text, color, autoHide) {
        if (!note) {
            note = document.createElement('div');
            note.setAttribute('role', 'status');
            note.style.cssText = 'position:fixed;left:50%;bottom:1.25rem;transform:translateX(-50%);z-index:90;padding:.6rem 1.1rem;border-radius:9999px;font:600 .85rem Inter,system-ui,sans-serif;color:#fff;box-shadow:0 10px 25px rgba(0,0,0,.25)';
            document.body.appendChild(note);
        }
        note.textContent = text; note.style.background = color; note.style.display = 'block';
        if (autoHide) setTimeout(() => { note.style.display = 'none'; }, 2500);
    }
    window.addEventListener('offline', () => notice('You are offline. Pages you opened before still work.', '#c22022'));
    window.addEventListener('online', () => notice('Back online', '#059669', true));
    document.addEventListener('DOMContentLoaded', () => { if (!navigator.onLine) notice('You are offline. Pages you opened before still work.', '#c22022'); });
})();
