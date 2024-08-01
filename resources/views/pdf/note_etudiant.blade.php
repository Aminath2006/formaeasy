<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Fiche de note</title>
    <style>
        /* Styles CSS pour le PDF */
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            margin: 5px;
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

        .table th,
        .table td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: left;
        }

        .table th {
            background-color: #f2f2f2;
        }

        .table td {
            vertical-align: top;
            /* Pour aligner verticalement le texte au sommet des cellules */
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>Fiche de note</h2>

        <table class="table">
            <thead>
                <tr>
                    <th>N°</th>
                    <th>Nom</th>
                    @foreach ($typeNotes as $typeNote)
                        <th>{{ $typeNote->name }}</th>
                    @endforeach
                    <th>Rang</th>
                    <th>Mention</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($etudiantNotes as $etudiant)
                    <tr>
                        <td>{{ $etudiant['id'] }}</td>
                        <td>{{ $etudiant['nom'] }}</td>
                        @foreach ($etudiant['note'] as $note)
                            <td>{{ $note['note'] }}</td>
                        @endforeach
                        <td>{{ $etudiant['rang'] ? $etudiant['rang']->rangs : '-' }}</td>
                        <td>{{ $etudiant['rang'] ? $etudiant['rang']->mention : '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>

</html>
