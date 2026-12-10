<?php session_start(); ?>
<!DOCTYPE html>
<html lang="fr-FR">
<head>
    <meta charset="UTF-8">
    <title>Discord de Wish</title>
</head>
<body class="mon-element">
    <?php require_once '../includes/nav.php'; ?>

    <form method="post" action="connexion.php" class="login">
        <label for="email">Votre e-mail :</label>
        <input type="email" id="email" name="email" required placeholder="exemple@domaine.com">

        <br>
        <label for="password">mot de passe :</label>
        <input type="password" id="password" name="mdp" required placeholder="password">
        <br>

        <label for="identifiant">Pseudo :</label>
        <input type="text" id="identifiant" name="identifiant" placeholder="pseudo">
        <br>

        <button name="connect" type="submit" value="1"> se connecter </button><br>
        <button name="connect" type="submit" value="2"> créer un compte </button>
    </form>

   
        </p>
</body>
</html>
