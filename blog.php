<?php
include("conexion.php");
session_start();

// Verificar sesión
$id_usuario = isset($_SESSION["id_usuario"]) ? intval($_SESSION["id_usuario"]) : 0;

// Guardar comentario si se envió el formulario
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $comentario = $conn->real_escape_string($_POST["comentario"]);

  if ($id_usuario > 0 && !empty($comentario)) {
    $sql = "INSERT INTO comentarios (id_usuario, contenido, fecha) 
            VALUES ($id_usuario, '$comentario', NOW())";
    $conn->query($sql);
  }
}

// Obtener comentarios con nombre del usuario
$sql = "SELECT c.contenido, c.fecha, u.usuario 
        FROM comentarios c
        INNER JOIN usuarios u ON c.id_usuario = u.id_usuario
        ORDER BY c.fecha DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Blog de la Plataforma</title>
  <link rel="icon" type="./image/x-icon" href="logotec3.ico">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
* {
  box-sizing: border-box;
}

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
  max-width: 800px;
  margin: auto;
}

.entrada {
  margin-bottom: 2rem;
}

.entrada h3 {
  color: #009951;
  margin-bottom: 0.5rem;
}

.entrada p {
  margin-bottom: 1rem;
}

.comentarios {
  margin-bottom: 2rem;
}

.comentarios h4 {
  margin-bottom: 1rem;
}

.comentario {
  background-color: #fff;
  border: 1px solid #ccc;
  border-radius: 6px;
  padding: 1rem;
  margin-bottom: 1rem;
}

.comentario strong {
  display: block;
  margin-bottom: 0.5rem;
  color: #009951;
}

form {
  display: flex;
  flex-direction: column;
  gap: 0.8rem;
}

input[type="text"],
textarea {
  width: 100%;
  padding: 0.6rem;
  border: 1px solid #ccc;
  border-radius: 4px;
  font-family: inherit;
}

button {
  padding: 0.6rem 1.2rem;
  background-color: #009951;
  color: white;
  border: none;
  border-radius: 6px;
  font-weight: bold;
  cursor: pointer;
}

button:hover {
  background-color: #007a40;
}

.volver {
  margin-top: 2rem;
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
    <h2>Blog de la Plataforma</h2>
  </header>

  <main>
    <section class="entrada">
      <h3>Última Entrada</h3>
      <p>Este espacio está destinado a recibir comentarios, sugerencias o críticas sobre el funcionamiento de la plataforma. No es obligatorio que te guste, pero sí que lo uses si tenés algo para decir.</p>
    </section>

    <section class="comentarios">
      <h4>Comentarios de usuarios:</h4>
      <?php
      if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
          echo "<div class='comentario'>";
          echo "<strong>" . htmlspecialchars($row["usuario"]) . "</strong>";
          echo "<p>" . htmlspecialchars($row["contenido"]) . "</p>";
          echo "<small>" . $row["fecha"] . "</small>";
          echo "</div>";
        }
      } else {
        echo "<p>No hay comentarios aún.</p>";
      }
      ?>
    </section>

    <?php if ($id_usuario > 0): ?>
      <form method="POST">
        <textarea name="comentario" rows="4" placeholder="Escribí tu comentario..." required></textarea>
        <button type="submit">Enviar comentario</button>
      </form>
    <?php else: ?>
      <p><em>Iniciá sesión para dejar un comentario.</em></p>
    <?php endif; ?>

    <button class="volver" onclick="location.href='entrada.html'">Volver</button>
  </main>

  <footer>
    <p>&copy; 2025 Escuela Técnica N°3139 – Salta</p>
  </footer>

</body>
</html>
