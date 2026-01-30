<div class="card-body">
    <form id="add_employee_form" action="{{ route('admin.permission.update', $permission->id) }}" method="POST">
        @csrf
        @method('put')

            <div class="mb-3">
                <label class="form-label" for="name">Permission</label>
                <input
                    type="text"
                    name="name"
                    class="form-control"
                    id="name"
                    value="{{ $permission->name }}"
                    />
            </div>
            <div class="mb-3">
                <label class="form-label" for="name">Nom permission</label>
                <input
                    type="text"
                    name="display_name"
                    class="form-control"
                    id="name"
                    value="{{ $permission->display_name }}"
                    />
            </div>
            <div class="mb-3">
                <label class="form-label" for="description">Description</label>
                <textarea name="description" id="description" class="form-control">{{ $permission->description }}</textarea>
            </div>
            <button
                type="submit"
                id="add_employee_btn"
                class="btn btn-outline-primary btn-sm w-100 mt-2">
                Modifier
            </button>
            <button
                type="reset"
                class="btn btn-outline-secondary btn-sm d-grid mt-2 w-100"
                data-bs-dismiss="modal"
                aria-label="Close"
            >
            Annuler
        </button>
    </form>
</div>
