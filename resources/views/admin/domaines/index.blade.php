@extends('layouts.app')

@section('title', 'Liste des domaines')

@section('content')

<div class="grow">

    <!-- Header -->
    <div class="d-flex justify-content-end align-items-center mb-3">
        <button class="btn btn-outline-info btn-sm"
                type="button"
                data-bs-toggle="offcanvas"
                data-bs-target="#offcanvasEnd">
            <i class='bx bx-plus'></i> Créer un domaine
        </button>
    </div>

    <!-- Table -->
    <div class="card">
        <div class="card-body">

            @if ($domaines->count() > 0)
                <div class="text-nowrap">
                    <table class="table table-striped">
                        <thead class="table-dark">
                            <tr>
                                <th class="text-white">Nom du domaine</th>
                                <th class="text-white">Statut</th>
                                <th class="text-white text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($domaines as $domaine)
                                <tr>
                                    <td>{{ $domaine->nom }}</td>
                                    <td>
                                        <span class="badge {{ $domaine->statut === 'Active' ? 'bg-success' : 'bg-secondary' }}">
                                            {{ $domaine->statut }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <div class="dropdown">
                                            <button class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                                <i class="bx bx-dots-vertical-rounded"></i>
                                            </button>

                                            <div class="dropdown-menu">
                                                <!-- Modifier -->
                                                <a class="dropdown-item"
                                                   data-bs-toggle="modal"
                                                   data-bs-target="#editModal{{ $domaine->id }}">
                                                    <i class="bx bx-edit-alt me-1"></i> Modifier
                                                </a>

                                                <!-- Supprimer -->
                                                <form action="{{ route('admin.domaine.destroy', $domaine) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Voulez-vous vraiment supprimer ce domaine ?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="dropdown-item text-danger">
                                                        <i class="bx bx-trash me-1"></i> Supprimer
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </td>
                                </tr>

                                <!-- Modal Update -->
                                <div class="modal fade" id="editModal{{ $domaine->id }}" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Modifier le domaine</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                @include('admin.domaines.update')
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="alert alert-info text-center">
                    Aucun domaine enregistré
                </div>
            @endif

        </div>
    </div>

    <!-- Offcanvas Create -->
    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasEnd">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title">Ajouter un nouveau domaine</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
        </div>

        <div class="offcanvas-body">
            @include('admin.domaines.create')
        </div>
    </div>

</div>

@endsection
