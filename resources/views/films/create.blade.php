<x-layout.app title="Créer un film">

    <div class="max-w-2xl mx-auto mt-12 mb-10 p-8 bg-gray-900/90 backdrop-blur-sm rounded-3xl shadow-2xl shadow-indigo-500/20 border border-gray-700">

        <h1 class="text-3xl font-extrabold mb-8 text-white text-center border-b border-indigo-600/50 pb-3">
            Ajouter un nouveau <span class="text-indigo-400">film</span>
        </h1>

        @if ($errors->any())
            <div class="w-full max-w-lg mx-auto bg-red-900/50 border border-red-700 text-red-300 px-4 py-3 rounded-xl relative mb-6">
                <p class="font-bold text-lg">Erreur de validation</p>
                <ul class="mt-2 list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('films.store') }}" method="POST" class="space-y-6">
            @csrf

            {{-- Titre --}}
            <div>
                <label for="titre" class="block font-semibold mb-2 text-gray-300">Titre</label>
                <input type="text" id="titre" name="titre" value="{{ old('titre') }}"
                       class="w-full px-4 py-3 bg-gray-700/50 border border-gray-600 rounded-xl text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                       required>
            </div>

            {{-- Date de sortie --}}
            <div>
                <label for="date_sortie" class="block font-semibold mb-2 text-gray-300">Date de sortie</label>
                <input type="date" id="date_sortie" name="date_sortie" value="{{ old('date_sortie') }}"
                       class="w-full px-4 py-3 bg-gray-700/50 border border-gray-600 rounded-xl text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
            </div>

            {{-- Synopsis --}}
            <div>
                <label for="synopsis" class="block font-semibold mb-2 text-gray-300">Synopsis</label>
                <textarea id="synopsis" name="synopsis" rows="4"
                          class="w-full px-4 py-3 bg-gray-700/50 border border-gray-600 rounded-xl text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                          placeholder="Un résumé de l'histoire...">{{ old('synopsis') }}</textarea>
            </div>

            {{-- Durée et Note --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="duree" class="block font-semibold mb-2 text-gray-300">Durée (en minutes)</label>
                    <input type="number" id="duree" name="duree" value="{{ old('duree') }}"
                           class="w-full px-4 py-3 bg-gray-700/50 border border-gray-600 rounded-xl text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                           placeholder="Ex: 120">
                </div>

                <div>
                    <label for="note" class="block font-semibold mb-2 text-gray-300">Note (/5)</label>
                    <input type="number" id="note" name="note" step="0.1" min="0" max="5" value="{{ old('note') }}"
                           class="w-full px-4 py-3 bg-gray-700/50 border border-gray-600 rounded-xl text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                           placeholder="Ex: 4.5">
                </div>
            </div>

            {{-- URL de l’affiche --}}
            <div>
                <label for="media" class="block font-semibold mb-2 text-gray-300">URL de l’affiche</label>
                <input type="url" id="media" name="media" value="{{ old('media') }}"
                       class="w-full px-4 py-3 bg-gray-700/50 border border-gray-600 rounded-xl text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                       placeholder="https://exemple.com/affiche.jpg">
            </div>

            {{-- Gestion des acteurs --}}
            <h2 class="text-2xl font-extrabold mt-6 mb-4 text-white border-b border-indigo-500/50 pb-2">Acteurs liés</h2>

            {{-- Ajouter un acteur existant --}}
            @php
                $acteursDisponibles = $acteurs->sortBy('nom'); // tri alphabétique
            @endphp
            @if($acteursDisponibles->isNotEmpty())
                <div class="p-3 bg-gray-800 rounded-xl border border-gray-600 space-y-2">
                    <label class="font-semibold text-white mb-2 block">Ajouter un acteur existant</label>
                    <select name="new_acteur_id" class="w-full px-2 py-1 rounded bg-gray-700 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500 mb-2">
                        <option value="">-- Sélectionner un acteur --</option>
                        @foreach($acteursDisponibles as $acteur)
                            <option value="{{ $acteur->id }}">{{ $acteur->nom }}</option>
                        @endforeach
                    </select>

                    <input type="text" name="new_acteur_role" placeholder="Rôle"
                           class="w-full px-2 py-1 rounded mb-2 bg-gray-700 text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <input type="number" name="new_acteur_note" placeholder="Note" min="0" max="10" step="0.1"
                           class="w-full px-2 py-1 rounded bg-gray-700 text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
            @endif

            <div class="pt-6 flex justify-end">
                <button type="submit"
                        class="px-8 py-3 bg-indigo-600 text-white font-bold rounded-full shadow-lg hover:bg-indigo-700 transition transform hover:-translate-y-0.5 focus:outline-none focus:ring-4 focus:ring-indigo-500 focus:ring-opacity-50">
                    Enregistrer
                </button>
            </div>
        </form>
    </div>

</x-layout.app>
