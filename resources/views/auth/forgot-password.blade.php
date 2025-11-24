<x-layout.guest>
    {{-- Conteneur du formulaire sur fond BLANC --}}
    <div class="bg-white dark:bg-white p-8 rounded-2xl shadow-2xl border border-gray-200 w-full max-w-md mx-auto">
        <div class="text-center mb-6">
            {{-- Titre et sous-titre --}}
            <h1 class="text-3xl font-extrabold text-blue-700 mb-2">
                Mot de passe oublié
            </h1>
            <p class="text-sm text-gray-600">
                Entrez votre adresse e-mail ci-dessous pour recevoir un lien de réinitialisation.
            </p>
        </div>

        {{-- --- Statut de la session (Après l'envoi de l'email) --- --}}
        @if (session('status'))
            <div class="mb-4 p-3 bg-green-100 border-l-4 border-green-500 text-green-700 rounded-md">
                {{ session('status') }}
            </div>
        @endif

        {{-- --- Section des Erreurs de Validation --- --}}
        @if ($errors->any())
            <div class="mb-4 p-3 bg-red-100 border-l-4 border-red-500 text-red-700 rounded-md">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- --- Formulaire d'envoi d'email de réinitialisation --- --}}
        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <div class="mb-6">
                <x-label for="email" value="Adresse E-mail" />
                <x-input id="email" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            </div>

            <button type="submit"
                    class="w-full py-3 px-4 font-bold rounded-lg text-white bg-blue-600 hover:bg-blue-700 transition duration-300 focus:outline-none focus:ring-4 focus:ring-blue-500 focus:ring-opacity-50">
                Envoyer le lien de réinitialisation
            </button>

            {{-- --- Lien de retour à la connexion --- --}}
            <div class="mt-4 text-center">
                <a class="text-sm text-gray-600 hover:text-blue-500 font-semibold transition duration-150"
                   href="{{ route('login') }}">
                    Se souvenir de votre mot de passe ? Connexion
                </a>
            </div>
        </form>
    </div>


</x-layout.guest>
