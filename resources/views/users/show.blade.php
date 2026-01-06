<x-layout.app title="{{ Auth::user()->name }} - Profil">

    <div class="py-10">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            {{-- Conteneur principal --}}
            <div class="bg-gray-900/90 backdrop-blur-sm shadow-2xl shadow-indigo-500/10 sm:rounded-xl border border-gray-700 overflow-hidden">

                {{-- Carte du Profil --}}
                <div class="p-6 sm:p-10 bg-gray-900/50 border-b border-gray-700">

                    {{-- En-tête du Profil --}}
                    <div class="flex items-center space-x-4 border-b border-indigo-700/50 pb-6 mb-6">
                        <div class="w-16 h-16 bg-indigo-600 rounded-full flex items-center justify-center text-white text-2xl font-bold border-4 border-indigo-500 shadow-xl shadow-indigo-500/50">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                        <div>
                            <h1 class="text-3xl font-extrabold text-white">{{ Auth::user()->name }}</h1>
                            <p class="text-sm text-gray-400">Membre depuis <span class="text-indigo-400">{{ Auth::user()->created_at->isoFormat('LL') }}</span></p>
                        </div>
                    </div>

                    {{-- Détails du Compte --}}
                    <div class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <p class="text-sm font-semibold text-indigo-400 uppercase tracking-wider">Nom complet</p>
                                <p class="mt-1 text-lg text-white p-3 bg-gray-800 rounded-lg border border-gray-700">{{ Auth::user()->name }}</p>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-indigo-400 uppercase tracking-wider">Adresse E-mail</p>
                                <p class="mt-1 text-lg text-white p-3 bg-gray-800 rounded-lg border border-gray-700">{{ Auth::user()->email }}</p>
                            </div>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-indigo-400 uppercase tracking-wider">Date d'inscription</p>
                            <p class="mt-1 text-lg text-white p-3 bg-gray-800 rounded-lg border border-gray-700">{{ Auth::user()->created_at->isoFormat('dddd Do MMMM YYYY') }}</p>
                        </div>
                    </div>
                </div>

                {{-- Section Mes Commentaires --}}
                <div class="p-6 sm:p-10 bg-gray-900/50 border-b border-gray-700">
                    <h2 class="text-xl font-bold text-white mb-4 border-b border-indigo-700/50 pb-3">Mes Commentaires</h2>

                    @if(session('success'))
                        <div class="mb-4 bg-green-600/20 border border-green-500 text-green-400 px-4 py-3 rounded-lg">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if($commentaires->isEmpty())
                        <p class="text-gray-400">Vous n'avez pas encore de commentaires.</p>
                    @else
                        <div class="space-y-4">
                            @foreach($commentaires as $commentaire)
                                <div class="bg-gray-800 rounded-lg p-4 border border-gray-700">
                                    <div class="flex justify-between items-start">
                                        <div>
                                            <h3 class="text-lg font-semibold text-white">{{ $commentaire->titre }}</h3>
                                            <p class="text-sm text-gray-400 mt-1">
                                                Film : <a href="{{ route('films.show', $commentaire->film) }}" class="text-indigo-400 hover:underline">{{ $commentaire->film->titre }}</a>
                                            </p>
                                            <p class="text-yellow-400 text-sm mt-1">Note : {{ $commentaire->note }}/5</p>
                                        </div>
                                        <span class="px-2 py-1 text-xs rounded-full
                                            @if($commentaire->statut === 'validé') bg-green-600/20 text-green-400
                                            @elseif($commentaire->statut === 'refusé') bg-red-600/20 text-red-400
                                            @else bg-yellow-600/20 text-yellow-400 @endif">
                                            {{ ucfirst($commentaire->statut) }}
                                        </span>
                                    </div>
                                    <p class="text-gray-300 mt-3">{{ $commentaire->content }}</p>
                                    <div class="mt-4 flex space-x-3">
                                        <a href="{{ route('commentaires.edit', $commentaire) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded-lg text-sm">Modifier</a>
                                        <form action="{{ route('commentaires.destroy', $commentaire) }}" method="POST" onsubmit="return confirm('Supprimer ce commentaire ?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded-lg text-sm">Supprimer</button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                {{-- Section Actions --}}
                <div class="p-6 sm:px-10 py-6 bg-gray-800 flex justify-end">
                    <a href="{{ url('profil/edit') }}" class="px-6 py-2 border border-transparent text-base font-bold rounded-full text-white bg-indigo-600 hover:bg-indigo-700 transition duration-150 ease-in-out transform hover:-translate-y-0.5 focus:outline-none focus:ring-4 focus:ring-indigo-500 focus:ring-opacity-50">
                        Modifier le Profil
                    </a>
                </div>

            </div>
        </div>
    </div>
</x-layout.app>
