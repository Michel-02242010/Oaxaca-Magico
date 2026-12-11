<?php
session_start();
$nombre = isset($_SESSION['alumno_nombre']) ? $_SESSION['alumno_nombre'] : "Explorador";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>La Ropa al Reves - Sierra Sur</title>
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

        /* ENCABEZADO */
        .header-sierra {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 1120px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 20px;
            background: linear-gradient(90deg, rgba(38, 17, 7, 0.94) 0%, rgba(22, 9, 3, 0.96) 100%);
            border: 1.5px solid #9c6631;
            border-radius: 14px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.8), inset 0 0 20px rgba(255, 209, 102, 0.08);
            flex-wrap: wrap;
            gap: 12px;
        }

        .titulo-sierra {
            font-family: 'Cinzel', serif;
            color: #ffd166;
            font-size: 22px;
            font-weight: 800;
            letter-spacing: 2.5px;
            text-transform: uppercase;
            text-shadow: 0 2px 12px rgba(255, 209, 102, 0.35);
        }

        .sub-sierra {
            font-size: 12px;
            color: #6ee7b7;
            font-weight: 600;
        }

        .stats-sierra {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .pildora-stat {
            background: #120602;
            border: 1px solid #8c5828;
            border-radius: 8px;
            padding: 6px 14px;
            font-family: 'Cinzel', serif;
            font-size: 12px;
            font-weight: 700;
            color: #ffd166;
        }

        .estado-hechizado {
            border-color: #c084fc !important;
            color: #e9d5ff !important;
            box-shadow: 0 0 15px rgba(192, 132, 252, 0.35);
        }

        .estado-protegido {
            border-color: #34d399 !important;
            color: #6ee7b7 !important;
            box-shadow: 0 0 15px rgba(52, 211, 153, 0.35);
        }

        /* ARENA DEL BOSQUE DE NIEBLA */
        .marco-bosque {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 1120px;
            height: 470px;
            margin: 10px 0;
            background: #0d1610;
            border: 2px solid #b87a3d;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 22px 60px rgba(0, 0, 0, 0.92), 0 0 35px rgba(52, 211, 153, 0.14);
        }

        canvas#canvasSierra {
            width: 100%;
            height: 100%;
            display: block;
            touch-action: none;
        }

        /* BOTONES MAGICOS CON DESTELLO Y CHISPAS */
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
            box-shadow: 0 7px 0 #1a0902, 0 0 28px rgba(255, 209, 102, 0.55);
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

        /* BARRA INFERIOR */
        .footer-sierra {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 1120px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 6px;
            flex-wrap: wrap;
            gap: 12px;
        }

        .controles-grupo {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        /* MODALES VISUALES CON POCAS LETRAS */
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

        .mural-sierra {
            background: radial-gradient(circle at top, #331608 0%, #140702 100%);
            border: 2px solid #d4954a;
            border-radius: 20px;
            padding: 26px 32px;
            max-width: 780px;
            width: 100%;
            text-align: center;
            box-shadow: 0 28px 85px rgba(0, 0, 0, 0.95), 0 0 40px rgba(52, 211, 153, 0.15);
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

        /* DEMO VISUAL DE ROPA AL REVES */
        .visor-hechizo {
            width: 100%;
            height: 125px;
            background: linear-gradient(180deg, #0b1911 0%, #142b1d 100%);
            border: 1.5px solid #34d399;
            border-radius: 14px;
            margin-bottom: 18px;
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: space-around;
            padding: 0 24px;
            box-shadow: inset 0 0 25px rgba(0, 0, 0, 0.85);
        }

        .demo-estado {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 6px;
        }

        .demo-orbe {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            border: 2px solid #fff;
            animation: flotarDemo 2s infinite ease-in-out;
        }

        .demo-lbl {
            font-family: 'Cinzel', serif;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        @keyframes flotarDemo {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-6px); }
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
const header = crearEl("div", "header-sierra", null, document.body);
const titBox = crearEl("div", "", null, header);
crearEl("h1", "titulo-sierra", "LA ROPA AL REVES", titBox);
crearEl("p", "sub-sierra", "Sierra Sur - El Hechizo de los Chaneques del Bosque Nublado", titBox);
const statsBox = crearEl("div", "stats-sierra", null, header);
crearEl("div", "pildora-stat", "VIAJERO: " + nombreJugador.toUpperCase(), statsBox);
const pilSendero = crearEl("div", "pildora-stat", "SENDERO: ", statsBox);
const hudSendero = crearEl("span", "", "1", pilSendero);
pilSendero.appendChild(document.createTextNode(" / 5"));
const pilEstado = crearEl("div", "pildora-stat estado-hechizado", "HECHIZO: ", statsBox);
const hudEstado = crearEl("span", "", "INVERTIDO", pilEstado);
const pilPts = crearEl("div", "pildora-stat", "SABIDURIA: ", statsBox);
const hudPts = crearEl("span", "", "0", pilPts);
pilPts.appendChild(document.createTextNode(" PTS"));
// 2. LIENZO DEL BOSQUE
const marco = crearEl("div", "marco-bosque", null, document.body);
const cvs = crearEl("canvas", "", null, marco);
cvs.id = "canvasSierra";
cvs.width = 1120;
cvs.height = 470;
const ctx = cvs.getContext("2d");
// 3. BARRA INFERIOR
const footer = crearEl("div", "footer-sierra", null, document.body);
const tipSpan = crearEl("span", "", "Usa las flechas o WASD. Toca un Totem de Copal para invertir tu ropa y romper el hechizo.", footer);
tipSpan.style.fontSize = "12.5px";
tipSpan.style.color = "#d6c3b0";
const ctrlGrupo = crearEl("div", "controles-grupo", null, footer);
const btnAmuleto = crearEl("button", "btn-magico-codice", "INVERTIR ROPA (1 USO)", ctrlGrupo);
const btnInstrucciones = crearEl("button", "btn-magico-codice", "INSTRUCCIONES", ctrlGrupo);
const btnMapa = crearEl("button", "btn-magico-codice", "IR AL MAPA", ctrlGrupo);
// 4. MODAL DE INSTRUCCIONES (VISUAL Y CON POCAS LETRAS)
const pantInicio = crearEl("div", "capa-modal", null, document.body);
const muralInicio = crearEl("div", "mural-sierra", null, pantInicio);
crearEl("span", "etiqueta-codice", "San Jose del Pacifico - Sierra Sur", muralInicio);
crearEl("h2", "titulo-mural", "ROMPE EL RUMBO DE LOS CHANEQUES", muralInicio);
const visorDemo = crearEl("div", "visor-hechizo", null, muralInicio);
const d1 = crearEl("div", "demo-estado", null, visorDemo);
const orbe1 = crearEl("div", "demo-orbe", null, d1);
orbe1.style.background = "#a855f7";
orbe1.style.boxShadow = "0 0 18px #a855f7";
const lbl1 = crearEl("span", "demo-lbl", "HECHIZADO (AL REVES)", d1);
lbl1.style.color = "#e9d5ff";
const flecha1 = crearEl("span", "demo-lbl", ">>> TOTEM DE COPAL >>>", visorDemo);
flecha1.style.color = "#ffd166";
const d2 = crearEl("div", "demo-estado", null, visorDemo);
const orbe2 = crearEl("div", "demo-orbe", null, d2);
orbe2.style.background = "#10b981";
orbe2.style.boxShadow = "0 0 18px #10b981";
const lbl2 = crearEl("span", "demo-lbl", "ROPA AL REVES (NORMAL)", d2);
lbl2.style.color = "#6ee7b7";
const fichasBox = crearEl("div", "fichas-cortas", null, muralInicio);
const datosFichas = [
{ ico: "I", tit: "PASOS INVERTIDOS", sub: "Al iniciar, Izquierda va a la Derecha y Arriba baja." },
{ ico: "II", tit: "TOTEMS DE COPAL", sub: "Tocalos y responde bien para normalizar tus pasos." },
{ ico: "III", tit: "ALTAR DE NIEBLA", sub: "Esquiva a los chaneques y cruza el portal dorado." }
];
datosFichas.forEach(item => {
const f = crearEl("div", "ficha-visual", null, fichasBox);
crearEl("div", "ficha-icono", item.ico, f);
crearEl("div", "ficha-tit", item.tit, f);
crearEl("div", "ficha-sub", item.sub, f);
});
const btnIniciar = crearEl("button", "btn-magico-codice btn-pulso", "ENTRAR AL BOSQUE", muralInicio);
// 5. MODAL DE TRIVIA DEL TOTEM
const pantTrivia = crearEl("div", "capa-modal", null, document.body);
pantTrivia.style.display = "none";
const muralTrivia = crearEl("div", "mural-sierra", null, pantTrivia);
muralTrivia.style.maxWidth = "660px";
crearEl("span", "etiqueta-codice", "Totem Sagrado de la Sierra Madre del Sur", muralTrivia);
crearEl("h2", "titulo-mural", "CONJURO DE PROTECCION", muralTrivia);
const textoPregunta = crearEl("div", "pregunta-modal", "", muralTrivia);
const opcionesBox = crearEl("div", "opciones-stack", null, muralTrivia);
const btnOpc0 = crearEl("button", "btn-magico-codice", "Opcion 1", opcionesBox);
const btnOpc1 = crearEl("button", "btn-magico-codice", "Opcion 2", opcionesBox);
// 6. MODAL DE RESULTADO
const pantResultado = crearEl("div", "capa-modal", null, document.body);
pantResultado.style.display = "none";
const muralRes = crearEl("div", "mural-sierra", null, pantResultado);
muralRes.style.maxWidth = "660px";
const resTitulo = crearEl("h2", "titulo-mural", "SENDERO EVALUADO", muralRes);
const resDato = crearEl("div", "dato-resultado", "", muralRes);
const btnContinuar = crearEl("button", "btn-magico-codice btn-pulso", "SIGUIENTE SENDERO", muralRes);
// SONIDOS
function tocarSonido(tipo) {
try {
const ac = new (window.AudioContext || window.webkitAudioContext)();
const osc = ac.createOscillator();
const gain = ac.createGain();
osc.connect(gain);
gain.connect(ac.destination);
if (tipo === 'luz') {
osc.type = 'sine';
osc.frequency.setValueAtTime(660, ac.currentTime);
osc.frequency.exponentialRampToValueAtTime(990, ac.currentTime + 0.12);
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
// BANCO DE 12 PREGUNTAS SOBRE LA SIERRA SUR DE OAXACA
const bancoSierra = [
{ q: "Por que los viajeros de la Sierra Sur se ponen la ropa al reves en el bosque?", ops: ["Para desorientar a los chaneques y romper su hechizo del camino", "Para protegerse de las olas del mar"], dato: "Tradicion de la Sierra Sur: Se cuenta que al invertir una prenda, los espiritus del monte pierden el rastro del viajero y dejan libre el sendero." },
{ q: "Que famoso pueblo de bosque nublado en la Sierra Sur es conocido por su neblina y cabanas?", ops: ["San Jose del Pacifico", "Puerto Escondido"], dato: "Cumbre entre Nubes: Ubicado a mas de 2,500 metros de altitud, San Jose del Pacifico ofrece vistas espectaculares sobre un mar de nubes." },
{ q: "Que cordillera montanosa atraviesa toda esta region oaxaquena?", ops: ["La Sierra Madre del Sur", "La Sierra de Juarez"], dato: "Geografia Oaxaquena: La Sierra Madre del Sur separa los Valles Centrales de la region de la Costa." },
{ q: "Que distrito importante de la Sierra Sur es famoso por su mezcal artesanal y pan tradicional?", ops: ["Miahuatlan de Porfirio Diaz", "Juchitan de Zaragoza"], dato: "Corazon de la Sierra Sur: Miahuatlan ('Lugar entre espigas de maiz') es el centro comercial y cultural mas grande de la region." },
{ q: "Que prenda textil tejida en telar de cintura destaca en comunidades como Santo Tomas Jalieza y la Sierra Sur?", ops: ["Fajas y huipiles brocados con figuras geometricas", "Trajes de charro con botonadura de plata"], dato: "Arte Textil: Las artesanas tejen en telar de cintura fajas, bolsas y huipiles llenos de simbolos de flora y fauna local." },
{ q: "Que cultivo de altura es pilar economico en municipios serranos como Pluma Hidalgo?", ops: ["El cafe de altura cultivado bajo sombra", "La cana de azucar de planicie"], dato: "Cafe de Pluma: El microclima humedo de la vertiente sur produce uno de los cafes organicos mas premiados de Mexico." },
{ q: "Que significado tienen los chaneques o duendes en la tradicion oral de los bosques oaxaquenos?", ops: ["Son guardianes traviesos de los arboles, manantiales y senderos", "Son navegantes de barcos piratas"], dato: "Cosmovision del Monte: En las comunidades serranas se pide permiso al bosque antes de cortar lena o cruzar un arroyo." },
{ q: "Que instrumento de viento y madera es protagonista en las festividades de la Sierra Sur?", ops: ["La banda de viento y los sones serranos", "La marimba chiapaneca"], dato: "Musica Serrana: Los sones y chilenas de la Sierra Sur alegran las fiestas patronales y las calendas comunitarias." },
{ q: "Que resina aromatica se quema en los altares de la Sierra Sur para purificar el ambiente?", ops: ["El copal blanco", "El azufre volcanico"], dato: "Aroma Sagrado: El humo del copal acompana las ceremonias de agradecimiento a la tierra y los pedimentos de lluvia." },
{ q: "Que tipo de arboles predominan en las partes altas de la Sierra Sur?", ops: ["Pinos, encinos y madronos cubiertos de bromelias", "Palmeras cocoteras y manglares"], dato: "Bosque de Niebla: Sus bosques captan el agua de las nubes que alimenta los rios que bajan hacia la Costa." }
];
let indicesPreguntas = [];
let retoActual = {};
let senderoActual = 1;
let puntos = 0;
let amuletoActivado = false;
let juegoCorriendo = false;
let usoAmuletoDisponible = true;
let t = 0;
// Jugador
const jugador = { x: 80, y: 235, r: 15, vel: 4.5 };
let teclas = {};
// Elementos del sendero
let chaneques = [];
let luciernagas = [];
let totems = [];
let arbolesFondo = [];
let particulas = [];
let flotantes = [];
function obtenerPregunta() {
if (indicesPreguntas.length === 0) {
for (let i = 0; i < bancoSierra.length; i++) indicesPreguntas.push(i);
}
const idx = Math.floor(Math.random() * indicesPreguntas.length);
return bancoSierra[indicesPreguntas.splice(idx, 1)[0]];
}
function actualizarHUD() {
hudSendero.textContent = senderoActual;
hudPts.textContent = puntos;
if (amuletoActivado) {
hudEstado.textContent = "ROPA AL REVES (NORMAL)";
pilEstado.className = "pildora-stat estado-protegido";
} else {
hudEstado.textContent = "HECHIZADO (INVERTIDO)";
pilEstado.className = "pildora-stat estado-hechizado";
}
}
function crearParticulas(x, y, color, cant = 16) {
for (let i = 0; i < cant; i++) {
particulas.push({
x, y,
vx: (Math.random() - 0.5) * 6,
vy: (Math.random() - 0.5) * 6,
r: Math.random() * 3.5 + 1.5,
vida: 1,
color
});
}
}
function agregarFlotante(x, y, texto, color = "#ffd166") {
flotantes.push({ x, y, texto, color, vida: 1 });
}
function prepararSendero(num) {
jugador.x = 75;
jugador.y = 235;
amuletoActivado = false;
chaneques = [];
luciernagas = [];
totems = [];
arbolesFondo = [];
// Arboles decorativos arriba y abajo del sendero
for (let i = 0; i < 14; i++) {
arbolesFondo.push({ x: 60 + i * 80, y: 35 + Math.random() * 25, r: 24 + Math.random() * 10 });
arbolesFondo.push({ x: 40 + i * 82, y: 425 + Math.random() * 25, r: 24 + Math.random() * 10 });
}
// 2 Totems de Copal para romper el hechizo mediante trivia
totems.push({ x: 330, y: 145 + Math.random() * 180, usado: false });
totems.push({ x: 680, y: 145 + Math.random() * 180, usado: false });
// Luciernagas doradas (+10 pts)
for (let i = 0; i < 5 + num; i++) {
luciernagas.push({
x: 180 + Math.random() * 760,
y: 105 + Math.random() * 260,
recogida: false
});
}
// Chaneques patrullando vertical u horizontalmente
const numChaneques = 2 + num;
for (let i = 0; i < numChaneques; i++) {
let cx = 240 + i * (680 / numChaneques);
chaneques.push({
x: cx,
y: 130 + (i % 2) * 180,
vy: (1.8 + num * 0.35) * (i % 2 === 0 ? 1 : -1),
r: 17
});
}
actualizarHUD();
}
function iniciarBosque() {
tocarSonido('ok');
pantInicio.style.display = "none";
senderoActual = 1;
puntos = 0;
usoAmuletoDisponible = true;
btnAmuleto.disabled = false;
prepararSendero(1);
juegoCorriendo = true;
}
function abrirTriviaTotem(totem) {
totem.usado = true;
juegoCorriendo = false;
teclas = {};
tocarSonido('luz');
retoActual = obtenerPregunta();
textoPregunta.textContent = retoActual.q;
const inv = Math.random() > 0.5;
btnOpc0.textContent = inv ? retoActual.ops[1] : retoActual.ops[0];
btnOpc0.dataset.ok = inv ? "0" : "1";
btnOpc1.textContent = inv ? retoActual.ops[0] : retoActual.ops[1];
btnOpc1.dataset.ok = inv ? "1" : "0";
pantTrivia.style.display = "flex";
}
function evaluarTrivia(correcta) {
pantTrivia.style.display = "none";
if (correcta) {
tocarSonido('ok');
amuletoActivado = true;
puntos += 25;
actualizarHUD();
crearParticulas(jugador.x, jugador.y, "#34d399", 25);
agregarFlotante(jugador.x, jugador.y - 25, "ROPA AL REVES: CONTROLES NORMALES", "#6ee7b7");
} else {
tocarSonido('err');
amuletoActivado = false;
actualizarHUD();
crearParticulas(jugador.x, jugador.y, "#c084fc", 22);
agregarFlotante(jugador.x, jugador.y - 25, "LOS CHANEQUES SE RIEN: SIGUES AL REVES", "#e9d5ff");
}
juegoCorriendo = true;
}
btnOpc0.onclick = () => evaluarTrivia(btnOpc0.dataset.ok === "1");
btnOpc1.onclick = () => evaluarTrivia(btnOpc1.dataset.ok === "1");
// Boton de Amuleto de emergencia
btnAmuleto.onclick = () => {
if (!juegoCorriendo || !usoAmuletoDisponible || amuletoActivado) return;
usoAmuletoDisponible = false;
btnAmuleto.disabled = true;
amuletoActivado = true;
tocarSonido('ok');
actualizarHUD();
crearParticulas(jugador.x, jugador.y, "#34d399", 25);
agregarFlotante(jugador.x, jugador.y - 25, "AMULETO ACTIVADO", "#6ee7b7");
};
window.addEventListener("keydown", e => {
teclas[e.key] = true;
});
window.addEventListener("keyup", e => {
teclas[e.key] = false;
});
function completarSendero() {
juegoCorriendo = false;
teclas = {};
tocarSonido('ok');
const bono = amuletoActivado ? 30 : 60; // Bono extra si cruzaste con los controles invertidos
puntos += bono;
actualizarHUD();
const infoDato = retoActual.dato || "En la Sierra Sur de Oaxaca, los bosques de niebla resguardan leyendas ancestrales donde el respeto a la naturaleza guia al viajero.";
if (senderoActual >= 5) {
resTitulo.textContent = "MAESTRO DE LA SIERRA SUR";
resTitulo.style.color = "#ffd166";
resDato.textContent = "Has cruzado los 5 senderos encantados de los chaneques y reunido " + puntos + " puntos de sabiduria. " + infoDato;
btnContinuar.textContent = "EXPLORAR DE NUEVO";
btnContinuar.onclick = () => {
pantResultado.style.display = "none";
iniciarBosque();
};
} else {
resTitulo.textContent = "SENDERO " + senderoActual + " SUPERADO (+" + bono + " PTS)";
resTitulo.style.color = "#6ee7b7";
resDato.textContent = (amuletoActivado ? "Rompiste el hechizo con sabiduria. " : "¡Increible! Cruzaste con los controles invertidos (+60 pts). ") + infoDato;
senderoActual++;
btnContinuar.textContent = "AVANZAR AL SENDERO " + senderoActual;
btnContinuar.onclick = () => {
pantResultado.style.display = "none";
prepararSendero(senderoActual);
juegoCorriendo = true;
};
}
pantResultado.style.display = "flex";
}
// BUCLE PRINCIPAL
function loop() {
requestAnimationFrame(loop);
t++;
if (juegoCorriendo) {
let dir = amuletoActivado ? 1 : -1;
let dx = 0;
let dy = 0;
if (teclas["ArrowLeft"] || teclas["a"] || teclas["A"]) dx -= jugador.vel * dir;
if (teclas["ArrowRight"] || teclas["d"] || teclas["D"]) dx += jugador.vel * dir;
if (teclas["ArrowUp"] || teclas["w"] || teclas["W"]) dy -= jugador.vel * dir;
if (teclas["ArrowDown"] || teclas["s"] || teclas["S"]) dy += jugador.vel * dir;
jugador.x = Math.max(35, Math.min(cvs.width - 35, jugador.x + dx));
jugador.y = Math.max(85, Math.min(cvs.height - 85, jugador.y + dy));
// Movimiento de Chaneques
chaneques.forEach(ch => {
ch.y += ch.vy;
if (ch.y < 100 || ch.y > 370) ch.vy *= -1;
// Colision con Chaneque: te devuelve al inicio del sendero y reactiva el hechizo
if (Math.hypot(jugador.x - ch.x, jugador.y - ch.y) < jugador.r + ch.r - 3) {
tocarSonido('err');
crearParticulas(jugador.x, jugador.y, "#c084fc", 24);
agregarFlotante(jugador.x, jugador.y - 20, "¡ATRAPADO POR CHANEQUE!", "#e9d5ff");
jugador.x = 75;
jugador.y = 235;
amuletoActivado = false;
actualizarHUD();
}
});
// Recoger luciernagas
luciernagas.forEach(lc => {
if (!lc.recogida && Math.hypot(jugador.x - lc.x, jugador.y - lc.y) < jugador.r + 12) {
lc.recogida = true;
puntos += 10;
actualizarHUD();
tocarSonido('luz');
crearParticulas(lc.x, lc.y, "#ffd166", 14);
agregarFlotante(lc.x, lc.y - 12, "+10 LUZ", "#ffd166");
}
});
// Tocar Totem de Copal
totems.forEach(tt => {
if (!tt.usado && Math.hypot(jugador.x - tt.x, jugador.y - tt.y) < jugador.r + 22) {
abrirTriviaTotem(tt);
}
});
// Llegar al Portal Dorado derecho (X >= 1020)
if (jugador.x >= 1020) {
completarSendero();
}
}
// --- DIBUJO DEL ESCENARIO ---
ctx.clearRect(0, 0, cvs.width, cvs.height);
// 1. Suelo del bosque nublado
let fondoBosque = ctx.createLinearGradient(0, 0, cvs.width, 0);
fondoBosque.addColorStop(0, "#122117");
fondoBosque.addColorStop(0.5, "#172b1e");
fondoBosque.addColorStop(1, "#1d2e1b");
ctx.fillStyle = fondoBosque;
ctx.fillRect(0, 0, cvs.width, cvs.height);
// Franjas de bosque denso arriba y abajo
ctx.fillStyle = "#09120c";
ctx.fillRect(0, 0, cvs.width, 68);
ctx.fillRect(0, cvs.height - 68, cvs.width, 68);
arbolesFondo.forEach(arb => {
ctx.fillStyle = "#0e2416";
ctx.beginPath();
ctx.arc(arb.x, arb.y, arb.r, 0, Math.PI * 2);
ctx.fill();
});
// 2. Portal Meta Dorado a la derecha
ctx.save();
let pulsoMeta = 0.22 + Math.sin(t * 0.08) * 0.08;
ctx.fillStyle = "rgba(255, 209, 102, " + pulsoMeta + ")";
ctx.fillRect(1010, 72, 95, cvs.height - 144);
ctx.strokeStyle = "#ffd166";
ctx.lineWidth = 2;
ctx.strokeRect(1010, 72, 95, cvs.height - 144);
ctx.fillStyle = "#ffd166";
ctx.font = "bold 11px 'Cinzel', serif";
ctx.textAlign = "center";
ctx.fillText("ALTAR", 1057, 228);
ctx.fillText("SEGURO", 1057, 246);
ctx.restore();
// 3. Totems de Copal
totems.forEach(tt => {
ctx.save();
ctx.shadowBlur = tt.usado ? 0 : 18;
ctx.shadowColor = "#6ee7b7";
ctx.fillStyle = tt.usado ? "#3f2e21" : "#5c2b10";
ctx.strokeStyle = tt.usado ? "#785a46" : "#6ee7b7";
ctx.lineWidth = 2;
ctx.fillRect(tt.x - 14, tt.y - 20, 28, 40);
ctx.strokeRect(tt.x - 14, tt.y - 20, 28, 40);
if (!tt.usado) {
ctx.fillStyle = "#6ee7b7";
ctx.font = "bold 9px 'Cinzel', serif";
ctx.textAlign = "center";
ctx.fillText("COPAL", tt.x, tt.y - 26);
}
ctx.restore();
});
// 4. Luciernagas
luciernagas.forEach(lc => {
if (lc.recogida) return;
ctx.save();
ctx.shadowBlur = 14;
ctx.shadowColor = "#ffd166";
ctx.fillStyle = "#ffd166";
ctx.beginPath();
ctx.arc(lc.x, lc.y + Math.sin(t * 0.1 + lc.x) * 4, 6, 0, Math.PI * 2);
ctx.fill();
ctx.restore();
});
// 5. Chaneques Traviesos
chaneques.forEach(ch => {
ctx.save();
ctx.shadowBlur = 16;
ctx.shadowColor = "#c084fc";
ctx.fillStyle = "#3b0764";
ctx.strokeStyle = "#c084fc";
ctx.lineWidth = 2;
ctx.beginPath();
ctx.arc(ch.x, ch.y, ch.r, 0, Math.PI * 2);
ctx.fill();
ctx.stroke();
// Ojos traviesos brillantes
ctx.fillStyle = "#fde047";
ctx.fillRect(ch.x - 7, ch.y - 4, 4, 4);
ctx.fillRect(ch.x + 3, ch.y - 4, 4, 4);
ctx.fillStyle = "#e9d5ff";
ctx.font = "bold 9px 'Cinzel', serif";
ctx.textAlign = "center";
ctx.fillText("CHANEQUE", ch.x, ch.y - 23);
ctx.restore();
});
// 6. Viajero (Jugador)
ctx.save();
let colorAura = amuletoActivado ? "#10b981" : "#a855f7";
ctx.shadowBlur = 20;
ctx.shadowColor = colorAura;
ctx.fillStyle = colorAura;
ctx.beginPath();
ctx.arc(jugador.x, jugador.y, jugador.r, 0, Math.PI * 2);
ctx.fill();
ctx.strokeStyle = "#ffffff";
ctx.lineWidth = 2;
ctx.stroke();
ctx.fillStyle = "#ffffff";
ctx.font = "bold 10px 'Cinzel', serif";
ctx.textAlign = "center";
ctx.fillText(amuletoActivado ? "NORMAL" : "AL REVES", jugador.x, jugador.y - 22);
ctx.restore();
// 7. Niebla sutil cruzando el bosque
ctx.fillStyle = "rgba(167, 243, 208, 0.04)";
ctx.beginPath();
ctx.ellipse((t * 0.8) % (cvs.width + 300) - 150, 180, 180, 45, 0, 0, Math.PI * 2);
ctx.fill();
// 8. Particulas y flotantes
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
// Chispas del fondo de la plataforma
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
btnIniciar.onclick = iniciarBosque;
btnInstrucciones.onclick = () => {
tocarSonido('luz');
juegoCorriendo = false;
pantInicio.style.display = "flex";
};
btnMapa.textContent = "VOLVER A JUEGOS";
btnMapa.onclick = () => {
location.href = '../tarjetas_juegos/sierra_sur.php';
};
prepararSendero(1);
loop();
animarFondo();

</script>
</body>
</html>
