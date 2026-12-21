<!DOCTYPE html>
<html lang="fr-FR">
<head>
    <meta charset="UTF-8">
    <title>Discord de Wish</title>
    <link rel="stylesheet" href="../css/page.css">
</head>
<body class="mon-element">
    <?php require_once '../includes/nav.php'; ?>

    <form method="post" action="connexion.php" class="login">
        <label for="email">Votre email :</label>
        <input type="email" id="email" name="email" required placeholder="exemple@gmail.com">

        <br>
        <label for="password">Votre mot de passe :</label>
        <input type="password" id="password" name="mdp" required placeholder="votre mot de passe de baka">
        <br>

        <label for="identifiant">Pseudo (seulement pour crée un compte) :</label>
        <input type="text" id="identifiant" name="identifiant" placeholder="un pseudo">
        <br>

        <button name="connect" type="submit" value="1"> se connecter </button>
        <br>
        <button name="connect" type="submit" value="2"> crée un compte </button>
    </form>


</body>
</html>
