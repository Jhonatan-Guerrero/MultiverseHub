@extends('layouts.app')

@section('title', 'Mi mejor recomendación: House M.D. · Multiverse Hub')

@section('content')
<section class="max-w-5xl mx-auto px-4 pt-8 pb-14">


    @if($house)
    <div class="relative mb-8 rounded-2xl overflow-hidden border border-slate-800 shadow-mv-card">
        @if($house['backdrop_full'])
        <img src="{{ $house['backdrop_full'] }}"
            alt="Backdrop de {{ $house['name'] ?? 'House M.D.' }}"
            class="w-full h-64 sm:h-80 object-cover">
        @else
        <div class="w-full h-64 sm:h-80 bg-slate-900"></div>
        @endif


        <div class="absolute inset-0 bg-gradient-to-t from-black via-black/70 to-transparent"></div>

        <div class="absolute bottom-0 left-0 right-0 p-4 sm:p-6 flex gap-4 items-end">
            {{-- Poster pequeño --}}
            @if($house['poster_full'] ?? false)
            <div class="hidden sm:block w-28 shrink-0 rounded-xl overflow-hidden border border-slate-700 bg-slate-900 shadow-lg">
                <img src="{{ $house['poster_full'] }}"
                    alt="Poster de {{ $house['name'] ?? 'House M.D.' }}"
                    class="w-full h-full object-cover">
            </div>
            @endif

            <div class="text-slate-100">
                <p class="text-[11px] uppercase tracking-[0.25em] text-mv-accent-soft mb-1">
                    Mi mejor recomendación
                </p>

                <h1 class="text-2xl sm:text-3xl font-extrabold mb-1">
                    {{ $house['name'] ?? 'House M.D.' }}
                </h1>

                @php
                $year = isset($house['first_air_date']) && $house['first_air_date']
                ? substr($house['first_air_date'], 0, 4)
                : '—';
                $rating = $house['vote_average'] ?? null;
                @endphp

                <p class="text-xs text-slate-300 flex flex-wrap items-center gap-3">
                    <span>{{ $year }} · Serie médica / drama</span>

                    @if($rating)
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-black/40 border border-mv-accent text-[11px]">
                        <span class="w-1.5 h-1.5 rounded-full bg-mv-accent animate-pulse"></span>
                        {{ number_format($rating, 1) }} / 10
                    </span>
                    @endif

                    @if(!empty($house['origin_country'][0] ?? null))
                    <span class="text-slate-400 text-[11px]">
                        País: {{ $house['origin_country'][0] }}
                    </span>
                    @endif
                </p>
            </div>
        </div>
    </div>
    @endif

    <article class="bg-mv-panel-soft/95 rounded-2xl border border-slate-800 p-5 sm:p-6 shadow-mv-card space-y-5">


        <section class="space-y-2">
            <h2 class="text-xl font-semibold">¿Por qué <span class="text-mv-accent">House M.D.</span> es mi mejor recomendación?</h2>
            <p class="text-sm text-slate-200">
                <strong>House M.D.</strong> no es solo una serie de médicos: es un rompecabezas constante.
                Cada episodio funciona como un caso imposible donde el equipo tiene que descifrar el diagnóstico
                antes de que sea demasiado tarde. Y en medio de todo eso, Gregory House, con su humor ácido
                y cero filtros, hace que todo sea todavía más adictivo.
            </p>
        </section>

        <section class="grid sm:grid-cols-2 gap-4">
            <div class="space-y-2">
                <h3 class="text-sm font-semibold text-slate-100">
                    Lo que la hace diferente a otras series médicas
                </h3>
                <ul class="text-sm text-slate-200 list-disc pl-4 space-y-1.5">
                    <li><span class="font-semibold">Casos médicos tipo acertijo:</span> no es la típica operación o accidente, siempre hay algo raro detrás.</li>
                    <li><span class="font-semibold">Un protagonista brutalmente honesto:</span> House dice lo que nadie se atreve, aunque duela.</li>
                    <li><span class="font-semibold">Personajes que evolucionan:</span> el equipo cambia, se equivoca, discute y crece a lo largo de la serie.</li>
                    <li><span class="font-semibold">Humor negro muy fino:</span> mezcla momentos pesados con diálogos que te sacan una risa incómoda.</li>
                </ul>
            </div>

            <div class="space-y-2">
                <h3 class="text-sm font-semibold text-slate-100">
                    Ideal si te gusta…
                </h3>
                <ul class="text-sm text-slate-200 list-disc pl-4 space-y-1.5">
                    <li>Series donde tengas que ir juntando pistas.</li>
                    <li>Protagonistas geniales, pero llenos de defectos.</li>
                    <li>Casos autoconclusivos, pero con una historia de fondo.</li>
                    <li>El estilo de series como <em>Sherlock</em> o <em>Breaking Bad</em> (en cuanto a personaje principal fuerte).</li>
                </ul>
            </div>
        </section>

        <section class="border border-slate-700 rounded-xl px-4 py-3 bg-black/40 text-sm text-slate-100 flex gap-3 items-start">
            <span class="text-mv-accent text-lg">“</span>
            <p>
                Si te gustan las series donde nada es tan simple como parece, donde cada caso
                es un problema lógico disfrazado de medicina, y donde el protagonista es tan brillante
                como insoportable, <strong>House M.D.</strong> es de esas series que tienes que ver al menos una vez.
            </p>
        </section>

        <section class="space-y-2">
            <h3 class="text-sm font-semibold text-slate-100">Cómo te recomiendo verla</h3>
            <ul class="text-sm text-slate-200 list-disc pl-4 space-y-1.5">
                <li><strong>No maratonearla demasiado:</strong> como cada capítulo es un caso complejo, rinde más si ves 1–2 por día.</li>
                <li><strong>Presta atención a los diálogos:</strong> muchos chistes y pistas están escondidos en comentarios rápidos.</li>
                <li><strong>No te saltes temporadas:</strong> la evolución de House y del equipo se siente más si la ves en orden.</li>
            </ul>
        </section>



    </article>
</section>
@endsection