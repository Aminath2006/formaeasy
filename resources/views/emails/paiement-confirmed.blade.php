<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Confirmation de Paiement par le Personnel</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f7;
            color: #51545e;
            margin: 0;
            padding: 0;
            -webkit-text-size-adjust: none;
        }

        .email-wrapper {
            width: 100%;
            background-color: #f4f4f7;
            padding: 20px;
        }

        .email-content {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
        }

        .email-header {
            background-color: #3b82f6;
            padding: 20px;
            text-align: center;
        }

        .email-header h1 {
            font-size: 28px;
            color: #ffffff;
            margin: 0;
        }

        .email-body {
            padding: 20px;
        }

        .email-body h2 {
            font-size: 24px;
            color: #333333;
            margin-bottom: 10px;
        }

        .email-body p {
            font-size: 16px;
            line-height: 1.5;
            color: #51545e;
        }

        .email-body ul {
            padding-left: 20px;
            margin: 20px 0;
        }

        .email-body li {
            font-size: 16px;
            color: #333333;
            margin-bottom: 10px;
        }

        .email-footer {
            text-align: center;
            font-size: 14px;
            color: #999999;
            padding: 20px;
            background-color: #f4f4f7;
        }

        .email-footer a {
            color: #3b82f6;
            text-decoration: none;
        }
    </style>
</head>

<body>
    <div class="email-wrapper">
        <div class="email-content">
            <!-- Header -->
            <div class="email-header">
                <h1>{{ $customize->appName }}</h1>
            </div>

            <!-- Body -->
            <div class="email-body">
                <h2>Confirmation de Paiement</h2>
                <p>Bonjour {{ $admin['name'] }},</p>
                <p>Le personnel @if($personnel['sexe'] == 'M') Mr. @else Mme. @endif {{ $personnel['nom'] }} a confirmé la réception d'un paiement. Voici les détails :</p>

                <ul>
                    <li><strong>Nom du Paiement</strong> : {{ $paiement['nom'] }}</li>
                    <li><strong>Montant</strong> : {{ $paiement['montant'] }} FCFA</li>
                    <li><strong>Heures Totales</strong> : {{ $paiement['heureTotal'] }} heures</li>
                    <li><strong>Date de Confirmation</strong> : {{ $paiement['created_at']->format('d/m/Y') }}</li>
                </ul>

                <p>Vous pouvez consulter les détails dans votre espace administrateur. Si vous avez des questions, n'hésitez pas à nous contacter.</p>
                <p>Cordialement,<br>L'équipe de {{ $customize->appName }}</p>
            </div>

            <!-- Footer -->
            <div class="email-footer">
                <p>© {{ date('Y') }} {{ $customize->appName }}. Tous droits réservés.</p>
            </div>
        </div>
    </div>
</body>

</html>
