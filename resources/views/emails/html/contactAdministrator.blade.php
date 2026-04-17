<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notification de demande de contact</title>
</head>
<body>
<table width="100%" border="0" cellspacing="0" cellpadding="0" style="font-family: Arial, sans-serif;">
    <tr>
        <td align="center" bgcolor="#f4f4f4">
            <table width="600" border="0" cellspacing="0" cellpadding="20" style="background-color: #ffffff;">
                <tr>
                    <td align="center">
                        <img
                            alt="{{env('APP_NAME')}}"
                            src="{{asset('images/logo-rizesolutions.png')}}"
                            style="-ms-interpolation-mode: bicubic; max-width: 100%; border: none; margin-top: 30px;"
                            width="200px"
                        />
                    </td>
                </tr>
                <tr>
                    <td>
                        <h2 style="color: #333;">Nouvelle demande de contact</h2>
                        <p>Une nouvelle demande de contact a été soumise sur le site web. Voici les détails :</p>
                        <ul>
                            <li><strong>Nom de famille :</strong> {{$lastname}}</li>
                            <li><strong>Prénom :</strong> {{$firstname}}</li>
                            <li><strong>Email :</strong> {{$email}}</li>
                            <li><strong>Entreprise :</strong> {{$company}}</li>
                            <li><strong>Poste occupée :</strong> {{$job}}</li>
                            <li><strong>Numéro de téléphone :</strong> {{$phone_number}}</li>
                            <li><strong>Pays :</strong> {{get_country_name($country)}}</li>
                            <li><strong>Rubrique :</strong> {{$section}}</li>
                            <li><strong>Motif du contact :</strong> {{$msg_subject}}</li>
                            <li><strong>Description détaillée :</strong> {!! $msg !!}</li>
                        </ul>
                        <p>Merci de prendre les mesures nécessaires pour traiter cette demande rapidement.</p>
                        <p style="margin-top: 15px;">Ce message a été généré automatiquement. Veuillez ne pas y répondre directement.</p>
                    </td>
                </tr>
                <tr>
                    <td align="center" bgcolor="#333" style="padding: 15px;">
                        <p style="color: #fff; font-size: 14px;">
                            {{env('APP_ADDRESS')}}
                        </p>
                        <p style="color: #fff; font-size: 14px;">© 2023 {{env('APP_NAME')}}. Tous droits réservés.</p>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
</body>
</html>

