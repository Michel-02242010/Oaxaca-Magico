<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sierra Norte</title>
    <link rel="stylesheet" href="j_SierraNorte.css">
</head>
<body>
    <div class="particulas"></div>

  <main class="contenedor-juegos">
    <header class="encabezado">
      <h1 class="titulo-principal">DESAFÍOS DE LA REGIÓN</h1>
      <p id="subtitulo-region" class="subtitulo">Elige un reto para poner a prueba tu sabiduría</p>
    </header>

    <section class="grid-compuertas">
      <!-- JUEGO 1 -->
      <article class="tarjeta-compuerta">
        <div class="interior-santuario">
          <h2>JUEGO 1</h2>
          <p class="nombre-reto">Puntería Ancestral</p>
          <p class="descripcion">Demuestra tu destreza y precisión en este primer desafío de la leyenda.</p>
         <button class="btn-destello-oax" onclick="seleccionarJuego(1)">
  <span>Jugar Reto I</span>
</button>
        </div>

        <div class="puerta izquierda"></div>
        <div class="puerta derecha"></div>

        <div class="medallon-central">
          <div class="marco-icono">🏹</div>
          <h3>JUEGO 1</h3>
        </div>
      </article>

      <!-- JUEGO 2 -->
      <article class="tarjeta-compuerta">
        <div class="interior-santuario">
          <h2>JUEGO 2</h2>
          <p class="nombre-reto">Memoria del Códice</p>
          <p class="descripcion">Ordena los sucesos y secretos ocultos dentro del pergamino sagrado.</p>
        <button class="btn-destello-oax" onclick="seleccionarJuego(2)">
  <span>Jugar Reto II</span>
</button>
        </div>

        <div class="puerta izquierda"></div>
        <div class="puerta derecha"></div>

        <div class="medallon-central">
          <div class="marco-icono">📜</div>
          <h3>JUEGO 2</h3>
        </div>
      </article>

      <!-- JUEGO 3 -->
      <article class="tarjeta-compuerta">
        <div class="interior-santuario">
          <h2>JUEGO 3</h2>
          <p class="nombre-reto">Sabiduría Oaxaqueña</p>
          <p class="descripcion">Responde los enigmas de los guardianes para completar tu misión.</p>
          <button class="btn-destello-oax" onclick="seleccionarJuego(3)">
  <span>Jugar Reto III</span>
</button>
        </div>

        <div class="puerta izquierda"></div>
        <div class="puerta derecha"></div>

        <div class="medallon-central">
          <div class="marco-icono">🔥</div>
          <h3>JUEGO 3</h3>
        </div>
      </article>
    </section>

       <footer class="barra-inferior">
      <button id="btn-regresar-mito" class="btn-destello-oax btn-secundario">
        <span> Volver al pergamino </span>
      </button>
      <button id="btn-ir-mapa" class="btn-destello-oax btn-secundario">
        <span> Ir a mapa </span>
      </button>
    </footer>

  </main>

  <script src="js/mito.js"></script>
  <script>
   const region = "sierra-norte";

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
        1: "../juegos/condoy.php", 
        2: "../juegos/mixe_orografia.php", 
        3: "../juegos/mixe_huevo.php" 
      };

      if (rutasJuegos[numero]) {
        window.location.href = rutasJuegos[numero];
      }
    }
  </script>
<script src="../js/binu.js?v=7"></script>
</body>
</html>
