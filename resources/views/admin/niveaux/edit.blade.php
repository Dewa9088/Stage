<form class="niveau-update-form"
      data-id="{{ $niveau->id }}"
      action="{{ route('admin.niveau.update', $niveau) }}"
      method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Nom</label>
        <input type="text" name="nom" class="form-control" value="{{ $niveau->nom }}" required>
    </div>

    <button type="submit" class="btn btn-outline-primary w-100">
        Modifier
    </button>
</form>
