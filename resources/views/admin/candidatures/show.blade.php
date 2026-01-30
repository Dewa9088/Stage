@extends('layouts.app')

@section('title', 'Évaluation de la candidature')

@section('content')

    @php
        $user = $candidature->user;
        $profile = optional($user->profile);
        $document = optional($user->document);
    @endphp

    <div class="my-4">

        {{-- ================== RENSEIGNEMENTS PERSONNELS ================== --}}
        <div class="card mb-4">
            <div class="card-header fw-bold">Renseignements personnels</div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Nom et prénom :</strong> {{ $user->name ?? '-' }}</p>
                        <p><strong>Matricule :</strong> {{ $profile->matricule ?? '-' }}</p>
                        <p><strong>Date de naissance :</strong> {{ $profile->date_naissance ?? '-' }}</p>
                        <p><strong>Lieu de naissance :</strong> {{ $profile->lieu_naissance ?? '-' }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Sexe :</strong> {{ $profile->genre ?? '-' }}</p>
                        <p><strong>Nationalité :</strong> {{ $profile->nationalite ?? '-' }}</p>
                        <p><strong>Situation familiale :</strong> {{ $profile->etat_civil ?? '-' }}</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- ================== INFORMATIONS FAMILIALES ================== --}}
        <div class="card mb-4">
            <div class="card-header fw-bold">Informations familiales</div>
            <div class="card-body">
                <p><strong>Nom :</strong> {{ $profile->nom_personne ?? '-' }}</p>
                <p><strong>Téléphone :</strong> {{ $profile->telephone_personne ?? '-' }}</p>
                <p><strong>Relation :</strong> {{ $profile->relation ?? '-' }}</p>
                <p><strong>Situation matrimoniale :</strong> {{ $profile->situation_matrimoniale ?? '-' }}</p>
            </div>
        </div>

        {{-- ================== CONTACT ================== --}}
        <div class="card mb-4">
            <div class="card-header fw-bold">Détails de contact</div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Téléphone :</strong> {{ $profile->telephone ?? '-' }}</p>
                        <p><strong>Adresse :</strong> {{ $profile->adresse ?? '-' }}</p>
                        <p><strong>Email :</strong> {{ $user->email }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Contact urgence :</strong> {{ $profile->telephone_urgence ?? '-' }}</p>
                        <p><strong>Réseaux sociaux :</strong><br>
                            {{ $profile->compte_facebook ?? '-' }}<br>
                            {{ $profile->compte_linkedin ?? '-' }}<br>
                            {{ $profile->autre_compte ?? '-' }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ================== ÉVALUATION ================== --}}
    <div class="card">
        <div class="table-responsive">
            <table class="table table-bordered align-middle">

                <tr class="table-light">
                    <th colspan="4" class="text-center fs-5">
                        Évaluation finale du candidat : {{ $user->name }}
                    </th>
                </tr>

                <tr>
                    <th>Type de stage</th>
                    <td>{{ optional($candidature->offre->typeOffre)->nom ?? 'Non défini' }}</td>
                    <th>Statut</th>
                    <td>
                        <span
                            class="badge
                        @if ($candidature->status === 'accepted') bg-success
                        @elseif($candidature->status === 'rejected') bg-danger
                        @else bg-warning @endif">
                            {{ ucfirst($candidature->status) }}
                        </span>
                    </td>
                </tr>

                <tr>
                    <th>Domaine</th>
                    <td>{{ optional($candidature->offre->domaine)->nom ?? 'Non défini' }}</td>
                    <th>Niveaux</th>
                    <td>
                        @forelse ($candidature->offre->niveaux as $niveau)
                            <span class="badge bg-secondary">{{ $niveau->nom }}</span>
                        @empty
                            <span class="text-muted">Aucun niveau</span>
                        @endforelse
                    </td>
                </tr>

                <tr class="table-light">
                    <th>CV</th>
                    <th>Lettre de motivation</th>
                    <th>Recommandation</th>
                    <th>Autre document</th>
                </tr>

                <tr>
                    @foreach ([$document->cv, $document->lettre_motivation, $document->recommandation, $document->autre_document] as $doc)
                        <td>
                            @if ($doc)
                                <button class="btn btn-link text-success p-0" data-bs-toggle="modal"
                                    data-bs-target="#pdfModal" data-src="{{ asset('storage/' . $doc) }}">
                                    📄 Voir
                                </button>
                            @else
                                <span class="text-danger">Non fourni</span>
                            @endif
                        </td>
                    @endforeach
                </tr>

            </table>
        </div>

        {{-- MODAL --}}
        <div class="modal fade" id="pdfModal" tabindex="-1">
            <div class="modal-dialog modal-xl modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5>Visualisation du document</h5>
                        <button class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body" style="height:80vh">
                        <iframe id="pdfFrame" width="100%" height="100%"></iframe>
                    </div>
                </div>
            </div>
        </div>

        {{-- ACTIONS --}}
        <div class="card-footer d-flex justify-content-between">
            <a href="{{ route('admin.candidature.index') }}" class="text-info mt-2">
                Retour
            </a>

            <div class="d-flex gap-2">

                {{-- En attente --}}
                <form method="POST" action="{{ route('admin.applications.status', $candidature) }}">
                    @csrf
                    <input type="hidden" name="status" value="brouillon">
                    <button class="btn btn-warning btn-sm">En attente</button>
                </form>

                {{-- Accepter --}}
                <form method="POST" action="{{ route('admin.applications.status', $candidature) }}">
                    @csrf
                    <input type="hidden" name="status" value="acceptee">
                    <button class="btn btn-success btn-sm">Accepter</button>
                </form>

                {{-- Refuser --}}

                {{-- Refuser --}}
                <form method="POST" action="{{ route('admin.applications.status', $candidature) }}">
                    @csrf
                    <input type="hidden" name="status" value="refusee">

                    <textarea name="rejection_reason" class="form-control mb-2" placeholder="Raison du refus" required></textarea>

                    <button class="btn btn-danger btn-sm">Refuser</button>
                </form>


            </div>
        </div>

    </div>

    <script>
        document.addEventListener('click', e => {
            if (e.target.dataset.src) {
                document.getElementById('pdfFrame').src = e.target.dataset.src;
            }
        });
    </script>

@endsection
