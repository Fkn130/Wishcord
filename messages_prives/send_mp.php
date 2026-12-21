<?php
require_once '../config/bdd.php';
require_once '../includes/token.php';

$payload  = verif_token();
$id_utili = $payload['id_utili'];

$id_destinataire = (int)($_POST['destinataire'] ?? 0);
$message         = trim($_POST['message'] ?? '');


if ($message !== '' && $id_destinataire !== (int)$id_utili) {

    
    $req = $pdo->prepare('SELECT 1 FROM Utilisateur WHERE id_utili = ?');
    $req->execute([$id_destinataire]);

    
    if ($req->fetch()) {
        $req = $pdo->prepare('INSERT INTO Message (contenu, id_expediteur, id_destinataire) VALUES (?, ?, ?)');
        $req->execute([$message, $id_utili, $id_destinataire]);
    }
}


header('Location: message_prive.php');
exit();
?>
