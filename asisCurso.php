<?php
include("conexion.php");
session_start();

// Obtener el id_usuario del preceptor logueado
$id_usuario = isset($_SESSION["id_usuario"]) ? intval($_SESSION["id_usuario"]) : 0;
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Asistencia por Curso</title>
  <link rel="icon" type="./image/x-icon" href="logotec3.ico">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    * { box-sizing: border-box; }

    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background-color: #f0f0f0;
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
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    .acciones {
      display: flex;
      gap: 1rem;
      margin-top: 1rem;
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

    .tarjetas {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
      gap: 1.5rem;
      width: 100%;
      max-width: 1000px;
    }

    .tarjeta {
      background-color: white;
      border-radius: 8px;
      padding: 1rem;
      box-shadow: 0 0 8px rgba(0,0,0,0.05);
      display: flex;
      flex-direction: column;
      align-items: center;
      text-align: center;
    }

    .tarjeta h3 {
      margin: 0.5rem 0;
      font-size: 1.1rem;
      color: #009951;
    }

    .tarjeta p {
      margin: 0.2rem 0 1rem;
      font-size: 0.95rem;
    }

    .tarjeta button {
      margin: 0.3rem;
      padding: 0.5rem 1rem;
      background-color: #88B257;
      color: white;
      border: none;
      border-radius: 6px;
      font-size: 0.9rem;
      cursor: pointer;
    }

    .tarjeta button:hover {
      background-color: #76a64a;
    }

    .volver {
      margin-top: 2rem;
      padding: 0.6rem 1.2rem;
      background-color: #ccc;
      color: #333;
      border: none;
      border-radius: 6px;
      font-weight: bold;
      cursor: pointer;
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
    <h2>ASISTENCIA POR CURSO</h2>
  </header>

  <main>
    <div class="tarjetas">
      <?php
      // Traer solo los cursos asignados al preceptor logueado
      $sql = "SELECT c.* 
              FROM cursos c
              INNER JOIN preceptor_curso pc ON c.id_curso = pc.id_curso
              WHERE pc.id_usuario = $id_usuario
              ORDER BY c.ciclo, c.turno, c.año";
      $result = $conn->query($sql);

      if ($result && $result->num_rows > 0) {
        while ($curso = $result->fetch_assoc()) {
          echo '<div class="tarjeta">';
          echo '<h3>' . htmlspecialchars($curso["año"]) . '°' . htmlspecialchars($curso["division"]) . '</h3>';
          echo '<p>' . htmlspecialchars($curso["ciclo"]) . ' - ' . htmlspecialchars($curso["turno"]) . '</p>';
          echo '<button onclick="location.href=\'tomarAsis.php?id_curso=' . $curso["id_curso"] . '\'">Por día</button>';
          echo '<div class="acciones">';
          echo '<button onclick="location.href=\'reporte.php?id_curso=' . $curso["id_curso"] . '\'">Ver reportes</button>'; 
          echo '</div>';
          echo '</div>';
        }
      } else {
        echo "<p>No hay cursos asignados a este preceptor.</p>";
      }
      ?>
    </div>

    <button class="volver" onclick="location.href='index.html'">Volver</button>
  </main>

  <footer>
    <p>&copy; 2025 Escuela Técnica N°3139 – Salta</p>
  </footer>

</body>
</html>
