<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Modifier mon commentaire
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <form action="{{ route('commentaires.update', $commentaire) }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="titre" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Titre</label>
                    <input type="text" name="titre" id="titre" required
                           class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white"
                           value="{{ old('titre', $commentaire->titre) }}">
                    @error('titre')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="note" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Note</label>
                    <select name="note" id="note" required
                            class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white">
                        @for($i = 0; $i <= 5; $i += 0.5)
                            <option value="{{ $i }}" {{ old('note', $commentaire->note) == $i ? 'selected' : '' }}>{{ $i }}/5</option>
                        @endfor
                    </select>
                    @error('note')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="content" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Commentaire</label>
                    <textarea name="content" id="content" rows="4" required
                              class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white">{{ old('content', $commentaire->content) }}</textarea>
                    @error('content')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                </div>

                <div class="flex space-x-3">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
                        Enregistrer
                    </button>
                    <a href="{{ route('profile.commentaires') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg">
                        Annuler
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
