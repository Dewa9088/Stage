<form id="create-domaine-form" method="POST" action="{{ route('admin.domaine.store') }}">
    @csrf

    <div class="mb-3">
        <label class="form-label">Nom du domaine</label>
        <input type="text" name="nom" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Statut</label>
        <select name="statut" class="form-control">
            <option value="">Sélectionner</option>
            <option value="Active">Active</option>
            <option value="Inactive">Inactive</option>
        </select>
    </div>

    <button type="submit" class="btn btn-outline-primary btn-sm w-100">
        Créer
    </button>
</form>
