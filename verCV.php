<?php
session_start();
include("conexion.php");

// Solo permitir acceso si hay sesión activa
if (!isset($_SESSION["rol"])) {
    echo "Acceso no autorizado.";
    exit;
}

// Eliminar CV si se envió por POST
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["id_cv"])) {
    $id_cv = intval($_POST["id_cv"]);

    // Buscar ruta del archivo
    $buscar = $conn->query("SELECT ruta FROM cvs WHERE id_cv = $id_cv");
    if ($buscar && $buscar->num_rows > 0) {
        $fila = $buscar->fetch_assoc();
        $ruta = $fila["ruta"];

        // Borrar archivo físico si existe
        if (file_exists($ruta)) {
            unlink($ruta);
        }

        // Borrar registro en la BD
        $conn->query("DELETE FROM cvs WHERE id_cv = $id_cv");
    }
}

// Obtener todos los CVs
$sql = "SELECT c.id_cv, c.nombre_archivo, c.ruta, c.fecha_subida,
               f.nombre AS nombre_fam, f.apellido AS apellido_fam
        FROM cvs c
        INNER JOIN familiares f ON c.id_familiar = f.id_familiar
        ORDER BY c.fecha_subida DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>CVs subidos</title>
    <link rel="icon" type="./image/x-icon" href="logotec3.ico">
  <link rel="icon" type="image/x-icon" href="logotec3.ico">
  <style>
    body { font-family: 'Segoe UI', sans-serif; background:#f9f9f9; padding:2rem; }
    h1 { text-align:center; color:#009951; }
    table { width:100%; border-collapse:collapse; background:#fff; margin-top:2rem; box-shadow:0 0 10px rgba(0,0,0,0.05); }
    th, td { border:1px solid #ccc; padding:0.8rem; text-align:center; }
    th { background:#88B257; color:#fff; }
    tr:nth-child(even) { background:#f0f0f0; }
    a.ver { color:#009951; font-weight:bold; text-decoration:none; }
    a.ver:hover { text-decoration:underline; }
    form.eliminar { display:inline; }
    button.borrar {
      background:#c00; color:white; border:none; padding:0.4rem 0.8rem;
      border-radius:4px; cursor:pointer;
    }
    button.borrar:hover { background:#900; }
    .volver {
      margin-top:2rem; display:block; width:120px; margin-inline:auto;
      padding:0.6rem 1.2rem; background:#ccc; border:none;
      border-radius:6px; cursor:pointer;
    }
    .volver:hover { background:#bbb; }
  </style>
</head>
<body>

  <h1>CVs subidos</h1>

  <?php if ($result && $result->num_rows > 0): ?>
    <table>
      <tr>
        <th>Familiar</th>
        <th>Archivo</th>
        <th>Fecha</th>
        <th>Ver</th>
        <th>Eliminar</th>
      </tr>
      <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?= htmlspecialchars($row['nombre_fam'] . ' ' . $row['apellido_fam']) ?></td>
          <td><?= htmlspecialchars($row['nombre_archivo']) ?></td>
          <td><?= htmlspecialchars($row['fecha_subida']) ?></td>
          <td><a class="ver" href="<?= htmlspecialchars($row['ruta']) ?>" target="_blank">Ver CV</a></td>
          <td>
            <form method="post" class="eliminar" onsubmit="return confirm('¿Eliminar este CV?');">
              <input type="hidden" name="id_cv" value="<?= $row['id_cv'] ?>">
              <button type="submit" class="borrar">Eliminar</button>
            </form>
          </td>
        </tr>
      <?php endwhile; ?>
    </table>
  <?php else: ?>
    <p style="text-align:center;">No se han subido CVs aún.</p>
  <?php endif; ?>

  <button class="volver" onclick="location.href='index.html'">Volver</button>

</body>
</html>
