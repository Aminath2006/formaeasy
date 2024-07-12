<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Emploi du temps</title>
    <style>
        /* Styles CSS pour le PDF */
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            margin: 20px;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .table th, .table td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: left;
        }
        .table th {
            background-color: #f2f2f2;
        }

        .programme-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 5px;
            border-bottom: 1px solid #ddd;
        }

        .programme-details {
            flex: 1;
        }

        .programme-cours {
            font-weight: bold;
        }

        .programme-heure, .programme-salle {
            margin-left: 10px;
            color: #555;
        }

        .programme-actions {
            margin-left: 10px;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Emploi du temps</h2>
    <p><strong>Formation:</strong> {{ $emploiDuTemps->formations->nom }} <strong>Module:</strong> {{ $emploiDuTemps->modules->nom }} <strong>Période:</strong> {{ $emploiDuTemps->date_debut }}  au {{ $emploiDuTemps->date_debut }}</p>


    <table class="table">
        <thead>
        <tr>
            <th>Heure</th>
            @foreach ($joursDeLaSemaine as $jour)
                <th>{{ $jour['nom'] }}</th>
            @endforeach
        </tr>
        </thead>
        <tbody>
        <tr id="listPrograme">
            @foreach ($joursDeLaSemaine as $jour)
                <td>
                    @foreach ($emploiDuTemps->details->where('jours_id', $jour->id) as $detail)
                        <div class="programme-item">
                            <div class="programme-details">
                                <p class="programme-cours">{{ $detail->cours->nom }}</p>
                                <span class="programme-heure">{{ $detail->heure_debut }} - {{ $detail->heure_fin }}</span>
                                <p class="programme-salle">{{ $detail->salle->nom }}</p>
                            </div>
                        </div>
                    @endforeach
                </td>

            @endforeach
        </tr>
        </tbody>
    </table>
</div>
</body>
</html>
