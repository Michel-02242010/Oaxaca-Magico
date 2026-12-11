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
      <article class="tarjeta-papa">
        <div class="vista-inicial">
          <div class="marco-icono">🏹</div>
          <h2>JUEGO 1</h2>
          <p class="nombre-reto">Puntería Ancestral</p>
        </div>

        <div class="vista-hover">
          <h2>JUEGO 1</h2>
          <p class="nombre-reto">Puntería Ancestral</p>
          <p class="descripcion">Demuestra tu destreza y precisión en este primer desafío de la leyenda.</p>
          <button class="btn-pincel-papa" onclick="seleccionarJuego(1)">
  <div class="button__line"></div>
  <div class="button__line"></div>
  <span class="button__text">Jugar Reto I</span>
  <div class="button__drow1"></div>
  <div class="button__drow2"></div>
</button>
        </div>
      </article>

      <!-- JUEGO 2 -->
      <article class="tarjeta-papa">
        <div class="vista-inicial">
          <div class="marco-icono">📜</div>
          <h2>JUEGO 2</h2>
          <p class="nombre-reto">Memoria del Códice</p>
        </div>

        <div class="vista-hover">
          <h2>JUEGO 2</h2>
          <p class="nombre-reto">Memoria del Códice</p>
          <p class="descripcion">Ordena los sucesos y secretos ocultos dentro del pergamino sagrado.</p>
          <button class="btn-pincel-papa" onclick="seleccionarJuego(2)">
  <div class="button__line"></div>
  <div class="button__line"></div>
  <span class="button__text">Jugar Reto II</span>
  <div class="button__drow1"></div>
  <div class="button__drow2"></div>
</button>
        </div>
      </article>

      <!-- JUEGO 3 -->
      <article class="tarjeta-papa">
        <div class="vista-inicial">
          <div class="marco-icono">🔥</div>
          <h2>JUEGO 3</h2>
          <p class="nombre-reto">Sabiduría Oaxaqueña</p>
        </div>

        <div class="vista-hover">
          <h2>JUEGO 3</h2>
          <p class="nombre-reto">Sabiduría Oaxaqueña</p>
          <p class="descripcion">Responde los enigmas de los guardianes para completar tu misión.</p>
          <button class="btn-pincel-papa" onclick="seleccionarJuego(3)">
  <div class="button__line"></div>
  <div class="button__line"></div>
  <span class="button__text">Jugar Reto III</span>
  <div class="button__drow1"></div>
  <div class="button__drow2"></div>
</button>
        </div>
      </article>
    </section>



        <footer class="barra-inferior">
      <button id="btn-regresar-mito" class="btn-pincel-papa btn-inferior-ancho">
        <div class="button__line"></div>
        <div class="button__line"></div>
        <span class="button__text">Volver al pergamino</span>
        <div class="button__drow1"></div>
        <div class="button__drow2"></div>
      </button>

      <button id="btn-ir-mapa" class="btn-pincel-papa btn-inferior-ancho">
        <div class="button__line"></div>
        <div class="button__line"></div>
        <span class="button__text">Ir a mapa</span>
        <div class="button__drow1"></div>
        <div class="button__drow2"></div>
      </button>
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
<script src="../js/binu.js?v=7"></script>
</body>
</html>

