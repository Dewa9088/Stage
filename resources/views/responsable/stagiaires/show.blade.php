@extends('layouts.app')

@section('title', 'Détails du stagiaire')

@section('content')

    {{-- ================= STAGIAIRE ================= --}}
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Informations du stagiaire</h5>
        </div>

        <div class="card-body">
            <p><strong>Nom :</strong> {{ $stagiaire->user->name }}</p>
            <p><strong>Prénom :</strong> {{ $stagiaire->user->profile->prenom }}</p>
            <p><strong>Matricule :</strong> {{ $stagiaire->user->profile->matricule }}</p>
            <p><strong>Téléphone :</strong> {{ $stagiaire->user->profile->telephone }}</p>
            <p><strong>Sexe :</strong> {{ ucfirst($stagiaire->user->profile->genre) }}</p>
            <p><strong>Niveau :</strong> {{ $stagiaire->niveau_etude }}</p>
            <p><strong>Spécialité :</strong> {{ $stagiaire->specialite }}</p>

            <p>
                <strong>Statut du stage :</strong>
                @if ($stagiaire->statut_stage === 'en_cours')
                    <span class="badge bg-info">En cours</span>
                @elseif ($stagiaire->statut_stage === 'termine')
                    <span class="badge bg-success">Terminé</span>
                @else
                    <span class="badge bg-warning text-dark">Suspendu</span>
                @endif
            </p>
        </div>
    </div>

    {{-- ================= STAGE ================= --}}
    @if ($stagiaire->stages->count())
        <div class="card mb-4">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">Informations du stage</h5>
            </div>

            <div class="card-body">
                @foreach ($stagiaire->stages as $stage)
                    <p><strong>Entreprise :</strong> {{ $stage->entreprise }}</p>
                    <p><strong>Thème :</strong> {{ $stage->theme_stage }}</p>
                    <p><strong>Date début :</strong> {{ $stage->date_debut }}</p>
                    <p><strong>Date fin :</strong> {{ $stage->date_fin }}</p>
                    <p><strong>Année :</strong> {{ $stage->annee }}</p>
                    <hr>
                @endforeach
            </div>
        </div>
    @endif

    {{-- ================= RAPPORTS ================= --}}
    <div class="card">
        <div class="card-header bg-warning">
            <h5 class="mb-0">Rapports du stagiaire</h5>
        </div>

        <div class="card-body">
            @if ($stagiaire->rapports->count())
                <table class="table table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th>Titre</th>
                            <th>Date</th>
                            <th>Statut</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($stagiaire->rapports as $rapport)
                            <tr>
                                <td>{{ $rapport->titre }}</td>
                                <td>{{ $rapport->created_at->format('d/m/Y') }}</td>
                                <td>
                                    @if ($rapport->statut === 'valide')
                                        <span class="badge bg-success">Validé</span>
                                    @else
                                        <span class="badge bg-warning text-dark">En attente</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ asset('storage/' . $rapport->fichier) }}" target="_blank"
                                        class="btn btn-sm btn-primary">
                                        Voir
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p class="text-muted">Aucun rapport soumis</p>
            @endif
        </div>
    </div>

    {{-- ================= ENCADREURS ================= --}}
    <div class="card mb-4 mt-3">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">Encadreur(s)</h5>
        </div>

        <div class="card-body mt-2">
            @forelse ($stagiaire->encadreurs as $encadreur)
                <p>
                    👨‍🏫 {{ $encadreur->user->name }}
                    <span class="badge bg-secondary">
                        {{ ucfirst($encadreur->pivot->role ?? 'encadreur') }}
                    </span>
                </p>
            @empty
                <p class="text-muted">Aucun encadreur assigné</p>
            @endforelse
        </div>
    </div>

    <a href="{{ route('responsable.stagiaires.index') }}" class="btn btn-secondary btn-sm mb-3">
        ← Retour
    </a>

@endsection
