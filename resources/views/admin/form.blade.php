@php
    // Détermine si on est en mode édition ou création
    $isEdit = isset($user);
    $action = $isEdit ? route('admin.users.update', $user) : route('admin.users.store');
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

        {{-- REMPLACER @can('update-user-role') PAR LA VÉRIFICATION DIRECTE --}}
        @if(auth()->user()->role === 'admin')
            {{-- CAS ADMIN : L'utilisateur est autorisé à modifier le rôle --}}
            <select id="role" name="role" class="mt-1 block w-full bg-gray-700 border border-gray-600 rounded-md shadow-sm p-3 text-white focus:ring-indigo-500 focus:border-indigo-500" required>
                <option value="user" {{ old('role', $user->role ?? '') === 'user' ? 'selected' : '' }} class="bg-gray-800">Utilisateur standard</option>
                <option value="gestionnaire" {{ old('role', $user->role ?? '') === 'gestionnaire' ? 'selected' : '' }} class="bg-gray-800">Gestionnaire</option>
                <option value="admin" {{ old('role', $user->role ?? '') === 'admin' ? 'selected' : '' }} class="bg-gray-800">Administrateur</option>
            </select>
        @else
            {{-- CAS GESTIONNAIRE : L'utilisateur ne peut pas modifier le rôle --}}
            <p class="mt-1 block w-full bg-gray-700 border border-gray-600 rounded-md shadow-sm p-3 text-white">
                {{ ucfirst($user->role ?? 'user') }}
            </p>
            <input type="hidden" name="role" value="{{ $user->role ?? 'user' }}">
        @endif

        @error('role') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div class="flex justify-end pt-4">
        <button type="submit" class="bg-indigo-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-indigo-700 transition shadow-lg">
            {{ $isEdit ? 'Mettre à jour l\'utilisateur' : 'Créer l\'utilisateur' }}
        </button>
    </div>
</form>
