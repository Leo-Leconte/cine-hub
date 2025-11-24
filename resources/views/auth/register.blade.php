<x-layout.guest>
    {{-- Conteneur stylisé (la "case") : Fond blanc, coins arrondis, ombre --}}
    <div class="bg-white p-8 rounded-2xl shadow-2xl border border-gray-200 w-full">

        {{-- En-tête du formulaire --}}
        <div class="text-center mb-8">
            <h1 class="text-3xl font-extrabold text-blue-700 mb-2">
                Créer un compte CinéHub
            </h1>
            <p class="text-sm text-gray-600">
                Déjà inscrit ?
                <a class="text-blue-600 hover:text-blue-500 font-semibold transition duration-150"
                   href="{{ route('login') }}">
                    Connectez-vous ici
                </a>
            </p>
        </div>

        {{-- Affichage général des erreurs de validation --}}
        @if ($errors->any())
            <div class="mb-4 p-3 bg-red-100 border-l-4 border-red-500 text-red-700 rounded-md">
                <p class="font-bold">Erreur de validation :</p>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li class="ml-4 list-disc">{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf

            {{-- CHAMP UNIQUE NAME (Nom d'utilisateur) --}}
            <div>
                <x-label for="nom" value="Nom" />
                <x-input id="nom" type="text" name="nom" :value="old('nom')" required autofocus />
                @error('nom') <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Champ Prénom --}}
            <div class="mt-4">
                <x-label for="prenom" value="Prénom" />
                <x-input id="prenom" type="text" name="prenom" :value="old('prenom')" required />
                @error('prenom') <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Champ Email --}}
            <div class="mt-4">
                <x-label for="email" value="Adresse mail" />
                <x-input id="email" type="email" name="email" :value="old('email')" required />
                @error('email') <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Champ Mot de passe --}}
            <div class="mt-4">
                <x-label for="password" value="Mot de passe" />
                <x-input id="password" type="password" name="password" required />
                @error('password') <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Champ Confirmation du Mot de passe --}}
            <div class="mt-4">
                <x-label for="password_confirmation" value="Confirmer le mot de passe" />
                <x-input id="password_confirmation" type="password" name="password_confirmation" required />
            </div>

            <button type="submit"
                    class="w-full mt-6 py-3 px-4 font-bold rounded-lg text-white bg-blue-600 hover:bg-blue-700 transition duration-300 focus:outline-none focus:ring-4 focus:ring-blue-500 focus:ring-opacity-50">
                S'inscrire
            </button>
        </form>
    </div>
</x-layout.guest>
