@extends('layouts.app')

@section('title', 'Modifier l\'offre')

@section('content')
    <h2>Modifier l'offre</h2>

     @include('errors')

    <form action="{{ route('responsable.responsable-offres.update', $offre) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row">
            <div class="col-md-6">
                <label>Titre</label>
                <input type="text" name="titre" value="{{ $offre->titre }}" class="form-control" required>
            </div>

            <div class="col-md-6">
                <label>Nombre de places</label>
                <input type="number" name="nbre_places" value="{{ $offre->nbre_places }}" class="form-control" required>
            </div>

            <div class="col-md-12 mt-3">
                <label>Description</label>
                <textarea name="description" class="form-control" rows="4">{{ $offre->description }}</textarea>
            </div>

            <div class="col-md-12 mt-4">
                <button class="btn btn-success">Mettre à jour</button>
                <a href="{{ route('responsable.responsable-offres.index') }}" class="btn btn-secondary">Retour</a>
            </div>
        </div>
    </form>
@endsection
