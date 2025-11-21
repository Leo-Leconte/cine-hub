<x-layout.app title="Créer un film">
    <div class="flex flex-col items-center justify-center min-h-screen bg-gray-100 px-4 py-10">
        <h1 class="text-3xl font-bold mb-6">Ajouter un nouveau film</h1>

        @if ($errors->any())
            <div class="w-full max-w-md bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-xl relative mb-6">
                <p class="font-bold">Erreur de validation</p>
                <ul class="mt-2 list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('films.store') }}" method="POST"
              class="w-full max-w-md bg-white shadow-md rounded-xl p-6 space-y-4">
            @csrf

            <div @error('titre') class="border border-red-500 rounded-lg p-2" @enderror>
                <label for="titre" class="block text-gray-700 font-semibold mb-1">Titre</label>
                <input type="text" id="titre" name="titre" value="{{ old('titre') }}"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring focus:ring-blue-200"
                       required>
                @error('titre')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div @error('date_sortie') class="border border-red-500 rounded-lg p-2" @enderror>
                <label for="date_sortie" class="block text-gray-700 font-semibold mb-1">Date de sortie</label>
                <input type="date" id="date_sortie" name="date_sortie" value="{{ old('date_sortie') }}"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring focus:ring-blue-200">
                @error('date_sortie')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div @error('synopsis') class="border border-red-500 rounded-lg p-2" @enderror>
                <label for="synopsis" class="block text-gray-700 font-semibold mb-1">Synopsis</label>
                <textarea id="synopsis" name="synopsis" rows="3"
                          class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring focus:ring-blue-200">{{ old('synopsis') }}</textarea>
                @error('synopsis')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div @error('duree') class="border border-red-500 rounded-lg p-2" @enderror>
                <label for="duree" class="block text-gray-700 font-semibold mb-1">Durée (en minutes)</label>
                <input type="number" id="duree" name="duree" value="{{ old('duree') }}"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring focus:ring-blue-200">
                @error('duree')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div @error('note') class="border border-red-500 rounded-lg p-2" @enderror>
                <label for="note" class="block text-gray-700 font-semibold mb-1">Note (/5)</label>
                <input type="number" id="note" name="note" step="0.1" min="0" max="5" value="{{ old('note') }}"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring focus:ring-blue-200">
                @error('note')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div @error('media') class="border border-red-500 rounded-lg p-2" @enderror>
                <label for="media" class="block text-gray-700 font-semibold mb-1">URL de l’affiche</label>
                <input type="url" id="media" name="media" value="{{ old('media') }}"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring focus:ring-blue-200"
                       placeholder="https://exemple.com/affiche.jpg">
                @error('media')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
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
