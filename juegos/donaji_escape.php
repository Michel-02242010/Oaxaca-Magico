<?php
session_start();
$nombre = isset($_SESSION['alumno_nombre']) ? $_SESSION['alumno_nombre'] : "Explorador";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>El Escape de Donaji - Valles Centrales</title>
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

        .panel-enigma {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 1180px;
            background: linear-gradient(90deg, rgba(36, 17, 7, 0.6) 0%, rgba(56, 27, 11, 0.95) 50%, rgba(36, 17, 7, 0.6) 100%);
            border-top: 1px solid #b87a3d;
            border-bottom: 1px solid #b87a3d;
            padding: 12px 24px;
            margin: 10px 0;
            text-align: center;
        }

        .etiqueta-codice {
            font-family: 'Cinzel', serif;
            font-size: 11px;
            letter-spacing: 2.8px;
            color: #e6b873;
            text-transform: uppercase;
            margin-bottom: 5px;
            display: block;
            font-weight: 700;
        }

        .texto-pregunta {
            font-size: 16.5px;
            font-weight: 600;
            color: #ffffff;
            line-height: 1.4;
        }

        .escenario-amplio {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 1180px;
            height: 460px;
            border-radius: 14px;
            overflow: hidden;
            border: 1.5px solid #b87a3d;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.9), 0 0 30px rgba(230, 184, 115, 0.12);
            background: #120804;
        }

        canvas#canvasDonaji {
            width: 100%;
            height: 100%;
            display: block;
            cursor: ns-resize;
            touch-action: none;
        }

        /* OVERLAY CENTRADO PARA INSTRUCCIONES Y RESULTADOS */
        .pantalla-overlay {
            position: fixed;
            inset: 0;
            background: rgba(15, 6, 2, 0.94);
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
            max-width: 820px;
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
            margin-bottom: 14px;
        }

        /* SIMULADOR TACTICO EN VIVO DENTRO DE INSTRUCCIONES */
        .visor-demo {
            width: 100%;
            height: 115px;
            background: linear-gradient(90deg, #120703 0%, #2b1408 50%, #120703 100%);
            border: 1.5px solid #9c6631;
            border-radius: 12px;
            margin: 12px 0 20px 0;
            position: relative;
            overflow: hidden;
            box-shadow: inset 0 0 25px rgba(0, 0, 0, 0.85);
        }

        .demo-donaji {
            position: absolute;
            left: 55px;
            top: 42px;
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: radial-gradient(circle, #fff8eb 0%, #ffd166 70%, #b87a3d 100%);
            box-shadow: 0 0 20px #ffd166, 0 0 35px rgba(255, 209, 102, 0.6);
            animation: esquivarDemo 3.6s infinite ease-in-out;
        }

        .demo-flecha {
            position: absolute;
            right: -40px;
            top: 24px;
            width: 38px;
            height: 4px;
            background: linear-gradient(90deg, #ffd166, #ff4d6d);
            box-shadow: 0 0 12px #ff4d6d;
            border-radius: 4px;
            animation: volarFlechaDemo 3.6s infinite linear;
        }

        .demo-portal {
            position: absolute;
            right: -60px;
            top: 56px;
            padding: 6px 14px;
            background: rgba(110, 231, 183, 0.18);
            border: 1.5px solid #6ee7b7;
            border-radius: 8px;
            color: #6ee7b7;
            font-family: 'Cinzel', serif;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1px;
            box-shadow: 0 0 18px rgba(110, 231, 183, 0.4);
            animation: moverPortalDemo 3.6s infinite linear;
        }

        .pildoras-accion {
            display: flex;
            justify-content: center;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 24px;
        }

        .pildora-mision {
            background: rgba(20, 9, 4, 0.9);
            border: 1px solid #b87a3d;
            border-radius: 30px;
            padding: 9px 16px;
            font-size: 12.5px;
            color: #f3e5d8;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: transform 0.25s ease, border-color 0.25s ease;
        }

        .pildora-mision:hover {
            transform: translateY(-3px);
            border-color: #ffd166;
        }

        .badge-clave {
            background: #e6b873;
            color: #1a0b04;
            font-family: 'Cinzel', serif;
            font-weight: 800;
            font-size: 10.5px;
            padding: 3px 8px;
            border-radius: 12px;
        }

        @keyframes esquivarDemo {
            0%, 100% { top: 20px; }
            35% { top: 68px; }
            75% { top: 62px; }
        }

        @keyframes volarFlechaDemo {
            0% { right: -50px; opacity: 1; }
            55% { right: 105%; opacity: 1; }
            56%, 100% { right: -50px; opacity: 0; }
        }

        @keyframes moverPortalDemo {
            0%, 30% { right: -140px; opacity: 0; }
            40% { opacity: 1; }
            90% { right: 82%; opacity: 1; transform: scale(1); }
            100% { right: 86%; opacity: 0; transform: scale(1.25); }
        }

        .caja-dato-curioso {
            background: #241107;
            border: 1px solid #b87a3d;
            border-left: 4px solid #6ee7b7;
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
}
</style>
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
crearEl("h1", "titulo-top", "LA PRINCESA DONAJI", tituloGrupo);
crearEl("p", "subtitulo-top", "Valles Centrales - Escape del Palacio de Monte Alban", tituloGrupo);
const statsGrupo = crearEl("div", "stats-grupo", null, topBar);
crearEl("span", "stat-pill", "Guerrero: " + nombreJugador, statsGrupo);
const pillVidas = crearEl("span", "stat-pill", "Lirios de Vida: ", statsGrupo);
const hudVidas = crearEl("span", "", "3", pillVidas);
const pillPts = crearEl("span", "stat-pill", "Sabiduria: ", statsGrupo);
const hudPts = crearEl("span", "", "0", pillPts);
pillPts.appendChild(document.createTextNode(" pts"));
// 2. PANEL ENIGMA SUPERIOR
const panelEnigma = crearEl("div", "panel-enigma", null, document.body);
crearEl("span", "etiqueta-codice", "Pasadizo Subterraneo - Esquiva las Flechas y Cruza el Portal Correcto", panelEnigma);
const txtPregunta = crearEl("div", "texto-pregunta", "Preparando la ruta de escape de Donaji...", panelEnigma);
// 3. ESCENARIO PANORAMICO DE ACCION
const escenario = crearEl("div", "escenario-amplio", null, document.body);
const cvs = crearEl("canvas", "", null, escenario);
cvs.id = "canvasDonaji";
cvs.width = 1120;
cvs.height = 460;
const ctx = cvs.getContext("2d");
// 4. BARRA INFERIOR
const footer = crearEl("div", "footer-acciones", null, document.body);
crearEl("span", "tip-control", "Mueve el raton arriba/abajo, desliza tu dedo o usa las flechas [Arriba / Abajo] para guiar a Donaji.", footer);
const botonesDer = crearEl("div", "botones-der", null, footer);
const btnInstrucciones = crearEl("button", "btn-codice btn-secundario", "INSTRUCCIONES", botonesDer);
const btnCambiar = crearEl("button", "btn-codice btn-secundario", "NUEVO PORTAL", botonesDer);
const btnMapa = crearEl("button", "btn-codice btn-secundario", "IR AL MAPA", botonesDer);
// 5. MODAL DE INSTRUCCIONES ATRACTIVO CON DEMO EN VIVO
const pantInicio = crearEl("div", "pantalla-overlay", null, document.body);
const modalInicio = crearEl("div", "modal-codice", null, pantInicio);
crearEl("span", "etiqueta-codice", "Valles Centrales - Mision de Rescate", modalInicio);
crearEl("div", "box-titulo", "EL ESCAPE DE LA PRINCESA DONAJI", modalInicio);
crearEl("div", "box-texto", "Atencion " + nombreJugador + ": los guardias vigilan los tuneles de Monte Alban. Guia la luz de Donaji hasta la libertad.", modalInicio);
const visorDemo = crearEl("div", "visor-demo", null, modalInicio);
crearEl("div", "demo-donaji", null, visorDemo);
crearEl("div", "demo-flecha", null, visorDemo);
crearEl("div", "demo-portal", "PORTAL CORRECTO", visorDemo);
const pildoras = crearEl("div", "pildoras-accion", null, modalInicio);
const m1 = crearEl("div", "pildora-mision", null, pildoras);
crearEl("span", "badge-clave", "ESQUIVA", m1);
m1.appendChild(document.createTextNode("Evita las flechas de fuego"));
const m2 = crearEl("div", "pildora-mision", null, pildoras);
crearEl("span", "badge-clave", "ELIGE", m2);
m2.appendChild(document.createTextNode("Cruza el portal con la respuesta correcta"));
const m3 = crearEl("div", "pildora-mision", null, pildoras);
crearEl("span", "badge-clave", "CONTROLES", m3);
m3.appendChild(document.createTextNode("Raton, dedo o flechas Arriba / Abajo"));
const btnIniciar = crearEl("button", "btn-codice btn-pulso", "CORRER POR EL TUNEL", modalInicio);
// 6. MODAL DE RESULTADO Y DATO CURIOSO
const pantResultado = crearEl("div", "pantalla-overlay", null, document.body);
pantResultado.style.display = "none";
const modalRes = crearEl("div", "modal-codice", null, pantResultado);
modalRes.style.maxWidth = "650px";
const resTitulo = crearEl("div", "box-titulo", "SELLO EVALUADO", modalRes);
const resDato = crearEl("div", "caja-dato-curioso", "", modalRes);
const btnContinuar = crearEl("button", "btn-codice btn-pulso", "CONTINUAR ESCAPE", modalRes);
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
} else if (tipo === 'ok') {
osc.type = 'sine';
osc.frequency.setValueAtTime(523.25, audioCtx.currentTime);
osc.frequency.setValueAtTime(659.25, audioCtx.currentTime + 0.11);
osc.frequency.setValueAtTime(783.99, audioCtx.currentTime + 0.22);
osc.frequency.setValueAtTime(1046.5, audioCtx.currentTime + 0.33);
gain.gain.setValueAtTime(0.15, audioCtx.currentTime);
gain.gain.exponentialRampToValueAtTime(0.001, audioCtx.currentTime + 0.55);
osc.start(); osc.stop(audioCtx.currentTime + 0.55);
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
// --- BANCO DE 12 PREGUNTAS SOBRE LA PRINCESA DONAJI ---
const bancoDonaji = new Array(
{
q: "Que significa el nombre zapoteco 'Donaji' en lengua didxaza?",
ops: new Array("Alma Grande", "Estrella del Norte"),
correcta: 0,
dato: "Significado Ancestral: Donaji significa 'Alma Grande'. Fue hija del ultimo rey zapoteco Cosijoeza y la princesa Coyolicatzin."
},
{
q: "De que pueblo originario de los Valles Centrales era princesa Donaji?",
ops: new Array("Del pueblo Zapoteco", "Del pueblo Maya"),
correcta: 0,
dato: "Historia de Oaxaca: Donaji pertenecia a la nobleza zapoteca de Zaachila y Monte Alban en los Valles Centrales de Oaxaca."
},
{
q: "Que flor blanca broto milagrosamente en el lugar donde fue sepultada la Princesa Donaji?",
ops: new Array("Un lirio blanco intacto", "Un girasol gigante"),
correcta: 0,
dato: "Simbolo de Oaxaca: Segun la leyenda documentada por J. I. Bustamante, un lirio blanco crecio sobre su tumba junto al rio Atoyac y hoy es el emblema del escudo oficial de la ciudad de Oaxaca."
},
{
q: "Quien era el padre de la Princesa Donaji, gobernante de Zaachila?",
ops: new Array("El rey Cosijoeza", "El emperador Moctezuma"),
correcta: 0,
dato: "Linaje Zapoteco: El rey Cosijoeza goberno Zaachila y defendio los Valles Centrales durante las guerras entre mixtecos y zapotecos."
},
{
q: "Por que fue entregada Donaji como rehen de paz en el palacio de Monte Alban?",
ops: new Array("Para sellar un acuerdo de paz con los mixtecos", "Para aprender a navegar en el mar"),
correcta: 0,
dato: "Sacrificio por su Pueblo: Donaji acepto quedar bajo custodia mixteca como garantia de paz para evitar mas derramamiento de sangre en los Valles Centrales."
},
{
q: "Que rio de los Valles Centrales se menciona en la leyenda donde fue hallado el lirio de Donaji?",
ops: new Array("El Rio Atoyac", "El Rio Amazonas"),
correcta: 0,
dato: "Geografia Historica: Un pastor encontro un lirio blanco brotando de la tierra a orillas del rio Atoyac, revelando el sitio donde descansaba la princesa."
},
{
q: "Que celebre espectaculo teatral y dancistico se presenta cada julio en el Cerro del Fortin en su honor?",
ops: new Array("Donaji... La Leyenda", "El Lago de los Cisnes"),
correcta: 0,
dato: "Tradicion Viva: Cada ano, en el marco de los Lunes del Cerro (Guelaguetza), cientos de bailarines representan la historia de Donaji bajo las estrellas."
},
{
q: "Cual es la antigua capital zapoteca ubicada en los Valles Centrales donde vivio la familia real de Donaji?",
ops: new Array("Zaachila", "Chichen Itza"),
correcta: 0,
dato: "Dato Historico: Zaachila fue la ultima capital del senorio zapoteco en los Valles Centrales antes de la llegada de los espanoles."
},
{
q: "Que zona arqueologica sagrada en lo alto de una montana domina los Valles Centrales de Oaxaca?",
ops: new Array("Monte Alban", "Teotihuacan"),
correcta: 0,
dato: "Patrimonio de la Humanidad: Monte Alban fue el centro ceremonial mas importante de los zapotecos y escenario clave en la historia de Donaji."
},
{
q: "Que valor humano representa principalmente la leyenda de la Princesa Donaji?",
ops: new Array("El amor y lealtad hacia su pueblo", "La ambicion por el oro"),
correcta: 0,
dato: "Legado Cultural: Donaji prefirio proteger a su pueblo antes que su propia libertad, convirtiendose en simbolo eterno de valentia oaxaquena."
},
{
q: "Que elemento de la leyenda de Donaji aparece en el escudo oficial del Municipio de Oaxaca de Juarez?",
ops: new Array("El rostro de Donaji con un lirio", "Un barco pirata con canones"),
correcta: 0,
dato: "Identidad Oaxaquena: El perfil de la princesa con el lirio brotando simboliza el nacimiento y la nobleza de Oaxaca."
},
{
q: "En que region de Oaxaca se desarrolla la leyenda de la Princesa Donaji?",
ops: new Array("Valles Centrales", "La Canada"),
correcta: 0,
dato: "Mapa Regional: Los Valles Centrales abarcan Oaxaca de Juarez, Zaachila, Mitla, Tlacolula y Monte Alban."
}
);
let indicesDisponibles = new Array();
let preguntaActiva = {};
let puntos = 0;
let vidas = 3;
let juegoActivo = false;
let t = 0;
let donajiX = 160;
let donajiY = 230;
let targetY = 230;
let flechas = new Array();
let portales = new Array();
let destellos = new Array();
let velocidadTunel = 4.6;
function obtenerPreguntaSinRepetir() {
if (indicesDisponibles.length === 0) {
indicesDisponibles = bancoDonaji.map((_, i) => i);
}
const pos = Math.floor(Math.random() * indicesDisponibles.length);
const idx = indicesDisponibles.splice(pos, 1)[0];
return bancoDonaji[idx];
}
function lanzarDestellos(x, y, color) {
for (let i = 0; i < 28; i++) {
destellos.push({
x: x,
y: y,
vx: (Math.random() - 0.5) * 8,
vy: (Math.random() - 0.5) * 8,
r: Math.random() * 4.5 + 2,
vida: 1,
color: color
});
}
}
function prepararOleada() {
preguntaActiva = obtenerPreguntaSinRepetir();
txtPregunta.textContent = preguntaActiva.q;
const arribaCorrecta = Math.random() > 0.5;
velocidadTunel = 4.4 + Math.min(2.4, puntos / 100);
portales = new Array(
{
x: 1180,
y: 135,
w: 44,
h: 120,
txt: arribaCorrecta ? preguntaActiva.ops[0] : preguntaActiva.ops[1],
correcto: arribaCorrecta,
color: "#ffd166"
},
{
x: 1180,
y: 335,
w: 44,
h: 120,
txt: arribaCorrecta ? preguntaActiva.ops[1] : preguntaActiva.ops[0],
correcto: !arribaCorrecta,
color: "#ffd166"
}
);
flechas = new Array(
{ x: 760, y: 120 + Math.random() * 60, vx: velocidadTunel + 2.8, activa: true },
{ x: 960, y: 270 + Math.random() * 80, vx: velocidadTunel + 3.2, activa: true }
);
}
function actualizarDestinoY(clientY) {
if (!juegoActivo) return;
const rect = cvs.getBoundingClientRect();
const scaleY = cvs.height / rect.height;
targetY = (clientY - rect.top) * scaleY;
}
cvs.addEventListener("mousemove", e => actualizarDestinoY(e.clientY));
cvs.addEventListener("touchmove", e => {
e.preventDefault();
actualizarDestinoY(e.touches[0].clientY);
}, { passive: false });
window.addEventListener("keydown", e => {
if (!juegoActivo) return;
if (e.key === "ArrowUp") targetY -= 55;
if (e.key === "ArrowDown") targetY += 55;
});
function iniciarEscape() {
tocarSonido('ok');
pantInicio.style.display = "none";
if (portales.length === 0) {
vidas = 3;
puntos = 0;
hudVidas.textContent = "3";
hudPts.textContent = "0";
prepararOleada();
}
juegoActivo = true;
}
function evaluarPortal(esCorrecto) {
juegoActivo = false;
if (esCorrecto) {
tocarSonido('ok');
puntos += 25;
hudPts.textContent = puntos;
resTitulo.textContent = "PASADIZO DESBLOQUEADO (+25 PTS)";
resTitulo.style.color = "#6ee7b7";
resDato.textContent = preguntaActiva.dato;
} else {
tocarSonido('err');
vidas--;
hudVidas.textContent = vidas;
escenario.classList.add("flash-dano");
setTimeout(() => escenario.classList.remove("flash-dano"), 500);
resTitulo.textContent = "SELLO EQUIVOCADO (-1 LIRIO)";
resTitulo.style.color = "#ff8fa3";
resDato.textContent = "El pasadizo se cerro. " + preguntaActiva.dato;
}
if (vidas <= 0) {
resTitulo.textContent = "CAPTURADA EN EL TUNEL";
resTitulo.style.color = "#ff8fa3";
resDato.textContent = "Se agotaron los lirios de proteccion. Lograste reunir " + puntos + " puntos de sabiduria. " + preguntaActiva.dato;
btnContinuar.textContent = "REINTENTAR ESCAPE";
btnContinuar.onclick = () => {
pantResultado.style.display = "none";
portales = new Array();
iniciarEscape();
};
} else {
btnContinuar.textContent = "AVANZAR POR EL TUNEL";
btnContinuar.onclick = () => {
pantResultado.style.display = "none";
prepararOleada();
juegoActivo = true;
};
}
pantResultado.style.display = "flex";
}
function dibujarDonaji(x, y, velY) {
ctx.save();
let zancada = Math.sin(t * 0.25) * 5;
let inclinacion = Math.max(-0.2, Math.min(0.2, velY * 0.015));
ctx.translate(x, y);
ctx.rotate(inclinacion);
let aura = ctx.createRadialGradient(0, 0, 8, 0, 0, 58);
aura.addColorStop(0, "rgba(255, 209, 102, 0.35)");
aura.addColorStop(1, "rgba(255, 209, 102, 0)");
ctx.fillStyle = aura;
ctx.beginPath();
ctx.arc(0, 0, 58, 0, Math.PI * 2);
ctx.fill();
ctx.fillStyle = "#1a0b04";
ctx.beginPath();
ctx.moveTo(-6, -24);
ctx.quadraticCurveTo(-28, -18 + zancada, -36, 4 - zancada);
ctx.lineTo(-12, 6);
ctx.closePath();
ctx.fill();
ctx.fillStyle = "#fff8eb";
ctx.strokeStyle = "#e6b873";
ctx.lineWidth = 2;
ctx.beginPath();
ctx.moveTo(-10, -14);
ctx.lineTo(10, -14);
ctx.lineTo(18 + zancada * 0.5, 26);
ctx.lineTo(-18 - zancada * 0.5, 26);
ctx.closePath();
ctx.fill();
ctx.stroke();
ctx.fillStyle = "#e0a97d";
ctx.beginPath();
ctx.arc(2, -24, 9, 0, Math.PI * 2);
ctx.fill();
ctx.fillStyle = "#6ee7b7";
ctx.beginPath();
ctx.moveTo(0, -33);
ctx.lineTo(-10, -44);
ctx.lineTo(4, -38);
ctx.closePath();
ctx.fill();
ctx.shadowBlur = 18;
ctx.shadowColor = "#ff9f1c";
ctx.fillStyle = "#ffd166";
ctx.beginPath();
ctx.arc(22, -8 + zancada * 0.4, 7, 0, Math.PI * 2);
ctx.fill();
ctx.restore();
}
function dibujarEscenario() {
t++;
ctx.clearRect(0, 0, cvs.width, cvs.height);
let bg = ctx.createLinearGradient(0, 0, 0, cvs.height);
bg.addColorStop(0, "#120703");
bg.addColorStop(0.5, "#241107");
bg.addColorStop(1, "#0f0502");
ctx.fillStyle = bg;
ctx.fillRect(0, 0, cvs.width, cvs.height);
let offsetPared = (t * velocidadTunel * 0.7) % 160;
for (let x = -offsetPared; x < cvs.width + 160; x += 160) {
ctx.fillStyle = "rgba(15, 6, 2, 0.65)";
ctx.fillRect(x, 0, 34, cvs.height);
ctx.save();
ctx.shadowBlur = 16;
ctx.shadowColor = "#ff9f1c";
ctx.fillStyle = "#ffd166";
ctx.beginPath();
ctx.arc(x + 17, 65, 5 + Math.sin(t * 0.2 + x) * 1.5, 0, Math.PI * 2);
ctx.fill();
ctx.restore();
}
ctx.fillStyle = "#170903";
ctx.fillRect(0, 0, cvs.width, 32);
ctx.fillRect(0, cvs.height - 32, cvs.width, 32);
ctx.strokeStyle = "#9c6631";
ctx.lineWidth = 2;
ctx.beginPath();
ctx.moveTo(0, 32); ctx.lineTo(cvs.width, 32);
ctx.moveTo(0, cvs.height - 32); ctx.lineTo(cvs.width, cvs.height - 32);
ctx.stroke();
let prevY = donajiY;
targetY = Math.max(75, Math.min(cvs.height - 75, targetY));
donajiY += (targetY - donajiY) * 0.16;
let velY = donajiY - prevY;
dibujarDonaji(donajiX, donajiY, velY);
flechas.forEach(fl => {
if (!fl.activa) return;
if (juegoActivo) {
fl.x -= fl.vx;
if (fl.x < -50) {
fl.x = cvs.width + 80 + Math.random() * 200;
fl.y = 70 + Math.random() * (cvs.height - 140);
}
}
ctx.save();
ctx.shadowBlur = 14;
ctx.shadowColor = "#ff4d6d";
ctx.strokeStyle = "#ff4d6d";
ctx.lineWidth = 3;
ctx.beginPath();
ctx.moveTo(fl.x - 22, fl.y);
ctx.lineTo(fl.x + 22, fl.y);
ctx.stroke();
ctx.fillStyle = "#ffd166";
ctx.beginPath();
ctx.moveTo(fl.x - 28, fl.y);
ctx.lineTo(fl.x - 14, fl.y - 6);
ctx.lineTo(fl.x - 14, fl.y + 6);
ctx.closePath();
ctx.fill();
ctx.restore();
if (juegoActivo && Math.abs(fl.x - donajiX) < 32 && Math.abs(fl.y - donajiY) < 28) {
fl.activa = false;
tocarSonido('err');
lanzarDestellos(donajiX, donajiY, "#ff4d6d");
vidas--;
hudVidas.textContent = vidas;
escenario.classList.add("flash-dano");
setTimeout(() => escenario.classList.remove("flash-dano"), 450);
if (vidas <= 0) {
evaluarPortal(false);
}
}
});
portales.forEach(pt => {
if (juegoActivo) {
pt.x -= velocidadTunel;
}
ctx.save();
ctx.shadowBlur = 22;
ctx.shadowColor = pt.color;
ctx.fillStyle = "rgba(230, 184, 115, 0.16)";
ctx.strokeStyle = pt.color;
ctx.lineWidth = 3;
ctx.fillRect(pt.x - pt.w / 2, pt.y - pt.h / 2, pt.w, pt.h);
ctx.strokeRect(pt.x - pt.w / 2, pt.y - pt.h / 2, pt.w, pt.h);
ctx.restore();
ctx.font = "bold 12px 'Montserrat', sans-serif";
let anchoTxt = Math.max(220, ctx.measureText(pt.txt).width + 28);
let cajaX = Math.min(cvs.width - anchoTxt - 15, pt.x - anchoTxt - 26);
ctx.fillStyle = "rgba(24, 11, 5, 0.95)";
ctx.strokeStyle = pt.color;
ctx.lineWidth = 1.5;
ctx.fillRect(cajaX, pt.y - 16, anchoTxt, 32);
ctx.strokeRect(cajaX, pt.y - 16, anchoTxt, 32);
ctx.fillStyle = "#ffffff";
ctx.textAlign = "center";
ctx.fillText(pt.txt, cajaX + anchoTxt / 2, pt.y + 5);
if (juegoActivo && Math.abs(pt.x - donajiX) < 36 && Math.abs(pt.y - donajiY) < pt.h / 2 + 10) {
lanzarDestellos(pt.x, pt.y, pt.correcto ? "#6ee7b7" : "#ff4d6d");
evaluarPortal(pt.correcto);
}
});
if (juegoActivo && portales.length > 0 && portales[0].x < -80) {
portales.forEach(pt => { pt.x = 1180; });
}
for (let i = destellos.length - 1; i >= 0; i--) {
let d = destellos[i];
d.x += d.vx;
d.y += d.vy;
d.vida -= 0.025;
if (d.vida <= 0) {
destellos.splice(i, 1);
continue;
}
ctx.globalAlpha = d.vida;
ctx.fillStyle = d.color;
ctx.beginPath();
ctx.arc(d.x, d.y, d.r, 0, Math.PI * 2);
ctx.fill();
}
ctx.globalAlpha = 1;
requestAnimationFrame(dibujarEscenario);
}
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
btnIniciar.onclick = iniciarEscape;
btnInstrucciones.onclick = () => {
tocarSonido('clic');
juegoActivo = false;
pantInicio.style.display = "flex";
};
btnCambiar.onclick = () => {
tocarSonido('clic');
if (juegoActivo) prepararOleada();
};
btnMapa.textContent = "VOLVER A JUEGOS";
btnMapa.onclick = () => {
location.href = '../tarjetas_juegos/valles_centrales.php';
};
prepararOleada();
dibujarEscenario();
animarFondo();

</script>
</body>
</html>

