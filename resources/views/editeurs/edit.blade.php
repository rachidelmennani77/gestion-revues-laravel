
@extends('layouts.app')

@section('title', 'Modifier un éditeur')

@section('content')

<div class="card shadow">
    <div class="card-header bg-warning">
        <h4>Modifier un éditeur</h4>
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

        <form action="{{ route('editeurs.update', $editeur->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nom</label>
                <input type="text" name="nom" class="form-control"
                       value="{{ old('nom', $editeur->nom) }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control"
                          rows="4" required>{{ old('description', $editeur->description) }}</textarea>
            </div>

            <button type="submit" class="btn btn-success">
                Enregistrer les modifications
            </button>

            <a href="{{ route('editeurs.index') }}" class="btn btn-secondary">
                Annuler
            </a>
        </form>

    </div>
</div>

@endsection
