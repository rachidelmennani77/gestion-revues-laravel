
@extends('layouts.app')

@section('title', 'Modifier une revue')

@section('content')

<div class="card shadow">
    <div class="card-header bg-warning">
        <h4>Modifier une revue</h4>
    </div>

    <div class="card-body">

        @if($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('revues.update', $revue->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Titre</label>
                <input type="text" name="titre" class="form-control"
                       value="{{ old('titre', $revue->titre) }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">ISSN</label>
                <input type="text" name="issn" class="form-control"
                       value="{{ old('issn', $revue->issn) }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Éditeur</label>
                <select name="editeur_id" class="form-select" required>
                    @foreach($editeurs as $editeur)
                        <option value="{{ $editeur->id }}"
                            {{ old('editeur_id', $revue->editeur_id) == $editeur->id ? 'selected' : '' }}>
                            {{ $editeur->nom }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn btn-success">
                Modifier
            </button>

            <a href="{{ route('revues.index') }}" class="btn btn-secondary">
                Annuler
            </a>
        </form>

    </div>
</div>

@endsection
