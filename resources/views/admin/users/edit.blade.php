<form action="{{ route('admin.user.update', $user) }}" method="POST">
@csrf
@method('PUT')

<input type="text" name="name" value="{{ $user->name }}" class="form-control mb-2">
<input type="email" name="email" value="{{ $user->email }}" class="form-control mb-2">

<input type="password" name="password" class="form-control mb-2">
<input type="password" name="password_confirmation" class="form-control mb-2">

<select name="roles[]" multiple class="form-control mb-2">
@foreach($roles as $role)
    <option value="{{ $role->name }}"
        {{ $user->hasRole($role->name) ? 'selected' : '' }}>
        {{ $role->name }}
    </option>
@endforeach
</select>

<button class="btn btn-success">Mettre à jour</button>
</form>
