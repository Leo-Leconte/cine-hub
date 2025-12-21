@props(['acteur'])

<div class="p-4 border border-gray-300 dark:border-gray-600 rounded-xl shadow-sm bg-white dark:bg-gray-800 hover:shadow-md transition flex flex-col gap-2">
    {{-- Nom de l'acteur --}}
    <span class="text-lg md:text-xl font-bold text-gray-900 dark:text-gray-100 truncate">
        {{ $acteur->nom }}
    </span>

    {{-- Rôle --}}
    <p class="text-gray-800 dark:text-gray-200">
        <span class="font-semibold">Rôle :</span>
        <span class="inline-block bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 px-2 py-0.5 rounded-full text-sm ml-2">
            {{ $acteur->pivot->role }}
        </span>
    </p>

    {{-- Note --}}
    <p class="text-gray-800 dark:text-gray-200">
        <span class="font-semibold">Note :</span>
        <span class="inline-block bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-200 px-2 py-0.5 rounded-full text-sm ml-2">
            {{ $acteur->pivot->note }}/10
        </span>
    </p>
</div>
