<?php
session_start();
require_once '../config/bdd.php';


header('Location: salon.php?id=' . $id_salon);
exit();
?>
