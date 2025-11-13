<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PokemonController;

// Redirecciona la raíz al listado de Pokémons
Route::get('/', function () {
    return redirect()->route('pokemon.index');
});

// Rutas del controlador PokemonController

Route::get('/', [PokemonController::class, 'index'])->name('pokemon.index');
Route::get('/tipo/{type}', [PokemonController::class, 'showByType'])->name('pokemon.byType');
Route::get('/generacion/{generation}', [PokemonController::class, 'showByGeneration'])->name('pokemon.byGeneration');
Route::get('/habitat/{habitat}', [PokemonController::class, 'showByHabitat'])->name('pokemon.byHabitat');