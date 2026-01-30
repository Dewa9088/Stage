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
        Nous vous remercions pour l’intérêt porté à l’offre
        <strong>{{ $candidature->offre->titre }}</strong>.
    </p>

    <p>
        Malheureusement, votre candidature n’a pas été retenue pour la raison suivante :
    </p>

    <blockquote>
        {{ $candidature->rejection_reason }}
    </blockquote>

    <p>Nous vous souhaitons bonne chance pour la suite.</p>

    <p>Cordialement,<br>L’équipe</p>

</body>

</html>
