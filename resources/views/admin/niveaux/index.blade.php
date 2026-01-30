@extends('layouts.app')

@section('title', 'Liste des niveaux')

@section('content')
    <div class="grow">

        <!-- Header -->
        <div class="d-flex justify-content-end align-items-center mb-1">

            <button class="btn btn-outline-info btn-sm" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasEnd">
                <i class='bx bx-plus'></i>Ajouter un niveau
            </button>
        </div>

        <!-- Messages -->
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <!-- Table -->
        <div class="card">
            <div class="table-responsive text-nowrap">
                <table class="table">
                    <thead class="table-dark">
                        <tr>
                            <th>Nom</th>
                            <th width="120">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($niveaux as $niveau)
                            <tr>
                                <td><strong>{{ $niveau->nom }}</strong></td>
                                <td>
                                    <div class="dropdown">
                                        <button class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                            <i class="bx bx-dots-vertical-rounded"></i>
                                        </button>

                                        <div class="dropdown-menu">
                                            <!-- Modifier -->
                                            <a class="dropdown-item" href="javascript:void(0)" data-bs-toggle="modal"
                                                data-bs-target="#editModal{{ $niveau->id }}">
                                                <i class="bx bx-edit-alt me-1"></i> Modifier
                                            </a>

                                            <!-- Supprimer -->
                                            <form action="{{ route('admin.niveau.destroy', $niveau->id) }}" method="POST"
                                                onsubmit="return confirm('Voulez-vous supprimer ce niveau ?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="dropdown-item text-danger">
                                                    <i class="bx bx-trash me-1"></i> Supprimer
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </td>
                            </tr>

                            <!-- Modal Edit -->
                            <div class="modal fade" id="editModal{{ $niveau->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Modifier le niveau</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            @include('admin.niveaux.edit')
                                        </div>
                                    </div>
                                </div>
                            </div>

                        @empty
                            <tr>
                                <td colspan="2" class="text-center">
                                    <div class="alert alert-info mb-0">
                                        Aucun niveau enregistré
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination -->
        <div class="mt-3">
            {{ $niveaux->links() }}
        </div>
    </div>

    <!-- Offcanvas Create -->
    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasEnd">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title">Ajouter un niveau d’étude</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body">
            @include('admin.niveaux.create')
        </div>
    </div>
@endsection
