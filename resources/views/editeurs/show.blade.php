
@extends('layouts.app')

@section('title', 'Détails éditeur')

@section('content')

<div class="card shadow">
    <div class="card-header bg-info text-white">
        <h4>Détails de l'éditeur</h4>
    </div>

    <div class="card-body">
        <h5>ID : {{ $editeur->id }}</h5>

        <p><strong>Nom :</strong> {{ $editeur->nom }}</p>

        <p><strong>Description :</strong>
            {{ $editeur->description }}
        </p>

        <hr>

        <h5>Revues de cet éditeur</h5>

        @forelse($editeur->revues as $revue)
            <p>{{ $revue->titre }} ({{ $revue->issn }})</p>
        @empty
            <p>Aucune revue pour cet éditeur.</p>
        @endforelse

        <a href="{{ route('editeurs.index') }}"
           class="btn btn-secondary">
            Retour
        </a>
    </div>
</div>

@endsection
