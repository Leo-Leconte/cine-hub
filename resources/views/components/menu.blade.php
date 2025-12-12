<nav class="flex items-center space-x-4 ">
    <a href="{{ url('/') }}" class="text-blue-200 hover:underline">Accueil</a>
    <a href="{{ url('/films') }}" class="text-blue-200 hover:underline">Films</a>
    <a href="{{ url('/presentation') }}" class="text-blue-200 hover:underline">Présentation</a>
    <a href="{{ url('/contact') }}" class="text-blue-200 hover:underline">Contact</a>

    @guest()
        <a href="{{route('register')}}" class="text-blue-200 hover:underline"><i class="fas fa-id-card"></i>
            Enregistrement</a>
        <a href="{{route('login')}}" class="text-blue-200 hover:underline"><i class="fas fa-right-to-bracket"></i>
            Connexion</a>
    @endguest

    @auth()

        {{-- NOUVEAU : Afficher le lien d'administration UNIQUEMENT si le rôle est 'admin' --}}
        @if (Auth::user()->role === 'admin')
            <a href="{{ route('admin.users.index') }}"
               class="text-green-300 font-semibold hover:underline border-l pl-4 border-blue-200">
                <i class="fa-solid fa-screwdriver-wrench"></i> Admin
            </a>
        @endif

        <div class="relative" x-data="{ open: false }">
            <button @click="open = !open" class="flex items-center gap-2 focus:outline-none">
                <span class="text-blue-200 hover:underline">{{ Auth::user()->name }} </span>
                <i class="fa-solid fa-caret-down"></i>
            </button>
            <div x-show="open" @click.away="open = false"
                 class="absolute right-0 mt-2 w-48 bg-blue-950 border text-blue-200 border-blue-200 rounded-md shadow-lg z-10">
                <a href="{{ route('profile.show') }}" class="block px-4 py-2 text-blue-200 hover:bg-blue-200 hover:text-blue-950">Profil</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left px-4 py-2 hover:bg-blue-200 hover:text-blue-950"><i
                            class="fas fa-right-from-bracket"></i> Déconnexion
                    </button>
                </form>
            </div>
        </div>
    @endauth
</nav>
