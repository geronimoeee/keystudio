<!DOCTYPE html>
<html lang="id" class="scroll-smooth overflow-x-hidden">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @include('partials.head')
    @livewireStyles
    {{-- Last, so Tailwind wins from the styles above it. --}}
    @vite('resources/css/app.css')
</head>

<body
    class="flex flex-col min-h-screen relative selection:bg-z-yellow selection:text-black overflow-x-hidden w-full @yield('body')">
    <div class="bg-tech"></div>
    <div class="fixed bottom-0 left-0 h-24 z-[50] pointer-events-none animate-walk-screen w-auto opacity-100">
        <img src="/images/animwalk.gif" alt="Key Animation" class="h-full w-auto object-contain drop-shadow-md"
            onerror="this.style.display='none'">
    </div>
    @hasSection('topbar')
        @yield('topbar')
    @else
        @include('partials.nav')
    @endif
    @if (session('ok'))
        <div class="bg-lime-400 border-b-4 border-black px-4 py-3 font-black text-sm uppercase text-center">
            {{ session('ok') }}</div>
    @endif
    <main class="flex-grow @yield('main')">
        @yield('content')
    </main>
    @hasSection('footer')
        @yield('footer')
    @else
        @include('partials.footer')
    @endif
    <livewire:global-search />
    @include('partials.a11y')
    @livewireScripts
    @include('partials.kontur')
    @include('partials.install')
</body>

</html>
