<?php
session_start();
$nombre = isset($_SESSION['alumno_nombre']) ? $_SESSION['alumno_nombre'] : "Explorador";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>El Pulso del Papaloapan - La Matlazihua</title>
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
            max-width: 1160px;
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

        /* PANEL ENIGMA SUPERIOR DESPEJADO */
        .panel-enigma {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 1160px;
            background: linear-gradient(90deg, rgba(36, 17, 7, 0.6) 0%, rgba(56, 27, 11, 0.95) 50%, rgba(36, 17, 7, 0.6) 100%);
            border-top: 1px solid #b87a3d;
            border-bottom: 1px solid #b87a3d;
            padding: 14px 24px;
            margin: 10px 0;
            text-align: center;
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

        .texto-pregunta {
            font-size: 17px;
            font-weight: 600;
            color: #ffffff;
            line-height: 1.45;
            margin-bottom: 14px;
        }

        .controles-ritmo {
            display: flex;
            justify-content: center;
            gap: 22px;
            flex-wrap: wrap;
        }

        /* ESCENARIO PANORAMICO DEL TAMBOR Y LA ONDA */
        .escenario-amplio {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 1160px;
            height: 350px;
            border-radius: 14px;
            overflow: hidden;
            border: 1.5px solid #b87a3d;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.9), 0 0 30px rgba(230, 184, 115, 0.12);
            background: #0c1214;
        }

        canvas#canvasRitmo {
            width: 100%;
            height: 100%;
            display: block;
        }

        /* MODAL DE INSTRUCCIONES UNICO: TRES TAMBORES CIRCULARES */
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
            max-width: 860px;
            width: 100%;
            box-shadow: 0 25px 70px rgba(0, 0, 0, 0.95), inset 0 0 30px rgba(230, 184, 115, 0.1);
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

        /* Diseno exclusivo: Tres Medallones / Tambores Concentricos */
        .tambores-grid {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-bottom: 26px;
            flex-wrap: wrap;
        }

        .tambor-card {
            flex: 1 1 220px;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 14px;
        }

        .parche-tambor {
            width: 84px;
            height: 84px;
            border-radius: 50%;
            background: radial-gradient(circle, #4a230d 0%, #1a0b04 80%);
            border: 2px solid #ffd166;
            box-shadow: 0 0 0 5px rgba(184, 122, 61, 0.25), 0 0 22px rgba(255, 209, 102, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Cinzel', serif;
            font-weight: 800;
            font-size: 18px;
            color: #ffd166;
            margin-bottom: 14px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .tambor-card:hover .parche-tambor {
            transform: scale(1.1);
            box-shadow: 0 0 0 8px rgba(92, 225, 230, 0.25), 0 0 28px rgba(92, 225, 230, 0.5);
            border-color: #5ce1e6;
            color: #5ce1e6;
        }

        .titulo-tambor {
            font-family: 'Cinzel', serif;
            font-size: 13.5px;
            font-weight: 700;
            color: #ffd166;
            margin-bottom: 5px;
        }

        .desc-tambor {
            font-size: 12.5px;
            color: #d6c3b0;
            line-height: 1.45;
        }

        .caja-dato-curioso {
            background: #241107;
            border: 1px solid #b87a3d;
            border-left: 4px solid #ffd166;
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
            padding: 13px 34px;
            font-family: 'Montserrat', sans-serif;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 1.8px;
            text-transform: uppercase;
            background: linear-gradient(180deg, #5c2b10 0%, #3d1b09 100%);
            color: #f3e5d8;
            border: 1px solid #d4954a;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.2s ease;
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

        .btn-verdadero:hover {
            border-color: #6ee7b7;
            box-shadow: 0 6px 0 #1a0902, 0 0 22px rgba(110, 231, 183, 0.45);
        }

        .btn-falso:hover {
            border-color: #ff8fa3;
            box-shadow: 0 6px 0 #1a0902, 0 0 22px rgba(255, 143, 163, 0.45);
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
            max-width: 1160px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 10px;
            flex-wrap: wrap;
            gap: 12px;
        }

.tip-control {
font-size: 12.5px;
color: #b89f88;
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
.flash-dano { animation: sacudir 0.35s ease 2; }
@keyframes sacudir {
25% { transform: translateX(-6px); filter: brightness(1.3); }
75% { transform: translateX(6px); filter: brightness(1.3); }
}</style>
</head>
<body>
<script>
const nombreJugador = "<?= htmlspecialchars($nombre) ?>";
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
crearEl("h1", "titulo-top", "EL PULSO DEL PAPALOAPAN", tituloGrupo);
crearEl("p", "subtitulo-top", "Region Papaloapan - Compas Nocturno de La Matlazihua", tituloGrupo);
const statsGrupo = crearEl("div", "stats-grupo", null, topBar);
crearEl("span", "stat-pill", "Musico: " + nombreJugador, statsGrupo);
const pillRacha = crearEl("span", "stat-pill", "Racha: ", statsGrupo);
const hudRacha = crearEl("span", "", "0", pillRacha);
const pillPts = crearEl("span", "stat-pill", "Sabiduria: ", statsGrupo);
const hudPts = crearEl("span", "", "0", pillPts);
pillPts.appendChild(document.createTextNode(" / 150 pts"));
// 2. PANEL DE ENIGMA Y BOTONES DE RESPUESTA
const panelEnigma = crearEl("div", "panel-enigma", null, document.body);
crearEl("span", "etiqueta-codice", "Responde justo cuando la Esfera Sonora cruce el Anillo Dorado del centro", panelEnigma);
const txtPregunta = crearEl("div", "texto-pregunta", "Invocando el compas del rio...", panelEnigma);
const controlesRitmo = crearEl("div", "controles-ritmo", null, panelEnigma);
const btnVerdadero = crearEl("button", "btn-codice btn-verdadero", "VERDADERO (V)", controlesRitmo);
const btnFalso = crearEl("button", "btn-codice btn-falso", "FALSO (F)", controlesRitmo);
// 3. ESCENARIO PANORAMICO DEL TAMBOR Y LA ONDA
const escenario = crearEl("div", "escenario-amplio", null, document.body);
const cvs = crearEl("canvas", "", null, escenario);
cvs.id = "canvasRitmo";
cvs.width = 1100;
cvs.height = 350;
const ctx = cvs.getContext("2d");
// 4. BARRA INFERIOR
const footer = crearEl("div", "footer-acciones", null, document.body);
crearEl("span", "tip-control", "Consejo: Puedes usar las teclas [V] para Verdadero y [F] para Falso para mayor precision ritmica.", footer);
const botonesDer = crearEl("div", "botones-der", null, footer);
const btnInstrucciones = crearEl("button", "btn-codice btn-secundario", "INSTRUCCIONES", botonesDer);
const btnCambiar = crearEl("button", "btn-codice btn-secundario", "CAMBIAR ENIGMA", botonesDer);
const btnMapa = crearEl("button", "btn-codice btn-secundario", "IR AL MAPA", botonesDer);
// 5. MODAL DE INSTRUCCIONES UNICO (TRES TAMBORES CIRCULARES)
const pantInicio = crearEl("div", "pantalla-overlay", null, document.body);
const modalInicio = crearEl("div", "modal-codice", null, pantInicio);
crearEl("span", "etiqueta-codice", "Papaloapan - Oaxaca Magico (Carlos Basauri, SEP)", modalInicio);
crearEl("div", "box-titulo", "EL TAMBOR DE LA MUJER DEL RIO", modalInicio);
crearEl("div", "box-texto", "Bienvenido " + nombreJugador + ". Junto a las aguas del Papaloapan resuena un pulso ancestral que guarda la leyenda de La Matlazihua. Domina el compas:", modalInicio);
const tamboresGrid = crearEl("div", "tambores-grid", null, modalInicio);
const tamboresData = new Array(
{ num: "I", tit: "LEE EL ENIGMA SUPERIOR", desc: "Analiza la afirmacion sobre la leyenda de La Matlazihua y la Cuenca del Papaloapan." },
{ num: "II", tit: "VIGILA EL ANILLO DORADO", desc: "Observa como la Esfera de Luz viaja por la onda sonora hacia el circulo sagrado del centro." },
{ num: "III", tit: "GOLPEA A TIEMPO", desc: "Presiona VERDADERO o FALSO justo cuando la esfera cruce el centro para ganar el doble de puntos." }
);
tamboresData.forEach(tb => {
const card = crearEl("div", "tambor-card", null, tamboresGrid);
crearEl("div", "parche-tambor", tb.num, card);
crearEl("div", "titulo-tambor", tb.tit, card);
crearEl("div", "desc-tambor", tb.desc, card);
});
const btnIniciar = crearEl("button", "btn-codice btn-pulso", "INICIAR COMPAS DEL RIO", modalInicio);
// 6. MODAL DE RESULTADO Y DATO CURIOSO
const pantResultado = crearEl("div", "pantalla-overlay", null, document.body);
pantResultado.style.display = "none";
const modalRes = crearEl("div", "modal-codice", null, pantResultado);
modalRes.style.maxWidth = "650px";
const resTitulo = crearEl("div", "box-titulo", "COMPAS EVALUADO", modalRes);
const resDato = crearEl("div", "caja-dato-curioso", "", modalRes);
const btnContinuar = crearEl("button", "btn-codice btn-pulso", "SIGUIENTE COMPAS", modalRes);
// --- SONIDOS ---
function tocarSonido(tipo) {
try {
const audioCtx = new (window.AudioContext || window.webkitAudioContext)();
const osc = audioCtx.createOscillator();
const gain = audioCtx.createGain();
osc.connect(gain);
gain.connect(audioCtx.destination);
if (tipo === 'clic') {
osc.type = 'triangle';
osc.frequency.setValueAtTime(380, audioCtx.currentTime);
osc.frequency.exponentialRampToValueAtTime(560, audioCtx.currentTime + 0.08);
gain.gain.setValueAtTime(0.08, audioCtx.currentTime);
gain.gain.exponentialRampToValueAtTime(0.001, audioCtx.currentTime + 0.09);
osc.start(); osc.stop(audioCtx.currentTime + 0.09);
} else if (tipo === 'perfecto') {
osc.type = 'sine';
osc.frequency.setValueAtTime(523.25, audioCtx.currentTime);
osc.frequency.setValueAtTime(659.25, audioCtx.currentTime + 0.1);
osc.frequency.setValueAtTime(783.99, audioCtx.currentTime + 0.2);
osc.frequency.setValueAtTime(1046.5, audioCtx.currentTime + 0.3);
gain.gain.setValueAtTime(0.16, audioCtx.currentTime);
gain.gain.exponentialRampToValueAtTime(0.001, audioCtx.currentTime + 0.55);
osc.start(); osc.stop(audioCtx.currentTime + 0.55);
} else if (tipo === 'bien') {
osc.type = 'sine';
osc.frequency.setValueAtTime(440, audioCtx.currentTime);
osc.frequency.setValueAtTime(554.37, audioCtx.currentTime + 0.14);
gain.gain.setValueAtTime(0.13, audioCtx.currentTime);
gain.gain.exponentialRampToValueAtTime(0.001, audioCtx.currentTime + 0.4);
osc.start(); osc.stop(audioCtx.currentTime + 0.4);
} else {
osc.type = 'sawtooth';
osc.frequency.setValueAtTime(150, audioCtx.currentTime);
osc.frequency.linearRampToValueAtTime(75, audioCtx.currentTime + 0.35);
gain.gain.setValueAtTime(0.14, audioCtx.currentTime);
gain.gain.exponentialRampToValueAtTime(0.001, audioCtx.currentTime + 0.36);
osc.start(); osc.stop(audioCtx.currentTime + 0.36);
}
} catch (e) {}
}
// --- BANCO DE 12 PREGUNTAS SOBRE LA MATLAZIHUA Y EL PAPALOAPAN ---
const bancoRitmo = new Array(
{
q: "La Matlazihua es una leyenda de la Cuenca del Papaloapan sobre una mujer misteriosa que aparece junto al rio.",
ans: true,
dato: "Verdadero. Segun la tradicion oral documentada por Carlos Basauri (SEP), la mujer del rio surge entre la bruma nocturna en las riberas del Papaloapan."
},
{
q: "En lengua nahuatl, el nombre 'Matlazihua' significa 'Mujer de las redes' o la que envuelve con su encanto.",
ans: true,
dato: "Verdadero. Proviene de 'matlatl' (red) y 'cihuatl' (mujer), haciendo referencia a como desorienta a quienes caminan imprudentemente de noche."
},
{
q: "Segun los abuelos de Tuxtepec, la Matlazihua aparece al mediodia bajo el sol brillante en medio del mercado.",
ans: false,
dato: "Falso. La leyenda cuenta que aparece por las noches o madrugadas junto a los remansos del rio y veredas solitarias envueltas en neblina."
},
{
q: "El nombre del rio Papaloapan significa en nahuatl 'Rio de las Mariposas'.",
ans: true,
dato: "Verdadero. De 'papalotl' (mariposa) y 'apan' (rio). Sus aguas fertiles banan toda la cuenca norte de Oaxaca."
},
{
q: "Los pueblos originarios chinantecos y mazatecos habitan en la Cuenca del Papaloapan.",
ans: true,
dato: "Verdadero. Municipios como Tuxtepec, Usila, Ojitlan y Valle Nacional conservan la riqueza cultural chinanteca y mazateca."
},
{
q: "La leyenda de la Matlazihua ensena a los pobladores a caminar solos por rios peligrosos a medianoche.",
ans: false,
dato: "Falso. Al contrario, es un relato preventivo que ensena prudencia, respeto por la naturaleza nocturna y responsabilidad familiar."
},
{
q: "El antropologo Carlos Basauri estudio y publico las tradiciones indigenas de la Cuenca del Papaloapan para la SEP.",
ans: true,
dato: "Verdadero. Su obra 'La poblacion indigena de la Cuenca del Papaloapan' es una fuente clave sobre las costumbres y relatos de esta region."
},
{
q: "La ciudad de San Juan Bautista Tuxtepec es el corazon cultural y economico del Papaloapan oaxaqueno.",
ans: true,
dato: "Verdadero. Tuxtepec se ubica a orillas del rio Papaloapan y es famosa por su historia, musica y el baile Flor de Pina."
},
{
q: "La region de la Cuenca del Papaloapan se encuentra en la costa del Oceano Pacifico junto a Huatulco.",
ans: false,
dato: "Falso. El Papaloapan se ubica al norte de Oaxaca y sus aguas fluyen hacia la vertiente del Golfo de Mexico."
},
{
q: "Quienes son encantados por la voz de la mujer del rio suelen despertar al amanecer desorientados entre espinos.",
ans: true,
dato: "Verdadero. Los relatos populares cuentan que la neblina los hace perder el camino hasta que los primeros rayos del sol disipan el hechizo."
},
{
q: "En las selvas de la Chinantla dentro del Papaloapan habita el jaguar como especie sagrada.",
ans: true,
dato: "Verdadero. La selva humeda de la Chinantla es una de las zonas con mayor biodiversidad de Mexico."
},
{
q: "El relato de La Matlazihua esta clasificado como una leyenda tradicional de Oaxaca.",
ans: true,
dato: "Verdadero. Es una leyenda transmitida oralmente de generacion en generacion en los pueblos ribereños del Papaloapan."
}
);
let indicesDisponibles = new Array();
let retoActual = {};
let puntos = 0;
let racha = 0;
let juegoCorriendo = false;
let t = 0;
// Pulso de ritmo
let pulsoX = 120;
let pulsoDir = 1;
let velocidadPulso = 5.2;
let ondasImpacto = new Array();
function obtenerRetoSinRepetir() {
if (indicesDisponibles.length === 0) {
indicesDisponibles = bancoRitmo.map((_, i) => i);
}
const pos = Math.floor(Math.random() * indicesDisponibles.length);
const idx = indicesDisponibles.splice(pos, 1)[0];
return bancoRitmo[idx];
}
function cargarRetoRitmo() {
retoActual = obtenerRetoSinRepetir();
txtPregunta.textContent = retoActual.q;
velocidadPulso = 5.0 + Math.min(3.5, puntos / 45);
}
function crearOndaImpacto(x, y, color) {
ondasImpacto.push({ x: x, y: y, r: 15, maxR: 150, alpha: 1, color: color });
}
function iniciarRitmo() {
tocarSonido('perfecto');
pantInicio.style.display = "none";
if (puntos === 0) cargarRetoRitmo();
juegoCorriendo = true;
}
function evaluarRitmo(respuestaUsuario) {
if (!juegoCorriendo) return;
juegoCorriendo = false;
const centroX = cvs.width / 2; // 550
const distanciaCentro = Math.abs(pulsoX - centroX);
const enZonaPerfecta = distanciaCentro <= 68;
if (respuestaUsuario === retoActual.ans) {
racha++;
hudRacha.textContent = racha;
if (enZonaPerfecta) {
tocarSonido('perfecto');
puntos += 30;
crearOndaImpacto(pulsoX, 175, "#ffd166");
resTitulo.textContent = "COMPAS ANCESTRAL PERFECTO (+30 PTS)";
resTitulo.style.color = "#6ee7b7";
resDato.textContent = "Golpeaste justo en el corazon del tambor. " + retoActual.dato;
} else {
tocarSonido('bien');
puntos += 15;
crearOndaImpacto(pulsoX, 175, "#5ce1e6");
resTitulo.textContent = "SABIDURIA CORRECTA (+15 PTS)";
resTitulo.style.color = "#e6b873";
resDato.textContent = "Tu respuesta es correcta, aunque fuera del anillo central. " + retoActual.dato;
}
} else {
tocarSonido('err');
racha = 0;
hudRacha.textContent = racha;
crearOndaImpacto(pulsoX, 175, "#ff4d6d");
escenario.classList.add("flash-dano");
setTimeout(() => escenario.classList.remove("flash-dano"), 500);
resTitulo.textContent = "COMPAS PERDIDO";
resTitulo.style.color = "#ff8fa3";
resDato.textContent = "Repaso de la leyenda: " + retoActual.dato;
}
hudPts.textContent = puntos;
pantResultado.style.display = "flex";
}
btnContinuar.onclick = () => {
tocarSonido('clic');
pantResultado.style.display = "none";
if (puntos >= 150) {
resTitulo.textContent = "MAESTRO DEL PULSO DEL PAPALOAPAN";
resTitulo.style.color = "#ffd166";
resDato.textContent = "Has alcanzado " + puntos + " puntos dominando tanto el ritmo del tambor como los secretos de La Matlazihua.";
btnContinuar.textContent = "TOCAR DE NUEVO";
btnContinuar.onclick = () => {
btnContinuar.textContent = "SIGUIENTE COMPAS";
puntos = 0;
racha = 0;
hudPts.textContent = "0";
hudRacha.textContent = "0";
pantResultado.style.display = "none";
cargarRetoRitmo();
juegoCorriendo = true;
};
pantResultado.style.display = "flex";
return;
}
cargarRetoRitmo();
juegoCorriendo = true;
};
// Soporte de teclado (V y F)
window.addEventListener("keydown", e => {
if (!juegoCorriendo) return;
if (e.key === "v" || e.key === "V") evaluarRitmo(true);
if (e.key === "f" || e.key === "F") evaluarRitmo(false);
});
function dibujarEscenaRitmo() {
t++;
ctx.clearRect(0, 0, cvs.width, cvs.height);
// 1. Fondo nocturno profundo del rio
let bg = ctx.createRadialGradient(550, 175, 40, 550, 175, 620);
bg.addColorStop(0, "#24130a");
bg.addColorStop(0.6, "#120a06");
bg.addColorStop(1, "#080402");
ctx.fillStyle = bg;
ctx.fillRect(0, 0, cvs.width, cvs.height);
// 2. Movimiento pendular de la esfera sonora
if (juegoCorriendo) {
pulsoX += pulsoDir * velocidadPulso;
if (pulsoX >= cvs.width - 70) {
pulsoX = cvs.width - 70;
pulsoDir = -1;
}
if (pulsoX <= 70) {
pulsoX = 70;
pulsoDir = 1;
}
}
const centroX = cvs.width / 2;
const centroY = 175;
const enZona = Math.abs(pulsoX - centroX) <= 68;
// 3. Onda sinusoidal luminosa de extremo a extremo
ctx.save();
ctx.strokeStyle = "rgba(230, 184, 115, 0.35)";
ctx.lineWidth = 2.5;
ctx.beginPath();
for (let x = 50; x <= cvs.width - 50; x += 12) {
let distAlPulso = Math.abs(x - pulsoX);
let amplitud = distAlPulso < 140 ? (1 - distAlPulso / 140) * 48 : 6;
let y = centroY + Math.sin(x * 0.045 - t * 0.14) * amplitud;
if (x === 50) ctx.moveTo(x, y);
else ctx.lineTo(x, y);
}
ctx.stroke();
ctx.restore();
// 4. Anillo Sagrado de Sincronizacion en el centro (Tambor)
ctx.save();
ctx.shadowBlur = enZona ? 35 : 15;
ctx.shadowColor = enZona ? "#6ee7b7" : "#e6b873";
// Zona de impacto perfecto
ctx.fillStyle = enZona ? "rgba(110, 231, 183, 0.16)" : "rgba(230, 184, 115, 0.07)";
ctx.beginPath();
ctx.arc(centroX, centroY, 68, 0, Math.PI * 2);
ctx.fill();
ctx.strokeStyle = enZona ? "#6ee7b7" : "#b87a3d";
ctx.lineWidth = enZona ? 3.5 : 2;
ctx.beginPath();
ctx.arc(centroX, centroY, 68, 0, Math.PI * 2);
ctx.stroke();
// Anillo interior giratorio
ctx.translate(centroX, centroY);
ctx.rotate(t * 0.015);
ctx.strokeStyle = "rgba(255, 209, 102, 0.45)";
ctx.setLineDash(new Array(10, 8));
ctx.beginPath();
ctx.arc(0, 0, 46, 0, Math.PI * 2);
ctx.stroke();
ctx.restore();
// Etiqueta del centro
ctx.fillStyle = enZona ? "#6ee7b7" : "#e6b873";
ctx.font = "bold 11px 'Cinzel', serif";
ctx.textAlign = "center";
ctx.fillText(enZona ? "GOLPEA AHORA (+30)" : "COMPAS CENTRAL", centroX, centroY + 95);
// 5. Ondas expansivas al golpear
for (let i = ondasImpacto.length - 1; i >= 0; i--) {
let o = ondasImpacto[i];
o.r += 4;
o.alpha -= 0.025;
if (o.alpha <= 0) {
ondasImpacto.splice(i, 1);
continue;
}
ctx.save();
ctx.globalAlpha = o.alpha;
ctx.strokeStyle = o.color;
ctx.lineWidth = 3;
ctx.beginPath();
ctx.arc(o.x, o.y, o.r, 0, Math.PI * 2);
ctx.stroke();
ctx.restore();
}
// 6. Esfera Sonora Viajera
ctx.save();
ctx.shadowBlur = 28;
ctx.shadowColor = enZona ? "#6ee7b7" : "#ffd166";
ctx.fillStyle = enZona ? "#6ee7b7" : "#ffd166";
ctx.beginPath();
ctx.arc(pulsoX, centroY, enZona ? 20 : 16, 0, Math.PI * 2);
ctx.fill();
ctx.fillStyle = "#ffffff";
ctx.beginPath();
ctx.arc(pulsoX, centroY, 7, 0, Math.PI * 2);
ctx.fill();
ctx.restore();
requestAnimationFrame(dibujarEscenaRitmo);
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
btnIniciar.onclick = iniciarRitmo;
btnVerdadero.onclick = () => evaluarRitmo(true);
btnFalso.onclick = () => evaluarRitmo(false);
btnInstrucciones.onclick = () => {
tocarSonido('clic');
juegoCorriendo = false;
pantInicio.style.display = "flex";
};
btnCambiar.onclick = () => {
tocarSonido('clic');
if (juegoCorriendo) cargarRetoRitmo();
};
btnMapa.textContent = "VOLVER A JUEGOS";
btnMapa.onclick = () => {
location.href = '../tarjetas_juegos/papaloapan.php';
};
cargarRetoRitmo();
dibujarEscenaRitmo();
animarFondo();

</script>
</body>
</html>
