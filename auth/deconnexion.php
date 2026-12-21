<?php
// Se déconnecter = supprimer le cookie qui contient le token
setcookie('tokenJWT', '', ['expires' => time() - 3600, 'path' => '/']);
header('Location: page_connexion.php');
exit();
?>
