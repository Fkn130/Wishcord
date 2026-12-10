<?php
session_start();
?>
<!DOCTYPE html>
<html lang="fr-FR">
<head>
    <meta charset="UTF-8">
</head>
<body>
    <h1>Accueil</h1>
    <?php require_once '../includes/nav.php';?>
    <div style="text-align: center; margin-top: 20px;">
        <p>Veuillez vous connecter pour accéder à votre space client.</p>
    </div>
    <div style="text-align: center; margin-top: 20px;">
        <a href="../auth/connexion.php">
            <button type="button">Connexion</button>
        </a>
    </div>
</body>
</html>
<?php
// Point d'entrée du site : on envoie chacun au bon endroit
if (isset($_SESSION['id_utili'])) {
    header('Location: messages_prives/message_prive.php');
} else {
    header('Location: auth/page_connexion.php');
}
exit();
?>
