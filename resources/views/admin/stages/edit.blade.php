@extends('layouts.app')

@section('title', 'Modifier le stage')

@section('content')
    <div class="container-xxl container-p-y">
        <div class="card">
            <div class="card-body">

                <form action="{{ route('admin.stage.update', $stage) }}" method="POST">
                    @csrf
                    @method('PUT')

                    {{-- ENTREPRISE --}}
                    <div class="mb-3">
                        <label class="form-label">Entreprise</label>
                        <input type="text" name="entreprise" class="form-control"
                            value="{{ old('entreprise', $stage->entreprise) }}" required>
                    </div>

                    {{-- THEME --}}
                    <div class="mb-3">
                        <label class="form-label">Thème du stage</label>
                        <input type="text" name="theme_stage" class="form-control"
                            value="{{ old('theme_stage', $stage->theme_stage) }}" required>
                    </div>

                    {{-- DATES --}}
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Date début</label>
                            <input type="date" name="date_debut" class="form-control"
                                value="{{ old('date_debut', $stage->date_debut) }}" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Date fin</label>
                            <input type="date" name="date_fin" class="form-control"
                                value="{{ old('date_fin', $stage->date_fin) }}" required>
                        </div>
                    </div>

                    {{-- STATUT --}}
                    <div class="mb-3">
                        <label>Statut du stage</label>
                        <select name="statut_stage" class="form-control" required>
                            <option value="en_cours" @selected($stage->statut_stage === 'en_cours')>En cours</option>
                            <option value="termine" @selected($stage->statut_stage === 'termine')>Terminé</option>
                            <option value="abandonne" @selected($stage->statut_stage === 'annule')>Abandonne</option>
                        </select>
                    </div>

                    {{-- NOTE --}}
                    <div class="mb-3">
                        <label>Note finale (/20)</label>
                        <input type="number" name="note_finale" class="form-control" min="0" max="20"
                            value="{{ old('note_finale', $stage->note_finale) }}">
                    </div>

                    <button class="btn btn-primary">
                        Mettre à jour
                    </button>

                    <a href="{{ route('admin.stage.index') }}" class="btn btn-secondary">
                        Retour
                    </a>
                </form>

            </div>
        </div>
    </div>
@endsection
