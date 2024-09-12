<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Liste Des Épreuves</title>
</head>
<style>
    /* Table styling */
    #personnel-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 20px;
        font-family: Arial, sans-serif;
    }

    /* Table header */
    #personnel-table thead th {
        padding: 12px;
        text-align: left;
        font-weight: bold;
        border: 1px solid #dddddd;
    }

    /* Table body */
    #personnel-table tbody td {
        padding: 12px;
        border: 1px solid #dddddd;
        text-align: left;
    }

    /* Table rows: even and odd */
    #personnel-table tbody tr:nth-child(even) {
        background-color: #f2f2f2;
    }

    #personnel-table tbody tr:nth-child(odd) {
        background-color: #ffffff;
    }

    /* Hover effect */
    #personnel-table tbody tr:hover {
        background-color: #f1f1f1;
    }

    /* Empty table message */
    #personnel-table tbody tr td.text-center {
        text-align: center;
        font-style: italic;
        color: #999999;
    }

    /* Aligning middle text */
    #personnel-table tbody td,
    #personnel-table tbody th {
        vertical-align: middle;
    }

    /* Responsive */
    @media screen and (max-width: 768px) {
        #personnel-table {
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
                    <table id="personnel-table" class="table table-bordered align-middle mb-0">
                        <thead>
                            <tr>
                                <th>N°</th>
                                <th>Nom complet</th>
                                <th>Email</th>
                                <th>Téléphone</th>
                                <th>Rôle</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody id="list-personnel">
                            @if ($personnels->count() == 0)
                            <tr>
                                <td colspan="6" class="text-center">Aucune donnée dans le tableau</td>
                            </tr>
                            @else
                            @foreach ($personnels as $personnel)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $personnel->nom }} {{ $personnel->prenom }}</td>
                                <td>{{ $personnel->user->email }}</td>
                                <td>{{ $personnel->phone }}</td>
                                <td>
                                    @forelse ($personnel->user->roles as $role)
                                    <span class="badge h4 bg-info">{{ $role->name }}</span>
                                    @empty
                                    <span class="badge h4 bg-secondary">Aucun rôle attribué à cette
                                        utilisateur</span>
                                    @endforelse
                                </td>
                                <td class="status{{ $personnel->id }}">
                                    @if ($personnel->user->is_active == 1)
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
