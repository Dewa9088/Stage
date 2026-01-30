@extends('layouts.app')

@section('title', 'Liste des utilisateurs')

@section('content')

    <div class="grow">

        {{-- TABLE UTILISATEURS --}}
        <div class="">

            <button class="btn btn-primary btn-sm" data-bs-toggle="offcanvas" data-bs-target="#offcanvasEnd">
                <i class="bx bx-plus"></i> Ajouter un nouveau utilisateur
            </button>

            <div class="card-body ">

                @if ($users->count())

                    <table class="table table-striped ">
                        <thead class="table-dark">
                            <tr>
                                <th>Nom</th>
                                <th>Email</th>
                                <th>Rôles</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>

                            @foreach ($users as $user)
                                <tr>
                                    <td>{{ $user->name }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>
                                        @foreach ($user->roles as $role)
                                            <span class="badge bg-info">{{ $role->name }}</span>
                                        @endforeach
                                    </td>
                                    <td class="text-end">

                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-light" data-bs-toggle="dropdown">
                                                <i class="bx bx-dots-vertical-rounded"></i>
                                            </button>

                                            <div class="dropdown-menu dropdown-menu-end">

                                                <a class="dropdown-item" data-bs-toggle="modal"
                                                    data-bs-target="#editUser{{ $user->id }}">
                                                    <i class="bx bx-edit me-1"></i> Modifier
                                                </a>

                                                @if (auth()->id() !== $user->id)
                                                    <form action="{{ route('admin.user.destroy', $user) }}" method="POST"
                                                        onsubmit="return confirm('Supprimer cet utilisateur ?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button class="dropdown-item text-danger">
                                                            <i class="bx bx-trash me-1"></i> Supprimer
                                                        </button>
                                                    </form>
                                                @endif

                                            </div>
                                        </div>

                                    </td>
                                </tr>

                                {{-- MODAL EDIT --}}
                                <div class="modal fade" id="editUser{{ $user->id }}" tabindex="-1">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Modifier utilisateur</h5>
                                                <button class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                @include('admin.users.edit')
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach

                        </tbody>
                    </table>

                    <div class="mt-3 px-3">
                        {{ $users->links() }}
                    </div>
                @else
                    <p class="text-center text-muted py-4">Aucun utilisateur trouvé</p>
                @endif

            </div>
        </div>
    </div>

    {{-- OFFCANVAS CREATE --}}
    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasEnd">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title">Ajouter un utilisateur</h5>
            <button class="btn-close" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body">
            @include('admin.users.create')
        </div>
    </div>

@endsection
