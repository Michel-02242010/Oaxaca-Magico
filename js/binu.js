document.addEventListener("DOMContentLoaded", () => {
  // 1. Detectar profundidad de carpeta para que las imágenes nunca fallen
  const ruta = window.location.pathname;
  let prefijo = "";
  if (ruta.includes("/MapaPlataforma/OaxacaMagico/") || ruta.includes("/MapaPlataforma/Narracion-Mixteca/")) {
    prefijo = "../../";
  } else if (ruta.includes("/juegos/")) {
    prefijo = "../";
  }

  const imgReposo = prefijo + "img/binu-reposo.png";
  const imgHablando = prefijo + "img/binu-hablando.png";

  // 2. Diálogos personalizados según la pantalla
  const rutaMinuscula = ruta.toLowerCase();
  let mensajeBinu = "¡Hola! Soy Binu, tu guía en esta aventura por Oaxaca.";

  if (rutaMinuscula.includes("oaxacamagico") || rutaMinuscula.includes("leyendas.php")) {
    mensajeBinu = "¡Bienvenido al mapa de Oaxaca! Haz clic en cualquier región para descubrir sus mitos y leyendas.";
  } else if (rutaMinuscula.includes("mito_leyenda") || rutaMinuscula.includes("narracion")) {
    mensajeBinu = "¡Qué gran historia! Lee el pergamino o presiona escuchar para que te la cuente.";
  } else if (rutaMinuscula.includes("juegos")) {
    mensajeBinu = "¡Hora de jugar! Pon a prueba lo que aprendiste sobre Oaxaca.";
  } else if (rutaMinuscula.includes("inter.php")) {
    mensajeBinu = "Elige una opción para comenzar tu recorrido cultural.";
  }

  // 3. Insertar a Binu en el HTML
  const contenedor = document.createElement("div");
  contenedor.className = "binu-contenedor";
  contenedor.innerHTML = `
    <div class="binu-globo" id="binu-globo">
      <button type="button" class="binu-cerrar" id="binu-btn-cerrar" title="Ocultar mensaje">✕</button>
      <p id="binu-texto" style="margin: 0; padding-right: 12px;">${mensajeBinu}</p>
      <button type="button" class="binu-btn-voz" id="binu-btn-hablar">🔊 Escuchar a Binu</button>
    </div>
    <img src="${imgReposo}" alt="Binu Guía" id="binu-img" class="binu-personaje" title="Haz clic para hablar con Binu">
  `;
  document.body.appendChild(contenedor);

  const imgElement = document.getElementById("binu-img");
  const btnHablar = document.getElementById("binu-btn-hablar");
  const globo = document.getElementById("binu-globo");
  const btnCerrar = document.getElementById("binu-btn-cerrar");
  let intervaloBoca;

  // Botón para ocultar/mostrar el globo si estorba en el mapa
  btnCerrar.addEventListener("click", () => {
    globo.style.display = "none";
  });

  // 4. Función de voz y animación
  function hablarBinu(texto) {
    globo.style.display = "block"; // Vuelve a mostrar el globo si estaba oculto
    window.speechSynthesis.cancel();

    const voz = new SpeechSynthesisUtterance(texto);
    voz.lang = "es-MX";
    voz.rate = 1.0;
    voz.pitch = 1.1;

    voz.onstart = () => {
      imgElement.classList.add("binu-hablando");
      let bocaAbierta = false;
      intervaloBoca = setInterval(() => {
        bocaAbierta = !bocaAbierta;
        imgElement.src = bocaAbierta ? imgHablando : imgReposo;
      }, 200);
    };

    voz.onend = () => {
      clearInterval(intervaloBoca);
      imgElement.classList.remove("binu-hablando");
      imgElement.src = imgReposo;
    };

    window.speechSynthesis.speak(voz);
  }

  btnHablar.addEventListener("click", () => hablarBinu(mensajeBinu));
  imgElement.addEventListener("click", () => hablarBinu(mensajeBinu));
});
