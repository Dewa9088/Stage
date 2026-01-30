@extends('layouts.app')

@section('title', 'Mes offres de stage')

@section('content')

    @php
        /** @var \App\Models\Offre $offre */
    @endphp

    <div class="row mb-3">
        <div class="col-lg-12 d-flex justify-content-end">
            <a class="btn btn-sm btn-primary" href="{{ route('responsable.responsable-offres.create') }}">
                + Nouvelle offre
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <table class="table table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Titre</th>
                <th>Domaine</th>
                <th>Type</th>
                <th>Status</th>
                <th>Publié</th>
                <th width="260">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($offres as $offre)
                <tr>
                    <td>{{ $offre->id }}</td>
                    <td>{{ $offre->titre }}</td>
                    <td>{{ $offre->domaine->nom ?? '-' }}</td>
                    <td>{{ $offre->typeOffre->nom ?? '-' }}</td>
                    <td>
                        <span class="badge bg-info">
                            {{ ucfirst($offre->status) }}
                        </span>
                    </td>
                    <td>
                        @if ($offre->is_publier)
                            <span class="badge bg-success">Oui</span>
                        @else
                            <span class="badge bg-secondary">Non</span>
                        @endif
                    </td>
                    <td>
                        <a class="btn btn-sm btn-info" href="{{ route('responsable.responsable-offres.show', $offre) }}">
                            Voir
                        </a>

                        <a class="btn btn-sm btn-warning" href="{{ route('responsable.responsable-offres.edit', $offre) }}">
                            Modifier
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">
                        Aucune offre trouvée
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $offres->links() }}

@endsection
