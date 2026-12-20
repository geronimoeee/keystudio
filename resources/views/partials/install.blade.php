<div x-data="pwaInstall" x-show="canInstall" x-transition class="fixed bottom-6 left-1/2 -translate-x-1/2 z-[100] md:hidden w-11/12 max-w-sm" x-cloak>
<div class="bg-z-yellow border-2 border-black shadow-hard p-3 flex items-center justify-between gap-3 rounded-lg">
<div class="flex items-center gap-3">
<div class="w-10 h-10 bg-black flex items-center justify-center border border-black shadow-hard-sm shrink-0"><img src="/images/keystudio.svg" class="w-6 h-6 object-contain" alt="Logo"></div>
<div>
<h4 class="font-black uppercase text-sm leading-none mb-1">Install Aplikasi</h4>
<p class="text-[10px] font-bold text-gray-800 leading-tight">Akses lebih cepat &amp; ringan!</p>
</div>
</div>
<div class="flex items-center gap-1 shrink-0">
<button type="button" @click="installApp" class="bg-black text-white px-3 py-2 font-black text-xs uppercase hover:-translate-y-0.5 hover:shadow-hard-sm transition-all">Install</button>
<button type="button" @click="dismiss" class="text-black font-black w-7 h-7 flex items-center justify-center hover:bg-black hover:text-white transition-colors rounded-full" title="Tutup"><i class="fa-solid fa-xmark"></i></button>
</div>
</div>
</div>
@verbatim
<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('pwaInstall', () => ({
        deferredPrompt: null,
        canInstall: false,
        init() {
            if (sessionStorage.getItem('pwa_dismissed') === 'true') return;
            window.addEventListener('beforeinstallprompt', (e) => {
                e.preventDefault();
                this.deferredPrompt = e;
                this.canInstall = true;
            });
            window.addEventListener('appinstalled', () => { this.canInstall = false; this.deferredPrompt = null; });
        },
        async installApp() {
            if (!this.deferredPrompt) return;
            this.deferredPrompt.prompt();
            const { outcome } = await this.deferredPrompt.userChoice;
            if (outcome === 'accepted') this.canInstall = false;
            this.deferredPrompt = null;
        },
        dismiss() {
            this.canInstall = false;
            sessionStorage.setItem('pwa_dismissed', 'true');
        },
    }));
});
if ('serviceWorker' in navigator) navigator.serviceWorker.register('/sw.js');
</script>
@endverbatim
