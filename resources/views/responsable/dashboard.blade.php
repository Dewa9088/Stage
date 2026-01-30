@extends('layouts.app')

@section('title', 'Tableau de bord Encadreur')

@section('content')

<div class="row">

    <!-- STAGIAIRES -->
    <div class="col-lg-3 mb-4">
        <div class="card border-info h-100">
            <div class="card-body">
                <h5 class="card-title text-info">Stagiaires suivis</h5>
                <h2 class="fw-bold">{{ $stagiairesCount }}</h2>
                <a href="{{ route('responsable.stagiaires.index') }}"
                   class="btn btn-sm btn-outline-info">
                    Voir les stagiaires
                </a>
            </div>
        </div>
    </div>

    <!-- RAPPORTS CORRIGÉS -->
    <div class="col-lg-3 mb-4">
        <div class="card border-success h-100">
            <div class="card-body">
                <h5 class="card-title text-success">Rapports corrigés</h5>
                <h2 class="fw-bold">{{ $rapportsCorrigesCount }}</h2>
                <a href="{{ route('responsable.rapports.index') }}"
                   class="btn btn-sm btn-outline-success">
                    Voir
                </a>
            </div>
        </div>
    </div>

    <!-- RAPPORTS À CORRIGER -->
    <div class="col-lg-3 mb-4">
        <div class="card border-warning h-100">
            <div class="card-body">
                <h5 class="card-title text-warning">À corriger</h5>
                <h2 class="fw-bold">{{ $rapportsNonCorrigesCount }}</h2>
                <a href="{{ route('responsable.rapports.index') }}"
                   class="btn btn-sm btn-outline-warning">
                    Corriger
                </a>
            </div>
        </div>
    </div>

    <!-- OFFRES (OPTIONNEL POUR ENCADREUR) -->
    <div class="col-lg-3 mb-4">
        <div class="card border-primary h-100">
            <div class="card-body">
                <h5 class="card-title text-primary">Offres publiées</h5>
                <h2 class="fw-bold">{{ $offresCount ?? 0 }}</h2>
                <button class="btn btn-sm btn-outline-primary" disabled>
                    Indisponible
                </button>
            </div>
        </div>
    </div>

</div>

<!-- RAPPORTS À CORRIGER -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Rapports à corriger</h5>
            </div>

            <div class="card-body">
                @if ($rapNonCorrigers->isEmpty())
                    <p class="text-muted mb-0">
                        Aucun rapport à corriger pour le moment.
                    </p>
                @else
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Stagiaire</th>
                                    <th>Semaine</th>
                                    <th>Rapport</th>
                                    <th>Date</th>
                                    <th>Statut</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($rapNonCorrigers as $rapport)
                                    <tr>
                                        <td>{{ $rapport->stagiaire->user->name }}</td>
                                        <td>Semaine {{ $rapport->semaine }}</td>
                                        <td>
                                            <a href="{{ asset('storage/' . $rapport->fichier) }}"
                                               target="_blank"
                                               class="btn btn-sm btn-outline-primary">
                                                Télécharger
                                            </a>
                                        </td>
                                        <td>{{ $rapport->created_at->format('d/m/Y') }}</td>
                                        <td>
                                            <span class="badge bg-warning text-dark">
                                                Soumis
                                            </span>
                                        </td>
                                        <td>
                                            <button class="btn btn-sm btn-success"
                                                data-bs-toggle="modal"
                                                data-bs-target="#corrigerRapport{{ $rapport->id }}">
                                                Corriger
                                            </button>
                                        </td>
                                    </tr>

                                    <!-- MODAL CORRECTION -->
                                    <div class="modal fade"
                                         id="corrigerRapport{{ $rapport->id }}"
                                         tabindex="-1"
                                         aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <form method="POST"
                                                action="{{ route('responsable.rapports.corriger', $rapport) }}">
                                                @csrf

                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">
                                                            Corriger – Semaine {{ $rapport->semaine }}
                                                        </h5>
                                                        <button type="button"
                                                            class="btn-close"
                                                            data-bs-dismiss="modal"></button>
                                                    </div>

                                                    <div class="modal-body">
                                                        <div class="mb-3">
                                                            <label class="form-label">
                                                                Commentaire
                                                            </label>
                                                            <textarea name="commentaire"
                                                                class="form-control"
                                                                rows="4"
                                                                required></textarea>
                                                        </div>
                                                    </div>

                                                    <div class="modal-footer">
                                                        <button type="button"
                                                            class="btn btn-secondary"
                                                            data-bs-dismiss="modal">
                                                            Fermer
                                                        </button>
                                                        <button type="submit"
                                                            class="btn btn-primary">
                                                            Enregistrer
                                                        </button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection
