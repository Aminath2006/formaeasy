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

    <div class="card">
        <div class="card-header">
            <div class="row">
                <div class="col">
                    <h2 class="card-title">Point scolarité journalier</h2>
                </div>

            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table id="personnel-table" class="table table-bordered align-middle mb-0">

                    <thead>
                    <tr>
                        <th>Etudiants</th>
                        <th>Formation</th>
                        <th>Module</th>
                        <th>Scolarité</th>
                        <th>Somme Payé</th>
                        <th>Restante</th>

                    </tr>
                    </thead>
                    <tbody>

                    @forelse ($details as $detail)
                        <tr>
                            <td>{{ $detail['etudiant'] }}</td>
                            <td>{{ $detail['formation'] }}</td>
                            <td>{{ $detail['module'] }}</td>

                            <td>{{ number_format($detail['scolarite'], 0, ',', ' ') }}</td>
                            <td>{{number_format( $detail['somme_paye'], 0, ',', ' ') }}</td>
                            <td>{{number_format( $detail['somme_restante'], 0, ',', ' ') }}</td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">Aucune donnée disponible</td>
                        </tr>
                    @endforelse

                    <tr>
                        <td colspan="5" class="text-left">Montant total perçu</td>
                        <td  class="text-left">{{ number_format($sommeTotale, 0, ',', ' ')}}</td>
                    </tr>

                    </tbody>
                </table>
            </div> <!-- end table-responsive-->
        </div>
    </div>
    <!-- end cardaa -->
</div> <!-- end col -->

</body>
</html>
