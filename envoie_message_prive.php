<?php
session_start();
require_once 'bdd.php'; // Centralise ta connexion PDO ici

// 1. Vérifier si l'utilisateur est connecté
if (isset($_SESSION['id_utili']) && !empty($_POST['message']) && !empty($_POST['destinataire'])) {
    $id_auteur = $_SESSION['id_utili'];
    $id_destinataire = (int) $_POST['destinataire'];
    $message = trim($_POST['message']);

    //Insertion message prive
    $req = $bdd->prepare('INSERT INTO Message (message, date_envoi, id_utili, id_utili_1) VALUES (?, NOW(), ?, ?)');
    $req->execute([$message, $id_auteur, $id_destinataire]);
}
//Redirection vers la page des messages privés
header('Location: message_prive.php');
exit();
?>