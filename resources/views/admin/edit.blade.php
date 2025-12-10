<x-layout.app title="Modifier un utilisateur">
    <div class="container mx-auto p-6 flex flex-col items-center">
        <h1 class="text-3xl font-bold mb-8 text-white">Modifier l'utilisateur : <span class="text-indigo-400">{{ $user->name }}</span></h1>
        <div class="w-full max-w-xl">
            @include('users.form', ['user' => $user])
        </div>
    </div>
</x-layout.app>
