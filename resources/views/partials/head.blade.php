<meta name="csrf-token" content="{{ csrf_token() }}">
<title>{{ $title ?? 'Key Studio - Creative Universe' }}</title>
@verbatim

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">


<meta name="description" content="Key Studio Creative Hub - Ekosistem platform digital inovatif. Menyediakan portofolio, direktori talenta kreator.">
<meta name="keywords" content="keystudio, portofolio, kreator, karya, kreasi digital">







<meta name="theme-color" content="#0b0c10">
<link rel="manifest" href="/manifest.json">
<link rel="apple-touch-icon" href="/images/keystudio.png">
<link rel="icon" href="/images/keystudio.svg" type="image/svg+xml">
<link href="https://api.fontshare.com/v2/css?f[]=clash-display@400,500,600,700&f[]=outfit@300,400,500,700,900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<script src="https://cdn.tailwindcss.com?plugins=typography"></script>
<script>
tailwind.config = {
theme: {
extend: {
fontFamily: {
sans: ['"Outfit"', 'sans-serif'],
display: ['"Clash Display"', 'sans-serif'],
},
colors: {
'z-black': '#09090b',
'z-white': '#ffffff',
'z-red': '#FF3333',       
'z-blue': '#3366FF',      
'z-yellow': '#FFCC00',    
'z-gray': '#F4F4F5',
'z-green': '#22c55e',
},
boxShadow: {
'hard': '4px 4px 0px 0px #000000',
'hard-hover': '6px 6px 0px 0px #000000',
'hard-sm': '2px 2px 0px 0px #000000',
},
animation: {
'walk-screen': 'walkScreen 30s linear infinite',
'pop': 'pop 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275)',
'slide-in': 'slideIn 0.3s ease-out forwards',
},
keyframes: {
walkScreen: {
'0%': { transform: 'translateX(-50px) scaleX(1)' },
'45%': { transform: 'translateX(100vw) scaleX(1)' },
'50%': { transform: 'translateX(100vw) scaleX(-1)' },
'95%': { transform: 'translateX(-50px) scaleX(-1)' },
'100%': { transform: 'translateX(-50px) scaleX(1)' },
},
pop: {
'0%': { transform: 'scale(0.9)' },
'100%': { transform: 'scale(1)' },
},
slideIn: {
'0%': { transform: 'translateX(100%)', opacity: '0' },
'100%': { transform: 'translateX(0)', opacity: '1' },
}
}
}
}
}
</script>
<style>
body { background-color: #ffffff; color: #09090b; overflow-x: hidden; }
.bg-tech {
background-image: radial-gradient(#d4d4d4 1px, transparent 1px);
background-size: 24px 24px;
position: fixed; inset: 0; z-index: -1; opacity: 0.5;
}
.hide-scrollbar::-webkit-scrollbar { display: none; }
.hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
[x-cloak] { display: none !important; }
/* Mobile menu smooth transition */
.mobile-menu-enter { animation: slideDown 0.25s ease-out forwards; }
@keyframes slideDown {
from { opacity: 0; transform: translateY(-12px); }
to   { opacity: 1; transform: translateY(0); }
}
</style>
<style>
.hide-scrollbar::-webkit-scrollbar { display: none; }
.hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
@keyframes marquee { 0% { transform: translateX(0); } 100% { transform: translateX(-50%); } }
.animate-marquee { animation: marquee 40s linear infinite; }
@keyframes marquee-fast { 0% { transform: translateX(0); } 100% { transform: translateX(-50%); } }
.animate-marquee-fast { animation: marquee-fast 20s linear infinite; }
@keyframes float { 0%, 100% { transform: translateY(0px) rotate(0deg); } 50% { transform: translateY(-15px) rotate(2deg); } }
.animate-float { animation: float 6s ease-in-out infinite; }
.shadow-hard { box-shadow: 8px 8px 0px 0px #000; }
.shadow-hard-hover:hover { box-shadow: 12px 12px 0px 0px #000; transform: translate(-4px, -4px); }
.bg-grid-pattern { background-image: radial-gradient(#000 1.5px, transparent 1.5px); background-size: 32px 32px; }
.text-outline { -webkit-text-stroke: 2px black; color: transparent; }
</style>



@endverbatim
