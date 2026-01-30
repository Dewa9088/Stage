<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>

<body>
    <p>Bonjour {{ $candidature->user->name }},</p>

    <p>
        Nous avons le plaisir de vous informer que votre candidature pour l’offre
        <strong>{{ $candidature->offre->titre }}</strong> a été acceptée.
    </p>

    <p>Nous vous contacterons très prochainement.</p>

    <p>Cordialement,<br>L’équipe</p>

</body>

</html>
