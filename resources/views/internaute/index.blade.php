@extends('layouts.app')

@section('title', 'Informations personnelles')

@section('content')
    <div class="row">
        <div class="col-md-12">

            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5>Informations personnelles</h5>
                    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editProfile">
                        <i class="bx bx-edit"></i> Modifier
                    </button>
                </div>

                {{-- AFFICHAGE --}}
                <div class="card-body">
                    <table class="table table-bordered">
                        <tr>
                            <th>Matricule</th>
                            <td>{{ $profile->matricule }}</td>
                        </tr>
                        <tr>
                            <th>Nom</th>
                            <td>{{ $profile->nom }}</td>
                        </tr>
                        <tr>
                            <th>Prénom</th>
                            <td>{{ $profile->prenom }}</td>
                        </tr>
                        <tr>
                            <th>Genre</th>
                            <td>{{ $profile->genre }}</td>
                        </tr>
                        <tr>
                            <th>Date de naissance</th>
                            <td>{{ $profile->date_naissance }}</td>
                        </tr>
                        <tr>
                            <th>Lieu de naissance</th>
                            <td>{{ $profile->lieu_naissance }}</td>
                        </tr>
                        <tr>
                            <th>Nationalité</th>
                            <td>{{ $profile->nationalite }}</td>
                        </tr>
                    </table>
                </div>

            </div>
            {{-- MODAL --}}
            <div class="modal fade" id="editProfile">
                <div class="modal-dialog modal-lg">
                    <form method="POST" action="{{ route('internaute.profile.identite.update', $profile) }}"
                        enctype="multipart/form-data">

                        @csrf
                        @method('PUT')

                        <div class="modal-content">
                            <div class="modal-header">
                                <h5>Modifier les informations personnelles</h5>
                                <button class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <input type="hidden" name="user_id" value="{{ Auth()->user()->id }}">
                            <div class="modal-body row g-3">
                                <div class="col-md-6">
                                    <label>Matricule</label>
                                    <input class="form-control" name="matricule" value="{{ $profile->matricule }}">
                                </div>

                                <div class="col-md-6">
                                    <label>Prénom</label>
                                    <input class="form-control" name="prenom" value="{{ $profile->prenom }}">
                                </div>

                                <div class="col-md-6">
                                    <label>Genre</label>
                                    <select class="form-select" name="genre">
                                        <option value="">-- Choisir --</option>
                                        <option value="Homme" @selected($profile->genre == 'Homme')>Homme</option>
                                        <option value="Femme" @selected($profile->genre == 'Femme')>Femme</option>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label>Date de naissance</label>
                                    <input type="date" class="form-control" name="date_naissance"
                                        value="{{ $profile->date_naissance }}">
                                </div>

                                <div class="col-md-6">
                                    <label>Lieu de naissance</label>
                                    <input class="form-control" name="lieu_naissance"
                                        value="{{ $profile->lieu_naissance }}">
                                </div>

                                <div class="col-md-6">
                                    <label>Nationalité</label>
                                    <input class="form-control" name="nationalite" value="{{ $profile->nationalite }}">
                                </div>

                                <div class="col-md-6">
                                    <label>Niveau d'etude</label>
                                    <input class="form-control" name="niveau_etude" value="{{ $profile->niveau_etude }}">
                                </div>

                                <div class="col-md-6">
                                    <label>Etablissement</label>
                                    <input class="form-control" name="etablissement" value="{{ $profile->etablissement }}">
                                </div>

                                <div class="col-md-6">
                                    <label>Filiere</label>
                                    <input class="form-control" name="filiere" value="{{ $profile->filiere }}">
                                </div>
                                <div class="col-md-6">
                                    <label>Etat_civil</label>
                                    <input class="form-control" name="etat_civil" value="{{ $profile->etat_civil }}">
                                </div>

                                <div class="col-md-12">
                                    <label>Photo</label>
                                    <input type="file" class="form-control" name="photo">
                                </div>
                            </div>

                            <div class="modal-footer">
                                <button type="submit" class="btn btn-sm btn-success">Enregistrer</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
@endsection
