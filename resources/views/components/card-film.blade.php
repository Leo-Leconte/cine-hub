@props(['film'])

<div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-shadow duration-300 dark:bg-gray-800">
    <div class="p-6 flex flex-col justify-between h-full">
        <!-- Titre et note -->
        <div>
            <div class="flex justify-between items-start mb-3">
                <h3 class="text-xl font-bold text-gray-800 dark:text-white flex-1">
                    {{ $film->titre }}
                </h3>
                @if($film->note)
                    <span class="bg-yellow-400 text-gray-800 px-2 py-1 rounded text-sm font-semibold ml-2">
                        {{ number_format($film->note, 1) }}
                    </span>
                @endif
            </div>

            <!-- Synopsis -->
            @if($film->synopsis)
                <p class="text-gray-600 dark:text-gray-300 text-sm mb-4 line-clamp-3">
                    {{ $film->synopsis }}
                </p>
            @endif

            <!-- Informations -->
            <div class="flex justify-between items-center text-sm text-gray-500 dark:text-gray-400 pt-3 border-t border-gray-200 dark:border-gray-700 mb-4">
                <span class="flex items-center">
                    {{ \Carbon\Carbon::parse($film->date_sortie)->format('d/m/Y') }}
                </span>
                <span class="flex items-center font-semibold text-blue-600 dark:text-blue-400">
                    {{ $film->duree }} min
                </span>
            </div>
        </div>

        <!-- Boutons d'action -->
        <div class="flex justify-between mt-auto space-x-2 pt-3 border-t border-gray-200 dark:border-gray-700">
            @can('view', $film)
                <a href="{{ route('films.show', $film) }}"
                   class="flex-1 text-center px-3 py-2 bg-gray-200 text-gray-800 rounded-lg text-sm font-medium hover:bg-gray-300 transition">
                    Afficher
                </a>
            @endcan
            @can('update', $film)
                <a href="{{ route('films.edit', $film->id) }}"
                   class="flex-1 text-center px-3 py-2 bg-yellow-400 text-gray-800 rounded-lg text-sm font-medium hover:bg-yellow-500 transition">
                    Éditer
                </a>
            @endcan
            @can('delete', $film)
                <form action="{{ route('films.destroy', $film->id) }}" method="POST" class="flex-1">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            onclick="return confirm('Voulez-vous vraiment supprimer ce film ?')"
                            class="w-full px-3 py-2 bg-red-600 text-white rounded-lg text-sm font-medium hover:bg-red-700 transition">
                        Supprimer
                    </button>
                </form>
            @endcan
        </div>
    </div>
</div>
