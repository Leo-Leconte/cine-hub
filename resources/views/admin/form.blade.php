@php
    // Détermine si on est en mode édition ou création
    $isEdit = isset($user);
    $action = $isEdit ? route('users.update', $user) : route('users.store');
    $method = $isEdit ? 'PUT' : 'POST';
@endphp

<form action="{{ $action }}" method="POST" class="space-y-6 bg-gray-800 p-8 rounded-xl shadow-2xl border border-gray-700">
    @csrf
    @method($method)

    <div>
        <label for="name" class="block text-sm font-medium text-gray-300 mb-1">Nom</label>
        <input type="text" id="name" name="name" value="{{ old('name', $user->name ?? '') }}"
               class="mt-1 block w-full bg-gray-700 border border-gray-600 rounded-md shadow-sm p-3 text-white placeholder-gray-400 focus:ring-indigo-500 focus:border-indigo-500" required>
        @error('name') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="email" class="block text-sm font-medium text-gray-300 mb-1">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email', $user->email ?? '') }}"
               class="mt-1 block w-full bg-gray-700 border border-gray-600 rounded-md shadow-sm p-3 text-white placeholder-gray-400 focus:ring-indigo-500 focus:border-indigo-500" required>
        @error('email') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="role" class="block text-sm font-medium text-gray-300 mb-1">Rôle</label>
        <select id="role" name="role" class="mt-1 block w-full bg-gray-700 border border-gray-600 rounded-md shadow-sm p-3 text-white focus:ring-indigo-500 focus:border-indigo-500" required>
            <option value="user" {{ old('role', $user->role ?? '') === 'user' ? 'selected' : '' }} class="bg-gray-800">Utilisateur standard</option>
            <option value="admin" {{ old('role', $user->role ?? '') === 'admin' ? 'selected' : '' }} class="bg-gray-800">Administrateur</option>
        </select>
        @error('role') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="password" class="block text-sm font-medium text-gray-300 mb-1">
            Mot de passe @if($isEdit) <span class="text-gray-500 text-xs">Mot de passe</span> @endif
        </label>
        <input type="password" id="password" name="password"
               class="mt-1 block w-full bg-gray-700 border border-gray-600 rounded-md shadow-sm p-3 text-white placeholder-gray-400 focus:ring-indigo-500 focus:border-indigo-500" @if(!$isEdit) required @endif>
        @error('password') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="password_confirmation" class="block text-sm font-medium text-gray-300 mb-1">Confirmer le mot de passe</label>
        <input type="password" id="password_confirmation" name="password_confirmation"
               class="mt-1 block w-full bg-gray-700 border border-gray-600 rounded-md shadow-sm p-3 text-white focus:ring-indigo-500 focus:border-indigo-500" @if(!$isEdit) required @endif>
    </div>

    <div class="flex justify-end pt-4">
        <button type="submit" class="bg-indigo-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-indigo-700 transition shadow-lg">
            {{ $isEdit ? 'Mettre à jour l\'utilisateur' : 'Créer l\'utilisateur' }}
        </button>
    </div>
</form>
