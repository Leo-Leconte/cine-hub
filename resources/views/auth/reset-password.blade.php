<x-layout.guest>

    {{-- Conteneur du formulaire : Fond sombre, coins arrondis, ombre stylisée --}}
    <div class="bg-gray-900/90 backdrop-blur-sm p-10 rounded-3xl shadow-2xl shadow-indigo-500/20 border border-gray-700 w-full max-w-md mx-auto">

        <div class="text-center mb-8">
            {{-- Titre et sous-titre --}}
            <h1 class="text-3xl font-extrabold text-white mb-2 leading-tight">
                Définir un <span class="text-indigo-400">nouveau mot de passe</span>
            </h1>
            <p class="text-sm text-gray-400">
                Veuillez entrer votre adresse e-mail et choisir un mot de passe sécurisé.
            </p>
        </div>

        {{-- --- Section des Erreurs de Validation (Style sombre) --- --}}
        @if ($errors->any())
            <div class="mb-6 p-4 bg-red-900/50 text-red-300 rounded-xl border border-red-700 shadow-inner">
                <p class="font-bold mb-2">Erreur de validation :</p>
                <ul class="list-disc ml-5 space-y-1 text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- --- Formulaire de réinitialisation du mot de passe --- --}}
        <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
            @csrf

            {{-- Jeton de réinitialisation (obligatoire et caché) --}}
            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            {{-- Champ E-mail --}}
            <div>
                <x-label for="email" class="text-gray-300 mb-1" value="Adresse E-mail" />
                <x-input id="email" type="email" name="email" :value="old('email', $request->email)" required autofocus autocomplete="username"
                         class="w-full bg-gray-700/50 border border-gray-600 rounded-lg p-3 text-white placeholder-gray-400 focus:border-indigo-500 focus:ring-indigo-500 @error('email') border-red-500 @enderror" />
                @error('email') <p class="text-red-400 text-xs italic mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Champ Nouveau Mot de passe --}}
            <div>
                <x-label for="password" class="text-gray-300 mb-1" value="Nouveau mot de passe" />
                <x-input id="password" type="password" name="password" required autocomplete="new-password"
                         class="w-full bg-gray-700/50 border border-gray-600 rounded-lg p-3 text-white placeholder-gray-400 focus:border-indigo-500 focus:ring-indigo-500 @error('password') border-red-500 @enderror" />
                @error('password') <p class="text-red-400 text-xs italic mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Champ Confirmation Mot de passe --}}
            <div>
                <x-label for="password_confirmation" class="text-gray-300 mb-1" value="Confirmer le mot de passe" />
                <x-input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                         class="w-full bg-gray-700/50 border border-gray-600 rounded-lg p-3 text-white placeholder-gray-400 focus:border-indigo-500 focus:ring-indigo-500" />
            </div>

            <div class="pt-4">
                <button type="submit"
                        class="w-full py-3 px-4 font-bold rounded-full text-white bg-indigo-600 hover:bg-indigo-700 transition duration-300 transform hover:-translate-y-0.5 focus:outline-none focus:ring-4 focus:ring-indigo-500 focus:ring-opacity-50">
                    Réinitialiser le mot de passe
                </button>
            </div>
        </form>
    </div>
</x-layout.guest>
