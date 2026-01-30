@extends('layouts.app')

@section('title','Détails utilisateur')

@section('content')
<table class="table">
<tr><th>Nom</th><td>{{ $user->name }}</td></tr>
<tr><th>Email</th><td>{{ $user->email }}</td></tr>
<tr>
    <th>Rôles</th>
    <td>
        @foreach($user->roles as $role)
            <span class="badge bg-info">{{ $role->name }}</span>
        @endforeach
    </td>
</tr>
</table>

<a href="{{ route('admin.user.index') }}" class="btn btn-secondary">Retour</a>
@endsection
