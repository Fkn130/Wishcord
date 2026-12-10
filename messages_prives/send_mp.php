<?php
session_start();
require_once '../config/bdd.php';

$id_destinataire = (int)($_POST['destinataire'] ?? 0);
$message         = trim($_POST['message'] ?? '');

// 1. Utilisateur connecté + message non vide + pas de message à soi-même
if (isset($_SESSION['id_utili']) && $message !== '' && $id_destinataire !== (int)$_SESSION['id_utili']) {

    // 2. Le destinataire doit exister
    $req = $pdo->prepare('SELECT 1 FROM Utilisateur WHERE id_utili = ?');
    $req->execute([$id_destinataire]);

    // 3. Insertion : id_salon reste NULL, c'est ce qui en fait un message privé
    if ($req->fetch()) {
        $req = $pdo->prepare('INSERT INTO Message (contenu, id_expediteur, id_destinataire) VALUES (?, ?, ?)');
        $req->execute([$message, $_SESSION['id_utili'], $id_destinataire]);
    }
}

// 4. Retour sur la page des messages privés
header('Location: message_prive.php');
exit();
?>
