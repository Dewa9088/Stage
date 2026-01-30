@extends('layouts.app')

@section('title', 'Liste des stages')

@section('content')

    <div class="d-flex justify-content-end mb-3">
        <button class="btn btn-primary btn-sm" data-bs-toggle="offcanvas" data-bs-target="#offcanvasStage">
            <i class="bx bx-plus"></i> Créer un stage
        </button>
    </div>

    <div class="card">
        @if ($stages->count())
            <div class="table">
                <table class="table table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>Stagiaire</th>
                            <th>Entreprise</th>
                            <th>Date début</th>
                            <th>Date fin</th>
                            <th>Statut</th>
                            <th>Note finale</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($stages as $stage)
                            <tr>
                                <td>{{ $stage->stagiaire->user->name }}</td>
                                <td>{{ $stage->entreprise }}</td>
                                <td>{{ $stage->date_debut }}</td>
                                <td>{{ $stage->date_fin }}</td>
                                <td>
                                    <span class="badge bg-label-info">
                                        {{ ucfirst($stage->statut_stage) }}
                                    </span>
                                </td>
                                <td>{{ $stage->note_finale ?? '—' }}</td>
                                <td>
                                    <a href="{{ route('admin.stage.show', $stage) }}" class="btn btn-sm btn-primary">
                                        <i class="bx bx-show"></i>
                                    </a>
                                    <a href="{{ route('admin.stage.edit', $stage) }}" class="btn btn-sm btn-secondary">
                                        <i class="bx bx-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.stage.destroy', $stage) }}" method="POST"
                                        class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger">
                                            <i class="bx bx-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{ $stages->links() }}
        @else
            <div class="alert alert-info text-center">
                Aucun stage enregistré
            </div>
        @endif
    </div>

    {{-- OFFCANVAS --}}
    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasStage">
        <div class="offcanvas-header">
            <h5>Ajouter un stage</h5>
            <button class="btn-close" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body">
            @include('admin.stages.create')
        </div>
    </div>

@endsection
