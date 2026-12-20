@verbatim
<div x-data="accessibilityWidget()" 
x-ref="widget"
:style="widgetStyle"
class="fixed bottom-6 left-6 z-[9999]"
@resize.window.debounce.100ms="clampPosition"
@mousemove.window="doDrag"
@mouseup.window="stopDrag"
@touchmove.window="doDrag"
@touchend.window="stopDrag">
<button @mousedown="startDrag"
@touchstart="startDrag"
@click="toggleMenu"
class="w-12 h-12 bg-blue-600 text-white rounded-full border-[3px] border-black flex items-center justify-center shadow-[3px_3px_0px_0px_#000] hover:-translate-y-1 hover:shadow-[5px_5px_0px_0px_#000] transition-all cursor-grab active:cursor-grabbing"
aria-label="Menu Aksesibilitas"
title="Menu Aksesibilitas">
<i class="fa-solid fa-wheelchair text-xl"></i>
</button>
<div x-show="open" x-cloak 
@click.away="open = false"
x-transition:enter="transition ease-out duration-200"
x-transition:enter-start="opacity-0 scale-95"
x-transition:enter-end="opacity-100 scale-100"
x-transition:leave="transition ease-in duration-150"
x-transition:leave-start="opacity-100 scale-100"
x-transition:leave-end="opacity-0 scale-95"
class="fixed top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-[90%] max-w-sm bg-white text-black border-4 border-black shadow-[8px_8px_0px_0px_#000] p-4 sm:p-6 flex flex-col gap-4 z-[10000]">
<div class="flex items-center justify-between border-b-4 border-black pb-2 mb-2">
<h3 class="font-black uppercase text-lg">Aksesibilitas</h3>
<button @click="open = false" class="text-xl hover:text-red-500 font-black"><i class="fa-solid fa-xmark"></i></button>
</div>
<label class="flex items-center justify-between cursor-pointer group">
<span class="font-bold text-sm group-hover:text-blue-600 uppercase flex items-center gap-2"><i class="fa-solid fa-magnifying-glass"></i> Perbesar Teks</span>
<div class="relative">
<input type="checkbox" x-model="settings.largeText" @change="applySettings()" class="sr-only">
<div class="block bg-gray-300 w-10 h-6 rounded-full border-2 border-black" :class="settings.largeText ? 'bg-lime-400' : ''"></div>
<div class="dot absolute left-1 top-1 bg-white w-4 h-4 rounded-full transition transform border-2 border-black" :class="settings.largeText ? 'translate-x-4' : ''"></div>
</div>
</label>
<label class="flex items-center justify-between cursor-pointer group">
<span class="font-bold text-sm group-hover:text-blue-600 uppercase flex items-center gap-2"><i class="fa-solid fa-circle-half-stroke"></i> Kontras Tinggi</span>
<div class="relative">
<input type="checkbox" x-model="settings.highContrast" @change="applySettings()" class="sr-only">
<div class="block bg-gray-300 w-10 h-6 rounded-full border-2 border-black" :class="settings.highContrast ? 'bg-lime-400' : ''"></div>
<div class="dot absolute left-1 top-1 bg-white w-4 h-4 rounded-full transition transform border-2 border-black" :class="settings.highContrast ? 'translate-x-4' : ''"></div>
</div>
</label>
<label class="flex items-center justify-between cursor-pointer group">
<span class="font-bold text-sm group-hover:text-blue-600 uppercase flex items-center gap-2"><i class="fa-solid fa-font"></i> Ramah Disleksia</span>
<div class="relative">
<input type="checkbox" x-model="settings.dyslexiaFont" @change="applySettings()" class="sr-only">
<div class="block bg-gray-300 w-10 h-6 rounded-full border-2 border-black" :class="settings.dyslexiaFont ? 'bg-lime-400' : ''"></div>
<div class="dot absolute left-1 top-1 bg-white w-4 h-4 rounded-full transition transform border-2 border-black" :class="settings.dyslexiaFont ? 'translate-x-4' : ''"></div>
</div>
</label>
<label class="flex items-center justify-between cursor-pointer group">
<span class="font-bold text-sm group-hover:text-blue-600 uppercase flex items-center gap-2"><i class="fa-solid fa-link"></i> Sorot Tautan</span>
<div class="relative">
<input type="checkbox" x-model="settings.highlightLinks" @change="applySettings()" class="sr-only">
<div class="block bg-gray-300 w-10 h-6 rounded-full border-2 border-black" :class="settings.highlightLinks ? 'bg-lime-400' : ''"></div>
<div class="dot absolute left-1 top-1 bg-white w-4 h-4 rounded-full transition transform border-2 border-black" :class="settings.highlightLinks ? 'translate-x-4' : ''"></div>
</div>
</label>
<label class="flex items-center justify-between cursor-pointer group">
<span class="font-bold text-sm group-hover:text-blue-600 uppercase flex items-center gap-2"><i class="fa-solid fa-volume-high"></i> Pembaca Layar</span>
<div class="relative">
<input type="checkbox" x-model="settings.textToSpeech" @change="applySettings()" class="sr-only">
<div class="block bg-gray-300 w-10 h-6 rounded-full border-2 border-black" :class="settings.textToSpeech ? 'bg-lime-400' : ''"></div>
<div class="dot absolute left-1 top-1 bg-white w-4 h-4 rounded-full transition transform border-2 border-black" :class="settings.textToSpeech ? 'translate-x-4' : ''"></div>
</div>
</label>
<div class="mt-2 text-xs text-gray-500 text-center font-bold">
Key Studio Inklusif
</div>
</div>
</div>
<script>
function accessibilityWidget() {
return {
open: false,
pos: { x: null, y: null },
dragging: false,
moved: false,
startX: 0, startY: 0,
startPosX: 0, startPosY: 0,
settings: {
largeText: false,
highContrast: false,
dyslexiaFont: false,
highlightLinks: false,
textToSpeech: false
},
init() {
const stored = localStorage.getItem('a11ySettings');
if (stored) {
this.settings = JSON.parse(stored);
}
const storedPos = localStorage.getItem('a11yPosition');
if (storedPos) {
this.pos = JSON.parse(storedPos);
// Gunakan setTimeout agar DOM/widget sudah ter-render sebelum kalkulasi
setTimeout(() => this.clampPosition(), 50);
}
this.applySettings();
},
clampPosition() {
if (this.pos.x === null || this.pos.y === null || !this.$refs.widget) return;
const btnWidth = this.$refs.widget.offsetWidth || 56;
const btnHeight = this.$refs.widget.offsetHeight || 56;
const maxX = window.innerWidth - btnWidth;
const maxY = window.innerHeight - btnHeight;
let originalX = this.pos.x;
let originalY = this.pos.y;
this.pos.x = Math.max(0, Math.min(this.pos.x, maxX));
this.pos.y = Math.max(0, Math.min(this.pos.y, maxY));
// Simpan ulang jika posisi bergeser (karena resize)
if (originalX !== this.pos.x || originalY !== this.pos.y) {
localStorage.setItem('a11yPosition', JSON.stringify(this.pos));
}
},
get widgetStyle() {
if (this.pos.x !== null && this.pos.y !== null) {
return `left: ${this.pos.x}px; top: ${this.pos.y}px; bottom: auto; right: auto;`;
}
return '';
},
startDrag(e) {
this.dragging = true;
this.moved = false;
const clientX = e.clientX || (e.touches && e.touches[0].clientX);
const clientY = e.clientY || (e.touches && e.touches[0].clientY);
this.startX = clientX;
this.startY = clientY;
const rect = this.$refs.widget.getBoundingClientRect();
this.startPosX = rect.left;
this.startPosY = rect.top;
},
doDrag(e) {
if (!this.dragging) return;
const clientX = e.clientX || (e.touches && e.touches[0].clientX);
const clientY = e.clientY || (e.touches && e.touches[0].clientY);
const dx = clientX - this.startX;
const dy = clientY - this.startY;
// Set moved to true if dragged more than 3px
if (Math.abs(dx) > 3 || Math.abs(dy) > 3) {
this.moved = true;
}
let newX = this.startPosX + dx;
let newY = this.startPosY + dy;
// Boundary check
const maxX = window.innerWidth - this.$refs.widget.offsetWidth;
const maxY = window.innerHeight - this.$refs.widget.offsetHeight;
this.pos.x = Math.max(0, Math.min(newX, maxX));
this.pos.y = Math.max(0, Math.min(newY, maxY));
},
stopDrag() {
if (this.dragging) {
this.dragging = false;
if (this.moved) {
localStorage.setItem('a11yPosition', JSON.stringify(this.pos));
}
}
},
toggleMenu() {
if (!this.moved) {
this.open = !this.open;
}
},
applySettings() {
localStorage.setItem('a11ySettings', JSON.stringify(this.settings));
const html = document.documentElement;
this.settings.largeText ? html.classList.add('a11y-large-text') : html.classList.remove('a11y-large-text');
this.settings.highContrast ? html.classList.add('a11y-high-contrast') : html.classList.remove('a11y-high-contrast');
this.settings.dyslexiaFont ? html.classList.add('a11y-dyslexia') : html.classList.remove('a11y-dyslexia');
this.settings.highlightLinks ? html.classList.add('a11y-highlight-links') : html.classList.remove('a11y-highlight-links');
}
}
}
// Auto-apply on page load before Alpine initializes to prevent FOUC
(function() {
const stored = localStorage.getItem('a11ySettings');
if (stored) {
const settings = JSON.parse(stored);
const html = document.documentElement;
if(settings.largeText) html.classList.add('a11y-large-text');
if(settings.highContrast) html.classList.add('a11y-high-contrast');
if(settings.dyslexiaFont) html.classList.add('a11y-dyslexia');
if(settings.highlightLinks) html.classList.add('a11y-highlight-links');
}
})();
// Global Web Speech API Handler untuk Text-to-Speech
let a11yTtsTimeout = null;
document.addEventListener('mouseover', (e) => {
const stored = localStorage.getItem('a11ySettings');
if (!stored) return;
const settings = JSON.parse(stored);
if (!settings.textToSpeech) return;
// Target elemen yang berisi teks logis untuk dibaca
const target = e.target.closest('h1, h2, h3, h4, h5, h6, p, span, a, button, li, label, th, td');
if (!target) return;
// Ambil teks tanpa tag HTML (dan hilangkan space kosong)
const text = target.innerText || target.textContent;
if (!text || text.trim().length < 2) return;
// Debounce agar tidak menumpuk suara saat cursor bergerak cepat
clearTimeout(a11yTtsTimeout);
a11yTtsTimeout = setTimeout(() => {
window.speechSynthesis.cancel(); // Hentikan suara sebelumnya
const utterance = new SpeechSynthesisUtterance(text.trim());
utterance.lang = 'id-ID';
utterance.rate = 0.9; // Sedikit diperlambat agar jelas untuk disabilitas
window.speechSynthesis.speak(utterance);
}, 500); // Harus hover selama 0.5 detik
});
document.addEventListener('mouseout', () => {
clearTimeout(a11yTtsTimeout); // Batalkan pembacaan jika cursor pergi sebelum 0.5 detik
});
</script>
<style>
/* Accessibility Overrides */
html.a11y-large-text {
font-size: 115% !important;
}
html.a11y-high-contrast {
filter: contrast(130%) saturate(120%) !important;
}
html.a11y-dyslexia *:not(i):not(svg):not(.fa):not(.fa-solid):not(.fa-brands) {
font-family: 'Arial', 'Helvetica', 'Verdana', sans-serif !important;
letter-spacing: 0.12em !important;
word-spacing: 0.16em !important;
line-height: 1.5 !important;
}
html.a11y-highlight-links a {
text-decoration: underline !important;
text-decoration-thickness: 3px !important;
text-decoration-color: #FFD600 !important;
}
html.a11y-highlight-links a:hover {
background-color: #000 !important;
color: #FFD600 !important;
}
</style>
@endverbatim