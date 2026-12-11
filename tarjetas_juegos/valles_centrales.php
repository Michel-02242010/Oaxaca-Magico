<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Valles Centrales</title>
    <link rel="stylesheet" href="j_VallesCentrales.css">
</head>
<body>
    <div class="particulas"></div>

   <main class="contenedor-juegos">
    <header class="encabezado">
      <h1 class="titulo-principal">DESAFÍOS DE LA REGIÓN</h1>
      <p id="subtitulo-region" class="subtitulo">Elige un reto para poner a prueba tu sabiduría</p>
    </header>

    <!-- CONTENEDOR QUE PONE LAS 3 TARJETAS JUNTAS EN FILA -->
    <section class="grid-juegos">
      <!-- JUEGO 1 -->
      <div class="card">
        <div class="marco-icono">🏹</div>
        <h2>JUEGO 1</h2>
        <p class="nombre-reto">Puntería Ancestral</p>
        <p class="descripcion">Demuestra tu destreza y precisión en este primer desafío de la leyenda.</p>
        <button class="btn-oaxaca btn-destacado" onclick="seleccionarJuego(1)">Jugar Reto I</button>
      </div>

      <!-- JUEGO 2 -->
      <div class="card">
        <div class="marco-icono">📜</div>
        <h2>JUEGO 2</h2>
        <p class="nombre-reto">Memoria del Códice</p>
        <p class="descripcion">Ordena los sucesos y secretos ocultos dentro del pergamino sagrado.</p>
        <button class="btn-oaxaca btn-destacado" onclick="seleccionarJuego(2)">Jugar Reto II</button>
      </div>

      <!-- JUEGO 3 -->
      <div class="card">
        <div class="marco-icono">🔥</div>
        <h2>JUEGO 3</h2>
        <p class="nombre-reto">Sabiduría Oaxaqueña</p>
        <p class="descripcion">Responde los enigmas de los guardianes para completar tu misión.</p>
        <button class="btn-oaxaca btn-destacado" onclick="seleccionarJuego(3)">Jugar Reto III</button>
      </div>
    </section>

    <footer class="barra-inferior">
      <button id="btn-regresar-mito" class="btn-2">Volver al pergamino</button>
      <button id="btn-ir-mapa" class="btn-2">Ir a mapa</button>
    </footer>
  </main>


  <script src="js/mito.js"></script>
  <script>
    const region = "valles-centrales";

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
        1: "../juegos/donaji_escape.php", 
        2: "../juegos/donaji_espejos.php", 
        3: "../juegos/rompecabezas.php" 
      };

      if (rutasJuegos[numero]) {
        window.location.href = rutasJuegos[numero];
      }
    }
  </script>
  <script src="../js/binu.js?v=7"></script>
</body>
</html>

