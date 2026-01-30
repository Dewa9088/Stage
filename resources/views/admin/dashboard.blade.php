@extends('layouts.app')

@section('content')
    <div class="">

        {{-- ================== STATISTIQUES ================== --}}
        <div class="row g-4 mb-4">

            {{-- Utilisateurs --}}
            <div class="col-sm-6 col-xl-3">
                <div class="card">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Utilisateurs</p>
                            <h4 class="text-primary">{{ $totalUsers }}</h4>
                            <small>Total enregistrés</small>
                        </div>
                        <div class="avatar bg-label-primary rounded">
                            <i class="bx bx-group bx-md"></i>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Candidats --}}
            <div class="col-sm-6 col-xl-3">
                <div class="card">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Candidats</p>
                            <h4 class="text-success">{{ $totalCandidats }}</h4>
                            <small>Ont postulé</small>
                        </div>
                        <div class="avatar bg-label-success rounded">
                            <i class="bx bx-user-check bx-md"></i>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Offres --}}
            <div class="col-sm-6 col-xl-3">
                <div class="card">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Offres de stage</p>
                            <h4 class="text-info">{{ $totalOffres }}</h4>
                            <small>Total publiées</small>
                        </div>
                        <div class="avatar bg-label-info rounded">
                            <i class="bx bx-briefcase bx-md"></i>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Candidatures --}}
            <div class="col-sm-6 col-xl-3">
                <div class="card">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Candidatures</p>
                            <h4 class="text-warning">{{ $totalCandidatures }}</h4>
                            <small>Total reçues</small>
                        </div>
                        <div class="avatar bg-label-warning rounded">
                            <i class="bx bx-file bx-md"></i>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- ================== TABLEAUX ================== --}}
        <div class="row mb-4">

            {{-- Répartition par rôle --}}
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-header fw-bold">
                        <i class="bx bx-pie-chart-alt me-1"></i>
                        Répartition des utilisateurs par rôle
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-bordered mb-0 text-center">
                            <thead class="table-dark">
                                <tr>
                                    <th>Rôle</th>
                                    <th>Nombre</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($usersByRole as $role)
                                    <tr>
                                        <td>{{ ucfirst($role->name) }}</td>
                                        <td>{{ $role->users_count }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Offres par année --}}
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-header fw-bold">
                        <i class="bx bx-calendar me-1"></i>
                        Offres de stage par année
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-striped mb-0 text-center">
                            <thead>
                                <tr>
                                    <th>Année</th>
                                    <th>Nombre d'offres</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($offresParAnnee as $offre)
                                    <tr>
                                        <td>{{ $offre->annee }}</td>
                                        <td>{{ $offre->total }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="2">Aucune donnée</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>

        {{-- ================== ACTIONS ADMIN ================== --}}
        <div class="row mb-2">
            <div class="col-md-12">
                <div class="card shadow-sm">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="mb-1">
                                <i class="bx bx-shield-quarter me-1"></i>
                                Tableau de bord Administrateur
                            </h5>
                            <small class="text-muted">
                                Gestion globale des utilisateurs, offres et candidatures
                            </small>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('admin.user.index') }}" class="btn btn-outline-primary btn-sm">
                                <i class="bx bx-group me-1"></i> Utilisateurs
                            </a>
                            <a href="{{ route('admin.candidature.index') }}" class="btn btn-outline-success btn-sm">
                                <i class="bx bx-file me-1"></i> Candidatures
                            </a>
                            <a href="{{ route('admin.offre.index') }}" class="btn btn-outline-info btn-sm">
                                <i class="bx bx-briefcase me-1"></i> Offres
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-4">

            <div class="col-sm-4">
                <div class="card text-center">
                    <div class="card-body">
                        <i class="bx bx-time bx-lg text-warning"></i>
                        <h4 class="mt-2">{{ $candidaturesEnAttente }}</h4>
                        <small>En attente</small>
                    </div>
                </div>
            </div>

            <div class="col-sm-4">
                <div class="card text-center">
                    <div class="card-body">
                        <i class="bx bx-check-circle bx-lg text-success"></i>
                        <h4 class="mt-2">{{ $candidaturesAcceptees }}</h4>
                        <small>Acceptées</small>
                    </div>
                </div>
            </div>

            <div class="col-sm-4">
                <div class="card text-center">
                    <div class="card-body">
                        <i class="bx bx-x-circle bx-lg text-danger"></i>
                        <h4 class="mt-2">{{ $candidaturesRejetees }}</h4>
                        <small>Rejetées</small>
                    </div>
                </div>
            </div>

        </div>
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="alert alert-info">
                    <i class="bx bx-calendar-check"></i>
                    Offres publiées ce mois :
                    <strong>{{ $offresCeMois }}</strong>
                </div>
            </div>

            <div class="col-md-6">
                <div class="alert alert-warning">
                    <i class="bx bx-file"></i>
                    Candidatures reçues ce mois :
                    <strong>{{ $candidaturesCeMois }}</strong>
                </div>
            </div>
        </div>

        <div class="row mb-4">

            {{-- Utilisateurs récents --}}
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-header fw-bold">
                        <i class="bx bx-user-plus me-1"></i> Derniers utilisateurs inscrits
                    </div>
                    <ul class="list-group list-group-flush">
                        @foreach ($recentUsers as $user)
                            <li class="list-group-item d-flex justify-content-between">
                                {{ $user->name }}
                                <small class="text-muted">{{ $user->created_at->diffForHumans() }}</small>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            {{-- Candidatures récentes --}}
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-header fw-bold">
                        <i class="bx bx-file me-1"></i> Dernières candidatures
                    </div>
                    <ul class="list-group list-group-flush">
                        @foreach ($recentCandidatures as $candidature)
                            <li class="list-group-item">
                                <strong>{{ $candidature->user->name }}</strong>
                                a postulé à
                                <em>{{ $candidature->offre->titre }}</em>
                                <br>
                                <small class="text-muted">
                                    {{ $candidature->created_at->diffForHumans() }}
                                </small>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

        </div>


    </div>
@endsection
