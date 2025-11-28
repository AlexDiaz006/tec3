<?php
session_start();
include("conexion.php");

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $dni = $conn->real_escape_string($_POST["usuario"]);
    $clave = $conn->real_escape_string($_POST["clave"]);

    // Buscar usuario con rol preceptor
    $sql = "SELECT id_usuario, clave 
            FROM usuarios 
            WHERE usuario = '$dni' AND rol = 'preceptor' LIMIT 1";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();

        // Verificar contraseña (debería estar hasheada con password_hash en la BD)
        if (password_verify($clave, $row["clave"])) {
            $_SESSION["id_usuario"] = $row["id_usuario"];
            $_SESSION["rol"] = "preceptor";

            header("Location: index.html");
            exit;
        } else {
            $error = "Contraseña incorrecta.";
        }
    } else {
        $error = "No se encontró un preceptor con ese DNI.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Inicio de sesión - Preceptor</title>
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
      height: 100%;
    }

    .formulario {
      flex: 1;
      background-color: white;
      padding: 3rem 2rem;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }

    .formulario h2 {
      margin-top: 0;
      color: #009951;
      font-size: 1.6rem;
    }

    label {
      margin-top: 1.2rem;
      font-weight: bold;
    }

    input[type="text"],
    input[type="password"] {
      width: 100%;
      padding: 0.6rem;
      margin-top: 0.4rem;
      border: 1px solid #ccc;
      border-radius: 4px;
    }

    .link {
      margin-top: 0.5rem;
      font-size: 0.9rem;
      color: #009951;
      text-decoration: none;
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

    .imagen {
      flex: 1;
      position: relative;
      background-image: url('./img/gueme.jpg');
      background-size: contain;
      background-repeat: no-repeat;
      background-position: center;
      background-color: #fff;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .imagen::after {
      content: "INICIAR SESIÓN INSTITUCIÓN";
      position: absolute;
      left: 50%;
      top: 75%;
      transform: translate(-50%, -50%);
      background-color: rgba(136, 178, 87, 0.9);
      color: white;
      padding: 0.6rem 1.2rem;
      border-radius: 6px;
      font-weight: bold;
      font-size: 1rem;
      white-space: nowrap;
    }

    .error {
      color: red;
      margin-top: 1rem;
      font-weight: bold;
    }

    @media (max-width: 768px) {
      main {
        flex-direction: column;
      }

      .formulario, .imagen {
        width: 100%;
        height: auto;
      }

      .imagen {
        min-height: 300px;
      }

      .imagen::after {
        top: 80%;
        font-size: 0.9rem;
      }
    }
  </style>
</head>
<body>

  <header>
    <h1>Escuela Técnica N°3139</h1>
  </header>

  <main>
    <section class="formulario" aria-labelledby="titulo-login">
      <h2 id="titulo-login">Inicio de sesión - Preceptor</h2>
      <p>Ingrese sus credenciales para acceder al sistema administrativo.</p>

      <?php if (!empty($error)) echo "<div class='error'>$error</div>"; ?>

      <form method="POST">
        <label for="usuario">Usuario (DNI)</label>
        <input type="text" id="usuario" name="usuario" autocomplete="username" required>

        <label for="clave">Contraseña</label>
        <input type="password" id="clave" name="clave" autocomplete="current-password" required>

        <a href="recuperar.php" class="link">¿Olvidaste tu contraseña?</a>

        <button type="submit">Iniciar sesión</button>
      </form>
    </section>

    <aside class="imagen" aria-hidden="true"></aside>
  </main>

  <footer>
    <p>&copy; 2025 Escuela Técnica N°3139 – Salta</p>
  </footer>

</body>
</html>
