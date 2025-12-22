<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Commentaires en attente de validation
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
                <p class="text-gray-600 dark:text-gray-400">Aucun commentaire en attente.</p>
            @else
                @foreach($commentaires as $commentaire)
                    <x-commentaire-card :commentaire="$commentaire" :showStatus="true">
                        <div class="mt-3 text-sm text-gray-500">
                            Film : <strong>{{ $commentaire->film->titre }}</strong>
                        </div>
                        <div class="mt-4 flex space-x-3">
                            <form action="{{ route('admin.commentaires.valider', $commentaire) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg">
                                    Valider
                                </button>
                            </form>
                            <form action="{{ route('admin.commentaires.supprimer', $commentaire) }}" method="POST">
                                @csrf
                                @method('PATCH')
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
