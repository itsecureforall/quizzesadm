<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmation de votre demande de contact</title>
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
                        <h2 style="color: #333;">Confirmation de votre demande de contact</h2>
                        <p>Merci de nous avoir contactés sur notre site web. Nous avons bien reçu votre demande et nous vous en remercions.</p>
                        <p>Nous traiterons votre demande dans les plus brefs délais. Si vous avez des questions supplémentaires ou si vous souhaitez apporter des informations complémentaires, n'hésitez pas à nous contacter en répondant à cet e-mail.</p>
                        <p>Merci de faire confiance à {{env('APP_NAME')}}.</p>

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
