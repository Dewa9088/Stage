@extends('layouts.app')

@section('title', 'Liste des encadreurs')

@section('content')

    <!-- Bootstrap Dark Table -->
    <div class="d-flex justify-content-between align-items-center">
        <button
            class="btn btn-primary btn-sm"
            type="button"
            data-bs-toggle="offcanvas"
            data-bs-target="#offcanvasEnd"
            aria-controls="offcanvasEnd"
        >
        <i class='bx bx-plus'></i> Ajouter un encadreur
        </button>
    </div>

    <div class="card mt-2">
            @if ($encadreurs->count() > 0)
                <div class=" text-nowrap">

                    <table class="table table-striped">
                        <thead class="table-dark">
                            <th class="text-white">Nom et prenom de l'encadreur</th>
                            <th class="text-white">Email</th>
                            <th class="text-white">Specialite</th>
                            <th class="text-white">Telephone</th>
                            <th class="d-flex justify-content-between text-white align-items-end">Actions</th>
                        </thead>
                        <tbody>
                            @foreach ($encadreurs as $encadreur)
                                <tr>
                                    <td class="mt-2 m-3">
                                        @if ($encadreur->photo)
                                            <img src="/storage/{{ $encadreur->photo }}" class="rounded-circle" width="50" height="50" height="50" alt="">
                                        @endif
                                        {{ $encadreur->titre }}  {{ $encadreur->user->name }}
                                    </td>
                                    <td>{{ $encadreur->user->email }}</td>
                                    <td>{{ $encadreur->specialite }}</td>
                                    <td>{{ $encadreur->telephone }}</td>
                                    <td>
                                        <div class="dropdown">
                                            <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                            <i class="bx bx-dots-vertical-rounded"></i>
                                            </button>
                                            <div class="dropdown-menu">
                                                <a class="dropdown-item" data-bs-target="#basicModal{{ $encadreur->id}}" data-bs-toggle="modal"
                                                href="#"

                                                    ><i class="bx bx-edit-alt me-1"></i> Modifier</a
                                                >
                                                <form action="{{route('admin.encadreur.destroy', $encadreur)}}" method="post">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-dange btn-smr"><i class="bx bx-trash me-1"></i>Supprimer</button>
                                                </form>
                                            </div>
                                        </div>
                                    </td>
                                </tr>

                                <!-- Default Modal -->
                                    <div class="col-lg-4 col-md-6">
                                        <!-- Modal -->
                                        <div class="modal fade" id="basicModal{{ $encadreur->id}}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog" role="document">
                                            <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="exampleModalLabel1"> Modifier un encadreur d'offre</h5>
                                                <button
                                                type="button"
                                                class="btn-close"
                                                data-bs-dismiss="modal"
                                                aria-label="Close"
                                                ></button>
                                            </div>
                                            <div class="modal-body">
                                                @include('admin.encadreurs.update')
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
                <div class="alert alert-info text-center" role="alert">Auccun encadreur enregistre</div>
            @endif
    </div>
        <!--/ Bootstrap Dark Table -->


<!-- End Offcanvas -->
<div class="col-lg-3 col-md-6">

      <div
        class="offcanvas offcanvas-end"
        tabindex="-1"
        id="offcanvasEnd"
        aria-labelledby="offcanvasEndLabel"
      >
        <div class="offcanvas-header">
          <h5 id="offcanvasEndLabel" class="offcanvas-title">Ajouter un nouveau domaine</h5>
          <button
            type="button"
            class="btn-close text-reset"
            data-bs-dismiss="offcanvas"
            aria-label="Close"
          ></button>
        </div>

        <div id="addEmployeeModal" class="offcanvas-body my-auto mx-0">
             <div class="card-body">
                @include('admin.encadreurs.create')
            </div>
        </div>
      </div>
    </div>
</div>


@endsection
