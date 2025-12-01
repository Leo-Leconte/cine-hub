<x-layout.app title="Modifier le Profil - {{ Auth::user()->name }}">

    <div class="py-10">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-2xl sm:rounded-xl">

                {{-- Carte de Modification --}}
                <div class="p-6 sm:p-10 bg-white border-b border-gray-200">

                    <div class="text-center mb-8">
                        <h1 class="text-3xl font-extrabold text-blue-700 mb-2">
                            Modifier mes informations
                        </h1>
                        <p class="text-sm text-gray-600">
                            Mettez à jour votre nom, prénom ou adresse e-mail.
                        </p>
                    </div>

                    {{-- Affichage général des erreurs de validation --}}
                    @if ($errors->any())
                        <div class="mb-6 p-3 bg-red-100 border-l-4 border-red-500 text-red-700 rounded-md">
                            <p class="font-bold">Erreur de validation :</p>
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li class="ml-4 list-disc">{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{--
                        FORMULAIRE DE MISE À JOUR
                        Assurez-vous que cette route (ex: /profil) utilise la méthode PATCH dans votre contrôleur.
                    --}}
                    <form method="POST" action="{{ url('/profil') }}">
                        @csrf
                        @method('PATCH') {{-- Ceci est essentiel pour les mises à jour --}}

                        <div class="space-y-6">

                            {{-- Champs Nom et Prénom en deux colonnes --}}
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                                {{-- Champ Prénom --}}
                                <div>
                                    <x-label for="prenom" value="Prénom" />
                                    {{-- Utilise old() ou la valeur actuelle pour préremplir --}}
                                    <x-input id="prenom" type="text" name="prenom" :value="old('prenom', Auth::user()->prenom)" required autofocus autocomplete="given-name" />
                                    @error('prenom') <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p> @enderror
                                </div>

                                {{-- Champ Nom --}}
                                <div>
                                    <x-label for="nom" value="Nom de famille" />
                                    <x-input id="nom" type="text" name="nom" :value="old('nom', Auth::user()->nom)" required autocomplete="family-name" />
                                    @error('nom') <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p> @enderror
                                </div>
                            </div>

                            {{-- Champ E-mail --}}
                            <div>
                                <x-label for="email" value="Adresse E-mail" />
                                <x-input id="email" type="email" name="email" :value="old('email', Auth::user()->email)" required autocomplete="username" />
                                @error('email') <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p> @enderror
                            </div>

                        </div>

                        {{-- Section Actions --}}
                        <div class="flex items-center justify-end mt-8 space-x-4">

                            {{-- Bouton Annuler (retour à la page d'affichage du profil) --}}
                            <a href="{{ url('/profil') }}"
                               class="px-5 py-2 border border-gray-300 text-base font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 transition duration-150 ease-in-out">
                                Annuler
                            </a>

                            {{-- Bouton de Sauvegarde --}}
                            <button type="submit"
                                    class="px-5 py-2 border border-transparent text-base font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 transition duration-150 ease-in-out shadow-md">
                                Sauvegarder les changements
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-layout.app>
