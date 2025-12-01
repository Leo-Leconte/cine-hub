<x-layout.guest>

    {{-- Conteneur du formulaire : Fond sombre, coins arrondis, ombre stylisée --}}
    <div class="bg-gray-900/90 backdrop-blur-sm p-10 rounded-3xl shadow-2xl shadow-indigo-500/20 border border-gray-700 w-full max-w-md mx-auto">

        <div class="text-center mb-8">
            {{-- Titre et sous-titre --}}
            <h1 class="text-3xl font-extrabold text-white mb-2 leading-tight">
                Mot de passe <span class="text-indigo-400">oublié</span>
            </h1>
            <p class="text-sm text-gray-400">
                Entrez votre adresse e-mail ci-dessous pour recevoir un lien de réinitialisation sécurisé.
            </p>
        </div>

        {{-- --- Statut de la session (Après l'envoi de l'email) (Style sombre)--- --}}
        @if (session('status'))
            <div class="mb-6 p-4 bg-green-900/50 text-green-300 rounded-xl border border-green-700 shadow-inner">
                <p class="font-bold">Succès !</p>
                <p class="text-sm">{{ session('status') }}</p>
            </div>
        @endif

        {{-- --- Section des Erreurs de Validation (Style sombre) --- --}}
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

        {{-- --- Formulaire d'envoi d'email de réinitialisation --- --}}
        <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
            @csrf

            <div>
                <x-label for="email" class="text-gray-300 mb-1" value="Adresse E-mail" />
                <x-input id="email" type="email" name="email" :value="old('email')" required autofocus autocomplete="username"
                         class="w-full bg-gray-700/50 border border-gray-600 rounded-lg p-3 text-white placeholder-gray-400 focus:border-indigo-500 focus:ring-indigo-500 @error('email') border-red-500 @enderror" />
                @error('email') <p class="text-red-400 text-xs italic mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="pt-4">
                <button type="submit"
                        class="w-full py-3 px-4 font-bold rounded-full text-white bg-indigo-600 hover:bg-indigo-700 transition duration-300 transform hover:-translate-y-0.5 focus:outline-none focus:ring-4 focus:ring-indigo-500 focus:ring-opacity-50">
                    Envoyer le lien de réinitialisation
                </button>
            </div>

            {{-- --- Lien de retour à la connexion (Style sombre) --- --}}
            <div class="mt-6 text-center">
                <a class="text-sm text-indigo-500 hover:text-indigo-400 font-semibold transition duration-150"
                   href="{{ route('login') }}">
                    Se souvenir de votre mot de passe ? Connexion
                </a>
            </div>
        </form>
    </div>
</x-layout.guest>
