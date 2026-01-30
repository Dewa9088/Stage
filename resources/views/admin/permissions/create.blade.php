<div class="card-body">
    <form id="add_employee_form" action="{{ route('admin.permission.store') }}" method="POST">
        @csrf
        @method('POST')

            <div class="mb-3">
                <label class="form-label" for="name">Permission </label>
                <input
                    type="text"
                    name="name"
                    class="form-control"
                    id="name"
                    placeholder="Nom du domaine" />
                @error('name')
                    <p class="alert alert-danger">
                        {{ $message }}
                    </p>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label" for="display_name">Nom Permission </label>
                <input
                    type="text"
                    name="display_name"
                    class="form-control"
                    id="name"
                    placeholder="Nom du domaine" />
                @error('display_name')
                    <p class="alert alert-danger">
                        {{ $message }}
                    </p>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label" for="description">Description</label>
                <textarea name="description" id="description" class="form-control"></textarea>
                @error('description')
                    <p class="alert alert-danger">
                        {{ $message }}
                    </p>
                @enderror
            </div>
            <button
                type="submit"
                id="add_employee_btn"
                class="btn btn-outline-primary btn-sm w-100 mt-2">
                Créer
            </button>
            <button
                type="reset"
                class="btn btn-outline-secondary btn-sm d-grid mt-2 w-100"

            >
            Annuler
        </button>
    </form>
</div>
