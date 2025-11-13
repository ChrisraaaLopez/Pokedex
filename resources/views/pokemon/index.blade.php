<html lang="es" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pokédex - {{ ucfirst($currentFilter['title'] ?? 'Inicio') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class', // Habilita el modo oscuro manual
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    // Sombra de color rojo para el hover de la tarjeta
                    boxShadow: {
                        'glow-red': '0 10px 20px -5px rgba(239, 68, 68, 0.2), 0 4px 6px -2px rgba(239, 68, 68, 0.1)',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-slate-900 font-sans text-slate-300">

    <header class="bg-slate-800 shadow-lg sticky top-0 z-50 border-b border-slate-700">
        <div class="container mx-auto px-4 py-3 flex justify-between items-center">
            <a href="{{ route('pokemon.index') }}" class="text-2xl font-extrabold text-white tracking-wider">
                <span class="text-red-500">Poké</span>dex
            </a>
            
            <nav class="hidden md:flex space-x-2">
                
                <a href="{{ route('pokemon.index') }}" class="px-4 py-2 rounded-lg font-medium transition duration-200
                    {{ ($currentFilter['type'] ?? null) === 'todos' ? 'bg-red-600 text-white' : 'text-slate-300 hover:bg-slate-700 hover:text-white' }}">
                    Inicio
                </a>

                <div class="relative group">
                    <button class="px-4 py-2 rounded-lg font-medium transition duration-200 focus:outline-none 
                                {{ isset($currentFilter['type']) && $currentFilter['type'] !== 'todos' ? 'bg-red-600 text-white' : 'text-slate-300 hover:bg-slate-700 hover:text-white' }}">
                        Tipos
                        <svg class="inline w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </button>
                    <div class="hidden group-hover:block absolute left-0 mt-2 w-56 bg-slate-800 rounded-lg shadow-xl overflow-hidden max-h-96 overflow-y-auto z-50 border border-slate-700">
                        @foreach ($menuData['types'] as $type)
                            <a href="{{ route('pokemon.byType', $type['name']) }}" 
                                class="block px-4 py-2 text-sm capitalize 
                                {{ ($currentFilter['type'] ?? null) === $type['name'] ? 'bg-red-600 text-white font-bold' : 'text-slate-300 hover:bg-slate-700' }}">
                                {{ $type['name'] }}
                            </a>
                        @endforeach
                    </div>
                </div>

                <div class="relative group">
                    <button class="px-4 py-2 rounded-lg font-medium transition duration-200 focus:outline-none
                                {{ isset($currentFilter['generation']) ? 'bg-red-600 text-white' : 'text-slate-300 hover:bg-slate-700 hover:text-white' }}">
                        Generaciones
                        <svg class="inline w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </button>
                    <div class="hidden group-hover:block absolute left-0 mt-2 w-56 bg-slate-800 rounded-lg shadow-xl overflow-hidden max-h-96 overflow-y-auto z-50 border border-slate-700">
                        @foreach ($menuData['generations'] as $generation)
                            <a href="{{ route('pokemon.byGeneration', $generation['name']) }}" 
                                class="block px-4 py-2 text-sm capitalize 
                                {{ ($currentFilter['generation'] ?? null) === $generation['name'] ? 'bg-red-600 text-white font-bold' : 'text-slate-300 hover:bg-slate-700' }}">
                                {{ str_replace('-', ' ', $generation['name']) }}
                            </a>
                        @endforeach
                    </div>
                </div>

                <div class="relative group">
                    <button class="px-4 py-2 rounded-lg font-medium transition duration-200 focus:outline-none
                                {{ isset($currentFilter['habitat']) ? 'bg-red-600 text-white' : 'text-slate-300 hover:bg-slate-700 hover:text-white' }}">
                        Hábitats
                        <svg class="inline w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </button>
                    <div class="hidden group-hover:block absolute right-0 mt-2 w-56 bg-slate-800 rounded-lg shadow-xl overflow-hidden max-h-96 overflow-y-auto z-50 border border-slate-700">
                        @foreach ($menuData['habitats'] as $habitat)
                            <a href="{{ route('pokemon.byHabitat', $habitat['name']) }}" 
                                class="block px-4 py-2 text-sm capitalize 
                                {{ ($currentFilter['habitat'] ?? null) === $habitat['name'] ? 'bg-red-600 text-white font-bold' : 'text-slate-300 hover:bg-slate-700' }}">
                                {{ str_replace('-', ' ', $habitat['name']) }}
                            </a>
                        @endforeach
                    </div>
                </div>

            </nav>
            
            <div class="md:hidden">
                </div>
        </div>
    </header>

    <main class="container mx-auto px-4 py-12">
        <h1 class="text-5xl font-extrabold mb-4 text-center text-white">
            Pokécards
        </h1>
        <p class="text-xl text-center mb-10 text-red-500 font-semibold capitalize">
            @if(isset($currentFilter['title']))
                Mostrando Pokémon por {{ $currentFilter['title'] }}
            @else
                Mostrando los primeros 20 Pokémon
            @endif
        </p>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
            @forelse ($pokemons as $pokemon)
                <div class="bg-slate-800 rounded-xl shadow-2xl border border-slate-700/50 
                            transform transition duration-300 hover:scale-[1.03] hover:shadow-glow-red">
                    
                    <div class="bg-slate-700/50 p-6 rounded-t-xl">
                        <img src="{{ $pokemon['image'] }}" 
                            alt="{{ $pokemon['name'] }}" 
                            class="w-full h-48 object-contain mx-auto"
                            onerror="this.onerror=null;this.src='https://placehold.co/400x400/333333/999999?text=No+Image';">
                    </div>
                    
                    <div class="p-6">
                        <h2 class="text-2xl font-bold mb-3 capitalize text-red-400 text-center">
                            {{ $pokemon['name'] }}
                        </h2>
                        
                        <div class="border-t border-slate-700 pt-3 mt-3 space-y-1">
                            <p class="text-md text-slate-400 font-medium">Tipo(s): 
                                <span class="font-semibold text-slate-200">{{ $pokemon['types'] }}</span>
                            </p>
                            <p class="text-md text-slate-400 font-medium">Altura: 
                                <span class="font-semibold text-slate-200">{{ $pokemon['height'] / 10 }} m</span>
                            </p>
                            <p class="text-md text-slate-400 font-medium">Peso: 
                                <span class="font-semibold text-slate-200">{{ $pokemon['weight'] / 10 }} kg</span>
                            </p>
                        </div>
                        
                        <div class="mt-4 pt-4 border-t-2 border-red-900/50">
                            <h3 class="text-lg font-bold mb-3 text-red-500">
                                Detalles
                            </h3>

                            <div class="mb-3">
                                <h4 class="text-sm font-semibold text-slate-300 mb-1">Habilidades:</h4>
                                <ul class="list-disc list-inside text-sm text-slate-400 pl-2">
                                    @foreach ($pokemon['abilities'] as $ability)
                                        <li class="capitalize">{{ $ability }}</li>
                                    @endforeach
                                </ul>
                            </div>
                            
                            <div>
                                <h4 class="text-sm font-semibold text-slate-300 mb-1">Estadísticas Base:</h4>
                                <ul class="text-xs space-y-1">
                                    @foreach ($pokemon['stats'] as $stat)
                                        <li class="flex justify-between items-center text-slate-400">
                                            <span class="capitalize font-medium">{{ str_replace(['special-attack', 'special-defense'], ['Sp. Atk', 'Sp. Def'], $stat['name']) }}:</span>
                                            <span class="font-bold text-red-400 text-sm">{{ $stat['base_stat'] }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-10 bg-slate-800 rounded-xl shadow-lg border border-slate-700">
                    <p class="text-2xl text-slate-500">No se encontraron Pokémon para este filtro.</p>
                </div>
            @endforelse
        </div>
    </main>

</body>
</html>