<?php
include("conexion.php");
session_start();

// Usuario al que querés generar el token
$id_usuario = 5; // reemplazá con el ID real del usuario

// Generar token aleatorio
$token = bin2hex(random_bytes(16));

// Fecha de expiración (5 minutos desde ahora)
$expira = date("Y-m-d H:i:s", strtotime("+5 minutes"));

// Borrar tokens viejos del mismo usuario (opcional, para evitar duplicados)
$conn->query("DELETE FROM recuperar_tokens WHERE id_usuario = $id_usuario");

// Insertar el nuevo token
$sql = "INSERT INTO recuperar_tokens (id_usuario, token, expira) 
        VALUES ($id_usuario, '$token', '$expira')";
if ($conn->query($sql)) {
    echo "Token generado correctamente.<br>";
    echo "Usá este enlace:<br>";
    echo "http://localhost/temple/nuevaCont.php?id_usuario=$id_usuario&token=$token";
} else {
    echo "Error al generar token: " . $conn->error;
}
?>
