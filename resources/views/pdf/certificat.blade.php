<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Certificat de Formation</title>
    <style>
        body {
            font-family: 'Georgia', serif;
            background-color: #f0f0f0;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .certificate {
            width: 945px;
            height: 600px;
            background-color: #fff;
            border: 15px solid #2f2f4f;
            padding: 30px;
            text-align: center;
            position: relative;
        }

        .certificate::before,
        .certificate::after {
            content: "";
            position: absolute;
            width: 60px;
            height: 60px;
            border: 15px solid #5b73e8;
        }

        .certificate::before {
            top: -45px;
            left: -45px;
            border-width: 0 0 15px 15px;
        }

        .certificate::after {
            bottom: -45px;
            right: -45px;
            border-width: 15px 15px 0 0;
        }

        h1 {
            font-size: 28px;
            color: #5b73e8;
            margin-bottom: 20px;
            text-transform: uppercase;
        }

        h2 {
            font-size: 40px;
            margin: 20px 0;
            font-weight: bold;
            color: #5b73e8;
        }

        .sub-text {
            font-size: 18px;
            margin-bottom: 40px;
            color: #2f2f4f;
        }

        .recipient-name {
            font-size: 50px;
            font-weight: bold;
            color: #021624;
        }

        .content {
            font-size: 16px;
            margin-top: 30px;
            color: #000000;
        }

        .table-container {
            margin-top: 50px;
        }

        table {
            width: 100%;
            margin-top: 30px;
        }

        table td {
            padding: 20px;
            text-align: center;
        }

        .signature-line {
            border-top: 2px solid #000;
            width: 250px;
            margin-bottom: 10px;
        }

        .signature-name {
            font-size: 16px;
            font-weight: bold;
        }

        .signature-title {
            font-size: 14px;
            color: #777;
        }

        .image-left {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
        }

        .image-signature {
            width: 150px;
            height: 80px;
        }

        .image-cachet {
            width: 150px;
            height: 80px;
        }

        .app-name {
            font-size: 15px;
            font-weight: bold;
            color: #5b73e8;
        }
    </style>
</head>

<body>
    <div class="certificate">
        <div style="text-align: center;">
            <img src="{{ 'data:image/png;base64,' . base64_encode(file_get_contents(public_path('storage/customize/logo/logo.png'))) }}" class="image-left" alt="Logo">
            <p class="app-name">{{ $appName }}</p>
        </div>

        <h1>Certificat de Formation</h1>
        <p class="sub-text">Le centre de formation <strong>{{ $appName }}</strong> certifie que</p>
        <h2 class="recipient-name">{{ $etudiant->nom . ' ' . $etudiant->prenom }}</h2>
        <p class="content">a suivi avec succès la formation intitulée <strong>{{ $formation->nom }}</strong>.<br>Ce certificat a été délivré en date du <strong>{{ date('d/m/Y') }}</strong>.</p>

        <div class="table-container">
            <div style="text-align: center;">
                <img src="{{ 'data:image/png;base64,' . base64_encode(file_get_contents(public_path('storage/customize/' . $customize->signature))) }}" class="image-signature" alt="Signature">
                <img src="{{ 'data:image/png;base64,' . base64_encode(file_get_contents(public_path('storage/customize/'. $customize->cachet))) }}" class="image-cachet" alt="Cachet">
            </div>
        </div>
    </div>
</body>

</html>
