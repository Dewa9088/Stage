@extends('layouts.app')
@section('title', 'Liste des offres de stages')

@section('content')
    <div class="grow">

        <div class="d-flex justify-content-between align-items-center mb-1">
            <form method="GET" action="{{ route('admin.offre.index') }}" class="row g-1 mb-1">

                {{-- Domaine --}}
                <div class="col-md-2">
                    <select name="domaine" class="form-select" onchange="this.form.submit()">
                        <option value="">Tous les domaines</option>
                        @foreach ($domaines as $domaine)
                            <option value="{{ $domaine->id }}" {{ request('domaine') == $domaine->id ? 'selected' : '' }}>
                                {{ $domaine->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Type --}}
                <div class="col-md-2">
                    <select name="type" class="form-select" onchange="this.form.submit()">
                        <option value="">Tous les types</option>
                        @foreach ($types as $type)
                            <option value="{{ $type->id }}" {{ request('type') == $type->id ? 'selected' : '' }}>
                                {{ $type->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Niveau --}}
                <div class="col-md-2">
                    <select name="niveau" class="form-select" onchange="this.form.submit()">
                        <option value="">Tous les niveaux</option>
                        @foreach ($niveaux as $niveau)
                            <option value="{{ $niveau->id }}" {{ request('niveau') == $niveau->id ? 'selected' : '' }}>
                                {{ $niveau->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Status --}}
                <div class="col-md-3">
                    <select name="status" class="form-select" onchange="this.form.submit()">
                        <option value="">Tous les statuts</option>
                        <option value="en cours" {{ request('status') == 'en cours' ? 'selected' : '' }}>En cours</option>
                        <option value="terminer" {{ request('status') == 'publiée' ? 'selected' : '' }}>Publiée</option>
                        <option value="suspendue" {{ request('status') == 'suspendue' ? 'selected' : '' }}>Suspendue
                        </option>
                    </select>
                </div>

                {{-- ⭐ Publication --}}
                <div class="col-md-3">
                    <select name="is_publier" class="form-select" onchange="this.form.submit()">
                        <option value="">Toutes les publications</option>
                        <option value="1" {{ request('is_publier') === '1' ? 'selected' : '' }}>
                            Publiée (visible)
                        </option>
                        <option value="0" {{ request('is_publier') === '0' ? 'selected' : '' }}>
                            Non publiée
                        </option>
                    </select>
                </div>

            </form>

            <button class="btn btn-primary btn-sm" data-bs-toggle="offcanvas" data-bs-target="#offcanvasEnd">
                Ajouter une offre
            </button>
        </div>

        <div class="card">
            @if ($offres->count())
                <table class="table table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>Créateur</th>
                            <th>Titre</th>
                            <th>Domaine</th>
                            <th>Statut</th>
                            <th>Actif</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($offres as $offre)
                            <tr>
                                <td>{{ $offre->user->name }}</td>
                                <td>{{ $offre->titre }}</td>
                                <td>{{ $offre->domaine->nom }}</td>
                                <td>{{ $offre->status }}</td>
                                <td>
                                    {!! $offre->is_active
                                        ? '<span class="badge bg-success">Active</span>'
                                        : '<span class="badge bg-danger">Inactive</span>' !!}
                                </td>
                                <td>
                                    @if (!$offre->is_publier)
                                        <form method="POST"
                                            action="{{ route('responsable.responsable-offres.publier', $offre) }}"
                                            class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <button class="btn btn-sm btn-success">
                                                Publier
                                            </button>
                                        </form>
                                    @else
                                        <form method="POST"
                                            action="{{ route('responsable.responsable-offres.depublier', $offre) }}"
                                            class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <button class="btn btn-sm btn-warning">
                                                Dépublier
                                            </button>
                                        </form>
                                    @endif
                                    <a href="{{ route('admin.offre.edit', $offre) }}" class="btn btn-primary btn-sm">Editer</a>
                                    <a href="{{ route('admin.offre.show', $offre) }}" class="btn btn-info btn-sm">Voir</a>
                                    <form action="{{ route('admin.offre.destroy', $offre) }}" method="POST"
                                        class="d-inline">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-danger btn-sm">Supprimer</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                {{ $offres->links() }}
            @else
                <div class="alert alert-info text-center">Aucune offre enregistrée</div>
            @endif
        </div>
    </div>

    @include('admin.offres.create')

@endsection
