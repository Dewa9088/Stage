<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Nouveau message de contact</title>
</head>
<body style="margin:0; padding:0; background-color:#f4f6f8; font-family: Arial, Helvetica, sans-serif;">

    <table width="100%" cellpadding="0" cellspacing="0" style="background-color:#f4f6f8; padding:30px 0;">
        <tr>
            <td align="center">

                <!-- Container -->
                <table width="600" cellpadding="0" cellspacing="0"
                       style="background:#ffffff; border-radius:8px; overflow:hidden; box-shadow:0 4px 10px rgba(0,0,0,0.08);">

                    <!-- Header -->
                    <tr>
                        <td style="background:#0d6efd; padding:20px; text-align:center;">
                            <h2 style="color:#ffffff; margin:0; font-size:22px;">
                                📩 Nouveau message de contact
                            </h2>
                        </td>
                    </tr>

                    <!-- Content -->
                    <tr>
                        <td style="padding:25px; color:#333;">

                            <p style="margin:0 0 10px;">
                                <strong>Nom :</strong> {{ $contact->name }}
                            </p>

                            <p style="margin:0 0 10px;">
                                <strong>Email :</strong>
                                <a href="mailto:{{ $contact->email }}"
                                   style="color:#0d6efd; text-decoration:none;">
                                    {{ $contact->email }}
                                </a>
                            </p>

                            <p style="margin:0 0 20px;">
                                <strong>Sujet :</strong> {{ $contact->subject }}
                            </p>

                            <hr style="border:none; border-top:1px solid #e5e7eb; margin:20px 0;">

                            <p style="margin:0 0 8px; font-weight:bold;">Message :</p>

                            <div style="background:#f8fafc; padding:15px; border-radius:6px; line-height:1.6;">
                                {{ $contact->message }}
                            </div>

                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background:#f1f5f9; padding:15px; text-align:center; font-size:13px; color:#666;">
                            Message envoyé depuis le formulaire de contact<br>
                            <strong>{{ config('app.name') }}</strong>
                        </td>
                    </tr>

                </table>
                <!-- End Container -->

            </td>
        </tr>
    </table>

</body>
</html>
