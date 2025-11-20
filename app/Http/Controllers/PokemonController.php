<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\Pool;

class PokemonController extends Controller
{
    protected function processPokemonData($data)
    {
        $abilities = collect($data['abilities'])->map(fn($a) => $a['ability']['name']);
        $stats = collect($data['stats'])->map(fn($s) => [
            'name' => $s['stat']['name'],
            'base_stat' => $s['base_stat']
        ]);

        return [
            'name' => $data['name'],
            'image' => $data['sprites']['other']['official-artwork']['front_default'] ?? 'https://placehold.co/400x400/333333/999999?text=No+Image',
            'height' => $data['height'],
            'weight' => $data['weight'],
            'types' => collect($data['types'])->map(fn($t) => $t['type']['name'])->implode(', '),
            'abilities' => $abilities,
            'stats' => $stats,
        ];
    }

    protected function getMenuData()
    {
        $typesResponse = Http::get("https://pokeapi.co/api/v2/type");
        $types = $typesResponse->successful() ? $typesResponse->json()['results'] : [];

        $generationsResponse = Http::get("https://pokeapi.co/api/v2/generation");
        $generations = $generationsResponse->successful() ? $generationsResponse->json()['results'] : [];

        $habitatsResponse = Http::get("https://pokeapi.co/api/v2/pokemon-habitat");
        $habitats = $habitatsResponse->successful() ? $habitatsResponse->json()['results'] : [];

        return compact('types', 'generations', 'habitats');
    }

    public function index()
    {
        $menuData = $this->getMenuData();
        
        $responses = Http::pool(function (Pool $pool) {
            // Límite reducido a 15 para evitar timeout
            for ($i = 1; $i <= 15; $i++) {
                $pool->as($i)->get("https://pokeapi.co/api/v2/pokemon/{$i}");
            }
        });

        $pokemons = collect($responses)
            ->filter(fn($response) => $response->successful())
            ->map(fn($response) => $this->processPokemonData($response->json()))
            ->all();

        return view('pokemon.index', [
            'pokemons' => $pokemons,
            'menuData' => $menuData,
            'currentFilter' => ['type' => 'todos', 'title' => 'Inicio']
        ]);
    }

    public function showByType($type)
    {
        $menuData = $this->getMenuData();
        $typeUrl = "https://pokeapi.co/api/v2/type/{$type}";
        
        $typeResponse = Http::get($typeUrl);
        if (!$typeResponse->successful()) {
            return view('pokemon.index', ['pokemons' => [], 'menuData' => $menuData, 'currentFilter' => ['type' => $type, 'title' => "Tipo: {$type}"]]);
        }
        
        // Límite reducido a 15 para evitar timeout
        $pokemonList = collect($typeResponse->json()['pokemon'])->take(15); 

        $responses = Http::pool(function (Pool $pool) use ($pokemonList) {
            foreach ($pokemonList as $item) {
                $pool->as($item['pokemon']['name'])->get($item['pokemon']['url']);
            }
        });

        $pokemons = collect($responses)
            ->filter(fn($response) => $response->successful())
            ->map(fn($response) => $this->processPokemonData($response->json()))
            ->all();

        return view('pokemon.index', [
            'pokemons' => $pokemons,
            'menuData' => $menuData,
            'currentFilter' => ['type' => $type, 'title' => "Tipo: {$type}"]
        ]);
    }

    public function showByGeneration($generation)
    {
        $menuData = $this->getMenuData();
        $generationUrl = "https://pokeapi.co/api/v2/generation/{$generation}";
        
        $genResponse = Http::get($generationUrl);
        if (!$genResponse->successful()) {
            return view('pokemon.index', ['pokemons' => [], 'menuData' => $menuData, 'currentFilter' => ['generation' => $generation, 'title' => "Generación: {$generation}"]]);
        }

        // Límite reducido a 15 para evitar timeout
        $speciesList = collect($genResponse->json()['pokemon_species'])->take(15); 

        $responses = Http::pool(function (Pool $pool) use ($speciesList) {
            foreach ($speciesList as $species) {
                $pokemonName = $species['name'];
                $pool->as($pokemonName)->get("https://pokeapi.co/api/v2/pokemon/{$pokemonName}");
            }
        });

        $pokemons = collect($responses)
            ->filter(fn($response) => $response->successful())
            ->map(fn($response) => $this->processPokemonData($response->json()))
            ->all();

        return view('pokemon.index', [
            'pokemons' => $pokemons,
            'menuData' => $menuData,
            'currentFilter' => ['generation' => $generation, 'title' => "Generación: {$generation}"]
        ]);
    }

    public function showByHabitat($habitat)
    {
        $menuData = $this->getMenuData();
        $habitatUrl = "https://pokeapi.co/api/v2/pokemon-habitat/{$habitat}";
        
        $habitatResponse = Http::get($habitatUrl);
        if (!$habitatResponse->successful()) {
            return view('pokemon.index', ['pokemons' => [], 'menuData' => $menuData, 'currentFilter' => ['habitat' => $habitat, 'title' => "Hábitat: {$habitat}"]]);
        }

        // Límite reducido a 15 para evitar timeout
        $speciesList = collect($habitatResponse->json()['pokemon_species'])->take(15);

        $responses = Http::pool(function (Pool $pool) use ($speciesList) {
            foreach ($speciesList as $species) {
                $pokemonName = $species['name'];
                $pool->as($pokemonName)->get("https://pokeapi.co/api/v2/pokemon/{$pokemonName}");
            }
        });

        $pokemons = collect($responses)
            ->filter(fn($response) => $response->successful())
            ->map(fn($response) => $this->processPokemonData($response->json()))
            ->all();

        return view('pokemon.index', [
            'pokemons' => $pokemons,
            'menuData' => $menuData,
            'currentFilter' => ['habitat' => $habitat, 'title' => "Hábitat: {$habitat}"]
        ]);
    }
}