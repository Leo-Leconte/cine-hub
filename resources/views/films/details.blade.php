<x-layout.app title="Détails">
    <div class="container mx-auto px-4 py-12">
        <div class="bg-white dark:bg-gray-800 shadow-xl rounded-lg overflow-hidden">
            <div class="md:flex">
                <div class="md:flex-shrink-0">
                    @if($film->media)
                        <img class="h-80 w-full object-cover md:w-64"
                             src="{{ $film->media }}"
                             alt="Affiche du film {{ $film->titre }}">
                    @else
                        <img class="h-80 w-full object-cover md:w-64"
                             src="https://picsum.photos/id/100/300/400"
                             alt="Affiche d'un placeholder">
                    @endif
                </div>
                <div class="p-8 flex-1">
                    <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-2">
                        {{ $film->titre }}
                    </h1>

                    <div class="flex items-center mb-6">
                        <span class="bg-yellow-400 text-gray-800 px-3 py-1 rounded-full text-lg font-bold">
                            ⭐ {{ number_format($film->note, 1) }} / 5
                        </span>
                    </div>

                    <div class="mb-8">
                        <h2 class="text-2xl font-semibold text-gray-800 dark:text-gray-100 mb-3">Synopsis</h2>
                        <p class="text-gray-600 dark:text-gray-300 leading-relaxed">
                            {{ $film->synopsis }}
                        </p>
                    </div>

                    <div class="border-t border-gray-200 dark:border-gray-700 pt-6">
                        <div class="flex flex-wrap gap-6">
                            <div class="flex items-center text-lg text-gray-700 dark:text-gray-300">
                                <span class="font-medium">Durée :</span> <span class="ml-2 font-bold text-blue-600 dark:text-blue-400">{{ $film->duree }} min</span>
                            </div>

                            <div class="flex items-center text-lg text-gray-700 dark:text-gray-300">
                                <span class="font-medium">Sortie :</span> <span class="ml-2">{{ \Carbon\Carbon::parse($film->date_sortie)->format('d/m/Y') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- SECTION ACTEURS --}}
        <div class="mt-12">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">
                Acteurs
            </h2>

            @if($film->acteurs->isEmpty())
                <p class="text-gray-600 dark:text-gray-400 italic">
                    Aucun acteur associé à ce film.
                </p>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach($film->acteurs as $acteur)
                        <x-acteur-card :acteur="$acteur" />
                    @endforeach
                </div>
            @endif
        </div>

        {{-- SECTION COMMENTAIRES --}}
        <div class="mt-12">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">
                Commentaires
            </h2>

            @if($film->commentaires->where('statut', 'valide')->isEmpty())
                <p class="text-gray-600 dark:text-gray-400 italic">
                    Aucun commentaire pour ce film.
                </p>
            @else
                <div class="space-y-4">
                    @foreach($film->commentaires->where('statut', 'valide') as $commentaire)
                        <x-commentaire-card :commentaire="$commentaire" />
                    @endforeach
                </div>
            @endif
        </div>


        <div class="mt-8 text-center">
            <a href="{{ route('films.index') }}"
               class="inline-flex items-center justify-center border align-middle select-none font-sans font-medium text-center transition-all ease-in disabled:opacity-50 disabled:shadow-none disabled:cursor-not-allowed focus:shadow-none text-base py-3 px-6 shadow-md bg-stone-700 text-white hover:bg-stone-800 duration-150 rounded-lg hover:shadow-lg"
            >
                ← Retour à la liste des films
            </a>
        </div>
    </div>
</x-layout.app>
