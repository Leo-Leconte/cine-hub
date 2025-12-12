<x-layout.app title="Gestion des utilisateurs">
    @php
        $isEditMode = $user->exists;

        if ($isEditMode) {
            $action = route('admin.users.update', $user);
            $method = 'PUT';
        } else {
            $action = route('admin.users.store');
            $method = 'POST';
        }
    @endphp

    @if ($errors->any())
        <div class="bg-red-900/50 border border-red-700 text-red-300 px-4 py-3 rounded-md mb-6 shadow-sm">
            <strong class="font-bold">Erreur de validation :</strong>
            <ul class="mt-2 list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ $action }}" method="POST" class="w-full bg-gray-800 p-8 rounded-lg shadow-xl border border-gray-700">
        @csrf
        @method($method)

        <div class="space-y-6">

            <div>
                <label for="name" class="block text-sm font-medium text-gray-300 mb-2">Nom</label>
                <input type="text" name="name" id="name"
                       value="{{ old('name', $user->name) }}"
                       class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-md text-white focus:ring-indigo-500 focus:border-indigo-500 @error('name') border-red-500 @enderror">
                @error('name') <span class="text-sm text-red-500 mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-gray-300 mb-2">Email</label>
                <input type="email" name="email" id="email"
                       value="{{ old('email', $user->email) }}"
                       class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-md text-white focus:ring-indigo-500 focus:border-indigo-500 @error('email') border-red-500 @enderror">
                @error('email') <span class="text-sm text-red-500 mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-300 mb-2">Mot de passe @if(!$isEditMode)<span class="text-gray-400">(Requis)</span>@endif</label>
                <input type="password" name="password" id="password"
                       class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-md text-white focus:ring-indigo-500 focus:border-indigo-500 @error('password') border-red-500 @enderror">
                @error('password') <span class="text-sm text-red-500 mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-gray-300 mb-2">Confirmer le mot de passe</label>
                <input type="password" name="password_confirmation" id="password_confirmation"
                       class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-md text-white focus:ring-indigo-500 focus:border-indigo-500 @error('password_confirmation') border-red-500 @enderror">
                @error('password_confirmation') <span class="text-sm text-red-500 mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div>
                <label for="role" class="block text-sm font-medium text-gray-300 mb-2">Rôle</label>
                @can('update-user-role')
                    <select name="role" id="role"
                            class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-md text-white focus:ring-indigo-500 focus:border-indigo-500 @error('role') border-red-500 @enderror">
                        <option value="user" {{ old('role') == 'user' ? 'selected' : '' }}>Utilisateur</option>
                        <option value="gestionnaire" {{ old('role') == 'gestionnaire' ? 'selected' : '' }}>Gestionnaire</option>
                        <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Administrateur</option>
                    </select>
                @else
                    <select name="role" id="role"
                            class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-md text-white focus:ring-indigo-500 focus:border-indigo-500 @error('role') border-red-500 @enderror">
                        <option value="user" {{ old('role') == 'user' ? 'selected' : '' }}>Utilisateur</option>
                        <option value="gestionnaire" {{ old('role') == 'gestionnaire' ? 'selected' : '' }}>Gestionnaire</option>
                    </select>
                @endcan
                @error('role') <span class="text-sm text-red-500 mt-1 block">{{ $message }}</span> @enderror
            </div>

        </div>

        <div class="mt-8 flex justify-end">
            <button type="submit" class="px-6 py-2 bg-indigo-600 text-white rounded-lg font-semibold hover:bg-indigo-700 transition shadow-lg">
                {{ $isEditMode ? 'Mettre à jour l\'utilisateur' : 'Créer l\'utilisateur' }}
            </button>
        </div>
    </form>
</x-layout.app>
