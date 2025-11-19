<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Multiverse Hub')</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Ocultar scroll horizontal feo, pero seguir permitiendo scroll */
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .no-scrollbar {
            -ms-overflow-style: none;
            /* IE y Edge */
            scrollbar-width: none;
            /* Firefox */
        }

        /* Opcional: pequeño degradado en los bordes del carrusel */
        .carousel-fade::before,
        .carousel-fade::after {
            content: '';
            position: absolute;
            top: 0;
            bottom: 0;
            width: 40px;
            pointer-events: none;
            z-index: 10;
        }

        .carousel-fade::before {
            left: 0;
            background: linear-gradient(to right, #020617, transparent);
        }

        .carousel-fade::after {
            right: 0;
            background: linear-gradient(to left, #020617, transparent);
        }
    </style>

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

    @include('header.main')

    <main class="flex-1">
        @yield('content')
    </main>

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

            if (toggle) {
                toggle.addEventListener('click', () => {
                    const hidden = mobile.classList.contains('hidden');
                    mobile.classList.toggle('hidden', !hidden);
                    iconOpen.classList.toggle('hidden', !hidden);
                    iconClose.classList.toggle('hidden', hidden);
                });
            }

            // Barra deslizante
            const nav = document.getElementById('navDesktop');
            const highlight = document.getElementById('navHighlight');

            function moveHighlightTo(el) {
                if (!el || !highlight || !nav) return;
                const rect = el.getBoundingClientRect();
                const parentRect = nav.getBoundingClientRect();
                const left = rect.left - parentRect.left;
                highlight.style.width = rect.width + 'px';
                highlight.style.transform = `translateX(${left}px)`;
                highlight.style.opacity = '1';
            }

            if (nav && highlight) {
                const activeItem = nav.querySelector('[data-nav-active="true"]') || nav.querySelector('[data-nav-item]');
                moveHighlightTo(activeItem);

                nav.querySelectorAll('[data-nav-item]').forEach(item => {
                    item.addEventListener('mouseenter', () => moveHighlightTo(item));
                });

                nav.addEventListener('mouseleave', () => moveHighlightTo(activeItem));
                window.addEventListener('resize', () => moveHighlightTo(activeItem));
            }

            // Menú desplegable de categorías (desktop)
            const catToggle = document.getElementById('navCategoriesToggle');
            const catMenu = document.getElementById('navCategoriesMenu');

            if (catToggle && catMenu) {
                catToggle.addEventListener('click', (e) => {
                    e.stopPropagation();
                    catMenu.classList.toggle('hidden');
                });

                document.addEventListener('click', (e) => {
                    if (!catMenu.classList.contains('hidden') && !catMenu.contains(e.target) && e.target !== catToggle) {
                        catMenu.classList.add('hidden');
                    }
                });
            }

            // Menú desplegable de categorías (móvil)
            const catToggleMobile = document.getElementById('navCategoriesToggleMobile');
            const catMenuMobile = document.getElementById('navCategoriesMenuMobile');

            if (catToggleMobile && catMenuMobile) {
                catToggleMobile.addEventListener('click', () => {
                    catMenuMobile.classList.toggle('hidden');
                });
            }
        });
    </script>

</body>

</html>