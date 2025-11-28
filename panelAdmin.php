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

// Consulta vinculando por DNI (usuario = dni)
$sql = "SELECT u.id_usuario, u.usuario, u.rol,
               COALESCE(e.nombre, f.nombre, p.nombre) AS nombre,
               COALESCE(e.apellido, f.apellido, p.apellido) AS apellido
        FROM usuarios u
        LEFT JOIN estudiantes e ON u.usuario = e.dni
        LEFT JOIN familiares f ON u.usuario = f.dni
        LEFT JOIN preceptores p ON u.usuario = p.dni
        ORDER BY u.rol, apellido, nombre";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Panel de Administración</title>
  <link rel="icon" type="./image/x-icon" href="logotec3.ico">
  <style>
    body { font-family: 'Segoe UI', sans-serif; background-color: #f9f9f9; padding: 2rem; }
    h1 { text-align: center; color: #009951; }
    table { width: 100%; border-collapse: collapse; margin-top: 2rem; }
    th, td { border: 1px solid #ccc; padding: 0.6rem; text-align: center; }
    th { background-color: #e0e0e0; }
    a { color: #009951; text-decoration: none; font-weight: bold; }
    a:hover { text-decoration: underline; }
    .acciones { margin-top: 1.5rem; text-align: center; }
    .acciones a { margin: 0 1rem; padding: 0.6rem 1.2rem; background-color: #009951; color: white; border-radius: 6px; text-decoration: none; }
    .acciones a:hover { background-color: #007a40; }
  </style>
</head>
<body>

  <h1>Panel de Administración</h1>

  <div class="acciones">
    <a href="crearUsuario.php">Agregar nuevo usuario</a>
    <a href="index.html">Volver al panel</a>
  </div>

  <table>
    <thead>
      <tr>
        <th>Usuario (DNI)</th>
        <th>Rol</th>
        <th>Nombre</th>
        <th>Apellido</th>
        <th>Acciones</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
          <td><?= htmlspecialchars($row["usuario"]) ?></td>
          <td><?= htmlspecialchars($row["rol"]) ?></td>
          <td><?= htmlspecialchars($row["nombre"]) ?></td>
          <td><?= htmlspecialchars($row["apellido"]) ?></td>
          <td>
            <a href="editarUsuario.php?id=<?= $row["id_usuario"] ?>">Editar</a> |
            <a href="eliminarUsuario.php?id=<?= $row["id_usuario"] ?>" onclick="return confirm('¿Eliminar este usuario?')">Eliminar</a>
          </td>
        </tr>
      <?php } ?>
    </tbody>
  </table>

</body>
</html>
