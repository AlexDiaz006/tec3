<?php
include("conexion.php");
$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $dni = $conn->real_escape_string($_POST["dni"]);
    $nombre = $conn->real_escape_string($_POST["nombre"]);
    $apellido = $conn->real_escape_string($_POST["apellido"]);
    $email = $conn->real_escape_string($_POST["email"]);
    $telefono = $conn->real_escape_string($_POST["telefono"]);
    $clave = $_POST["clave"];

    if (!empty($dni) && !empty($nombre) && !empty($apellido) && !empty($email) && !empty($clave)) {
        // Crear usuario
        $hash = password_hash($clave, PASSWORD_DEFAULT);
        $sqlUsuario = "INSERT INTO usuarios (rol, usuario, clave) VALUES ('familiar', '$dni', '$hash')";
        if ($conn->query($sqlUsuario)) {
            $id_usuario = $conn->insert_id;

            // Insertar familiar
            $sqlFamiliar = "INSERT INTO familiares (nombre, apellido, dni, email, telefono, id_usuario) 
                            VALUES ('$nombre', '$apellido', '$dni', '$email', '$telefono', $id_usuario)";
            if ($conn->query($sqlFamiliar)) {
                $mensaje = "Familiar registrado correctamente.";
            } else {
                $mensaje = "Error al registrar familiar: " . $conn->error;
            }
        } else {
            $mensaje = "Error al crear usuario: " . $conn->error;
        }
    } else {
        $mensaje = "Complete todos los campos obligatorios.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Registro de Familiar</title>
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
    input[type="email"],
    input[type="tel"],
    input[type="password"] {
      width: 100%;
      padding: 0.6rem;
      margin-top: 0.4rem;
      border: 1px solid #ccc;
      border-radius: 4px;
    }

    .link {
      margin-top: 1rem;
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
      background-image: url('/img/gueme.jpg');
      background-size: contain;
      background-repeat: no-repeat;
      background-position: center;
      background-color: #fff;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .mensaje {
      margin-top: 1rem;
      font-weight: bold;
      color: red;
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
    }
  </style>
</head>
<body>

  <header>
    <h1>Escuela Técnica N°3139</h1>
    <h2>REGISTRO FAMILIAR</h2>
  </header>

  <main>
    <section class="formulario" aria-labelledby="titulo-registro">
      <h3 id="titulo-registro">Formulario de familiar</h3>
      <p>Complete los datos para registrar al familiar en el sistema.</p>

      <?php if (!empty($mensaje)) echo "<div class='mensaje'>$mensaje</div>"; ?>

      <form method="POST">
        <label for="dni">DNI</label>
        <input type="text" id="dni" name="dni" autocomplete="off" required>

        <label for="nombre">Nombre</label>
        <input type="text" id="nombre" name="nombre" autocomplete="given-name" required>

        <label for="apellido">Apellido</label>
        <input type="text" id="apellido" name="apellido" autocomplete="family-name" required>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" autocomplete="email" required>

        <label for="telefono">Teléfono</label>
        <input type="tel" id="telefono" name="telefono" autocomplete="tel">

        <label for="clave">Contraseña</label>
        <input type="password" id="clave" name="clave" autocomplete="new-password" required>

        <button type="submit">Registrarse</button>
      </form>

      <a href="iniciosesionF.php" class="link">¿Ya tienes una cuenta? Inicia sesión</a>
    </section>

    <aside class="imagen" aria-hidden="true"></aside>
  </main>

  <footer>
    <p>&copy; 2025 Escuela Técnica N°3139 – Salta</p>
  </footer>

</body>
</html>
