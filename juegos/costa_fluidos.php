<?php
session_start();
$nombre = isset($_SESSION['alumno_nombre']) ? $_SESSION['alumno_nombre'] : "Explorador";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>El Cerro de la Vieja - Masa de Agua Mistica</title>
    <link rel="preconnect" href="https://googleapis.com">
    <link rel="preconnect" href="https://gstatic.com" crossorigin>
    <link href="https://googleapis.com" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            background-color: #160903;
            background-image:
                radial-gradient(circle at 50% 10%, rgba(14, 165, 233, 0.16) 0%, transparent 45%),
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

        .header-costa {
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
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.8), inset 0 0 20px rgba(56, 189, 248, 0.12);
            flex-wrap: wrap;
            gap: 10px;
        }

        .titulo-costa {
            font-family: 'Cinzel', serif;
            color: #ffd166;
            font-size: 21px;
            font-weight: 800;
            letter-spacing: 2.5px;
            text-transform: uppercase;
            text-shadow: 0 2px 12px rgba(255, 209, 102, 0.35);
        }

        .sub-costa {
            font-size: 11.5px;
            color: #38bdf8;
            font-weight: 600;
        }

        .stats-costa {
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

        .pildora-agua {
            border-color: #38bdf8;
            color: #7dd3fc;
            box-shadow: 0 0 12px rgba(56, 189, 248, 0.25);
        }

        .marco-cerro {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 1140px;
            height: 460px;
            margin: 8px 0;
            background: #0d161c;
            border: 2px solid #b87a3d;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 22px 60px rgba(0, 0, 0, 0.92), 0 0 35px rgba(56, 189, 248, 0.2);
        }

        canvas#canvasCerro {
            width: 100%;
            height: 100%;
            display: block;
            cursor: crosshair;
            touch-action: none;
        }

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
            background: linear-gradient(90deg, transparent, rgba(125, 211, 252, 0.45), transparent);
            transform: skewX(-25deg);
            transition: left 0.55s ease;
        }

        .btn-magico-codice:hover:not(:disabled)::before {
            left: 140%;
        }

        .btn-magico-codice:hover:not(:disabled) {
            border-color: #38bdf8;
            color: #ffffff;
            background: linear-gradient(180deg, #753715 0%, #4a200a 100%);
            transform: translateY(-2px) scale(1.03);
            box-shadow: 0 7px 0 #1a0902, 0 0 25px rgba(56, 189, 248, 0.55);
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
            50% { box-shadow: 0 4px 0 #1a0902, 0 0 28px rgba(56, 189, 248, 0.75); border-color: #38bdf8; }
        }

        .footer-costa {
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

        .mural-costa {
            background: radial-gradient(circle at top, #331608 0%, #140702 100%);
            border: 2px solid #d4954a;
            border-radius: 20px;
            padding: 26px 32px;
            max-width: 780px;
            width: 100%;
            text-align: center;
            box-shadow: 0 28px 85px rgba(0, 0, 0, 0.95), 0 0 40px rgba(56, 189, 248, 0.2);
        }

        .etiqueta-codice {
            font-family: 'Cinzel', serif;
            color: #38bdf8;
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

        /* DEMO VISUAL DEL MANANTIAL DEL CERRO */
        .visor-cerro {
            width: 100%;
            height: 125px;
            background: linear-gradient(180deg, #0b1e2b 0%, #162e3d 70%, #2b160a 70%, #170b04 100%);
            border: 1.5px solid #38bdf8;
            border-radius: 14px;
            margin-bottom: 18px;
            position: relative;
            overflow: hidden;
            box-shadow: inset 0 0 25px rgba(0, 0, 0, 0.85);
        }

        .demo-gota-cae {
            position: absolute;
            top: 16px;
            left: 36%;
            width: 14px;
            height: 14px;
            border-radius: 50%;
            background: #38bdf8;
            box-shadow: 0 0 16px #38bdf8;
            animation: caerAguaDemo 2s infinite ease-in;
        }

        .demo-cauce {
            position: absolute;
            top: 62px;
            left: 34%;
            width: 110px;
            height: 6px;
            background: #ffd166;
            border-radius: 4px;
            transform: rotate(18deg);
            box-shadow: 0 0 12px #ffd166;
        }

        .demo-jicara {
            position: absolute;
            bottom: 12px;
            left: 55%;
            width: 55px;
            height: 18px;
            border-radius: 0 0 16px 16px;
            border: 2px solid #ffd166;
            background: rgba(56, 189, 248, 0.45);
        }

        .demo-etq-cerro {
            position: absolute;
            top: 8px;
            left: 50%;
            transform: translateX(-50%);
            font-family: 'Cinzel', serif;
            font-size: 11px;
            font-weight: 800;
            color: #7dd3fc;
            letter-spacing: 1px;
        }

        @keyframes caerAguaDemo {
            0% { top: 14px; left: 36%; opacity: 1; }
            45% { top: 52px; left: 38%; }
            85% { top: 88px; left: 57%; opacity: 1; }
            100% { top: 96px; left: 58%; opacity: 0; }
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
border-left: 4px solid #38bdf8;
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
</style></head><body><script>
const nombreJugador = "";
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
const header = crearEl("div", "header-costa", null, document.body);
const titBox = crearEl("div", "", null, header);
crearEl("h1", "titulo-costa", "EL CERRO DE LA VIEJA", titBox);
crearEl("p", "sub-costa", "La Costa - Manantiales Sagrados y Masa de Agua Mistica", titBox);
const statsBox = crearEl("div", "stats-costa", null, header);
crearEl("div", "pildora-stat", "GUARDIAN: " + nombreJugador.toUpperCase(), statsBox);
const pilEtapa = crearEl("div", "pildora-stat", "MANANTIAL: ", statsBox);
const hudEtapa = crearEl("span", "", "1", pilEtapa);
pilEtapa.appendChild(document.createTextNode(" / 4"));
const pilCaudal = crearEl("div", "pildora-stat pildora-agua", "JICARA LLENA: ", statsBox);
const hudCaudal = crearEl("span", "", "0", pilCaudal);
pilCaudal.appendChild(document.createTextNode("%"));
const pilPts = crearEl("div", "pildora-stat", "SABIDURIA: ", statsBox);
const hudPts = crearEl("span", "", "0", pilPts);
pilPts.appendChild(document.createTextNode(" PTS"));
// 2. LIENZO DEL CERRO DE LA VIEJA Y CAUCES
const marco = crearEl("div", "marco-cerro", null, document.body);
const cvs = crearEl("canvas", "", null, marco);
cvs.id = "canvasCerro";
cvs.width = 1140;
cvs.height = 460;
const ctx = cvs.getContext("2d");
// 3. PODERES DEL MANANTIAL
const barraPoderes = crearEl("div", "barra-poderes", null, document.body);
const btnLluvia = crearEl("button", "btn-magico-codice", "[1] TORRENTE DE LA ANCIANA (LLUVIA)", barraPoderes);
const btnLimpiar = crearEl("button", "btn-magico-codice", "[2] BORRAR CAUCES DE BARRO", barraPoderes);
const btnIman = crearEl("button", "btn-magico-codice", "[3] LLAMADO DEL MAR (ATRAE AGUA)", barraPoderes);
// 4. BARRA INFERIOR
const footer = crearEl("div", "footer-costa", null, document.body);
const tipSpan = crearEl("span", "", "Arrastra el cursor para dibujar cauces dorados y guiar el agua del Cerro de la Vieja hacia la Jicara Sagrada.", footer);
tipSpan.style.fontSize = "12px";
tipSpan.style.color = "#d6c3b0";
const ctrlGrupo = crearEl("div", "controles-grupo", null, footer);
const btnInstrucciones = crearEl("button", "btn-magico-codice", "INSTRUCCIONES", ctrlGrupo);
const btnMapa = crearEl("button", "btn-magico-codice", "IR AL MAPA", ctrlGrupo);
// 5. MODAL DE INSTRUCCIONES (VISUAL Y CON POCAS LETRAS)
const pantInicio = crearEl("div", "capa-modal", null, document.body);
const muralInicio = crearEl("div", "mural-costa", null, pantInicio);
crearEl("span", "etiqueta-codice", "Leyenda Costena - El Cerro de la Vieja", muralInicio);
crearEl("h2", "titulo-mural", "GUIA EL MANANTIAL DE LA ANCIANA", muralInicio);
const visorDemo = crearEl("div", "visor-cerro", null, muralInicio);
crearEl("div", "demo-etq-cerro", "DIBUJA CAUCES PARA CONDUCIR EL AGUA AL ALTAR", visorDemo);
crearEl("div", "demo-gota-cae", null, visorDemo);
crearEl("div", "demo-cauce", null, visorDemo);
crearEl("div", "demo-jicara", null, visorDemo);
const fichasBox = crearEl("div", "fichas-cortas", null, muralInicio);
const datosFichas = [
{ ico: "I", tit: "TRAZA CAUCES", sub: "Arrastra el cursor para crear puentes de barro y oro." },
{ ico: "II", tit: "ESQUIVA LA SEQUIA", sub: "Evita que las gotas toquen las rocas ardientes." },
{ ico: "III", tit: "LLENA LA JICARA", sub: "Al llegar al 100%, responde el enigma del cerro." }
];
datosFichas.forEach(item => {
const f = crearEl("div", "ficha-visual", null, fichasBox);
crearEl("div", "ficha-icono", item.ico, f);
crearEl("div", "ficha-tit", item.tit, f);
crearEl("div", "ficha-sub", item.sub, f);
});
const btnIniciar = crearEl("button", "btn-magico-codice btn-pulso", "ABRIR EL MANANTIAL", muralInicio);
// 6. MODAL DE ORACULO DEL CERRO DE LA VIEJA
const pantTrivia = crearEl("div", "capa-modal", null, document.body);
pantTrivia.style.display = "none";
const muralTrivia = crearEl("div", "mural-costa", null, pantTrivia);
muralTrivia.style.maxWidth = "660px";
crearEl("span", "etiqueta-codice", "Tradicion Oral de la Costa - INALI", muralTrivia);
crearEl("h2", "titulo-mural", "ENIGMA DEL CERRO DE LA VIEJA", muralTrivia);
const textoPregunta = crearEl("div", "pregunta-modal", "", muralTrivia);
const opcionesBox = crearEl("div", "opciones-stack", null, muralTrivia);
const btnOpc0 = crearEl("button", "btn-magico-codice", "Opcion 1", opcionesBox);
const btnOpc1 = crearEl("button", "btn-magico-codice", "Opcion 2", opcionesBox);
// 7. MODAL DE RESULTADO
const pantResultado = crearEl("div", "capa-modal", null, document.body);
pantResultado.style.display = "none";
const muralRes = crearEl("div", "mural-costa", null, pantResultado);
muralRes.style.maxWidth = "660px";
const resTitulo = crearEl("h2", "titulo-mural", "MANANTIAL CONSAGRADO", muralRes);
const resDato = crearEl("div", "dato-resultado", "", muralRes);
const btnContinuar = crearEl("button", "btn-magico-codice btn-pulso", "SIGUIENTE MANANTIAL", muralRes);
// SONIDOS
function tocarSonido(tipo) {
try {
const ac = new (window.AudioContext || window.webkitAudioContext)();
const osc = ac.createOscillator();
const gain = ac.createGain();
osc.connect(gain);
gain.connect(ac.destination);
if (tipo === 'gota') {
osc.type = 'sine';
osc.frequency.setValueAtTime(700 + Math.random() * 200, ac.currentTime);
osc.frequency.exponentialRampToValueAtTime(1100, ac.currentTime + 0.08);
gain.gain.setValueAtTime(0.05, ac.currentTime);
gain.gain.exponentialRampToValueAtTime(0.001, ac.currentTime + 0.09);
osc.start(); osc.stop(ac.currentTime + 0.09);
} else if (tipo === 'ok') {
osc.type = 'sine';
osc.frequency.setValueAtTime(523.25, ac.currentTime);
osc.frequency.setValueAtTime(659.25, ac.currentTime + 0.12);
osc.frequency.setValueAtTime(783.99, ac.currentTime + 0.24);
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
// Chispas en botones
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
chispa.style.background = "#38bdf8";
chispa.style.boxShadow = "0 0 10px #38bdf8";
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
// BANCO DE PREGUNTAS SOBRE EL CERRO DE LA VIEJA Y LA COSTA DE OAXACA
const bancoCerroVieja = [
{
q: "Que figura sagrada distinguen los pobladores de la Costa en la silueta de El Cerro de la Vieja?",
ops: ["El rostro y perfil de una anciana guardiana mirando hacia el mar", "Un barco pirata de piedra caliza"],
dato: "Guardian del Horizonte: Segun la narrativa oral de la Costa recopilada por el INALI, la anciana petrificada vigila las cosechas y las lluvias de la region."
},
{
q: "Que fenomeno natural brota de las entrañas del Cerro de la Vieja para dar vida a los pueblos costenos?",
ops: ["Manantiales y ojos de agua cristalina que nunca se secan", "Geiseres de lava hirviendo todo el ano"],
dato: "Agua Sagrada: En la cosmovision costena, los cerros son contenedores de agua y vida; la anciana comparte su caudal con quienes respetan el monte."
},
{
q: "Que actitud exige la leyenda de El Cerro de la Vieja a los viajeros y habitantes que suben a sus laderas?",
ops: ["Respeto, humildad y pedir permiso antes de tomar frutos o agua", "Encender fogatas gigantes para ahuyentar las nubes"],
dato: "Pacto con la Naturaleza: Los relatos tradicionales ensenan que la codicia o la falta de respeto provocan que los caminos del cerro se cierren con neblina."
},
{
q: "Que institucion cultural documento las narraciones orales sobre El Cerro de la Vieja en Oaxaca?",
ops: ["El Instituto Nacional de Lenguas Indigenas (INALI)", "La Real Academia de Ciencias Marinas"],
dato: "Patrimonio Oral: El INALI registro estas historias en lenguas originarias de la Costa para preservar la memoria de los abuelos."
},
{
q: "Como se relacionan los rios que nacen en los cerros de la Costa con el Oceano Pacifico?",
ops: ["Desembocan formando esteros y lagunas ricas en vida marina", "Se evaporan antes de tocar la arena"],
dato: "Ciclo del Agua: El agua dulce de los cerros costenos alimenta los manglares y lagunas donde conviven peces, aves y tortugas."
},
{
q: "Que elemento llevan los pobladores como ofrenda de gratitud a los manantiales del cerro?",
ops: ["Flores silvestres, copal y velas", "Monedas de plastico y vidrio"],
dato: "Tradicion Viva: Agradecer por el agua mantiene viva la armonia comunitaria en los pueblos de la Costa oaxaquena."
}
];
let indicesPreguntas = [];
let retoActual = {};
let etapaActual = 1;
let caudalLlenado = 0; // Llega a 100%
let puntos = 0;
let juegoCorriendo = false;
let t = 0;
// Geometria del nivel
let manantialX = 240;
let jicaraX = 880;
const jicaraY = 415;
let rocasSequia = [];
let gotas = [];
let segmentosCauce = [];
let dibujando = false;
let ultimoPunto = null;
let particulas = [];
let flotantes = [];
// Cooldowns poderes
let cdLluvia = 0;
let cdIman = 0;
let lluviaTimer = 0;
let imanTimer = 0;
function obtenerPregunta() {
if (indicesPreguntas.length === 0) {
for (let i = 0; i < bancoCerroVieja.length; i++) indicesPreguntas.push(i);
}
const idx = Math.floor(Math.random() * indicesPreguntas.length);
return bancoCerroVieja[indicesPreguntas.splice(idx, 1)[0]];
}
function actualizarHUD() {
hudEtapa.textContent = etapaActual;
hudCaudal.textContent = Math.min(100, Math.floor(caudalLlenado));
hudPts.textContent = puntos;
}
function crearParticulas(x, y, color, cant = 12) {
for (let i = 0; i < cant; i++) {
particulas.push({
x, y,
vx: (Math.random() - 0.5) * 5,
vy: -Math.random() * 4 - 1,
r: Math.random() * 3 + 1.5,
vida: 1,
color
});
}
}
function agregarFlotante(x, y, texto, color = "#7dd3fc") {
flotantes.push({ x, y, texto, color, vida: 1 });
}
// Dibujar cauces de barro y oro con el cursor
function agregarTrazo(clientX, clientY) {
if (!juegoCorriendo) return;
const rect = cvs.getBoundingClientRect();
const x = (clientX - rect.left) * (cvs.width / rect.width);
const y = (clientY - rect.top) * (cvs.height / rect.height);
if (y < 95 || y > 430) return;
if (ultimoPunto) {
const dist = Math.hypot(x - ultimoPunto.x, y - ultimoPunto.y);
if (dist >= 12 && dist <= 90) {
segmentosCauce.push({ x1: ultimoPunto.x, y1: ultimoPunto.y, x2: x, y2: y });
if (segmentosCauce.length > 95) segmentosCauce.shift();
ultimoPunto = { x, y };
}
} else {
ultimoPunto = { x, y };
}
}
cvs.addEventListener("mousedown", e => { dibujando = true; ultimoPunto = null; agregarTrazo(e.clientX, e.clientY); });
window.addEventListener("mouseup", () => { dibujando = false; ultimoPunto = null; });
cvs.addEventListener("mousemove", e => { if (dibujando) agregarTrazo(e.clientX, e.clientY); });
cvs.addEventListener("touchstart", e => { e.preventDefault(); dibujando = true; ultimoPunto = null; agregarTrazo(e.touches[0].clientX, e.touches[0].clientY); }, { passive: false });
cvs.addEventListener("touchmove", e => { e.preventDefault(); if (dibujando) agregarTrazo(e.touches[0].clientX, e.touches[0].clientY); }, { passive: false });
window.addEventListener("touchend", () => { dibujando = false; ultimoPunto = null; });
// Poderes del Manantial
function activarLluvia() {
if (!juegoCorriendo || cdLluvia > 0) return;
cdLluvia = 300;
lluviaTimer = 180;
tocarSonido('ok');
agregarFlotante(570, 150, "TORRENTE DE LA ANCIANA (+CAUDAL)", "#38bdf8");
}
function limpiarCauces() {
segmentosCauce = [];
tocarSonido('gota');
agregarFlotante(570, 230, "CAUCES LIMPIADOS", "#ffd166");
}
function activarIman() {
if (!juegoCorriendo || cdIman > 0) return;
cdIman = 320;
imanTimer = 220;
tocarSonido('ok');
agregarFlotante(jicaraX, jicaraY - 45, "LLAMADO DE LA JICARA", "#7dd3fc");
}
btnLluvia.onclick = activarLluvia;
btnLimpiar.onclick = limpiarCauces;
btnIman.onclick = activarIman;
window.addEventListener("keydown", e => {
if (e.key === "1") activarLluvia();
if (e.key === "2") limpiarCauces();
if (e.key === "3") activarIman();
});
function prepararManantial(num) {
gotas = [];
segmentosCauce = [];
rocasSequia = [];
caudalLlenado = 0;
lluviaTimer = 0;
imanTimer = 0;
// Posiciones variadas por nivel
if (num === 1) { manantialX = 240; jicaraX = 880; }
else if (num === 2) { manantialX = 880; jicaraX = 240; }
else if (num === 3) { manantialX = 200; jicaraX = 920; }
else { manantialX = 570; jicaraX = 940; }
// Rocas de sequia ardiente en el camino
const numRocas = 1 + num;
for (let i = 0; i < numRocas; i++) {
rocasSequia.push({
x: 320 + i * (500 / numRocas) + (Math.random() - 0.5) * 60,
y: 220 + (i % 2) * 85,
r: 26
});
}
actualizarHUD();
}
function iniciarJuego() {
tocarSonido('ok');
pantInicio.style.display = "none";
etapaActual = 1;
puntos = 0;
cdLluvia = 0;
cdIman = 0;
prepararManantial(1);
juegoCorriendo = true;
}
function abrirOraculoCerro() {
juegoCorriendo = false;
dibujando = false;
tocarSonido('ok');
retoActual = obtenerPregunta();
textoPregunta.textContent = retoActual.q;
const inv = Math.random() > 0.5;
btnOpc0.textContent = inv ? retoActual.ops[1] : retoActual.ops[0];
btnOpc0.dataset.ok = inv ? "0" : "1";
btnOpc1.textContent = inv ? retoActual.ops[0] : retoActual.ops[1];
btnOpc1.dataset.ok = inv ? "1" : "0";
pantTrivia.style.display = "flex";
}
function evaluarOraculo(correcta) {
pantTrivia.style.display = "none";
if (correcta) {
tocarSonido('ok');
puntos += 50;
actualizarHUD();
resTitulo.textContent = "MANANTIAL " + etapaActual + " CONSAGRADO (+50 PTS)";
resTitulo.style.color = "#38bdf8";
resDato.textContent = retoActual.dato;
} else {
tocarSonido('err');
puntos += 15;
actualizarHUD();
resTitulo.textContent = "AGUA RECOLECTADA (+15 PTS)";
resTitulo.style.color = "#ffd166";
resDato.textContent = "Leyenda del Cerro de la Vieja: " + retoActual.dato;
}
if (etapaActual >= 4) {
resTitulo.textContent = "GUARDIAN DEL CERRO DE LA VIEJA";
resTitulo.style.color = "#ffd166";
resDato.textContent = "Felicidades, " + nombreJugador + ". Has guiado las aguas sagradas de la anciana por los 4 manantiales de la Costa con " + puntos + " puntos de sabiduria.";
btnContinuar.textContent = "FLUIR DE NUEVO";
btnContinuar.onclick = () => {
pantResultado.style.display = "none";
iniciarJuego();
};
} else {
etapaActual++;
btnContinuar.textContent = "ABRIR MANANTIAL " + etapaActual;
btnContinuar.onclick = () => {
pantResultado.style.display = "none";
prepararManantial(etapaActual);
juegoCorriendo = true;
};
}
pantResultado.style.display = "flex";
}
btnOpc0.onclick = () => evaluarOraculo(btnOpc0.dataset.ok === "1");
btnOpc1.onclick = () => evaluarOraculo(btnOpc1.dataset.ok === "1");
// Fisicas de colision gota vs segmento de cauce
function colisionarSegmento(g, seg) {
let dx = seg.x2 - seg.x1;
let dy = seg.y2 - seg.y1;
let len2 = dx * dx + dy * dy;
if (len2 === 0) return;
let param = ((g.x - seg.x1) * dx + (g.y - seg.y1) * dy) / len2;
param = Math.max(0, Math.min(1, param));
let nearX = seg.x1 + param * dx;
let nearY = seg.y1 + param * dy;
let dist = Math.hypot(g.x - nearX, g.y - nearY);
if (dist < g.r + 4) {
let nx = (g.x - nearX) / (dist || 1);
let ny = (g.y - nearY) / (dist || 1);
g.x = nearX + nx * (g.r + 4.5);
g.y = nearY + ny * (g.r + 4.5);
// Deslizar suavemente a lo largo de la pendiente del cauce
let dot = g.vx * nx + g.vy * ny;
g.vx = (g.vx - 1.35 * dot * nx) * 0.92;
g.vy = (g.vy - 1.35 * dot * ny) * 0.92;
}
}
// BUCLE PRINCIPAL
function loop() {
requestAnimationFrame(loop);
t++;
if (cdLluvia > 0) cdLluvia--;
if (cdIman > 0) cdIman--;
if (lluviaTimer > 0) lluviaTimer--;
if (imanTimer > 0) imanTimer--;
btnLluvia.disabled = !juegoCorriendo || cdLluvia > 0;
btnIman.disabled = !juegoCorriendo || cdIman > 0;
if (juegoCorriendo) {
// Generar gotas desde el ojo de agua del Cerro de la Vieja
let freq = lluviaTimer > 0 ? 3 : 7;
if (t % freq === 0 && gotas.length < 75) {
gotas.push({
x: manantialX + (Math.random() - 0.5) * 14,
y: 92,
vx: (Math.random() - 0.5) * 1.2,
vy: 1.5,
r: 6
});
}
// Actualizar gotas
for (let i = gotas.length - 1; i >= 0; i--) {
let g = gotas[i];
g.vy += 0.16; // Gravedad
g.vx *= 0.99;
if (imanTimer > 0) {
g.vx += (jicaraX - g.x) * 0.004;
g.vy += (jicaraY - g.y) * 0.004;
}
g.x += g.vx;
g.y += g.vy;
// Rebote con los cauces dibujados por el jugador
for (let s = 0; s < segmentosCauce.length; s++) {
colisionarSegmento(g, segmentosCauce[s]);
}
// Verificar evaporacion en rocas de sequia
let evaporada = false;
for (let rk of rocasSequia) {
if (Math.hypot(g.x - rk.x, g.y - rk.y) < rk.r + g.r) {
crearParticulas(g.x, g.y, "#ff6b6b", 6);
gotas.splice(i, 1);
evaporada = true;
break;
}
}
if (evaporada) continue;
// Verificar llegada a la Jicara Sagrada
if (Math.abs(g.x - jicaraX) < 46 && Math.abs(g.y - jicaraY) < 20) {
caudalLlenado = Math.min(100, caudalLlenado + 2.8);
puntos += 2;
actualizarHUD();
if (t % 4 === 0) tocarSonido('gota');
crearParticulas(g.x, jicaraY - 10, "#38bdf8", 5);
gotas.splice(i, 1);
if (caudalLlenado >= 100) {
abrirOraculoCerro();
break;
}
continue;
}
if (g.y > cvs.height + 15 || g.x < -20 || g.x > cvs.width + 20) {
gotas.splice(i, 1);
}
}
}
// --- RENDERIZADO DEL ESCENARIO ---
ctx.clearRect(0, 0, cvs.width, cvs.height);
// 1. Cielo costeno al atardecer
let cielo = ctx.createLinearGradient(0, 0, 0, cvs.height);
cielo.addColorStop(0, "#0b1926");
cielo.addColorStop(0.65, "#152c3d");
cielo.addColorStop(1, "#1c0e06");
ctx.fillStyle = cielo;
ctx.fillRect(0, 0, cvs.width, cvs.height);
// Silueta mistica del Cerro de la Vieja en la parte superior
ctx.save();
ctx.fillStyle = "#162419";
ctx.strokeStyle = "#9c6631";
ctx.lineWidth = 2;
ctx.beginPath();
ctx.moveTo(manantialX - 110, 95);
ctx.quadraticCurveTo(manantialX - 40, 18, manantialX, 24);
ctx.quadraticCurveTo(manantialX + 45, 30, manantialX + 110, 95);
ctx.closePath();
ctx.fill();
ctx.stroke();
// Ojo de agua brillante en el cerro
ctx.shadowBlur = 18;
ctx.shadowColor = "#38bdf8";
ctx.fillStyle = "#7dd3fc";
ctx.beginPath();
ctx.arc(manantialX, 88, 12 + Math.sin(t * 0.15) * 2, 0, Math.PI * 2);
ctx.fill();
ctx.fillStyle = "#ffd166";
ctx.font = "bold 10px 'Cinzel', serif";
ctx.textAlign = "center";
ctx.fillText("CERRO DE LA VIEJA", manantialX, 18);
ctx.restore();
// 2. Rocas de Sequia Ardiente
rocasSequia.forEach(rk => {
ctx.save();
ctx.shadowBlur = 16;
ctx.shadowColor = "#f43f5e";
ctx.fillStyle = "#2b090d";
ctx.strokeStyle = "#f43f5e";
ctx.lineWidth = 2.5;
ctx.beginPath();
ctx.arc(rk.x, rk.y, rk.r, 0, Math.PI * 2);
ctx.fill();
ctx.stroke();
ctx.fillStyle = "#fda4af";
ctx.font = "bold 9px 'Cinzel', serif";
ctx.textAlign = "center";
ctx.fillText("SEQUIA", rk.x, rk.y + 3);
ctx.restore();
});
// 3. Cauces dibujados por el jugador
if (segmentosCauce.length > 0) {
ctx.save();
ctx.shadowBlur = 12;
ctx.shadowColor = "#ffd166";
ctx.strokeStyle = "#e6b873";
ctx.lineWidth = 7;
ctx.lineCap = "round";
segmentosCauce.forEach(seg => {
ctx.beginPath();
ctx.moveTo(seg.x1, seg.y1);
ctx.lineTo(seg.x2, seg.y2);
ctx.stroke();
});
ctx.restore();
}
// 4. Gotas de Masa de Agua Mistica
gotas.forEach(g => {
ctx.save();
ctx.shadowBlur = 12;
ctx.shadowColor = "#38bdf8";
ctx.fillStyle = "#38bdf8";
ctx.beginPath();
ctx.arc(g.x, g.y, g.r, 0, Math.PI * 2);
ctx.fill();
ctx.fillStyle = "#e0f2fe";
ctx.beginPath();
ctx.arc(g.x - 2, g.y - 2, 2, 0, Math.PI * 2);
ctx.fill();
ctx.restore();
});
// 5. Jicara Sagrada Receptora en la base
ctx.save();
ctx.shadowBlur = 18;
ctx.shadowColor = "#ffd166";
ctx.fillStyle = "#3d1c0a";
ctx.strokeStyle = "#ffd166";
ctx.lineWidth = 3;
ctx.beginPath();
ctx.arc(jicaraX, jicaraY, 46, 0, Math.PI);
ctx.closePath();
ctx.fill();
ctx.stroke();
// Nivel de agua dentro de la jicara
if (caudalLlenado > 0) {
ctx.fillStyle = "rgba(56, 189, 248, 0.75)";
ctx.beginPath();
ctx.arc(jicaraX, jicaraY, 42 * (caudalLlenado / 100), 0, Math.PI);
ctx.fill();
}
ctx.fillStyle = "#ffd166";
ctx.font = "bold 11px 'Cinzel', serif";
ctx.textAlign = "center";
ctx.fillText("JICARA DEL ALTAR (" + Math.floor(caudalLlenado) + "%)", jicaraX, jicaraY + 34);
ctx.restore();
// 6. Particulas y flotantes
for (let i = particulas.length - 1; i >= 0; i--) {
let pt = particulas[i];
pt.x += pt.vx;
pt.y += pt.vy;
pt.vida -= 0.035;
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
btnIniciar.onclick = iniciarJuego;
btnInstrucciones.onclick = () => {
tocarSonido('gota');
juegoCorriendo = false;
pantInicio.style.display = "flex";
};
btnMapa.onclick = () => {
location.href = '../plataforma.php?tab=juegos';
};
loop();
animarFondo();

</script>
</body>
</html>
