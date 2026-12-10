<?php
session_start();
require_once '../config/bdd.php';

$bouton   = $_POST['connect'] ?? '';
$email    = trim($_POST['email'] ?? '');
$password = $_POST['mdp'] ?? '';

if ($bouton == 1) {
    //connexion
    $req = $pdo->prepare('SELECT id_utili, identifiant, mdp_hash FROM Utilisateur WHERE mail = ?');
    $req->execute([$email]);
    $user = $req->fetch();

    if ($user && password_verify($password, $user['mdp_hash'])) {
        session_regenerate_id(true);
        $_SESSION['id_utili'] = $user['id_utili'];
        $_SESSION['pseudo']   = $user['identifiant'];
        header('Location: ../messages_prives/message_prive.php');
    } else {
        header('Location: page_connexion.php?erreur=connexion');
    }
    exit();

} else {
    // creation de compte
    $identifiant = trim($_POST['identifiant'] ?? '');

    if ($identifiant === '' || $email === '' || $password === '') {
        header('Location: page_connexion.php?erreur=champs');
        exit();
    }

    $req = $pdo->prepare('SELECT COUNT(*) FROM Utilisateur WHERE mail = ? OR identifiant = ?');
    $req->execute([$email, $identifiant]);
    if ($req->fetchColumn() > 0) {
        header('Location: page_connexion.php?erreur=deja_pris');
        exit();
    }

    $req = $pdo->prepare('INSERT INTO Utilisateur (identifiant, mail, mdp_hash) VALUES (?, ?, ?)');
    $req->execute([$identifiant, $email, password_hash($password, PASSWORD_DEFAULT)]);

    session_regenerate_id(true);
    $_SESSION['id_utili'] = $pdo->lastInsertId();
    $_SESSION['pseudo']   = $identifiant;
    header('Location: ../messages_prives/message_prive.php');
    exit();
}
?>
