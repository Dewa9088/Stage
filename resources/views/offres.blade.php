@extends('layouts.user')

@section('title', 'Offres disponibles')

@section('content')

    <div class="container my-5">
        <div class="row">

            {{-- ================== LISTE DES OFFRES ================== --}}
            <div class="col-lg-9">
                <h2 class="mb-4">Offres disponibles</h2>

                <div class="row">
                    @forelse ($offres as $offre)
                        <div class="col-md-6 mb-4">
                            <div class="card h-100 shadow-sm">
                                <div class="card-body">
                                    <h5 class="card-title text-dark">
                                        {{ $offre->title }}
                                    </h5>

                                    <p class="card-text">
                                        <strong>Domaine :</strong>
                                        {{ $offre->domaine->nom ?? 'Non défini' }}
                                    </p>

                                    <p class="card-text">
                                        {{ Str::limit($offre->description, 120) }}
                                    </p>
                                </div>

                                <div class="card-footer bg-white border-0">
                                    <a href="{{ route('internaute.liste.show', $offre->id) }}"
                                        class="btn btn-primary btn-sm">
                                        Plus de détails
                                    </a>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="alert alert-info text-center">
                                Aucune offre disponible pour le moment.
                            </div>
                        </div>
                    @endforelse
                </div>

                {{-- Pagination --}}
                <div class="d-flex justify-content-end mt-4">
                    {{ $offres->links() }}
                </div>
            </div>

            {{-- ================== FILTRES ================== --}}
            <div class="col-lg-3">
                <h4 class="mb-4 text-center">Filtrer par</h4>

                <div class="card shadow-sm">
                    <div class="card-body">

                        <form method="GET" action="{{ route('offres.filtre') }}">

                            {{-- Type d'offre --}}
                            <div class="mb-3">
                                <label class="form-label">Type d'offre</label>
                                <select name="type_offre_id" class="form-control" onchange="this.form.submit()">
                                    <option value="">-- Tous les types --</option>
                                    @foreach ($types_offres as $type)
                                        <option value="{{ $type->id }}"
                                            {{ request('type_offre_id') == $type->id ? 'selected' : '' }}>
                                            {{ $type->nom }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Domaine --}}
                            <div class="mb-3">
                                <label class="form-label">Domaine d'étude</label>
                                <select name="domaine_id" class="form-control" onchange="this.form.submit()">
                                    <option value="">-- Tous les domaines --</option>
                                    @foreach ($domaines as $domaine)
                                        <option value="{{ $domaine->id }}"
                                            {{ request('domaine_id') == $domaine->id ? 'selected' : '' }}>
                                            {{ $domaine->nom }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Niveau --}}
                            <div class="mb-3">
                                <label class="form-label">Niveau</label>
                                <select name="niveau_id" class="form-control" onchange="this.form.submit()">
                                    <option value="">-- Tous les niveaux --</option>
                                    @foreach ($niveaux as $niveau)
                                        <option value="{{ $niveau->id }}"
                                            {{ request('niveau_id') == $niveau->id ? 'selected' : '' }}>
                                            {{ $niveau->nom }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <a href="{{ route('offres.list') }}" class="btn btn-outline-secondary btn-sm w-100 mt-3">
                                Réinitialiser les filtres
                            </a>

                        </form>

                    </div>
                </div>


                {{-- Souscription --}}
                <div class="mt-5">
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
                        <button type="submit" class="btn btn-sm align-items-center btn-warning">
                            Souscrire
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
@endsection
