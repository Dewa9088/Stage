

<form id="add_employee_form" action="{{ route('admin.encadreur.update', $encadreur) }}" enctype="multipart/form-data" method="POST">
    @csrf
    @method('put')

    <div class="mb-3">
        <label class="form-label" for="basic-default-fullname">Nom</label>
        <input
            type="text"
            name="titre"
            class="form-control @error('nom') is-invalid @enderror"
            id="basic-default-fullname"
            value="{{ $encadreur->titre }}"
            />
            @error('nom')
                <p class="alert alert-danger">{{ $message }}</p>
            @enderror
    </div>
    <div class="mb-3">
        <label class="form-label" for="basic-default-lastname">Prenom</label>
        <input
            type="text"
            name="prenom"
            class="form-control @error('prenom') is-invalid @enderror"
            id="basic-default-lastname"
            value="{{ $encadreur->prenom }}"
            />
            @error('prenom')
                <p class="alert alert-danger">{{ $message }}</p>
            @enderror
    </div>
    <div class="mb-3">
        <label class="form-label" for="basic-default">Numro du telephone</label>
        <input
            type="number"
            name="telephone"
            class="form-control @error('telephone') is-invalid @enderror"
            id="basic-default"
            value="{{ $encadreur->telephone }}" />
            @error('telephone')
                <p class="alert alert-danger">{{ $message }}</p>
            @enderror
    </div>
    <div class="mb-3">
        <label class="form-label" for="basic-default-em">Image</label>
        <div class="input-group input-group-merge">

        <input
            type="file"
            name="photo"
            id="basic-default-em"
            class="form-control "
            value="{{ $encadreur->photo }}"
        />
        @error('photo')
            <p class="alert alert-danger">{{ $message }}</p>
        @enderror
        </div>
    </div>
        <button
            type="submit"
            id="add_employee_btn"
            class="btn btn-outline-primary btn-sm w-100 mt-2">
            Ajouter un encadreur
        </button>
        <button
        type="reset"
        class="btn btn-outline-secondary btn-sm d-grid mt-2 w-100"
        >
        Annuler
    </button>
</form>
