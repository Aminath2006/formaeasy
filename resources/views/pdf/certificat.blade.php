<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Emploi du temps</title>
    <base href="{{ asset('dashboard') . '/' }}">
    <style>
        /* Styles CSS pour le PDF */
        body {
            font-family: Arial, sans-serif;
            margin-top: 40px;
            width: 100%;
            text-align: center;
            position: relative;
            /* Nécessaire pour positionner les enfants absolus */
        }

        .image-left,
        .image-right {
            position: absolute;
            top: 0;
            width: 20%;
        }

        .image-left {
            left: 10%;
        }

        .image-right {
            right: 10%;
        }

        .card-body {
            margin-top: 5%;
        }

        .signature-box,
        .time-box {
            border: 3px solid #000;
            padding: 10px;
            width: 30%;
            height: 20vh;
            background-color: #fff;
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.3);
            font-size: 14px;
        }

        .signature-box {
            position: absolute;

            left: 5%;
            bottom: 10%;

        }

        .time-box {
            position: absolute;
            right: 10%;
            bottom: 5%;
            border: none;

            height: 20vh;
        }

        .text-center {
            text-align: center;
        }

        .card-header {
            font-weight: bold;
        }

        .col-5,
        .col-3 {
            flex: 0 0 auto;
            width: 40%;
        }

        .col-3 {
            width: 20%;
        }

        .col-2 {
            width: 5%;
        }

        .row {
            display: flex;
            justify-content: space-around;
            align-items: center;
        }
    </style>
</head>

<body>

    <div>
        <img src="{{ 'data:image/png;base64,' . base64_encode(file_get_contents(public_path('storage/customize/logo/logo.png'))) }}"
            class="image-left " alt="Logo">
        <img src="{{ 'data:image/png;base64,' . base64_encode(file_get_contents(public_path('dashboard/images/users/avatar-1.jpg'))) }}"
            class="image-right" alt="Avatar">
    </div>

    <div class=" text-center">
        <h3>HOUGNILAB</h3>
        <h5>Le Laboratoire Du Numérique</h5>
        <h1>Certificat De Formation</h1>
    </div>
    <div class="text-center">
        <div class="card-body">
            <p> Ce certificat atteste que M.\Mme.<strong>{{ $etudiant->nom . ' ' . $etudiant->prenom }}</strong> a suivi
                avec
                succès la formation intitulée
                {{ $formation->nom }} dispensée par <span>
                    <h5>{{ $appName }}</h5>
                </span>
            </p>
            <p>
                En reconnaissance de l'achèvement de cette formation, ce certificat est délivré à
                <strong>{{ $etudiant->nom . ' ' . $etudiant->prenom }}</strong> le
                {{ date('Y-m-d') }}.
            </p>
        </div>
    </div>
    <div class="row">
        <div class="signature-box">
            <div class="card">
                <div class="card-header">
                    Signature
                </div>
            </div>
        </div>
        <div class="">
            <img src="{{ 'data:image/png;base64,' . base64_encode(file_get_contents(public_path('dashboard/images/cachet.png'))) }}"
                alt="cacheet" class="cachet time-box">

        </div>

    </div>

    Le {{ date('Y M D') }}


</body>

</html>
