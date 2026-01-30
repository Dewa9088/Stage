<div class="offcanvas offcanvas-end" id="offcanvasEnd">
    <div class="offcanvas-header">
        <h5>Créer une offre</h5>
        <button class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>

    <div class="offcanvas-body">
        <form action="{{ route('admin.offre.store') }}" method="POST">
            @csrf

            {{-- Titre --}}
            <input type="text" name="titre" class="form-control mb-2" placeholder="Titre de l'offre" required>

            {{-- Description --}}
            <textarea name="description" class="form-control mb-2" placeholder="Description" required></textarea>

            {{-- Dates --}}
            <input type="date" name="date_debut" class="form-control mb-2" required>
            <input type="date" name="date_fin" class="form-control mb-2" required>
            <input type="date" name="date_limite" class="form-control mb-2">

            {{-- Détails --}}
            <input type="number" name="nbre_places" class="form-control mb-2" placeholder="Nombre de places" required>

            <input type="text" name="duree" class="form-control mb-2" placeholder="Durée">

            <input type="text" name="lieu" class="form-control mb-2" placeholder="Lieu">

            {{-- Type de stage --}}
            <select name="type_stage" class="form-control mb-2">
                <option value="Présentiel">Présentiel</option>
                <option value="Télétravail">Télétravail</option>
                <option value="Hybride">Hybride</option>
            </select>

            {{-- Rémunération --}}
            <input type="number" step="0.01" name="remuneration" class="form-control mb-2"
                placeholder="Rémunération">

            {{-- Domaine --}}
            <select name="domaine_id" class="form-control mb-2" required>
                @foreach ($domaines as $domaine)
                    <option value="{{ $domaine->id }}">{{ $domaine->nom }}</option>
                @endforeach
            </select>

            {{-- Type offre --}}
            <select name="type_offre_id" class="form-control mb-2" required>
                @foreach ($types as $type)
                    <option value="{{ $type->id }}">{{ $type->nom }}</option>
                @endforeach
            </select>

            {{-- Niveaux (MULTIPLE) --}}
            <label class="fw-bold mt-2">Niveaux concernés</label>
            <select name="niveaux[]" class="form-control mb-3" multiple required>
                @foreach ($niveaux as $niveau)
                    <option value="{{ $niveau->id }}">{{ $niveau->nom }}</option>
                @endforeach
            </select>

            <button class="btn btn-primary w-100">Créer l’offre</button>
        </form>
    </div>
</div>
