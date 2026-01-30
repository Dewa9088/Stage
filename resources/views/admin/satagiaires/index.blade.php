@extends('layouts.app')

@section('title', 'Liste des stagiaires')

@section('content')

    {{-- Bouton ajouter --}}
    <div class="d-flex justify-content-end mb-2">
        <a class="btn btn-primary btn-sm" data-bs-toggle="offcanvas" data-bs-target="#offcanvasEnd">
            <i class="bx bx-plus"></i> Créer un stagiaire
        </a>
    </div>

    <div class="card">
        @if ($satagiaires->count())
            <div class="table">
                <table class="table table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>Stagiaire</th>
                            <th>Niveau</th>
                            <th>Spécialité</th>
                            <th>Statut</th>
                            <th class="text-center">Encadreur(s)</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($satagiaires as $stagiaire)
                            <tr>
                                {{-- STAGIAIRE --}}
                                <td>
                                    {{ $stagiaire->user->name }}
                                    {{ $stagiaire->user->profile->prenom ?? '' }}
                                </td>

                                <td>{{ $stagiaire->niveau_etude }}</td>
                                <td>{{ $stagiaire->specialite }}</td>
                                <td>
                                    <span class="badge bg-label-secondary">
                                        {{ ucfirst($stagiaire->statut_stage) }}
                                    </span>
                                </td>

                                {{-- ENCADREURS --}}
                                <td class="text-center">
                                    @forelse ($stagiaire->encadreurs as $encadreur)
                                        <span class="badge bg-info mb-1">
                                            {{ $encadreur->user->name }}
                                        </span>
                                    @empty
                                        <span class="text-muted">Aucun</span>
                                    @endforelse
                                </td>

                                {{-- ACTIONS --}}
                                <td class="text-center">
                                    <div class="dropdown">
                                        <button class="btn p-0" data-bs-toggle="dropdown">
                                            <i class="bx bx-dots-vertical-rounded"></i>
                                        </button>

                                        <div class="dropdown-menu dropdown-menu-end text-center">
                                            <a href="{{ route('admin.stagiaire.show', $stagiaire) }}"
                                                class="btn btn-sm btn-primary mb-1">
                                                <i class="bx bx-show"></i>
                                            </a>

                                            <button class="btn btn-sm btn-secondary mb-1" data-bs-toggle="modal"
                                                data-bs-target="#editModal{{ $stagiaire->id }}">
                                                <i class="bx bx-edit"></i>
                                            </button>

                                            <form action="{{ route('admin.stagiaire.destroy', $stagiaire) }}"
                                                method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-danger"
                                                    onclick="return confirm('Supprimer ce stagiaire ?')">
                                                    <i class="bx bx-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </td>
                            </tr>

                            <div class="card">
                                {{-- MODAL UPDATE --}}
                                <div class="modal fade" id="editModal{{ $stagiaire->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-lg modal-dialog-centered">
                                        <div class="modal-content">

                                            <div class="modal-header">
                                                <h5 class="modal-title">
                                                    <i class="bx bx-edit"></i> Modifier le stagiaire
                                                </h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>

                                            <div class="modal-body">
                                                {{-- CARD WRAPPER --}}
                                                <div class=" shadow-sm">
                                                    <div class="card-body">
                                                        @include('admin.satagiaires.update', [
                                                            'stagiaire' => $stagiaire,
                                                            'encadreurs' => $encadreurs,
                                                        ])
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{ $satagiaires->links() }}
        @else
            <div class="alert alert-info text-center">
                Aucun stagiaire enregistré
            </div>
        @endif
    </div>

    {{-- OFFCANVAS CREATE --}}
    <div class="offcanvas offcanvas-end" id="offcanvasEnd">
        <div class="offcanvas-header">
            <h5>Ajouter un stagiaire</h5>
            <button class="btn-close" data-bs-dismiss="offcanvas"></button>
        </div>

        <div class="offcanvas-body">
            @include('admin.satagiaires.create')
        </div>
    </div>

@endsection
