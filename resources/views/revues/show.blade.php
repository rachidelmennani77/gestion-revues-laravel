
@extends('layouts.app')

@section('title', 'Détails de la revue')

@section('content')

<div class="card shadow">
    <div class="card-header bg-info text-white">
        <h4>Détails de la revue</h4>
    </div>

    <div class="card-body">
        <p><strong>ID :</strong> {{ $revue->id }}</p>
        <p><strong>Titre :</strong> {{ $revue->titre }}</p>
        <p><strong>ISSN :</strong> {{ $revue->issn }}</p>
        <p><strong>Éditeur :</strong> {{ $revue->editeur->nom }}</p>

        <a href="{{ route('revues.index') }}" class="btn btn-secondary">
            Retour
        </a>
    </div>
</div>

@endsection
