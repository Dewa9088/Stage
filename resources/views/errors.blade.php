@if ($errors->any())
    <div class="alert alert-danger">
        <strong>Oups !</strong> Veuillez corriger les erreurs ci-dessous :
        <ul class="mt-2">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
