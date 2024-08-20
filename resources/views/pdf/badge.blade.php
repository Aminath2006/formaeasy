<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Badge Étudiant(e)</title>
    <style>
        /* Styles globaux */
        @font-face {
            font-family: 'Outfit-ExtraLight.ttf';
            src: url('public/dashboard/fonts/outfit/Outfit-ExtraLight.ttf') format('truetype');
            /* Remplace 'fonts/ma_police.ttf' par le chemin correct vers ton fichier de police */
        }

        body {
            font-family: 'Outfit-ExtraLight.ttf';
            font-size: 15px;
            width: 100%;
            height: 100vh;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .card {
            width: 75%;
            max-width: 800px;
            height: 20vh;
            margin: 0 auto;
            padding: 1%;
            background-color: transparent;
            border: 1px solid #000;
            border-radius: 10px;
            box-sizing: border-box;
            position: relative;
            overflow: hidden;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table tr,
        table td {
            border: none;
        }

        .info {
            padding-left: 0 5%;
        }

        .header {
            margin-top: 5%;
        }

        .header h4 {
            margin: 0 5px;
        }

        .header img.logo {
            width: 70px;
            margin: 2px 0;
        }

        .body {
            margin: 0 5px 0 0;
        }

        .photo img {
            width: 130px;
            height: 110px;
            border-radius: 5px;
        }

        .photo {
            text-align: left;
        }

        .info p {
            font-size: 15px;
        }

        .footer {
            text-align: center;
        }

        .footer img {
            width: 130px;
            height: 110px;
            border-radius: 5px;
        }

        .fmod {
            list-style: none;
            padding-left: 0;
            margin: 10px 0;
        }

        .fait_le {
            text-align: right;
        }

        .logoU {
            text-align: right;
        }
    </style>
</head>

<body>
    <div class="card">
        <table>
            <tr class="header">
                <td>
                    <h4>Badge Étudiant(e)</h4>
                </td>
                <td>
                </td>
                <td class="logoU">
                    <img src="{{ 'data:image/png;base64,' . base64_encode(file_get_contents(public_path('storage/customize/logo/logo.png'))) }}"
                        class="logo" alt="Logo">
                </td>
            </tr>
            <tr class="body">
                <td class="photo">
                    <img src="{{ 'data:image/png;base64,' . base64_encode(file_get_contents(public_path('storage/etudiants/' . $etudiant_user->photo))) }}"
                        alt="Photo Profil">
                </td>
                <td class="info">
                    <p>N° Matricule : {{ $etudiant_user->numero_matricule }}</p>
                    <p>Nom: {{ $etudiant_user->nom }}</p>
                    <p>Prénom: {{ $etudiant_user->prenom }}</p>
                    <p>Email: {{ $etudiant_user->user->email }}</p>
                </td>
                <td class="footer" style="text-align: right;">
                    {!! $qrcode !!}
                </td>
            </tr>
        </table>

        <ul class="fmod">
            @foreach ($fm as $fmd)
                <li>{{ $fmd['fmod'] }}</li>
            @endforeach
        </ul>

        <div class="fait_le">
            <p>Fait le {{ date('d/m/Y') }}</p>
        </div>
    </div>
</body>

</html>
