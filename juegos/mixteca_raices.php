<?php
session_start();
$nombre = isset($_SESSION['alumno_nombre']) ? $_SESSION['alumno_nombre'] : "Explorador";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Las Raices de Apoala - Mixteca</title>
    <link rel="preconnect" href="https://googleapis.com">
    <link rel="preconnect" href="https://gstatic.com" crossorigin>
    <link href="https://googleapis.com" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            background-color: #160903;
            background-image: radial-gradient(circle at 50% 0%, #3b1909 0%, #170903 65%, #0c0401 100%);
            color: #f3e5d8;
            font-family: 'Montserrat', sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 16px 24px;
            overflow-x: hidden;
            position: relative;
            user-select: none;
        }

        #chispas-canvas {
            position: fixed;
            inset: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 0;
        }

        .contenedor-maestro {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 1060px;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        /* FRISO SUPERIOR */
        .friso-superior {
            background: linear-gradient(90deg, rgba(38, 17, 7, 0.94) 0%, rgba(22, 9, 3, 0.96) 100%);
            border: 1.5px solid #b87a3d;
            border-radius: 14px;
            padding: 12px 22px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.8), inset 0 0 20px rgba(255, 209, 102, 0.08);
        }

        .titulo-friso {
            font-family: 'Cinzel', serif;
            color: #ffd166;
            font-size: 22px;
            font-weight: 800;
            letter-spacing: 2.5px;
            text-transform: uppercase;
            text-shadow: 0 2px 12px rgba(255, 209, 102, 0.35);
        }

        .sub-friso {
            font-size: 12px;
            color: #d6c3b0;
        }

        .medallas-fila {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .medalla {
            background: #120602;
            border: 1px solid #9c6631;
            border-radius: 8px;
            padding: 6px 14px;
            font-family: 'Cinzel', serif;
            font-size: 12px;
            font-weight: 700;
            color: #ffd166;
            box-shadow: inset 0 0 10px rgba(255, 209, 102, 0.1);
        }

        /* LIENZO DEL SUBSUELO */
        .marco-subsuelo {
            position: relative;
            width: 100%;
            height: 505px;
            background: #120602;
            border: 2px solid #b87a3d;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 24px 65px rgba(0, 0, 0, 0.92), 0 0 35px rgba(255, 209, 102, 0.12);
        }

        canvas#canvasApoala {
            width: 100%;
            height: 100%;
            display: block;
            cursor: ew-resize;
            touch-action: none;
        }

        /* BARRA INFERIOR */
        .barra-inferior {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: rgba(30, 13, 5, 0.92);
            border: 1px solid #9c6631;
            border-radius: 12px;
            padding: 10px 20px;
            flex-wrap: wrap;
            gap: 12px;
        }

        .guia-teclas {
            font-size: 12.5px;
            color: #e8dccf;
        }

        .grupo-botones {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        /* BOTONES CON EFECTOS ESPECIALES DE CODICE VIVO */
        .btn-magico-codice {
            position: relative;
            overflow: hidden;
            background: linear-gradient(180deg, #59290f 0%, #361707 100%);
            border: 1.5px solid #d4954a;
            border-radius: 9px;
            color: #fff3d6;
            font-family: 'Cinzel', serif;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 2px;
            text-transform: uppercase;
            padding: 12px 24px;
            cursor: pointer;
            transition: all 0.25s cubic-bezier(0.2, 0.8, 0.2, 1);
            box-shadow: 0 4px 0 #1a0902, 0 8px 20px rgba(0, 0, 0, 0.65), inset 0 0 12px rgba(255, 209, 102, 0.15);
        }

        /* Haz de luz que cruza el boton al pasar el cursor */
        .btn-magico-codice::before {
            content: "";
            position: absolute;
            top: 0;
            left: -120%;
            width: 80%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 224, 130, 0.45), transparent);
            transform: skewX(-25deg);
            transition: left 0.55s ease;
        }

        .btn-magico-codice:hover:not(:disabled)::before {
            left: 140%;
        }

        .btn-magico-codice:hover:not(:disabled) {
            border-color: #ffd166;
            color: #ffffff;
            background: linear-gradient(180deg, #753715 0%, #4a200a 100%);
            transform: translateY(-3px) scale(1.03);
            box-shadow: 0 7px 0 #1a0902, 0 0 28px rgba(255, 209, 102, 0.55), inset 0 0 18px rgba(255, 209, 102, 0.3);
        }

        .btn-magico-codice:active:not(:disabled) {
            transform: translateY(1px) scale(0.98);
            box-shadow: 0 2px 0 #1a0902, 0 0 15px rgba(255, 209, 102, 0.4);
        }

        .btn-magico-codice:disabled {
            opacity: 0.4;
            filter: grayscale(0.7);
            cursor: not-allowed;
        }

        .btn-pulso-dorado {
            animation: latidoDorado 2s infinite ease-in-out;
        }

        @keyframes latidoDorado {
            0%, 100% { box-shadow: 0 4px 0 #1a0902, 0 0 12px rgba(255, 209, 102, 0.25); }
            50% { box-shadow: 0 4px 0 #1a0902, 0 0 28px rgba(255, 209, 102, 0.75); border-color: #ffd166; }
        }

        /* MODAL DE INSTRUCCIONES DIVERTIDO Y VISUAL */
        .capa-modal {
            position: fixed;
            inset: 0;
            background: rgba(14, 6, 2, 0.94);
            backdrop-filter: blur(7px);
            z-index: 50;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            animation: fundido 0.3s ease;
        }

        .mural-apoala {
            background: radial-gradient(circle at top, #331608 0%, #140702 100%);
            border: 2px solid #d4954a;
            border-radius: 20px;
            padding: 26px 32px;
            max-width: 780px;
            width: 100%;
            text-align: center;
            box-shadow: 0 28px 85px rgba(0, 0, 0, 0.95), 0 0 40px rgba(255, 209, 102, 0.15);
        }

        .etiqueta-codice {
            font-family: 'Cinzel', serif;
            color: #e6b873;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 3px;
            text-transform: uppercase;
        }

        .titulo-mural {
            font-family: 'Cinzel', serif;
            color: #ffd166;
            font-size: 27px;
            font-weight: 800;
            letter-spacing: 3px;
            margin: 6px 0 16px 0;
            text-shadow: 0 2px 15px rgba(255, 209, 102, 0.3);
        }

        /* MINI ESCENARIO ANIMADO EN INSTRUCCIONES */
        .visor-demo {
            width: 100%;
            height: 145px;
            background: linear-gradient(180deg, #381809 0%, #381809 36%, #1c0c05 36%, #120602 100%);
            border: 1.5px solid #9c6631;
            border-radius: 14px;
            margin-bottom: 18px;
            position: relative;
            overflow: hidden;
            box-shadow: inset 0 0 25px rgba(0, 0, 0, 0.8);
        }

        /* Arbol animado de la demo */
        .demo-copa {
            position: absolute;
            top: 10px;
            left: 50%;
            transform: translateX(-50%);
            width: 54px;
            height: 36px;
            background: #2d6a4f;
            border: 1.5px solid #ffd166;
            border-radius: 50%;
            box-shadow: 0 0 18px rgba(255, 209, 102, 0.5);
            animation: crecerCopa 2.4s infinite ease-in-out;
        }

        .demo-tronco {
            position: absolute;
            top: 38px;
            left: 50%;
            transform: translateX(-50%);
            width: 12px;
            height: 16px;
            background: #6b3314;
        }

        .demo-raiz {
            position: absolute;
            top: 54px;
            left: 50%;
            width: 8px;
            height: 60px;
            background: linear-gradient(180deg, #b87a3d, #ffd166);
            border-radius: 4px;
            box-shadow: 0 0 14px #ffd166;
            animation: zigZagRaiz 2.4s infinite ease-in-out;
        }

        .demo-agua {
            position: absolute;
            top: 72px;
            left: 38%;
            width: 14px;
            height: 14px;
            border-radius: 50%;
            background: #38bdf8;
            box-shadow: 0 0 14px #38bdf8;
            animation: pulsoItem 1.4s infinite;
        }

        .demo-magma {
            position: absolute;
            top: 85px;
            right: 36%;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            background: #2b090d;
            border: 2px solid #ff4d6d;

box-shadow: 0 0 14px #ff4d6d;
}
.demo-camara {
position: absolute;
bottom: 8px;
left: 22%;
padding: 3px 12px;
background: rgba(74, 34, 12, 0.9);
border: 1px solid #ffd166;
border-radius: 6px;
color: #ffd166;
font-family: 'Cinzel', serif;
font-size: 10px;
font-weight: 800;
}
.demo-camara-der {
left: auto;
right: 22%;
border-color: #7a3528;
color: #b89f88;
}
@keyframes crecerCopa {
0%, 100% { transform: translateX(-50%) scale(0.95); }
50% { transform: translateX(-50%) scale(1.12); }
}
@keyframes zigZagRaiz {
0% { transform: translateX(-50%) rotate(0deg); }
35% { transform: translateX(-28px) rotate(18deg); }
70% { transform: translateX(-45px) rotate(24deg); }
100% { transform: translateX(-50%) rotate(0deg); }
}
@keyframes pulsoItem {
0%, 100% { transform: scale(1); }
50% { transform: scale(1.25); }
}
/* 3 FICHAS VISUALES ULTRA CORTAS */
.fichas-cortas {
display: grid;
grid-template-columns: repeat(3, 1fr);
gap: 12px;
margin-bottom: 22px;
}
@media (max-width: 650px) {
.fichas-cortas { grid-template-columns: 1fr; }
}
.ficha-visual {
background: rgba(18, 8, 3, 0.9);
border: 1px solid #8c5828;
border-radius: 12px;
padding: 14px 12px;
display: flex;
flex-direction: column;
align-items: center;
gap: 6px;
}
.ficha-icono {
width: 34px;
height: 34px;
border-radius: 50%;
border: 1.5px solid #ffd166;
display: flex;
align-items: center;
justify-content: center;
font-family: 'Cinzel', serif;
font-weight: 800;
color: #ffd166;
font-size: 14px;
box-shadow: 0 0 12px rgba(255, 209, 102, 0.25);
}
.ficha-tit {
font-family: 'Cinzel', serif;
color: #ffd166;
font-size: 13px;
font-weight: 800;
letter-spacing: 1px;
}
.ficha-sub {
font-size: 12px;
color: #e8dccf;
}
.dato-resultado {
background: rgba(16, 7, 2, 0.9);
border: 1px solid #8c5828;
border-left: 4px solid #ffd166;
border-radius: 8px;
padding: 16px 20px;
margin: 16px 0 22px 0;
font-size: 14px;
color: #f3e5d8;
text-align: left;
line-height: 1.6;
}
@keyframes fundido {
from { opacity: 0; transform: scale(0.96); }
to { opacity: 1; transform: scale(1); }
}
</style>
</head>
<body>
<div id="datos-sesion" data-nombre="<?php echo htmlspecialchars($nombre); ?>" style="display:none;"></div>
<script>
const elSesion = document.getElementById("datos-sesion");
const nombreJugador = elSesion ? elSesion.dataset.nombre : "Explorador";
function crearEl(tag, clase, texto, padre) {
const el = document.createElement(tag);
if (clase) el.className = clase;
if (texto !== undefined && texto !== null) el.textContent = texto;
if (padre) padre.appendChild(el);
return el;
}
const pFondo = crearEl("canvas", "", null, document.body);
pFondo.id = "chispas-canvas";
const maestro = crearEl("div", "contenedor-maestro", null, document.body);
// 1. FRISO SUPERIOR
const friso = crearEl("div", "friso-superior", null, maestro);
const titGrupo = crearEl("div", "", null, friso);
crearEl("h1", "titulo-friso", "LAS RAICES DE APOALA", titGrupo);
crearEl("p", "sub-friso", "Region Mixteca - El Arbol Sagrado del Origen", titGrupo);
const medallas = crearEl("div", "medallas-fila", null, friso);
crearEl("div", "medalla", "GUARDIAN: " + nombreJugador.toUpperCase(), medallas);
const medEtapa = crearEl("div", "medalla", "MANTO: ", medallas);
const hudEtapa = crearEl("span", "", "1", medEtapa);
medEtapa.appendChild(document.createTextNode(" / 5"));
const medVidas = crearEl("div", "medalla", "BROTES: ", medallas);
const hudVidas = crearEl("span", "", "3", medVidas);
const medPts = crearEl("div", "medalla", "SABIDURIA: ", medallas);
const hudPts = crearEl("span", "", "0", medPts);
medPts.appendChild(document.createTextNode(" PTS"));
// 2. LIENZO DEL SUBSUELO
const marcoSub = crearEl("div", "marco-subsuelo", null, maestro);
const cvs = crearEl("canvas", "", null, marcoSub);
cvs.id = "canvasApoala";
cvs.width = 1020;
cvs.height = 505;
const ctx = cvs.getContext("2d");
// 3. BARRA INFERIOR CON BOTONES CON EFECTOS ESPECIALES
const barraInf = crearEl("div", "barra-inferior", null, maestro);
crearEl("span", "guia-teclas", "Mueve con flechas IZQUIERDA / DERECHA o desliza el cursor.", barraInf);
const grupoBtns = crearEl("div", "grupo-botones", null, barraInf);
const btnPulso = crearEl("button", "btn-magico-codice", "PULSO DE DZAHUI (1 USO)", grupoBtns);
const btnInstrucciones = crearEl("button", "btn-magico-codice", "INSTRUCCIONES", grupoBtns);
const btnMapa = crearEl("button", "btn-magico-codice", "IR AL MAPA", grupoBtns);
// 4. MODAL DE INSTRUCCIONES: DIVERTIDO, VISUAL Y CON POCAS LETRAS
const pantInicio = crearEl("div", "capa-modal", null, document.body);
const muralInicio = crearEl("div", "mural-apoala", null, pantInicio);
crearEl("span", "etiqueta-codice", "Valle Sagrado de Apoala", muralInicio);
crearEl("h2", "titulo-mural", "GUIA LA RAIZ DE VIDA", muralInicio);
// Mini-escenario animado
const visorDemo = crearEl("div", "visor-demo", null, muralInicio);
crearEl("div", "demo-copa", null, visorDemo);
crearEl("div", "demo-tronco", null, visorDemo);
crearEl("div", "demo-raiz", null, visorDemo);
crearEl("div", "demo-agua", null, visorDemo);
crearEl("div", "demo-magma", null, visorDemo);
crearEl("div", "demo-camara", "RESPUESTA CORRECTA", visorDemo);
crearEl("div", "demo-camara demo-camara-der", "CAMARA FALSA", visorDemo);
// 3 fichas visuales directas
const fichasCortas = crearEl("div", "fichas-cortas", null, muralInicio);
const datosCortos = [
{ ico: "I", tit: "ESQUIVA Y ABSORBE", sub: "Toma agua azul (+10 pts). Evita rocas de magma." },
{ ico: "II", tit: "ELIGE LA CAMARA", sub: "Dirige la raiz a la respuesta correcta al fondo." },
{ ico: "III", tit: "HAZLO FLORECER", sub: "Cada acierto llena de flores doradas el arbol." }
];
datosCortos.forEach(item => {
const f = crearEl("div", "ficha-visual", null, fichasCortas);
crearEl("div", "ficha-icono", item.ico, f);
crearEl("div", "ficha-tit", item.tit, f);
crearEl("div", "ficha-sub", item.sub, f);
});
const btnIniciar = crearEl("button", "btn-magico-codice btn-pulso-dorado", "INICIAR DESCENSO", muralInicio);
// 5. MODAL DE EVALUACION
const pantResultado = crearEl("div", "capa-modal", null, document.body);
pantResultado.style.display = "none";
const muralRes = crearEl("div", "mural-apoala", null, pantResultado);
muralRes.style.maxWidth = "660px";
const resTitulo = crearEl("h2", "titulo-mural", "MANTO EVALUADO", muralRes);
const resDato = crearEl("div", "dato-resultado", "", muralRes);
const btnContinuar = crearEl("button", "btn-magico-codice btn-pulso-dorado", "CONTINUAR DESCENSO", muralRes);
// SONIDOS
function tocarSonido(tipo) {
try {
const ac = new (window.AudioContext || window.webkitAudioContext)();
const osc = ac.createOscillator();
const gain = ac.createGain();
osc.connect(gain);
gain.connect(ac.destination);
if (tipo === 'agua') {
osc.type = 'sine';
osc.frequency.setValueAtTime(587.33, ac.currentTime);
osc.frequency.exponentialRampToValueAtTime(880, ac.currentTime + 0.12);
gain.gain.setValueAtTime(0.08, ac.currentTime);
gain.gain.exponentialRampToValueAtTime(0.001, ac.currentTime + 0.13);
osc.start(); osc.stop(ac.currentTime + 0.13);
} else if (tipo === 'ok') {
osc.type = 'sine';
osc.frequency.setValueAtTime(440, ac.currentTime);
osc.frequency.setValueAtTime(554.37, ac.currentTime + 0.12);
osc.frequency.setValueAtTime(659.25, ac.currentTime + 0.24);
gain.gain.setValueAtTime(0.13, ac.currentTime);
gain.gain.exponentialRampToValueAtTime(0.001, ac.currentTime + 0.45);
osc.start(); osc.stop(ac.currentTime + 0.45);
} else {
osc.type = 'sawtooth';
osc.frequency.setValueAtTime(140, ac.currentTime);
osc.frequency.linearRampToValueAtTime(60, ac.currentTime + 0.32);
gain.gain.setValueAtTime(0.13, ac.currentTime);
gain.gain.exponentialRampToValueAtTime(0.001, ac.currentTime + 0.34);
osc.start(); osc.stop(ac.currentTime + 0.34);
}
} catch (e) {}
}
// BANCO DE 10 PREGUNTAS
const bancoRaices = [
{
q: "De donde nacieron los primeros gobernantes mixtecos segun la leyenda?",
ok: "De los Arboles Sagrados de Apoala",
no: "De cavernas de hielo en el norte",
dato: "Mito Fundacional: Segun los codices mixtecos, dos arboles milenarios a la orilla del rio de Apoala dieron origen a los primeros senores de Nuu Savi."
},
{
q: "Que significa el nombre 'Apoala' (Yuta Tnoho en mixteco)?",
ok: "Lugar donde se reparte o arranca el agua",
no: "Montana de las piedras rojas",
dato: "Paraje de Cascadas: Santiago Apoala en la Mixteca Alta es famoso por sus imponentes cascadas, canones y rios cristalinos."
},
{
q: "Que deidad mixteca envio la lluvia fertil para dar vida a Apoala?",
ok: "Dzahui, el Dios de la Lluvia",
no: "El gigante guerrero Condoy",
dato: "Senor de la Lluvia: Dzahui es la deidad suprema de la cultura mixteca, venerada en cuevas y cumbres sagradas."
},
{
q: "En que documentos historicos quedaron pintadas las genealogias de Apoala?",
ok: "En los Codices Mixtecos de piel de venado",
no: "En pergaminos de papiro egipcio",
dato: "Codices Prehispanicos: El Codice Vindobonensis relata detalladamente el nacimiento de los linajes en los arboles de Apoala."
},
{
q: "Que arbol milenario es simbolo sagrado de vida junto a los rios mixtecos?",
ok: "El sabino o ahuehuete",
no: "El cactus del desierto",
dato: "Guardian del Agua: Los sabinos centenarios crecen junto a los manantiales y representan la union entre la tierra y el cielo."
},
{
q: "Quien fue el celebre gobernante mixteco que unifico los senorios de Apoala?",
ok: "Ocho Venado Garra de Jaguar",
no: "Moctezuma Xocoyotzin",
dato: "Unificador de Nuu Savi: Ocho Venado goberno en el siglo XI y consolido una poderosa alianza en toda la region mixteca."
},
{
q: "Como llaman los propios mixtecos a su tierra y a su pueblo?",
ok: "Nuu Savi (Pueblo de la Lluvia)",
no: "Binniza (Gente de las Nubes)",
dato: "Identidad Cultural: Nuu Savi significa literalmente 'Tierra de la Lluvia' en lengua tu'un savi."
},
{
q: "Que elemento natural recorre el canon de Apoala y nutre los valles?",
ok: "El rio y la cascada Cola de Serpiente",
no: "Un lago de agua salada",
dato: "Geografia Sagrada: La cascada de Apoala supera los 50 metros de altura y alimenta los valles de la Mixteca Alta."
},
{
q: "Que cultivo sagrado florecio gracias a las aguas de Apoala?",
ok: "El maiz, junto con el frijol y la calabaza",
no: "El trigo y la cebada",
dato: "Base de la Vida: La milpa mesoamericana fue el sustento espiritual y material de todos los senorios mixtecos."
},
{
q: "Que representan las raices profundas en la cosmovision mesoamericana?",
ok: "La conexion con los ancestros y la Tierra",
no: "El olvido de la historia antigua",
dato: "Memoria Viva: Para los pueblos oaxaquenos, honrar las raices significa mantener vivas su lengua, tradiciones y comunidad."
}
];
let indicesPreguntas = [];
let retoActual = {};
let etapaActual = 1;
let vidas = 3;
let puntos = 0;
let nivelFlorecimiento = 0;
let juegoActivo = false;
let pulsoDisponible = true;
let raizX = 510;
let raizY = 125;
let targetX = 510;
let historialRaiz = [];
let ladoCorrecto = "izq";
let gotasAgua = [];
let rocasMagma = [];
let particulas = [];
let flotantes = [];
let teclas = { izq: false, der: false };
function obtenerPregunta() {
if (indicesPreguntas.length === 0) {
for (let i = 0; i < bancoRaices.length; i++) indicesPreguntas.push(i);
}
const pos = Math.floor(Math.random() * indicesPreguntas.length);
return bancoRaices[indicesPreguntas.splice(pos, 1)[0]];
}
function crearParticulas(x, y, color, cant = 18) {
for (let i = 0; i < cant; i++) {
particulas.push({
x, y,
vx: (Math.random() - 0.5) * 6.5,
vy: (Math.random() - 0.5) * 6.5,
r: Math.random() * 3.5 + 1.5,
vida: 1,
color
});
}
}
function agregarFlotante(x, y, texto, color = "#ffd166") {
flotantes.push({ x, y, texto, color, vida: 1 });
}
// Efecto de chispas al hacer clic en cualquier boton magico
document.addEventListener("click", e => {
if (e.target.classList.contains("btn-magico-codice")) {
const rect = e.target.getBoundingClientRect();
for (let i = 0; i < 14; i++) {
const chispa = document.createElement("div");
chispa.style.position = "fixed";
chispa.style.left = (rect.left + rect.width / 2) + "px";
chispa.style.top = (rect.top + rect.height / 2) + "px";
chispa.style.width = "6px";
chispa.style.height = "6px";
chispa.style.borderRadius = "50%";
chispa.style.background = "#ffd166";
chispa.style.boxShadow = "0 0 10px #ffd166";
chispa.style.pointerEvents = "none";
chispa.style.zIndex = "100";
chispa.style.transition = "all 0.55s ease-out";
document.body.appendChild(chispa);
const ang = (Math.PI * 2 * i) / 14;
const dist = 35 + Math.random() * 25;
requestAnimationFrame(() => {
chispa.style.transform = "translate(" + (Math.cos(ang) * dist) + "px, " + (Math.sin(ang) * dist) + "px) scale(0)";
chispa.style.opacity = "0";
});
setTimeout(() => chispa.remove(), 560);
}
}
});
window.addEventListener("keydown", e => {
if (e.key === "ArrowLeft" || e.key === "a" || e.key === "A") teclas.izq = true;
if (e.key === "ArrowRight" || e.key === "d" || e.key === "D") teclas.der = true;
});
window.addEventListener("keyup", e => {
if (e.key === "ArrowLeft" || e.key === "a" || e.key === "A") teclas.izq = false;
if (e.key === "ArrowRight" || e.key === "d" || e.key === "D") teclas.der = false;
});
cvs.addEventListener("mousemove", e => {
if (!juegoActivo) return;
const rect = cvs.getBoundingClientRect();
targetX = (e.clientX - rect.left) * (cvs.width / rect.width);
raizX += (targetX - raizX) * 0.25;
});
cvs.addEventListener("touchmove", e => {
e.preventDefault();
if (!juegoActivo) return;
const rect = cvs.getBoundingClientRect();
targetX = (e.touches[0].clientX - rect.left) * (cvs.width / rect.width);
raizX += (targetX - raizX) * 0.35;
}, { passive: false });
btnPulso.onclick = () => {
if (!juegoActivo || !pulsoDisponible) return;
pulsoDisponible = false;
btnPulso.disabled = true;
tocarSonido('ok');
rocasMagma.forEach(rk => crearParticulas(rk.x, rk.y, "#6ee7b7", 14));
rocasMagma = [];
agregarFlotante(510, 260, "PULSO DE DZAHUI: MAGMA DISIPADO", "#6ee7b7");
};
function prepararEstrato(num) {
retoActual = obtenerPregunta();
ladoCorrecto = Math.random() > 0.5 ? "izq" : "der";
raizX = 510;
raizY = 125;
historialRaiz = [{ x: raizX, y: raizY }];
gotasAgua = [];
rocasMagma = [];
hudEtapa.textContent = num;
for (let i = 0; i < 4 + num; i++) {
gotasAgua.push({
x: 120 + Math.random() * 780,
y: 185 + Math.random() * 175,
r: 10,
recogida: false
});
}
const numRocas = 2 + num;
for (let i = 0; i < numRocas; i++) {
let rx = 140 + Math.random() * 740;
let ry = 195 + Math.random() * 155;
if (Math.abs(rx - 510) < 70 && ry < 230) rx += 130;
rocasMagma.push({ x: rx, y: ry, r: 16 });
}
}
function iniciarJuego() {
tocarSonido('ok');
pantInicio.style.display = "none";
etapaActual = 1;
vidas = 3;
puntos = 0;
nivelFlorecimiento = 0;
pulsoDisponible = true;
btnPulso.disabled = false;
hudVidas.textContent = "3";
hudPts.textContent = "0";
prepararEstrato(1);
juegoActivo = true;
}
function evaluarEleccion(ladoElegido) {
juegoActivo = false;
const acierto = (ladoElegido === ladoCorrecto);
if (acierto) {
tocarSonido('ok');
puntos += 40;
nivelFlorecimiento = Math.min(5, nivelFlorecimiento + 1);
hudPts.textContent = puntos;
resTitulo.textContent = "MANANTIAL ABSORBIDO (+40 PTS)";
resTitulo.style.color = "#ffd166";
resDato.textContent = retoActual.dato;
} else {
tocarSonido('err');
vidas--;
hudVidas.textContent = vidas;
resTitulo.textContent = "VENA DE MAGMA SECA (-1 BROTE)";
resTitulo.style.color = "#ff6b6b";
resDato.textContent = "Sabiduria de Apoala: " + retoActual.dato;
}
if (vidas <= 0) {
resTitulo.textContent = "LAS RAICES SE HAN SECADO";
resTitulo.style.color = "#ff6b6b";
resDato.textContent = "Reuniste " + puntos + " puntos de sabiduria. " + retoActual.dato;
btnContinuar.textContent = "REINICIAR DESCENSO";
btnContinuar.onclick = () => {
pantResultado.style.display = "none";
iniciarJuego();
};
} else if (etapaActual >= 5) {
resTitulo.textContent = "ARBOL DE APOALA FLORECIDO";
resTitulo.style.color = "#ffd166";
resDato.textContent = "Completaste los 5 mantos sagrados de la Mixteca con " + puntos + " puntos de sabiduria.";
btnContinuar.textContent = "JUGAR DE NUEVO";
btnContinuar.onclick = () => {
pantResultado.style.display = "none";
iniciarJuego();
};
} else {
etapaActual++;
btnContinuar.textContent = "DESCENDER AL MANTO " + etapaActual;
btnContinuar.onclick = () => {
pantResultado.style.display = "none";
prepararEstrato(etapaActual);
juegoActivo = true;
};
}
pantResultado.style.display = "flex";
}
function loop() {
requestAnimationFrame(loop);
if (juegoActivo) {
if (teclas.izq) raizX -= 5.2;
if (teclas.der) raizX += 5.2;
raizX = Math.max(60, Math.min(cvs.width - 60, raizX));
let velBajada = 1.15 + etapaActual * 0.12;
raizY += velBajada;
historialRaiz.push({ x: raizX, y: raizY });
gotasAgua.forEach(g => {
if (!g.recogida && Math.hypot(raizX - g.x, raizY - g.y) < g.r + 10) {
g.recogida = true;
puntos += 10;
hudPts.textContent = puntos;
tocarSonido('agua');
crearParticulas(g.x, g.y, "#38bdf8", 16);
agregarFlotante(g.x, g.y - 10, "+10 AGUA VIVA", "#7dd3fc");
}
});
for (let i = rocasMagma.length - 1; i >= 0; i--) {
let rk = rocasMagma[i];
if (Math.hypot(raizX - rk.x, raizY - rk.y) < rk.r + 7) {
rocasMagma.splice(i, 1);
vidas--;
hudVidas.textContent = vidas;
tocarSonido('err');
crearParticulas(rk.x, rk.y, "#ff4d6d", 22);
agregarFlotante(rk.x, rk.y - 12, "ROCA DE MAGMA (-1 BROTE)", "#ff6b6b");
if (vidas <= 0) {
evaluarEleccion("ninguno");
break;
}
}
}
if (juegoActivo && raizY >= 410) {
let eleccion = raizX < 510 ? "izq" : "der";
evaluarEleccion(eleccion);
}
}
ctx.clearRect(0, 0, cvs.width, cvs.height);
// 1. SUPERFICIE DE APOALA
let cielo = ctx.createLinearGradient(0, 0, 0, 125);
cielo.addColorStop(0, "#2b1307");
cielo.addColorStop(1, "#4a220c");
ctx.fillStyle = cielo;
ctx.fillRect(0, 0, cvs.width, 125);
ctx.fillStyle = "#5c2b10";
ctx.beginPath();
ctx.moveTo(492, 125);
ctx.lineTo(498, 65);
ctx.lineTo(522, 65);
ctx.lineTo(528, 125);
ctx.closePath();
ctx.fill();
let radioCopa = 38 + nivelFlorecimiento * 9;
ctx.save();
ctx.shadowBlur = 18;
ctx.shadowColor = nivelFlorecimiento > 0 ? "#ffd166" : "#8c5828";
ctx.fillStyle = nivelFlorecimiento >= 3 ? "#2d6a4f" : "#3b2313";
ctx.beginPath();
ctx.arc(510, 58, radioCopa, 0, Math.PI * 2);
ctx.arc(475, 68, radioCopa * 0.72, 0, Math.PI * 2);
ctx.arc(545, 68, radioCopa * 0.72, 0, Math.PI * 2);
ctx.fill();
for (let f = 0; f < nivelFlorecimiento * 3; f++) {
let ang = (f * 1.4);
let fx = 510 + Math.cos(ang) * (20 + (f % 3) * 14);
let fy = 55 + Math.sin(ang) * 18;
ctx.fillStyle = "#ffd166";
ctx.beginPath();
ctx.arc(fx, fy, 4, 0, Math.PI * 2);
ctx.fill();
}
ctx.restore();
// 2. ESTRATOS SUBTERRANEOS
let tierra = ctx.createLinearGradient(0, 125, 0, cvs.height);
tierra.addColorStop(0, "#241006");
tierra.addColorStop(0.5, "#190b04");
tierra.addColorStop(1, "#0f0502");
ctx.fillStyle = tierra;
ctx.fillRect(0, 125, cvs.width, cvs.height - 125);
ctx.strokeStyle = "#b87a3d";
ctx.lineWidth = 2.5;
ctx.beginPath();
ctx.moveTo(0, 125);
ctx.lineTo(cvs.width, 125);
ctx.stroke();
if (retoActual && retoActual.q) {
ctx.fillStyle = "rgba(18, 8, 3, 0.88)";
ctx.strokeStyle = "#9c6631";
ctx.lineWidth = 1.5;
ctx.fillRect(140, 136, 740, 38);
ctx.strokeRect(140, 136, 740, 38);
ctx.fillStyle = "#ffd166";
ctx.font = "bold 14px 'Cinzel', serif";
ctx.textAlign = "center";
ctx.fillText(retoActual.q, 510, 160);
}
// 3. GOTAS DE AGUA
gotasAgua.forEach(g => {
if (g.recogida) return;
ctx.save();
ctx.shadowBlur = 14;
ctx.shadowColor = "#38bdf8";
ctx.fillStyle = "#38bdf8";
ctx.beginPath();
ctx.arc(g.x, g.y, g.r, 0, Math.PI * 2);
ctx.fill();
ctx.fillStyle = "#ffffff";
ctx.beginPath();
ctx.arc(g.x - 3, g.y - 3, 3, 0, Math.PI * 2);
ctx.fill();
ctx.restore();
});
// 4. ROCAS DE MAGMA
rocasMagma.forEach(rk => {
ctx.save();
ctx.shadowBlur = 14;
ctx.shadowColor = "#ff4d6d";
ctx.fillStyle = "#2b090d";
ctx.strokeStyle = "#ff4d6d";
ctx.lineWidth = 2;
ctx.beginPath();
ctx.arc(rk.x, rk.y, rk.r, 0, Math.PI * 2);
ctx.fill();
ctx.stroke();
ctx.restore();
});
// 5. DOS CAMARAS DE DECISION
const textoIzq = ladoCorrecto === "izq" ? retoActual.ok : retoActual.no;
const textoDer = ladoCorrecto === "der" ? retoActual.ok : retoActual.no;
ctx.strokeStyle = "rgba(156, 102, 49, 0.5)";
ctx.setLineDash([6, 6]);
ctx.beginPath();
ctx.moveTo(510, 390);
ctx.lineTo(510, 505);
ctx.stroke();
ctx.setLineDash([]);
let hoverIzq = raizX < 510;
ctx.fillStyle = hoverIzq ? "rgba(74, 34, 12, 0.95)" : "rgba(28, 12, 5, 0.9)";
ctx.strokeStyle = hoverIzq ? "#ffd166" : "#9c6631";
ctx.lineWidth = 2;
ctx.fillRect(45, 410, 440, 75);
ctx.strokeRect(45, 410, 440, 75);
ctx.fillStyle = hoverIzq ? "#ffd166" : "#f3e5d8";
ctx.font = "bold 13.5px 'Montserrat', sans-serif";
ctx.textAlign = "center";
ctx.fillText(textoIzq || "", 265, 453);
let hoverDer = raizX >= 510;
ctx.fillStyle = hoverDer ? "rgba(74, 34, 12, 0.95)" : "rgba(28, 12, 5, 0.9)";
ctx.strokeStyle = hoverDer ? "#ffd166" : "#9c6631";
ctx.lineWidth = 2;
ctx.fillRect(535, 410, 440, 75);
ctx.strokeRect(535, 410, 440, 75);
ctx.fillStyle = hoverDer ? "#ffd166" : "#f3e5d8";
ctx.fillText(textoDer || "", 755, 453);
// 6. TRAZO DE LA RAIZ SAGRADA
if (historialRaiz.length > 1) {
ctx.save();
ctx.shadowBlur = 14;
ctx.shadowColor = "#ffd166";
ctx.strokeStyle = "#e6b873";
ctx.lineWidth = 5;
ctx.lineCap = "round";
ctx.beginPath();
ctx.moveTo(historialRaiz[0].x, historialRaiz[0].y);
for (let i = 1; i < historialRaiz.length; i++) {
ctx.lineTo(historialRaiz[i].x, historialRaiz[i].y);
}
ctx.stroke();
ctx.fillStyle = "#fff3b0";
ctx.beginPath();
ctx.arc(raizX, raizY, 7, 0, Math.PI * 2);
ctx.fill();
ctx.restore();
}
// 7. PARTICULAS Y TEXTOS FLOTANTES
for (let i = particulas.length - 1; i >= 0; i--) {
let pt = particulas[i];
pt.x += pt.vx;
pt.y += pt.vy;
pt.vida -= 0.03;
if (pt.vida <= 0) { particulas.splice(i, 1); continue; }
ctx.globalAlpha = pt.vida;
ctx.fillStyle = pt.color;
ctx.beginPath();
ctx.arc(pt.x, pt.y, pt.r, 0, Math.PI * 2);
ctx.fill();
}
ctx.globalAlpha = 1;
for (let i = flotantes.length - 1; i >= 0; i--) {
let fl = flotantes[i];
fl.y -= 0.9;
fl.vida -= 0.022;
if (fl.vida <= 0) { flotantes.splice(i, 1); continue; }
ctx.globalAlpha = fl.vida;
ctx.fillStyle = fl.color;
ctx.font = "bold 13px 'Cinzel', serif";
ctx.textAlign = "center";
ctx.fillText(fl.texto, fl.x, fl.y);
}
ctx.globalAlpha = 1;
}
// CHISPAS DE FONDO
const pCtx = pFondo.getContext("2d");
function ajustarFondo() {
pFondo.width = window.innerWidth;
pFondo.height = window.innerHeight;
}
window.addEventListener("resize", ajustarFondo);
ajustarFondo();
let chispas = Array.from({length: 50}, (_, i) => ({
x: i < 32 ? Math.random() * (pFondo.width * 0.25) : Math.random() * pFondo.width,
y: i < 32 ? pFondo.height - Math.random() * (pFondo.height * 0.35) : Math.random() * pFondo.height,
r: Math.random() * 2.5 + 1,
vy: -(Math.random() * 0.4 + 0.15),
vx: (Math.random() - 0.5) * 0.2,
alpha: Math.random() * 0.75 + 0.25
}));
function animarFondo() {
pCtx.clearRect(0, 0, pFondo.width, pFondo.height);
chispas.forEach((c, i) => {
c.y += c.vy;
c.x += c.vx;
if (c.y < 0) {
c.y = pFondo.height;
c.x = i < 32 ? Math.random() * (pFondo.width * 0.25) : Math.random() * pFondo.width;
}
pCtx.beginPath();
pCtx.arc(c.x, c.y, c.r, 0, Math.PI * 2);
pCtx.fillStyle = "rgba(230, 184, 115, " + c.alpha + ")";
pCtx.fill();
});
requestAnimationFrame(animarFondo);
}
btnIniciar.onclick = iniciarJuego;
btnInstrucciones.onclick = () => {
tocarSonido('agua');
juegoActivo = false;
pantInicio.style.display = "flex";
};
btnMapa.textContent = "VOLVER A JUEGOS";
btnMapa.onclick = () => {
location.href = '../tarjetas_juegos/mixteca.php';
};
prepararEstrato(1);
loop();
animarFondo();

</script>
</body>
</html>
