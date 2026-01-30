@extends('layouts.app')

@section('content')

    <div class="card p-2 mb-3">
        <ul class="nav nav-pills" role="tablist">

            {{-- Onglet TOUS --}}
            <li class="nav-item">
                <a href="{{ route('internaute.home-user.index') }}"
                    class="nav-link {{ request('niveau') ? '' : 'active bg-label-primary' }}">
                    Tous les niveaux
                </a>
            </li>

            {{-- Onglets par niveau --}}
            @foreach ($niveaux as $niveau)
                <li class="nav-item">
                    <a href="{{ route('internaute.home-user.index', ['niveau' => $niveau->id]) }}"
                        class="nav-link {{ request('niveau') == $niveau->id ? 'active bg-label-primary' : '' }}">
                        {{ $niveau->nom }}
                    </a>
                </li>
            @endforeach

        </ul>
    </div>

    <div class="row">
        @forelse($offres as $offre)
            <div class="col-md-12 col-lg-12 mb-3">
                <div class="card h-100">
                    <div class="card-body">
                        <h6 class="fw-bold">{{ $offre->titre }}</h6>

                        <small class="text-muted">
                            Domaine : {{ $offre->domaine->nom ?? '-' }}
                        </small>

                        <div class="mt-2">
                            <span class="text-muted"> Niveaux: </span>
                            @foreach ($offre->niveaux as $niveau)
                                <span class="badge bg-info">{{ $niveau->nom }}</span>
                            @endforeach
                        </div>
                        <span class="text-muted mt-5"> Description: {{ $offre->description }} </span>
                    </div>

                    <div class="card-footer bg-transparent">
                        <a href="{{ route('internaute.offres.show', $offre->id) }}" class="btn btn-sm btn-primary">
                            Voir détails
                        </a>

                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-warning">
                    Aucune offre disponible pour ce niveau.
                </div>
            </div>
        @endforelse
    </div>

    {{ $offres->withQueryString()->links() }}

@endsection
