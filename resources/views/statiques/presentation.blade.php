<x-layout.app title="Présentation">

    {{-- Conteneur principal (La carte) : Style sombre, coins arrondis, ombre stylisée --}}
    <div class="max-w-3xl mx-auto text-center mt-12 bg-gray-900/90 backdrop-blur-sm p-10 rounded-3xl shadow-2xl shadow-indigo-500/20 border border-gray-700">

        <h2 class="text-4xl font-extrabold text-white mb-6 border-b border-indigo-600/50 pb-3">
            Présentation du projet <span class="text-indigo-400">CinéHub</span>
        </h2>

        <p class="text-gray-300 text-lg mb-6 leading-relaxed">
            <strong>CinéHub</strong> est une application web réalisée dans le cadre du module
            <em class="text-indigo-400 font-semibold">R3.01 Développement Web</em> à l’IUT de Lens.
        </p>

        <p class="text-gray-300 text-lg mb-6 leading-relaxed">
            Le but du projet est de mettre en place une plateforme simple de gestion de films et de séries,
            développée avec le framework <strong class="text-indigo-400">Laravel</strong> et le moteur de templates <strong class="text-indigo-400">Blade</strong>.
        </p>

        <p class="text-gray-300 text-lg mb-8 leading-relaxed">
            L’application permet de stocker des informations sur des films,
            d’afficher leur liste et de filtrer les résultats selon un critère de recherche.
        </p>

        {{-- Citation ou Slogan --}}
        <blockquote class="text-gray-400 italic text-xl p-4 border-l-4 border-indigo-500 mb-8 bg-gray-800/50 rounded-lg">
            “CinéHub : une application simple pour explorer et gérer vos films.”
        </blockquote>

        {{-- Bouton de retour (Style indigo cohérent, sans ombre) --}}
        <a href="/"
           class="inline-block mt-6 px-8 py-3 bg-indigo-600 text-white font-bold rounded-full hover:bg-indigo-700 transition duration-300 transform hover:-translate-y-0.5 focus:outline-none focus:ring-4 focus:ring-indigo-500 focus:ring-opacity-50">
            Retour à l’accueil
        </a>
    </div>
</x-layout.app>
