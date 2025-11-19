@extends('layouts.app')

@section('title', 'Drama Médico · Multiverse Hub')

@section('content')


<section class="max-w-6xl mx-auto px-4 pt-10 pb-8">
    <div class="space-y-2">
        <h1 class="text-3xl md:text-4xl font-extrabold text-white">
            Drama <span class="text-mv-accent">médico</span>
        </h1>

        <p class="text-slate-300 max-w-2xl">
            Casos clínicos intensos, hospitales llenos de historias, decisiones difíciles,
            doctores brillantes y drama humano al máximo.
            Series que mezclan medicina con emociones reales.
        </p>
    </div>
</section>




<section class="max-w-6xl mx-auto px-4 pb-12">
    <h2 class="text-lg font-semibold text-slate-200 mb-4">Lo mejor del drama médico</h2>

    <div class="relative group">
        <button
            onclick="scrollMedical(-500)"
            class="hidden md:flex absolute left-0 top-1/2 -translate-y-1/2
                   bg-black/50 hover:bg-black/70 text-white p-3 rounded-full
                   opacity-0 group-hover:opacity-100 transition">
            <i class="fa-solid fa-chevron-left"></i>
        </button>

        //Carrusel
        <div id="medicalCarousel"
            class="flex gap-5 overflow-x-auto scroll-smooth pb-3 px-1 hide-scrollbar">

            @foreach ($medicalTop as $item)
            @php
            $poster = $item['poster_full'] ?? null;
            $name = $item['name'] ?? $item['original_name'] ?? 'Sin título';
            $year = isset($item['first_air_date']) && $item['first_air_date']
            ? substr($item['first_air_date'], 0, 4)
            : '----';
            $rating = $item['vote_average'] ?? null;
            @endphp

            <div class="min-w-[160px] sm:min-w-[190px] bg-mv-panel-soft border border-slate-800
                            rounded-xl overflow-hidden shadow-mv-card hover:scale-[1.03] transition cursor-pointer">

                {{-- Imagen --}}
                @if($poster)
                <img src="{{ $poster }}"
                    class="w-full h-60 object-cover"
                    alt="Poster de {{ $name }}">
                @else
                <div class="w-full h-60 bg-slate-900 flex items-center justify-center text-slate-500 text-xs">
                    Sin imagen
                </div>
                @endif

                {{-- Info --}}
                <div class="px-3 py-3 space-y-1">
                    <h3 class="text-sm font-semibold text-white line-clamp-2">
                        {{ $name }}
                    </h3>

                    <p class="text-[11px] text-slate-400">
                        {{ $year }}
                    </p>

                    @if($rating)
                    <div class="flex items-center gap-1 text-[11px] text-mv-accent font-semibold">
                        ⭐ {{ number_format($rating, 1) }}
                    </div>
                    @endif
                </div>
            </div>
            @endforeach

        </div>


        <button
            onclick="scrollMedical(500)"
            class="hidden md:flex absolute right-0 top-1/2 -translate-y-1/2
                   bg-black/50 hover:bg-black/70 text-white p-3 rounded-full
                   opacity-0 group-hover:opacity-100 transition">
            <i class="fa-solid fa-chevron-right"></i>
        </button>
    </div>
</section>




<section class="max-w-6xl mx-auto px-4 pb-20">
    <h2 class="text-lg font-semibold text-slate-200 mb-4">Colección completa de drama médico</h2>

    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-5">

        @foreach ($medicalAll as $item)
        @php
        $poster = $item['poster_full'] ?? null;
        $name = $item['name'] ?? $item['original_name'] ?? 'Sin título';
        $year = isset($item['first_air_date']) && $item['first_air_date']
        ? substr($item['first_air_date'], 0, 4)
        : '----';
        $rating = $item['vote_average'] ?? null;
        @endphp

        <div class="bg-mv-panel border border-slate-800 rounded-xl overflow-hidden shadow-mv-card hover:scale-[1.02] transition cursor-pointer">

            {{-- Imagen --}}
            @if($poster)
            <img src="{{ $poster }}"
                class="w-full h-64 object-cover"
                alt="Poster de {{ $name }}">
            @else
            <div class="w-full h-64 bg-slate-900 flex items-center justify-center text-slate-500 text-xs">
                Sin imagen
            </div>
            @endif

            {{-- Info --}}
            <div class="px-3 py-3 space-y-1">
                <h3 class="text-[13px] font-semibold text-white line-clamp-2">
                    {{ $name }}
                </h3>

                <p class="text-[11px] text-slate-400">
                    {{ $year }}
                </p>

                @if($rating)
                <div class="flex items-center gap-1 text-[11px] text-mv-accent font-semibold">
                    ⭐ {{ number_format($rating, 1) }}
                </div>
                @endif
            </div>
        </div>
        @endforeach

    </div>
</section>



<script>
    function scrollMedical(amount) {
        const el = document.getElementById('medicalCarousel');
        if (!el) return;

        el.scrollBy({
            left: amount,
            behavior: 'smooth'
        });
    }
</script>


<style>
    .hide-scrollbar::-webkit-scrollbar {
        display: none;
    }

    .hide-scrollbar {
        scrollbar-width: none;
    }
</style>

@endsection