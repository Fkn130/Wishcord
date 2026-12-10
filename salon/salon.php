<?php
session_start();
require_once '../config/bdd.php';

// 1. Vérifier si l'utilisateur est bien connecté
if (!isset($_SESSION['id_utili'])) {
    header('Location: ../auth/page_connexion.php');
    exit();
}
$id_utili        = $_SESSION['id_utili'];
$pseudo_connecte = $_SESSION['pseudo'] ?? '';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php require_once '../includes/nav.php'; ?>
    
</body>
</html>