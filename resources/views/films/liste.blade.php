<x-layout.app title="Films">
    <div class="container mx-auto px-4 py-8">
        <div class="text-center mb-8">
            <h1 class="text-4xl font-bold text-white mb-2">{{ $titre }}</h1>
            <p class="text-gray-600">{{ $films->count() }} film(s) trouvé(s)</p>
        </div>

        <div class="mb-6">
            @can('create', App\Models\Film::class)
                <a href="{{ route('films.create') }}"
                   class="inline-block px-5 py-2 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition">
                    + Ajouter un film
                </a>
            @endcan
        </div>

        <form action="{{ route('films.index') }}" method="GET">
            <div class="w-full p-4 mt-4 mb-8 flex flex-col md:flex-row items-center gap-4 border border-gray-200 bg-white shadow-md rounded-lg dark:bg-gray-800 dark:border-gray-700">

                <div class="flex items-center gap-2 w-full md:w-auto">
                    <label for="titre" class="shrink-0 text-sm font-medium text-gray-700 dark:text-gray-200">
                        Titre :
                    </label>
                    <input
                        type="text"
                        name="titre"
                        id="titre"
                        placeholder="Rechercher par titre..."
                        value="{{ $titreFilter ?? '' }}"
                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm dark:border-gray-600 dark:bg-gray-900 dark:text-white"
                    >
                </div>

                <div class="flex items-center gap-2 w-full md:w-auto">
                    <label for="duree" class="shrink-0 text-sm font-medium text-gray-700 dark:text-gray-200">
                        Durée :
                    </label>
                    <select
                        name="duree"
                        id="duree"
                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm dark:border-gray-600 dark:bg-gray-900 dark:text-white"
                    >
                        <option value="All">Toutes</option>
                        @foreach($categories as $key => $label)
                            <option value="{{ $key }}" @selected($duree === $key)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <button type="submit"
                        class="w-full md:w-auto px-4 py-2 bg-blue-600 text-white font-semibold rounded-md hover:bg-blue-700 transition duration-150 shadow-sm">
                    Filtrer
                </button>

                @if(($titreFilter ?? false) || $duree != 'All')
                    <a href="{{ route('films.index', ['duree' => 'All', 'titre' => '']) }}"
                       class="w-full md:w-auto text-center text-sm px-4 py-2 text-red-600 font-medium border border-red-300 rounded-md hover:bg-red-50 transition duration-150">
                        Réinitialiser
                    </a>
                @endif
            </div>
        </form>

        @if($films->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($films as $film)
                    <x-card-film :film="$film" />
                @endforeach
            </div>
        @else
            <div class="text-center py-12 bg-gray-50 dark:bg-gray-800 rounded-lg">
                <p class="mt-4 text-gray-500 dark:text-gray-400 text-lg">
                    Aucun film trouvé correspondant aux critères.
                </p>
                <a href="{{ route('films.index') }}" class="mt-4 inline-block text-blue-600 hover:text-blue-700 font-medium">
                    Voir tous les films
                </a>
            </div>
        @endif
    </div>
</x-layout.app>
