<x-layout.guest>

    {{-- Conteneur du formulaire : Fond sombre, coins arrondis, ombre stylisée --}}
    <div class="bg-gray-900/90 backdrop-blur-sm p-10 rounded-3xl shadow-2xl shadow-indigo-500/20 border border-gray-700 w-full max-w-md mx-auto">

        <div class="text-center mb-8">
            {{-- Le titre utilise l'accent indigo --}}
            <h1 class="text-3xl font-extrabold text-white mb-2 leading-tight">
                Connexion <span class="text-indigo-400">CinéHub</span>
            </h1>
            <p class="text-sm text-gray-400">
                Nouveau sur CinéHub ?
                {{-- Le lien utilise l'accent indigo --}}
                <a class="text-indigo-500 hover:text-indigo-400 font-semibold transition duration-150"
                   href="{{ route('register') }}">
                    Inscrivez-vous
                </a>
            </p>
        </div>

        {{-- Section d'erreur (Style sombre) --}}
        @if ($errors->any())
            <div class="mb-6 p-4 bg-red-900/50 text-red-300 rounded-xl border border-red-700 shadow-inner">
                <p class="font-bold mb-2">Erreur :</p>
                <ul class="list-disc ml-5 space-y-1 text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            {{-- Champ E-mail --}}
            <div>
                <x-label for="email" class="text-gray-300 mb-1" value="Adresse E-mail" />
                <x-input id="email" type="email" name="email" :value="old('email')" required autofocus
                         class="w-full bg-gray-700/50 border border-gray-600 rounded-lg p-3 text-white placeholder-gray-400 focus:border-indigo-500 focus:ring-indigo-500 @error('email') border-red-500 @enderror" />
                @error('email') <p class="text-red-400 text-xs italic mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Champ Mot de passe --}}
            <div>
                <div class="flex justify-between items-center mb-1">
                    <x-label for="password" class="text-gray-300" value="Mot de passe" />
                    {{-- Lien Mot de passe oublié --}}
                    <a class="text-xs text-indigo-500 hover:text-indigo-400 transition duration-150 font-medium"
                       href="{{ route('password.request') }}">
                        Mot de passe oublié ?
                    </a>
                </div>
                <x-input id="password" type="password" name="password" required
                         class="w-full bg-gray-700/50 border border-gray-600 rounded-lg p-3 text-white placeholder-gray-400 focus:border-indigo-500 focus:ring-indigo-500 @error('password') border-red-500 @enderror" />
                @error('password') <p class="text-red-400 text-xs italic mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center pt-2 pb-2">
                {{-- Checkbox "Rester connecté" (couleur indigo) --}}
                <input type="checkbox" name="remember" id="remember-me"
                       class="rounded border-gray-500 text-indigo-600 shadow-sm focus:ring-indigo-500 bg-gray-700 dark:border-gray-600">
                <label for="remember-me" class="ml-2 block text-sm text-gray-400">
                    Rester connecté
                </label>
            </div>

            {{-- Bouton Se connecter (style indigo sans ombre, comme demandé) --}}
            <button type="submit"
                    class="w-full py-3 px-4 font-bold rounded-full text-white bg-indigo-600 hover:bg-indigo-700 transition duration-300 transform hover:-translate-y-0.5 focus:outline-none focus:ring-4 focus:ring-indigo-500 focus:ring-opacity-50">
                Se connecter
            </button>
        </form>
    </div>
</x-layout.guest>
