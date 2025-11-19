@extends('layouts.app')

@section('title', 'Inicio · Multiverse Hub')

@section('content')

<section class="max-w-7xl mx-auto px-4 pt-10 pb-14">
    <div class="mb-8">
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight mb-3 leading-tight">
            Explora el <span class="text-mv-accent">Multiverso</span> de series
        </h1>

        <p class="text-sm sm:text-base text-slate-300 max-w-2xl">
            Descubre series populares, ciencia ficción, anime y producciones mejor valoradas
            de forma facil y sencilla.
        </p>
    </div>
</section>

{{-- SERIES POPULARES --}}
<section class="max-w-7xl mx-auto px-4 pb-10">
    <h2 class="text-xl sm:text-2xl font-bold mb-4">Series populares</h2>

    <div class="relative">
        <div class="flex gap-4 overflow-x-auto no-scrollbar px-1 pb-4"
            style="scroll-snap-type: x mandatory;">

            @foreach ($popular as $show)
            @php
            $poster = $show['poster_full'] ?? null;
            $name = $show['name'] ?? $show['original_name'] ?? 'Sin título';
            $rating = $show['vote_average'] ?? null;
            $year = isset($show['first_air_date']) && $show['first_air_date']
            ? substr($show['first_air_date'], 0, 4)
            : '—';
            @endphp

            <div
                class="group min-w-[150px] max-w-[150px] bg-mv-panel-soft/90 rounded-xl overflow-hidden border border-slate-800 shadow-mv-card scroll-snap-align-start
                           transition-transform duration-300 hover:scale-[1.04]">
                <div class="relative h-48 bg-slate-900 overflow-hidden">
                    @if ($poster)
                    <img src="{{ $poster }}"
                        alt="Poster de {{ $name }}"
                        class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-110">
                    @else
                    <div class="w-full h-full flex items-center justify-center text-xs text-slate-500">
                        Sin imagen
                    </div>
                    @endif

                    {{-- Degradado suave arriba-abajo al hacer hover --}}
                    <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-black/50 via-black/10 to-transparent
                                    opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                </div>

                <div class="p-3">
                    <h3 class="text-xs font-semibold line-clamp-2 mb-1 text-slate-100">
                        {{ $name }}
                    </h3>
                    <p class="text-[11px] text-slate-400 flex justify-between items-center">
                        <span>{{ $year }}</span>
                        @if ($rating)
                        <span class="text-mv-accent font-semibold">
                            {{ number_format($rating, 1) }}
                        </span>
                        @endif
                    </p>
                </div>
            </div>
            @endforeach

        </div>

        <div class="pointer-events-none absolute inset-y-0 left-0 w-10 bg-gradient-to-r from-[#0b0e1a] to-transparent"></div>
        <div class="pointer-events-none absolute inset-y-0 right-0 w-10 bg-gradient-to-l from-[#0b0e1a] to-transparent"></div>
    </div>
</section>

{{-- MEJOR VALORADAS --}}
<section class="max-w-7xl mx-auto px-4 pb-10">
    <h2 class="text-xl sm:text-2xl font-bold mb-4">Mejor valoradas</h2>

    <div class="relative">
        <div class="flex gap-4 overflow-x-auto no-scrollbar px-1 pb-4"
            style="scroll-snap-type: x mandatory;">

            @foreach ($topRated as $show)
            @php
            $poster = $show['poster_full'] ?? null;
            $name = $show['name'] ?? $show['original_name'] ?? 'Sin título';
            $rating = $show['vote_average'] ?? null;
            $year = isset($show['first_air_date']) && $show['first_air_date']
            ? substr($show['first_air_date'], 0, 4)
            : '—';
            @endphp

            <div
                class="group min-w-[150px] max-w-[150px] bg-mv-panel-soft/90 rounded-xl overflow-hidden border border-slate-800 shadow-mv-card scroll-snap-align-start
                           transition-transform duration-300 hover:scale-[1.04]">
                <div class="relative h-48 bg-slate-900 overflow-hidden">
                    @if ($poster)
                    <img src="{{ $poster }}"
                        alt="Poster de {{ $name }}"
                        class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-110">
                    @else
                    <div class="w-full h-full flex items-center justify-center text-xs text-slate-500">
                        Sin imagen
                    </div>
                    @endif

                    <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-black/50 via-black/10 to-transparent
                                    opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                </div>

                <div class="p-3">
                    <h3 class="text-xs font-semibold line-clamp-2 mb-1 text-slate-100">
                        {{ $name }}
                    </h3>
                    <p class="text-[11px] text-slate-400 flex justify-between items-center">
                        <span>{{ $year }}</span>
                        @if ($rating)
                        <span class="text-mv-accent font-semibold">
                            {{ number_format($rating, 1) }}
                        </span>
                        @endif
                    </p>
                </div>
            </div>
            @endforeach

        </div>

        <div class="pointer-events-none absolute inset-y-0 left-0 w-10 bg-gradient-to-r from-[#0b0e1a] to-transparent"></div>
        <div class="pointer-events-none absolute inset-y-0 right-0 w-10 bg-gradient-to-l from-[#0b0e1a] to-transparent"></div>
    </div>
</section>

{{-- CIENCIA FICCIÓN --}}
<section class="max-w-7xl mx-auto px-4 pb-10">
    <h2 class="text-xl sm:text-2xl font-bold mb-4">Ciencia ficción</h2>

    <div class="relative">
        <div class="flex gap-4 overflow-x-auto no-scrollbar px-1 pb-4"
            style="scroll-snap-type: x mandatory;">

            @foreach ($sciFi as $show)
            @php
            $poster = $show['poster_full'] ?? null;
            $name = $show['name'] ?? $show['original_name'] ?? 'Sin título';
            $rating = $show['vote_average'] ?? null;
            $year = isset($show['first_air_date']) && $show['first_air_date']
            ? substr($show['first_air_date'], 0, 4)
            : '—';
            @endphp

            <div
                class="group min-w-[150px] max-w-[150px] bg-mv-panel-soft/90 rounded-xl overflow-hidden border border-slate-800 shadow-mv-card scroll-snap-align-start
                           transition-transform duration-300 hover:scale-[1.04]">
                <div class="relative h-48 bg-slate-900 overflow-hidden">
                    @if ($poster)
                    <img src="{{ $poster }}"
                        alt="Poster de {{ $name }}"
                        class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-110">
                    @else
                    <div class="w-full h-full flex items-center justify-center text-xs text-slate-500">
                        Sin imagen
                    </div>
                    @endif

                    <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-black/50 via-black/10 to-transparent
                                    opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                </div>

                <div class="p-3">
                    <h3 class="text-xs font-semibold line-clamp-2 mb-1 text-slate-100">
                        {{ $name }}
                    </h3>
                    <p class="text-[11px] text-slate-400 flex justify-between items-center">
                        <span>{{ $year }}</span>
                        @if ($rating)
                        <span class="text-mv-accent font-semibold">
                            {{ number_format($rating, 1) }}
                        </span>
                        @endif
                    </p>
                </div>
            </div>
            @endforeach

        </div>

        <div class="pointer-events-none absolute inset-y-0 left-0 w-10 bg-gradient-to-r from-[#0b0e1a] to-transparent"></div>
        <div class="pointer-events-none absolute inset-y-0 right-0 w-10 bg-gradient-to-l from-[#0b0e1a] to-transparent"></div>
    </div>
</section>

{{-- ANIME --}}
<section class="max-w-7xl mx-auto px-4 pb-14">
    <h2 class="text-xl sm:text-2xl font-bold mb-4">Anime</h2>

    <div class="relative">
        <div class="flex gap-4 overflow-x-auto no-scrollbar px-1 pb-4"
            style="scroll-snap-type: x mandatory;">

            @foreach ($anime as $show)
            @php
            $poster = $show['poster_full'] ?? null;
            $name = $show['name'] ?? $show['original_name'] ?? 'Sin título';
            $rating = $show['vote_average'] ?? null;
            $year = isset($show['first_air_date']) && $show['first_air_date']
            ? substr($show['first_air_date'], 0, 4)
            : '—';
            @endphp

            <div
                class="group min-w-[150px] max-w-[150px] bg-mv-panel-soft/90 rounded-xl overflow-hidden border border-slate-800 shadow-mv-card scroll-snap-align-start
                           transition-transform duration-300 hover:scale-[1.04]">
                <div class="relative h-48 bg-slate-900 overflow-hidden">
                    @if ($poster)
                    <img src="{{ $poster }}"
                        alt="Poster de {{ $name }}"
                        class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-110">
                    @else
                    <div class="w-full h-full flex items-center justify-center text-xs text-slate-500">
                        Sin imagen
                    </div>
                    @endif

                    <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-black/50 via-black/10 to-transparent
                                    opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                </div>

                <div class="p-3">
                    <h3 class="text-xs font-semibold line-clamp-2 mb-1 text-slate-100">
                        {{ $name }}
                    </h3>
                    <p class="text-[11px] text-slate-400 flex justify-between items-center">
                        <span>{{ $year }}</span>
                        @if ($rating)
                        <span class="text-mv-accent font-semibold">
                            {{ number_format($rating, 1) }}
                        </span>
                        @endif
                    </p>
                </div>
            </div>
            @endforeach

        </div>

        <div class="pointer-events-none absolute inset-y-0 left-0 w-10 bg-gradient-to-r from-[#0b0e1a] to-transparent"></div>
        <div class="pointer-events-none absolute inset-y-0 right-0 w-10 bg-gradient-to-l from-[#0b0e1a] to-transparent"></div>
    </div>
</section>

@endsection