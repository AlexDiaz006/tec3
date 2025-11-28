<?php
session_start();
include("conexion.php");

// Verificamos que el familiar esté logueado
$id_familiar = $_SESSION["id_familiar"] ?? 0;

if ($id_familiar <= 0) {
    echo "Acceso no autorizado.";
    exit;
}

// Consulta: asistencia de los hijos del familiar
$sql = "SELECT a.fecha, a.estado, e.nombre, e.apellido, e.id_estudiante AS curso
        FROM asistencias a
        INNER JOIN estudiantes e ON a.id_estudiante = e.id_estudiante
        INNER JOIN cursos c ON e.id_curso = c.id_curso
        WHERE e.id_familiar = $id_familiar
        ORDER BY a.fecha DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Asistencia de mis hijos</title>
  <link rel="icon" type="./image/x-icon" href="logotec3.ico">
  <style>
    body { font-family: 'Segoe UI', sans-serif; background:#f9f9f9; padding:2rem; }
    h1 { color:#009951; text-align:center; }
    table { width:100%; border-collapse:collapse; background:#fff; margin-top:2rem; }
    th, td { border:1px solid #ccc; padding:0.6rem; text-align:center; }
    th { background:#88B257; color:white; }
    tr:nth-child(even) { background:#f0f0f0; }
    .volver { margin-top:2rem; display:block; padding:0.6rem 1.2rem;
              background:#ccc; border:none; border-radius:6px; cursor:pointer; }
    .volver:hover { background:#bbb; }
  </style>
</head>
<body>
  <h1>Asistencia de mis hijos</h1>

  <?php if ($result && $result->num_rows > 0): ?>
    <table>
      <tr>
        <th>Fecha</th>
        <th>Estado</th>
        <th>Estudiante</th>
        <th>Curso</th>
      </tr>
      <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?= htmlspecialchars($row['fecha']) ?></td>
          <td><?= htmlspecialchars($row['estado']) ?></td>
          <td><?= htmlspecialchars($row['nombre'] . ' ' . $row['apellido']) ?></td>
          <td><?= htmlspecialchars($row['curso']) ?></td>
        </tr>
      <?php endwhile; ?>
    </table>
  <?php else: ?>
    <p style="text-align:center;">No hay registros de asistencia disponibles.</p>
  <?php endif; ?>

  <button class="volver" onclick="location.href='indexFam.html'">Volver</button>
</body>
</html>
