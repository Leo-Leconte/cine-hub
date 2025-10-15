@extends('layouts.app')

@section('title', 'Accueil')

@section('content')
    <div class="text-center">
        <h2 class="text-3xl font-bold mb-4">Bienvenue sur Gestion des tâches</h2>

        <a href="{{ url('/presentation') }}"
           class="inline-block">
            Lien vers la page presentation
        </a>
    </div>
@endsection
