<?php
session_start();
$nombre = isset($_SESSION['alumno_nombre']) ? $_SESSION['alumno_nombre'] : "Explorador";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>El Rapto del Tonal - Sierra Sur</title>
    <link rel="preconnect" href="https://googleapis.com">
    <link rel="preconnect" href="https://gstatic.com" crossorigin>
    <link href="https://googleapis.com" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            background-color: #160903;
            background-image:
                radial-gradient(circle at 50% 10%, rgba(16, 185, 129, 0.14) 0%, transparent 45%),
                radial-gradient(circle at 50% 0%, #381809 0%, #170903 65%, #0c0401 100%);
            color: #f3e5d8;
            font-family: 'Montserrat', sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: space-between;
            padding: 14px 24px;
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

        .header-tonal {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 1140px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 9px 20px;
            background: linear-gradient(90deg, rgba(38, 17, 7, 0.94) 0%, rgba(22, 9, 3, 0.96) 100%);
            border: 1.5px solid #9c6631;
            border-radius: 14px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.8), inset 0 0 20px rgba(255, 209, 102, 0.08);
            flex-wrap: wrap;
            gap: 10px;
        }

        .titulo-tonal {
            font-family: 'Cinzel', serif;
            color: #ffd166;
            font-size: 21px;
            font-weight: 800;
            letter-spacing: 2.5px;
            text-transform: uppercase;
            text-shadow: 0 2px 12px rgba(255, 209, 102, 0.35);
        }

        .sub-tonal {
            font-size: 11.5px;
            color: #6ee7b7;
            font-weight: 600;
        }

        .stats-tonal {
            display: flex;
            gap: 9px;
            flex-wrap: wrap;
        }

        .pildora-stat {
            background: #120602;
            border: 1px solid #8c5828;
            border-radius: 8px;
            padding: 6px 13px;
            font-family: 'Cinzel', serif;
            font-size: 11.5px;
            font-weight: 700;
            color: #ffd166;
        }

        .pildora-verde {
            border-color: #34d399;
            color: #6ee7b7;
            box-shadow: 0 0 12px rgba(52, 211, 153, 0.25);
        }

        .marco-espiritual {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 1140px;
            height: 455px;
            margin: 8px 0;
            background: #0d1610;
            border: 2px solid #b87a3d;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 22px 60px rgba(0, 0, 0, 0.92), 0 0 35px rgba(255, 209, 102, 0.14);
        }

        canvas#canvasTonal {
            width: 100%;
            height: 100%;
            display: block;
            cursor: none;
            touch-action: none;
        }

        /* BARRA DE RELIQUIAS DE CURACION */
        .barra-poderes {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 1140px;
            display: flex;
            justify-content: center;
            gap: 14px;
            flex-wrap: wrap;
            margin-bottom: 4px;
        }

        .btn-magico-codice {
            position: relative;
            overflow: hidden;
            background: linear-gradient(180deg, #59290f 0%, #361707 100%);
            border: 1.5px solid #d4954a;
            border-radius: 9px;
            color: #fff3d6;
            font-family: 'Cinzel', serif;
            font-size: 11.5px;
            font-weight: 800;
            letter-spacing: 1.6px;
            text-transform: uppercase;
            padding: 10px 20px;
            cursor: pointer;
            transition: all 0.25s cubic-bezier(0.2, 0.8, 0.2, 1);
            box-shadow: 0 4px 0 #1a0902, 0 8px 20px rgba(0, 0, 0, 0.65), inset 0 0 12px rgba(255, 209, 102, 0.15);
        }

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
            transform: translateY(-2px) scale(1.03);
            box-shadow: 0 7px 0 #1a0902, 0 0 25px rgba(255, 209, 102, 0.55);
        }

        .btn-magico-codice:disabled {
            opacity: 0.4;
            cursor: not-allowed;
        }

        .btn-pulso {
            animation: latidoDorado 2s infinite ease-in-out;
        }

        @keyframes latidoDorado {
            0%, 100% { box-shadow: 0 4px 0 #1a0902, 0 0 12px rgba(255, 209, 102, 0.25); }
            50% { box-shadow: 0 4px 0 #1a0902, 0 0 28px rgba(255, 209, 102, 0.75); border-color: #ffd166; }
        }

        .footer-tonal {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 1140px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 4px;
            flex-wrap: wrap;
            gap: 10px;
        }

        .controles-grupo {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        /* MODALES VISUALES */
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

        .mural-tonal {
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
            color: #6ee7b7;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 3px;
            text-transform: uppercase;
        }

        .titulo-mural {
            font-family: 'Cinzel', serif;
            color: #ffd166;
            font-size: 26px;
            font-weight: 800;
            letter-spacing: 3px;
            margin: 6px 0 16px 0;
        }

        .visor-tonal {
            width: 100%;
            height: 125px;
            background: linear-gradient(180deg, #0b1911 0%, #16241b 100%);
            border: 1.5px solid #d4954a;
            border-radius: 14px;
            margin-bottom: 18px;
            position: relative;
            overflow: hidden;
            box-shadow: inset 0 0 25px rgba(0, 0, 0, 0.85);
        }

        .demo-jaula {
            position: absolute;
            top: 42px;
            left: 50%;
            transform: translateX(-50%);
            width: 36px;
            height: 36px;
            border-radius: 50%;
            border: 2px dashed #c084fc;
            background: radial-gradient(circle, #ffd166 25%, rgba(168, 85, 247, 0.3) 100%);
            animation: pulsoJaula 1.8s infinite ease-in-out;
        }

        .demo-alma {
            position: absolute;
            top: 48px;
            left: 50%;
            width: 22px;
            height: 22px;
            border-radius: 50%;
            background: #fff3b0;
            box-shadow: 0 0 18px #ffd166;
            animation: orbitarJaula 2.4s infinite linear;
        }

        .demo-etq-alma {
            position: absolute;
            top: 10px;
            left: 50%;
            transform: translateX(-50%);
            font-family: 'Cinzel', serif;
            font-size: 11px;
            font-weight: 800;
            color: #ffd166;
            letter-spacing: 1px;
        }

        @keyframes pulsoJaula {
            0%, 100% { transform: translateX(-50%) scale(1); }
            50% { transform: translateX(-50%) scale(1.15); }
        }

        @keyframes orbitarJaula {
            0% { transform: translate(-55px, 0); }
            25% { transform: translate(0, -32px); }
            50% { transform: translate(35px, 0); }
            75% { transform: translate(0, 32px); }
            100% { transform: translate(-55px, 0); }
        }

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
width: 32px;
height: 32px;
border-radius: 50%;
border: 1.5px solid #ffd166;
display: flex;
align-items: center;
justify-content: center;
font-family: 'Cinzel', serif;
font-weight: 800;
color: #ffd166;
font-size: 14px;
}
.ficha-tit {
font-family: 'Cinzel', serif;
color: #ffd166;
font-size: 12.5px;
font-weight: 800;
}
.ficha-sub {
font-size: 12px;
color: #e8dccf;
}
.pregunta-modal {
font-size: 17px;
font-weight: 600;
color: #ffffff;
line-height: 1.5;
margin: 14px 0 22px 0;
}
.opciones-stack {
display: flex;
flex-direction: column;
gap: 12px;
}
.dato-resultado {
background: rgba(16, 7, 2, 0.9);
border: 1px solid #8c5828;
border-left: 4px solid #6ee7b7;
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
<script>
const nombreJugador = "<?php echo htmlspecialchars($nombre); ?>";
function crearEl(tag, clase, texto, padre) {
const el = document.createElement(tag);
if (clase) el.className = clase;
if (texto !== undefined && texto !== null) el.textContent = texto;
if (padre) padre.appendChild(el);
return el;
}
const pFondo = crearEl("canvas", "", null, document.body);
pFondo.id = "chispas-canvas";
// 1. ENCABEZADO
const header = crearEl("div", "header-tonal", null, document.body);
const titBox = crearEl("div", "", null, header);
crearEl("h1", "titulo-tonal", "EL RAPTO DEL TONAL", titBox);
crearEl("p", "sub-tonal", "Sierra Sur - Rescata los Espiritus Robados por los Chaneques", titBox);
const statsBox = crearEl("div", "stats-tonal", null, header);
crearEl("div", "pildora-stat", "CURANDERO: " + nombreJugador.toUpperCase(), statsBox);
const pilRonda = crearEl("div", "pildora-stat", "RITUAL: ", statsBox);
const hudRonda = crearEl("span", "", "1", pilRonda);
pilRonda.appendChild(document.createTextNode(" / 3"));
const pilTonales = crearEl("div", "pildora-stat pildora-verde", "TONALES LIBRES: ", statsBox);
const hudTonales = crearEl("span", "", "0", pilTonales);
pilTonales.appendChild(document.createTextNode(" / "));
const hudTotalTonales = crearEl("span", "", "4", pilTonales);
const pilVidas = crearEl("div", "pildora-stat", "VIGOR: ", statsBox);
const hudVidas = crearEl("span", "", "3", pilVidas);
const pilPts = crearEl("div", "pildora-stat", "SABIDURIA: ", statsBox);
const hudPts = crearEl("span", "", "0", pilPts);
pilPts.appendChild(document.createTextNode(" PTS"));
// 2. LIENZO DEL PLANO ESPIRITUAL
const marco = crearEl("div", "marco-espiritual", null, document.body);
const cvs = crearEl("canvas", "", null, marco);
cvs.id = "canvasTonal";
cvs.width = 1140;
cvs.height = 455;
const ctx = cvs.getContext("2d");
// 3. BARRA DE PODERES MEDICINALES EN TIEMPO REAL
const barraPoderes = crearEl("div", "barra-poderes", null, document.body);
const btnRuda = crearEl("button", "btn-magico-codice", "[1] RAMO DE RUDA (EMPUJA CHANEQUES)", barraPoderes);
const btnLlamado = crearEl("button", "btn-magico-codice", "[2] LLAMADO DEL MONTE (SINCRONIA)", barraPoderes);
const btnCopal = crearEl("button", "btn-magico-codice", "[3] SAHUMERIO DE COPAL (CONGELA)", barraPoderes);
// 4. BARRA INFERIOR
const footer = crearEl("div", "footer-tonal", null, document.body);
const tipSpan = crearEl("span", "", "Rodea o pasa tu Hilo de Luz sobre las Jaulas de Tonal para liberarlas. ¡No dejes que los Chaneques toquen tu Cuerpo!", footer);
tipSpan.style.fontSize = "12px";
tipSpan.style.color = "#d6c3b0";
const ctrlGrupo = crearEl("div", "controles-grupo", null, footer);
const btnInstrucciones = crearEl("button", "btn-magico-codice", "INSTRUCCIONES", ctrlGrupo);
const btnMapa = crearEl("button", "btn-magico-codice", "IR AL MAPA", ctrlGrupo);
// 5. MODAL DE INSTRUCCIONES (VISUAL Y CON POCAS LETRAS)
const pantInicio = crearEl("div", "capa-modal", null, document.body);
const muralInicio = crearEl("div", "mural-tonal", null, pantInicio);
crearEl("span", "etiqueta-codice", "Curacion del Espanto - Sierra Sur", muralInicio);
crearEl("h2", "titulo-mural", "LIBERA LOS TONALES CAUTIVOS", muralInicio);
const visorDemo = crearEl("div", "visor-tonal", null, muralInicio);
crearEl("div", "demo-etq-alma", "RODEA LAS JAULAS CON TU ALMA LUMINOSA", visorDemo);
crearEl("div", "demo-jaula", null, visorDemo);
crearEl("div", "demo-alma", null, visorDemo);
const fichasBox = crearEl("div", "fichas-cortas", null, muralInicio);
const datosFichas = [
{ ico: "I", tit: "ROMPE LAS JAULAS", sub: "Gira alrededor de cada Tonal atrapado para liberarlo." },
{ ico: "II", tit: "CUIDA TU CUERPO", sub: "Tu cuerpo sigue tus pasos: alejalo de los Chaneques." },
{ ico: "III", tit: "USA TUS REMEDIOS", sub: "Teclas 1, 2 y 3 activan Ruda, Llamado y Copal." }
];
datosFichas.forEach(item => {
const f = crearEl("div", "ficha-visual", null, fichasBox);
crearEl("div", "ficha-icono", item.ico, f);
crearEl("div", "ficha-tit", item.tit, f);
crearEl("div", "ficha-sub", item.sub, f);
});
const btnIniciar = crearEl("button", "btn-magico-codice btn-pulso", "INICIAR RESCATE", muralInicio);
// 6. MODAL DE ORACULO AL FINAL DE CADA RONDA
const pantTrivia = crearEl("div", "capa-modal", null, document.body);
pantTrivia.style.display = "none";
const muralTrivia = crearEl("div", "mural-tonal", null, pantTrivia);
muralTrivia.style.maxWidth = "660px";
crearEl("span", "etiqueta-codice", "Altar de Curacion de la Sierra Sur", muralTrivia);
crearEl("h2", "titulo-mural", "OFRENDA PARA SELLAR EL TONAL", muralTrivia);
const textoPregunta = crearEl("div", "pregunta-modal", "", muralTrivia);
const opcionesBox = crearEl("div", "opciones-stack", null, muralTrivia);
const btnOpc0 = crearEl("button", "btn-magico-codice", "Opcion 1", opcionesBox);
const btnOpc1 = crearEl("button", "btn-magico-codice", "Opcion 2", opcionesBox);
// 7. MODAL DE RESULTADO
const pantResultado = crearEl("div", "capa-modal", null, document.body);
pantResultado.style.display = "none";
const muralRes = crearEl("div", "mural-tonal", null, pantResultado);
muralRes.style.maxWidth = "660px";
const resTitulo = crearEl("h2", "titulo-mural", "SINCRONIA EVALUADA", muralRes);
const resDato = crearEl("div", "dato-resultado", "", muralRes);
const btnContinuar = crearEl("button", "btn-magico-codice btn-pulso", "CONTINUAR", muralRes);
// SONIDOS
function tocarSonido(tipo) {
try {
const ac = new (window.AudioContext || window.webkitAudioContext)();
const osc = ac.createOscillator();
const gain = ac.createGain();
osc.connect(gain);
gain.connect(ac.destination);
if (tipo === 'liberar') {
osc.type = 'sine';
osc.frequency.setValueAtTime(587.33, ac.currentTime);
osc.frequency.exponentialRampToValueAtTime(1174.66, ac.currentTime + 0.18);
gain.gain.setValueAtTime(0.1, ac.currentTime);
gain.gain.exponentialRampToValueAtTime(0.001, ac.currentTime + 0.2);
osc.start(); osc.stop(ac.currentTime + 0.2);
} else if (tipo === 'poder') {
osc.type = 'triangle';
osc.frequency.setValueAtTime(320, ac.currentTime);
osc.frequency.exponentialRampToValueAtTime(760, ac.currentTime + 0.25);
gain.gain.setValueAtTime(0.12, ac.currentTime);
gain.gain.exponentialRampToValueAtTime(0.001, ac.currentTime + 0.27);
osc.start(); osc.stop(ac.currentTime + 0.27);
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
osc.frequency.linearRampToValueAtTime(65, ac.currentTime + 0.3);
gain.gain.setValueAtTime(0.12, ac.currentTime);
gain.gain.exponentialRampToValueAtTime(0.001, ac.currentTime + 0.32);
osc.start(); osc.stop(ac.currentTime + 0.32);
}
} catch (e) {}
}
// Chispas al hacer clic en botones
document.addEventListener("click", e => {
if (e.target.classList.contains("btn-magico-codice")) {
const rect = e.target.getBoundingClientRect();
for (let i = 0; i < 12; i++) {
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
chispa.style.transition = "all 0.5s ease-out";
document.body.appendChild(chispa);
const ang = (Math.PI * 2 * i) / 12;
const dist = 30 + Math.random() * 25;
requestAnimationFrame(() => {
chispa.style.transform = "translate(" + (Math.cos(ang) * dist) + "px, " + (Math.sin(ang) * dist) + "px) scale(0)";
chispa.style.opacity = "0";
});
setTimeout(() => chispa.remove(), 510);
}
}
});
// BANCO DE PREGUNTAS DE HERBOLARIA Y TRADICION
const bancoOfrendas = [
{
q: "Que resina sagrada se quema en sahumerios de barro para llamar al espiritu perdido?",
ok: "El copal blanco de la sierra",
no: "La cera parafina industrial",
dato: "Humo Purificador: El aroma del copal crea un puente sagrado que guia al tonal de regreso hacia el cuerpo."
},
{
q: "Que plantas aromaticas se utilizan en ramos para realizar las limpias de espanto?",
ok: "Ruda, pirul y albahaca fresca",
no: "Hojas secas de pino caido",
dato: "Herbolaria Ancestral: Las ramas de ruda y albahaca absorben las energias pesadas y devuelven la calma."
},
{
q: "Que hoja medicinal fuerte se emplea en la Sierra Sur para proteger al curandero y al enfermo?",
ok: "El tabaco criollo medicinal (piciete)",
no: "La hoja de eucalipto comercial",
dato: "Planta Maestra: En la medicina tradicional oaxaquena, el tabaco se considera un escudo espiritual contra el susto."
},
{
q: "Que elemento natural se deja toda la noche bajo las estrellas para curar el espanto?",
ok: "Agua serenada con flores y hierbas",
no: "Agua hervida con sal refinada",
dato: "Agua de Rocio: El agua serenada recoge la frescura nocturna y se utiliza para rociar y reconfortar al paciente."
},
{
q: "A donde acude el curandero a llamar por su nombre a la persona asustada?",
ok: "Al lugar exacto del monte o rio donde ocurrio el susto",
no: "A la plaza principal del mercado",
dato: "El Llamado del Espiritu: Se pronuncia el nombre de la persona tres veces golpeando suavemente la tierra con una vara."
}
];
let indicesPreguntas = [];
let retoActual = {};
let rondaActual = 1;
let vidas = 3;
let puntos = 0;
let juegoCorriendo = false;
let t = 0;
// Posiciones Alma y Cuerpo
let almaX = 570;
let almaY = 225;
let historialPos = [];
let retrasoFrames = 48;
// Cooldowns de poderes (en frames)
let cdRuda = 0;
let cdLlamado = 0;
let cdCopal = 0;
let llamadoTimer = 0;
let copalTimer = 0;
let ondaRuda = { x: 0, y: 0, r: 0, activa: false };
// Entidades
let jaulas = [];
let chaneques = [];
let particulas = [];
let flotantes = [];
function obtenerPregunta() {
if (indicesPreguntas.length === 0) {
for (let i = 0; i < bancoOfrendas.length; i++) indicesPreguntas.push(i);
}
const idx = Math.floor(Math.random() * indicesPreguntas.length);
return bancoOfrendas[indicesPreguntas.splice(idx, 1)[0]];
}
function actualizarHUD() {
hudRonda.textContent = rondaActual;
const libres = jaulas.filter(j => j.liberada).length;
hudTonales.textContent = libres;
hudTotalTonales.textContent = jaulas.length;
hudVidas.textContent = vidas;
hudPts.textContent = puntos;
}
function crearParticulas(x, y, color, cant = 18) {
for (let i = 0; i < cant; i++) {
particulas.push({
x, y,
vx: (Math.random() - 0.5) * 7,
vy: (Math.random() - 0.5) * 7,
r: Math.random() * 3.5 + 1.5,
vida: 1,
color
});
}
}
function agregarFlotante(x, y, texto, color = "#ffd166") {
flotantes.push({ x, y, texto, color, vida: 1 });
}
cvs.addEventListener("mousemove", e => {
if (!juegoCorriendo) return;
const rect = cvs.getBoundingClientRect();
almaX = Math.max(30, Math.min(cvs.width - 30, (e.clientX - rect.left) * (cvs.width / rect.width)));
almaY = Math.max(30, Math.min(cvs.height - 30, (e.clientY - rect.top) * (cvs.height / rect.height)));
});
cvs.addEventListener("touchmove", e => {
e.preventDefault();
if (!juegoCorriendo) return;
const rect = cvs.getBoundingClientRect();
almaX = Math.max(30, Math.min(cvs.width - 30, (e.touches[0].clientX - rect.left) * (cvs.width / rect.width)));
almaY = Math.max(30, Math.min(cvs.height - 30, (e.touches[0].clientY - rect.top) * (cvs.height / rect.height)));
}, { passive: false });
// --- PODERES DE CURACION ---
function activarRuda() {
if (!juegoCorriendo || cdRuda > 0) return;
cdRuda = 300;
tocarSonido('poder');
let idxCuerpo = Math.max(0, historialPos.length - 1 - (llamadoTimer > 0 ? 5 : retrasoFrames));
let cuerpo = historialPos[idxCuerpo] || { x: almaX, y: almaY };
ondaRuda = { x: cuerpo.x, y: cuerpo.y, r: 10, activa: true };
agregarFlotante(cuerpo.x, cuerpo.y - 30, "RAMO DE RUDA Y PIRUL", "#6ee7b7");
chaneques.forEach(ch => {
let dx = ch.x - cuerpo.x;
let dy = ch.y - cuerpo.y;
let dist = Math.hypot(dx, dy) || 1;
if (dist < 280) {
ch.x += (dx / dist) * 180;
ch.y += (dy / dist) * 180;
ch.x = Math.max(40, Math.min(cvs.width - 40, ch.x));
ch.y = Math.max(40, Math.min(cvs.height - 40, ch.y));
crearParticulas(ch.x, ch.y, "#6ee7b7", 12);
}
});
}
function activarLlamado() {
if (!juegoCorriendo || cdLlamado > 0) return;
cdLlamado = 360;
llamadoTimer = 260;
tocarSonido('poder');
agregarFlotante(almaX, almaY - 35, "LLAMADO DEL MONTE: SINCRONIA RAPIDA", "#ffd166");
}
function activarCopal() {
if (!juegoCorriendo || cdCopal > 0) return;
cdCopal = 420;
copalTimer = 240;
tocarSonido('poder');
agregarFlotante(570, 210, "SAHUMERIO DE COPAL: CHANEQUES CONGELADOS", "#6ee7b7");
}
btnRuda.onclick = activarRuda;
btnLlamado.onclick = activarLlamado;
btnCopal.onclick = activarCopal;
window.addEventListener("keydown", e => {
if (e.key === "1") activarRuda();
if (e.key === "2") activarLlamado();
if (e.key === "3") activarCopal();
});
function prepararRonda(num) {
jaulas = [];
chaneques = [];
historialPos = [];
llamadoTimer = 0;
copalTimer = 0;
const totalJaulas = 3 + num; // 4, 5, 6 jaulas
for (let i = 0; i < totalJaulas; i++) {
jaulas.push({
x: 150 + (i * (840 / (totalJaulas - 1))),
y: 120 + (i % 2) * 200 + (Math.random() - 0.5) * 40,
vx: (Math.random() - 0.5) * (1.2 + num * 0.4),
vy: (Math.random() - 0.5) * (1.2 + num * 0.4),
r: 24,
progreso: 0, // Llega a 100 al pasar/orbitar con el Alma
liberada: false
});
}
const totalChaneques = 2 + num; // 3, 4, 5 chaneques
for (let i = 0; i < totalChaneques; i++) {
chaneques.push({
x: i % 2 === 0 ? 60 : cvs.width - 60,
y: 80 + i * 90,
vel: 1.55 + num * 0.32,
r: 17,
invulnerable: 0
});
}
actualizarHUD();
}
function iniciarRitual() {
tocarSonido('ok');
pantInicio.style.display = "none";
rondaActual = 1;
vidas = 3;
puntos = 0;
cdRuda = 0;
cdLlamado = 0;
cdCopal = 0;
prepararRonda(1);
juegoCorriendo = true;
}
function abrirOraculoFinalRonda() {
juegoCorriendo = false;
tocarSonido('ok');
retoActual = obtenerPregunta();
textoPregunta.textContent = retoActual.q;
const inv = Math.random() > 0.5;
btnOpc0.textContent = inv ? retoActual.no : retoActual.ok;
btnOpc0.dataset.ok = inv ? "0" : "1";
btnOpc1.textContent = inv ? retoActual.ok : retoActual.no;
btnOpc1.dataset.ok = inv ? "1" : "0";
pantTrivia.style.display = "flex";
}
function evaluarOraculo(correcta) {
pantTrivia.style.display = "none";
if (correcta) {
tocarSonido('ok');
puntos += 50;
vidas = Math.min(3, vidas + 1);
actualizarHUD();
resTitulo.textContent = "RITUAL " + rondaActual + " CONSAGRADO (+50 PTS)";
resTitulo.style.color = "#6ee7b7";
resDato.textContent = retoActual.dato;
} else {
tocarSonido('err');
puntos += 15;
actualizarHUD();
resTitulo.textContent = "TONALES LIBERADOS (+15 PTS)";
resTitulo.style.color = "#ffd166";
resDato.textContent = "Sabiduria de la Sierra Sur: " + retoActual.dato;
}
if (rondaActual >= 3) {
resTitulo.textContent = "ESPANTO CURADO AL 100%";
resTitulo.style.color = "#ffd166";
resDato.textContent = "Felicidades, " + nombreJugador + ". Rescataste todos los Tonales de las manos de los Chaneques y reuniste " + puntos + " puntos de sabiduria.";
btnContinuar.textContent = "JUGAR DE NUEVO";
btnContinuar.onclick = () => {
pantResultado.style.display = "none";
iniciarRitual();
};
} else {
rondaActual++;
btnContinuar.textContent = "INICIAR RITUAL " + rondaActual;
btnContinuar.onclick = () => {
pantResultado.style.display = "none";
prepararRonda(rondaActual);
juegoCorriendo = true;
};
}
pantResultado.style.display = "flex";
}
btnOpc0.onclick = () => evaluarOraculo(btnOpc0.dataset.ok === "1");
btnOpc1.onclick = () => evaluarOraculo(btnOpc1.dataset.ok === "1");
// BUCLE PRINCIPAL
function loop() {
requestAnimationFrame(loop);
t++;
if (cdRuda > 0) cdRuda--;
if (cdLlamado > 0) cdLlamado--;
if (cdCopal > 0) cdCopal--;
if (llamadoTimer > 0) llamadoTimer--;
if (copalTimer > 0) copalTimer--;
btnRuda.disabled = !juegoCorriendo || cdRuda > 0;
btnLlamado.disabled = !juegoCorriendo || cdLlamado > 0;
btnCopal.disabled = !juegoCorriendo || cdCopal > 0;
if (juegoCorriendo) {
historialPos.push({ x: almaX, y: almaY });
if (historialPos.length > 90) historialPos.shift();
}
let retrasoActual = llamadoTimer > 0 ? 5 : retrasoFrames;
let idxCuerpo = Math.max(0, historialPos.length - 1 - retrasoActual);
let cuerpo = historialPos[idxCuerpo] || { x: almaX, y: almaY };
// 1. LOGICA DE JAULAS DE TONAL
if (juegoCorriendo) {
jaulas.forEach(jl => {
if (jl.liberada) return;
jl.x += jl.vx;
jl.y += jl.vy;
if (jl.x < 70 || jl.x > cvs.width - 70) jl.vx *= -1;
if (jl.y < 70 || jl.y > cvs.height - 70) jl.vy *= -1;
// Si el Alma pasa cerca o rodea la jaula, carga su liberacion rapidamente
let distAlma = Math.hypot(almaX - jl.x, almaY - jl.y);
if (distAlma < jl.r + 34) {
jl.progreso += 4.5;
if (t % 4 === 0) crearParticulas(jl.x, jl.y, "#ffd166", 3);
if (jl.progreso >= 100) {
jl.liberada = true;
let mult = copalTimer > 0 ? 2 : 1;
puntos += 25 * mult;
actualizarHUD();
tocarSonido('liberar');
crearParticulas(jl.x, jl.y, "#6ee7b7", 26);
agregarFlotante(jl.x, jl.y - 20, "¡TONAL LIBERADO! +" + (25 * mult), "#6ee7b7");
// Verificar si se liberaron todas las jaulas
if (jaulas.every(item => item.liberada)) {
setTimeout(abrirOraculoFinalRonda, 500);
}
}
} else {
jl.progreso = Math.max(0, jl.progreso - 0.35);
}
});
// 2. LOGICA DE CHANEQUES PERSIGUIENDO EL CUERPO
chaneques.forEach(ch => {
if (ch.invulnerable > 0) ch.invulnerable--;
if (copalTimer > 0) return; // Congelados por el sahumerio
let dx = cuerpo.x - ch.x;
let dy = cuerpo.y - ch.y;
let dist = Math.hypot(dx, dy) || 1;
ch.x += (dx / dist) * ch.vel;
ch.y += (dy / dist) * ch.vel;
if (ch.invulnerable <= 0 && dist < ch.r + 16) {
ch.invulnerable = 90;
vidas--;
actualizarHUD();
tocarSonido('err');
crearParticulas(cuerpo.x, cuerpo.y, "#f43f5e", 25);
agregarFlotante(cuerpo.x, cuerpo.y - 25, "¡CHANEQUE ASUSTO TU CUERPO!", "#ff6b6b");
if (vidas <= 0) {
juegoCorriendo = false;
resTitulo.textContent = "LOS CHANEQUES ROBARON TU VIGOR";
resTitulo.style.color = "#ff6b6b";
resDato.textContent = "El espanto debilito el cuerpo antes de liberar todos los Tonales. Reuniste " + puntos + " puntos de sabiduria.";
btnContinuar.textContent = "REINTENTAR RESCATE";
btnContinuar.onclick = () => {
pantResultado.style.display = "none";
iniciarRitual();
};
pantResultado.style.display = "flex";
}
}
});
}
// --- RENDERIZADO ---
ctx.clearRect(0, 0, cvs.width, cvs.height);
// Fondo claro del bosque
let bg = ctx.createRadialGradient(570, 227, 40, 570, 227, 630);
bg.addColorStop(0, "#172b1f");
bg.addColorStop(1, "#09120c");
ctx.fillStyle = bg;
ctx.fillRect(0, 0, cvs.width, cvs.height);
// Onda expansiva del Ramo de Ruda
if (ondaRuda.activa) {
ondaRuda.r += 14;
ctx.strokeStyle = "rgba(110, 231, 183, " + Math.max(0, 1 - ondaRuda.r / 280) + ")";
ctx.lineWidth = 4;
ctx.beginPath();
ctx.arc(ondaRuda.x, ondaRuda.y, ondaRuda.r, 0, Math.PI * 2);
ctx.stroke();
if (ondaRuda.r >= 280) ondaRuda.activa = false;
}
// Dibujar Jaulas de Tonal
jaulas.forEach(jl => {
if (jl.liberada) return;
ctx.save();
// Aura de progreso al rodearla
if (jl.progreso > 0) {
ctx.strokeStyle = "#6ee7b7";
ctx.lineWidth = 4;
ctx.beginPath();
ctx.arc(jl.x, jl.y, jl.r + 8, -Math.PI / 2, -Math.PI / 2 + (Math.PI * 2 * (jl.progreso / 100)));
ctx.stroke();
}
// Jaula morada
ctx.shadowBlur = 18;
ctx.shadowColor = "#c084fc";
ctx.strokeStyle = "#c084fc";
ctx.lineWidth = 2;
ctx.setLineDash([5, 4]);
ctx.beginPath();
ctx.arc(jl.x, jl.y, jl.r, 0, Math.PI * 2);
ctx.stroke();
ctx.setLineDash([]);
// Chispa de Tonal atrapada adentro
ctx.fillStyle = "#ffd166";
ctx.beginPath();
ctx.arc(jl.x + Math.sin(t * 0.2) * 4, jl.y + Math.cos(t * 0.2) * 4, 8, 0, Math.PI * 2);
ctx.fill();
ctx.fillStyle = "#e9d5ff";
ctx.font = "bold 9px 'Cinzel', serif";
ctx.textAlign = "center";
ctx.fillText("TONAL CAUTIVO", jl.x, jl.y - 32);
ctx.restore();
});
// Hilo Dorado entre Alma y Cuerpo
ctx.save();
ctx.strokeStyle = llamadoTimer > 0 ? "#6ee7b7" : "rgba(255, 209, 102, 0.5)";
ctx.lineWidth = 2.5;
ctx.setLineDash([6, 6]);
ctx.beginPath();
ctx.moveTo(almaX, almaY);
ctx.lineTo(cuerpo.x, cuerpo.y);
ctx.stroke();
ctx.setLineDash([]);
ctx.restore();
// Cuerpo Fisico
ctx.save();
ctx.shadowBlur = 18;
ctx.shadowColor = "#10b981";
ctx.fillStyle = "#065f46";
ctx.strokeStyle = "#6ee7b7";
ctx.lineWidth = 3;
ctx.beginPath();
ctx.arc(cuerpo.x, cuerpo.y, 17, 0, Math.PI * 2);
ctx.fill();
ctx.stroke();
ctx.fillStyle = "#6ee7b7";
ctx.font = "bold 10px 'Cinzel', serif";
ctx.textAlign = "center";
ctx.fillText("CUERPO", cuerpo.x, cuerpo.y + 30);
ctx.restore();
// Chaneques Traviesos
chaneques.forEach(ch => {
ctx.save();
ctx.shadowBlur = 16;
ctx.shadowColor = copalTimer > 0 ? "#93c5fd" : "#f43f5e";
ctx.fillStyle = copalTimer > 0 ? "#1e3a8a" : "#3b0764";
ctx.strokeStyle = copalTimer > 0 ? "#93c5fd" : "#f43f5e";
ctx.lineWidth = 2;
ctx.beginPath();
ctx.arc(ch.x, ch.y, ch.r, 0, Math.PI * 2);
ctx.fill();
ctx.stroke();
ctx.fillStyle = "#fde047";
ctx.fillRect(ch.x - 6, ch.y - 4, 4, 4);
ctx.fillRect(ch.x + 2, ch.y - 4, 4, 4);
ctx.fillStyle = "#fda4af";
ctx.font = "bold 9px 'Cinzel', serif";
ctx.textAlign = "center";
ctx.fillText(copalTimer > 0 ? "CONGELADO" : "CHANEQUE", ch.x, ch.y - 23);
ctx.restore();
});
// Alma Luminosa (Cursor)
ctx.save();
ctx.shadowBlur = 24;
ctx.shadowColor = "#ffd166";
ctx.fillStyle = "#fff3b0";
ctx.beginPath();
ctx.arc(almaX, almaY, 13, 0, Math.PI * 2);
ctx.fill();
ctx.strokeStyle = "#ffd166";
ctx.lineWidth = 2;
ctx.beginPath();
ctx.arc(almaX, almaY, 22 + Math.sin(t * 0.15) * 3, 0, Math.PI * 2);
ctx.stroke();
ctx.fillStyle = "#ffd166";
ctx.font = "bold 10px 'Cinzel', serif";
ctx.textAlign = "center";
ctx.fillText("ALMA", almaX, almaY - 28);
ctx.restore();
// Humo de copal activo
if (copalTimer > 0) {
ctx.fillStyle = "rgba(110, 231, 183, 0.09)";
ctx.fillRect(0, 0, cvs.width, cvs.height);
}
// Particulas y flotantes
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
// Chispas de fondo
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
btnIniciar.onclick = iniciarRitual;
btnInstrucciones.onclick = () => {
tocarSonido('liberar');
juegoCorriendo = false;
pantInicio.style.display = "flex";
};
btnMapa.textContent = "VOLVER A JUEGOS";
btnMapa.onclick = () => {
location.href = '../tarjetas_juegos/sierra_sur.php';
};
loop();
animarFondo();

</script>
</body>
</html>
