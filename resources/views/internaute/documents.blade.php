@extends('layouts.app')

@section('title', 'Mes documents')

@section('content')

    <table class="table table-bordered align-middle">
        <thead class="table-light">
            <tr>
                <th>CV</th>
                <th>Motivation</th>
                <th>Recommandation</th>
                <th>Autre document</th>
                <th>État</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                @foreach (['cv', 'lettre_motivation', 'recommandation', 'autre_document'] as $doc)
                    <td>
                        @if ($document?->$doc)
                            <button class="btn btn-link p-0 text-success" data-bs-toggle="modal" data-bs-target="#pdfModal"
                                data-src="{{ asset('storage/' . $document->$doc) }}">
                                📄 Voir
                            </button>
                        @else
                            <span class="text-danger">Manquant</span>
                        @endif
                    </td>
                @endforeach

                <td>
                    @if ($document && $document->cv && $document->lettre_motivation && $document->recommandation)
                        <span class="badge bg-success">Complet</span>
                    @else
                        <span class="badge bg-warning text-dark">Incomplet</span>
                    @endif
                </td>

                <td>
                    <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#documentModal">
                        {{ $document ? 'Modifier' : 'Ajouter' }}
                    </button>
                </td>
            </tr>
        </tbody>
    </table>

    <!-- Document shoz Modal -->
    <div class="modal fade" id="pdfModal" tabindex="-1">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Visualisation du document</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" style="height:80vh;">
                    <iframe id="pdfFrame" src="" width="100%" height="100%" style="border:none"></iframe>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('[data-src]').forEach(btn => {
                btn.addEventListener('click', () => {
                    document.getElementById('pdfFrame').src = btn.dataset.src;
                });
            });
        });
    </script>

    <div class="modal fade" id="documentModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <form method="POST" action="{{ route('internaute.documents.store') }}" enctype="multipart/form-data"
                    id="documentForm">

                    @csrf

                    <div class="modal-header">
                        <h5 class="modal-title">
                            {{ $document ? 'Modifier mes documents' : 'Ajouter mes documents' }}
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body vstack gap-3">

                        <div class="alert alert-info">
                            Téléversez vos documents au format PDF (max 2 Mo).
                            Une fois enregistrés, vous pourrez uniquement les modifier.
                        </div>

                        @foreach ([
                                    'cv' => 'CV',
                                    'lettre_motivation' => 'Lettre de motivation',
                                    'recommandation' => 'Lettre de recommandation',
                                    'autre_document' => 'Autre document',
                                ] as $name => $label)
                            <div>
                                <label class="fw-semibold">{{ $label }} (PDF)</label>
                                <input type="file" class="form-control pdf-input" name="{{ $name }}">
                                @if ($document?->$name)
                                    <small class="text-success">
                                        📄 Déjà enregistré
                                    </small>
                                @endif
                            </div>
                        @endforeach

                    </div>

                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success">
                            Enregistrer
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>


    <script>
        document.getElementById('documentForm').addEventListener('submit', function(e) {
            let hasFile = false;

            document.querySelectorAll('.pdf-input').forEach(input => {
                if (input.files.length > 0) {
                    hasFile = true;
                }
            });

            if (!hasFile) {
                e.preventDefault();
                alert('Veuillez sélectionner au moins un fichier PDF.');
            }
        });
    </script>


@endsection
