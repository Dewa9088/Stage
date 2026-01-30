<form class="update-domaine-form" data-id="{{ $domaine->id }}"
      method="POST"
      action="{{ route('admin.domaine.update', $domaine->id) }}">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Nom du domaine</label>
        <input type="text" name="nom" class="form-control" value="{{ $domaine->nom }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Statut</label>
        <select name="statut" class="form-control">
            <option value="Active" {{ $domaine->statut == 'Active' ? 'selected' : '' }}>Active</option>
            <option value="Inactive" {{ $domaine->statut == 'Inactive' ? 'selected' : '' }}>Inactive</option>
        </select>
    </div>

    <button type="submit" class="btn btn-primary btn-sm w-100">
        Modifier
    </button>
</form>
