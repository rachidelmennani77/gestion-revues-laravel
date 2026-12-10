
@extends('layouts.app')

@section('title', 'Liste des revues')

@section('content')

<div class="d-flex justify-content-between mb-4">
    <h2>Liste des revues</h2>

    <a href="{{ route('revues.create') }}" class="btn btn-primary">
        + Ajouter une revue
    </a>
</div>

<table class="table table-bordered table-striped bg-white">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Titre</th>
            <th>ISSN</th>
            <th>Éditeur</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>
        @forelse($revues as $revue)
            <tr>
                <td>{{ $revue->id }}</td>
                <td>{{ $revue->titre }}</td>
                <td>{{ $revue->issn }}</td>
                <td>{{ $revue->editeur->nom }}</td>
                <td>
                    <a href="{{ route('revues.show', $revue->id) }}"
                       class="btn btn-info btn-sm">Voir</a>

                    <a href="{{ route('revues.edit', $revue->id) }}"
                       class="btn btn-warning btn-sm">Modifier</a>

                    <form action="{{ route('revues.destroy', $revue->id) }}"
                          method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn btn-danger btn-sm"
                            onclick="return confirm('Supprimer cette revue ?')">
                            Supprimer
                        </button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5" class="text-center">
                    Aucune revue enregistrée.
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

@endsection
