<?php
require_once '../config/bdd.php';
require_once '../includes/token.php';


$payload         = verif_token();
$id_utili        = $payload['id_utili'];
$pseudo_connecte = $payload['pseudo'];

     require_once '../includes/nav.php';


