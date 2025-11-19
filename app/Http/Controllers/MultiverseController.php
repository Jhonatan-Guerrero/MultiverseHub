<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class MultiverseController extends Controller
{
    private string $baseUrl = 'https://api.themoviedb.org/3';

    private function tmdbGet(string $endpoint, array $params = []): array
    {
        $apiKey = config('services.tmdb.key');
        $lang   = config('services.tmdb.lang', 'es-MX');

        $response = Http::get("{$this->baseUrl}/{$endpoint}", array_merge([
            'api_key'       => $apiKey,
            'language'      => $lang,
            'include_adult' => false,
        ], $params));

        if (! $response->successful()) {
            return [];
        }

        return $response->json()['results'] ?? [];
    }

    private function withPosterUrl(array $items): array
    {
        return collect($items)->map(function ($item) {
            if (!empty($item['poster_path'])) {
                $item['poster_full'] = 'https://image.tmdb.org/t/p/w500' . $item['poster_path'];
                $item['backdrop_full'] = !empty($item['backdrop_path'])
                    ? 'https://image.tmdb.org/t/p/w780' . $item['backdrop_path']
                    : $item['poster_full'];
            } else {
                $item['poster_full'] = null;
                $item['backdrop_full'] = null;
            }
            return $item;
        })->all();
    }

    // INDEX
    public function index()
    {
        $popular = $this->withPosterUrl(
            $this->tmdbGet('tv/popular', ['page' => 1])
        );

        $topRated = $this->withPosterUrl(
            $this->tmdbGet('tv/top_rated', ['page' => 1])
        );

        $sciFi = $this->withPosterUrl(
            $this->tmdbGet('discover/tv', [
                'with_genres' => '10765',
                'sort_by'     => 'popularity.desc',
                'page'        => 1,
            ])
        );

        $anime = $this->withPosterUrl(
            $this->tmdbGet('discover/tv', [
                'with_genres'            => '16',
                'with_original_language' => 'ja',
                'sort_by'                => 'popularity.desc',
                'vote_count.gte'         => 200,
            ])
        );

        return view('multiverse.index', compact(
            'popular',
            'topRated',
            'sciFi',
            'anime'
        ) + ['active' => 'home']);
    }

    // ANIME
    public function anime()
    {
        // Carrusel: anime más popular
        $animeTop = $this->withPosterUrl(
            $this->tmdbGet('discover/tv', [
                'with_genres'            => '16',
                'with_original_language' => 'ja',
                'sort_by'                => 'vote_average.desc',
                'vote_count.gte'         => 500,
                'page'                   => 1,
            ])
        );

        // Grid completo: anime variado
        $animeAll = $this->withPosterUrl(
            $this->tmdbGet('discover/tv', [
                'with_genres'            => '16',
                'with_original_language' => 'ja',
                'sort_by'                => 'popularity.desc',
                'vote_count.gte'         => 200,
                'page'                   => 2, // DIFERENTE PÁGINA PARA VARIAR
            ])
        );

        return view('multiverse.anime', [
            'active'   => 'anime',
            'animeTop' => $animeTop,
            'animeAll' => $animeAll,
        ]);
    }


    // SCI-FI
    public function scifi()
    {
        // Carrusel: Sci-Fi mejor valorada
        $sciFiTop = $this->withPosterUrl(
            $this->tmdbGet('discover/tv', [
                'with_genres'    => '10765',        // Sci-Fi & Fantasy
                'sort_by'        => 'vote_average.desc',
                'vote_count.gte' => 500,            // muchas votaciones = cosas conocidas
                'page'           => 1,
            ])
        );

        // Grid
        $sciFiAll = $this->withPosterUrl(
            $this->tmdbGet('discover/tv', [
                'with_genres'    => '10765',
                'sort_by'        => 'popularity.desc',
                'vote_count.gte' => 200,
                'page'           => 2,              // página diferente para variar
            ])
        );

        return view('multiverse.scifi', [
            'active'   => 'scifi',
            'sciFiTop' => $sciFiTop,
            'sciFiAll' => $sciFiAll,
        ]);
    }


    // DRAMA
    public function drama()
    {
        $drama = $this->withPosterUrl(
            $this->tmdbGet('discover/tv', [
                'with_genres'    => '18',
                'sort_by'        => 'vote_average.desc',
                'vote_count.gte' => 300,
            ])
        );

        return view('multiverse.drama', [
            'active' => 'drama',
            'drama'  => $drama,
        ]);
    }

    // COMEDIA
    public function comedy()
    {
        // Carrusel: comedias mejor valoradas
        $comedyTop = $this->withPosterUrl(
            $this->tmdbGet('discover/tv', [
                'with_genres'    => '35',   // Comedia
                'sort_by'        => 'vote_average.desc',
                'vote_count.gte' => 500,    // bastantes votos = conocidas
                'page'           => 1,
            ])
        );

        // Grid
        $comedyAll = $this->withPosterUrl(
            $this->tmdbGet('discover/tv', [
                'with_genres'    => '35',
                'sort_by'        => 'popularity.desc',
                'vote_count.gte' => 200,
                'page'           => 2,      // página distinta para variar
            ])
        );

        return view('multiverse.comedy', [
            'active'    => 'comedy',
            'comedyTop' => $comedyTop,
            'comedyAll' => $comedyAll,
        ]);
    }


    // SUPERHÉROES
    public function superheroes()
    {
        // Carrusel: lo mejor valorado
        $supersTop = $this->withPosterUrl(
            $this->tmdbGet('discover/tv', [
                'with_genres'    => '10765,10759', // Sci-Fi + Acción/Aventura (superhéroes)
                'sort_by'        => 'vote_average.desc',
                'vote_count.gte' => 500,
                'page'           => 1,
            ])
        );

        // Grid
        $supersAll = $this->withPosterUrl(
            $this->tmdbGet('discover/tv', [
                'with_genres'    => '10765,10759',
                'sort_by'        => 'popularity.desc',
                'vote_count.gte' => 100,
                'page'           => 2, // página distinta para variar
            ])
        );

        return view('multiverse.superheroes', [
            'active'     => 'superheroes',
            'supersTop'  => $supersTop,
            'supersAll'  => $supersAll,
        ]);
    }



    public function medical()
    {
        // Carrusel: drama médico mejor valorado
        $medicalTop = $this->withPosterUrl(
            $this->tmdbGet('discover/tv', [
                'with_genres'    => '18,10759', // Drama + algo de acción (muchas médicas usan 18 solamente)
                'sort_by'        => 'vote_average.desc',
                'vote_count.gte' => 500,
                'page'           => 1,
            ])
        );

        // Grid
        $medicalAll = $this->withPosterUrl(
            $this->tmdbGet('discover/tv', [
                'with_genres'    => '18',
                'sort_by'        => 'popularity.desc',
                'vote_count.gte' => 200,
                'page'           => 2,
            ])
        );

        return view('multiverse.medical', [
            'active'     => 'medical',
            'medicalTop' => $medicalTop,
            'medicalAll' => $medicalAll,
        ]);
    }


    // MI MEJOR RECOMENDACIÓN
    public function house()
    {
        // Buscamos "House" en TMDB
        $results = $this->tmdbGet('search/tv', [
            'query' => 'House',
        ]);

        $house = null;

        if (!empty($results)) {
            $withImages = $this->withPosterUrl([$results[0]]);
            $house = $withImages[0];
        }

        return view('multiverse.house', [
            'active' => 'house',
            'house'  => $house,
        ]);
    }
}
