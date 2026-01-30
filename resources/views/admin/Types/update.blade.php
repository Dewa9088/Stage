<form action="{{ route('admin.type.update', $type) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="modal-body">
        <div class="mb-3">
            <label class="form-label">Nom du type</label>
            <input type="text" name="nom" value="{{ $type->nom }}" class="form-control" required>
        </div>
    </div>

    <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
        <button class="btn btn-warning">Modifier</button>
    </div>
</form>
