@extends('layouts.user')

@section('title', $offre->titre)

@section('content')

    @php use Illuminate\Support\Str; @endphp

    <div class="container py-4">

        <!-- ================= TITRE ================= -->
        <div class="text-center mb-5">
            <h5 class="badge bg-primary mb-2">CDTIC</h5>
            <h1 class="display-6">
                Détails de l’offre : {{ $offre->titre }}
            </h1>
        </div>

        <div class="row g-4">

            <!-- ================= DETAILS OFFRE ================= -->
            <div class="col-lg-8">

                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show text-center">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <div class="card shadow-sm mb-4">
                    <div class="card-body">

                        <h4 class="text-primary mb-3">
                            {{ $offre->titre }}
                        </h4>

                        <p class="text-muted">
                            {{ $offre->description }}
                        </p>

                        <hr>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <strong>Date de début :</strong><br>
                                {{ $offre->date_debut }}
                            </div>

                            <div class="col-md-6 mb-3">
                                <strong>Date de fin :</strong><br>
                                {{ $offre->date_fin }}
                            </div>

                            <div class="col-md-6 mb-3">
                                <strong>Places disponibles :</strong><br>
                                {{ $offre->nbre_places }}
                            </div>

                            <div class="col-md-6 mb-3">
                                <strong>Domaine :</strong><br>
                                {{ $offre->domaine?->nom ?? '—' }}
                            </div>

                            <div class="col-md-6 mb-3">
                                <strong>Type d’offre :</strong><br>
                                {{ $offre->typeOffre?->nom ?? '—' }}
                            </div>

                            <div class="col-md-6 mb-3">
                                <strong>Lieu :</strong><br>
                                {{ $offre->lieu ?? 'Non précisé' }}
                            </div>

                            <div class="col-md-6 mb-3">
                                <strong>Durée :</strong><br>
                                {{ $offre->duree ?? 'Non précisée' }}
                            </div>

                            <div class="col-md-6 mb-3">
                                <strong>Statut :</strong><br>
                                <span class="badge bg-success">
                                    {{ ucfirst($offre->status) }}
                                </span>
                            </div>

                            <div class="col-12 mb-3">
                                <strong>Niveaux requis :</strong><br>
                                @forelse ($offre->niveaux as $niveau)
                                    <span class="badge bg-info me-1">
                                        {{ $niveau->nom }}
                                    </span>
                                @empty
                                    <span class="text-muted">Aucun niveau spécifié</span>
                                @endforelse
                            </div>
                        </div>

                    </div>

                    <div class="card-footer text-end">

                        @if (
                            $offre->status === 'en cours' &&
                                $offre->is_active == 1 &&
                                $offre->nbre_places > 0 &&
                                (is_null($offre->date_limite) || now()->lte($offre->date_limite)))
                            <a href="{{ route('login') }}" class="btn btn-primary">
                                Postuler à cette offre
                            </a>
                        @else
                            <span class="badge bg-danger">
                                Offre fermée
                            </span>
                        @endif

                    </div>

                </div>


            </div>

            <!-- ================= SOUSCRIPTION ================= -->
            <div class="col-lg-4">
                <div class="card shadow-sm">
                    <div class="card-body text-center">
                        <h4>Souscription</h4>
                        <p class="text-muted">
                            Recevez les notifications des nouvelles opportunités
                        </p>
                        <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#subscribeModal">
                            Souscrire
                        </button>
                    </div>
                </div>
            </div>

        </div>
        <!-- ================= OFFRES SIMILAIRES ================= -->
        @if ($offresSimilaires->count())
            <div class="mt-5">
                <h4 class="mb-4 text-primary">
                    Autres offres dans le même domaine
                </h4>

                <div class="row g-4">
                    @foreach ($offresSimilaires as $item)
                        <div class="col-md-6 col-lg-4">
                            <div class="card h-100 shadow-sm">
                                <div class="card-body">
                                    <h6 class="card-title">
                                        {{ Str::limit($item->titre, 45) }}
                                    </h6>

                                    <p class="text-muted small">
                                        {{ Str::limit($item->description, 80) }}
                                    </p>

                                    <span class="badge bg-info">
                                        {{ $item->domaine?->nom }}
                                    </span>
                                </div>

                                <div class="card-footer bg-white text-center">
                                    <a href="{{ route('internaute.liste.show', $item->id) }}"
                                        class="btn btn-outline-primary btn-sm">
                                        Voir détails
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    <!-- ================= MODAL SOUSCRIPTION ================= -->
    <div class="modal fade" id="subscribeModal" tabindex="-1" aria-labelledby="subscribeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title" id="subscribeModalLabel">Souscription</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <form action="{{ route('subscribe.store') }}" method="POST">
                    @csrf

                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Adresse email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            Annuler
                        </button>
                        <button type="submit" class="btn btn-warning">
                            Souscrire
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>


@endsection
