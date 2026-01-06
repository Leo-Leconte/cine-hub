<x-layout.app :title="$acteur->nom">

    <div class="max-w-3xl mx-auto mt-12 p-8 bg-gray-900/90 backdrop-blur-sm rounded-3xl shadow-2xl shadow-indigo-500/20 border border-gray-700">

        <h1 class="text-3xl font-extrabold mb-6 text-white text-center border-b border-indigo-500/50 pb-3">
            Détails de l'acteur : <span class="text-indigo-400">{{ $acteur->nom }}</span>
        </h1>

        <div class="mb-6">
            <p class="text-gray-300"><span class="font-semibold">Nom :</span> {{ $acteur->nom }}</p>
            @if($acteur->prenom)
                <p class="text-gray-300"><span class="font-semibold">Prénom :</span> {{ $acteur->prenom }}</p>
            @endif
            @if($acteur->date_naissance)
                <p class="text-gray-300"><span class="font-semibold">Date de naissance :</span> {{ $acteur->date_naissance }}</p>
            @endif
        </div>

        <h2 class="text-2xl font-extrabold mt-6 mb-4 text-white border-b border-indigo-500/50 pb-2">
            Films joués
        </h2>

        @if($acteur->films->isEmpty())
            <p class="text-gray-300">Aucun film lié à cet acteur.</p>
        @else
            <div class="space-y-3">
                @foreach($acteur->films as $film)
                    <div class="bg-gray-800 p-3 rounded-xl border border-gray-600 flex justify-between items-center">
                        <a href="{{ route('films.show', $film->id) }}" class="text-indigo-400 font-semibold hover:underline">
                            {{ $film->titre }}
                        </a>
                        <div class="text-gray-300">
                            <span class="mr-4"><strong>Rôle:</strong> {{ $film->pivot->role }}</span>
                            <span><strong>Note:</strong> {{ $film->pivot->note }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        <div class="pt-6 flex justify-end">
            <a href="{{ url()->previous() }}"
               class="px-6 py-3 bg-gray-700 text-white rounded-full hover:bg-gray-600 transition transform hover:-translate-y-0.5 focus:outline-none focus:ring-4 focus:ring-gray-500 focus:ring-opacity-50">
                Retour
            </a>
        </div>

    </div>

</x-layout.app>
