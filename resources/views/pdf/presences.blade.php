<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Dashboard | </title>
     <!-- Bootstrap Css -->
     <link href="css/bootstrap.min.css" id="bootstrap-style" rel="stylesheet" type="text/css"/>
     <!-- Icons Css -->
     <link href="css/icons.min.css" rel="stylesheet" type="text/css"/>
     <!-- App Css-->
     <link href="css/app.min.css" id="app-style" rel="stylesheet" type="text/css"/>
     <link href="css/style.css" id="app-style" rel="stylesheet" type="text/css"/>
    <style>
        /* Styles CSS pour le PDF */
        @page {
            size: A4;
            margin: 15mm;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 10px;
            line-height: 1;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 100%;
            margin: 0 auto;
            padding: 0px;
        }

        header {
            text-align: center;
            margin-bottom: 20px;
            position: relative;
        }

        .university-logo {
            width: 100px;
            height: auto;
        }

        .university-details {
            text-align: center;
        }

        .university-name {
            font-size: 20px;
            font-weight: bold;
        }

        .university-address {
            font-size: 14px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th,
        td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }

        h3 {
            text-align: center;
            margin: 20px 0;
        }


    </style>
</head>

<body>
    <div class="container">
        <header>
            <div class="university-details">
                <div class="text-center">
                    <h3>hougni lab</h3>
                    <h5>Le Laboratoire Du Numérique</h5>
                </div>
            </div>
        </header>

        <main>
            <h2 class="text-justify text-decoration-underline">Liste de présence</h2>
            <section class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>N°</th>
                                    <th>Formation</th>
                                    <th>Module</th>
                                    <th>Cours</th>
                                    <th>Étudiant</th>
                                    <th>Date</th>
                                    <th>Statut</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($presences as $presence)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $presence->formationModuleCours->formation_module->formation->nom }}</td>
                                        <td>{{ $presence->formationModuleCours->formation_module->module->nom }}</td>
                                        <td>{{ $presence->formationModuleCours->cours->nom }}</td>
                                        <td>{{ $presence->etudiant->nom }} {{ $presence->etudiant->prenom }}</td>
                                        <td>{{ ucfirst($presence->created_at->translatedFormat('l j F Y')) }}</td>
                                        <td>
                                            @if ($presence->statut === 0)
                                                <span class="badge badge-danger">Absent(e)</span>
                                            @else
                                                <span class="badge badge-success">Présent(e)</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div> <!-- end table-responsive -->
                </div>
            </section>
        </main>
    </div> <!-- end container -->
</body>

</html>
