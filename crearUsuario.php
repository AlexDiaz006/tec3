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

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $dni = $conn->real_escape_string($_POST["dni"]);
    $nombre = $conn->real_escape_string($_POST["nombre"]);
    $apellido = $conn->real_escape_string($_POST["apellido"]);
    $rol = $conn->real_escape_string($_POST["rol"]);
    $clave = $_POST["clave"];

    if (!empty($dni) && !empty($nombre) && !empty($apellido) && !empty($rol) && !empty($clave)) {
        $hash = password_hash($clave, PASSWORD_DEFAULT);

        // Insertar en usuarios
        $sqlUsuario = "INSERT INTO usuarios (rol, usuario, clave) VALUES ('$rol', '$dni', '$hash')";
        if ($conn->query($sqlUsuario)) {
            $id_usuario_nuevo = $conn->insert_id;

            // Insertar en la tabla correspondiente
            if ($rol === "preceptor") {
                $sql = "INSERT INTO preceptores (nombre, apellido, dni, id_usuario) 
                        VALUES ('$nombre', '$apellido', '$dni', $id_usuario_nuevo)";
            } elseif ($rol === "familiar") {
                $sql = "INSERT INTO familiares (nombre, apellido, dni, id_usuario) 
                        VALUES ('$nombre', '$apellido', '$dni', $id_usuario_nuevo)";
            } elseif ($rol === "alumno") {
                // Por simplicidad, lo metemos sin curso asignado
                $sql = "INSERT INTO estudiantes (nombre, apellido, dni, id_usuario, id_curso) 
                        VALUES ('$nombre', '$apellido', '$dni', $id_usuario_nuevo, NULL)";
            }

            if ($conn->query($sql)) {
                $mensaje = "Usuario creado correctamente.";
            } else {
                $mensaje = "Error al insertar en tabla de rol: " . $conn->error;
            }
        } else {
            $mensaje = "Error al crear usuario: " . $conn->error;
        }
    } else {
        $mensaje = "Complete todos los campos obligatorios.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Crear Usuario</title>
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

  <h1>Crear Usuario</h1>

  <?php if (!empty($mensaje)) echo "<div class='mensaje'>$mensaje</div>"; ?>

  <form method="POST">
    <label for="dni">DNI</label>
    <input type="text" id="dni" name="dni" required>

    <label for="nombre">Nombre</label>
    <input type="text" id="nombre" name="nombre" required>

    <label for="apellido">Apellido</label>
    <input type="text" id="apellido" name="apellido" required>

    <label for="rol">Rol</label>
    <select id="rol" name="rol" required>
      <option value="">Seleccionar rol</option>
      <option value="preceptor">Preceptor</option>
      <option value="familiar">Familiar</option>
      <option value="alumno">Alumno</option>
    </select>

    <label for="clave">Contraseña</label>
    <input type="password" id="clave" name="clave" required>

    <button type="submit">Crear usuario</button>
  </form>

  <a href="panelAdmin.php" class="volver">Volver al panel</a>

</body>
</html>
