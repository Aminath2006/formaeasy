<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Badge Étudiant(e)</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .card {
            width: 320px;
            height: 200px;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.2);
            padding: 15px;
            box-sizing: border-box;
            position: relative;
        }

        .header .logo {
            width: 100px;
            position: absolute;
            top: 10px;
            right: 10px;
        }

        .photo .profil {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            position: absolute;
            top: 10px;
            left: 10px;
        }

        .info {
            margin-top: 80px;
            margin-left: 80px;
        }

        .info p {
            margin: 5px 0;
        }

        .footer {
            position: absolute;
            bottom: 10px;
            left: 10px;
            width: 100%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .footer .qrcode {
            width: 50px;
        }

        .footer .izly {
            width: 30px;
        }
        .fmd {
            list-style: none;
        }
        .fait_le {
            display: flex;
            flex-direction: row;
            align-items: center;
            justify-content: flex-end;
        }
    </style>
</head>

<body>
    <div class="card">
        <h1>Carte Étudiante</h1>
        <div class="header">
            <img src="logo-univ.png" alt="Logo Université" class="logo">
        </div>
        <div class="photo">
            <img src="{{ asset('storage/images/' . $etudiant_user->photo) }}" alt="Photo Profil" class="profil">
            <p>N° maticule : {{ $etudiant_user->numero_matricule }}</p>
        </div>
        <div class="info">
            <p><strong>{{ $etudiant_user->nom }}</strong></p>
            <p><strong>{{ $etudiant_user->prenom }}</strong></p>
            <p>{{ $etudiant_user->user->email }}</p>
        </div>
        <div class="footer">
            <img src="{!! $qrcode !!}" alt="QR Code" class="qrcode">
        </div>
    </div>
    <div class="fmod">
        @foreach ($fm as $fmd)
            <li class="fmd">{{ $fmd['fm'] }}</li>
        @endforeach
    </div>
    <div class="fait_le">
        <p>Fait le {{ date('d/m/Y') }}</p>
    </div>
</body>

</html>
