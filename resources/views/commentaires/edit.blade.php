<x-layout.app title="Modifier mon commentaire">

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gray-900/90 backdrop-blur-sm shadow-2xl shadow-indigo-500/10 sm:rounded-xl border border-gray-700 overflow-hidden p-6">

                <h2 class="text-2xl font-bold text-white mb-6 border-b border-indigo-700/50 pb-3">Modifier mon commentaire</h2>

                <form action="{{ route('commentaires.update', $commentaire) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="titre" class="block text-sm font-medium text-gray-300 mb-2">Titre</label>
                        <input type="text" name="titre" id="titre" required
                               class="w-full rounded-lg border-gray-600 bg-gray-800 text-white"
                               value="{{ old('titre', $commentaire->titre) }}">
                        @error('titre')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="note" class="block text-sm font-medium text-gray-300 mb-2">Note</label>
                        <select name="note" id="note" required
                                class="w-full rounded-lg border-gray-600 bg-gray-800 text-white">
                            @for($i = 0; $i <= 5; $i += 0.5)
                                <option value="{{ $i }}" {{ old('note', $commentaire->note) == $i ? 'selected' : '' }}>{{ $i }}/5</option>
                            @endfor
                        </select>
                        @error('note')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="content" class="block text-sm font-medium text-gray-300 mb-2">Commentaire</label>
                        <textarea name="content" id="content" rows="4" required
                                  class="w-full rounded-lg border-gray-600 bg-gray-800 text-white">{{ old('content', $commentaire->content) }}</textarea>
                        @error('content')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div class="flex items-center space-x-4 pt-4">
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-full font-bold transition">
                            Enregistrer
                        </button>
                        <a href="{{ route('profile.show') }}" class="text-indigo-400 hover:underline">← Retour à mon profil</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layout.app>
