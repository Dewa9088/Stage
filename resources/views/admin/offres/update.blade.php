@extends('layouts.app')

@section('title', 'Modifier une offre')

@section('content')


<form class="pt-0" action="{{ route('admin.offre.update', $offre) }}" method="POST">
    @csrf
    @method('PUT')

    {{-- Titre --}}
    <div class="mb-3">
        <label class="form-label">Titre</label>
        <input type="text"
               name="titre"
               class="form-control"
               value="{{ old('titre', $offre->titre) }}">
    </div>

    {{-- Date début --}}
    <div class="mb-3">
        <label class="form-label">Date début</label>
        <input type="date"
               name="date_debut"
               class="form-control"
               value="{{ old('date_debut', $offre->date_debut) }}">
    </div>

    {{-- Date fin --}}
    <div class="mb-3">
        <label class="form-label">Date fin</label>
        <input type="date"
               name="date_fin"
               class="form-control"
               value="{{ old('date_fin', $offre->date_fin) }}">
    </div>

    {{-- Nombre de places --}}
    <div class="mb-3">
        <label class="form-label">Places disponibles</label>
        <input type="number"
               name="nbre_places"
               class="form-control"
               value="{{ old('nbre_places', $offre->nbre_places) }}">
    </div>

    {{-- Statut --}}
    <div class="mb-3">
        <label class="form-label">Statut</label>
        <select name="status" class="form-select">
            @foreach (['en cours', 'publiée', 'suspendue', 'terminer'] as $statut)
                <option value="{{ $statut }}"
                    {{ $offre->status === $statut ? 'selected' : '' }}>
                    {{ ucfirst($statut) }}
                </option>
            @endforeach
        </select>
    </div>

    {{-- Domaine --}}
    <div class="mb-3">
        <label class="form-label">Domaine</label>
        <select name="domaine_id" class="form-select">
            <option value="">-- Sélectionner --</option>
            @foreach ($domaines as $domaine)
                <option value="{{ $domaine->id }}"
                    {{ $offre->domaine_id == $domaine->id ? 'selected' : '' }}>
                    {{ $domaine->nom }}
                </option>
            @endforeach
        </select>
    </div>

    {{-- Type d’offre --}}
    <div class="mb-3">
        <label class="form-label">Type d’offre</label>
        <select name="type_offre_id" class="form-select">
            <option value="">-- Sélectionner --</option>
            @foreach ($types as $type)
                <option value="{{ $type->id }}"
                    {{ $offre->type_offre_id == $type->id ? 'selected' : '' }}>
                    {{ $type->nom }}
                </option>
            @endforeach
        </select>
    </div>

    {{-- Niveaux (many-to-many) --}}
    <div class="mb-3">
        <label class="form-label">Niveaux</label>
        <select name="niveaux[]" class="form-select" multiple>
            @foreach ($niveaux as $niveau)
                <option value="{{ $niveau->id }}"
                    {{ $offre->niveaux->contains($niveau->id) ? 'selected' : '' }}>
                    {{ $niveau->nom }}
                </option>
            @endforeach
        </select>
    </div>

    {{-- Description --}}
    <div class="mb-4">
        <label class="form-label">Description</label>
        <textarea name="description"
                  class="form-control"
                  rows="4">{{ old('description', $offre->description) }}</textarea>
    </div>

    {{-- Actions --}}
    <button type="submit" class="btn btn-primary btn-sm">Modifier l’offre</button>
    <button type="reset"
            class="btn btn-secondary btn-sm"
            data-bs-dismiss="offcanvas">Annuler</button>
</form>

@endsection
