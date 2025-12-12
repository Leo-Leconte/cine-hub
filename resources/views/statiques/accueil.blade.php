<x-layout.app title="Accueil">
    <div class="flex flex-col items-center justify-center min-h-screen pt-12 pb-20">

        <h1 class="text-5xl z-40 font-extrabold mb-4 text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-teal-400">
            Catalogue de Films
        </h1>
        <p class="text-xl text-gray-300 mb-12">Votre source incontournable pour les dernières sorties et les classiques.</p>

        <div class="flex space-x-12 mb-12">
            <div class="text-center">
                <p class="text-4xl font-bold text-blue-500">1500+</p>
                <p class="text-md text-gray-400">Titres Disponibles</p>
            </div>
            <div class="text-center">
                <p class="text-4xl font-bold text-blue-500">4.8 / 5</p>
                <p class="text-md text-gray-400">Note Moyenne</p>
            </div>
            <div class="text-center">
                <p class="text-4xl font-bold text-blue-500">18</p>
                <p class="text-md text-gray-400">Genres à Explorer</p>
            </div>
        </div>

        <h2 class="text-2xl font-semibold mb-6 text-gray-200">✨ Les Derniers Films Ajoutés</h2>

        <div class="w-full max-w-5xl grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-6 mb-12">
            <div class="bg-gray-800 rounded-lg shadow-xl overflow-hidden hover:scale-[1.03] transition duration-300">
                <div class="h-48 w-full bg-cover bg-center" style="background-image: url('https://picsum.photos/id/100/300/400');"></div>
                <div class="p-3">
                    <p class="text-sm font-semibold text-white">Nom du Film 1</p>
                    <p class="text-xs text-gray-400">Action, Sci-Fi</p>
                </div>
            </div>
            <div class="bg-gray-800 rounded-lg shadow-xl overflow-hidden hover:scale-[1.03] transition duration-300">
                <div class="h-48 w-full bg-cover bg-center" style="background-image: url('https://picsum.photos/id/100/300/400');"></div>
                <div class="p-3">
                    <p class="text-sm font-semibold text-white">Nom du Film 2</p>
                    <p class="text-xs text-gray-400">Drame</p>
                </div>
            </div>
            <div class="bg-gray-800 rounded-lg shadow-xl overflow-hidden hover:scale-[1.03] transition duration-300 hidden sm:block">
                <div class="h-48 w-full bg-cover bg-center" style="background-image: url('https://picsum.photos/id/100/300/400');"></div>
                <div class="p-3">
                    <p class="text-sm font-semibold text-white">Nom du Film 3</p>
                    <p class="text-xs text-gray-400">Comédie</p>
                </div>
            </div>
            <div class="bg-gray-800 rounded-lg shadow-xl overflow-hidden hover:scale-[1.03] transition duration-300 hidden lg:block">
                <div class="h-48 w-full bg-cover bg-center" style="background-image: url('https://picsum.photos/id/100/300/400');"></div>
                <div class="p-3">
                    <p class="text-sm font-semibold text-white">Nom du Film 4</p>
                    <p class="text-xs text-gray-400">Horreur</p>
                </div>
            </div>
        </div>

        <a href="/films"
           class="px-8 py-4 bg-blue-600 text-white text-lg rounded-full font-bold hover:bg-blue-700 transition duration-300 transform hover:scale-105 shadow-2xl">
            Voir tout le Catalogue &rarr;
        </a>
    </div>
</x-layout.app>
