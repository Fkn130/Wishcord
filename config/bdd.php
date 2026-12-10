<?php
$host = "localhost";
$user = "root";
$pwd = "";
$schema = "wishcord";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$schema;charset=utf8mb4", $user, $pwd);
} catch (PDOException $e) {
    die("Erreur : " . $e->getMessage());
}
// ilias il aime les bite
?>
