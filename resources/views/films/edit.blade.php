<x-layout.app title="Modifier un film">

    <div class="max-w-2xl mx-auto bg-gray-900/90 backdrop-blur-sm p-8 rounded-3xl shadow-2xl shadow-indigo-500/10 mt-10 border border-gray-700">

        <h1 class="text-3xl font-extrabold mb-8 text-center text-white border-b border-indigo-500/50 pb-3">
            <span class="text-indigo-400">Modifier</span> le Film : {{ Str::limit($film->titre, 25) }}
        </h1>

        @if (session('success'))
            <div class="mb-6 p-4 bg-green-900/50 text-green-300 rounded-xl border border-green-700 shadow-inner">
                {{ session('success') }}
            </div>
        @endif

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

        {{-- Formulaire Film --}}
        <form action="{{ route('films.update', $film->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            {{-- Titre --}}
            <div>
                <label for="titre" class="block font-semibold mb-2 text-gray-300">Titre</label>
                <input type="text" name="titre" id="titre"
                       value="{{ old('titre', $film->titre) }}"
                       class="w-full bg-gray-700/50 border border-gray-600 rounded-xl p-3 text-white placeholder-gray-400 focus:border-indigo-500 focus:ring-indigo-500 @error('titre') border-red-500 @enderror"
                       required>
            </div>

            {{-- Date de sortie --}}
            <div>
                <label for="date_sortie" class="block font-semibold mb-2 text-gray-300">Date de sortie</label>
                <input type="date" name="date_sortie" id="date_sortie"
                       value="{{ old('date_sortie', $film->date_sortie) }}"
                       class="w-full bg-gray-700/50 border border-gray-600 rounded-xl p-3 text-white placeholder-gray-400 focus:border-indigo-500 focus:ring-indigo-500 @error('date_sortie') border-red-500 @enderror">
            </div>

            {{-- Synopsis --}}
            <div>
                <label for="synopsis" class="block font-semibold mb-2 text-gray-300">Synopsis</label>
                <textarea name="synopsis" id="synopsis" rows="4"
                          class="w-full bg-gray-700/50 border border-gray-600 rounded-xl p-3 text-white placeholder-gray-400 focus:border-indigo-500 focus:ring-indigo-500 @error('synopsis') border-red-500 @enderror">{{ old('synopsis', $film->synopsis) }}</textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Durée --}}
                <div>
                    <label for="duree" class="block font-semibold mb-2 text-gray-300">Durée (en minutes)</label>
                    <input type="number" name="duree" id="duree"
                           value="{{ old('duree', $film->duree) }}"
                           class="w-full bg-gray-700/50 border border-gray-600 rounded-xl p-3 text-white placeholder-gray-400 focus:border-indigo-500 focus:ring-indigo-500 @error('duree') border-red-500 @enderror">
                </div>

                {{-- Note --}}
                <div>
                    <label for="note" class="block font-semibold mb-2 text-gray-300">Note</label>
                    <input type="number" step="0.1" min="0" max="5" name="note" id="note"
                           value="{{ old('note', $film->note) }}"
                           class="w-full bg-gray-700/50 border border-gray-600 rounded-xl p-3 text-white placeholder-gray-400 focus:border-indigo-500 focus:ring-indigo-500 @error('note') border-red-500 @enderror">
                </div>
            </div>

            {{-- Gestion des Acteurs --}}
            <h2 class="text-2xl font-extrabold mt-8 mb-4 text-white border-b border-indigo-500/50 pb-2">Acteurs liés</h2>

            <div class="space-y-4">
                {{-- Acteurs existants triés par nom --}}
                @foreach($film->acteurs->sortBy('nom') as $acteur)
                    <div class="flex flex-wrap items-center gap-2 bg-gray-700 p-2 rounded">
                        <span class="font-semibold text-white">{{ $acteur->nom }}</span>

                        <input type="text" name="acteurs[{{ $acteur->id }}][role]"
                               value="{{ old('acteurs.'.$acteur->id.'.role', $acteur->pivot->role) }}"
                               placeholder="Rôle"
                               class="px-2 py-1 rounded bg-gray-600 text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500">

                        <input type="number" step="0.1" min="0" max="10"
                               name="acteurs[{{ $acteur->id }}][note]"
                               value="{{ old('acteurs.'.$acteur->id.'.note', $acteur->pivot->note) }}"
                               placeholder="Note"
                               class="px-2 py-1 rounded bg-gray-600 text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500">

                        <label class="flex items-center gap-1 text-gray-300">
                            <input type="checkbox" name="acteurs[{{ $acteur->id }}][delete]" value="1" class="accent-indigo-500">
                            Supprimer
                        </label>
                    </div>
                @endforeach

                {{-- Ajouter un acteur existant non lié, trié par nom --}}
                @php
                    $acteursDisponibles = $acteurs->diff($film->acteurs)->sortBy('nom');
                @endphp
                @if($acteursDisponibles->isNotEmpty())
                    <div class="mt-4 p-3 bg-gray-800 rounded-xl border border-gray-600">
                        <label class="font-semibold text-white mb-2 block">Ajouter un acteur existant</label>
                        <select name="new_acteur_id" class="w-full px-2 py-1 rounded bg-gray-700 text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 mb-2">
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
            </div>

            <div class="pt-6 flex justify-end">
                <button type="submit"
                        class="px-8 py-3 bg-indigo-600 text-white font-bold rounded-full shadow-lg hover:bg-indigo-700 transition transform hover:-translate-y-0.5 focus:outline-none focus:ring-4 focus:ring-indigo-500 focus:ring-opacity-50">
                    Mettre à jour le film
                </button>
            </div>
        </form>
    </div>

</x-layout.app>
