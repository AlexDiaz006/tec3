<?php
include("conexion.php");
$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"]);

    // Buscar usuario por email
    $sql = "SELECT u.id_usuario 
            FROM usuarios u
            INNER JOIN familiares f ON u.id_usuario = f.id_usuario
            WHERE f.email = ? LIMIT 1";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $id_usuario = $row["id_usuario"];

        // Borrar tokens viejos de este usuario
        $conn->query("DELETE FROM recuperar_tokens WHERE id_usuario = $id_usuario");

        // Generar token único
        $token = bin2hex(random_bytes(16));
        $expira = date("Y-m-d H:i:s", strtotime("+1 hour"));

        // Guardar token en tabla recuperar_tokens
        $sqlInsert = "INSERT INTO recuperar_tokens (id_usuario, token, expira) VALUES (?, ?, ?)";
        $stmtInsert = $conn->prepare($sqlInsert);
        $stmtInsert->bind_param("iss", $id_usuario, $token, $expira);
        $stmtInsert->execute();

        // Link de recuperación
        $link = "http://localhost/nuevaCont.php?id_usuario=$id_usuario&token=$token";

        // Para pruebas mostramos el link en pantalla
        $mensaje = "Se enviaron instrucciones a tu correo. <br>Link de recuperación: <a href='$link'>$link</a>";

        // En producción deberías usar PHPMailer para enviar el correo real
        // mail($email, "Recuperar contraseña", "Haz clic en el siguiente enlace: $link");
    } else {
        $mensaje = "No se encontró un usuario con ese correo.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Recuperar contraseña</title>
  <link rel="icon" type="./image/x-icon" href="logotec3.ico">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    * { box-sizing: border-box; }
    body { margin: 0; font-family: 'Segoe UI', sans-serif; background-color: #f0f0f0; color: #333; height: 100vh; display: flex; flex-direction: column; }
    header { background-color: #88B257; color: white; padding: 1rem; text-align: center; flex-shrink: 0; }
    header h1 { margin: 0; font-size: 1.8rem; }
    header h2 { margin: 0.5rem 0 0; font-size: 1.4rem; color: black; font-weight: normal; }
    footer { text-align: center; padding: 1rem; background-color: #eee; font-size: 0.9rem; flex-shrink: 0; }
    main { flex: 1; display: flex; flex-direction: row; height: calc(100vh - 140px); overflow: hidden; }
    .formulario { flex: 1; max-width: 500px; margin: auto; background-color: white; padding: 2rem; display: flex; flex-direction: column; justify-content: center; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.05); max-height: 100%; overflow-y: auto; }
    .formulario h3 { margin-top: 0; color: #009951; font-size: 1.4rem; }
    label { margin-top: 1rem; font-weight: bold; }
    input[type="email"] { width: 100%; padding: 0.6rem; margin-top: 0.4rem; border: 1px solid #ccc; border-radius: 4px; }
    input[type="email"]:invalid { border-color: red; }
    button { margin-top: 1.5rem; padding: 0.75rem 1.5rem; background-color: #009951; color: white; border: none; border-radius: 4px; font-size: 1rem; cursor: pointer; }
    button:hover { background-color: #007a40; }
    .volver { margin-top: 1rem; background-color: #ccc; color: #333; }
    .volver:hover { background-color: #bbb; }
    .imagen { flex: 1; background-image: url('/img/gueme.jpg'); background-size: contain; background-repeat: no-repeat; background-position: center; background-color: #fff; }
    .mensaje { margin-top: 1rem; font-weight: bold; color: red; }
    @media (max-width: 768px) { main { flex-direction: column; height: auto; } .formulario { max-width: 100%; border-radius: 0; box-shadow: none; max-height: none; } .imagen { min-height: 300px; } }
  </style>
</head>
<body>

  <header>
    <h1>Escuela Técnica N°3139</h1>
    <h2>RECUPERAR CONTRASEÑA</h2>
  </header>

  <main>
    <section class="formulario" aria-labelledby="titulo-recuperar">
      <h3 id="titulo-recuperar">¿Olvidaste tu contraseña?</h3>
      <p>Ingrese su correo electrónico para recibir instrucciones de recuperación.</p>

      <?php if (!empty($mensaje)) echo "<div class='mensaje'>$mensaje</div>"; ?>

      <form method="POST">
        <label for="email">Correo electrónico</label>
        <input type="email" id="email" name="email" required placeholder="usuario@ejemplo.com">

        <button type="submit">Enviar instrucciones</button>
      </form>

      <button class="volver" onclick="location.href='iniciosesionF.php'">Volver</button>
    </section>

    <aside class="imagen" aria-hidden="true"></aside>
  </main>

  <footer>
    <p>&copy; 2025 Escuela Técnica N°3139 – Salta</p>
  </footer>

</body>
</html>
