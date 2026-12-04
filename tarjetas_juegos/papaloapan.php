<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Papaloapan</title>
    <link rel="stylesheet" href="j_Papaloapan.css">
</head>
<body>
    <div class="particulas"></div>

  <main class="contenedor-juegos">
    <header class="encabezado">
      <h1 class="titulo-principal">DESAFÍOS DE LA REGIÓN</h1>
      <p id="subtitulo-region" class="subtitulo">Elige un reto para poner a prueba tu sabiduría</p>
    </header>

    <section class="grid-juegos">
      <!-- JUEGO 1 -->
      <article class="tarjeta-juego">
        <div class="marco-icono">🏹</div>
        <h2>JUEGO 1</h2>
        <p class="nombre-reto">Puntería Ancestral</p>
        <p class="descripcion">Demuestra tu destreza y precisión en este primer desafío de la leyenda.</p>
        <button class="btn-oaxaca btn-destacado" onclick="seleccionarJuego(1)">Jugar Reto I</button>
      </article>

      <!-- JUEGO 2 -->
      <article class="tarjeta-juego">
        <div class="marco-icono">📜</div>
        <h2>JUEGO 2</h2>
        <p class="nombre-reto">Memoria del Códice</p>
        <p class="descripcion">Ordena los sucesos y secretos ocultos dentro del pergamino sagrado.</p>
        <button class="btn-oaxaca btn-destacado" onclick="seleccionarJuego(2)">Jugar Reto II</button>
      </article>

      <!-- JUEGO 3 -->
      <article class="tarjeta-juego">
        <div class="marco-icono">🔥</div>
        <h2>JUEGO 3</h2>
        <p class="nombre-reto">Sabiduría Oaxaqueña</p>
        <p class="descripcion">Responde los enigmas de los guardianes para completar tu misión.</p>
        <button class="btn-oaxaca btn-destacado" onclick="seleccionarJuego(3)">Jugar Reto III</button>
      </article>
    </section>

    <footer class="barra-inferior">
      <button id="btn-regresar-mito" class="btn-oaxaca">Volver al pergamino</button>
      <button id="btn-ir-mapa" class="btn-oaxaca">Ir a mapa</button>
    </footer>
  </main>

  <script src="js/mito.js"></script>
  <script>
    const region = "papaloapan";

    if (typeof MITOS !== "undefined" && MITOS[region]) {
      document.getElementById("subtitulo-region").textContent =
        `Región: ${MITOS[region].nombre} — Elige tu desafío`;
    }
  
    document.getElementById("btn-regresar-mito").addEventListener("click", () => {
      window.location.href = `../MapaPlataforma/Narracion-Mixteca/index.html?region=${encodeURIComponent(region)}`;
    });

    document.getElementById("btn-ir-mapa").addEventListener("click", () => {
      window.location.href = "../MapaPlataforma/OaxacaMagico/index.html";
    });

    function seleccionarJuego(numero) {
     
      const rutasJuegos = {
        1: "../juegos/cuenca_mosaico.php", 
        2: "../juegos/cuenca_platanar.php", 
        3: "../juegos/cuenca_ritmo.php" 
      };

      if (rutasJuegos[numero]) {
        window.location.href = rutasJuegos[numero];
      }
    }
  </script>

</body>
</html>

