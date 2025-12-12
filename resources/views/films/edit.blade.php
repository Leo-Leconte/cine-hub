<x-layout.app title="Modifier un film">

    {{-- Mon conteneur de carte principal : Je l'ai ajusté pour qu'il ait un look plus pro et qu'il contraste avec le fond. --}}
    <div class="max-w-2xl mx-auto bg-gray-900/90 backdrop-blur-sm p-8 rounded-3xl shadow-2xl shadow-indigo-500/10 mt-10 border border-gray-700">

        <h1 class="text-3xl font-extrabold mb-8 text-center text-white border-b border-indigo-500/50 pb-3">
            <span class="text-indigo-400">Modifier</span> le Film : {{ Str::limit($film->titre, 25) }}
        </h1>

        {{-- J'affiche ici les messages flash si l'action précédente a réussi. --}}
        @if (session('success'))
            <div class="mb-6 p-4 bg-green-900/50 text-green-300 rounded-xl border border-green-700 shadow-inner">
                {{ session('success') }}
            </div>
        @endif

        {{-- J'affiche les erreurs de validation ici, au cas où l'utilisateur en commettrait. --}}
        @if ($errors->any())
            <div class="mb-6 p-4 bg-red-900/50 text-red-300 rounded-xl border border-red-700 shadow-inner">
                <p class="font-bold mb-2">Oups ! Les erreurs suivantes ont été détectées :</p>
                <ul class="list-disc ml-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- FORMULAIRE PRINCIPAL (Mise à jour des informations du film) --}}
        <form action="{{ route('films.update', $film->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            {{-- 1. Champ Titre --}}
            <div>
                <label for="titre" class="block font-semibold mb-2 text-gray-300">Titre</label>
                <input type="text" name="titre" id="titre"
                       value="{{ old('titre', $film->titre) }}"
                       class="w-full bg-gray-700/50 border border-gray-600 rounded-xl p-3 text-white placeholder-gray-400 focus:border-indigo-500 focus:ring-indigo-500 @error('titre') border-red-500 @enderror"
                       required>
                @error('titre')
                <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>

            {{-- 2. Champ Date de sortie --}}
            <div>
                <label for="date_sortie" class="block font-semibold mb-2 text-gray-300">Date de sortie</label>
                <input type="date" name="date_sortie" id="date_sortie"
                       value="{{ old('date_sortie', $film->date_sortie) }}"
                       class="w-full bg-gray-700/50 border border-gray-600 rounded-xl p-3 text-white placeholder-gray-400 focus:border-indigo-500 focus:ring-indigo-500 @error('date_sortie') border-red-500 @enderror">
                @error('date_sortie')
                <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>

            {{-- 3. Champ Synopsis --}}
            <div>
                <label for="synopsis" class="block font-semibold mb-2 text-gray-300">Synopsis</label>
                <textarea name="synopsis" id="synopsis" rows="4"
                          class="w-full bg-gray-700/50 border border-gray-600 rounded-xl p-3 text-white placeholder-gray-400 focus:border-indigo-500 focus:ring-indigo-500 @error('synopsis') border-red-500 @enderror">{{ old('synopsis', $film->synopsis) }}</textarea>
                @error('synopsis')
                <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- 4. Champ Durée --}}
                <div>
                    <label for="duree" class="block font-semibold mb-2 text-gray-300">Durée (en minutes)</label>
                    <input type="number" name="duree" id="duree"
                           value="{{ old('duree', $film->duree) }}"
                           class="w-full bg-gray-700/50 border border-gray-600 rounded-xl p-3 text-white placeholder-gray-400 focus:border-indigo-500 focus:ring-indigo-500 @error('duree') border-red-500 @enderror">
                    @error('duree')
                    <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                {{-- 5. Champ Note --}}
                <div>
                    <label for="note" class="block font-semibold mb-2 text-gray-300">Note</label>
                    <input type="number" step="0.1" name="note" id="note"
                           value="{{ old('note', $film->note) }}"
                           class="w-full bg-gray-700/50 border border-gray-600 rounded-xl p-3 text-white placeholder-gray-400 focus:border-indigo-500 focus:ring-indigo-500 @error('note') border-red-500 @enderror">
                    @error('note')
                    <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- J'ai supprimé affiche(url) du coup, car les médias sont gérés dans une table dédiée --}}

            <div class="pt-4 flex justify-end">
                <button type="submit"
                        class="px-8 py-3 bg-indigo-600 text-white font-bold rounded-full shadow-lg hover:bg-indigo-700 transition transform hover:-translate-y-0.5 focus:outline-none focus:ring-4 focus:ring-indigo-500 focus:ring-opacity-50">
                    Mettre à jour les informations du Film
                </button>
            </div>
        </form>

    </div>

    {{-- Mon nouveau conteneur pour la gestion des médias (pour la 1.1) --}}
    <div class="max-w-2xl mx-auto bg-gray-900/90 backdrop-blur-sm p-8 rounded-3xl shadow-2xl shadow-indigo-500/10 mt-10 mb-10 border border-gray-700">
        <h2 class="text-2xl font-extrabold mb-6 text-center text-white border-b border-indigo-500/50 pb-3">
            <span class="text-indigo-400">Gestion</span> des Médias
        </h2>

        {{-- Bloc pour l'ajout de médias (Upload) --}}
        <div class="mb-8 p-6 bg-gray-800 rounded-xl border border-gray-700">
            <h3 class="text-xl font-semibold mb-4 text-white">Ajouter un nouveau Média (Affiche, Bande-annonce...)</h3>

            {{-- Le formulaire doit avoir enctype="multipart/form-data" pour l'upload de fichiers. --}}
            <form action="{{ route('medias.upload') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf

                {{-- J'utilise ce champ caché pour associer le média au film actuel dans le MediaController. --}}
                <input type="hidden" name="film_id" value="{{ $film->id }}">

                <div>
                    <label for="mediaFile" class="block font-semibold mb-2 text-gray-300">Fichier à télécharger</label>
                    <input type="file" class="w-full bg-gray-700/50 border border-gray-600 rounded-xl p-3 text-white placeholder-gray-400 focus:border-indigo-500 focus:ring-indigo-500 @error('file') border-red-500 @enderror" id="mediaFile" name="file" required>
                    <div class="text-gray-400 text-sm mt-2">Max 20MB. Formats acceptés : Images (.jpg, .png), Vidéos (.mp4, .mov), PDF.</div>
                    @error('file') <div class="text-red-400 text-sm mt-2">{{ $message }}</div> @enderror
                </div>

                <div>
                    <label for="description_media" class="block font-semibold mb-2 text-gray-300">Description (optionnel)</label>
                    <input type="text" name="description" id="description_media"
                           value="{{ old('description') }}"
                           class="w-full bg-gray-700/50 border border-gray-600 rounded-xl p-3 text-white placeholder-gray-400 focus:border-indigo-500 focus:ring-indigo-500 @error('description') border-red-500 @enderror">
                </div>

                <div class="flex justify-end pt-2">
                    <button type="submit" class="px-6 py-2 bg-indigo-600 text-white font-bold rounded-xl shadow-md hover:bg-indigo-700 transition">
                        Télécharger le Média
                    </button>
                </div>
            </form>
        </div>


        {{-- Liste des médias existants --}}
        <div class="p-6 bg-gray-800 rounded-xl border border-gray-700">
            <h3 class="text-xl font-semibold mb-4 text-white">Médias associés ({{ $film->medias->count() }})</h3>

            @if ($film->medias->isEmpty())
                <p class="text-gray-400 text-center py-4">Ce film n'a encore aucun média associé.</p>
            @else
                <ul class="space-y-4">
                    @foreach ($film->medias as $media)
                        <li class="bg-gray-700 p-3 rounded-lg flex justify-between items-center transition hover:bg-gray-600">
                            <div class="flex-grow">
                                <p class="font-bold text-white truncate max-w-xs md:max-w-lg" title="{{ $media->url }}">
                                    {{-- J'utilise les méthodes isImage, isVideo que j'ai définies dans le modèle Media.php --}}
                                    @if ($media->isImage())
                                        <i class="fas fa-image text-indigo-400 mr-2"></i>
                                    @elseif ($media->isVideo())
                                        <i class="fas fa-video text-red-400 mr-2"></i>
                                    @else
                                        <i class="fas fa-file text-yellow-400 mr-2"></i>
                                    @endif
                                    {{ Str::limit(basename($media->url), 50) }}
                                </p>
                                <p class="text-sm text-gray-400 mt-1">
                                    {{ $media->description ?: 'Pas de description' }}
                                    <span class="badge bg-indigo-500/50 text-xs ml-2">{{ $media->type }}</span>
                                </p>
                                {{-- J'utilise l'accesseur $media->full_url pour obtenir le lien complet (local ou externe) --}}
                                <a href="{{ $media->full_url }}" target="_blank" class="text-indigo-400 hover:text-indigo-300 text-sm mt-1 inline-block">
                                    Voir le fichier
                                </a>
                            </div>

                            {{-- Formulaire de suppression --}}
                            <form action="{{ route('medias.delete', $media->id) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce média ? Cette action est irréversible.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm bg-red-600 hover:bg-red-700 text-white p-2 rounded-full transition">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
</x-layout.app>
