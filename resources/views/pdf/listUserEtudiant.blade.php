<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Liste Des Épreuves</title>
</head>
<style>
    /* Table styling */
    #etudiant-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 20px;
        font-family: Arial, sans-serif;
    }

    /* Table header */
    #etudiant-table thead th {
        padding: 12px;
        text-align: left;
        font-weight: bold;
        border: 1px solid #dddddd;
    }

    /* Table body */
    #etudiant-table tbody td {
        padding: 12px;
        border: 1px solid #dddddd;
        text-align: left;
    }

    /* Table rows: even and odd */
    #etudiant-table tbody tr:nth-child(even) {
        background-color: #f2f2f2;
    }

    #etudiant-table tbody tr:nth-child(odd) {
        background-color: #ffffff;
    }

    /* Hover effect */
    #etudiant-table tbody tr:hover {
        background-color: #f1f1f1;
    }

    /* Empty table message */
    #etudiant-table tbody tr td.text-center {
        text-align: center;
        font-style: italic;
        color: #999999;
    }

    /* Aligning middle text */
    #etudiant-table tbody td, #etudiant-table tbody th {
        vertical-align: middle;
    }

    /* Responsive */
    @media screen and (max-width: 768px) {
        #etudiant-table {
            font-size: 14px;
        }
    }

</style>
<body>
<div class="container">
    <h2>Liste des Utilisateurs</h2>

    <div class="card">

        <div class="card-body">

            <div class="table-responsive">
                <table id="etudiant-table" class="table table-bordered align-middle mb-0">
                    <thead>
                    <tr>
                        <th>N°</th>
                        <th>Nom complet</th>
                        <th>Email</th>
                        <th>Téléphone</th>
                        <th>Status</th>
                    </tr>
                    </thead>
                    <tbody id="list-etudiant">
                    @if ($etudiants->count() == 0)
                        <tr>
                            <td colspan="5" class="text-center">Aucune donnée dans le tableau</td>
                        </tr>
                    @else
                        @foreach ($etudiants as $etudiant)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $etudiant->nom }} {{ $etudiant->prenom }}</td>
                                <td>{{ $etudiant->user->email }}</td>
                                <td>{{ $etudiant->telephone }}</td>
                                <td class="status{{ $etudiant->id }}">
                                    @if ($etudiant->user->is_active == 1)
                                        <span class="badge h4 bg-success">Actif</span>
                                    @else
                                        <span class="badge h4 bg-danger">Inactif</span>
                                    @endif
                                </td>

                            </tr>
                        @endforeach
                    @endif
                    </tbody>
                </table>
            </div> <!-- end table-responsive-->
        </div>
    </div>
</div>
</body>
</html>
