<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Liste Des Épreuves</title>
</head>
<style>
    /* Table styling */
    #epreuve-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 20px;
        font-family: Arial, sans-serif;
    }

    /* Table header */
    #epreuve-table thead th {
        padding: 12px;
        text-align: left;
        font-weight: bold;
        border: 1px solid #dddddd;
    }

    /* Table body */
    #epreuve-table tbody td {
        padding: 12px;
        border: 1px solid #dddddd;
        text-align: left;
    }

    /* Table rows: even and odd */
    #epreuve-table tbody tr:nth-child(even) {
        background-color: #f2f2f2;
    }

    #epreuve-table tbody tr:nth-child(odd) {
        background-color: #ffffff;
    }

    /* Hover effect */
    #epreuve-table tbody tr:hover {
        background-color: #f1f1f1;
    }

    /* Empty table message */
    #epreuve-table tbody tr td.text-center {
        text-align: center;
        font-style: italic;
        color: #999999;
    }

    /* Aligning middle text */
    #epreuve-table tbody td, #epreuve-table tbody th {
        vertical-align: middle;
    }

    /* Responsive */
    @media screen and (max-width: 768px) {
        #epreuve-table {
            font-size: 14px;
        }
    }

</style>
<body>
<div class="container">
    <h2>Liste des modules</h2>

    <div class="card">

        <div class="card-body">
            <div class="table-responsive">
<table id="epreuve-table" class="table table-bordered align-middle mb-0">

    <thead>
    <tr>
        <th>N°</th>
        <th>Nom de l'epreuve</th>
        <th>Cours</th>
        <th>Date d'ajout</th>
    </tr>
    </thead>
    <tbody id="epreuve-tbody">

    @if ($epreuves->isEmpty())
        <tr>
            <td colspan="7" class="text-center">Aucune donnée dans le tableau</td>
        </tr>
    @else
        @foreach ($epreuves as $epreuve)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $epreuve->nom }}</td>
                <td>{{ $epreuve->cours }}</td>
                <td>{{ $epreuve->created_at->format('D, M Y') }}</td>
            </tr>
        @endforeach
    @endif
    </tbody>

</table>
            </div>
        </div>
    </div>
</div>

</body>
</html>

