<nav class="flex items-center space-x-4">
    <a href="{{ url('/') }}" class="text-gray-700 hover:text-blue-600">Accueil</a>
    <a href="{{ url('/presentation') }}" class="text-gray-700 hover:text-blue-600">Présentation</a>
    <a href="{{ url('/contact') }}" class="text-gray-700 hover:text-blue-600">Contact</a>
    @guest()
        <a href="{{route('register')}}" class="text-gray-700 hover:text-blue-600"><i class="fas fa-id-card"></i>
            Enregistrement</a>
        <a href="{{route('login')}}" class="text-gray-700 hover:text-blue-600"><i class="fas fa-right-to-bracket"></i>
            Connexion</a>
    @endguest
    @auth()
        <div class="relative" x-data="{ open: false }">
            <button @click="open = !open" class="flex items-center gap-2 focus:outline-none">
                <span>{{ Auth::user()->name }} </span>
                <i class="fa-solid fa-caret-down"></i>
            </button>
            <div x-show="open" @click.away="open = false"
                 class="absolute right-0 mt-2 w-48 bg-white border border-gray-200 rounded-md shadow-lg z-10">
                <a href="{{ url('/profil') }}" class="block px-4 py-2 hover:bg-gray-100">Profil</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left px-4 py-2 hover:bg-gray-100"><i
                            class="fas fa-right-from-bracket"></i> Déconnexion
                    </button>
                </form>
            </div>
        </div>
    @endauth
</nav>
