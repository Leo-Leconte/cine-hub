<x-layout.app title="Détails du film">
    <div class="container mx-auto px-4 py-12">

        <div class="bg-white dark:bg-gray-800 shadow-xl rounded-lg overflow-hidden">
            <div class="md:flex">
                <div class="md:flex-shrink-0 p-4">
                    @if($film->affiche)
                        <img class="h-80 w-full object-contain md:w-64
                                    rounded-lg shadow-lg border border-gray-200
                                    dark:border-gray-700"
                             src="{{ $film->affiche->full_url }}"
                             alt="Affiche du film {{ $film->titre }}">
                    @else
                        <img class="h-80 w-full object-contain md:w-64
                                    rounded-lg shadow-lg border border-gray-200
                                    dark:border-gray-700"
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

        @if($film->genres->isNotEmpty())
            <div class="mt-12 bg-white dark:bg-gray-800 shadow-xl rounded-lg p-6">
                <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-4 border-b pb-2">Genres</h2>
                <div class="flex flex-wrap gap-3">
                    @foreach($film->genres as $genre)
                        <span class="bg-blue-100 text-blue-800 text-sm font-medium mr-2 px-3 py-1 rounded-full dark:bg-blue-900 dark:text-blue-300">
                            {{ $genre->nom }}
                        </span>
                    @endforeach
                </div>
            </div>
        @endif

        @if($film->acteurs->isNotEmpty())
            <div class="mt-12 bg-white dark:bg-gray-800 shadow-xl rounded-lg p-6">
                <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-4 border-b pb-2">Distribution Principale</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($film->acteurs as $acteur)
                        <div class="p-4 border border-gray-200 dark:border-gray-700 rounded-lg bg-gray-50 dark:bg-gray-700">
                            <p class="text-xl font-semibold text-gray-900 dark:text-white">{{ $acteur->nom }}</p>
                            <p class="text-sm text-gray-500 dark:text-gray-300 mt-1">
                                Rôle : <span class="font-bold text-purple-600 dark:text-purple-400">{{ $acteur->pivot->role }}</span>
                            </p>
                            <p class="text-sm text-gray-500 dark:text-gray-300">
                                Note de performance : <span class="font-bold">{{ number_format($acteur->pivot->note, 1) }} / 10</span>
                            </p>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        {{--- NOUVELLE SECTION : COMMENTAIRES (Utilise un Grid) ---}}
        <div class="mt-12 bg-white dark:bg-gray-800 shadow-xl rounded-lg p-6">
            <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-4 border-b pb-2">Commentaires ({{ $film->commentaires->count() }})</h2>

            @if($film->commentaires->isNotEmpty())
                {{-- Début de la Grille (2 colonnes sur écrans moyens et grands) --}}
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                    @foreach($film->commentaires as $commentaire)
                        {{-- Condition pour n'afficher que les commentaires approuvés --}}
                            {{-- Chaque élément de la grille --}}
                            <div class="p-4 border-l-4 border-indigo-500 bg-gray-50 dark:bg-gray-700 rounded-r-lg shadow-sm flex flex-col justify-between h-full">
                                <div>
                                    <div class="flex justify-between items-start mb-2">
                                        <p class="font-semibold text-gray-800 dark:text-white truncate">
                                            {{ $commentaire->user->name ?? 'Utilisateur Inconnu' }}
                                        </p>
                                        <span class="text-sm text-gray-500 dark:text-gray-400 flex-shrink-0 ml-2">
                                    ⭐ {{ number_format($commentaire->note, 1) }} / 5
                                </span>
                                    </div>
                                    <p class="text-gray-600 dark:text-gray-300 mt-2 italic text-sm">
                                        "{{ Str::limit($commentaire->content, 150) }}"
                                    </p>
                                </div>
                                <p class="text-xs text-gray-400 mt-3 text-right">
                                    Posté le {{ $commentaire->created_at->format('d/m/Y') }}
                                </p>
                            </div>
                    @endforeach
                </div>
                {{-- Fin de la Grille --}}
            @else
                <p class="text-gray-500 dark:text-gray-400 italic">Aucun commentaire n'a été publié pour ce film.</p>
            @endif
        </div>

        @if($film->bande_annonce)
            <div class="mt-12 bg-white dark:bg-gray-800 shadow-xl rounded-lg p-6">
                <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-4 border-b pb-2">Bande-Annonce</h2>
                <div class="aspect-w-16 aspect-h-9 w-full">

                    @if (Str::contains($film->bande_annonce->url, ['youtube.com', 'youtu.be']))
                        <iframe class="w-full h-96 rounded-lg"
                                src="{{ $film->bande_annonce->full_url }}"
                                title="Bande-annonce de {{ $film->titre }}"
                                frameborder="0"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                allowfullscreen></iframe>
                    @else
                        <video controls class="w-full h-96 rounded-lg">
                            <source src="{{ $film->bande_annonce->full_url }}" type="{{ $film->bande_annonce->type }}">
                            Votre navigateur ne supporte pas la balise vidéo.
                        </video>
                    @endif
                </div>
            </div>
        @endif

        @if($film->media_secondaire)
            <div class="mt-12 bg-white dark:bg-gray-800 shadow-xl rounded-lg p-6">
                <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-4 border-b pb-2">Média Secondaire ({{ $film->media_secondaire->description ?: 'Document' }})</h2>
                <a href="{{ $film->media_secondaire->full_url }}"
                   target="_blank"
                   class="text-lg text-blue-500 hover:text-blue-700 underline flex items-center"
                   title="Ouvrir le média secondaire">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                    </svg>
                    Cliquer ici pour télécharger/voir le document ({{ $film->media_secondaire->type }})
                </a>
            </div>
        @endif

        <div class="mt-8 text-center">
            <a href="{{ route('films.index') }}"
               class="inline-flex items-center justify-center border align-middle select-none font-sans font-medium text-center transition-all ease-in disabled:opacity-50 disabled:shadow-none disabled:cursor-not-allowed focus:shadow-none text-base py-3 px-6 shadow-md bg-stone-700 text-white hover:bg-stone-800 duration-150 rounded-lg hover:shadow-lg"
            >
                ← Retour à la liste des films
            </a>
        </div>
    </div>
</x-layout.app>
