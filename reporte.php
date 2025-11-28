<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include("conexion.php");
session_start();

$id_usuario = isset($_SESSION["id_usuario"]) ? intval($_SESSION["id_usuario"]) : 0;
$id_curso = isset($_GET["id_curso"]) ? intval($_GET["id_curso"]) : 0;
$fecha = isset($_GET["fecha"]) ? $_GET["fecha"] : date("Y-m-d");

// Obtener curso sin validar preceptor
$cursoInfo = $conn->query("SELECT * FROM cursos WHERE id_curso = $id_curso")->fetch_assoc();

// Obtener estudiantes y asistencias
$sql = "SELECT e.id_estudiante, e.nombre, e.apellido,
               SUM(CASE WHEN a.estado='presente' THEN 1 ELSE 0 END) AS presentes,
               SUM(CASE WHEN a.estado='ausente' THEN 1 ELSE 0 END) AS ausentes,
               SUM(CASE WHEN a.estado='parcial' THEN 1 ELSE 0 END) AS parciales,
               COUNT(a.estado) AS total_registros
        FROM estudiantes e
        LEFT JOIN asistencias a ON e.id_estudiante = a.id_estudiante AND a.id_curso = $id_curso
        WHERE e.id_curso = $id_curso
        GROUP BY e.id_estudiante
        ORDER BY e.apellido, e.nombre";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Reporte de Asistencia</title>
  <link rel="icon" type="./image/x-icon" href="logotec3.ico">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    * { box-sizing: border-box; }

    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background-color: #f9f9f9;
      color: #333;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }

    header {
      background-color: #88B257;
      color: white;
      padding: 1rem;
      text-align: center;
    }

    header h1 {
      margin: 0;
      font-size: 1.8rem;
    }

    header h2 {
      margin: 0.5rem 0 0;
      font-size: 1.4rem;
      color: black;
      font-weight: normal;
    }

    main {
      flex: 1;
      padding: 2rem;
      max-width: 1000px;
      margin: auto;
    }

    h3 {
      color: #009951;
      margin-bottom: 1rem;
    }

    .info {
      margin-bottom: 1.5rem;
      font-size: 1rem;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 2rem;
    }

    th, td {
      border: 1px solid #ccc;
      padding: 0.6rem;
      text-align: center;
    }

    th {
      background-color: #e0e0e0;
    }

    .estado {
      font-weight: bold;
    }

    .presente { color: #4CAF50; }
    .ausente { color: #F44336; }
    .parcial { color: #FF9800; }

    .acciones {
      display: flex;
      gap: 1rem;
      flex-wrap: wrap;
    }

    .acciones button {
      padding: 0.6rem 1.2rem;
      background-color: #009951;
      color: white;
      border: none;
      border-radius: 6px;
      font-weight: bold;
      cursor: pointer;
    }

    .acciones button:hover {
      background-color: #007a40;
    }

    .volver {
      background-color: #ccc;
      color: #333;
    }

    .volver:hover {
      background-color: #bbb;
    }

    footer {
      text-align: center;
      padding: 1rem;
      background-color: #eee;
      font-size: 0.9rem;
    }
  </style>
</head>
<body>

  <header>
    <h1>Escuela Técnica N°3139</h1>
    <h2>Reporte de Asistencia</h2>
  </header>

  <main>
    <h3>Resumen del reporte</h3>
    <div class="info">
      <p><strong>Fecha:</strong> <?php echo htmlspecialchars($fecha); ?></p>
      <p><strong>Curso:</strong> 
        <?php 
        if ($cursoInfo && isset($cursoInfo["año"])) {
          echo htmlspecialchars($cursoInfo["año"]."°".$cursoInfo["division"]." - ".$cursoInfo["ciclo"]." ".$cursoInfo["turno"]);
        } else {
          echo "Curso no encontrado";
        }
        ?>
      </p>
    </div>

    <table>
      <thead>
        <tr>
          <th>Nombre y Apellido</th>
          <th>Presentes</th>
          <th>Ausentes</th>
          <th>Parciales</th>
          <th>Total registros</th>
        </tr>
      </thead>
      <tbody>
        <?php
        if ($result->num_rows > 0) {
          while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>".htmlspecialchars($row["apellido"]).", ".htmlspecialchars($row["nombre"])."</td>";
            echo "<td class='estado presente'>".$row["presentes"]."</td>";
            echo "<td class='estado ausente'>".$row["ausentes"]."</td>";
            echo "<td class='estado parcial'>".$row["parciales"]."</td>";
            echo "<td>".$row["total_registros"]."</td>";
            echo "</tr>";
          }
        } else {
          echo "<tr><td colspan='5'>No hay registros de asistencia para este curso.</td></tr>";
        }
        ?>
      </tbody>
    </table>

    <div class="acciones">
      <button class="volver" onclick="location.href='index.html'">Volver al panel</button>
      <button class="volver" onclick="location.href='asisCurso.php'">Volver a asistencia</button>
    </div>
  </main>

  <footer>
    <p>&copy; 2025 Escuela Técnica N°3139 – Salta</p>
  </footer>

</body>
</html>
