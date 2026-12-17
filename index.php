<?php
session_start();

// Point d'entrée du site : on envoie chacun au bon endroit
if (isset($_SESSION['id_utili'])) {
    header('Location: messages_prives/message_prive.php');
    exit();
} else {
    header('Location: ../auth/page_connexion.php');
}
?>


