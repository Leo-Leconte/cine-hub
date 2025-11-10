<x-layout.app title="Créer un film">
    <div class="flex flex-col items-center justify-center min-h-screen bg-gray-100 px-4 py-10">
        <h1 class="text-3xl font-bold mb-6">Ajouter un nouveau film</h1>

        <form action="{{ route('films.store') }}" method="POST"
              class="w-full max-w-md bg-white shadow-md rounded-xl p-6 space-y-4">
            @csrf

            <div>
                <label for="titre" class="block text-gray-700 font-semibold mb-1">Titre</label>
                <input type="text" id="titre" name="titre" value="{{ old('titre') }}"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring focus:ring-blue-200"
                       required>
            </div>

            <div>
                <label for="date_sortie" class="block text-gray-700 font-semibold mb-1">Date de sortie</label>
                <input type="date" id="date_sortie" name="date_sortie" value="{{ old('date_sortie') }}"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring focus:ring-blue-200">
            </div>

            <div>
                <label for="synopsis" class="block text-gray-700 font-semibold mb-1">Synopsis</label>
                <textarea id="synopsis" name="synopsis" rows="3"
                          class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring focus:ring-blue-200">{{ old('synopsis') }}</textarea>
            </div>

            <div>
                <label for="duree" class="block text-gray-700 font-semibold mb-1">Durée (en minutes)</label>
                <input type="number" id="duree" name="duree" value="{{ old('duree') }}"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring focus:ring-blue-200">
            </div>

            <div>
                <label for="note" class="block text-gray-700 font-semibold mb-1">Note (/5)</label>
                <input type="number" id="note" name="note" step="0.1" min="0" max="5" value="{{ old('note') }}"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring focus:ring-blue-200">
            </div>

            <div>
                <label for="media" class="block text-gray-700 font-semibold mb-1">URL de l’affiche</label>
                <input type="url" id="media" name="media" value="{{ old('media') }}"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring focus:ring-blue-200"
                       placeholder="https://exemple.com/affiche.jpg">
            </div>

            <div class="flex justify-between mt-6">
                <a href="{{ route('films.index') }}"
                   class="px-4 py-2 bg-gray-300 text-gray-800 rounded-lg font-semibold hover:bg-gray-400 transition">
                    Annuler
                </a>

                <button type="submit"
                        class="px-6 py-2 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition">
                    Enregistrer
                </button>
            </div>
        </form>
    </div>
</x-layout.app>
