<x-layout.guest>
    {{-- Le conteneur du formulaire passe sur fond BLANC --}}
    <div class="bg-white dark:bg-white p-8 rounded-2xl shadow-2xl border border-gray-200">
        <div class="text-center mb-6">
            {{-- Le titre est mis en bleu --}}
            <h1 class="text-3xl font-extrabold text-blue-700 mb-2">
                Connexion CinéHub
            </h1>
            <p class="text-sm text-gray-600">
                Nouveau sur CinéHub ?
                {{-- Le lien est mis en bleu --}}
                <a class="text-blue-600 hover:text-blue-500 font-semibold transition duration-150"
                   href="{{ route('register') }}">
                    Inscrivez-vous
                </a>
            </p>
        </div>

        {{-- La section d'erreur est laissée en rouge pour l'impact, mais peut être adaptée --}}
        @if ($errors->any())
            <div class="mb-4 p-3 bg-red-100 border-l-4 border-red-500 text-red-700 rounded-md">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            {{-- ... champs email et mot de passe (qui utilisent x-input et x-label modifiés) ... --}}

            <div class="mb-4">
                <x-label for="email" value="Adresse E-mail" />
                <x-input id="email" type="email" name="email" :value="old('email')" required autofocus />
            </div>

            <div class="mb-4">
                <div class="flex justify-between items-center">
                    <x-label for="password" value="Mot de passe" />
                    {{-- Le lien est mis en bleu --}}
                    <a class="text-xs text-blue-600 hover:text-blue-500 transition duration-150"
                       href="{{ route('password.request') }}">
                        Mot de passe oublié ?
                    </a>
                </div>
                <x-input id="password" type="password" name="password" required />
            </div>

            <div class="flex items-center mb-6">
                {{-- La checkbox et son focus sont en bleu --}}
                <input type="checkbox" name="remember" id="remember-me" class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600">
                <label for="remember-me" class="ml-2 block text-sm text-gray-900">
                    Rester connecté
                </label>
            </div>

            <button type="submit"
                    class="w-full py-3 px-4 font-bold rounded-lg text-white bg-blue-600 hover:bg-blue-700 transition duration-300 focus:outline-none focus:ring-4 focus:ring-blue-500 focus:ring-opacity-50">
                Se connecter
            </button>
        </form>
    </div>
</x-layout.guest>
