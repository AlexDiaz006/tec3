<?php
session_start();
include("conexion.php");

$mensaje = "";
$id_usuario = isset($_GET["id_usuario"]) ? intval($_GET["id_usuario"]) : 0;
$token = $_GET["token"] ?? "";
$valido = false;

// Validar token
if ($id_usuario && $token) {
    $sql = "SELECT * FROM recuperar_tokens 
            WHERE id_usuario = $id_usuario 
              AND token = '$token' 
              AND expira > NOW() LIMIT 1";
    $result = $conn->query($sql);
    if ($result && $result->num_rows > 0) {
        $valido = true;
    } else {
        $mensaje = "El enlace de recuperación no es válido o ya expiró.";
    }
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && $valido) {
    $nueva = $_POST["nueva"];
    $repetir = $_POST["repetir"];

    if ($nueva === $repetir && !empty($nueva)) {
        $hash = password_hash($nueva, PASSWORD_DEFAULT);
        $sql = "UPDATE usuarios SET clave = '$hash' WHERE id_usuario = $id_usuario";
        if ($conn->query($sql)) {
            $conn->query("DELETE FROM recuperar_tokens WHERE id_usuario = $id_usuario");
            $mensaje = "Contraseña actualizada correctamente.";
            // Opcional: redirigir después de éxito
            // header("Location: login.php?exito=1");
            // exit;
        } else {
            $mensaje = "Error al actualizar la contraseña.";
        }
    } else {
        $mensaje = "Las contraseñas no coinciden o están vacías.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Nueva contraseña - Familiar</title>
  <link rel="icon" type="./image/x-icon" href="logotec3.ico">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    * { box-sizing: border-box; }

    html, body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background-color: #f0f0f0;
      color: #333;
      height: 100%;
      overflow-y: auto;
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

    footer {
      text-align: center;
      padding: 1rem;
      background-color: #eee;
      font-size: 0.9rem;
    }

    main {
      display: flex;
      flex-direction: row;
      min-height: calc(100vh - 140px);
    }

    .formulario {
      flex: 1;
      max-width: 500px;
      margin: auto;
      background-color: white;
      padding: 2rem;
      display: flex;
      flex-direction: column;
      justify-content: center;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0,0,0,0.05);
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

    input[type="password"] {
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
      padding: 0.8rem;
      border-radius: 6px;
      background-color: #ffe0e0;
      color: #c62828;
    }

    @media (max-width: 768px) {
      main {
        flex-direction: column;
      }

      .formulario {
        max-width: 100%;
        border-radius: 0;
        box-shadow: none;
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
    <h2>NUEVA CONTRASEÑA - FAMILIAR</h2>
  </header>

  <main>
    <section class="formulario" aria-labelledby="titulo-nueva">
      <h3 id="titulo-nueva">Actualice su contraseña</h3>
      <p>Ingrese y confirme su nueva contraseña para continuar.</p>

      <?php if (!empty($mensaje)) echo "<div class='mensaje'>$mensaje</div>"; ?>

      <?php if ($valido): ?>
        <form method="POST">
          <label for="nueva">Ingrese su nueva contraseña</label>
          <input type="password" id="nueva" name="nueva" autocomplete="new-password" required>

          <label for="repetir">Repita su contraseña</label>
          <input type="password" id="repetir" name="repetir" autocomplete="new-password" required>

          <button type="submit">Confirmar</button>
        </form>
      <?php else: ?>
        <p><em>No se puede mostrar el formulario. Verificá que el enlace sea válido o solicitá uno nuevo.</em></p>
      <?php endif; ?>

      <button class="volver" onclick="location.href='entrada.html'">Volver</button>
    </section>

    <aside class="imagen" aria-hidden="true"></aside>
  </main>

  <footer>
    <p>&copy; 2025 Escuela Técnica N°3139 – Salta</p>
  </footer>

</body>
</html>
