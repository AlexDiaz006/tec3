<?php
include("validarSesion.php");
include("conexion.php");

// Verificar que el usuario logueado sea preceptor
$id_usuario = $_SESSION["id_usuario"];
$verifica = $conn->query("SELECT rol FROM usuarios WHERE id_usuario = $id_usuario")->fetch_assoc();
if ($verifica["rol"] !== "preceptor") {
    echo "Acceso denegado.";
    exit;
}

$id_eliminar = isset($_GET["id"]) ? intval($_GET["id"]) : 0;
$mensaje = "";

// Obtener rol del usuario a eliminar
$sql = "SELECT rol FROM usuarios WHERE id_usuario = $id_eliminar";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $rol = $result->fetch_assoc()["rol"];

    // Eliminar primero de la tabla correspondiente
    if ($rol === "preceptor") {
        $conn->query("DELETE FROM preceptores WHERE id_usuario = $id_eliminar");
    } elseif ($rol === "familiar") {
        $conn->query("DELETE FROM familiares WHERE id_usuario = $id_eliminar");
    } elseif ($rol === "alumno") {
        $conn->query("DELETE FROM estudiantes WHERE id_usuario = $id_eliminar");
    }

    // Luego eliminar de usuarios
    if ($conn->query("DELETE FROM usuarios WHERE id_usuario = $id_eliminar")) {
        $mensaje = "Usuario eliminado correctamente.";
    } else {
        $mensaje = "Error al eliminar usuario: " . $conn->error;
    }
} else {
    $mensaje = "Usuario no encontrado.";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Eliminar Usuario</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f9f9f9;
      margin: 0;
      padding: 2rem;
      text-align: center;
    }

    h1 {
      color: #d9534f;
    }

    .mensaje {
      margin-top: 1rem;
      font-weight: bold;
      color: #333;
    }

    a {
      display: inline-block;
      margin-top: 1.5rem;
      padding: 0.6rem 1.2rem;
      background-color: #009951;
      color: white;
      border-radius: 6px;
      text-decoration: none;
    }

    a:hover {
      background-color: #007a40;
    }
  </style>
</head>
<body>

  <h1>Eliminar Usuario</h1>
  <div class="mensaje"><?= $mensaje ?></div>
  <a href="panelAdmin.php">Volver al panel</a>

</body>
</html>
