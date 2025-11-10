<x-layout.app title="Détails">
    <div class="container mx-auto px-4 py-12">
        <div class="bg-white dark:bg-gray-800 shadow-xl rounded-lg overflow-hidden">
            <div class="md:flex">
                <div class="md:flex-shrink-0">
                    <div class="h-80 w-full object-cover md:w-64 bg-gray-300 dark:bg-gray-700 flex items-center justify-center text-gray-500 dark:text-gray-400 text-xl font-semibold">
                        [Image du Film]
                    </div>
                </div>

                <div class="p-8 flex-1">
                    <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-2">
                        {{ $film->titre }}
                    </h1>

                    <div class="flex items-center mb-6">
                        <span class="bg-yellow-400 text-gray-800 px-3 py-1 rounded-full text-lg font-bold">
                            ⭐ {{ number_format($film->note, 1) }} / 10
                        </span>
                    </div>

                    <div class="mb-8">
                        <h2 class="text-2xl font-semibold text-gray-800 dark:text-gray-100 mb-3">Synopsis</h2>
                        <p class="text-gray-600 dark:text-gray-300 leading-relaxed">
                            {{ $film->synopsis }}
                        </p>
                    </div>

                    <div class="border-t border-gray-200 dark:border-gray-700 pt-6">
                        <div class="flex flex-wrap gap-6">
                            <div class="flex items-center text-lg text-gray-700 dark:text-gray-300">
                                <svg class="w-5 h-5 mr-2 text-blue-600 dark:text-blue-400" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                <span class="font-medium">Durée :</span> <span class="ml-2 font-bold text-blue-600 dark:text-blue-400">{{ $film->duree }} min</span>
                            </div>

                            <div class="flex items-center text-lg text-gray-700 dark:text-gray-300">
                                <svg class="w-5 h-5 mr-2 text-green-600 dark:text-green-400" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-4 14h.01M12 21h.01M21 12c0 4.97-4.03 9-9 9s-9-4.03-9-9 4.03-9 9-9 9 4.03 9 9z"></path></svg>
                                <span class="font-medium">Sortie :</span> <span class="ml-2">{{ \Carbon\Carbon::parse($film->date_sortie)->format('d/m/Y') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-8 text-center">
            <a href="{{ route('films.index') }}"
               class="inline-flex items-center justify-center border align-middle select-none font-sans font-medium text-center transition-all ease-in disabled:opacity-50 disabled:shadow-none disabled:cursor-not-allowed focus:shadow-none text-base py-3 px-6 shadow-md bg-stone-700 text-white hover:bg-stone-800 duration-150 rounded-lg hover:shadow-lg"
            >
                ← Retour à la liste des films
            </a>
        </div>
    </div>
</x-layout.app>
