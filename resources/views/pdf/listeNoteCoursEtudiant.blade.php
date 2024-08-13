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
            /*margin: 10mm; /* Ajuster les marges pour l'impression */
        }

        .container {
            width: 100%;

        }

        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            table-layout: fixed;
            /* Fixer la disposition des colonnes */
        }

        .table th,
        .table td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: left;
            overflow: hidden;
            word-wrap: break-word;
            overflow-wrap: break-word;
            white-space: normal;
            max-width: 150px;
            /* Limiter la largeur maximale des cellules */
        }

        .table th {
            background-color: #f2f2f2;
        }

        @media print {
            .table {
                page-break-inside: auto;
                /* Éviter les coupures de tableau en milieu de page */
            }

            .table thead {
                display: table-header-group;
                /* Garder l'en-tête de table sur chaque page */
            }

            .table tbody {
                display: table-row-group;
                /* Garder le corps de table sur chaque page */
            }

            .table tfoot {
                display: table-footer-group;
                /* Garder le pied de table sur chaque page si nécessaire */
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <h4>Fiche de note</h4>
        <p> Formation: {{ $formation->formation_module_cours->formation_module->formation->nom }} </p>
        <p>Module: {{ $formation->formation_module_cours->formation_module->module->nom }}</p>
        <p>Cours: {{ $formation->formation_module_cours->cours->nom }}</p>

        <table class="table">
            <thead>
                <tr>
                    <th style="width: 50px;">N°</th>
                    <th style="width: 150px;">Nom</th>
                    @foreach ($typeNotes as $typeNote)
                        <th style="width: 100px;">{{ $typeNote->name }}</th>
                    @endforeach
                    <th style="width: 80px;">Rang</th>
                    <th style="width: 100px;">Mention</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($etudiantNotes as $key => $etudiant)
                    <tr>
                        <td>{{ $etudiant['id'] }}</td>
                        <td>{{ $etudiant['nom'] }}</td>
                        @foreach ($etudiant['note'] as $note)
                            <td><span>{{ $note['note'] }}</span></td>
                        @endforeach
                        <td><span>{{ $etudiant['rang'] ? $etudiant['rang']->rangs : '-' }}</span></td>
                        <td><span>{{ $etudiant['rang'] ? $etudiant['rang']->mention : '-' }}</span></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>

</html>
