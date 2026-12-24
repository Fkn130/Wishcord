<?php
require_once '../config/bdd.php';
require_once '../includes/token.php';


$payload         = verif_token();
$id_utili        = $payload['id_utili'];
$pseudo_connecte = $payload['pseudo'];

     require_once '../includes/nav.php';

$req = $pdo->prepare('SELECT s.id_salon, s.nom FROM Salon s
INNER JOIN Utilisateur u ON s.id_salon = u.id_salon
WHERE u.id_utili = ?
ORDER BY s.nom');





?>
<!DOCTYPE html>
<html lang="fr-FR">
<head>
    <meta charset="UTF-8">
    <title>Discord de Wish</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body class="page-salon">
    <?php require_once '../includes/nav.php'; ?>

    <h1>Salon</h1>