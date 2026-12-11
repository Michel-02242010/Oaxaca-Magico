<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Itsmo</title>
    <link rel="stylesheet" href="j_Itsmo.css">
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
        <div class="tarjeta-inner">
          <!-- Cara visible al inicio (con borde iluminado giratorio) -->
          <div class="cara-trasera">
            <div class="contenido-trasero">
              <div class="marco-icono">🏹</div>
              <h2>JUEGO 1</h2>
              <p class="nombre-reto">Puntería Ancestral</p>
              <span class="indicador-voltear">Pasa el cursor</span>
            </div>
          </div>
          <!-- Cara que aparece al voltear -->
          <div class="cara-frontal">
            <div class="marco-icono icono-pequeno">🏹</div>
            <h2>JUEGO 1</h2>
            <p class="nombre-reto">Puntería Ancestral</p>
            <p class="descripcion">Demuestra tu destreza y precisión en este primer desafío de la leyenda.</p>
           <button class="cta-oax" onclick="seleccionarJuego(1)">
  <span>Jugar Reto I</span>
  <svg width="15px" height="10px" viewBox="0 0 13 10">
    <path d="M1,5 L11,5"></path>
    <polyline points="8 1 12 5 8 9"></polyline>
  </svg>
</button>
          </div>
        </div>
      </article>

      <!-- JUEGO 2 -->
      <article class="tarjeta-juego">
        <div class="tarjeta-inner">
          <div class="cara-trasera">
            <div class="contenido-trasero">
              <div class="marco-icono">📜</div>
              <h2>JUEGO 2</h2>
              <p class="nombre-reto">Memoria del Códice</p>
              <span class="indicador-voltear">Pasa el cursor</span>
            </div>
          </div>
          <div class="cara-frontal">
            <div class="marco-icono icono-pequeno">📜</div>
            <h2>JUEGO 2</h2>
            <p class="nombre-reto">Memoria del Códice</p>
            <p class="descripcion">Ordena los sucesos y secretos ocultos dentro del pergamino sagrado.</p>
           <button class="cta-oax" onclick="seleccionarJuego(2)">
  <span>Jugar Reto II</span>
  <svg width="15px" height="10px" viewBox="0 0 13 10">
    <path d="M1,5 L11,5"></path>
    <polyline points="8 1 12 5 8 9"></polyline>
  </svg>
</button>
          </div>
        </div>
      </article>

      <!-- JUEGO 3 -->
      <article class="tarjeta-juego">
        <div class="tarjeta-inner">
          <div class="cara-trasera">
            <div class="contenido-trasero">
              <div class="marco-icono">🔥</div>
              <h2>JUEGO 3</h2>
              <p class="nombre-reto">Sabiduría Oaxaqueña</p>
              <span class="indicador-voltear">Pasa el cursor</span>
            </div>
          </div>
          <div class="cara-frontal">
            <div class="marco-icono icono-pequeno">🔥</div>
            <h2>JUEGO 3</h2>
            <p class="nombre-reto">Sabiduría Oaxaqueña</p>
            <p class="descripcion">Responde los enigmas de los guardianes para completar tu misión.</p>
          <button class="cta-oax" onclick="seleccionarJuego(3)">
  <span>Jugar Reto III</span>
  <svg width="15px" height="10px" viewBox="0 0 13 10">
    <path d="M1,5 L11,5"></path>
    <polyline points="8 1 12 5 8 9"></polyline>
  </svg>
</button>
          </div>
        </div>
      </article>
    </section>

    </section>

        <footer class="barra-inferior">
      <button id="btn-regresar-mito" class="cta-inferior">
        <span>Volver al pergamino</span>
        <svg width="15px" height="10px" viewBox="0 0 13 10">
          <path d="M1,5 L11,5"></path>
          <polyline points="8 1 12 5 8 9"></polyline>
        </svg>
      </button>

      <button id="btn-ir-mapa" class="cta-inferior">
        <span>Ir a mapa</span>
        <svg width="15px" height="10px" viewBox="0 0 13 10">
          <path d="M1,5 L11,5"></path>
          <polyline points="8 1 12 5 8 9"></polyline>
        </svg>
      </button>
    </footer>

  </main>

  <script src="js/mito.js"></script>
  <script>
     const region = "istmo";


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
        1: "../juegos/istmo_notas.php", 
        2: "../juegos/istmo_sonografo.php", 
        3: "../juegos/memorama.php" 
      };

      if (rutasJuegos[numero]) {
        window.location.href = rutasJuegos[numero];
      }
    }
  </script>
<script src="../js/binu.js?v=7"></script>
</body>
</html>

