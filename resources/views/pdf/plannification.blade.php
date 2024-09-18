<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Plannifications</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.6;
            color: #333;
            background-color: #fff;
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

        .header h2 {
            margin: 0;
        }

        .text-right {
            text-align: right;
        }

    </style>
</head>

<body>
    <div class="header">
        <h4>Liste des plannifications de la formation "{{ $formation->nom }}" (Du {{ $formation->date_debut }} au {{ $formation->date_fin }})</h4>
    </div>

    <table>
        <thead>
            <tr>
                <th>N°</th>
                <th>Nom (Date debut a Date fin ) </th>
                <th>Sous plannifications (Date debut a Date fin)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($plannifications as $plannification)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $plannification->nom }} (Du {{ $plannification->date_debut }} au {{ $plannification->date_fin }} ) </td>
                <td>
                    @if($plannification->sous_plannification)
                        @foreach($plannification->sous_plannification as $sous_plannification)
                            <li style="list-style-type: none">
                                {{ $sous_plannification->nom }} (Du {{ $sous_plannification->date_debut }} au {{ $sous_plannification->date_fin }} )
                            </li>
                        @endforeach
                    @else
                        Aucune sous plannification
                    @endif
                </td>

            </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>
