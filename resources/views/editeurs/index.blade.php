
@extends('layouts.app')

@section('title', 'Liste des éditeurs')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Liste des éditeurs</h2>

    <a href="{{ route('editeurs.create') }}" class="btn btn-primary">
        + Ajouter un éditeur
    </a>
</div>

<table class="table table-bordered table-striped bg-white">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Description</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>
        @forelse($editeurs as $editeur)
            <tr>
                <td>{{ $editeur->id }}</td>
                <td>{{ $editeur->nom }}</td>
                <td>{{ $editeur->description }}</td>
                <td>
                    <a href="{{ route('editeurs.show', $editeur->id) }}"
                       class="btn btn-info btn-sm">Voir</a>

                    <a href="{{ route('editeurs.edit', $editeur->id) }}"
                       class="btn btn-warning btn-sm">Modifier</a>

                    <form action="{{ route('editeurs.destroy', $editeur->id) }}"
                          method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn btn-danger btn-sm"
                                onclick="return confirm('Supprimer cet éditeur ?')">
                            Supprimer
                        </button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="4" class="text-center">
                    Aucun éditeur enregistré.
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

@endsection
