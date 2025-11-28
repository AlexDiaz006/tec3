<?php
session_start();
include("conexion.php");

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre = $conn->real_escape_string($_POST["nombre"]);
    $descripcion = $conn->real_escape_string($_POST["descripcion"]);
    $id_familiar = $_SESSION["id_familiar"] ?? null; // el familiar logueado

    if ($id_familiar && isset($_FILES["archivo"])) {
        $archivo = $_FILES["archivo"];
        $nombreArchivo = basename($archivo["name"]);
        $ruta = "uploads/" . time() . "_" . $nombreArchivo;

        // Crear carpeta si no existe
        if (!is_dir("uploads")) {
            mkdir("uploads", 0777, true);
        }

        // Mover archivo
        if (move_uploaded_file($archivo["tmp_name"], $ruta)) {
            $sql = "INSERT INTO cvs (id_familiar, nombre_archivo, ruta, fecha_subida) 
                    VALUES ($id_familiar, '$nombreArchivo', '$ruta', NOW())";
            if ($conn->query($sql)) {
                $mensaje = "CV subido correctamente.";
            } else {
                $mensaje = "Error al guardar en la base de datos.";
            }
        } else {
            $mensaje = "Error al subir el archivo.";
        }
    } else {
        $mensaje = "Debe iniciar sesión como familiar para subir su CV.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Presentar CV</title>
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
      max-width: 600px;
      margin: auto;
    }

    form {
      display: flex;
      flex-direction: column;
      gap: 1rem;
      background-color: white;
      padding: 2rem;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0,0,0,0.05);
    }

    label {
      font-weight: bold;
    }

    input[type="text"],
    textarea,
    input[type="file"] {
      padding: 0.6rem;
      border: 1px solid #ccc;
      border-radius: 4px;
      font-family: inherit;
    }

    textarea {
      resize: vertical;
    }

    button {
      padding: 0.75rem 1.5rem;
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
      margin-top: 1rem;
      background-color: #ccc;
      color: #333;
    }

    .volver:hover {
      background-color: #bbb;
    }

    .mensaje {
      margin-top: 1rem;
      font-weight: bold;
      color: red;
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
    <h2>Presentar CV</h2>
  </header>

  <main>
    <?php if (!empty($mensaje)) echo "<div class='mensaje'>$mensaje</div>"; ?>

    <form method="post" enctype="multipart/form-data">
      <label for="nombre">Nombre completo</label>
      <input type="text" id="nombre" name="nombre" required>

      <label for="descripcion">Descripción breve</label>
      <textarea id="descripcion" name="descripcion" rows="4" placeholder="Contanos brevemente tu perfil..."></textarea>

      <label for="archivo">Seleccionar archivo CV</label>
      <input type="file" id="archivo" name="archivo" accept=".pdf,.doc,.docx" required>

      <button type="submit">Enviar CV</button>
      <button type="button" class="volver" onclick="location.href='entrada.html'">Volver</button>
    </form>
  </main>

  <footer>
    <p>&copy; 2025 Escuela Técnica N°3139 – Salta</p>
  </footer>

</body>
</html>
