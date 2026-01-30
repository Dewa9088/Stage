@php
    $value = collect($value ?? []);
@endphp

<select name="{{ $name }}[]" class="form-control" multiple required>
    @foreach ($permissions as $id => $permission)
        <option value="{{ $id }}"
            @selected($value->contains($id))>
            {{ $permission }}
        </option>
    @endforeach
</select>

@error($name)
    <small class="text-danger">{{ $message }}</small>
@enderror
