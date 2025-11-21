<x-layout.app title="Modifier un film">
    <div class="max-w-lg mx-auto bg-white p-8 rounded-2xl shadow-md mt-10">
        <h1 class="text-2xl font-bold mb-6 text-center">Modifier un film</h1>

        {{-- Affichage des erreurs --}}
        @if ($errors->any())
            <div class="mb-4 p-4 bg-red-100 text-red-800 rounded">
                <ul class="list-disc ml-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('films.update', $film->id) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div @error('titre') class="border border-red-500 rounded-lg p-2" @enderror>
                <label for="titre" class="block font-semibold">Titre</label>
                <input type="text" name="titre" id="titre"
                       value="{{ old('titre', $film->titre) }}"
                       class="w-full border rounded-lg p-2" required>
                @error('titre')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div @error('date_sortie') class="border border-red-500 rounded-lg p-2" @enderror>
                <label for="date_sortie" class="block font-semibold">Date de sortie</label>
                <input type="date" name="date_sortie" id="date_sortie"
                       value="{{ old('date_sortie', $film->date_sortie) }}"
                       class="w-full border rounded-lg p-2">
                @error('date_sortie')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div @error('synopsis') class="border border-red-500 rounded-lg p-2" @enderror>
                <label for="synopsis" class="block font-semibold">Synopsis</label>
                <textarea name="synopsis" id="synopsis" rows="3"
                          class="w-full border rounded-lg p-2">{{ old('synopsis', $film->synopsis) }}</textarea>
                @error('synopsis')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div @error('duree') class="border border-red-500 rounded-lg p-2" @enderror>
                <label for="duree" class="block font-semibold">Durée (en minutes)</label>
                <input type="number" name="duree" id="duree"
                       value="{{ old('duree', $film->duree) }}"
                       class="w-full border rounded-lg p-2">
                @error('duree')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div @error('note') class="border border-red-500 rounded-lg p-2" @enderror>
                <label for="note" class="block font-semibold">Note</label>
                <input type="number" step="0.1" name="note" id="note"
                       value="{{ old('note', $film->note) }}"
                       class="w-full border rounded-lg p-2">
                @error('note')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div @error('media') class="border border-red-500 rounded-lg p-2" @enderror>
                <label for="media" class="block font-semibold">Affiche (URL)</label>
                <input type="url" name="media" id="media"
                       value="{{ old('media', $film->media) }}"
                       class="w-full border rounded-lg p-2">
                @error('media')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="text-center">
                <button type="submit"
                        class="px-6 py-2 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition">
                    Mettre à jour
                </button>
            </div>
        </form>
    </div>
</x-layout.app>
