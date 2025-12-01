<x-layout.guest>

    {{-- Conteneur stylisé (la "carte") : Fond sombre, coins arrondis, ombre stylisée --}}
    <div class="bg-gray-900/90 backdrop-blur-sm p-10 rounded-3xl shadow-2xl shadow-indigo-500/20 border border-gray-700 w-full max-w-md mx-auto">

        {{-- En-tête du formulaire --}}
        <div class="text-center mb-10">
            <h1 class="text-3xl font-extrabold text-white mb-2 leading-tight">
                Créer un compte <span class="text-indigo-400">CinéHub</span>
            </h1>
            <p class="text-sm text-gray-400">
                Déjà inscrit ?
                <a class="text-indigo-500 hover:text-indigo-400 font-semibold transition duration-150"
                   href="{{ route('login') }}">
                    Connectez-vous ici
                </a>
            </p>
        </div>

        {{-- Affichage général des erreurs de validation (Style sombre) --}}
        @if ($errors->any())
            <div class="mb-6 p-4 bg-red-900/50 text-red-300 rounded-xl border border-red-700 shadow-inner">
                <p class="font-bold mb-2">Oups ! Les erreurs suivantes ont été détectées :</p>
                <ul class="list-disc ml-5 space-y-1 text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf

            {{-- CHAMP UNIQUE NAME (Nom d'utilisateur) --}}
            <div>
                {{-- Utilisez des labels stylisés pour le thème sombre --}}
                <x-label for="nom" class="text-gray-300 mb-1" value="Nom" />
                {{-- Les inputs doivent être sombres, border clair, texte blanc --}}
                <x-input id="nom" type="text" name="nom" :value="old('nom')"
                         class="w-full bg-gray-700/50 border border-gray-600 rounded-lg p-3 text-white placeholder-gray-400 focus:border-indigo-500 focus:ring-indigo-500 @error('nom') border-red-500 @enderror" />
                @error('nom') <p class="text-red-400 text-xs italic mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Champ Prénom --}}
            <div>
                <x-label for="prenom" class="text-gray-300 mb-1" value="Prénom" />
                <x-input id="prenom" type="text" name="prenom" :value="old('prenom')"
                         class="w-full bg-gray-700/50 border border-gray-600 rounded-lg p-3 text-white placeholder-gray-400 focus:border-indigo-500 focus:ring-indigo-500 @error('prenom') border-red-500 @enderror" />
                @error('prenom') <p class="text-red-400 text-xs italic mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Champ Email --}}
            <div>
                <x-label for="email" class="text-gray-300 mb-1" value="Adresse mail" />
                <x-input id="email" type="email" name="email" :value="old('email')"
                         class="w-full bg-gray-700/50 border border-gray-600 rounded-lg p-3 text-white placeholder-gray-400 focus:border-indigo-500 focus:ring-indigo-500 @error('email') border-red-500 @enderror" />
                @error('email') <p class="text-red-400 text-xs italic mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Champ Mot de passe --}}
            <div>
                <x-label for="password" class="text-gray-300 mb-1" value="Mot de passe" />
                <x-input id="password" type="password" name="password"
                         class="w-full bg-gray-700/50 border border-gray-600 rounded-lg p-3 text-white placeholder-gray-400 focus:border-indigo-500 focus:ring-indigo-500 @error('password') border-red-500 @enderror" />
                @error('password') <p class="text-red-400 text-xs italic mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Champ Confirmation du Mot de passe --}}
            <div>
                <x-label for="password_confirmation" class="text-gray-300 mb-1" value="Confirmer le mot de passe" />
                <x-input id="password_confirmation" type="password" name="password_confirmation"
                         class="w-full bg-gray-700/50 border border-gray-600 rounded-lg p-3 text-white placeholder-gray-400 focus:border-indigo-500 focus:ring-indigo-500" />
            </div>

            {{-- Bouton d'inscription (Style Indigo) --}}
            <button type="submit"
                    class="w-full mt-6 py-3 px-4 font-bold rounded-full text-white bg-indigo-600 hover:bg-indigo-700 shadow-lg transition duration-300 transform hover:-translate-y-0.5 focus:outline-none focus:ring-4 focus:ring-indigo-500 focus:ring-opacity-50">
                S'inscrire
            </button>
        </form>
    </div>
</x-layout.guest>
