<!DOCTYPE html>
<html>
<head>
    <title>Export PDF</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid rgb(83, 83, 83);
        }
        th, td {
            padding: 10px;
            text-align: left;
        }
    </style>
</head>
<body>
    <table class="table table-bordered align-middle mb-0">
        <thead>
            <tr>
                <th>N°</th>
                <th>Nom</th>
                <th>Détails</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($cours as $key => $cours)
                <tr>
                    <td>{{ ++$key }}</td>
                    <td>{{ $cours->nom }}</td>
                    <td>{{ $cours->Description }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center">Aucun cours trouvé</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
