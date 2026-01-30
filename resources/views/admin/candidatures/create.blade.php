
<form action="{{ route('admin.candidature.store') }}" method="post" enctype="multipart/form-data">
    @csrf
    @method('POST')
    <div class="mb-3">
        <label class="form-label" for="user_id">Nom du candidat</label></label>
        <select name="user_id" id="user_id" class="form-control">
            <option value="">-- Sélectionner le nom de l'utilisateur --</option>
            @foreach ($users as $user)
                <option value="{{ $user->id }}">{{ $user->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label" for="user_id">Offre</label>
        <select name="user_id" id="user_id" class="form-control">
            <option value="">-- Sélectionner le titre de l'offre --</option>
            @foreach ($offres as $offre)
                <option value="{{ $offre->id }}">{{ $offre->title }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label" for="motivation_letter">Lttre de motivation</label>
        <input
            type="file"
            name="motivation_letter"
            class="form-control"
            id="motivation_letter"
            placeholder="Nom du domaine" />

            @error('motivation_letter')
                <p class="alert alert-danger">{{ $message }}</p>
            @enderror
    </div>
    <div class="mb-3">
        <label class="form-label" for="cv">Cv</label>
        <input
            type="file"
            name="cv"
            class="form-control"
            id="cv"
            placeholder="Nom du domaine" />
            @error('cv')
                <p class="alert alert-danger">{{ $message }}</p>
            @enderror
    </div>
    <div class="mb-3">
        <label class="form-label" for="recommendation">Lettre de recommendation</label>
        <input
            type="file"
            name="recommendation"
            class="form-control"
            id="recommendation"
            placeholder="Nom du domaine" />
            @error('recommendation')
                <p class="alert alert-danger">{{ $message }}</p>
            @enderror
    </div>
        <input type="hidden" name="status" value="En cours">

        <input type="submit" value="Ajouter" class="btn btn-primary btn-sm">
        <input type="reset" value="Annuler" class="btn btn-danger btn-sm">
</form>


