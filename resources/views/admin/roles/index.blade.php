@extends('layouts.app')

@section('title', 'Gestion des rôles')

@section('content')

<div class="grow">

    <p class="mb-4">
        Les rôles définissent les accès aux fonctionnalités de l’application.
    </p>

    <!-- ROLES CARDS -->
    <div class="row g-3">

        @forelse ($roles as $role)
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body">

                        <h5 class="mb-1 text-capitalize">{{ $role->name }}</h5>

                        <small class="text-muted">
                            {{ $role->permissions->count() }} permissions
                        </small>

                        <div class="mt-3 d-flex gap-2">
                            <button class="btn btn-sm btn-primary"
                                    data-bs-toggle="modal"
                                    data-bs-target="#editRole{{ $role->id }}">
                                <i class="bx bx-edit"></i>
                            </button>

                            <form action="{{ route('admin.role.destroy', $role) }}"
                                  method="POST"
                                  onsubmit="return confirm('Supprimer ce rôle ?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">
                                    <i class="bx bx-trash"></i>
                                </button>
                            </form>
                        </div>

                    </div>
                </div>
            </div>

            <!-- EDIT ROLE MODAL -->
            <div class="modal fade" id="editRole{{ $role->id }}" tabindex="-1">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                    <form class="modal-content"
                          method="POST"
                          action="{{ route('admin.role.update', $role) }}">
                        @csrf
                        @method('PUT')

                        <div class="modal-header">
                            <h5 class="modal-title">Modifier le rôle</h5>
                            <button class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body">

                            <div class="mb-3">
                                <label class="form-label">Nom du rôle</label>
                                <input type="text"
                                       name="name"
                                       class="form-control"
                                       value="{{ $role->name }}"
                                       required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Permissions</label>
                                @include('admin.roles.select', [
                                    'name' => 'permissions',
                                    'value' => $role->permissions->pluck('id'),
                                ])
                            </div>

                        </div>

                        <div class="modal-footer">
                            <button class="btn btn-primary">Enregistrer</button>
                        </div>

                    </form>
                </div>
            </div>

        @empty
            <div class="col-12">
                <div class="alert alert-info text-center">
                    Aucun rôle enregistré
                </div>
            </div>
        @endforelse

        <!-- ADD ROLE CARD -->
        <div class="col-md-4">
            <div class="card h-100 d-flex align-items-center justify-content-center">
                <button class="btn btn-primary"
                        data-bs-toggle="modal"
                        data-bs-target="#addRoleModal">
                    <i class="bx bx-plus"></i> Nouveau rôle
                </button>
            </div>
        </div>

    </div>

    <!-- ADD ROLE MODAL -->
    <div class="modal fade" id="addRoleModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <form class="modal-content"
                  method="POST"
                  action="{{ route('admin.role.store') }}">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title">Ajouter un rôle</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label">Nom du rôle</label>
                        <input type="text"
                               name="name"
                               class="form-control"
                               required>
                    </div>
                    <input type="hidden" value="web" name="guard_name">

                    <div class="mb-3">
                        <label class="form-label">Permissions</label>
                        @include('admin.roles.select', [
                            'name' => 'permissions',
                            'value' => [],
                        ])
                    </div>

                </div>

                <div class="modal-footer">
                    <button class="btn btn-primary">Créer</button>
                </div>

            </form>
        </div>
    </div>

</div>

@endsection
