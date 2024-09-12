<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Cours ajoutés au module</title>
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
    <h2>Liste des modules</h2>

    <div class="card">

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered align-middle mb-0">

                    <thead>
                    <tr>
                        <th>N°</th>
                        <th>Nom</th>

                        <th>Prix</th>
                    </tr>
                    </thead>
                    <tbody>
                    @if ($modules->isEmpty())
                        <tr>
                            <td colspan="4" class="text-center">Aucune donnée dans le tableau</td>
                        </tr>
                    @else
                        @foreach ($modules as $key => $module)
                            <tr>
                                <td>{{ ++$key }}</td>
                                <td>{{ $module->nom }}</td>
{{--                                <td>--}}
{{--                                    @if ($module->formation_module->isEmpty())--}}
{{--                                        <span--}}
{{--                                            class="badge bg-secondary">Aucun Cours associé au module</span>--}}
{{--                                    @else--}}
{{--                                        @foreach ($module->formation_module as $fmc)--}}
{{--                                            @if($fmc->formationModuleCours->isEmpty())--}}
{{--                                                <span class="badge bg-secondary">Aucun Cours associé au module</span>--}}
{{--                                            @else--}}
{{--                                                @foreach ($fmc->formationModuleCours as $fmcc)--}}
{{--                                                    <span--}}
{{--                                                        class="badge bg-info">{{ $fmcc->cours->nom }}--}}
{{--                                                                    </span>--}}
{{--                                                @endforeach--}}
{{--                                            @endif--}}
{{--                                        @endforeach--}}
{{--                                    @endif--}}
{{--                                </td>--}}
                                <td>{{ number_format( $module->prix, 0, ',', ' ') }} FCFA </td>

                            </tr>
                        @endforeach
                    @endif
                    </tbody>
                </table>
            </div> <!-- end table-responsive-->
        </div>
    </div>
    <!-- end cardaa -->
</div> <!-- end col -->

</body>
</html>
