@extends('layouts.app')

@section('title', 'Mes candidature')

@section('content')

    @if ($candidatureCourante)

        <div class="my-4">

            {{-- ================== RENSEIGNEMENTS PERSONNELS ================== --}}
            <div class="card mb-4">
                <div class="card-header fw-bold">Renseignements personnels</div>
                <div class="card-body">
                    <p><strong>Prénom :</strong> {{ $candidatureCourante->user->profile->prenom ?? '-' }}</p>
                    <p><strong>Date de naissance :</strong> {{ $candidatureCourante->user->profile->date_naissance ?? '-' }}
                    </p>
                    <p><strong>Sexe :</strong> {{ $candidatureCourante->user->profile->genre ?? '-' }}</p>

                    <a href="{{ route('internaute.profile.index') }}" class="btn btn-sm btn-outline-primary">
                        Modifier mon profil
                    </a>
                </div>
            </div>

            {{-- ================== INFORMATIONS FAMILIALES ================== --}}
            <div class="card mb-4">
                <div class="card-header fw-bold">Informations familiales</div>
                <div class="card-body">
                    <p><strong>Situation_matrimoniale :</strong>
                        {{ $candidatureCourante->user->profile->situation_matrimoniale ?? '-' }}</p>
                    <p><strong>Non et Prenom :</strong> {{ $candidatureCourante->user->profile->nom_personne ?? '-' }}</p>
                    <p><strong>Relation :</strong> {{ $candidatureCourante->user->profile->relation }}</p>
                    <p><strong>Telephone_personne :</strong> {{ $candidatureCourante->user->profile->telephone_personne }}
                    </p>
                    <a href="{{ route('internaute.profile.index') }}" class="btn btn-sm btn-outline-primary">
                        Modifier mon profil
                    </a>
                </div>
            </div>

            {{-- ================== CONTACT ================== --}}
            <div class="card mb-4">
                <div class="card-header fw-bold">Détails de contact</div>
                <div class="card-body">
                    <p><strong>Téléphone :</strong> {{ $candidatureCourante->user->profile->telephone ?? '-' }}</p>
                    <p><strong>Adresse :</strong> {{ $candidatureCourante->user->profile->adresse ?? '-' }}</p>
                    <p><strong>Email :</strong> {{ $candidatureCourante->user->email }}</p>

                </div>
            </div>

            {{-- ================== CONFIRMATION ================== --}}
            <div class="card">
                <div class="card-header fw-bold">Confirmation</div>
                <div class="card-body">

                    <p>
                        <strong>Statut :</strong>
                        <span class="badge bg-info">
                            {{ ucfirst($candidatureCourante->status) }}
                        </span>
                    </p>

                    <span class="badge {{ $candidatureCourante->is_completed ? 'bg-success' : 'bg-warning' }}">
                        {{ $candidatureCourante->is_completed ? 'Candidature complétée' : 'Candidature en cours' }}
                    </span>

                    {{-- 🔘 BOUTON DE VALIDATION --}}
                    @if (!$candidatureCourante->is_completed)
                        <form method="POST" action="{{ route('internaute.candidature.validate', $candidatureCourante) }}"
                            class="mt-3"
                            onsubmit="return confirm('Êtes-vous sûr de vouloir soumettre définitivement votre candidature ?');">
                            @csrf
                            <button type="submit" class="btn btn-success">
                                ✅ Valider et soumettre ma candidature
                            </button>
                        </form>
                    @endif

                </div>
            </div>


        </div>
    @else
        {{-- ================== LISTE DES CANDIDATURES ================== --}}
        <div class="">
            <div class="card-">
                <p class="text-muted">Historique de vos candidatures</p>
            </div>

            <div class="card-">
                @if ($candidatures->isEmpty())
                    <div class="alert alert-info">
                        Aucune candidature trouvée.
                    </div>
                @else
                    <table class="table table-striped align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>Non et Prenon</th>
                                <th>Offre</th>
                                <th>Statut</th>
                                <th>Étape</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($candidatures as $candidature)
                                <tr>
                                    <td>{{ $candidature->user->name }} {{ $candidature->user->profile->prenom }}</td>
                                    <td>{{ $candidature->offre->titre ?? '—' }}</td>
                                    <td>
                                        <span class="badge bg-label-info">
                                            {{ ucfirst($candidature->status) }}
                                        </span>
                                    </td>
                                    <td>{{ $candidature->step }} / 5</td>
                                    <td>{{ $candidature->created_at->format('d/m/Y') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>
    @endif

@endsection
