<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Emploi du temps</title>
    <style>
        /* Styles CSS pour le PDF */
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
        }
        .container {
            width: 100%;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            table-layout: fixed; /* Fixer la disposition des colonnes */
        }

        .table th, .table td {
            border: 1px solid #ccc;
            padding: 8px;
            font-size: 15px;
            overflow: hidden;
        }

        .table th {
            background-color: #f2f2f2;
        }

        @media print {
            .table thead {
                display: table-header-group; /* Garder l'en-tête de table sur chaque page */
            }
            .table tbody {
                display: table-row-group; /* Garder le corps de table sur chaque page */
            }
            .table tfoot {
                display: table-footer-group; /* Garder le pied de table sur chaque page si nécessaire */
            }
        }

        .programme-item {
            padding: 5px;
            border-bottom: 1px solid #ddd; /* Bordure par défaut */
        }

        .programme-item:last-child {
            border-bottom: none; /* Supprimer la bordure pour le dernier élément */
        }

        .programme-details {
            /* Pas de flex ici pour éviter l'alignement centré */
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
    <h4 style="text-align: center"><span style="border-bottom: 2px solid">Emploi du temps du {{ $emploiDuTemps->date_debut }} au {{ $emploiDuTemps->date_debut }}</span></h4>
    <p><strong>Formation:</strong> {{ $emploiDuTemps->formation_module->formation->nom }}</p>
    <p><strong>Module:</strong> {{ $emploiDuTemps->formation_module->module->nom }}</p>

    <table class="table">
        <thead>
        <tr>
            @foreach ($joursDeLaSemaine as $jour)
                <th>{{ $jour['nom'] }}</th>
            @endforeach
        </tr>
        </thead>
        <tbody>
        <tr id="listPrograme" style="vertical-align: top;" >
            @foreach ($joursDeLaSemaine as $jour)
                <td>
                    @foreach ($emploiDuTemps->details->where('jours_id', $jour->id) as $detail)
                        <div class="programme-item" style="border-bottom: {{ $loop->last ? 'none' : '1px solid #ddd' }};">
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
