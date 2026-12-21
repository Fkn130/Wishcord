<?php
require_once '../config/bdd.php';
require_once '../includes/token.php';

$bouton   = $_POST['connect'] ?? '';
$email    = trim($_POST['email'] ?? '');
$password = $_POST['mdp'] ?? '';

if ($bouton == 1) {
    // ---- SE CONNECTER ----
    // Permet la connexion avec l'adresse e-mail OU l'identifiant (si le champ contient l'un ou l'autre)
    $req = $pdo->prepare('SELECT id_utili, identifiant, mdp_hash FROM Utilisateur WHERE mail = ? OR identifiant = ?');
    $req->execute([$email, $email]);
    $user = $req->fetch();

    if ($user && password_verify($password, $user['mdp_hash'])) {
        create_Token($user['id_utili'], $user['identifiant']);
        header('Location: ../messages_prives/send_mp.php');
        exit();
    }

    echo 'Identifiant/e-mail ou mot de passe incorrect.';
    exit;

} else {
    // ---- CRÉATION DE COMPTE ----
    $identifiant = trim($_POST['identifiant'] ?? '');

    // 1. Vérifier que le pseudo n'est pas vide
    if ($identifiant === '') {
        echo 'Veuillez saisir un pseudo.';
        exit;
    }

    // 2. Vérifier si l'email ou l'identifiant est déjà pris
    $req = $pdo->prepare('SELECT id_utili FROM Utilisateur WHERE mail = ? OR identifiant = ?');
    $req->execute([$email, $identifiant]);
    if ($req->fetch()) {
        echo 'Ce pseudo ou cette adresse e-mail est déjà utilisé.';
        exit;
    }

    // 3. Créer le compte
    $req = $pdo->prepare('INSERT INTO Utilisateur (identifiant, mail, mdp_hash) VALUES (?, ?, ?)');
    $req->execute([$identifiant, $email, password_hash($password, PASSWORD_DEFAULT)]);

    create_Token($pdo->lastInsertId(), $identifiant);
    header('Location: ../messages_prives/send_mp.php');
    exit();
}
?>