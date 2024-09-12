<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title></title>
    <style>
        /* Styles CSS pour le PDF */
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            margin: 20px;
        }

        .container {
            max-width: 100%;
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
    <h2>Liste des dépenses du {{ date('d/m/Y') }}</h2>

    <div class="card">

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered align-middle mb-0">

                    <thead>
                    <tr>
                        <th>N°</th>
                        <th>Nom</th>
                        <th>Description</th>

                        <th>Date</th>
                        <th>Formation</th>
                        <th>Prix</th>
                    </tr>
                    </thead>

                    <tbody>
                    @forelse($ressources as $key => $ressource)
                        <tr>
                            <td>{{ ++$key }}</td>
                            <td>{{ $ressource->nom }}</td>
                            <td>{{ mb_substr($ressource->Description, 0, 30) . '...' }}</td>

                            <td>{{ $ressource->created_at}}</td>
                            <td  >{{ $ressource->formation->nom }}</td>
                            <td style="width:100px" >{{  number_format( $ressource->prix, 0, ',', ' ') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">Aucune donnée dans le tableau</td>
                        </tr>
                    @endforelse
                    <tr>
                        <td colspan="5" class="text-left">Total</td>
                        <td  class="text-left">{{ number_format($sommeTotal, 0, ',', ' ')}}</td>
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
