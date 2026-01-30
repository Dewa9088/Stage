@extends('layouts.app')

@section('title', 'Liste des candidatures')

@section('content')

    <!-- ================= FILTRES ================= -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.candidature.index') }}">
                <div class="row g-3 align-items-end">

                    <!-- Type d'offre -->
                    <div class="col-md-3">
                        <label class="form-label">Type d'offre</label>
                        <select name="type_offre_id" class="form-select">
                            <option value="">Tous</option>
                            @foreach ($typesOffre as $type)
                                <option value="{{ $type->id }}" @selected(request('type_offre_id') == $type->id)>
                                    {{ $type->nom }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Niveau -->
                    <div class="col-md-3">
                        <label class="form-label">Niveau</label>
                        <select name="niveau_id" class="form-select">
                            <option value="">Tous</option>
                            @foreach ($niveaux as $niveau)
                                <option value="{{ $niveau->id }}" @selected(request('niveau_id') == $niveau->id)>
                                    {{ $niveau->nom }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Domaine -->
                    <div class="col-md-3">
                        <label class="form-label">Domaine</label>
                        <select name="domaine_id" class="form-select">
                            <option value="">Tous</option>
                            @foreach ($domaines as $domaine)
                                <option value="{{ $domaine->id }}" @selected(request('domaine_id') == $domaine->id)>
                                    {{ $domaine->nom }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Bouton -->
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bx bx-filter"></i> Filtrer
                        </button>
                    </div>

                </div>
            </form>
        </div>
    </div>

    <!-- ================= TABLE ================= -->
    <div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead class="table-dark">
                <tr>
                    <th class="text-white">Candidat</th>
                    <th class="text-white">Offre</th>
                    <th class="text-white">Etat</th>
                    <th class="text-white">Statut</th>
                    <th class="text-center text-white">Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($candidatures as $candidature)
                    <tr>
                        <td>{{ $candidature->user->name }}</td>
                        <td>{{ $candidature->offre->titre ?? '-' }}</td>
                        <td>
                            <span class="badge badge-label-secondary">
                                {{ $candidature->step }}
                            </span>
                        </td>
                        <td>
                            <span class="badge badge-label-info ">
                               {{ $candidature->status }}
                            </span>
                        </td>
                        <td class="text-center">
                            <a href="{{ route('admin.candidature.show', $candidature) }}" class="btn btn-sm btn-info btn-xs">
                                <i class="bx bx-show"></i>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted">
                            Aucune candidature trouvée
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{ $candidatures->links() }}
    </div>


@endsection
