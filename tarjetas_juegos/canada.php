<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Canada</title>
    <link rel="stylesheet" href="j_Canada.css">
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
        <button id="juego_1" class="g-button g-button--gooey" onclick="seleccionarJuego(1)">Jugar Reto III
  <div class="c-button__blobs">
  <div></div>
  <div></div>
  <div></div>
   </div>
</button>
<svg xmlns="http://www.w3.org/2000/svg" version="1.1" style="display: block; height: 0; width: 0;">
  <defs>
    <filter id="goo">
      <feGaussianBlur in="SourceGraphic" stdDeviation="10" result="blur"></feGaussianBlur>
      <feColorMatrix in="blur" mode="matrix" values="1 0 0 0 0  0 1 0 0 0  0 0 1 0 0  0 0 0 18 -7" result="goo"></feColorMatrix>
      <feBlend in="SourceGraphic" in2="goo"></feBlend>
    </filter>
  </defs>
</svg>
 </article>

      <!-- JUEGO 2 -->
      <article class="tarjeta-juego">
        <div class="marco-icono">📜</div>
        <h2>JUEGO 2</h2>
        <p class="nombre-reto">Memoria del Códice</p>
        <p class="descripcion">Ordena los sucesos y secretos ocultos dentro del pergamino sagrado.</p>
        <button id="juego_2" class="g-button g-button--gooey" onclick="seleccionarJuego(2)">Jugar Reto III
  <div class="c-button__blobs">
  <div></div>
  <div></div>
  <div></div>
   </div>
</button>
<svg xmlns="http://www.w3.org/2000/svg" version="1.1" style="display: block; height: 0; width: 0;">
  <defs>
    <filter id="goo">
      <feGaussianBlur in="SourceGraphic" stdDeviation="10" result="blur"></feGaussianBlur>
      <feColorMatrix in="blur" mode="matrix" values="1 0 0 0 0  0 1 0 0 0  0 0 1 0 0  0 0 0 18 -7" result="goo"></feColorMatrix>
      <feBlend in="SourceGraphic" in2="goo"></feBlend>
    </filter>
  </defs>
</svg>
 </article>

      <!-- JUEGO 3 -->
      <article class="tarjeta-juego">
        <div class="marco-icono">🔥</div>
        <h2>JUEGO 3</h2>
        <p class="nombre-reto">Sabiduría Oaxaqueña</p>
        <p class="descripcion">Responde los enigmas de los guardianes para completar tu misión.</p>
        <button id="juego_3" class="g-button g-button--gooey" onclick="seleccionarJuego(3)">Jugar Reto III
  <div class="c-button__blobs">
  <div></div>
  <div></div>
  <div></div>
   </div>
</button>
<svg xmlns="http://www.w3.org/2000/svg" version="1.1" style="display: block; height: 0; width: 0;">
  <defs>
    <filter id="goo">
      <feGaussianBlur in="SourceGraphic" stdDeviation="10" result="blur"></feGaussianBlur>
      <feColorMatrix in="blur" mode="matrix" values="1 0 0 0 0  0 1 0 0 0  0 0 1 0 0  0 0 0 18 -7" result="goo"></feColorMatrix>
      <feBlend in="SourceGraphic" in2="goo"></feBlend>
    </filter>
  </defs>
</svg>
 </article>
    </section>

    <footer class="barra-inferior">
      
      <button id="btn-regresar-mito" class="c-button c-button--gooey"> Ir al pergamino
  <div class="c-button__blobs">
  <div></div>
  <div></div>
  <div></div>
  </div>
</button>
<svg xmlns="http://www.w3.org/2000/svg" version="1.1" style="display: block; height: 0; width: 0;">
  <defs>
    <filter id="goo">
      <feGaussianBlur in="SourceGraphic" stdDeviation="10" result="blur"></feGaussianBlur>
      <feColorMatrix in="blur" mode="matrix" values="1 0 0 0 0  0 1 0 0 0  0 0 1 0 0  0 0 0 18 -7" result="goo"></feColorMatrix>
      <feBlend in="SourceGraphic" in2="goo"></feBlend>
    </filter>
  </defs>
</svg>


      <button id="btn-ir-mapa" class="c-button c-button--gooey"> Ir al mapa
  <div class="c-button__blobs">
  <div></div>
  <div></div>
  <div></div>
  </div>
</button>
<svg xmlns="http://www.w3.org/2000/svg" version="1.1" style="display: block; height: 0; width: 0;">
  <defs>
    <filter id="goo">
      <feGaussianBlur in="SourceGraphic" stdDeviation="10" result="blur"></feGaussianBlur>
      <feColorMatrix in="blur" mode="matrix" values="1 0 0 0 0  0 1 0 0 0  0 0 1 0 0  0 0 0 18 -7" result="goo"></feColorMatrix>
      <feBlend in="SourceGraphic" in2="goo"></feBlend>
    </filter>
  </defs>
</svg>
    </footer>

  </main>

  

  <script src="js/mito.js"></script>
  <script>
       // Como este archivo es exclusivo de Sierra Sur, fijamos la región directamente
      <script src="../MapaPlataforma/Narracion-Mixteca/js/mito.js"></script>
  <script>
    // Región fijada en Cañada
    const region = "canada";

    if (typeof MITOS !== "undefined" && MITOS[region]) {
      document.getElementById("subtitulo-region").textContent =
        `Región: ${MITOS[region].nombre} — Elige tu desafío`;
    }

    // Regresa al pergamino de Cañada
    document.getElementById("btn-regresar-mito").addEventListener("click", () => {
      window.location.href = `../MapaPlataforma/Narracion-Mixteca/index.html?region=${encodeURIComponent(region)}`;
    });

    // Regresa al mapa principal
    document.getElementById("btn-ir-mapa").addEventListener("click", () => {
      window.location.href = "../MapaPlataforma/OaxacaMagico/index.html";
    });

    function seleccionarJuego(numero) {
      const rutasJuegos = {
        1: "../juegos/canada_resplandor.php",
        2: "../juegos/canada_sombra.php",
        3: "../juegos/canada_velada.php"
      };

      if (rutasJuegos[numero]) {
        window.location.href = rutasJuegos[numero];
      }
    }
  </script>

  </script>

  
   <pointer-particles ></pointer-particles>
      <script src="tarjeta_particulas.js"></script>

</body>
</html>

