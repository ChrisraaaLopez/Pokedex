<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Http\Client\Pool;

class PokemonController extends Controller
{
    /**
     * Helper para procesar el JSON de un Pokémon.
     */
    protected function processPokemonData($data)
    {
        $abilities = collect($data['abilities'])->map(fn($a) => $a['ability']['name']);
        $stats = collect($data['stats'])->map(fn($s) => [
            'name' => $s['stat']['name'],
            'base_stat' => $s['base_stat']
        ]);

        return [
            'name' => $data['name'],
            'image' => $data['sprites']['other']['official-artwork']['front_default'] ?? 'https://placehold.co/400x400/333333/999999?text=No+Image', // Placeholder para modo oscuro
            'height' => $data['height'],
            'weight' => $data['weight'],
            'types' => collect($data['types'])->map(fn($t) => $t['type']['name'])->implode(', '),
            'abilities' => $abilities,
            'stats' => $stats,
        ];
    }

    /**
     * Helper para obtener y cachear los datos de los menús.
     */
    protected function getMenuData()
    {
        $cacheTime = 60 * 24;

        $types = Cache::remember('menu_types', $cacheTime, function () {
            $response = Http::get("https://pokeapi.co/api/v2/type");
            return $response->successful() ? $response->json()['results'] : [];
        });

        $generations = Cache::remember('menu_generations', $cacheTime, function () {
            $response = Http::get("https://pokeapi.co/api/v2/generation");
            return $response->successful() ? $response->json()['results'] : [];
        });

        $habitats = Cache::remember('menu_habitats', $cacheTime, function () {
            $response = Http::get("https://pokeapi.co/api/v2/pokemon-habitat");
            return $response->successful() ? $response->json()['results'] : [];
        });

        return compact('types', 'generations', 'habitats');
    }





    /**
     * Página de inicio, muestra los primeros 20 Pokémon.
     */
    public function index()
    {
        $menuData = $this->getMenuData();
        
        $pokemons = Cache::remember('pokemon_list_default_20', 60 * 60, function () {
            
            $responses = Http::pool(function (Pool $pool) {
                for ($i = 1; $i <= 20; $i++) {
                    $pool->as($i)->get("https://pokeapi.co/api/v2/pokemon/{$i}");
                }
            });

            return collect($responses)
                ->filter(fn($response) => $response->successful())
                ->map(fn($response) => $this->processPokemonData($response->json()))
                ->all();
        });

        return view('pokemon.index', [
            'pokemons' => $pokemons,
            'menuData' => $menuData,
            'currentFilter' => ['type' => 'todos', 'title' => 'Inicio']
        ]);
    }





    /**
     * Muestra Pokémon por tipo.
     */
    public function showByType($type)
    {
        $menuData = $this->getMenuData();
        $typeUrl = "https://pokeapi.co/api/v2/type/{$type}";
        $pokemons = Cache::remember("pokemon_list_type_{$type}_50", 60 * 60, function () use ($typeUrl) {
            
            $typeResponse = Http::get($typeUrl);
            if (!$typeResponse->successful()) {
                return [];
            }
            
            $pokemonList = collect($typeResponse->json()['pokemon'])->take(50); 

            $responses = Http::pool(function (Pool $pool) use ($pokemonList) {
                foreach ($pokemonList as $item) {
                    $pool->as($item['pokemon']['name'])->get($item['pokemon']['url']);
                }
            });

            return collect($responses)
                ->filter(fn($response) => $response->successful())
                ->map(fn($response) => $this->processPokemonData($response->json()))
                ->all();
        });

        return view('pokemon.index', [
            'pokemons' => $pokemons,
            'menuData' => $menuData,
            'currentFilter' => ['type' => $type, 'title' => "Tipo: {$type}"]
        ]);
    }

    /**
     * Muestra Pokémon por generación.
     */
    public function showByGeneration($generation)
    {
        $menuData = $this->getMenuData();
        $generationUrl = "https://pokeapi.co/api/v2/generation/{$generation}";
        
        $pokemons = Cache::remember("pokemon_list_gen_{$generation}_50", 60 * 60, function () use ($generationUrl) {
            
            $genResponse = Http::get($generationUrl);
            if (!$genResponse->successful()) {
                return [];
            }

            $speciesList = collect($genResponse->json()['pokemon_species'])->take(50); 

            $responses = Http::pool(function (Pool $pool) use ($speciesList) {
                foreach ($speciesList as $species) {
                    $pokemonName = $species['name'];
                    $pool->as($pokemonName)->get("https://pokeapi.co/api/v2/pokemon/{$pokemonName}");
                }
            });

            return collect($responses)
                ->filter(fn($response) => $response->successful())
                ->map(fn($response) => $this->processPokemonData($response->json()))
                ->all();
        });

        return view('pokemon.index', [
            'pokemons' => $pokemons,
            'menuData' => $menuData,
            'currentFilter' => ['generation' => $generation, 'title' => "Generación: {$generation}"]
        ]);
    }

    /**
     * Muestra Pokémon por hábitat.
     */
    public function showByHabitat($habitat)
    {
        $menuData = $this->getMenuData();
        $habitatUrl = "https://pokeapi.co/api/v2/pokemon-habitat/{$habitat}";
        
        $pokemons = Cache::remember("pokemon_list_habitat_{$habitat}_50", 60 * 60, function () use ($habitatUrl) {
            
            $habitatResponse = Http::get($habitatUrl);
            if (!$habitatResponse->successful()) {
                return [];
            }

            $speciesList = collect($habitatResponse->json()['pokemon_species'])->take(50);

            $responses = Http::pool(function (Pool $pool) use ($speciesList) {
                foreach ($speciesList as $species) {
                    $pokemonName = $species['name'];
                    $pool->as($pokemonName)->get("https://pokeapi.co/api/v2/pokemon/{$pokemonName}");
                }
            });

            return collect($responses)
                ->filter(fn($response) => $response->successful())
                ->map(fn($response) => $this->processPokemonData($response->json()))
                ->all();
        });

        return view('pokemon.index', [
            'pokemons' => $pokemons,
            'menuData' => $menuData,
            'currentFilter' => ['habitat' => $habitat, 'title' => "Hábitat: {$habitat}"]
        ]);
    }
}