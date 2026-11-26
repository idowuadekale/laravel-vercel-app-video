{{-- Registers the service worker. No automatic page reload: an updated worker simply takes over on the next page load. --}}
<script>
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', () => {
            navigator.serviceWorker.register('/serviceworker.js', { updateViaCache: 'none' }).then((reg) => {
                reg.update();
                reg.addEventListener('updatefound', () => {
                    const worker = reg.installing;
                    if (!worker) return;
                    worker.addEventListener('statechange', () => {
                        if (worker.state === 'installed' && navigator.serviceWorker.controller) {
                            worker.postMessage({ type: 'SKIP_WAITING' });
                        }
                    });
                });
            }).catch(() => {});
        });
    }
</script>
