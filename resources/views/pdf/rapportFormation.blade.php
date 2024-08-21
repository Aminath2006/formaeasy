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
            margin: 0;
            padding: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        table th,
        table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
            font-size: 15px;
        }

        table th {
            background-color: #f2f2f2;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .header h4 {
            margin: 0;
        }

        .text-right {
            text-align: right;
        }
    </style>
</head>

<body>
    <div class="header">
        <h4>Rapport de la formation "{{ $formation->nom }}"</h4>
        <p>Généré le {{ date('Y-m-d H:i:s') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Modules | Prix</th>
                <th>Nombre Total Étudiants Inscrits</th>
                <th>Nombre total etudiants abandonnés</th>
                <th>Somme Totale à Comptabiliser</th>
                <th>Somme Totale Comptabilisée</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($modules as $module)
                <tr>
                    <td>{{ $module['module'] }} | {{ $module['prix'] }} </td>
                    <td class="inscriptions-count">{{ $module['inscriptions_count'] }}</td> 
                    <td>{{ $module['inscrit_total_abandonnes'] }}</td>
                    <td class="montant-total-a-encaissser">
                        {{ $module['montant_total_a_encaissser'] }}
                    </td>
                    <td class="paid-price">
                        {{ $module['montant_total_payer'] }}
                    </td>
                </tr>
            @endforeach
            <tr>
                <td><strong>Total</strong></td>
                <td>{{ $totalInscriptionsCount }}</td>
                <td>{{ $totalAbandonner }}</td>
                <td>{{ $totalMontantTotalAEncaissser }}</td>
                <td>{{ $totalPaidPrice }}</td>
            </tr>

        </tbody>
    </table>

</body>

</html>
