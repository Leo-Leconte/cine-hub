<x-layout.app title="Créer un utilisateur">
    <div class="container mx-auto p-6 flex flex-col items-center">
        <h1 class="text-3xl font-bold mb-8 text-white">Créer un nouvel utilisateur</h1>
        <div class="w-full max-w-xl">
            @include('users.form', ['user' => new \App\Models\User()])
        </div>
    </div>
</x-layout.app>
