@extends('layouts.app')

@section('title','Contacts')

@section('content')

<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Mes coordonnées</h5>
        <!-- Bouton pour ouvrir le modal -->
        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#contactModal">
            Modifier
        </button>
    </div>

    <div class="card-body">
        <div class="row">
            <div class="col-md-6 mb-2"><strong>Téléphone 1 :</strong> {{ $profile->telephone ?? '—' }}</div>
            <div class="col-md-6 mb-2"><strong>Téléphone 2 :</strong> {{ $profile->telephone_urgence ?? '—' }}</div>

            <div class="col-md-6 mb-2"><strong>Adresse :</strong> {{ $profile->adresse ?? '—' }}</div>
            <div class="col-md-6 mb-2"><strong>Ville :</strong> {{ $profile->ville ?? '—' }}</div>

            <div class="col-md-6 mb-2"><strong>Pays :</strong> {{ $profile->pays ?? '—' }}</div>

            <div class="col-md-6 mb-2"><strong>Facebook :</strong>
                {{ $profile->compte_facebook ?? '—' }}
            </div>

            <div class="col-md-6 mb-2"><strong>LinkedIn :</strong>
                {{ $profile->compte_linkedin ?? '—' }}
            </div>

            <div class="col-md-6 mb-2"><strong>Autre compte :</strong>
                {{ $profile->autre_compte ?? '—' }}
            </div>
        </div>
    </div>
</div>

<!-- MODAL -->
<div class="modal fade" id="contactModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <form method="POST" action="{{ route('internaute.contacts.update', $profile) }}">
                @csrf
                @method('PUT')

                <div class="modal-header">
                    <h5 class="modal-title">Modifier mes coordonnées</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="row g-3">

                        <div class="col-md-6">
                            <label>Téléphone 1</label>
                            <input class="form-control" name="telephone" value="{{ $profile->telephone }}">
                        </div>

                        <div class="col-md-6">
                            <label>Téléphone 2</label>
                            <input class="form-control" name="telephone_urgence" value="{{ $profile->telephone_urgence }}">
                        </div>

                        <div class="col-md-6">
                            <label>Adresse</label>
                            <input class="form-control" name="adresse" value="{{ $profile->adresse }}">
                        </div>

                        <div class="col-md-6">
                            <label>Ville</label>
                            <input class="form-control" name="ville" value="{{ $profile->ville }}">
                        </div>

                        <div class="col-md-6">
                            <label>Pays</label>
                            <input class="form-control" name="pays" value="{{ $profile->pays }}">
                        </div>

                        <div class="col-md-6">
                            <label>Facebook</label>
                            <input class="form-control" name="compte_facebook" value="{{ $profile->compte_facebook }}">
                        </div>

                        <div class="col-md-6">
                            <label>LinkedIn</label>
                            <input class="form-control" name="compte_linkedin" value="{{ $profile->compte_linkedin }}">
                        </div>

                        <div class="col-md-6">
                            <label>Autre compte</label>
                            <input class="form-control" name="autre_compte" value="{{ $profile->autre_compte }}">
                        </div>

                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button class="btn btn-success">Enregistrer</button>
                </div>

            </form>

        </div>
    </div>
</div>

@endsection
