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
    <h2>Liste des Formations</h2>

    <div class="card">


        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered align-middle mb-0">
                    <thead>
                    <tr>
                        <th>N°</th>
                        <th>Nom</th>
                        <th>Description</th>
                        <th>Date de début</th>
                        <th>Date de fin</th>
                        <th>Module</th>
                    </tr>
                    </thead>
                    <tbody>
                    @if ($formations->isEmpty())
                        <tr>
                            <td colspan="8" class="text-center">Aucune donnée dans le tableau</td>
                        </tr>
                    @else
                        @foreach ($formations as $formation)
                            <tr>
                                <td>{{ $formation->id }}</td>
                                <td>{{ $formation->nom }}</td>
                                <td>{{ mb_substr($formation->Description, 0, 25) . '...' }}</td>
                                <td>{{ $formation->date_debut }}</td>
                                <td>{{ $formation->date_fin }}</td>
                                <td class="w-25">
                                    @foreach ($formation->modules as $module)
                                        <span class="badge bg-info">{{ $module->nom }}</span>
                                    @endforeach
                                </td>

                            </tr>
                        @endforeach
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
