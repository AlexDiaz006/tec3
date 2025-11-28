<?php
session_start();
include("conexion.php");

// Tomamos el id_usuario de la sesión (el que está logueado)
$id_usuario = $_SESSION["id_usuario"] ?? 0;

if ($id_usuario > 0) {
    // Generar token aleatorio
    $token = bin2hex(random_bytes(16));

    // Expira en 5 minutos
    $expira = date("Y-m-d H:i:s", strtotime("+5 minutes"));

    // Borrar tokens viejos del mismo usuario
    $conn->query("DELETE FROM recuperar_tokens WHERE id_usuario = $id_usuario");

    // Insertar el nuevo token
    $sql = "INSERT INTO recuperar_tokens (id_usuario, token, expira) 
            VALUES ($id_usuario, '$token', '$expira')";
    if ($conn->query($sql)) {
        // Redirigir automáticamente a nuevaCont.php con el token
        header("Location: nuevaCont.php?id_usuario=$id_usuario&token=$token");
        exit;
    } else {
        echo "Error al generar token: " . $conn->error;
    }
} else {
    echo "No hay usuario en sesión.";
}
?>
