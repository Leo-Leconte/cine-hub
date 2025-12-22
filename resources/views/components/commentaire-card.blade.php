@props(['commentaire', 'showStatus' => false])

<div class="bg-white dark:bg-gray-700 rounded-lg shadow p-4 mb-4">
    <div class="flex items-start justify-between">
        <div class="flex items-center space-x-3">
            <div class="w-10 h-10 bg-blue-500 rounded-full flex items-center justify-center text-white font-bold">
                {{ strtoupper(substr($commentaire->user->name, 0, 1)) }}
            </div>
            <div>
                <p class="font-semibold text-gray-900 dark:text-white">
                    {{ $commentaire->user->name }}
                </p>
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    {{ $commentaire->created_at->format('d/m/Y à H:i') }}
                </p>
            </div>
        </div>
        <div class="flex items-center space-x-2">
            <span class="text-yellow-500">★ {{ number_format($commentaire->note, 1) }}/5</span>
            @if($showStatus)
                <span class="px-2 py-1 text-xs rounded-full
                    @if($commentaire->statut === 'validé') bg-green-100 text-green-800
                    @elseif($commentaire->statut === 'en_attente') bg-yellow-100 text-yellow-800
                    @else bg-red-100 text-red-800
                    @endif">
                    {{ ucfirst(str_replace('_', ' ', $commentaire->statut)) }}
                </span>
            @endif
        </div>
    </div>
    <h4 class="mt-3 font-semibold text-gray-800 dark:text-gray-200">{{ $commentaire->titre }}</h4>
    <p class="mt-1 text-gray-600 dark:text-gray-300 leading-relaxed">
        {{ $commentaire->content }}
    </p>
    {{ $slot }}
</div>
