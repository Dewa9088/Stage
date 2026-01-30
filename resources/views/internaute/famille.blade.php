@extends('layouts.app')

@section('title', 'Informations familiales')

@section('content')

{{-- ================= TOAST SUCCÈS ================= --}}
@if (session('success'))
<div class="toast-container position-fixed top-0 end-0 p-3">
    <div class="toast align-items-center text-bg-success border-0 show">
        <div class="d-flex">
            <div class="toast-body">
                {{ session('success') }}
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>
@endif

{{-- ================= AFFICHAGE ================= --}}
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Informations familiales</h5>

        @if(!$profile->is_validated)
            <button class="btn btn-primary btn-sm"
                    data-bs-toggle="modal"
                    data-bs-target="#familleModal">
                Modifier
            </button>
        @else
            <span class="badge bg-success">Profil validé</span>
        @endif
    </div>

    <div class="card-body">
        <div class="row">
            <div class="col-md-6 mb-2">
                <strong>Situation matrimoniale :</strong>
                {{ $profile->situation_matrimoniale ?? '—' }}
            </div>

            <div class="col-md-6 mb-2">
                <strong>Personne à contacter :</strong>
                {{ $profile->nom_personne ?? '—' }}
            </div>

            <div class="col-md-6 mb-2">
                <strong>Relation :</strong>
                {{ $profile->relation ?? '—' }}
            </div>

            <div class="col-md-6 mb-2">
                <strong>Téléphone :</strong>
                {{ $profile->telephone_personne ?? '—' }}
            </div>
        </div>
    </div>
</div>

{{-- ================= MODAL ================= --}}
@if(!$profile->is_validated)
<div class="modal fade" id="familleModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-fullscreen-sm-down modal-lg">
        <div class="modal-content">

            <form method="POST" action="{{ route('internaute.famille.update', $profile) }}">
                @csrf
                @method('PUT')

                <div class="modal-header">
                    <h5 class="modal-title">Modifier les informations familiales</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="row g-3">

                        {{-- SELECT MATRIMONIAL --}}
                        <div class="col-md-6">
                            <label class="form-label">Situation matrimoniale</label>
                            <select class="form-select" name="situation_matrimoniale">
                                <option value="">-- Choisir --</option>
                                @foreach(['Célibataire','Marié(e)','Divorcé(e)','Veuf(ve)'] as $statut)
                                    <option value="{{ $statut }}"
                                        {{ $profile->situation_matrimoniale === $statut ? 'selected' : '' }}>
                                        {{ $statut }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Personne à contacter</label>
                            <input class="form-control"
                                   name="nom_personne"
                                   value="{{ $profile->nom_personne }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Relation</label>
                            <input class="form-control"
                                   name="relation"
                                   value="{{ $profile->relation }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Téléphone personne</label>
                            <input class="form-control"
                                   name="telephone_personne"
                                   value="{{ $profile->telephone_personne }}">
                        </div>

                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button"
                            class="btn btn-outline-secondary"
                            data-bs-dismiss="modal">
                        Annuler
                    </button>
                    <button type="submit" class="btn btn-success">
                        Enregistrer
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>
@endif

@endsection
