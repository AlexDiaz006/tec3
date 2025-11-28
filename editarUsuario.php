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

$mensaje = "";
$id_editar = isset($_GET["id"]) ? intval($_GET["id"]) : 0;

// Obtener datos actuales del usuario
$sql = "SELECT * FROM usuarios WHERE id_usuario = $id_editar";
$usuario = $conn->query($sql)->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $dni = $conn->real_escape_string($_POST["dni"]);
    $nombre = $conn->real_escape_string($_POST["nombre"]);
    $apellido = $conn->real_escape_string($_POST["apellido"]);
    $rol = $conn->real_escape_string($_POST["rol"]);
    $clave = $_POST["clave"];

    // Actualizar tabla usuarios
    if (!empty($clave)) {
        $hash = password_hash($clave, PASSWORD_DEFAULT);
        $sqlUsuario = "UPDATE usuarios SET usuario='$dni', rol='$rol', clave='$hash' WHERE id_usuario=$id_editar";
    } else {
        $sqlUsuario = "UPDATE usuarios SET usuario='$dni', rol='$rol' WHERE id_usuario=$id_editar";
    }

    if ($conn->query($sqlUsuario)) {
        // Actualizar tabla correspondiente
        if ($rol === "preceptor") {
            $sql = "UPDATE preceptores SET nombre='$nombre', apellido='$apellido', dni='$dni' WHERE id_usuario=$id_editar";
        } elseif ($rol === "familiar") {
            $sql = "UPDATE familiares SET nombre='$nombre', apellido='$apellido', dni='$dni' WHERE id_usuario=$id_editar";
        } elseif ($rol === "alumno") {
            $sql = "UPDATE estudiantes SET nombre='$nombre', apellido='$apellido', dni='$dni' WHERE id_usuario=$id_editar";
        }

        if ($conn->query($sql)) {
            $mensaje = "Usuario actualizado correctamente.";
        } else {
            $mensaje = "Error al actualizar datos de rol: " . $conn->error;
        }
    } else {
        $mensaje = "Error al actualizar usuario: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Editar Usuario</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f9f9f9;
      margin: 0;
      padding: 2rem;
    }

    h1 {
      text-align: center;
      color: #009951;
    }

    form {
      max-width: 500px;
      margin: auto;
      background: #fff;
      padding: 2rem;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }

    label {
      display: block;
      margin-top: 1rem;
      font-weight: bold;
    }

    input, select {
      width: 100%;
      padding: 0.6rem;
      margin-top: 0.4rem;
      border: 1px solid #ccc;
      border-radius: 4px;
    }

    button {
      margin-top: 1.5rem;
      padding: 0.75rem 1.5rem;
      background-color: #009951;
      color: white;
      border: none;
      border-radius: 4px;
      font-size: 1rem;
      cursor: pointer;
    }

    button:hover { background-color: #007a40; }

    .mensaje {
      text-align: center;
      margin-top: 1rem;
      font-weight: bold;
      color: red;
    }

    .volver {
      display: block;
      margin-top: 1rem;
      text-align: center;
      color: #009951;
      text-decoration: none;
    }
  </style>
</head>
<body>

  <h1>Editar Usuario</h1>

  <?php if (!empty($mensaje)) echo "<div class='mensaje'>$mensaje</div>"; ?>

  <form method="POST">
    <label for="dni">DNI</label>
    <input type="text" id="dni" name="dni" value="<?= htmlspecialchars($usuario["usuario"]) ?>" required>

    <label for="nombre">Nombre</label>
    <input type="text" id="nombre" name="nombre" required>

    <label for="apellido">Apellido</label>
    <input type="text" id="apellido" name="apellido" required>

    <label for="rol">Rol</label>
    <select id="rol" name="rol" required>
      <option value="preceptor" <?= $usuario["rol"]==="preceptor"?"selected":"" ?>>Preceptor</option>
      <option value="familiar" <?= $usuario["rol"]==="familiar"?"selected":"" ?>>Familiar</option>
      <option value="alumno" <?= $usuario["rol"]==="alumno"?"selected":"" ?>>Alumno</option>
    </select>

    <label for="clave">Nueva contraseña (opcional)</label>
    <input type="password" id="clave" name="clave">

    <button type="submit">Guardar cambios</button>
  </form>

  <a href="panelAdmin.php" class="volver">Volver al panel</a>

</body>
</html>
