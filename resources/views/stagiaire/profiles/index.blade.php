@extends('layouts.stagiaire')

@section('title', 'Mon Profile')

@section('content')

    <h2 class="mt-2 ">@yield('title')</h2>

    <div class="grow">
        <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Paramètre de /</span> @yield('title')</h4>

        <div class="row">
            <div class="col-md-12">
                <div class="card mb-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-header">Profile Details</h5>
                        <a href="#" class="btn btn-sm btn-primary" data-bs-target="#basicModal{{ $profile->id }}"
                            data-bs-toggle="modal"><i class="bx bx-edit-alt me-1"></i> Modifier les informations du
                            profile</a>
                    </div>
                    <!-- Modal Update information -->
                    <div class="modal fade" id="basicModal{{ $profile->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title text-warning" id="exampleModalLabel1"> Mettre à jour mes
                                        informations personnel</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <form action="{{ route('stagiaire.profil.update', $profile) }}" method="POST"
                                        enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="user_id" value="{{ $profile->user_id }}" />
                                        <div class="row">
                                            <div class="mb-3 col-md-6">
                                                <label for="firstName" class="form-label">Nom</label>
                                                <input type="text" value="{{ $profile->user->name }}"
                                                    class="form-control" autofocus disabled>
                                            </div>

                                            <div class="mb-3 col-md-6">
                                                <label for="matricule" class="form-label">Matricule</label>
                                                <input class="form-control" type="text" name="matricule" id="matricule"
                                                    value="{{ $profile->matricule }}" />
                                            </div>

                                            <div class="mb-3 col-md-6">
                                                <label for="date_naissance" class="form-label">Date de naissance</label>
                                                <input type="date" class="form-control" id="date_naissance"
                                                    name="date_naissance" value="{{ $profile->date_naissance }}" />
                                            </div>

                                            <div class="mb-3 col-md-6">
                                                <label for="lieu_naissance" class="form-label">Lieu de naissance</label>
                                                <input type="text" class="form-control" id="lieu_naissance"
                                                    name="lieu_naissance" value="{{ $profile->lieu_naissance }}" />
                                            </div>

                                            <div class="mb-3 col-md-6">
                                                <label class="form-label" for="telephone">Numero telephone</label>
                                                <div class="input-group input-group-merge">
                                                    <span class="input-group-text">CMR (+237)</span>
                                                    <input type="text" id="telephone" name="telephone"
                                                        class="form-control" value="{{ $profile->telephone }}" />
                                                </div>
                                            </div>

                                            <div class="mb-3 col-md-6">
                                                <label for="adresse" class="form-label">Addresse</label>
                                                <input type="text" class="form-control" id="adresse" name="adresse"
                                                    value="{{ $profile->adresse }}" />
                                            </div>
                                            <div class="mb-3 col-md-6">
                                                <label for="ville" class="form-label">Ville</label>
                                                <div class="input-group input-group-merge">
                                                    <input class="form-control" type="text" id="ville" name="ville"
                                                        value="{{ $profile->ville }}" />
                                                </div>
                                            </div>

                                            <div class="mb-3 col-md-6">
                                                <label for="genre" class="form-label">Genre</label>
                                                <input type="text" class="form-control" id="genre" name="genre"
                                                    value="{{ $profile->genre }}" />
                                            </div>
                                            <div class="mb-3 col-md-12">
                                                <label for="photo" class="form-label">Votre image</label>
                                                <input class="form-control" type="file" id="photo"
                                                    name="photo" />
                                            </div>
                                        </div>
                                        <div class="mt-2">
                                            <button type="submit" class="btn btn-primary me-2">Save changes</button>
                                            <button type="reset" class="btn btn-outline-secondary">Cancel</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Account -->
                    <div class="card-body">
                        <div class="d-flex align-items-start align-items-sm-center gap-4">
                            <img src="{{ $profile->photo ? asset('storage/' . $profile->photo) : asset('assets/img/backgrounds/logo.jpg') }}"
                                alt="user-avatar" class="d-block rounded" height="100" width="100"
                                id="uploadedAvatar" />
                            <div class="button-wrapper">
                                <form action="{{ route('stagiaire.profil.update', $profile) }}" method="POST"
                                    enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')
                                    <input type="file" name="photo" id="upload" class="account-file-input"
                                        hidden accept="image/png, image/jpeg" />
                                    <label for="upload" class="btn btn-primary me-2 mb-4" tabindex="0">
                                        <span class="d-none d-sm-block">Upload new photo</span>
                                        <i class="bx bx-upload d-block d-sm-none"></i>
                                    </label>
                                    <button type="button" class="btn btn-outline-secondary account-image-reset mb-4"
                                        onclick="resetImage()">
                                        <i class="bx bx-reset d-block d-sm-none"></i>
                                        <span class="d-none d-sm-block">Reset</span>
                                    </button>
                                    <p class="text-muted mb-0">Type de fichier JPG, GIF ou PNG. Taille maximum 2000K</p>
                                </form>
                            </div>
                        </div>
                        <span class="p-4  m-5">{{ $profile->user->name }}</span>
                    </div>
                    <hr class="my-0" />
                    <div class="card-body mt-4">
                        <table class="table table-border-bottom-0">
                            <tbody class="mt-5 p-3">
                                <tr>
                                    <th><strong>Nom</strong></th>
                                    <td class="text-end"><strong>{{ Auth::user()->name }}</strong></td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <th><strong>Email</strong></th>
                                    <td class="text-end">{{ Auth::user()->email }}</td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <th><strong>Matricule</strong></th>
                                    <td class="text-end">{{ $profile->matricule }}</td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <th><strong>Téléphone</strong></th>
                                    <td class="text-end">{{ $profile->telephone }}</td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <th><strong>Date de naissence</strong></th>
                                    <td class="text-end">{{ $profile->date_naissance }}</td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <th><strong>Lieu de naissence</strong></th>
                                    <td class="text-end">{{ $profile->lieu_naissance }}</td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <th><strong>Adresse</strong></th>
                                    <td class="text-end">{{ $profile->adresse }}</td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <th><strong>Genre</strong></th>
                                    <td class="text-end">{{ $profile->genre }}</td>
                                    <td></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <!-- /Account -->
                </div>

                <div class="card">
                    <h5 class="card-header">Supprimer mon compte</h5>
                    <div class="card-body">
                        <div class="col-12 mb-0">
                            <div class="alert alert-warning">
                                <h6 class="alert-heading fw-bold mb-1">Êtes-vous sûr de vouloir supprimer votre compte ?
                                </h6>
                                <p class="mb-0">Une fois votre compte supprimé, il n'y a pas de retour en arrière. Soyez
                                    certain.</p>
                            </div>
                        </div>
                        <form id="formAccountDeactivation" action="{{ route('admin.account.deactivate') }}"
                            method="POST"
                            onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer votre compte ?');">
                            @csrf
                            @method('DELETE')
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="checkbox" name="accountActivation"
                                    id="accountActivation" required>
                                <label class="form-check-label" for="accountActivation">Je confirme la désactivation de
                                    mon compte</label>
                            </div>
                            <button type="submit" class="btn btn-danger deactivate-account">Désactiver le Compte</button>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <!-- / Content -->
@endsection
