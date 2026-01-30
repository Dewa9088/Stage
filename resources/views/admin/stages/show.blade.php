@extends('layouts.app')

@section('title', 'Détails du stage')

@section('content')
    <div class="container-xxl container-p-y">

        {{-- Retour --}}
        <a href="{{ route('admin.stage.index') }}" class="btn btn-secondary btn-sm mb-3">
            ← Retour
        </a>

        <div class="card shadow-sm">
            <div class="card-body">

                {{-- ================= STAGE ================= --}}
                <h5 class="text-primary mb-3">📌 Informations du stage</h5>
                <div class="row mb-4">

                    <div class="col-md-6">
                        <p><strong>Entreprise :</strong> {{ $stage->entreprise }}</p>
                        <p><strong>Thème :</strong> {{ $stage->theme_stage }}</p>
                        <p><strong>Année :</strong> {{ $stage->annee }}</p>
                    </div>

                    <div class="col-md-6">
                        <p><strong>Date début :</strong>
                            {{ \Carbon\Carbon::parse($stage->date_debut)->format('d/m/Y') }}
                        </p>
                        <p><strong>Date fin :</strong>
                            {{ \Carbon\Carbon::parse($stage->date_fin)->format('d/m/Y') }}
                        </p>
                        <p>
                            <strong>Statut :</strong>
                            <span
                                class="badge
                            {{ $stage->statut_stage === 'termine' ? 'bg-success' : 'bg-warning' }}">
                                {{ ucfirst($stage->statut_stage) }}
                            </span>
                        </p>
                        <p><strong>Note finale :</strong>
                            {{ $stage->note_finale !== null ? $stage->note_finale . '/20' : '—' }}
                        </p>
                    </div>

                </div>

                <hr>

                {{-- ================= STAGIAIRE ================= --}}
                <h5 class="text-success mb-3">🎓 Informations du stagiaire</h5>
                <div class="row mb-4">

                    <div class="col-md-6">
                        <p><strong>Nom :</strong> {{ $stage->stagiaire->user->name }}</p>
                        <p><strong>Email :</strong> {{ $stage->stagiaire->user->email }}</p>
                    </div>

                    <div class="col-md-6">
                        <p><strong>Matricule :</strong>
                            {{ $stage->stagiaire->user->profile->matricule ?? '—' }}
                        </p>
                        <p><strong>Téléphone :</strong>
                            {{ $stage->stagiaire->user->profile->telephone ?? '—' }}
                        </p>
                    </div>

                </div>

                <hr>

                {{-- ================= ENCADREURS ================= --}}
                <h5 class="text-info mb-3">👨‍🏫 Encadreur(s)</h5>

                @if ($stage->stagiaire->encadreurs->count() > 0)
                    <ul class="list-group">
                        @foreach ($stage->stagiaire->encadreurs as $encadreur)
                            <li class="list-group-item">
                                <strong>Nom :</strong> {{ $encadreur->user->name }} <br>
                                <strong>Email :</strong> {{ $encadreur->user->email }}
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-muted">Aucun encadreur assigné</p>
                @endif

                <hr>

                {{-- ================= OFFRE ================= --}}
                <h5 class="text-warning mb-3">📄 Offre liée au stage</h5>
                <div class="row">

                    <div class="col-md-6">
                        <p><strong>Titre :</strong> {{ $stage->offre->titre }}</p>
                        <p><strong>Type :</strong>
                            {{ $stage->offre->typeOffre->libelle ?? '—' }}
                        </p>
                    </div>

                    <div class="col-md-6">
                        <p><strong>Domaine :</strong>
                            {{ $stage->offre->domaine->libelle ?? '—' }}
                        </p>
                        <p><strong>Description :</strong>
                            {{ $stage->offre->description ?? '—' }}
                        </p>
                    </div>

                </div>

            </div>
        </div>

    </div>
@endsection
