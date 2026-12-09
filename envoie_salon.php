<?php
session_start();
require_once 'bdd.php';

// 1. Vérifier si l'utilisateur est connecté
if (isset($_SESSION['id_utili']) && !empty($_POST['message']) && !empty($_POST['id_salon'])) {
    $id_auteur = $_SESSION['id_utili'];
    $id_salon = (int) $_POST['id_salon'];
    $message = trim($_POST['message']);

    //Insertion du message dans la base de données
    $req = $bdd->prepare('
        INSERT INTO Message (message, date_envoi, id_utili, id_salon) 
        VALUES (?, NOW(), ?, ?)
    ');
    $req->execute([$message, $id_auteur, $id_salon]);
     //Redirection au salon après l'insertion du message pour voir ce qu'il a envoié
    header('Location: salon.php?id_salon=' . $id_salon);
    exit();
}
//Sinon rediction vers l'accueil si la connexion échouer
header('Location: index.php');
exit();
?>