<x-layout.app title="{{ Auth::user()->name }} - Profil">

    <div class="py-10">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-2xl sm:rounded-xl">

                {{-- Carte du Profil --}}
                <div class="p-6 sm:p-10 bg-white border-b border-gray-200">

                    {{-- En-tête du Profil --}}
                    <div class="flex items-center space-x-4 border-b pb-6 mb-6">
                        <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center text-blue-600 text-2xl font-bold border-2 border-blue-500 shadow-md">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                        <div>
                            <h1 class="text-3xl font-extrabold text-gray-900">
                                {{ Auth::user()->name }}
                            </h1>
                            <p class="text-sm text-gray-500">Membre depuis {{ Auth::user()->created_at->isoFormat('LL') }}</p>
                        </div>
                    </div>

                    {{-- Détails du Compte --}}
                    <div class="space-y-6">

                        {{-- Nom et E-mail --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                            {{-- Nom --}}
                            <div>
                                <p class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Nom complet</p>
                                <p class="mt-1 text-lg text-gray-800 p-2 bg-gray-50 rounded-md border border-gray-200">
                                    {{ Auth::user()->name }}
                                </p>
                            </div>

                            {{-- E-mail --}}
                            <div>
                                <p class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Adresse E-mail</p>
                                <p class="mt-1 text-lg text-gray-800 p-2 bg-gray-50 rounded-md border border-gray-200">
                                    {{ Auth::user()->email }}
                                </p>
                            </div>
                        </div>

                        {{-- Date d'inscription --}}
                        <div>
                            <p class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Date d'inscription</p>
                            <p class="mt-1 text-lg text-gray-800 p-2 bg-gray-50 rounded-md border border-gray-200">
                                {{ Auth::user()->created_at->isoFormat('dddd Do MMMM YYYY') }}
                            </p>
                        </div>

                    </div>
                </div>

                {{-- Section Actions --}}
                <div class="p-6 sm:px-10 py-6 bg-gray-50 flex justify-end">
                    <a href="{{ url('/edit') }}"
                       class="px-5 py-2 border border-transparent text-base font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 transition duration-150 ease-in-out shadow-md">
                        Modifier le Profil
                    </a>
                </div>

            </div>
        </div>
    </div>
</x-layout.app>
