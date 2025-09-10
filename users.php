<?php
include 'entete.php';


?>




<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription</title>
</head>
<body>

    <h2>Inscription</h2>
    <form method="POST" action="">
        <div>
            <label for="username">Nom d'utilisateur</label>
            <input type="text" name="username" id="username" required>
        </div>


        <div>
            <label for="password">Mot de passe</label>
            <input type="password" name="password" id="password" required>
        </div>

        <div>
            <button type="submit">S'inscrire</button>
        </div>
    </form>

</body>
</html>
<?php
include 'pied.php';
?>