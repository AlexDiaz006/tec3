<?php
$servername = "localhost";
$username   = "root";   // tu usuario de MySQL
$password   = "";       // tu contraseña de MySQL
$database   = "aula";   // nombre de la BD

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

$conn->set_charset("utf8");
?>
