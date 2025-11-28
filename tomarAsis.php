<?php
include("conexion.php");

$id_curso = isset($_GET["id_curso"]) ? intval($_GET["id_curso"]) : 0;
$mensaje = "";

// Guardar asistencia
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $fecha = $_POST["fecha"];
    foreach ($_POST["estado"] as $id_estudiante => $estado) {
        $estado = $conn->real_escape_string($estado);
        $id_estudiante = intval($id_estudiante);

        $sql = "INSERT INTO asistencias (id_estudiante, id_curso, fecha, estado)
                VALUES ($id_estudiante, $id_curso, '$fecha', '$estado')
                ON DUPLICATE KEY UPDATE estado='$estado'";
        $conn->query($sql);
    }
    $mensaje = "Asistencia guardada correctamente.";
}

// Obtener estudiantes del curso
$sql = "SELECT * FROM estudiantes WHERE id_curso = $id_curso ORDER BY apellido, nombre";
$result = $conn->query($sql);

// Info del curso
$cursoInfo = $conn->query("SELECT * FROM cursos WHERE id_curso = $id_curso")->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Tomar Asistencia</title>
  <link rel="icon" type="./image/x-icon" href="logotec3.ico">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    * { box-sizing: border-box; }

    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background-color: #f0f0f0;
      color: #333;
      height: 100vh;
      display: flex;
      flex-direction: column;
    }

    header {
      background-color: #88B257;
      color: white;
      padding: 1rem;
      text-align: center;
      flex-shrink: 0;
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

    footer {
      text-align: center;
      padding: 1rem;
      background-color: #eee;
      font-size: 0.9rem;
      flex-shrink: 0;
    }

    main {
      flex: 1;
      display: flex;
      flex-direction: row;
      height: calc(100vh - 140px);
      overflow: hidden;
    }

    .formulario {
      flex: 1;
      max-width: 800px;
      margin: auto;
      background-color: white;
      padding: 2rem;
      display: flex;
      flex-direction: column;
      justify-content: center;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0,0,0,0.05);
      max-height: 100%;
      overflow-y: auto;
    }

    .formulario h3 {
      margin-top: 0;
      color: #009951;
      font-size: 1.4rem;
    }

    label {
      margin-top: 1rem;
      font-weight: bold;
    }

    input[type="date"] {
      width: 100%;
      padding: 0.6rem;
      margin-top: 0.4rem;
      border: 1px solid #ccc;
      border-radius: 4px;
      background-color: white;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 1.5rem;
    }

    th, td {
      border: 1px solid #ccc;
      padding: 0.6rem;
      text-align: center;
    }

    th {
      background-color: #e0e0e0;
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

    .volver {
      margin-top: 1rem;
      background-color: #ccc;
      color: #333;
    }

    .volver:hover {
      background-color: #bbb;
    }

    .imagen {
      flex: 1;
      background-image: url('/img/gueme.jpg');
      background-size: contain;
      background-repeat: no-repeat;
      background-position: center;
      background-color: #fff;
    }

    .mensaje {
      margin-top: 1rem;
      font-weight: bold;
      color: red;
    }

    @media (max-width: 768px) {
      main {
        flex-direction: column;
        height: auto;
      }

      .formulario {
        max-width: 100%;
        border-radius: 0;
        box-shadow: none;
        max-height: none;
      }

      .imagen {
        min-height: 300px;
      }
    }
  </style>
</head>
<body>

  <header>
    <h1>Escuela Técnica N°3139</h1>
    <h2>Tomar Asistencia - 
    <?php 
    if ($cursoInfo && isset($cursoInfo["año"])) {
      echo htmlspecialchars($cursoInfo["año"]."°".$cursoInfo["division"]." ".$cursoInfo["ciclo"]." ".$cursoInfo["turno"]);
    } else {
      echo "Curso no encontrado";
    }
    ?>
    </h2>
  </header>

  <main>
    <section class="formulario" aria-labelledby="titulo-asistencia">
      <h3 id="titulo-asistencia">Registro de asistencia</h3>
      <p>Seleccione la fecha y marque el estado de cada estudiante.</p>

      <?php if (!empty($mensaje)) echo "<div class='mensaje'>$mensaje</div>"; ?>

      <form method="POST">
        <label for="fecha">Fecha</label>
        <input type="date" id="fecha" name="fecha" required>

        <table>
          <thead>
            <tr>
              <th>Nombre y Apellido</th>
              <th>Estado</th>
            </tr>
          </thead>
          <tbody>
            <?php
            if ($result->num_rows > 0) {
              while ($alumno = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>".htmlspecialchars($alumno["apellido"]).", ".htmlspecialchars($alumno["nombre"])."</td>";
                echo "<td>
                        <select name='estado[".$alumno["id_estudiante"]."]'>
                          <option value='presente'>Presente</option>
                          <option value='ausente'>Ausente</option>
                          <option value='parcial'>Parcial</option>
                        </select>
                      </td>";
                echo "</tr>";
              }
            } else {
              echo "<tr><td colspan='2'>No hay estudiantes en este curso.</td></tr>";
            }
            ?>
          </tbody>
        </table>

        <button type="submit">Guardar asistencia</button>
        <button type="button" class="volver" onclick="location.href='asisCurso.php'">Volver</button>
      </form>
    </section>

    <aside class="imagen" aria-hidden="true"></aside>
  </main>

  <footer>
    <p>&copy; 2025 Escuela Técnica N°3139 – Salta</p>
  </footer>

</body>
</html>
