<?php
session_start();
$nombre = isset($_SESSION['alumno_nombre']) ? $_SESSION['alumno_nombre'] : "Explorador";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>La Matlazihua - Leyenda del Papaloapan</title>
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

        .panel-enigma {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 1160px;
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
            max-width: 1160px;
            height: 460px;
            border-radius: 14px;
            overflow: hidden;
            border: 1.5px solid #b87a3d;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.9), 0 0 30px rgba(230, 184, 115, 0.12);
            background: #09171c;
        }

        canvas#canvasRio {
            width: 100%;
            height: 100%;
            display: block;
            cursor: ew-resize;
            touch-action: none;
        }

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
            margin-bottom: 20px;
        }

        /* Diseno unico de instrucciones: Ondas del Rio en Cascada */
        .ondas-instrucciones {
            display: flex;
            flex-direction: column;
            gap: 14px;
            margin-bottom: 24px;
        }

        .onda-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            background: linear-gradient(90deg, rgba(20, 9, 4, 0.9) 0%, rgba(56, 27, 11, 0.7) 50%, rgba(20, 9, 4, 0.9) 100%);
            border-top: 1px solid #9c6631;
            border-bottom: 1px solid #9c6631;
            border-radius: 40px;
            padding: 14px 26px;
            text-align: left;
            transition: all 0.3s ease;
        }

        .onda-item:hover {
            border-color: #ffd166;
            transform: scale(1.015);
            box-shadow: 0 8px 22px rgba(230, 184, 115, 0.18);
        }

        .onda-num {
            flex-shrink: 0;
            font-family: 'Cinzel', serif;
            font-weight: 800;
            font-size: 15px;
            color: #1a0b04;
            background: linear-gradient(135deg, #ffd166, #b87a3d);
            width: 38px;
            height: 38px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .onda-info { flex: 1; }

        .titulo-onda {
            font-family: 'Cinzel', serif;
            font-size: 14px;
            font-weight: 700;
            color: #ffd166;
            margin-bottom: 2px;
        }

        .desc-onda {
            font-size: 13px;
            color: #d6c3b0;
            line-height: 1.4;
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
crearEl("h1", "titulo-top", "LA MATLAZIHUA DEL PAPALOAPAN", tituloGrupo);
crearEl("p", "subtitulo-top", "Region Papaloapan - Leyenda de la Mujer del Rio", tituloGrupo);
const statsGrupo = crearEl("div", "stats-grupo", null, topBar);
crearEl("span", "stat-pill", "Navegante: " + nombreJugador, statsGrupo);
const pillVidas = crearEl("span", "stat-pill", "Luz del Farol: ", statsGrupo);
const hudVidas = crearEl("span", "", "3", pillVidas);
const pillPts = crearEl("span", "stat-pill", "Sabiduria: ", statsGrupo);
const hudPts = crearEl("span", "", "0", pillPts);
pillPts.appendChild(document.createTextNode(" pts"));
// 2. PANEL ENIGMA
const panelEnigma = crearEl("div", "panel-enigma", null, document.body);
crearEl("span", "etiqueta-codice", "Susurro del Rio Papaloapan - Recoge la Flor de Luz Correcta", panelEnigma);
const txtPregunta = crearEl("div", "texto-pregunta", "Navegando por las aguas nocturnas...", panelEnigma);
// 3. ESCENARIO AMPLIO
const escenario = crearEl("div", "escenario-amplio", null, document.body);
const cvs = crearEl("canvas", "", null, escenario);
cvs.id = "canvasRio";
cvs.width = 1100;
cvs.height = 460;
const ctx = cvs.getContext("2d");
// 4. BARRA INFERIOR
const footer = crearEl("div", "footer-acciones", null, document.body);
crearEl("span", "tip-control", "Mueve el raton, tu dedo o las flechas Izquierda/Derecha para guiar la balsa por el rio.", footer);
const botonesDer = crearEl("div", "botones-der", null, footer);
const btnInstrucciones = crearEl("button", "btn-codice btn-secundario", "INSTRUCCIONES", botonesDer);
const btnCambiar = crearEl("button", "btn-codice btn-secundario", "CAMBIAR ENIGMA", botonesDer);
const btnMapa = crearEl("button", "btn-codice btn-secundario", "IR AL MAPA", botonesDer);
// 5. MODAL DE INSTRUCCIONES
const pantInicio = crearEl("div", "pantalla-overlay", null, document.body);
const modalInicio = crearEl("div", "modal-codice", null, pantInicio);
crearEl("span", "etiqueta-codice", "Papaloapan - Oaxaca Magico (Carlos Basauri, SEP)", modalInicio);
crearEl("div", "box-titulo", "LEYENDA DE LA MATLAZIHUA", modalInicio);
crearEl("div", "box-texto", "Bienvenido " + nombreJugador + ". En las riberas del caudaloso rio Papaloapan surge entre la bruma nocturna la misteriosa mujer del rio. Guia tu balsa con sabiduria:", modalInicio);
const ondasInst = crearEl("div", "ondas-instrucciones", null, modalInicio);
const ondasData = new Array(
{ num: "I", tit: "GUIA TU BALSA DE COPAL", desc: "Desplaza el raton, tu dedo o las flechas laterales para mover tu balsa iluminada a lo largo del rio." },
{ num: "II", tit: "RECOGE LA FLOR DE LUZ CORRECTA", desc: "Atrapa la flor dorada que responde bien a la leyenda de la Matlazihua y esquiva las sombras de niebla." },
{ num: "III", tit: "CONOCE EL RELATO DEL PAPALOAPAN", desc: "Cada acierto te revelara datos historicos y culturales de la Cuenca del Papaloapan." }
);
ondasData.forEach(od => {
const item = crearEl("div", "onda-item", null, ondasInst);
crearEl("div", "onda-num", od.num, item);
const info = crearEl("div", "onda-info", null, item);
crearEl("div", "titulo-onda", od.tit, info);
crearEl("div", "desc-onda", od.desc, info);
});
const btnIniciar = crearEl("button", "btn-codice btn-pulso", "NAVEGAR EL PAPALOAPAN", modalInicio);
// 6. MODAL RESULTADO
const pantResultado = crearEl("div", "pantalla-overlay", null, document.body);
pantResultado.style.display = "none";
const modalRes = crearEl("div", "modal-codice", null, pantResultado);
modalRes.style.maxWidth = "650px";
const resTitulo = crearEl("div", "box-titulo", "TRAVESIA EVALUADA", modalRes);
const resDato = crearEl("div", "caja-dato-curioso", "", modalRes);
const btnContinuar = crearEl("button", "btn-codice btn-pulso", "SEGUIR NAVEGANDO", modalRes);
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
gain.gain.setValueAtTime(0.15, audioCtx.currentTime);
gain.gain.exponentialRampToValueAtTime(0.001, audioCtx.currentTime + 0.5);
osc.start(); osc.stop(audioCtx.currentTime + 0.5);
} else {
osc.type = 'sawtooth';
osc.frequency.setValueAtTime(150, audioCtx.currentTime);
osc.frequency.linearRampToValueAtTime(80, audioCtx.currentTime + 0.35);
gain.gain.setValueAtTime(0.14, audioCtx.currentTime);
gain.gain.exponentialRampToValueAtTime(0.001, audioCtx.currentTime + 0.36);
osc.start(); osc.stop(audioCtx.currentTime + 0.36);
}
} catch (e) {}
}
// --- BANCO DE 12 PREGUNTAS SOBRE LA MATLAZIHUA Y EL PAPALOAPAN ---
const bancoPapaloapan = new Array(
{
q: "Donde suele aparecerse la misteriosa Matlazihua segun las leyendas de la Cuenca del Papaloapan?",
ops: new Array("En las orillas del rio y caminos nocturnos", "En las cumbres nevadas de volcanes"),
correcta: 0,
dato: "Leyenda del Papaloapan: Los pobladores cuentan que la Matlazihua surge entre la neblina de los rios y arroyos vestida de blanco con una larga cabellera oscura."
},
{
q: "Que significa la palabra nahuatl 'Matlazihua' en la tradicion oral de Oaxaca?",
ops: new Array("Mujer de las redes o que enreda", "Reina de las estrellas doradas"),
correcta: 0,
dato: "Etimologia Ancestral: Proviene de 'matlatl' (red) y 'cihuatl' (mujer), pues segun el relato envuelve con su encanto y neblina a quienes caminan sin rumbo por la noche."
},
{
q: "Que investigadores documentaron las tradiciones y relatos indigenas de la Cuenca del Papaloapan para la SEP?",
ops: new Array("Carlos Basauri", "Cristobal Colon"),
correcta: 0,
dato: "Fuente Bibliografica: El antropologo Carlos Basauri publico 'La poblacion indigena de la Cuenca del Papaloapan' (SEP), rescatando la cosmovision de los pueblos del rio."
},
{
q: "A quienes suele dar una leccion la mujer del rio segun los abuelos de Tuxtepec?",
ops: new Array("A los hombres imprudentes o desobligados", "A los ninos que estudian temprano"),
correcta: 0,
dato: "Ensenanza Moral: El relato advierte sobre los peligros de andar de noche por rios caudalosos y ensena el respeto a la familia y a la naturaleza."
},
{
q: "Que significa el nombre del gran rio 'Papaloapan' en lengua nahuatl?",
ops: new Array("Rio de las Mariposas", "Rio de las Piedras Rojas"),
correcta: 0,
dato: "Geografia Viva: De 'papalotl' (mariposa) y 'apan' (rio). Es uno de los rios mas caudalosos de Mexico y corazon de toda la cuenca oaxaquena."
},
{
q: "Que pueblos originarios habitan la Cuenca del Papaloapan y conservan sus leyendas del agua?",
ops: new Array("Chinantecos y Mazatecos", "Mayas y Tarahumaras"),
correcta: 0,
dato: "Riqueza Cultural: En municipios como Tuxtepec, Usila, Ojitlan y Valle Nacional, los pueblos chinantecos y mazatecos mantienen viva su lengua y relatos del rio."
},
{
q: "Que sucede cuando alguien sigue la voz de la Matlazihua hacia lo profundo del monte o el rio?",
ops: new Array("Se pierde entre espinos y barrancas hasta el amanecer", "Encuentra un castillo de cristal"),
correcta: 0,
dato: "Relato Popular: Quienes han sido encantados por la mujer del rio despiertan al salir el sol desorientados junto a la ribera del Papaloapan."
},
{
q: "Cual es la ciudad mas importante de la region del Papaloapan en Oaxaca?",
ops: new Array("San Juan Bautista Tuxtepec", "Puerto Escondido"),
correcta: 0,
dato: "Dato Regional: San Juan Bautista Tuxtepec se asienta justo en las margenes del rio Papaloapan y es celebre por su musica, agricultura y cultura."
},
{
q: "Que celebre baile de la Cuenca del Papaloapan representa la alegria de sus mujeres en la Guelaguetza?",
ops: new Array("Flor de Pina", "La Sandunga"),
correcta: 0,
dato: "Patrimonio Cultural: En Flor de Pina, bailarinas vestidas con huipiles chinantecos y mazatecos portan pinas frescas cosechadas en las tierras fertiles del rio."
},
{
q: "Que animal sagrado de la selva del Papaloapan es respetado como protector de los bosques humedos?",
ops: new Array("El Jaguar", "El Pinguino"),
correcta: 0,
dato: "Biodiversidad: La Chinantla en el Papaloapan es uno de los ultimos refugios del jaguar y del tucan pico canoa en Oaxaca."
},
{
q: "Como protegen los campesinos su camino si sienten la presencia de la Matlazihua cerca del rio?",
ops: new Array("Regresan con calma a su hogar antes de medianoche", "Se lanzan a nadar en la corriente oscura"),
correcta: 0,
dato: "Sabiduria del Pueblo: Los abuelos recomiendan no caminar solos junto a los remansos del rio a altas horas de la noche."
},
{
q: "Que tipo de relato es 'La Matlazihua o la mujer del rio' dentro de la tradicion de Oaxaca?",
ops: new Array("Una leyenda tradicional", "Un manual de matematicas"),
correcta: 0,
dato: "Clasificacion Literaria: Es una leyenda transmitida de generacion en generacion que mezcla escenarios reales del Papaloapan con elementos sobrenaturales."
}
);
let indicesDisponibles = new Array();
let preguntaActiva = {};
let puntos = 0;
let vidas = 3;
let juegoActivo = false;
let t = 0;
let balsaX = 550;
let targetX = 550;
let objetosRio = new Array();
let destellos = new Array();
function obtenerPreguntaSinRepetir() {
if (indicesDisponibles.length === 0) {
indicesDisponibles = bancoPapaloapan.map((_, i) => i);
}
const pos = Math.floor(Math.random() * indicesDisponibles.length);
const idx = indicesDisponibles.splice(pos, 1)[0];
return bancoPapaloapan[idx];
}
function lanzarDestellos(x, y, color) {
for (let i = 0; i < 28; i++) {
destellos.push({
x: x,
y: y,
vx: (Math.random() - 0.5) * 8,
vy: (Math.random() - 0.8) * 7,
r: Math.random() * 4.5 + 2,
vida: 1,
color: color
});
}
}
function generarOleada() {
preguntaActiva = obtenerPreguntaSinRepetir();
txtPregunta.textContent = preguntaActiva.q;
const x1 = 190 + Math.random() * 270;
const x2 = 640 + Math.random() * 270;
const izqCorrecta = Math.random() > 0.5;
// Ambas flores tienen el mismo color dorado para que no se adivine por color
objetosRio = new Array(
{
tipo: "flor",
x: izqCorrecta ? x1 : x2,
y: -50,
vy: 2.5 + Math.min(1.5, puntos / 150),
fase: 0,
txt: preguntaActiva.ops[0],
correcto: true,
color: "#ffd166"
},
{
tipo: "flor",
x: izqCorrecta ? x2 : x1,
y: -130,
vy: 2.3 + Math.min(1.5, puntos / 150),
fase: 1.5,
txt: preguntaActiva.ops[1],
correcto: false,
color: "#ffd166"
},
{
tipo: "niebla",
x: 550 + (Math.random() - 0.5) * 220,
y: -210,
vy: 3.2,
fase: 0,
txt: "ESQUIVA",
correcto: false,
color: "#ff4d6d"
}
);
}
function actualizarDestinoX(clientX) {
if (!juegoActivo) return;
const rect = cvs.getBoundingClientRect();
const scaleX = cvs.width / rect.width;
targetX = (clientX - rect.left) * scaleX;
}
cvs.addEventListener("mousemove", e => actualizarDestinoX(e.clientX));
cvs.addEventListener("touchmove", e => {
e.preventDefault();
actualizarDestinoX(e.touches[0].clientX);
}, { passive: false });
window.addEventListener("keydown", e => {
if (!juegoActivo) return;
if (e.key === "ArrowLeft") targetX -= 45;
if (e.key === "ArrowRight") targetX += 45;
});
function iniciarJuego() {
tocarSonido('ok');
pantInicio.style.display = "none";
if (objetosRio.length === 0) {
vidas = 3;
puntos = 0;
hudVidas.textContent = "3";
hudPts.textContent = "0";
generarOleada();
}
juegoActivo = true;
}
function evaluarCaptura(obj) {
juegoActivo = false;
if (obj.tipo === "niebla") {
tocarSonido('err');
vidas--;
hudVidas.textContent = vidas;
escenario.classList.add("flash-dano");
setTimeout(() => escenario.classList.remove("flash-dano"), 500);
resTitulo.textContent = "ATRAPADO EN LA BRUMA (-1 LUZ)";
resTitulo.style.color = "#ff8fa3";
resDato.textContent = "Esquiva las sombras de niebla de la Matlazihua y recoge unicamente la Flor de Luz con la respuesta correcta.";
} else if (obj.correcto) {
tocarSonido('ok');
puntos += 25;
hudPts.textContent = puntos;
resTitulo.textContent = "SABIDURIA DEL RIO (+25 PTS)";
resTitulo.style.color = "#6ee7b7";
resDato.textContent = preguntaActiva.dato;
} else {
tocarSonido('err');
vidas--;
hudVidas.textContent = vidas;
escenario.classList.add("flash-dano");
setTimeout(() => escenario.classList.remove("flash-dano"), 500);
resTitulo.textContent = "EL CANTO DEL RIO TE DESVIO (-1 LUZ)";
resTitulo.style.color = "#ff8fa3";
resDato.textContent = "Repaso de la leyenda: " + preguntaActiva.dato;
}
if (vidas <= 0) {
resTitulo.textContent = "LA NIEBLA CUBRIO EL PAPALOAPAN";
resTitulo.style.color = "#ff8fa3";
resDato.textContent = "Se apago la luz de tu farol. Lograste reunir " + puntos + " puntos de sabiduria. " + preguntaActiva.dato;
btnContinuar.textContent = "NAVEGAR DE NUEVO";
btnContinuar.onclick = () => {
pantResultado.style.display = "none";
objetosRio = new Array();
iniciarJuego();
};
} else {
btnContinuar.textContent = "CONTINUAR TRAVESIA";
btnContinuar.onclick = () => {
pantResultado.style.display = "none";
generarOleada();
juegoActivo = true;
};
}
pantResultado.style.display = "flex";
}
function dibujarSiluetaMatlazihua(cx, cy) {
ctx.save();
let flotar = Math.sin(t * 0.04) * 8;
ctx.translate(cx, cy + flotar);
let aura = ctx.createRadialGradient(0, 0, 10, 0, 0, 95);
aura.addColorStop(0, "rgba(230, 184, 115, 0.16)");
aura.addColorStop(1, "rgba(230, 184, 115, 0)");
ctx.fillStyle = aura;
ctx.beginPath();
ctx.arc(0, 0, 95, 0, Math.PI * 2);
ctx.fill();
// Silueta eterea con vestido blanco/dorado y cabellera larga ondulante
ctx.fillStyle = "rgba(243, 229, 216, 0.14)";
ctx.strokeStyle = "rgba(230, 184, 115, 0.35)";
ctx.lineWidth = 1.5;
ctx.beginPath();
ctx.arc(0, -35, 11, 0, Math.PI * 2);
ctx.fill();
ctx.stroke();
ctx.beginPath();
ctx.moveTo(-10, -22);
ctx.quadraticCurveTo(-24 + Math.sin(t * 0.08) * 6, 15, -28, 55);
ctx.lineTo(28, 55);
ctx.quadraticCurveTo(24 + Math.sin(t * 0.08) * 6, 15, 10, -22);
ctx.closePath();
ctx.fill();
ctx.stroke();
ctx.restore();
}
function dibujarFlorLuz(x, y, fase) {
ctx.save();
ctx.translate(x, y);
ctx.rotate(Math.sin(t * 0.05 + fase) * 0.2);
ctx.shadowBlur = 18;
ctx.shadowColor = "#ffd166";
// Petalos dorados
ctx.fillStyle = "#e6b873";
for (let i = 0; i < 6; i++) {
ctx.rotate(Math.PI / 3);
ctx.beginPath();
ctx.ellipse(0, -12, 5, 11, 0, 0, Math.PI * 2);
ctx.fill();
}
// Centro luminoso
ctx.fillStyle = "#fff8eb";
ctx.beginPath();
ctx.arc(0, 0, 7, 0, Math.PI * 2);
ctx.fill();
ctx.restore();
}
function dibujarBalsa(x, y, velX) {
ctx.save();
let balanceo = Math.sin(t * 0.12) * 3;
let inclinacion = Math.max(-0.12, Math.min(0.12, velX * 0.01));
ctx.translate(x, y + balanceo);
ctx.rotate(inclinacion);
// Reflejo dorado en el agua
ctx.fillStyle = "rgba(255, 209, 102, 0.15)";
ctx.beginPath();
ctx.ellipse(0, 22, 55, 9, 0, 0, Math.PI * 2);
ctx.fill();
// Casco de madera de la balsa
ctx.fillStyle = "#4a230d";
ctx.strokeStyle = "#e6b873";
ctx.lineWidth = 2;
ctx.beginPath();
ctx.moveTo(-48, 0);
ctx.lineTo(48, 0);
ctx.lineTo(36, 16);
ctx.lineTo(-36, 16);
ctx.closePath();
ctx.fill();
ctx.stroke();
// Poste y Farol de Copal
ctx.strokeStyle = "#b87a3d";
ctx.lineWidth = 3;
ctx.beginPath();
ctx.moveTo(0, 0);
ctx.lineTo(0, -34);
ctx.stroke();
ctx.shadowBlur = 22;
ctx.shadowColor = "#ffd166";
ctx.fillStyle = "#ffd166";
ctx.beginPath();
ctx.arc(0, -38, 8 + Math.sin(t * 0.2) * 1.5, 0, Math.PI * 2);
ctx.fill();
ctx.restore();
}
function dibujarEscenario() {
t++;
ctx.clearRect(0, 0, cvs.width, cvs.height);
// 1. Cielo y aguas nocturnas del Papaloapan
let bg = ctx.createLinearGradient(0, 0, 0, cvs.height);
bg.addColorStop(0, "#120804");
bg.addColorStop(0.45, "#1a1f1c");
bg.addColorStop(1, "#091519");
ctx.fillStyle = bg;
ctx.fillRect(0, 0, cvs.width, cvs.height);
// 2. Luna llena reflejada en el rio
ctx.save();
ctx.shadowBlur = 40;
ctx.shadowColor = "#e6b873";
ctx.fillStyle = "#fff1d0";
ctx.beginPath();
ctx.arc(550, 75, 32, 0, Math.PI * 2);
ctx.fill();
ctx.restore();
// 3. Silueta de La Matlazihua flotando sobre la neblina del rio
dibujarSiluetaMatlazihua(550, 175);
// 4. Ondas animadas del Rio Papaloapan
for (let w = 0; w < 4; w++) {
ctx.strokeStyle = "rgba(92, 225, 230, " + (0.08 + w * 0.03) + ")";
ctx.lineWidth = 1.5;
ctx.beginPath();
for (let x = 0; x <= cvs.width; x += 25) {
let y = 260 + w * 45 + Math.sin(x * 0.02 + t * 0.05 + w) * 6;
if (x === 0) ctx.moveTo(x, y);
else ctx.lineTo(x, y);
}
ctx.stroke();
}
// 5. Movimiento de la balsa
let prevX = balsaX;
targetX = Math.max(75, Math.min(cvs.width - 75, targetX));
balsaX += (targetX - balsaX) * 0.16;
let velX = balsaX - prevX;
dibujarBalsa(balsaX, 395, velX);
// 6. Flores de Luz y Sombras de Niebla
objetosRio.forEach(obj => {
if (juegoActivo) {
obj.y += obj.vy;
if (obj.y > cvs.height + 40) {
obj.y = -60;
obj.x = 120 + Math.random() * (cvs.width - 240);
}
}
if (obj.tipo === "flor") {
dibujarFlorLuz(obj.x, obj.y, obj.fase);
ctx.font = "bold 12px 'Montserrat', sans-serif";
let anchoTxt = Math.max(180, ctx.measureText(obj.txt).width + 24);
ctx.fillStyle = "rgba(24, 11, 5, 0.9)";
ctx.strokeStyle = obj.color;
ctx.lineWidth = 1.5;
ctx.fillRect(obj.x - anchoTxt / 2, obj.y - 52, anchoTxt, 24);
ctx.strokeRect(obj.x - anchoTxt / 2, obj.y - 52, anchoTxt, 24);
ctx.fillStyle = "#ffffff";
ctx.textAlign = "center";
ctx.fillText(obj.txt, obj.x, obj.y - 36);
} else {
ctx.save();
ctx.shadowBlur = 16;
ctx.shadowColor = "#ff4d6d";
ctx.fillStyle = "rgba(43, 13, 20, 0.9)";
ctx.strokeStyle = "#ff4d6d";
ctx.lineWidth = 2;
ctx.beginPath();
ctx.arc(obj.x, obj.y, 17, 0, Math.PI * 2);
ctx.fill();
ctx.stroke();
ctx.fillStyle = "#ff8fa3";
ctx.font = "bold 10px 'Cinzel', serif";
ctx.textAlign = "center";
ctx.fillText("ESQUIVA", obj.x, obj.y - 25);
ctx.restore();
}
// Colision con la balsa
if (juegoActivo && obj.y >= 355 && obj.y <= 415 && Math.abs(obj.x - balsaX) < 52) {
lanzarDestellos(obj.x, obj.y, obj.color);
evaluarCaptura(obj);
}
});
// 7. Destellos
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
btnIniciar.onclick = iniciarJuego;
btnInstrucciones.onclick = () => {
tocarSonido('clic');
juegoActivo = false;
pantInicio.style.display = "flex";
};
btnCambiar.onclick = () => {
tocarSonido('clic');
if (juegoActivo) generarOleada();
};
btnMapa.textContent = "VOLVER A JUEGOS";
btnMapa.onclick = () => {
location.href = '../tarjetas_juegos/papaloapan.php';
};
generarOleada();
dibujarEscenario();
animarFondo();

</script>
</body>
</html>
