<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sierra Sur</title>
    <link rel="stylesheet" href="j_SierraSur.css">
</head>
<body>

    <div class="particulas"></div>

  <main class="contenedor-juegos">
    <header class="encabezado">
      <h1 class="titulo-principal">DESAFÍOS DE LA REGIÓN</h1>
      <p id="subtitulo-region" class="subtitulo">Elige un reto para poner a prueba tu sabiduría</p>
    </header>

    <div class="container">
  <div style="--r:-15;" class="glass">
    <article class="tarjeta-juego">
        <div class="marco-icono">🏹</div>
        <h2>JUEGO 1</h2>
        <p class="nombre-reto">Puntería Ancestral</p>
        <p class="descripcion">Demuestra tu destreza y precisión en este primer desafío de la leyenda.</p>
        <button class="btn-oaxaca btn-destacado" onclick="seleccionarJuego(1)">Jugar Reto I</button>
      </article>
  </div>


  <div  style="--r:5;" class="glass">
    <article class="tarjeta-juego">
        <div class="marco-icono">📜</div>
        <h2>JUEGO 2</h2>
        <p class="nombre-reto">Memoria del Códice</p>
        <p class="descripcion">Ordena los sucesos y secretos ocultos dentro del pergamino sagrado.</p>
        <button class="btn-oaxaca btn-destacado" onclick="seleccionarJuego(2)">Jugar Reto II</button>
      </article>
  </div>

  <div  style="--r:25;" class="glass">
    <article class="tarjeta-juego">
        <div class="marco-icono">🔥</div>
        <h2>JUEGO 3</h2>
        <p class="nombre-reto">Sabiduría Oaxaqueña</p>
        <p class="descripcion">Responde los enigmas de los guardianes para completar tu misión.</p>
        <button class="btn-oaxaca btn-destacado" onclick="seleccionarJuego(3)">Jugar Reto III</button>
      </article>
</div>
</div>


 <div class="barra-inferior">
      <button id="btn-regresar-mito" class="btn-oaxaca">Volver al pergamino</button>
      <button id="btn-ir-mapa" class="btn-oaxaca">Ir a mapa</button>
</div>
</main>
  



    <section class="grid-juegos">

  <script src="js/mito.js"></script>
  <script>
    const params = new URLSearchParams(window.location.search);
    const region = params.get("region") || "mixteca";

    if (typeof MITOS !== "undefined" && MITOS[region]) {
      document.getElementById("subtitulo-region").textContent =
        `Región: ${MITOS[region].nombre} — Elige tu desafío`;
    }

    document.getElementById("btn-regresar-mito").addEventListener("click", () => {
      window.location.href = `index.html?region=${encodeURIComponent(region)}`;
    });


    document.getElementById("btn-ir-mapa").addEventListener("click", () => {
  window.location.href = "/oaxaca_web/MapaPlataforma/OaxacaMagico/index.html";
});


    function seleccionarJuego(numero) {
      // Aquí conectaremos cada juego en el siguiente paso
      alert(`Próximamente: Juego ${numero} para la región ${region.toUpperCase()}`);
    }
  </script>

   <pointer-particles ></pointer-particles>
  
      <script src="tarjeta_particulas.js"></script>
</body>
</html>

