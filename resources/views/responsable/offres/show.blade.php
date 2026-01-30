@extends('layouts.app')

@section('title', 'Détail de l\'offre')

@section('content')
    <h2>{{ $offre->titre }}</h2>

    <ul class="list-group">
        <li class="list-group-item"><strong>Description :</strong> {{ $offre->description }}</li>
        <li class="list-group-item"><strong>Domaine :</strong> {{ $offre->domaine->nom }}</li>
        <li class="list-group-item"><strong>Type :</strong> {{ $offre->typeOffre->nom }}</li>
        <li class="list-group-item"><strong>Places :</strong> {{ $offre->nbre_places }}</li>
        <li class="list-group-item"><strong>Statut :</strong> {{ $offre->status }}</li>
        <li class="list-group-item"><strong>Publié :</strong>
            @if ($offre->is_publier)
                Oui
            @else
                Non
            @endif
        </li>
        <li class="list-group-item"><strong>Date de début :</strong> {{ $offre->date_debut->format('d/m/Y') }}</li>
        <li class="list-group-item"><strong>Date de fin :</strong> {{ $offre->date_fin->format('d/m/Y') }}</li>
        <li class="list-group-item"><strong>Date limite :</strong>
            @if ($offre->date_limite)
                {{ $offre->date_limite->format('d/m/Y') }}
            @else
                -
            @endif
        </li>
    </ul>

    <a href="{{ route('responsable.responsable-offres.index') }}" class="btn btn-secondary mt-3">Retour</a>
@endsection
