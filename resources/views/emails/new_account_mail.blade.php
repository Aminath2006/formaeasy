<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta charset="utf-8">
  </head>
  <body>
    <h2>Mot de passe de votre Compte <i>hougniLab</i></h2>
    <p>Cher M/Mme {{ $account['name'] }} Félicitation pour la création de votre compte Chez HougniLab</p>
    <ul>
      <li><strong>Email</strong> : {{ $account['email'] }}</li>
      <li><strong>Mot de Passe</strong> : {{ $account['password'] }}</li>
    </ul>
  </body>
</html>
