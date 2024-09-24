<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de Résultats</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            padding: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        thead th {
            /*background-color: #4CAF50;*/
            /*color: white;*/
            font-weight: bold;
            text-align: left;
            padding: 8px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: center;
        }

        /*tr:nth-child(even) {*/
        /*    background-color: #f9f9f9;*/
        /*}*/

        td[rowspan] {
            text-align: left;
        }

        tbody tr:last-child td {
            text-align: right;
            font-weight: bold;
        }
    </style>
    <style>
        .image{
            height:40px;
        }
        .header-table {
            border: none;
            width: 100%;
        }
        .header-table td {
            width: 50%;
            border: none;
        }
    </style>
</head>
<body>
<table class="header-table">
    <tr>
        <td style="text-align: left;" >
            <img  src="{{'data:image/png;base64,'.base64_encode(file_get_contents(public_path('storage/customize/logo/logo.png')))}}"
                  class="image" alt="Logo">
        </td>
        <td style="text-align: center;">
            <p>Centre de formation Hougni-Lab <br>Tel:60381016/46858499 </p>
        </td>
        <td style="text-align: right;">
            <img src="{{'data:image/png;base64,'.base64_encode(file_get_contents(public_path('storage/customize/logo/logo.png')))}}"
                 class="image" alt="Avatar">
        </td>
    </tr>
</table>
<div>
    <hr>
</div>
<div>
    <h3 style=" text-align: center;margin-top: 10px " > <span style="border-bottom: solid 2px;">{{$bulletin->nom}}</span> </h3>
</div>

<div class="" style="margin-bottom: 2px; margin-top: 10px " >
    <p> <strong>Nom: </strong> {{$etudiant->nom}}  {{$etudiant->prenom }}   </p>
    <p><strong>Formation:  </strong> {{$formation->nom}}  </p>
    <p> <strong>Module: </strong> {{$module->nom}} </p>
</div>
<table style="margin-top: 10px" >
    <thead>
    <tr>
        <th>Unité d'Enseignement (UE)</th>
        <th>Élément Constitutifs Unité d'Enseignement (ECUE)</th>
        <th>Crédit</th>
        <th>Note /20</th>
        <th>Moyenne</th>
        <th>Résultat</th>
        <th>Session</th>
    </tr>
    </thead>
    <tbody>
    @foreach ($dataUes as $ue)
        <tr>
            <td rowspan="{{ count($ue['cours']) }}">{{ $ue['ueNom'] }}</td>
            @foreach ($ue['cours'] as $index => $cour)
                @if ($index === 0)
                    <td>{{ $cour['fmc'] }}</td>
                    <td>{{ $cour['coefficients'] }}</td>
                    <td>{{ $cour['note'][0]['note'] ?? '-' }}</td>
                    <td rowspan="{{ count($ue['cours']) }}">{{ $ue['moyenne'] }}</td>
                    <td rowspan="{{ count($ue['cours']) }}">{{ $ue['etat'] }}</td>
                    <td rowspan="{{ count($ue['cours']) }}">Normale 2023</td>
        @else
            <tr>
                <td>{{ $cour['fmc'] }}</td>
                <td>{{ $cour['coefficients'] }}</td>
                <td>{{ $cour['note'][0]['note'] ?? '-' }}</td>
            </tr>
            @endif
            @endforeach
            </tr>
            @endforeach

            <tr>
                    <td colspan="2">Bilan Semestriel</td>
                    <td colspan="5">{{ $decisionJury }}</td>
                </tr>
    </tbody>
</table>

<div>
    <div style="margin-top: 20px; text-align: center;">
        <img
            src="{{'data:image/png;base64,'.base64_encode(file_get_contents(public_path('dashboard/images/signature/sig.png')))}}"
            alt="signature" style="height: 130px; margin-right: 10px;">
        <img
            src="{{'data:image/png;base64,'.base64_encode(file_get_contents(public_path('dashboard/images/signature/cachet.png')))}}"
            alt="cachet" style="height: 130px;">
    </div>
    <p style="text-align: center;">
        <span style="border-bottom: solid 2px;">Le directeur : Hougni Issiaka</span>
    </p>

    <p style="text-align: center;">
        Le {{ date('Y M D') }}
    </p>
</div>
</body>
</html>
