<x-layout.app title="Créer un film">
    {{-- Conteneur principal (La carte) : Style sombre, coins arrondis, ombre stylisée --}}
    <div class="max-w-xl mx-auto mt-12 mb-10 p-8 bg-gray-900/90 backdrop-blur-sm rounded-3xl shadow-2xl shadow-indigo-500/20 border border-gray-700">

        <h1 class="text-3xl font-extrabold mb-8 text-white text-center border-b border-indigo-600/50 pb-3">
            Ajouter un nouveau <span class="text-indigo-400">film</span>
        </h1>

        @if ($errors->any())
            {{-- Style pour les erreurs adapté au thème sombre --}}
            <div class="w-full max-w-lg mx-auto bg-red-900/50 border border-red-700 text-red-300 px-4 py-3 rounded-xl relative mb-6">
                <p class="font-bold text-lg">Erreur de validation</p>
                <ul class="mt-2 list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('films.store') }}" method="POST"
              class="space-y-6">
            @csrf

            {{-- Utilisation d'un groupe div pour la gestion des erreurs et l'affichage des champs --}}
            <div @error('titre') class="border border-red-500 rounded-lg p-3 bg-red-900/20" @enderror>
                <label for="titre" class="block text-sm font-medium text-gray-300 mb-1">Titre</label>
                <input type="text" id="titre" name="titre" value="{{ old('titre') }}"
                       class="block w-full px-4 py-3 bg-gray-700/50 border border-gray-600 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm transition duration-150"
                       required>
                @error('titre')
                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div @error('date_sortie') class="border border-red-500 rounded-lg p-3 bg-red-900/20" @enderror>
                <label for="date_sortie" class="block text-sm font-medium text-gray-300 mb-1">Date de sortie</label>
                {{-- Input type date adapté pour le thème sombre --}}
                <input type="date" id="date_sortie" name="date_sortie" value="{{ old('date_sortie') }}"
                       class="block w-full px-4 py-3 bg-gray-700/50 border border-gray-600 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm transition duration-150"
                       style="color-scheme: dark;">
                @error('date_sortie')
                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div @error('synopsis') class="border border-red-500 rounded-lg p-3 bg-red-900/20" @enderror>
                <label for="synopsis" class="block text-sm font-medium text-gray-300 mb-1">Synopsis</label>
                <textarea id="synopsis" name="synopsis" rows="4"
                          class="block w-full px-4 py-3 bg-gray-700/50 border border-gray-600 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm transition duration-150"
                          placeholder="Un résumé de l'histoire...">{{ old('synopsis') }}</textarea>
                @error('synopsis')
                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div @error('duree') class="border border-red-500 rounded-lg p-3 bg-red-900/20" @enderror>
                <label for="duree" class="block text-sm font-medium text-gray-300 mb-1">Durée (en minutes)</label>
                <input type="number" id="duree" name="duree" value="{{ old('duree') }}"
                       class="block w-full px-4 py-3 bg-gray-700/50 border border-gray-600 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm transition duration-150"
                       placeholder="Ex: 120">
                @error('duree')
                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div @error('note') class="border border-red-500 rounded-lg p-3 bg-red-900/20" @enderror>
                <label for="note" class="block text-sm font-medium text-gray-300 mb-1">Note (/5)</label>
                <input type="number" id="note" name="note" step="0.1" min="0" max="5" value="{{ old('note') }}"
                       class="block w-full px-4 py-3 bg-gray-700/50 border border-gray-600 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm transition duration-150"
                       placeholder="Ex: 4.5">
                @error('note')
                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div @error('media') class="border border-red-500 rounded-lg p-3 bg-red-900/20" @enderror>
                <label for="media" class="block text-sm font-medium text-gray-300 mb-1">URL de l’affiche</label>
                <input type="url" id="media" name="media" value="{{ old('media') }}"
                       class="block w-full px-4 py-3 bg-gray-700/50 border border-gray-600 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm transition duration-150"
                       placeholder="https://exemple.com/affiche.jpg">
                @error('media')
                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-between pt-4">
                {{-- Bouton Annuler stylisé --}}
                <a href="{{ route('films.index') }}"
                   class="py-3 px-6 text-center font-bold rounded-full text-gray-300 bg-gray-700/50 border border-gray-600 hover:bg-gray-600/70 transition duration-300 transform hover:-translate-y-0.5 focus:outline-none focus:ring-4 focus:ring-gray-500 focus:ring-opacity-50">
                    Annuler
                </a>

                {{-- Bouton Enregistrer stylisé avec les couleurs indigo --}}
                <button type="submit"
                        class="py-3 px-6 font-bold rounded-full text-white bg-indigo-600 hover:bg-indigo-700 transition duration-300 transform hover:-translate-y-0.5 focus:outline-none focus:ring-4 focus:ring-indigo-500 focus:ring-opacity-50">
                    Enregistrer
                </button>
            </div>
        </form>
    </div>
</x-layout.app>
