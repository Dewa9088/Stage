@extends('layouts.app')

@section('title', 'Espace de travail')

@section('content')

    <div class="d-flex justify-content-end mb-2">
        <a class="btn btn-primary btn-sm" data-bs-toggle="offcanvas" href="#offcanvasEnd">
            <i class="bx bx-plus"></i> Envoyer le rapport
        </a>
    </div>

    <div class="card">
        @if ($rapports->count())
            <table class="table table-responsive">
                <thead class="table-dark">
                    <tr>
                        <th>Fichier</th>
                        <th>Date</th>
                        <th>Semaine</th>
                        <th>Statut</th>
                        <th>Commentaire</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($rapports as $rapport)
                        <tr>
                            <td>
                                <button class="btn btn-sm btn-outline-info" data-bs-toggle="modal"
                                    data-bs-target="#voirRapportModal{{ $rapport->id }}">
                                    Voir le fichier
                                </button>

                                <!-- Modal -->
                                <div class="modal fade" id="voirRapportModal{{ $rapport->id }}" tabindex="-1">
                                    <div class="modal-dialog modal-xl modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Rapport – Semaine {{ $rapport->semaine }}</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>

                                            <div class="modal-body" style="height: 80vh;">
                                                <iframe src="{{ asset('storage/' . $rapport->fichier_rapport) }}"
                                                    width="100%" height="100%" style="border:none;">
                                                </iframe>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </td>


                            <td>{{ $rapport->created_at->format('d/m/Y') }}</td>
                            <td>{{ $rapport->semaine }}</td>

                            <td>
                                @if ($rapport->statut === 'soumis')
                                    <span class="badge bg-label-info">En correction</span>
                                @else
                                    <span class="badge bg-label-success">Corrigé</span>
                                @endif
                            </td>

                            <td>{{ $rapport->commentaire }}</td>

                            <td>
                                @if ($rapport->statut == 'corrige')
                                    <a href="{{ route('stagiaire.stag.download', $rapport->id) }}"
                                        class="btn btn-sm btn-outline-success">
                                        Télécharger le rapport corrigé
                                    </a>
                                @else
                                    <span class="text-muted">N/A</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>

            </table>
        @else
            <div class="alert alert-info text-center">Aucun rapport envoyé</div>
        @endif
    </div>

    <!-- OFFCANVAS -->
    <div class="offcanvas offcanvas-end" id="offcanvasEnd">
        <div class="offcanvas-header">
            <h5>Envoyer le rapport</h5>
            <button class="btn-close" data-bs-dismiss="offcanvas"></button>
        </div>

        <div class="offcanvas-body">
            <form action="{{ route('stagiaire.stagiaire-user.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label>Semaine</label>
                    <input type="text" name="semaine" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Fichier</label>
                    <input type="file" name="fichier_rapport" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Commentaire</label>
                    <textarea name="commentaire" class="form-control"></textarea>
                </div>

                <button class="btn btn-primary btn-sm w-100">Envoyer</button>
            </form>
        </div>
    </div>

@endsection
