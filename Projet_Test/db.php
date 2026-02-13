<?php

$host = "localhost";
$user = "root";
$password = ""; // mauvaise pratique
$dbname = "test_db";

$conn = mysqli_connect($host, $user, $password, $dbname);

// aucune gestion d’erreur
?>
