@extends('layouts.app')

@section('title', "Liste des types d'offres")

@section('content')
<div class="grow">

    {{-- Bouton création --}}
    <div class="d-flex justify-content-end mb-1">
        <button
            class="btn btn-outline-info btn-sm"
            type="button"
            data-bs-toggle="offcanvas"
            data-bs-target="#offcanvasCreate">
            <i class="bx bx-plus"></i> Créer un type d'offre
        </button>
    </div>

    {{-- Tableau --}}
    <div class="card">
        <div class="card-body">

            @if ($types->count())
                <table class="table table-striped align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>Type d'offre</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($types as $type)
                            <tr>
                                <td>{{ $type->nom }}</td>
                                <td class="text-end">
                                    <div class="dropdown">
                                        <button
                                            class="btn p-0 dropdown-toggle hide-arrow"
                                            data-bs-toggle="dropdown">
                                            <i class="bx bx-dots-vertical-rounded"></i>
                                        </button>

                                        <div class="dropdown-menu dropdown-menu-end">
                                            <button
                                                class="dropdown-item"
                                                data-bs-toggle="modal"
                                                data-bs-target="#editModal{{ $type->id }}">
                                                <i class="bx bx-edit-alt me-1"></i> Modifier
                                            </button>

                                            <form
                                                action="{{ route('admin.type.destroy', $type) }}"
                                                method="POST"
                                                onsubmit="return confirm('Voulez-vous supprimer ce type ?')">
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

                            {{-- MODAL UPDATE --}}
                            <div class="modal fade" id="editModal{{ $type->id }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Modifier un type d'offre</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>

                                        <div class="modal-body">
                                            @include('admin.types.update', ['type' => $type])
                                        </div>
                                    </div>
                                </div>
                            </div>

                        @endforeach
                    </tbody>
                </table>

                {{ $types->links() }}
            @else
                <div class="alert alert-info text-center">
                    Aucun type d'offre enregistré
                </div>
            @endif

        </div>
    </div>
</div>

{{-- OFFCANVAS CREATE --}}
<div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasCreate">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title">Ajouter un type d'offre</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>

    <div class="offcanvas-body">
        @include('admin.types.create')
    </div>
</div>
@endsection
