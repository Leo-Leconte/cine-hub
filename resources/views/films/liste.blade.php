<x-layout.app title="Films">
    <div class="container mx-auto px-4 py-8">
        <!-- Titre de la page -->
        <div class="text-center mb-8">
            <h1 class="text-4xl font-bold text-gray-800 mb-2">{{ $titre }}</h1>
            <p class="text-gray-600">{{ $films->count() }} film(s) trouvé(s)</p>
        </div>

        <!-- Formulaire de filtre -->
        <form action="{{ route('films.index') }}">
            <div class="max-w-1/2 pl-10 mb-4 py-4 mt-4 flex items-center gap-3 border border-gray-200 pb-4 dark:border-gray-700 rounded-2xl">
                <label for="duree" class="block text-sm font-medium text-gray-700 dark:text-gray-200">
                    Durée :
                </label>
                <select
                    name="duree"
                    id="duree"
                    class="mt-0.5 w-10rem rounded border-gray-300 shadow-sm sm:text-sm dark:border-gray-600 dark:bg-gray-900 dark:text-white"
                >
                    <option value="All">Toutes</option>
                    @foreach($categories as $key => $label)
                        <option value="{{ $key }}" @selected($duree === $key)>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
                <button type="submit"
                        class="inline-flex items-center justify-center border align-middle select-none font-sans font-medium text-center transition-all ease-in disabled:opacity-50 disabled:shadow-none disabled:cursor-not-allowed focus:shadow-none text-sm py-2 px-4 shadow-sm bg-transparent relative text-stone-700 hover:text-stone-700 border-stone-500 hover:bg-transparent duration-150 hover:border-stone-600 rounded-full hover:opacity-60 hover:shadow-none"
                >
                    Filtrer
                </button>
            </div>
        </form>

        <!-- Liste des films -->
        @if($films->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($films as $film)
                    <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-shadow duration-300 dark:bg-gray-800">
                        <a href="{{ route('films.show', $film) }}">
                            <div class="p-6">
                                <!-- Titre et note -->
                                <div class="flex justify-between items-start mb-3">
                                    <h3 class="text-xl font-bold text-gray-800 dark:text-white flex-1">
                                        {{ $film->titre }}
                                    </h3>
                                    <span class="bg-yellow-400 text-gray-800 px-2 py-1 rounded text-sm font-semibold ml-2">
                                        {{ number_format($film->note, 1) }}
                                    </span>
                                </div>

                                <!-- Synopsis -->
                                <p class="text-gray-600 dark:text-gray-300 text-sm mb-4 line-clamp-3">
                                    {{ $film->synopsis }}
                                </p>

                                <!-- Informations -->
                                <div class="flex justify-between items-center text-sm text-gray-500 dark:text-gray-400 pt-3 border-t border-gray-200 dark:border-gray-700">
                                    <span class="flex items-center">
                                        {{ \Carbon\Carbon::parse($film->date_sortie)->format('d/m/Y') }}
                                    </span>
                                    <span class="flex items-center font-semibold text-blue-600 dark:text-blue-400">
                                         {{ $film->duree }} min
                                    </span>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        @else
            <!-- Message si aucun film -->
            <div class="text-center py-12 bg-gray-50 dark:bg-gray-800 rounded-lg">
                <p class="mt-4 text-gray-500 dark:text-gray-400 text-lg">
                    Aucun film trouvé pour cette durée.
                </p>
                <a href="{{ route('films.index') }}" class="mt-4 inline-block text-blue-600 hover:text-blue-700 font-medium">
                    Voir tous les films
                </a>
            </div>
        @endif
    </div>
</x-layout.app>
