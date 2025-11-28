<?php
session_start();
include("conexion.php");

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $dni = $conn->real_escape_string($_POST["dni"]);
    $clave = $conn->real_escape_string($_POST["clave"]);

    // Buscar usuario con rol familiar
    $sql = "SELECT u.id_usuario, u.clave, f.id_familiar 
            FROM usuarios u
            INNER JOIN familiares f ON u.id_usuario = f.id_usuario
            WHERE f.dni = '$dni' AND u.rol = 'familiar' LIMIT 1";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();

        // Verificar contraseña (en la BD debería estar hasheada con password_hash)
        if (password_verify($clave, $row["clave"])) {
            $_SESSION["id_usuario"] = $row["id_usuario"];
            $_SESSION["id_familiar"] = $row["id_familiar"];
            $_SESSION["rol"] = "familiar";

            header("Location: indexFam.html");
            exit;
        } else {
            $error = "Contraseña incorrecta.";
        }
    } else {
        $error = "No se encontró un familiar con ese DNI.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Inicio de sesión - Familiar</title>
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
      max-width: 500px;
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
      background-image: url('./img/gueme.jpg');
      background-size: contain;
      background-repeat: no-repeat;
      background-position: center;
      background-color: #fff;
    }

    .error {
      color: red;
      margin-top: 1rem;
      font-weight: bold;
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
    <h2>INICIO DE SESIÓN - FAMILIAR</h2>
  </header>

  <main>
    <section class="formulario" aria-labelledby="titulo-login">
      <h3 id="titulo-login">Acceso al sistema</h3>
      <p>Ingrese sus credenciales para acceder al sitio.</p>

      <?php if (!empty($error)) echo "<div class='error'>$error</div>"; ?>

      <form method="POST">
        <label for="dni">DNI</label>
        <input type="text" id="dni" name="dni" autocomplete="username" required>

        <label for="clave">Contraseña</label>
        <input type="password" id="clave" name="clave" autocomplete="current-password" required>

        <a href="recuperar.php" class="link">¿Olvidaste tu contraseña?</a>

        <button type="submit">Iniciar sesión</button>
      </form>

      <button class="volver" onclick="location.href='entrada.html'">Volver</button>
    </section>

    <aside class="imagen" aria-hidden="true"></aside>
  </main>

  <footer>
    <p>&copy; 2025 Escuela Técnica N°3139 – Salta</p>
  </footer>

</body>
</html>
