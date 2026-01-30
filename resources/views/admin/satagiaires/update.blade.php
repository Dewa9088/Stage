<form action="{{ route('admin.stagiaire.update', $stagiaire) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Niveau d'étude</label>
        <input type="text" name="niveau_etude" class="form-control"
               value="{{ $stagiaire->niveau_etude }}">
    </div>

    <div class="mb-3">
        <label>Spécialité</label>
        <input type="text" name="specialite" class="form-control"
               value="{{ $stagiaire->specialite }}">
    </div>

    <div class="mb-3">
        <label>Statut du stage</label>
        <select name="statut_stage" class="form-control">
            <option value="en_cours" @selected($stagiaire->statut_stage === 'en_cours')>En cours</option>
            <option value="termine" @selected($stagiaire->statut_stage === 'termine')>Terminé</option>
            <option value="suspendu" @selected($stagiaire->statut_stage === 'suspendu')>Suspendu</option>
        </select>
    </div>

    {{-- ENCADREURS --}}
    <div class="mb-3">
        <label class="form-label">Encadreur(s)</label>
        <select name="encadreurs[]" class="form-control" multiple>
            @foreach ($encadreurs as $encadreur)
                <option value="{{ $encadreur->id }}"
                    @selected($stagiaire->encadreurs->pluck('id')->contains($encadreur->id))>
                    {{ $encadreur->user->name }}
                </option>
            @endforeach
        </select>
    </div>

    <button class="btn btn-primary w-100">Mettre à jour</button>
</form>
