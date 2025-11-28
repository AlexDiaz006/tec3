<?php
session_start();
include("conexion.php");

// Carpeta de imágenes
$carpeta = "img/";
$imagenes = glob($carpeta . "*.{jpg,jpeg,webp,ico}", GLOB_BRACE);
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Galería Circular</title>
  <link rel="icon" type="image/x-icon" href="logotec3.ico">
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background: #f9f9f9;
      overflow-x: hidden;
    }

    header {
      background-color: #88B257;
      color: black;
      padding: 2  rem;
      text-align: center;
    }

    header h1 {
      margin: 0;
      font-size: 1.8rem;
    }

    .carrusel {
      position: relative;
      width: 100%;
      height: 150px;
      perspective: 1000px;
      margin-top: 0.5rem;
    }

    .carrusel-inner {
      width: 100%;
      height: 100%;
      position: absolute;
      transform-style: preserve-3d;
      animation: girar 20s linear infinite;
    }

    .carrusel-item {
      position: absolute;
      top: 50%;
      left: 50%;
      transform-origin: center center;
      transform-style: preserve-3d;
    }

    .carrusel-item img {
      max-width: 180px;
      max-height: 180px;
      border-radius: 8px;
      box-shadow: 0 0 6px rgba(0,0,0,0.2);
    }

    @keyframes girar {
      from { transform: rotateY(0deg); }
      to { transform: rotateY(360deg); }
    }

    .audio-player {
      text-align: center;
      margin-top: 10rem;
    }

    .audio-player p {
      margin-top: 1rem;
      font-weight: bold;
    }

    .volver {
      margin: 3rem auto;
      display: block;
      padding: 0.6rem 1.2rem;
      background: #ccc;
      border: none;
      border-radius: 6px;
      cursor: pointer;
    }

    .volver:hover {
      background: #bbb;
    }
  </style>
</head>
<body>

<header style="background-color: #88B257; color: white; padding: 1rem; text-align: center;">
  <h1 style="margin: 0; font-size: 1rem;">Escuela Técnica N°3139</h1>
  <h2 style="margin: 0.5rem 0 0; font-size: 1.4rem; color: black; font-weight: normal;">Carrusel de imágenes</h2>
</header>


  <div class="carrusel">
    <div class="carrusel-inner">
      <?php
      $total = count($imagenes);
      $angulo = 360 / max($total, 1);
      $radio = 250;

      foreach ($imagenes as $i => $img) {
        $rotacion = $angulo * $i;
        $ajuste = (basename($img) === "gueme.jpg") ? "style='transform: scale(0.6);'" : "";
        echo "<div class='carrusel-item' style='transform: rotateY({$rotacion}deg) translateZ({$radio}px);'>
                <img src='{$img}' alt='Imagen' {$ajuste}>
              </div>";
      }
      ?>
    </div>
  </div>

  <!-- Reproductor de audio -->
  <div class="audio-player">
    <audio controls>
      <source src="./audio/MONTAGEM TOMADA (Slowed)  La vida es un carrusel.mp3" type="audio/mpeg">
      Tu navegador no soporta audio HTML5.
    </audio>
    <p>🎵 MONTAGEM TOMADA (Slowed) – La vida es un carrusel</p>
  </div>

  <button class="volver" onclick="location.href='index.html'">Volver</button>

</body>
</html>
