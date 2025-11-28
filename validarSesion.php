<?php
session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: iniciosesionF.php"); // o iniciosesionP.php según el rol
    exit;
}
?>
