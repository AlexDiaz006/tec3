<?php
include("conexion.php");
$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $dni = $conn->real_escape_string($_POST["dni"]);
    $nombre = $conn->real_escape_string($_POST["nombre"]);
    $apellido = $conn->real_escape_string($_POST["apellido"]);
    $nacimiento = $conn->real_escape_string($_POST["nacimiento"]);
    $curso = intval($_POST["curso"]);
    $division = $conn->real_escape_string($_POST["division"]);
    $turno = $conn->real_escape_string($_POST["turno"]);
    $telefono = $conn->real_escape_string($_POST["telefono"]);
    $email = $conn->real_escape_string($_POST["email"]);
    $clave = $_POST["clave"];

    if (!empty($dni) && !empty($nombre) && !empty($apellido) && !empty($curso) && !empty($division) && !empty($turno) && !empty($clave)) {
        // Crear usuario
        $hash = password_hash($clave, PASSWORD_DEFAULT);
        $sqlUsuario = "INSERT INTO usuarios (rol, usuario, clave) VALUES ('alumno', '$dni', '$hash')";
        if ($conn->query($sqlUsuario)) {
            $id_usuario = $conn->insert_id;

            // Insertar estudiante
            $sqlEstudiante = "INSERT INTO estudiantes (nombre, apellido, dni, id_familiar, id_curso) 
                              VALUES ('$nombre', '$apellido', '$dni', NULL, $curso)";
            if ($conn->query($sqlEstudiante)) {
                $mensaje = "Estudiante registrado correctamente.";
            } else {
                $mensaje = "Error al registrar estudiante: " . $conn->error;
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
  <title>Registro Escolar</title>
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
      max-width: 600px;
      margin: auto;
      background-color: white;
      padding: 2rem;
      display: flex;
      flex-direction: column;
      justify-content: flex-start;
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
    input[type="email"],
    input[type="tel"],
    input[type="password"],
    input[type="date"],
    select {
      width: 100%;
      padding: 0.6rem;
      margin-top: 0.4rem;
      border: 1px solid #ccc;
      border-radius: 4px;
      background-color: white;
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
    <h2>REGISTRO ESCOLAR</h2>
  </header>

  <main>
    <section class="formulario" aria-labelledby="titulo-registro">
      <h3 id="titulo-registro">Formulario de estudiante</h3>
      <p>Complete los datos para registrar al alumno en el sistema.</p>

      <?php if (!empty($mensaje)) echo "<div class='mensaje'>$mensaje</div>"; ?>

      <form method="POST">
        <label for="dni">DNI</label>
        <input type="text" id="dni" name="dni" autocomplete="off" required>

        <label for="nombre">Nombre</label>
        <input type="text" id="nombre" name="nombre" autocomplete="given-name" required>

        <label for="apellido">Apellido</label>
        <input type="text" id="apellido" name="apellido" autocomplete="family-name" required>

        <label for="nacimiento">Fecha de nacimiento</label>
        <input type="date" id="nacimiento" name="nacimiento">

        <label for="curso">Curso</label>
        <select id="curso" name="curso" required>
          <option value="">Seleccionar curso</option>
          <option value="1">1°</option>
          <option value="2">2°</option>
          <option value="3">3°</option>
          <option value="4">4°</option>
          <option value="5">5°</option>
          <option value="6">6°</option>
          <option value="7">7°</option>
        </select>

        <label for="division">División</label>
        <select id="division" name="division" required>
          <option value="">Seleccionar división</option>
          <option value="A">A</option>
          <option value="B">B</option>
          <option value="C">C</option>
        </select>

        <label for="turno">Turno</label>
        <select id="turno" name="turno" required>
          <option value="">Seleccionar turno</option>
          <option value="mañana">Mañana</option>
          <option value="tarde">Tarde</option>
          <option value="noche">Noche</option>
        </select>

        <label for="telefono">Teléfono de contacto</label>
        <input type="tel" id="telefono" name="telefono" autocomplete="tel">

        <label for="email">Email</label>
        <input type="email" id="email" name="email" autocomplete="email">

        <label for="clave">Contraseña</label>
        <input type="password" id="clave" name="clave" autocomplete="new-password" required>

        <button type="submit">Registrar estudiante</button>
        <button type="button" class="volver" onclick="location.href='index.html'">Volver</button>
      </form>
    </section>

    <aside class="imagen" aria-hidden="true"></aside>
  </main>

