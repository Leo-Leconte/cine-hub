<x-layout.app title="Contact">

    {{-- Conteneur principal (La carte) : Style sombre, coins arrondis, ombre stylisée --}}
    <div class="max-w-xl mx-auto mt-12 p-8 bg-gray-900/90 backdrop-blur-sm rounded-3xl shadow-2xl shadow-indigo-500/20 border border-gray-700">

        <h2 class="text-3xl font-extrabold mb-8 text-white text-center border-b border-indigo-600/50 pb-3">
            Contactez-<span class="text-indigo-400">nous</span>
        </h2>

        <form action="#" method="POST" class="space-y-6">

            {{-- Styles pour Labels et Inputs adaptés au thème sombre --}}

            <div>
                <label for="name" class="block text-sm font-medium text-gray-300 mb-1">Nom complet</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    placeholder="Votre nom"
                    class="block w-full px-4 py-3 bg-gray-700/50 border border-gray-600 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm transition duration-150"
                >
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-gray-300 mb-1">Adresse e-mail</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="votre.email@exemple.com"
                    class="block w-full px-4 py-3 bg-gray-700/50 border border-gray-600 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm transition duration-150"
                >
            </div>

            <div>
                <label for="subject-input" class="block text-sm font-medium text-gray-300 mb-1">Sujet</label>
                <input
                    list="subject-suggestions"
                    id="subject-input"
                    name="subject"
                    placeholder="Le sujet de votre message"
                    class="block w-full px-4 py-3 bg-gray-700/50 border border-gray-600 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm transition duration-150"
                >
                <datalist id="subject-suggestions">
                    <option value="Question technique"></option>
                    <option value="Suggestion de fonctionnalité"></option>
                    <option value="Demande de partenariat"></option>
                    <option value="Autre"></option>
                </datalist>
            </div>

            <div>
                <label for="message" class="block text-sm font-medium text-gray-300 mb-1">Votre message</label>
                <textarea
                    id="message"
                    name="message"
                    rows="5"
                    placeholder="Écrivez votre message ici..."
                    class="block w-full px-4 py-3 bg-gray-700/50 border border-gray-600 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm transition duration-150"
                ></textarea>
            </div>

            <div>
                <button
                    type="submit"
                    class="w-full mt-2 py-3 px-4 font-bold rounded-full text-white bg-indigo-600 hover:bg-indigo-700 transition duration-300 transform hover:-translate-y-0.5 focus:outline-none focus:ring-4 focus:ring-indigo-500 focus:ring-opacity-50"
                >
                    Envoyer le message
                </button>
            </div>
        </form>
    </div>
</x-layout.app>
