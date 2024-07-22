<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Emploi du temps</title>
    <base href="{{ asset('dashboard') . '/' }}">
    <link href="css/bootstrap.min.css" id="bootstrap-style" rel="stylesheet" type="text/css"/>

    <style>
        /* Styles CSS pour le PDF */
        body {
            font-family: Arial, sans-serif;
            margin-top: 40px;
            width: 100%;
        }

        .card-body {
            margin-top: 5%;
        }

        .signature-box {
            position: fixed;
            bottom: 10%; /* Distance par rapport au bas de la page */
            right: 15%; /* Distance par rapport au côté droit de la page */
            border: 3px solid #000;
            padding: 10px;
            width: 30%;
            height: 20vh;
            background-color: #fff;
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.3);
            font-size: 14px;
            /* autres styles pour la boîte de signature */
        }
        .time-box {
            position: fixed;
            bottom: 15%; /* Distance par rapport au bas de la page */
            left: 20%; /* Distance par rapport au côté droit de la page */
            padding: 10px;
            background-color: #fff;
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.3);
            font-size: 14px;
            /* autres styles pour la boîte de signature */
        }

    </style>
</head>
<body>

<div class="row justify-content-around">
    <div class="col-5">
        <img src="/storage/customize/logo/logo.png" width="40%" alt="">
    </div>

    <div class="col-3">
        <img src="./images/users/avatar-1.jpg" width="40%" alt="">
    </div>
</div>
<div class="text-center">
    <h3>HOUGNILAB</h3>
    <h5>Le Laboratoire Du Numérique</h5>
    <h1>Certificat De Formation</h1>
</div>
<div class="text-center">
    <div class="card-body">
        <p> Ce certificat atteste que M.\Mme.<strong>{{$etudiant->nom . ' ' . $etudiant->prenom }}</strong> a suivi avec
            succès la formation intitulée
            {{$formation->nom}} dispensée par <span><h6>{{$appName}}</h6></span>
        </p>
        <p>
            En reconnaissance de l'achèvement de cette formation, ce certificat est délivré à <strong>{{$etudiant->nom . ' ' . $etudiant->prenom }}</strong> le
            {{date('Y-m-d')}}.
        </p>
    </div>
</div>
<div class="signature-box">
    <div class="card">
        <div class="card-header">
            Signature
        </div>
    </div>
</div>

<div class="time-box">
    <div class="card">
        <div class="card-header">
            Le {{date('Y-m-d')}}
        </div>
    </div>
</div>
</body>
</html>
