<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Liste des Formations</title>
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
    <h4>Liste  scolarité </h4>

    <div class="card">


        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered align-middle mb-0">
                    <thead>
                    <tr>
                        <th>Etudiants</th>
                        <th>Scolarité Total (FCFA)</th>
                        <th>Somme Payé (FCFA)</th>
                        <th>Restante (FCFA)</th>

                    </tr>
                    </thead>
                    <tbody id="details-body">
                    @if (isset($details) && $details != [])
                        @foreach ($details as $detail)
                            <tr>
                                <td>{{ $detail['etudiant'] }}</td>
                                <td> {{ number_format($detail['total_scolarite'], 0, ',', ' ') }}</td>
                                <td>{{ number_format($detail['total_payer'], 0, ',', ' ') }}</td>
                                <td> {{ number_format($detail['total_restant'], 0, ',', ' ') }}</td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="5" class="text-center">Aucune Donnée</td>
                        </tr>
                    @endif
                    </tbody>
                </table>
            </div> <!-- end table-responsive-->
        </div>
        <!-- end card -->
    </div> <!-- end col -->
    <!-- end cardaa -->
</div> <!-- end col -->

</body>
</html>
