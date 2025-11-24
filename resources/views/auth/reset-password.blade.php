<x-layout.guest>
    {{-- Conteneur du formulaire sur fond BLANC --}}
    <div class="bg-white dark:bg-white p-8 rounded-2xl shadow-2xl border border-gray-200 w-full max-w-md mx-auto">
        <div class="text-center mb-6">
            {{-- Titre et sous-titre --}}
            <h1 class="text-3xl font-extrabold text-blue-700 mb-2">
                Définir un nouveau mot de passe
            </h1>
            <p class="text-sm text-gray-600">
                Veuillez entrer votre adresse e-mail, ainsi que votre nouveau mot de passe.
            </p>
        </div>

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

        {{-- --- Formulaire de réinitialisation du mot de passe --- --}}
        <form method="POST" action="{{ route('password.update') }}">
            @csrf

            {{-- Jeton de réinitialisation (obligatoire et caché) --}}
            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            {{-- Champ E-mail (doit correspondre à l'e-mail de l'URL) --}}
            <div class="mb-4">
                <x-label for="email" value="Adresse E-mail" />
                <x-input id="email" type="email" name="email" :value="old('email', $request->email)" required autofocus autocomplete="username" />
            </div>

            {{-- Champ Nouveau Mot de passe --}}
            <div class="mb-4">
                <x-label for="password" value="Nouveau mot de passe" />
                <x-input id="password" type="password" name="password" required autocomplete="new-password" />
            </div>

            {{-- Champ Confirmation Mot de passe --}}
            <div class="mb-6">
                <x-label for="password_confirmation" value="Confirmer le mot de passe" />
                <x-input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" />
            </div>

            <button type="submit"
                    class="w-full py-3 px-4 font-bold rounded-lg text-white bg-blue-600 hover:bg-blue-700 transition duration-300 focus:outline-none focus:ring-4 focus:ring-blue-500 focus:ring-opacity-50">
                Réinitialiser le mot de passe
            </button>
        </form>
    </div>


</x-layout.guest>
