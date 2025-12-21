<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Mes commentaires
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            @if($commentaires->isEmpty())
                <p class="text-gray-600 dark:text-gray-400">Vous n'avez pas encore de commentaires.</p>
            @else
                @foreach($commentaires as $commentaire)
                    <x-commentaire-card :commentaire="$commentaire" :showStatus="true">
                        <div class="mt-3 text-sm text-gray-500">
                            Film : <a href="{{ route('films.details', $commentaire->film) }}" class="text-blue-600 hover:underline">
                                {{ $commentaire->film->titre }}
                            </a>
                        </div>
                        <div class="mt-4 flex space-x-3">
                            <a href="{{ route('commentaires.edit', $commentaire) }}"
                               class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg">
                                Modifier
                            </a>
                            <form action="{{ route('commentaires.destroy', $commentaire) }}" method="POST"
                                  onsubmit="return confirm('Supprimer ce commentaire ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg">
                                    Supprimer
                                </button>
                            </form>
                        </div>
                    </x-commentaire-card>
                @endforeach
            @endif
        </div>
    </div>
</x-app-layout>
