<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Gestion des tâches' }}</title>
    <link rel="icon" type="image/png" href="{{Storage::url('iconSite.png')}}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-linear-to-t from-black to-gray-900  text-gray-100 min-h-screen flex flex-col">

<x-header/>

<main class="flex-1 container mx-auto p-6">
    @if (session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4" role="alert">
            <p class="font-bold">Succès !</p>
            <p>{{ session('success') }}</p>
        </div>
    @endif

    @if (session('error'))
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4" role="alert">
            <p class="font-bold">Erreur !</p>
            <p>{{ session('error') }}</p>
        </div>
    @endif
    {{ $slot }}
</main>

<x-footer/>
</body>
</html>
