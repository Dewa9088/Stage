<form action="{{ route('admin.stage.store') }}" method="POST">
    @csrf

    {{-- STAGIAIRE --}}
    <div class="mb-3">
        <label class="form-label">Stagiaire</label>
        <select name="stagiaire_id" class="form-control" required>
            <option value="">-- Sélectionner --</option>
            @foreach ($stagiaires as $stagiaire)
                <option value="{{ $stagiaire->id }}">
                    {{ $stagiaire->user->name }}
                </option>
            @endforeach
        </select>
    </div>

    {{-- ENTREPRISE --}}
    <div class="mb-3">
        <label class="form-label">Entreprise</label>
        <input type="text" name="entreprise" class="form-control" required>
    </div>

    {{-- THEME --}}
    <div class="mb-3">
        <label class="form-label">Thème du stage</label>
        <textarea type="text" name="theme_stage" class="form-control" required></textarea>
    </div>

    {{-- DATE DEBUT --}}
    <div class="mb-3">
        <label class="form-label">Date début</label>
        <input type="date" name="date_debut" class="form-control" required>
    </div>

    {{-- DATE FIN --}}
    <div class="mb-3">
        <label class="form-label">Date fin</label>
        <input type="date" name="date_fin" class="form-control" required>
    </div>

    {{-- ANNEE --}}
    <div class="mb-3">
        <label class="form-label">Année</label>
        <input type="number" name="annee" class="form-control" required>
    </div>

    <button class="btn btn-primary w-100">
        Enregistrer le stage
    </button>
</form>
