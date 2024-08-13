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
            table-layout: fixed; /* Fixer la disposition des colonnes */
        }

        .table th, .table td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: left;
            font-size: 15px;
            overflow: hidden;
            word-wrap: break-word;
            overflow-wrap: break-word;
            white-space: normal;
            max-width: 150px; /* Limiter la largeur maximale des cellules */
        }

        .table th {
            background-color: #f2f2f2;
        }

        @media print {
            .table {
                page-break-inside: auto; /* Éviter les coupures de tableau en milieu de page */
            }
            .table thead {
                display: table-header-group; /* Garder l'en-tête de table sur chaque page */
            }
            .table tbody {
                display: table-row-group; /* Garder le corps de table sur chaque page */
            }
            .table tfoot {
                display: table-footer-group; /* Garder le pied de table sur chaque page si nécessaire */
            }
        }

        .image{
            height:40px;
        }

    </style>
    <style>
        .header-table {
            width: 100%;
        }
        .header-table td {
            width: 50%;
        }
    </style>
</head>
<body>
<div class="container">
    <table class="header-table">
        <tr>
            <td>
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

    <div class="" style="margin-bottom: 2px" >
        <p> <strong>Nom: </strong> {{$etudiant->nom}}  {{$etudiant->prenom }}   </p>
        <p><strong>Formation:  </strong> {{$formation->nom}}  </p>
        <p> <strong>Module: </strong> {{$module->nom}} </p>
    </div>

    <table style="margin-bottom: 40px"  class="table">
        <thead>
        <tr style="cursor: pointer;">
            <th>Ues</th>
            <th>Cours</th>
            <th>Crédit</th>
            @foreach($typeNotes as $typenote)
                <th>{{ $typenote->name }}</th>
            @endforeach
            <th>Résultats</th>
        </tr>
        </thead>
        <tbody>
        @foreach ($dataUes as $etudiant)
            <tr>
                <td>{{ $etudiant['ueNom'] }}</td>
                <td>
                    @foreach($etudiant['cours'] as $cour)
                        <p>{{ $cour['fmc'] }}</p>
                        @if (!$loop->last)
                            <hr>
                        @endif
                    @endforeach
                </td>
                <td>
                    @foreach($etudiant['cours'] as $cour)
                        <p>{{ $cour['coefficients'] }}</p>
                        @if (!$loop->last)
                            <hr>
                        @endif
                    @endforeach
                </td>

                @foreach($typeNotes as $index => $typenote)
                    @if (!$loop->last)
                        <td>
                            @foreach($etudiant['cours'] as $cour)
                                @php
                                    $noteValue = '-';  // Default value if note not found
                                    foreach($cour['note'] as $note) {
                                        if ($note['nom'] === $typenote->name) {
                                            $noteValue = $note['note'];
                                            break;
                                        }
                                    }
                                @endphp
                                <p>{{ $noteValue }}</p>
                                @if (!$loop->last)
                                    <hr>
                                @endif
                            @endforeach
                        </td>
                    @endif
                @endforeach

                <td>
                    <p>{{ $etudiant['moyenne'] }}</p>
                </td>
                <td>
                    <p>{{ $etudiant['etat'] }}</p>
                </td>
            </tr>
        @endforeach
        </tbody>

        <tfoot>
        <tr>
            <th colspan="7">Bilan Semestriel</th>
            <th>{{ $decisionJury }}</th>
        </tr>
        </tfoot>
    </table>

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
