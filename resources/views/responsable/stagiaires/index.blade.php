@extends('layouts.app')

@section('title', 'Suivi des stagiaires')

@section('content')

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Liste des stagiaires suivis</h5>
        </div>

        <div class="card-body">

            @if ($stagiaires->count() > 0)

                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>Nom & Prénom</th>
                                <th>Matricule</th>
                                <th>Téléphone</th>
                                <th>Sexe</th>
                                <th>Niveau</th>
                                <th>Spécialité</th>
                                <th>Statut</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($stagiaires as $stagiaire)
                                <tr>
                                    <td>
                                        {{ $stagiaire->user->name }}
                                        {{ $stagiaire->user->profile->prenom }}
                                    </td>

                                    <td>{{ $stagiaire->user->profile->matricule }}</td>
                                    <td>{{ $stagiaire->user->profile->telephone }}</td>
                                    <td>{{ ucfirst($stagiaire->user->profile->sexe) }}</td>
                                    <td>{{ $stagiaire->niveau_etude }}</td>
                                    <td>{{ $stagiaire->specialite }}</td>

                                    <td>
                                        @if ($stagiaire->statut_stage === 'en_cours')
                                            <span class="badge bg-info">En cours</span>
                                        @elseif ($stagiaire->statut_stage === 'termine')
                                            <span class="badge bg-success">Terminé</span>
                                        @else
                                            <span class="badge bg-warning text-dark">Suspendu</span>
                                        @endif
                                    </td>

                                    <td>
                                        <a href="{{ route('responsable.stagiaires.show', $stagiaire->id) }}"
                                            class="btn btn-sm btn-primary">
                                            Voir détails
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="alert alert-info text-center">
                    Aucun stagiaire enregistré
                </div>
            @endif

        </div>
    </div>

@endsection
