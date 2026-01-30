@extends('layouts.app')
@section('title', 'Détail de l’offre')

@section('content')
    <div class="container mt-4">
        <div class="card">
            <div class="card-header">
                <h4>{{ $offre->titre }}</h4>
            </div>
            <div class="card-body">
                <p><strong>Description :</strong> {{ $offre->description }}</p>
                <p><strong>Domaine :</strong> {{ $offre->domaine->nom }}</p>
                <p><strong>Type :</strong> {{ $offre->typeOffre->nom }}</p>
                <p><strong>Niveaux :</strong>
                    @foreach ($offre->niveaux as $niv)
                        <span class="badge bg-info">{{ $niv->nom }}</span>
                    @endforeach
                </p>
                <p><strong>Dates :</strong> {{ $offre->date_debut }} → {{ $offre->date_fin }}</p>
                <p><strong>Places :</strong> {{ $offre->nbre_places }}</p>
                <p><strong>Statut :</strong> {{ $offre->status }}</p>
            </div>
        </div>
    </div>
@endsection
