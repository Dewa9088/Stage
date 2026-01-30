@extends('layouts.app')

@section('title', 'Tableau de bord')

@section('content')

{{-- ===== PROFIL ===== --}}
<div class="row">
    <div class="col-md-4">
        <div class="card text-center">
            <div class="card-body">
                <img src="{{ asset('assets/img/backgrounds/logo.jpg') }}"
                     class="rounded-circle mb-2"
                     width="100" height="100">

                <h5>{{ Auth::user()->name }}</h5>
                <p class="mb-1">{{ Auth::user()->email }}</p>

                <a href="#" class="btn btn-outline-primary btn-sm">
                    Modifier mon profil
                </a>
            </div>
        </div>
    </div>

{{-- ===== STATISTIQUES ===== --}}
    <div class="col-md-8">
        <div class="row">

            <div class="col-md-4">
                <div class="card text-center">
                    <div class="card-body">
                        <h3>{{ $stats['total'] }}</h3>
                        <p>Total rapports</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card text-center">
                    <div class="card-body text-info">
                        <h3>{{ $stats['soumis'] }}</h3>
                        <p>En correction</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card text-center">
                    <div class="card-body text-success">
                        <h3>{{ $stats['corrige'] }}</h3>
                        <p>Corrigés</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

{{-- ===== DERNIERS RAPPORTS ===== --}}
<div class="row mt-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <h5>Derniers rapports</h5>

                <a href="{{ route('stagiaire.stagiaire-user.index') }}"
                   class="btn btn-sm btn-primary">
                    Voir tous
                </a>
            </div>

            <div class="card-body">
                @if ($rapports->count())
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Semaine</th>
                                <th>Statut</th>
                                <th>Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        @foreach ($rapports as $rapport)
                            <tr>
                                <td>{{ $rapport->semaine }}</td>
                                <td>
                                    @if ($rapport->statut === 'soumis')
                                        <span class="badge bg-info">En correction</span>
                                    @else
                                        <span class="badge bg-success">Corrigé</span>
                                    @endif
                                </td>
                                <td>{{ $rapport->created_at->format('d/m/Y') }}</td>
                                <td>
                                    <button class="btn btn-sm btn-outline-info"
                                        data-bs-toggle="modal"
                                        data-bs-target="#rapportModal{{ $rapport->id }}">
                                        Voir
                                    </button>
                                </td>
                            </tr>

                            {{-- MODAL --}}
                            <div class="modal fade" id="rapportModal{{ $rapport->id }}">
                                <div class="modal-dialog modal-xl">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5>Rapport – {{ $rapport->semaine }}</h5>
                                            <button class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body" style="height:75vh">
                                            <iframe
                                                src="{{ asset('storage/'.$rapport->fichier_rapport) }}"
                                                width="100%" height="100%" style="border:none">
                                            </iframe>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        @endforeach
                        </tbody>
                    </table>
                @else
                    <div class="alert alert-info text-center">
                        Aucun rapport envoyé pour le moment
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection
