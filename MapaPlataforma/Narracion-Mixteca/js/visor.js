const visor      = document.getElementById("visor");
const pergamino  = document.getElementById("pergamino");
const btnAlto    = document.getElementById("btn-alto");
const elTitulo   = document.getElementById("titulo-mito");
const elTexto    = document.getElementById("texto-mito");
const videoFondo = document.getElementById("video-fondo");

let mitoActual = null, regionActual = "mixteca", audio = null, palabras = [], tiempos = [], raf = null;
let pausado = false, timerInicio = null;

/* ---------- ABRIR EL VISOR Y ARRANCAR AUTOMÁTICAMENTE ---------- */
function abrirVisor(id) {
  regionActual = id;
  mitoActual = MITOS[id];

  if (!mitoActual) {
    alert("La leyenda de esta región aún está en construcción.");
    window.location.href = "../OaxacaMagico/index.html";
    return;
  }

  detener();

  document.title = mitoActual.nombre;
  videoFondo.src = mitoActual.video;
  videoFondo.load();

  elTitulo.innerHTML = "";
  elTexto.innerHTML = "";
  palabras = [];

  mitoActual.frases.forEach((frase, i) => {
    const destino = frase.titulo ? elTitulo : elTexto;
    frase.texto.split(/\s+/).forEach(p => {
      const s = document.createElement("span");
      s.className = "w";
      s.textContent = p + " ";
      s.dataset.frase = i;
      destino.appendChild(s);
      palabras.push(s);
    });
  });

  pergamino.classList.remove("abierto");
  visor.classList.remove("oculto");
  pausado = false;
  btnAlto.textContent = "Alto";

  // Pequeña pausa de 150ms para que se vea el pergamino cerrado y luego se desenrolle solo
  requestAnimationFrame(() => {
    setTimeout(() => {
      videoFondo.play().catch(() => {});
      pergamino.classList.add("abierto");
      timerInicio = setTimeout(iniciarNarracion, 1400);
    }, 150);
  });
}

/* ---------- PAUSAR / REANUDAR TODO (BOTÓN ALTO) ---------- */
function alternarAlto() {
  if (!pausado) {
    pausado = true;
    btnAlto.textContent = "Continuar";
    cancelAnimationFrame(raf);
    clearTimeout(timerInicio);
    if (videoFondo) videoFondo.pause();
    if (audio) audio.pause();
  } else {
    pausado = false;
    btnAlto.textContent = "Alto";
    if (videoFondo) videoFondo.play().catch(() => {});
    if (audio) {
      audio.play().then(seguir).catch(() => {});
    } else {
      // Si pausó justo mientras se desenrollaba el pergamino antes de empezar el audio
      iniciarNarracion();
    }
  }
}

/* ---------- DETENER / NAVEGACIÓN ---------- */
function detener() {
  cancelAnimationFrame(raf);
  clearTimeout(timerInicio);
  if (videoFondo) videoFondo.pause();
  if (audio) { audio.pause(); audio = null; }
}

function cerrarVisor() {
  detener();
  window.location.href = "../OaxacaMagico/index.html";
}

function irAJuegos() {
  detener();

  const paginasPorRegion = {
    "valles-centrales": "../../tarjetas_juegos/valles_centrales.php",
    "canada":           "../../tarjetas_juegos/canada.php",
    "papaloapan":       "../../tarjetas_juegos/papaloapan.php",
    "sierra-norte":     "../../tarjetas_juegos/sierra_norte.php",
    "sierra-sur":       "../../tarjetas_juegos/sierra_sur.php",
    "costa":            "../../tarjetas_juegos/costa.php",
    "istmo":            "../../tarjetas_juegos/itsmo.php",
    "mixteca":          "../../tarjetas_juegos/mixteca.php"
  };

  // Convierte a minúsculas y quita espacios extra por seguridad
  const clave = regionActual.trim().toLowerCase();
  const destino = paginasPorRegion[clave] || `juegos.html?region=${encodeURIComponent(regionActual)}`;
  
  window.location.href = destino;
}

/* ---------- EVENTOS DE LOS 3 BOTONES ---------- */
document.addEventListener("click", e => {
  const boton = e.target.closest("button");
  if (!boton) return;

  if (boton.id === "btn-volver") cerrarVisor();
  if (boton.id === "btn-alto")   alternarAlto();
  if (boton.id === "btn-jugar")  irAJuegos();
});


/* ---------- SINCRONIZACIÓN ---------- */
function calcularTiempos(duracion) {
  const pesos = palabras.map(w => w.textContent.length);
  tiempos = [];
  mitoActual.frases.forEach((f, i) => {
    const ini = f.t;
    const fin = mitoActual.frases[i + 1] ? mitoActual.frases[i + 1].t : duracion;
    const idx = palabras.map((w, k) => (+w.dataset.frase === i ? k : -1)).filter(k => k >= 0);
    const suma = idx.reduce((a, k) => a + pesos[k], 0);
    let acc = 0;
    idx.forEach(k => {
      tiempos[k] = ini + (acc / suma) * (fin - ini);
      acc += pesos[k];
    });
  });
}

function revelarHasta(i) {
  palabras.forEach((w, k) => w.classList.toggle("on", k <= i));
  const w = palabras[i];
  if (w && w.parentElement === elTexto) {
    elTexto.scrollTo({ top: w.offsetTop - elTexto.clientHeight * 0.5, behavior: "smooth" });
  }
}

function seguir() {
  if (!audio || pausado) return;
  let i = -1;
  for (let k = 0; k < tiempos.length; k++) {
    if (audio.currentTime >= tiempos[k]) i = k; else break;
  }
  revelarHasta(i);
  if (!audio.ended && !audio.paused) raf = requestAnimationFrame(seguir);
}

function avisar(msg) {
  console.error(msg);
  let a = document.getElementById("aviso");
  if (!a) {
    a = document.createElement("div");
    a.id = "aviso";
    a.style.cssText = "position:fixed;left:50%;top:1.2rem;transform:translateX(-50%);z-index:99;" +
      "background:#3d1808;color:#f7d58b;border:1px solid #d49b35;padding:.7rem 1.4rem;border-radius:8px;" +
      "font:1rem 'FuenteTexto',serif;max-width:90vw;text-align:center;box-shadow:0 6px 20px rgba(0,0,0,0.6);";
    document.body.appendChild(a);
  }
  a.textContent = msg;
}

function iniciarNarracion() {
  if (pausado) return;
  audio = new Audio(mitoActual.audio);
  calcularTiempos(audio.duration || 99999);

  audio.addEventListener("loadedmetadata", () => calcularTiempos(audio.duration));
  audio.addEventListener("ended", () => revelarHasta(palabras.length - 1));

  audio.play().then(seguir).catch(() => {
    // Respaldo por si el navegador bloquea audio sin clic previo
    avisar("Haz clic en cualquier parte para activar el sonido de la narración");
    document.addEventListener("click", () => {
      const av = document.getElementById("aviso");
      if (av) av.remove();
      if (audio && audio.paused && !pausado) {
        videoFondo.play().catch(() => {});
        audio.play().then(seguir);
      }
    }, { once: true });
  });
}

/* ---------- ABRIR AUTOMÁTICAMENTE AL ENTRAR DESDE EL MAPA ---------- */
window.addEventListener("DOMContentLoaded", () => {
  const parametros = new URLSearchParams(window.location.search);
  const regionElegida = parametros.get("region") || "mixteca";
  abrirVisor(regionElegida);
});
