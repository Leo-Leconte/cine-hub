<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Gestion des tâches')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-800 min-h-screen flex flex-col">
<header class="bg-white shadow p-4">
    <div class="container mx-auto flex justify-between items-center">
        <h1 class="text-xl font-bold text-blue-600">Gestion des tâches</h1>
        <nav class="space-x-4">
            <a href="{{ url('/') }}">Accueil</a>
            <a href="{{ url('/presentation') }}">Présentation</a>
            <a href="{{ url('/contact') }}">Contact</a>
        </nav>
    </div>
</header>

<main class="flex-1 container mx-auto p-6">
    @yield('content')
</main>

<footer class="text-center text-sm text-gray-500 py-4 border-t">
    &copy; {{ date('Y') }} - Gestion des tâches
</footer>
</body>
</html>
