<style>
.garis-kontur { position: absolute; inset: 0; width: 100%; height: 100%; pointer-events: none; }
.kontur-latar { position: fixed; inset: -15%; z-index: -1; pointer-events: none; }
.kontur-latar canvas { animation: kontur 70s ease-in-out infinite alternate; }
@keyframes kontur { from { transform: translate3d(-3%, -2%, 0) rotate(-1.5deg); } to { transform: translate3d(3%, 2%, 0) rotate(1.5deg) scale(1.05); } }
@media (prefers-reduced-motion: reduce) { .kontur-latar canvas { animation: none; } }
/* a section with its own colour draws its lines above that colour and below its content */
.kontur-isi { isolation: isolate; }
.kontur-isi > .garis-kontur { z-index: -1; }
/* page wrappers let the shared layer through */
main .min-h-screen { background-color: transparent !important; }
.bg-tech { display: none; }
</style>
<script src="/js/kontur.js"></script>
<script>
(function () {
  var gelap = 'rgba(20,22,12,.12)', terang = 'rgba(255,255,255,.13)';
  function warnaUntuk(css) {
    var n = css.match(/[\d.]+/g);
    if (!n || (n.length > 3 && +n[3] < 0.6)) return null;
    return 0.299 * n[0] + 0.587 * n[1] + 0.114 * n[2] < 110 ? terang : gelap;
  }
  var latar = document.createElement('div');
  latar.className = 'kontur-latar';
  latar.setAttribute('aria-hidden', 'true');
  var badan = getComputedStyle(document.body);
  if (badan.backgroundColor === 'rgb(255, 255, 255)') {
    document.body.insertBefore(latar, document.body.firstChild);
    window.garisKontur(latar, { warna: gelap });
  } else {
    // full-colour pages such as login
    document.body.style.position = 'relative';
    document.body.classList.add('kontur-isi');
    window.garisKontur(document.body, { warna: warnaUntuk(badan.backgroundColor) || gelap });
  }
  document.querySelectorAll('main section, main section div, footer').forEach(function (el) {
    var gaya = getComputedStyle(el), warna = warnaUntuk(gaya.backgroundColor);
    // big coloured areas only: not cards (boxed on both sides), not anything Livewire redraws
    if (!warna || el.closest('[wire\\:id], article') || el.offsetHeight < 280 || el.offsetWidth < innerWidth * 0.4) return;
    if (parseFloat(gaya.borderLeftWidth) && parseFloat(gaya.borderRightWidth)) return;
    if (gaya.position === 'static') el.style.position = 'relative';
    el.classList.add('kontur-isi');
    window.garisKontur(el, { warna: warna });
  });
})();
</script>
