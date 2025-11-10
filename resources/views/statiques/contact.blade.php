<x-layout.app title="Contact">
    <div class="max-w-md mx-auto mt-10 p-6 bg-white rounded-xl shadow-lg">
        <h2 class="text-2xl font-bold mb-6 text-gray-800">Contactez-nous</h2>

        <form action="#" method="POST" class="space-y-4">
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700">Nom complet</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    placeholder="Votre nom"
                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                >
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-gray-700">Adresse e-mail</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="votre.email@exemple.com"
                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                >
            </div>
            <div>
                <label for="subject-input" class="block text-sm font-medium text-gray-700">Sujet</label>
                <input
                    list="subject-suggestions"
                    id="subject-input"
                    name="subject"
                    placeholder="Le sujet de votre message"
                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                >
                <datalist id="subject-suggestions"> <option value="Question"></option>
                    <option value="Suggestion"></option>
                    <option value="Réclamation"></option>
                    <option value="Autre"></option>
                </datalist>
            </div>
            <div>
                <label for="message" class="block text-sm font-medium text-gray-700">Votre message</label>
                <textarea
                    id="message"
                    name="message"
                    rows="4"
                    placeholder="Écrivez votre message ici..."
                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                ></textarea>
            </div>

            <div>
                <button
                    type="submit"
                    class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
                >
                    Envoyer
                </button>
            </div>
        </form>
    </div>
</x-layout.app>
