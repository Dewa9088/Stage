<form id="add_employee_form" action="{{ route('admin.encadreur.store') }}" enctype="multipart/form-data" method="POST">
    @csrf
    @method('POST')

    <div class="mb-3">
        <label class="form-label" for="user_id">Nom encadreur</label>
        <select name="user_id" class="form-control" id="user_id">
            @foreach ($users as $user)
                <option value="{{ $user->id }}">{{ $user->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label" for="titre">Titre</label>
        <select name="titre" class="form-control" id="titre">
            <option value="M">Monsieur</option>
            <option value="Mme">Madame</option>
            <option value="D">Directeur</option>
            <option value="Dr">Docteur</option>
            <option value="Prof">Professeur</option>
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label" for="specialite">Specialite</label>
        <input type="text" name="specialite" class="form-control @error('specialite') is-invalid @enderror"
            id="specialite" placeholder="specialite " />

        @error('nom')
            <p class="alert alert-danger">{{ $message }}</p>
        @enderror
    </div>
    <div class="mb-3">
        <label class="form-label" for="basic-default">Numro du telephone</label>
        <input type="number" name="telephone" class="form-control @error('telephone') is-invalid @enderror"
            id="basic-default" placeholder="Telephone" />

        @error('telephone')
            <p class="alert alert-danger">{{ $message }}</p>
        @enderror
    </div>
    <div class="mb-3">
        <label class="form-label" for="basic-default-em">Image</label>
        <div class="input-group input-group-merge">
            <input type="file" name="photo" id="basic-default-em" class="form-control" />
            @error('photo')
                <p class="alert alert-danger">{{ $message }}</p>
            @enderror
        </div>
    </div>
    <button type="submit" id="add_employee_btn" class="btn btn-outline-primary btn-sm w-100 mt-2">
        Ajouter un encadreur
    </button>
    <button type="reset" class="btn btn-outline-secondary btn-sm d-grid mt-2 w-100">
        Annuler
    </button>
</form>
