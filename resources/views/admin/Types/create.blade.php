<form action="{{ route('admin.type.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label class="form-label">Nom du type</label>
        <input type="text" name="nom" class="form-control" placeholder="Ex : Stage académique" required>
    </div>

    <button class="btn btn-primary w-100">Enregistrer</button>
</form>
