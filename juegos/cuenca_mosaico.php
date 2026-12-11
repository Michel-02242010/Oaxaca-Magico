<?php
session_start();
$nombre = isset($_SESSION['alumno_nombre']) ? $_SESSION['alumno_nombre'] : "Explorador";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>El Espejo de la Matlazihua - Papaloapan</title>
    <link rel="preconnect" href="https://googleapis.com">
    <link rel="preconnect" href="https://gstatic.com" crossorigin>
    <link href="https://googleapis.com" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            background-color: #160a04;
            background-image: radial-gradient(circle at 50% 10%, #381b0b 0%, #180a03 60%, #0d0401 100%);
            color: #f3e5d8;
            font-family: 'Montserrat', sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: space-between;
            padding: 16px 28px;
            overflow-x: hidden;
            position: relative;
            user-select: none;
        }

        #particulas-fondo {
            position: fixed;
            inset: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 0;
        }

        .top-bar {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 1180px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px solid rgba(184, 122, 61, 0.35);
            flex-wrap: wrap;
            gap: 12px;
        }

        .titulo-grupo { text-align: left; }

        .titulo-top {
            font-family: 'Cinzel', serif;
            color: #e6b873;
            font-weight: 800;
            letter-spacing: 3px;
            text-transform: uppercase;
            font-size: 24px;
            text-shadow: 0 2px 15px rgba(230, 184, 115, 0.35);
        }

        .subtitulo-top {
            font-size: 12.5px;
            color: #d6c3b0;
        }

        .stats-grupo {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .stat-pill {
            background: rgba(46, 22, 10, 0.88);
            border: 1px solid #9c6631;
            color: #e6b873;
            padding: 8px 16px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 12.5px;
            letter-spacing: 0.6px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.5);
        }

        /* ESCENARIO PANORAMICO DEL ESPEJO DE AGUA */
        .escenario-amplio {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 1180px;
            height: 510px;
            margin: 12px 0;
            border-radius: 14px;
            overflow: hidden;
            border: 1.5px solid #b87a3d;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.9), 0 0 30px rgba(230, 184, 115, 0.12);
            background: #081317;
        }

        canvas#canvasEspejo {
            width: 100%;
            height: 100%;
            display: block;
            cursor: pointer;
            touch-action: none;
        }

        /* MODAL DE INSTRUCCIONES UNICO: ABANICO DE REFLEJOS */
        .pantalla-overlay {
            position: fixed;
            inset: 0;
            background: rgba(15, 6, 2, 0.93);
            backdrop-filter: blur(8px);
            z-index: 50;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 24px;
            text-align: center;
            animation: aparecer 0.35s ease;
        }

        .modal-codice {
            background: linear-gradient(160deg, #2b1408 0%, #1a0b04 100%);
            border: 1.5px solid #d4954a;
            border-radius: 16px;
            padding: 30px 36px;
            max-width: 840px;
            width: 100%;
            box-shadow: 0 25px 70px rgba(0, 0, 0, 0.95), inset 0 0 30px rgba(230, 184, 115, 0.1);
        }

        .etiqueta-codice {
            font-family: 'Cinzel', serif;
            font-size: 11px;
            letter-spacing: 2.8px;
            color: #e6b873;
            text-transform: uppercase;
            margin-bottom: 6px;
            display: block;
            font-weight: 700;
        }

        .box-titulo {
            font-family: 'Cinzel', serif;
            color: #e6b873;
            font-size: 25px;
            font-weight: 800;
            letter-spacing: 2.5px;
            margin-bottom: 8px;
            text-transform: uppercase;
        }

        .box-texto {
            color: #e8dccf;
            font-size: 14px;
            line-height: 1.55;
            margin-bottom: 22px;
        }

        /* Diseno exclusivo: Tarjetas en abanico radial */
        .abanico-pasos {
            display: flex;
            justify-content: center;
            gap: 18px;
            margin-bottom: 26px;
            flex-wrap: wrap;
        }

        .hoja-abanico {
            flex: 1 1 230px;
            background: linear-gradient(180deg, rgba(56, 27, 11, 0.85) 0%, rgba(20, 9, 4, 0.95) 100%);
            border: 1px solid #9c6631;
            border-bottom: 3px solid #5ce1e6;
            border-radius: 14px;
            padding: 18px;
            text-align: center;
            transition: all 0.35s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .hoja-abanico:nth-child(1) { transform: rotate(-2deg); }
        .hoja-abanico:nth-child(3) { transform: rotate(2deg); }

        .hoja-abanico:hover {
            transform: rotate(0deg) translateY(-8px) scale(1.03);
            border-color: #ffd166;
            box-shadow: 0 12px 30px rgba(92, 225, 230, 0.22);
        }

        .astro-icono {
            width: 36px;
            height: 36px;
            margin: 0 auto 10px auto;
            border-radius: 50%;
            border: 1.5px solid #5ce1e6;
            color: #5ce1e6;
            font-family: 'Cinzel', serif;
            font-weight: 800;
            font-size: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 0 14px rgba(92, 225, 230, 0.35);
        }

        .titulo-hoja {
            font-family: 'Cinzel', serif;
            font-size: 13.5px;
            font-weight: 700;
            color: #ffd166;
            margin-bottom: 6px;
        }

        .desc-hoja {
            font-size: 12.5px;
            color: #d6c3b0;
            line-height: 1.45;
        }

        .caja-dato-curioso {
            background: #241107;
            border: 1px solid #b87a3d;
            border-left: 4px solid #5ce1e6;
            border-radius: 8px;
            padding: 16px 20px;
            margin-bottom: 22px;
            font-size: 14px;
            color: #f3e5d8;
            text-align: left;
            line-height: 1.6;
        }

        .btn-codice {
            position: relative;
            overflow: hidden;
            padding: 13px 32px;
            font-family: 'Montserrat', sans-serif;
            font-size: 12.5px;
            font-weight: 700;
            letter-spacing: 1.8px;
            text-transform: uppercase;
            background: linear-gradient(180deg, #5c2b10 0%, #3d1b09 100%);
            color: #f3e5d8;
            border: 1px solid #d4954a;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.22s ease;
            box-shadow: 0 4px 0 #1a0902, 0 8px 20px rgba(0, 0, 0, 0.6);
        }

        .btn-codice:hover {
            background: linear-gradient(180deg, #783916 0%, #52240c 100%);
            border-color: #ffd166;
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 6px 0 #1a0902, 0 0 22px rgba(230, 184, 115, 0.45);
        }

        .btn-codice:active {
            transform: translateY(3px);
            box-shadow: 0 1px 0 #1a0902;
        }

        .btn-pulso { animation: pulsoDorado 2.2s infinite; }

        @keyframes pulsoDorado {
            0%, 100% { box-shadow: 0 4px 0 #1a0902, 0 0 10px rgba(230, 184, 115, 0.25); }
            50% { box-shadow: 0 4px 0 #1a0902, 0 0 26px rgba(230, 184, 115, 0.7); border-color: #ffd166; }
        }

        .btn-secundario {
            background: rgba(36, 17, 7, 0.9);
            border-color: #9c6631;
            color: #e8dccf;
            padding: 10px 22px;
            font-size: 11.5px;
        }

        .footer-acciones {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 1180px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 10px;
            flex-wrap: wrap;
            gap: 12px;
        }

        .feedback-barra {
            font-size: 13.5px;
            font-weight: 600;
            color: #e6b873;
        }

        .botones-der {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        @keyframes aparecer {
            from { opacity: 0; transform: scale(0.97); }
            to { opacity: 1; transform: scale(1); }
        }
    </style>
</head>
<body>
<script>
const nombreJugador = "Explorador";

function crearEl(tag, clase, texto, padre) {
    const el = document.createElement(tag);
    if (clase) el.className = clase;
    if (texto !== undefined && texto !== null) el.textContent = texto;
    if (padre) padre.appendChild(el);
    return el;
}

const pFondo = crearEl("canvas", "", null, document.body);
pFondo.id = "particulas-fondo";

// 1. BARRA SUPERIOR
const topBar = crearEl("div", "top-bar", null, document.body);
const tituloGrupo = crearEl("div", "titulo-grupo", null, topBar);
crearEl("h1", "titulo-top", "EL ESPEJO DE LA MATLAZIHUA", tituloGrupo);
crearEl("p", "subtitulo-top", "Region Papaloapan - Constelaciones sobre el Rio de las Mariposas", tituloGrupo);
const statsGrupo = crearEl("div", "stats-grupo", null, topBar);
crearEl("span", "stat-pill", "Explorador: " + nombreJugador, statsGrupo);
const pillEnlaces = crearEl("span", "stat-pill", "Enlaces: ", statsGrupo);
const hudEnlaces = crearEl("span", "", "0", pillEnlaces);
pillEnlaces.appendChild(document.createTextNode(" / 4"));
const pillPts = crearEl("span", "stat-pill", "Sabiduria: ", statsGrupo);
const hudPts = crearEl("span", "", "0", pillPts);
pillPts.appendChild(document.createTextNode(" pts"));
// 2. ESCENARIO AMPLIO
const escenario = crearEl("div", "escenario-amplio", null, document.body);
const cvs = crearEl("canvas", "", null, escenario);
cvs.id = "canvasEspejo";
cvs.width = 1120;
cvs.height = 510;
const ctx = cvs.getContext("2d");
// 3. BARRA INFERIOR
const footer = crearEl("div", "footer-acciones", null, document.body);
const feedbackBarra = crearEl("div", "feedback-barra", "Arrastra un hilo de luz desde un Enigma (izquierda) hasta su Simbolo (derecha).", footer);
const botonesDer = crearEl("div", "botones-der", null, footer);
const btnInstrucciones = crearEl("button", "btn-codice btn-secundario", "INSTRUCCIONES", botonesDer);
const btnReiniciar = crearEl("button", "btn-codice btn-secundario", "NUEVA CONSTELACION", botonesDer);
const btnMapa = crearEl("button", "btn-codice btn-secundario", "IR AL MAPA", botonesDer);
// 4. MODAL DE INSTRUCCIONES UNICO
const pantInicio = crearEl("div", "pantalla-overlay", null, document.body);
const modalInicio = crearEl("div", "modal-codice", null, pantInicio);
crearEl("span", "etiqueta-codice", "Papaloapan - Oaxaca Magico (Carlos Basauri, SEP)", modalInicio);
crearEl("div", "box-titulo", "CONSTELACIONES DE LA MUJER DEL RIO", modalInicio);
crearEl("div", "box-texto", "Bienvenido " + nombreJugador + ". Sobre las aguas tranquilas del Papaloapan se reflejan las estrellas que guardan la leyenda de La Matlazihua. Une cada enigma con su simbolo:", modalInicio);
const abanico = crearEl("div", "abanico-pasos", null, modalInicio);
const hojasData = new Array(
{ num: "I", tit: "TOCA UN NODO DE ENIGMA", desc: "Haz clic y mantén presionado sobre una esfera luminosa del lado izquierdo del espejo de agua." },
{ num: "II", tit: "TRAZA EL HILO DE LUZ", desc: "Arrastra el rayo dorado sobre el agua hasta soltarlo en el simbolo correspondiente del lado derecho." },
{ num: "III", tit: "REVELA LA LEYENDA", desc: "Cada conexion correcta formara un puente estelar y te contara un secreto del Papaloapan." }
);
hojasData.forEach(h => {
const hoja = crearEl("div", "hoja-abanico", null, abanico);
crearEl("div", "astro-icono", h.num, hoja);
crearEl("div", "titulo-hoja", h.tit, hoja);
crearEl("div", "desc-hoja", h.desc, hoja);
});
const btnIniciar = crearEl("button", "btn-codice btn-pulso", "ILUMINAR EL ESPEJO DE AGUA", modalInicio);
// 5. MODAL DATO CURIOSO
const pantDato = crearEl("div", "pantalla-overlay", null, document.body);
pantDato.style.display = "none";
const modalDato = crearEl("div", "modal-codice", null, pantDato);
modalDato.style.maxWidth = "650px";
crearEl("span", "etiqueta-codice", "Reflejo Ancestral Descifrado", modalDato);
const datoTitulo = crearEl("div", "box-titulo", "ENLACE SAGRADO", modalDato);
const datoTexto = crearEl("div", "caja-dato-curioso", "", modalDato);
const btnSeguir = crearEl("button", "btn-codice btn-pulso", "CONTINUAR TRAZANDO", modalDato);
// --- SONIDOS ---
function tocarSonido(tipo) {
try {
const audioCtx = new (window.AudioContext || window.webkitAudioContext)();
const osc = audioCtx.createOscillator();
const gain = audioCtx.createGain();
osc.connect(gain);
gain.connect(audioCtx.destination);
if (tipo === 'clic') {
osc.type = 'sine';
osc.frequency.setValueAtTime(440, audioCtx.currentTime);
osc.frequency.exponentialRampToValueAtTime(660, audioCtx.currentTime + 0.08);
gain.gain.setValueAtTime(0.08, audioCtx.currentTime);
gain.gain.exponentialRampToValueAtTime(0.001, audioCtx.currentTime + 0.09);
osc.start(); osc.stop(audioCtx.currentTime + 0.09);
} else if (tipo === 'ok') {
osc.type = 'sine';
osc.frequency.setValueAtTime(523.25, audioCtx.currentTime);
osc.frequency.setValueAtTime(659.25, audioCtx.currentTime + 0.12);
osc.frequency.setValueAtTime(783.99, audioCtx.currentTime + 0.24);
gain.gain.setValueAtTime(0.15, audioCtx.currentTime);
gain.gain.exponentialRampToValueAtTime(0.001, audioCtx.currentTime + 0.5);
osc.start(); osc.stop(audioCtx.currentTime + 0.5);
} else {
osc.type = 'sawtooth';
osc.frequency.setValueAtTime(160, audioCtx.currentTime);
osc.frequency.linearRampToValueAtTime(90, audioCtx.currentTime + 0.3);
gain.gain.setValueAtTime(0.12, audioCtx.currentTime);
gain.gain.exponentialRampToValueAtTime(0.001, audioCtx.currentTime + 0.32);
osc.start(); osc.stop(audioCtx.currentTime + 0.32);
}
} catch (e) {}
}
// --- BANCO DE LEYENDA DE LA MATLAZIHUA (PAPALOAPAN) ---
const paresLeyenda = new Array(
{
id: 1,
izq: "Espiritu femenino de vestido blanco que aparece en las riberas nocturnas.",
der: "LA MATLAZIHUA",
dato: "Leyenda del Papaloapan: Su nombre nahuatl significa 'Mujer de las redes'. Aparece junto a los rios y caminos solitarios para dar una leccion a quienes actuan con imprudencia."
},
{
id: 2,
izq: "Caudaloso rio oaxaqueno cuyo nombre significa 'Rio de las Mariposas'.",
der: "RIO PAPALOAPAN",
dato: "Geografia Viva: El Papaloapan nace en las montanas de Oaxaca y recorre Tuxtepec llevando fertilidad a toda la cuenca."
},
{
id: 3,
izq: "Pueblos originarios de la Cuenca que conservan los relatos del agua.",
der: "CHINANTECOS Y MAZATECOS",
dato: "Fuente Bibliografica (Carlos Basauri, SEP): Los pueblos chinantecos y mazatecos de la cuenca transmiten de forma oral el respeto sagrado hacia los rios y manantiales."
},
{
id: 4,
izq: "Fenomeno atmosferico que cubre el rio cuando surge la mujer de agua.",
der: "LA NEBLINA NOCTURNA",
dato: "Atmosfera del Relato: Cuentan los abuelos de Tuxtepec que antes de escuchar el canto o ver la silueta de la Matlazihua, una bruma blanca cubre los remansos del rio."
}
);
let nodosIzq = new Array();
let nodosDer = new Array();
let conexiones = new Array();
let ondasAgua = new Array();
let arrastrandoNodo = null;
let mouseX = 0;
let mouseY = 0;
let puntos = 0;
let t = 0;
function mezclar(arr) {
let copia = arr.slice();
for (let i = copia.length - 1; i > 0; i--) {
const j = Math.floor(Math.random() * (i + 1));
const tmp = copia[i];
copia[i] = copia[j];
copia[j] = tmp;
}
return copia;
}
function inicializarEspejo() {
conexiones = new Array();
arrastrandoNodo = null;
hudEnlaces.textContent = "0";
feedbackBarra.textContent = "Arrastra un hilo de luz desde un Enigma (izquierda) hasta su Simbolo (derecha).";
feedbackBarra.style.color = "#e6b873";
const izqMezclados = mezclar(paresLeyenda);
const derMezclados = mezclar(paresLeyenda);
nodosIzq = izqMezclados.map((item, idx) => ({
id: item.id,
lado: "izq",
x: 330,
baseY: 95 + idx * 110,
y: 95 + idx * 110,
r: 16,
texto: item.izq,
dato: item.dato,
titulo: item.der,
conectado: false,
fase: idx * 1.1
}));
nodosDer = derMezclados.map((item, idx) => ({
id: item.id,
lado: "der",
x: 790,
baseY: 95 + idx * 110,
y: 95 + idx * 110,
r: 16,
texto: item.der,
conectado: false,
fase: idx * 1.4 + 0.5
}));
}
function crearOnda(x, y, color) {
ondasAgua.push({ x: x, y: y, r: 10, maxR: 95, alpha: 0.9, color: color });
}
function obtenerCoords(e) {
const rect = cvs.getBoundingClientRect();
const scaleX = cvs.width / rect.width;
const scaleY = cvs.height / rect.height;
const clientX = e.touches ? e.touches[0].clientX : e.clientX;
const clientY = e.touches ? e.touches[0].clientY : e.clientY;
return {
x: (clientX - rect.left) * scaleX,
y: (clientY - rect.top) * scaleY
};
}
function iniciarArrastre(e) {
const pos = obtenerCoords(e);
mouseX = pos.x;
mouseY = pos.y;
for (let i = 0; i < nodosIzq.length; i++) {
let n = nodosIzq[i];
if (!n.conectado && Math.hypot(pos.x - n.x, pos.y - n.y) <= 32) {
tocarSonido('clic');
arrastrandoNodo = n;
crearOnda(n.x, n.y, "#ffd166");
break;
}
}
}
function moverArrastre(e) {
if (!arrastrandoNodo) return;
if (e.cancelable) e.preventDefault();
const pos = obtenerCoords(e);
mouseX = pos.x;
mouseY = pos.y;
}
function soltarArrastre() {
if (!arrastrandoNodo) return;
let destinoEncontrado = null;
for (let i = 0; i < nodosDer.length; i++) {
let n = nodosDer[i];
if (!n.conectado && Math.hypot(mouseX - n.x, mouseY - n.y) <= 38) {
destinoEncontrado = n;
break;
}
}
if (destinoEncontrado) {
if (destinoEncontrado.id === arrastrandoNodo.id) {
tocarSonido('ok');
arrastrandoNodo.conectado = true;
destinoEncontrado.conectado = true;
conexiones.push({ desde: arrastrandoNodo, hasta: destinoEncontrado });
puntos += 25;
hudPts.textContent = puntos;
hudEnlaces.textContent = conexiones.length;
crearOnda(destinoEncontrado.x, destinoEncontrado.y, "#6ee7b7");
feedbackBarra.textContent = "Constelacion formada: " + arrastrandoNodo.titulo + " (+25 PTS)";
feedbackBarra.style.color = "#6ee7b7";
datoTitulo.textContent = arrastrandoNodo.titulo + " (+25 PTS)";
datoTexto.textContent = arrastrandoNodo.dato;
pantDato.style.display = "flex";
} else {
tocarSonido('err');
crearOnda(mouseX, mouseY, "#ff4d6d");
feedbackBarra.textContent = "Ese reflejo no corresponde al enigma. Intenta con otra estrella.";
feedbackBarra.style.color = "#ff8fa3";
}
}
arrastrandoNodo = null;
}
cvs.addEventListener("mousedown", iniciarArrastre);
window.addEventListener("mousemove", moverArrastre);
window.addEventListener("mouseup", soltarArrastre);
cvs.addEventListener("touchstart", iniciarArrastre, { passive: false });
window.addEventListener("touchmove", moverArrastre, { passive: false });
window.addEventListener("touchend", soltarArrastre);
btnSeguir.onclick = () => {
tocarSonido('clic');
pantDato.style.display = "none";
if (conexiones.length === paresLeyenda.length) {
datoTitulo.textContent = "GUARDIAN DEL ESPEJO DEL PAPALOAPAN";
datoTexto.textContent = "Has unido todas las estrellas de la leyenda de La Matlazihua y acumulado " + puntos + " puntos de sabiduria.";
btnSeguir.textContent = "TRAZAR DE NUEVO";
btnSeguir.onclick = () => {
btnSeguir.textContent = "CONTINUAR TRAZANDO";
pantDato.style.display = "none";
inicializarEspejo();
};
pantDato.style.display = "flex";
}
};
function dibujarEspejo() {
t++;
ctx.clearRect(0, 0, cvs.width, cvs.height);
// 1. Fondo de agua nocturna profunda
let bg = ctx.createRadialGradient(560, 255, 40, 560, 255, 650);
bg.addColorStop(0, "#132c33");
bg.addColorStop(0.55, "#0b1a1f");
bg.addColorStop(1, "#050c0f");
ctx.fillStyle = bg;
ctx.fillRect(0, 0, cvs.width, cvs.height);
// 2. Mandala / Brujula Astral girando suavemente en el centro del agua
ctx.save();
ctx.translate(560, 255);
ctx.rotate(t * 0.003);
ctx.strokeStyle = "rgba(230, 184, 115, 0.14)";
ctx.lineWidth = 1.5;
ctx.beginPath(); ctx.arc(0, 0, 145, 0, Math.PI * 2); ctx.stroke();
ctx.beginPath(); ctx.arc(0, 0, 95, 0, Math.PI * 2); ctx.stroke();
for (let a = 0; a < 8; a++) {
ctx.rotate(Math.PI / 4);
ctx.beginPath();
ctx.moveTo(0, -145);
ctx.lineTo(0, 145);
ctx.stroke();
}
ctx.restore();
// 3. Ondas expansivas en el agua
for (let i = ondasAgua.length - 1; i >= 0; i--) {
let o = ondasAgua[i];
o.r += 2.2;
o.alpha -= 0.022;
if (o.alpha <= 0) {
ondasAgua.splice(i, 1);
continue;
}
ctx.save();
ctx.globalAlpha = o.alpha;
ctx.strokeStyle = o.color;
ctx.lineWidth = 2;
ctx.beginPath();
ctx.arc(o.x, o.y, o.r, 0, Math.PI * 2);
ctx.stroke();
ctx.restore();
}
// 4. Conexiones ya logradas (hilos dorados/turquesa brillantes)
conexiones.forEach(con => {
ctx.save();
ctx.shadowBlur = 16;
ctx.shadowColor = "#6ee7b7";
ctx.strokeStyle = "#6ee7b7";
ctx.lineWidth = 3;
ctx.beginPath();
ctx.moveTo(con.desde.x, con.desde.y);
ctx.quadraticCurveTo(560, (con.desde.y + con.hasta.y) / 2 + Math.sin(t * 0.06) * 15, con.hasta.x, con.hasta.y);
ctx.stroke();
ctx.restore();
});
// 5. Hilo luminoso mientras el jugador arrastra
if (arrastrandoNodo) {
ctx.save();
ctx.shadowBlur = 18;
ctx.shadowColor = "#ffd166";
ctx.strokeStyle = "#ffd166";
ctx.lineWidth = 3;
ctx.setLineDash(new Array(8, 6));
ctx.beginPath();
ctx.moveTo(arrastrandoNodo.x, arrastrandoNodo.y);
ctx.lineTo(mouseX, mouseY);
ctx.stroke();
ctx.restore();
}
// 6. Dibujar Nodos Izquierdos (Enigmas)
nodosIzq.forEach(n => {
n.y = n.baseY + Math.sin(t * 0.04 + n.fase) * 4;
// Tarjeta de texto a la izquierda del nodo
ctx.fillStyle = n.conectado ? "rgba(27, 56, 45, 0.75)" : "rgba(36, 17, 7, 0.9)";
ctx.strokeStyle = n.conectado ? "#6ee7b7" : "#9c6631";
ctx.lineWidth = 1.5;
ctx.fillRect(24, n.y - 34, 282, 68);
ctx.strokeRect(24, n.y - 34, 282, 68);
// Dividir texto en 2 o 3 lineas legibles
ctx.fillStyle = "#f3e5d8";
ctx.font = "600 12px 'Montserrat', sans-serif";
ctx.textAlign = "left";
dibujarTextoMultilinea(ctx, n.texto, 38, n.y - 12, 255, 16);
// Esfera luminosa del nodo
ctx.save();
ctx.shadowBlur = 18;
ctx.shadowColor = n.conectado ? "#6ee7b7" : "#ffd166";
ctx.fillStyle = n.conectado ? "#6ee7b7" : "#ffd166";
ctx.beginPath();
ctx.arc(n.x, n.y, n.r, 0, Math.PI * 2);
ctx.fill();
ctx.restore();
});
// 7. Dibujar Nodos Derechos (Simbolos)
nodosDer.forEach(n => {
n.y = n.baseY + Math.sin(t * 0.04 + n.fase) * 4;
// Esfera luminosa del nodo
ctx.save();
ctx.shadowBlur = 18;
ctx.shadowColor = n.conectado ? "#6ee7b7" : "#5ce1e6";
ctx.fillStyle = n.conectado ? "#6ee7b7" : "#5ce1e6";
ctx.beginPath();
ctx.arc(n.x, n.y, n.r, 0, Math.PI * 2);
ctx.fill();
ctx.restore();
// Tarjeta de titulo a la derecha del nodo
ctx.fillStyle = n.conectado ? "rgba(27, 56, 45, 0.75)" : "rgba(36, 17, 7, 0.9)";
ctx.strokeStyle = n.conectado ? "#6ee7b7" : "#9c6631";
ctx.lineWidth = 1.5;
ctx.fillRect(814, n.y - 28, 280, 56);
ctx.strokeRect(814, n.y - 28, 280, 56);
ctx.fillStyle = "#ffd166";
ctx.font = "bold 13.5px 'Cinzel', serif";
ctx.textAlign = "center";
ctx.fillText(n.texto, 954, n.y + 5);
});
requestAnimationFrame(dibujarEspejo);
}
function dibujarTextoMultilinea(contexto, texto, x, y, maxAncho, altoLinea) {
const palabras = texto.split(" ");
let linea = "";
let posY = y;
for (let n = 0; n < palabras.length; n++) {
let prueba = linea + palabras[n] + " ";
let ancho = contexto.measureText(prueba).width;
if (ancho > maxAncho && n > 0) {
contexto.fillText(linea, x, posY);
linea = palabras[n] + " ";
posY += altoLinea;
} else {
linea = prueba;
}
}
contexto.fillText(linea, x, posY);
}
// Chispas doradas de fondo
const pCtx = pFondo.getContext("2d");
function ajustarFondo() {
pFondo.width = window.innerWidth;
pFondo.height = window.innerHeight;
}
window.addEventListener("resize", ajustarFondo);
ajustarFondo();
let chispasFondo = Array.from({length: 55}, (_, i) => ({
x: i < 30 ? Math.random() * (pFondo.width * 0.25) : Math.random() * pFondo.width,
y: i < 30 ? pFondo.height - Math.random() * (pFondo.height * 0.35) : Math.random() * pFondo.height,
r: Math.random() * 2.5 + 1,
vy: -(Math.random() * 0.45 + 0.15),
vx: (Math.random() - 0.5) * 0.25,
alpha: Math.random() * 0.75 + 0.25
}));
function animarFondo() {
pCtx.clearRect(0, 0, pFondo.width, pFondo.height);
chispasFondo.forEach((c, i) => {
c.y += c.vy;
c.x += c.vx;
if (c.y < 0) {
c.y = pFondo.height;
c.x = i < 30 ? Math.random() * (pFondo.width * 0.25) : Math.random() * pFondo.width;
}
pCtx.beginPath();
pCtx.arc(c.x, c.y, c.r, 0, Math.PI * 2);
pCtx.fillStyle = "rgba(242, 166, 65, " + c.alpha + ")";
pCtx.fill();
});
requestAnimationFrame(animarFondo);
}
btnIniciar.onclick = () => {
tocarSonido('ok');
pantInicio.style.display = "none";
};
btnInstrucciones.onclick = () => {
tocarSonido('clic');
pantInicio.style.display = "flex";
};
btnReiniciar.onclick = () => {
tocarSonido('clic');
inicializarEspejo();
};
btnMapa.textContent = "VOLVER A JUEGOS";
btnMapa.onclick = () => {
location.href = '../tarjetas_juegos/papaloapan.php';
};
inicializarEspejo();
dibujarEspejo();
animarFondo();

</script>
</body>
</html>

