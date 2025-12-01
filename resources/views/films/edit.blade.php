<x-layout.app title="Modifier un film">

    {{-- Conteneur de la carte de formulaire : Largeur ajustée pour un look plus pro, couleur de fond sombre pour contraster avec le dégradé du body --}}
    <div class="max-w-2xl mx-auto bg-gray-900/90 backdrop-blur-sm p-8 rounded-3xl shadow-2xl shadow-indigo-500/10 mt-10 border border-gray-700">

        <h1 class="text-3xl font-extrabold mb-8 text-center text-white border-b border-indigo-500/50 pb-3">
            <span class="text-indigo-400">Modifier</span> le Film : {{ Str::limit($film->titre, 25) }}
        </h1>

        {{-- Affichage des erreurs - Adapté au thème sombre --}}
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

            {{-- 6. Champ Affiche (URL) --}}
            <div>
                <label for="media" class="block font-semibold mb-2 text-gray-300">Affiche (URL)</label>
                <input type="url" name="media" id="media"
                       value="{{ old('media', $film->media) }}"
                       class="w-full bg-gray-700/50 border border-gray-600 rounded-xl p-3 text-white placeholder-gray-400 focus:border-indigo-500 focus:ring-indigo-500 @error('media') border-red-500 @enderror">
                @error('media')
                <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div class="pt-4 flex justify-end">
                <button type="submit"
                        class="px-8 py-3 bg-indigo-600 text-white font-bold rounded-full shadow-lg hover:bg-indigo-700 transition transform hover:-translate-y-0.5 focus:outline-none focus:ring-4 focus:ring-indigo-500 focus:ring-opacity-50">
                    Mettre à jour le Film
                </button>
            </div>
        </form>
    </div>
</x-layout.app>
