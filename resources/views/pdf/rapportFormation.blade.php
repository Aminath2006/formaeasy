
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rapport Formation - {{ $formation->nom }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
            line-height: 1.6;
            color: #333;
            background-color: #fff;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        table th, table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        table th {
            background-color: #f2f2f2;
        }

        .text-right {
            text-align: right;
        }
    </style>
</head>

<body>
    <h2>Rapport de la Formation : "{{ $formation->nom }}"</h2>
    <p>Généré le {{ date('Y-m-d H:i:s') }}</p>

    <table>
        <thead>
            <tr>
                <th>Modules | Prix</th>
                <th>Nombre Total Étudiants Inscrits</th>
                <th>Somme Total à Comptabilisée</th>
                <th>Somme Totale Comptabilisée</th>
            </tr>
        </thead>
        <tbody id="moduleTable">
            @foreach ($modules as $module)
                <tr>
                    <td>{{ $module['module'] }} | {{ $module['prix'] }}</td>
                    <td class="inscriptions-count">{{ $module['inscriptions_count'] }}</td>
                    <td class="montant-total-a-encaissser">{{ $module['montant_total_a_encaissser'] }}</td>
                    <td class="paid-price">{{ $paidPrice }}</td>
                </tr>
            @endforeach
            <tr>
                <td>Total</td>
                <td id="totalInscriptionsCount"></td>
                <td id="totalMontantTotalAEncaissser"></td>
                <td id="totalPaidPrice"></td>
            </tr>
        </tbody>
    </table>
</body>

</html>
