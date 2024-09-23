<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Cours associé au module</title>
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

        .table th,
        .table td {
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

        .programme-heure,
        .programme-salle {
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
        <h2>Liste des cours pour la formation {{$formation->nom}} </h2>

        <div class="card">

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered align-middle mb-0">

                        <thead>
                            <tr>
                                <th>N°</th>
                                <th>Cours</th>
                                <th colspan="0">Coefficient</th>
                                {{-- <th colspan="0">Moyenne</th> --}}

                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($coursAjoutes as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    {{ ucfirst($item['cours']->nom) }}
                                </td>
                                <td>

                                    {{ $item['coefficient']->coefficient }}
                                </td>
                                {{-- <td>
                                {{ $item['coefficient']->moyenne }}
                                </td> --}}

                            </tr>
                            @empty
                            <tr>
                                <td class="text-center" colspan="5">
                                    Aucun cours ajouté a ce module
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div> <!-- end table-responsive-->
            </div>
        </div>
        <!-- end cardaa -->
    </div> <!-- end col -->

</body>
</html>
