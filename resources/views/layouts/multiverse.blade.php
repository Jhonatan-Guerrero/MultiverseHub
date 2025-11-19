<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Multiverse Hub')</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'mv-bg': '#020617',
                        'mv-panel': '#020617',
                        'mv-panel-soft': '#0b1120',
                        'mv-accent': '#f97316',
                        'mv-accent-soft': '#fb923c',
                        'mv-accent-alt': '#38bdf8',
                    },
                    boxShadow: {
                        'mv-card': '0 18px 45px rgba(0,0,0,0.8)',
                    }
                }
            }
        }
    </script>
</head>

<body class="bg-mv-bg text-slate-100 min-h-screen flex flex-col">

    {{-- HEADER --}}
    <header class="sticky top-0 z-50 bg-gradient-to-b from-black/90 via-mv-panel-soft/95 to-transparent border-b border-slate-800">
        <div class="max-w-7xl mx-auto px-4 py-3 flex items-center justify-between gap-4">
            {{-- Logo --}}
            <a href="{{ route('multiverse.home') }}" class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-mv-accent to-mv-accent-alt flex items-center justify-center shadow-lg">
                    <span class="text-black font-extrabold text-xl tracking-tight">MV</span>
                </div>
                <div class="leading-tight">
                    <p class="font-semibold text-sm sm:text-base">Multiverse Hub</p>
                    <p class="text-[11px] text-slate-400">Series & universos conectados</p>
                </div>
            </a>

            {{-- Botón menú móvil --}}
            <button id="navToggle"
                class="md:hidden inline-flex items-center justify-center w-9 h-9 rounded-full border border-slate-600 text-slate-100 hover:border-mv-accent hover:text-mv-accent transition">
                <svg id="navIconOpen" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 6h16M4 12h16M4 18h16" />
                </svg>
                <svg id="navIconClose" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 hidden" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>

            {{-- Nav escritorio --}}
            <nav id="navDesktop" class="hidden md:flex items-center gap-3 text-xs font-medium">
                @php $current = $active ?? 'home'; @endphp

                <span class="px-3 py-1 rounded-full border border-slate-700 text-[11px] uppercase tracking-[0.2em] text-slate-400 hidden sm:inline">
                    Explora el multiverso
                </span>

                <a href="{{ route('multiverse.home') }}"
                    class="px-3 py-2 rounded-full {{ $current === 'home' ? 'bg-mv-accent text-black shadow' : 'text-slate-200 hover:bg-slate-800' }}">
                    Inicio
                </a>
                {{-- Aquí en el futuro puedes agregar más vistas: /anime, /scifi, etc. --}}
            </nav>
        </div>

        {{-- Nav móvil --}}
        <div id="navMobile" class="md:hidden hidden border-t border-slate-800 bg-mv-panel-soft/95">
            <nav class="max-w-7xl mx-auto px-4 py-3 flex flex-col gap-2 text-sm">
                <a href="{{ route('multiverse.home') }}"
                    class="py-2 border-b border-slate-800 {{ ($active ?? '') === 'home' ? 'text-mv-accent' : 'text-slate-200' }}">
                    Inicio
                </a>
            </nav>
        </div>
    </header>

    <main class="flex-1">
        @yield('content')
    </main>

    {{-- FOOTER --}}
    <footer class="border-t border-slate-800 bg-black/90 mt-10">
        <div class="max-w-7xl mx-auto px-4 py-4 flex flex-col sm:flex-row items-center justify-between gap-3 text-[11px] text-slate-400">
            <p>© {{ date('Y') }} Multiverse Hub. Panel de referencia de series y universos.</p>
            <p class="flex items-center gap-1">
                <span class="w-2 h-2 rounded-full bg-mv-accent animate-pulse"></span>
                Información basada en catálogos públicos.
            </p>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const toggle = document.getElementById('navToggle');
            const mobile = document.getElementById('navMobile');
            const iconOpen = document.getElementById('navIconOpen');
            const iconClose = document.getElementById('navIconClose');

            if (!toggle) return;

            toggle.addEventListener('click', () => {
                const hidden = mobile.classList.contains('hidden');
                mobile.classList.toggle('hidden', !hidden);
                iconOpen.classList.toggle('hidden', !hidden);
                iconClose.classList.toggle('hidden', hidden);
            });
        });
    </script>
</body>

</html>