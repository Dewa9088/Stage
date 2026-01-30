<form id="niveau-create-form" action="{{ route('admin.niveau.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label class="form-label">Nom</label>
        <input type="text" name="nom" class="form-control" required>
    </div>

    <button type="submit" class="btn btn-outline-primary w-100">
        Ajouter un niveau
    </button>
</form>
