@php
$current = $active ?? 'home';
@endphp

<header class="sticky top-0 z-50 bg-gradient-to-b from-black/90 via-mv-panel-soft/95 to-transparent border-b border-slate-800">
    <div class="max-w-7xl mx-auto px-4 py-3 flex items-center justify-between gap-4">

        {{-- LOGO --}}
        <a href="{{ route('multiverse.home') }}" class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-mv-accent to-mv-accent-alt flex items-center justify-center shadow-lg">
                <span class="text-black font-extrabold text-xl tracking-tight">MV</span>
            </div>
            <div class="leading-tight">
                <p class="font-semibold text-sm sm:text-base">Multiverse Hub</p>
                <p class="text-[11px] text-slate-400">Series & universos conectados</p>
            </div>
        </a>

        {{-- BOTÓN BURGER MÓVIL --}}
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

        {{-- NAV ESCRITORIO --}}
        <nav id="navDesktop" class="hidden md:flex items-center gap-4 text-xs font-medium relative">

            {{-- BOTÓN: EXPLORA EL MULTIVERSO (abre menú) --}}
            <button id="navCategoriesToggle"
                type="button"
                class="px-5 py-2 rounded-full border border-slate-600 bg-black/40 text-[11px] uppercase tracking-[0.25em] text-slate-200 hover:border-mv-accent hover:text-mv-accent transition flex items-center gap-2">
                <span>Explora el multiverso</span>
                <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd"
                        d="M5.23 7.21a.75.75 0 011.06.02L10 10.94l3.71-3.71a.75.75 0 111.06 1.06l-4.24 4.25a.75.75 0 01-1.06 0L5.21 8.29a.75.75 0 01.02-1.08z"
                        clip-rule="evenodd" />
                </svg>
            </button>

            {{-- LINKS PRINCIPALES --}}
            <a href="{{ route('multiverse.home') }}"
                data-nav-item
                data-nav-active="{{ $current === 'home' ? 'true' : 'false' }}"
                class="px-3 py-2 rounded-full {{ $current === 'home' ? 'text-mv-accent-soft' : 'text-slate-300 hover:text-white' }}">
                Inicio
            </a>

            <a href="{{ route('multiverse.house') }}"
                data-nav-item
                data-nav-active="{{ $current === 'house' ? 'true' : 'false' }}"
                class="px-3 py-2 rounded-full {{ $current === 'house' ? 'text-mv-accent-soft' : 'text-slate-300 hover:text-white' }}">
                Mi mejor recomendación
            </a>

            {{-- BARRA DESLIZANTE BAJO EL ITEM ACTIVO --}}
            <div id="navHighlight"
                class="absolute bottom-0 h-[2px] bg-mv-accent rounded-full transition-all duration-300 ease-out opacity-0"></div>

            {{-- MENÚ DESPLEGABLE DE CATEGORÍAS --}}
            <div id="navCategoriesMenu"
                class="hidden absolute top-full right-0 mt-3 w-[260px] rounded-2xl border border-slate-800 bg-mv-panel-soft/95 shadow-2xl backdrop-blur-md overflow-hidden text-[13px]">
                <div class="px-4 py-3 border-b border-slate-800">
                    <p class="text-[11px] uppercase tracking-[0.25em] text-slate-400">Categorías</p>
                </div>
                <div class="py-2">
                    <a href="{{ route('multiverse.anime') }}"
                        class="block px-4 py-2 hover:bg-slate-900/70 {{ $current === 'anime' ? 'text-mv-accent' : 'text-slate-200' }}">
                        Anime
                    </a>
                    <a href="{{ route('multiverse.scifi') }}"
                        class="block px-4 py-2 hover:bg-slate-900/70 {{ $current === 'scifi' ? 'text-mv-accent' : 'text-slate-200' }}">
                        Ciencia ficción & fantasía
                    </a>
                    <a href="{{ route('multiverse.drama') }}"
                        class="block px-4 py-2 hover:bg-slate-900/70 {{ $current === 'drama' ? 'text-mv-accent' : 'text-slate-200' }}">
                        Drama
                    </a>
                    <a href="{{ route('multiverse.comedy') }}"
                        class="block px-4 py-2 hover:bg-slate-900/70 {{ $current === 'comedy' ? 'text-mv-accent' : 'text-slate-200' }}">
                        Comedia
                    </a>
                    <a href="{{ route('multiverse.superheroes') }}"
                        class="block px-4 py-2 hover:bg-slate-900/70 {{ $current === 'superheroes' ? 'text-mv-accent' : 'text-slate-200' }}">
                        Superhéroes y cómics
                    </a>
                    <a href="{{ route('multiverse.medical') }}"
                        class="block px-4 py-2 hover:bg-slate-900/70 {{ $current === 'medical' ? 'text-mv-accent' : 'text-slate-200' }}">
                        Drama médico
                    </a>
                </div>
            </div>
        </nav>
    </div>

    {{-- NAV MÓVIL --}}
    <div id="navMobile" class="md:hidden hidden border-t border-slate-800 bg-mv-panel-soft/95">
        <nav class="max-w-7xl mx-auto px-4 py-3 flex flex-col gap-2 text-sm">
            <button id="navCategoriesToggleMobile"
                class="text-left py-2 border-b border-slate-800 text-slate-200">
                Explora el multiverso ▾
            </button>
            <div id="navCategoriesMenuMobile" class="hidden pl-3 mb-2 border-l border-slate-700">
                <a href="{{ route('multiverse.anime') }}" class="block py-1 text-slate-200">Anime</a>
                <a href="{{ route('multiverse.scifi') }}" class="block py-1 text-slate-200">Ciencia ficción</a>
                <a href="{{ route('multiverse.drama') }}" class="block py-1 text-slate-200">Drama</a>
                <a href="{{ route('multiverse.comedy') }}" class="block py-1 text-slate-200">Comedia</a>
                <a href="{{ route('multiverse.superheroes') }}" class="block py-1 text-slate-200">Superhéroes y cómics</a>
                <a href="{{ route('multiverse.medical') }}" class="block py-1 text-slate-200">Drama médico</a>
            </div>

            <a href="{{ route('multiverse.home') }}"
                class="py-2 border-b border-slate-800 {{ $current === 'home' ? 'text-mv-accent' : 'text-slate-200' }}">
                Inicio
            </a>
            <a href="{{ route('multiverse.house') }}"
                class="py-2 {{ $current === 'house' ? 'text-mv-accent' : 'text-slate-200' }}">
                Mi mejor recomendación
            </a>
        </nav>
    </div>
</header>