@extends('layouts.app')
@section('title', 'Liste des Permissions')
@section('content')
    <!-- Content -->

    <div class="grow">
        <a href="" data-bs-toggle="offcanvas" data-bs-target="#offcanvasEnd" aria-controls="offcanvasEnd"
            class="btn btn-primary btn-sm mt-2 "><i class="bx bx-plus"></i> Ajouter une permission
        </a>

        <!-- Bootstrap Table with Header - Dark -->
        <div class="card mt-2">
            @if ($permissions->count() > 0)
                <div class="text-nowrap">
                    <table class="table table-responsive">
                        <thead class="table-dark">
                            <tr>
                                <th class="text-white">Nom permissin</th>
                                <th class="text-white">Assigned</th>
                                <th class="text-white">Date de creation</th>
                                <th class="text-white">Description</th>
                                <th class="text-white">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="table-border-bottom-0">
                            @foreach ($permissions as $permission)
                                <tr>
                                    <td><i class="fab fa-angular fa-lg text-danger me-3"></i>
                                        <strong>{{ $permission->name }}</strong></td>
                                    <td>{{ $permission->description }}</td>
                                    <td>{{ $permission->created_at }}</td>
                                    <td>{{ $permission->description }}</td>
                                    <td>
                                        <div class="dropdown">
                                            <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                                data-bs-toggle="dropdown">
                                                <i class="bx bx-dots-vertical-rounded"></i>
                                            </button>
                                            <div class="dropdown-menu">
                                                <a class="dropdown-item" data-bs-target="#basicModal{{ $permission->id }}"
                                                    data-bs-toggle="modal" href="#"><i
                                                        class="bx bx-edit-alt me-1"></i> Modifier</a>
                                                <form action="{{ route('admin.permission.destroy', $permission->id) }}"
                                                    method="post">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-dange btn-smr"><i
                                                            class="bx bx-trash me-1"></i>Supprimer</button>
                                                </form>
                                            </div>
                                        </div>
                                    </td>

                                </tr>

                                <!-- Default Modal -->
                                <div class="col-lg-4 col-md-6">
                                    <!-- Modal -->
                                    <div class="modal fade" id="basicModal{{ $permission->id }}" tabindex="-1"
                                        aria-hidden="true">
                                        <div class="modal-dialog" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="exampleModalLabel1"> Modifier une permission
                                                    </h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    @include('admin.permissions.update')
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="alert alert-info text-center" role="alert">Auccun permission enregistre</div>
            @endif
            <nav aria-label="Page navigation mt-5">
                <ul class="pagination mt-3 justify-content-end">
                    <li class="page-item next">
                        {{ $permissions->Links() }}
                    </li>
                </ul>
            </nav>
        </div>
        <!--/ Bootstrap Table with Header Dark -->
    </div>

    <!-- End Offcanvas -->
    <div class="col-lg-3 col-md-6">
        <div class="mt-3">
            <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasEnd" aria-labelledby="offcanvasEndLabel">
                <div class="offcanvas-header">
                    <h5 id="offcanvasEndLabel" class="offcanvas-title text-center">Ajouter un nouveau Permission</h5>

                    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"
                        aria-label="Close"></button>
                </div>
                <div class="offcanvas-body my-auto mx-0">
                    @include('admin.permissions.create')
                </div>
            </div>
        </div>
    </div>

@endsection
