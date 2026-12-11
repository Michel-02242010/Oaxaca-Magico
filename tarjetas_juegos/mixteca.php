<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mixteca</title>
    <link rel="stylesheet" href="j_mixteca.css">
</head>
<body>
    <div class="particulas"></div>

  <main class="contenedor-juegos">
    <header class="encabezado">
      <h1 class="titulo-principal">DESAFÍOS DE LA REGIÓN</h1>
      <p id="subtitulo-region" class="subtitulo">Elige un reto para poner a prueba tu sabiduría</p>
    </header>

  <section class="carrusel-3d-wrapper">
      <div class="carousel" id="carruselMixteca">
        <!-- Flecha Izquierda -->
        <button class="nav left" id="btnPrevCard" aria-label="Anterior">&#10094;</button>

        <!-- JUEGO 1 -->
        <div class="card-container" data-index="0">
          <article class="tarjeta-juego">
            <div class="marco-icono">🏹</div>
            <h2>JUEGO 1</h2>
            <p class="nombre-reto">Puntería Ancestral</p>
            <p class="descripcion">Demuestra tu destreza y precisión en este primer desafío de la leyenda.</p>
            <button class="btn-mixteca-expansivo type1" onclick="seleccionarJuego(1)">
  <span class="btn-txt">Jugar Reto I</span>
</button>
          </article>
        </div>

        <!-- JUEGO 2 (Inicia al centro por defecto) -->
        <div class="card-container" data-index="1">
          <article class="tarjeta-juego">
            <div class="marco-icono">📜</div>
            <h2>JUEGO 2</h2>
            <p class="nombre-reto">Memoria del Códice</p>
            <p class="descripcion">Ordena los sucesos y secretos ocultos dentro del pergamino sagrado.</p>
           <button class="btn-mixteca-expansivo type1" onclick="seleccionarJuego(2)">
  <span class="btn-txt">Jugar Reto II</span>
</button>
          </article>
        </div>

        <!-- JUEGO 3 -->
        <div class="card-container" data-index="2">
          <article class="tarjeta-juego">
            <div class="marco-icono">🔥</div>
            <h2>JUEGO 3</h2>
            <p class="nombre-reto">Sabiduría Oaxaqueña</p>
            <p class="descripcion">Responde los enigmas de los guardianes para completar tu misión.</p>
           <button class="btn-mixteca-expansivo type1" onclick="seleccionarJuego(3)">
  <span class="btn-txt">Jugar Reto III</span>
</button>
          </article>
        </div>

        <!-- Flecha Derecha -->
        <button class="nav right" id="btnNextCard" aria-label="Siguiente">&#10095;</button>
      </div>
    </section>

   <footer class="barra-inferior">
  <button id="btn-regresar-mito" class="btn-mixteca-expansivo btn-inferior-mix type1">
    <span class="btn-txt">Volver al pergamino</span>
  </button>
  <button id="btn-ir-mapa" class="btn-mixteca-expansivo btn-inferior-mix type1">
    <span class="btn-txt">Ir a mapa</span>
  </button>
</footer>
  </main>

  <script src="js/mito.js"></script>
  <script>
   const region = "mixteca";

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
        1: "../juegos/flechador.php", 
        2: "../juegos/mixteca_ocaso.php", 
        3: "../juegos/mixteca_raices.php" 
      };

      if (rutasJuegos[numero]) {
        window.location.href = rutasJuegos[numero];
      }
    }


        // Lógica del Carrusel 3D para las 3 tarjetas de Mixteca
    document.addEventListener("DOMContentLoaded", () => {
      const contenedores = document.querySelectorAll("#carruselMixteca .card-container");
      const btnPrev = document.getElementById("btnPrevCard");
      const btnNext = document.getElementById("btnNextCard");
      let active = 1; // Inicia con la tarjeta 2 en el centro (0, 1, 2)

      function actualizarCarrusel() {
        contenedores.forEach((card, i) => {
          const isActive = i === active ? 1 : 0;
          const offset = (active - i) / 2.2;
          const direction = Math.sign(active - i);
          const absOffset = Math.abs(active - i) / 2.2;

          card.style.setProperty("--active", isActive);
          card.style.setProperty("--offset", offset);
          card.style.setProperty("--direction", direction);
          card.style.setProperty("--abs-offset", absOffset);
          card.style.zIndex = 10 - Math.abs(active - i);

          // Solo el botón de la tarjeta central recibe clics; las laterales giran al tocarlas
          const botonJuego = card.querySelector("button");
          if (botonJuego) {
            botonJuego.style.pointerEvents = isActive ? "auto" : "none";
          }
          card.style.cursor = isActive ? "default" : "pointer";
        });

        // Oculta la flecha izquierda en la primera carta y la derecha en la última
        btnPrev.classList.toggle("oculto", active === 0);
        btnNext.classList.toggle("oculto", active === contenedores.length - 1);
      }

      btnPrev.addEventListener("click", () => {
        if (active > 0) {
          active--;
          actualizarCarrusel();
        }
      });

      btnNext.addEventListener("click", () => {
        if (active < contenedores.length - 1) {
          active++;
          actualizarCarrusel();
        }
      });

      // Permite traer al frente una tarjeta lateral haciendo clic sobre ella
      contenedores.forEach((card, i) => {
        card.addEventListener("click", () => {
          if (active !== i) {
            active = i;
            actualizarCarrusel();
          }
        });
      });

      actualizarCarrusel();
    });

  </script>
<script src="../js/binu.js?v=7"></script>
</body>
</html>

