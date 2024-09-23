<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Fond de caisse</title>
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
    <h4>Recapitulatif de la journée du comptable {{ $userName->name }}</h4>

    <div class="card">

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered align-middle mb-0">
                    <tbody id="plannification-list">
                    <tr>
                        <td>Total dépense</td>
                        <td>{{number_format($depense, 0, ',', ' ')}} </td>
                    </tr>
                    <tr>
                        <td>Total scolarité percu</td>
                        <td>{{number_format($ComptabilitersommeTotale, 0, ',', ' ')}} </td>
                    </tr>
                    <tr>
                        <td>Fond de caisse</td>
                        <td>{{number_format($fond->fond_de_caisses, 0, ',', ' ')}}  </td>
                    </tr>
                    <tr>
                        <td>Montant Total</td>
                        <td>{{number_format($montantRestant, 0, ',', ' ')}} </td>
                    </tr>
                    </tbody>
                </table>
            </div> <!-- end table-responsive-->
        </div>
    </div>
    <!-- end cardaa -->
</div> <!-- end col -->

</body>
</html>
