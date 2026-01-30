@extends('layouts.app')

@section('title', 'Rapports envoyés')

@section('content')



        @if ($rapports->count())

            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Stagiaire</th>
                            <th>Semaine</th>
                            <th>Fichier</th>
                            <th>Date d’envoi</th>
                            <th>Statut</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($rapports as $rapport)
                            <tr>
                                <td>
                                    {{ $rapport->stagiaire->user->name }}
                                </td>

                                <td>Semaine {{ $rapport->semaine }}</td>

                                <td>
                                    <a href="{{ asset('storage/' . $rapport->fichier_rapport) }}"
                                       target="_blank"
                                       class="btn btn-sm btn-outline-primary">
                                        Télécharger
                                    </a>
                                </td>

                                <td>{{ $rapport->created_at->format('d/m/Y') }}</td>

                                <td>
                                    <span class="badge bg-warning text-dark">
                                        Soumis
                                    </span>
                                </td>

                                <td>
                                    <button class="btn btn-sm btn-success"
                                            data-bs-toggle="modal"
                                            data-bs-target="#corrigerRapport{{ $rapport->id }}">
                                        Corriger
                                    </button>
                                </td>
                            </tr>

                            {{-- MODAL CORRECTION --}}
                            <div class="modal fade" id="corrigerRapport{{ $rapport->id }}">
                                <div class="modal-dialog">
                                    <form method="POST"
                                          action="{{ route('responsable.rapports.corriger', $rapport) }}">
                                        @csrf

                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">
                                                    Corriger – Semaine {{ $rapport->semaine }}
                                                </h5>
                                                <button type="button" class="btn-close"
                                                        data-bs-dismiss="modal"></button>
                                            </div>

                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label>Note /20</label>
                                                    <input type="number" name="note"
                                                           class="form-control"
                                                           min="0" max="20" required>
                                                </div>

                                                <div class="mb-3">
                                                    <label>Commentaire</label>
                                                    <textarea name="commentaire"
                                                              class="form-control"
                                                              rows="3"></textarea>
                                                </div>
                                            </div>

                                            <div class="modal-footer">
                                                <button class="btn btn-success">
                                                    Valider la correction
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>

                        @endforeach
                    </tbody>
                </table>
            </div>

        @else
            <div class="alert alert-info text-center">
                Aucun rapport à corriger
            </div>
        @endif



@endsection
