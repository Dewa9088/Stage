@extends('layouts.app')

@section('title', 'Créer une offre')

@section('content')
<h2>Créer une nouvelle offre</h2>

@include('errors')

<form action="{{ route('responsable.responsable-offres.store') }}" method="POST">
@csrf

<div class="row">
    <div class="col-md-6">
        <label>Titre</label>
        <input type="text" name="titre" class="form-control" required>
    </div>

    <div class="col-md-6">
        <label>Nombre de places</label>
        <input type="number" name="nbre_places" class="form-control" required>
    </div>

    <div class="col-md-12 mt-3">
        <label>Description</label>
        <textarea name="description" class="form-control" rows="4" required></textarea>
    </div>

    <div class="col-md-4 mt-3">
        <label>Date début</label>
        <input type="date" name="date_debut" class="form-control" required>
    </div>

    <div class="col-md-4 mt-3">
        <label>Date fin</label>
        <input type="date" name="date_fin" class="form-control" required>
    </div>

    <div class="col-md-4 mt-3">
        <label>Date limite</label>
        <input type="date" name="date_limite" class="form-control">
    </div>

    <div class="col-md-6 mt-3">
        <label>Domaine</label>
        <select name="domaine_id" class="form-control" required>
            @foreach($domaines as $domaine)
                <option value="{{ $domaine->id }}">{{ $domaine->nom }}</option>
            @endforeach
        </select>
    </div>

    <div class="col-md-6 mt-3">
        <label>Type d'offre</label>
        <select name="type_offre_id" class="form-control" required>
            @foreach($types as $type)
                <option value="{{ $type->id }}">{{ $type->nom }}</option>
            @endforeach
        </select>
    </div>

    <div class="col-md-12 mt-3">
        <label>Niveaux</label><br>
        @foreach($niveaux as $niveau)
            <label class="me-3">
                <input type="checkbox" name="niveaux[]" value="{{ $niveau->id }}">
                {{ $niveau->nom }}
            </label>
        @endforeach
    </div>

    <div class="col-md-12 mt-4">
        <button class="btn btn-primary">Enregistrer</button>
        <a href="{{ route('responsable.responsable-offres.index') }}"
           class="btn btn-secondary">Retour</a>
    </div>
</div>
</form>
@endsection
