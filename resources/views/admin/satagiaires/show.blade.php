@extends('layouts.app')

@section('title', 'Détails du stagiaire')

@section('content')
<div class="container">

    <a href="{{ route('admin.stagiaire.index') }}" class="btn btn-info mb-3">Retour</a>

    <div class="card mb-4">
        <div class="card-header">Informations du stagiaire</div>
        <div class="card-body">
            <p><strong>Nom :</strong> {{ $stagiaire->user->name }}</p>
            <p><strong>Prénom :</strong> {{ $stagiaire->user->profile->prenom ?? '-' }}</p>
            <p><strong>Niveau :</strong> {{ $stagiaire->niveau_etude }}</p>
            <p><strong>Spécialité :</strong> {{ $stagiaire->specialite }}</p>
            <p><strong>Statut :</strong> {{ $stagiaire->statut_stage }}</p>
        </div>
    </div>

    <div class="card">
        <div class="card-header">Encadreur(s)</div>
        <div class="card-body">
            @forelse ($stagiaire->encadreurs as $encadreur)
                <p>
                    {{ $encadreur->user->name }}
                    {{ $encadreur->user->profile->prenom ?? '' }}
                    ({{ $encadreur->pivot->role ?? '—' }})
                </p>
            @empty
                <p class="text-muted">Aucun encadreur attribué</p>
            @endforelse
        </div>
    </div>

</div>
@endsection
