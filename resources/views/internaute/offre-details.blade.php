@extends('layouts.app')

@section('title', 'Détails de l’offre')

@section('content')
    <div class="container my-5">

        <div class="card shadow-sm">
            <div class="card-body">

                {{-- Titre --}}
                <h3 class="mb-3 text-primary">
                    {{ $offre->titre }}
                </h3>

                {{--  Référence --}}
                <p class="text-muted">
                    <strong>Référence :</strong> {{ $offre->reference }}
                </p>

                <hr>

                {{-- Informations principales --}}
                <div class="row mb-3">
                    <div class="col-md-6">
                        <p><strong>Domaine :</strong> {{ $offre->domaine->libelle ?? '—' }}</p>
                        <p><strong>Type d’offre :</strong> {{ $offre->typeOffre->libelle ?? '—' }}</p>
                        <p><strong>Lieu :</strong> {{ $offre->lieu }}</p>
                        <p><strong>Durée :</strong> {{ $offre->duree }}</p>
                    </div>

                    <div class="col-md-6">
                        <p><strong>Date début :</strong> {{ $offre->date_debut }}</p>
                        <p><strong>Date fin :</strong> {{ $offre->date_fin }}</p>
                        <p><strong>Date limite :</strong> {{ $offre->date_limite }}</p>
                        <p><strong>Nombre de places :</strong> {{ $offre->nbre_places }}</p>
                    </div>
                </div>

                {{-- Niveaux --}}
                <div class="mb-3">
                    <strong>Niveaux requis :</strong><br>
                    @forelse ($offre->niveaux as $niveau)
                        <span class="badge bg-info me-1">{{ $niveau->libelle }}</span>
                    @empty
                        <span class="text-muted">Aucun niveau spécifié</span>
                    @endforelse
                </div>

                {{-- Rémunération --}}
                <p>
                    <strong>Rémunération :</strong>
                    {{ $offre->remuneration ? $offre->remuneration . ' FCFA' : 'Non rémunéré' }}
                </p>

                {{-- Type de stage --}}
                <p>
                    <strong>Type de stage :</strong> {{ ucfirst($offre->type_stage) }}
                </p>

                {{-- Description --}}
                <div class="mt-4">
                    <h5>Description</h5>
                    <p class="text-justify">
                        {{ $offre->description }}
                    </p>
                </div>

                <hr>

                {{-- Informations supplémentaires --}}
                <p>
                    <strong>Publié par :</strong> {{ $offre->user->name ?? '—' }}
                </p>

                <p>
                    <strong>Statut :</strong>
                    <span class="badge {{ $offre->is_active ? 'bg-success' : 'bg-danger' }}">
                        {{ $offre->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </p>

                {{-- Boutons --}}
                <div class="mt-4 d-flex gap-2">
                    <a href="{{ route('internaute.home-user.index') }}" class="btn btn-secondary">
                        ⬅ Retour
                    </a>

                    <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#postulerModal">
                        📄 Postuler
                    </a>
                </div>
            </div>
        </div>

    </div>

    <!-- MODAL POSTULER -->
    <div class="modal fade" id="postulerModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content shadow">

                <!-- Header -->
                <div class="modal-header bg-light">
                    <h5 class="modal-title fw-semibold">
                        📄 Postuler à l’offre
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <!-- Formulaire -->
                <form method="POST" action="{{ route('internaute.candidature.store') }}">
                    @csrf

                    <div class="modal-body">

                        <!-- ID Offre -->
                        <input type="hidden" name="offre_id" value="{{ $offre->id }}">

                        <!-- Message d'information -->
                        <div class="alert alert-info small">
                            Veuillez remplir soigneusement les informations ci-dessous.
                            Elles permettront à l’encadreur d’évaluer votre disponibilité
                            et votre motivation pour ce stage.
                        </div>

                        <!-- Disponibilité -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Disponibilité</label><br>
                            <small class="text-muted">
                                Indiquez à partir de quand vous êtes disponible pour débuter le stage.
                            </small>
                            <input type="text" class="form-control" name="disponibilite"
                                placeholder="Ex : immédiate, dans 1 mois">
                        </div>

                        <!-- Durée du stage -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Durée du stage <span class="text-muted">(en mois)</span>
                            </label><br>
                            <small class="text-muted">
                                Précisez la durée approximative souhaitée pour votre stage.
                            </small>
                            <input type="number" class="form-control" name="duree_stage" min="1"
                                placeholder="Ex : 3">
                        </div>

                        <!-- Date de début -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Date de début souhaitée
                            </label><br>
                            <small class="text-muted">
                                Cette date peut être ajustée en fonction des besoins de l’entreprise.
                            </small>
                            <input type="date" class="form-control" name="date_debut_souhaitee">

                        </div>

                        <!-- Motivation -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Description / Motivation
                            </label><br>
                            <small class="text-muted">
                                Décrivez vos motivations, objectifs ou toute information utile
                                pour appuyer votre candidature.
                            </small>
                            <textarea class="form-control" name="description" rows="4"
                                placeholder="Expliquez brièvement votre motivation pour ce stage"></textarea>
                        </div>

                    </div>

                    <!-- Footer -->
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                            Annuler
                        </button>

                        <button type="submit" class="btn btn-success">
                            ✅ Envoyer la candidature
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>


@endsection
