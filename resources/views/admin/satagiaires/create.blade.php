<form action="{{ route('admin.stagiaire.store') }}" method="POST">
    @csrf

    {{-- STAGIAIRE --}}
    <div class="mb-3">
        <label class="form-label">Stagiaire</label>
        <select name="user_id" class="form-control" required>
            <option value="">Choisir un stagiaire</option>
            @foreach ($users as $user)
                <option value="{{ $user->id }}">
                    {{ $user->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Niveau d'étude</label>
        <input type="text" name="niveau_etude" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Spécialité</label>
        <input type="text" name="specialite" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Statut du stage</label>
        <select name="statut_stage" class="form-control" required>
            <option value="en_cours">En cours</option>
            <option value="termine">Terminé</option>
            <option value="suspendu">Suspendu</option>
        </select>
    </div>

    {{-- ENCADREURS --}}
    <div class="mb-3">
        <label class="form-label">Encadreur(s)</label>
        <select name="encadreurs[]" class="form-control" multiple>
            @foreach ($encadreurs as $encadreur)
                <option value="{{ $encadreur->id }}">
                    {{ $encadreur->user->name }}
                </option>
            @endforeach
        </select>
    </div>

    <button class="btn btn-primary w-100">Ajouter</button>
</form>
