<x-layout.app title="Gestion des utilisateurs">
    <div class="container mx-auto p-6">
        <h1 class="text-4xl font-extrabold mb-8 text-white border-b border-gray-700 pb-3">Liste des Utilisateurs</h1>

        @if (session('success'))
            <div class="bg-green-900/50 border border-green-700 text-green-300 px-4 py-3 rounded-md mb-6 shadow-sm">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="bg-red-900/50 border border-red-700 text-red-300 px-4 py-3 rounded-md mb-6 shadow-sm">{{ session('error') }}</div>
        @endif

        {{-- SECTION COMMENTAIRES EN ATTENTE --}}
        <div class="mb-12">
            <h1 class="text-4xl font-extrabold mb-8 text-white border-b border-gray-700 pb-3">
                Commentaires en attente ({{ $commentairesEnAttente->count() ?? 0 }})
            </h1>

            @if($commentairesEnAttente->isEmpty())
                <p class="text-gray-400 italic">Aucun commentaire en attente de validation.</p>
            @else
                <div class="bg-gray-800 shadow-xl rounded-lg overflow-hidden border border-gray-700">
                    <table class="min-w-full divide-y divide-gray-700">
                        <thead class="bg-gray-700">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Film</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Auteur</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Titre</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Contenu</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Note</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Actions</th>
                        </tr>
                        </thead>
                        <tbody class="bg-gray-800 divide-y divide-gray-700">
                        @foreach ($commentairesEnAttente as $commentaire)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-white">{{ $commentaire->film->titre ?? 'N/A' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300">{{ $commentaire->user->name ?? 'N/A' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300">{{ $commentaire->titre }}</td>
                                <td class="px-6 py-4 text-sm text-gray-300 max-w-xs truncate">{{ Str::limit($commentaire->content, 50) }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-yellow-400 font-bold">{{ $commentaire->note }}/5</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-400">{{ $commentaire->created_at->format('d/m/Y') }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium flex space-x-3">
                                    <form action="{{ route('admin.commentaires.valider', $commentaire) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="text-green-400 hover:text-green-300 transition">Valider</button>
                                    </form>
                                    <form action="{{ route('admin.commentaires.supprimer', $commentaire) }}" method="POST" class="inline" onsubmit="return confirm('Supprimer ce commentaire ?');">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="text-red-400 hover:text-red-300 transition">Refuser</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        {{-- CORRECTION 1 : users.create devient admin.users.create --}}
        <a href="{{ route('admin.users.create') }}" class="bg-indigo-600 text-white px-5 py-2 rounded-lg font-semibold hover:bg-indigo-700 transition mb-6 inline-block shadow-md">
            + Ajouter un utilisateur
        </a>

        <div class="bg-gray-800 shadow-xl rounded-lg overflow-hidden border border-gray-700">
            <table class="min-w-full divide-y divide-gray-700">
                <thead class="bg-gray-700">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Nom</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Email</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Rôle</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Créé le</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Actions</th>
                </tr>
                </thead>
                <tbody class="bg-gray-800 divide-y divide-gray-700">
                @foreach ($users as $user)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-white">{{ $user->id }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300">{{ $user->name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300">{{ $user->email }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full {{ $user->role === 'admin' ? 'bg-indigo-900/50 text-indigo-300' : 'bg-gray-700 text-gray-300' }}">
                                    {{ ucfirst($user->role) }}
                                </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-400">{{ $user->created_at->format('d/m/Y') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium flex space-x-3">
                            {{-- CORRECTION 2 : users.edit devient admin.users.edit --}}
                            <a href="{{ route('admin.users.edit', $user) }}" class="text-indigo-400 hover:text-indigo-300 transition">Modifier</a>

                            {{-- CORRECTION 3 : users.destroy devient admin.users.destroy --}}
                            <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ? Cette action est irréversible.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-400 hover:text-red-300 transition">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-8">
            {{ $users->links() }}
        </div>
    </div>
</x-layout.app>
