<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\MultiverseController;



Route::get('/', [MultiverseController::class, 'index'])->name('multiverse.home');

Route::get('/anime', [MultiverseController::class, 'anime'])->name('multiverse.anime');
Route::get('/scifi', [MultiverseController::class, 'scifi'])->name('multiverse.scifi');
Route::get('/drama', [MultiverseController::class, 'drama'])->name('multiverse.drama');
Route::get('/comedia', [MultiverseController::class, 'comedy'])->name('multiverse.comedy');
Route::get('/superheroes', [MultiverseController::class, 'superheroes'])->name('multiverse.superheroes');
Route::get('/drama-medico', [MultiverseController::class, 'medical'])->name('multiverse.medical');

Route::get('/mi-mejor-recomendacion', [MultiverseController::class, 'house'])->name('multiverse.house');
