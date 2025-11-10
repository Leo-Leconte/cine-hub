@props(['film'])

<div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-shadow duration-300 dark:bg-gray-800">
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
</div>
