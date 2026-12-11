<?php
session_start();
$nombre = isset($_SESSION['alumno_nombre']) ? $_SESSION['alumno_nombre'] : "Explorador";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chaneque Dash - Sierra Sur</title>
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

        /* ENCABEZADO CODICE */
        .header-dash {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 1060px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 22px;
            background: linear-gradient(90deg, rgba(38, 17, 7, 0.94) 0%, rgba(22, 9, 3, 0.96) 100%);
            border: 1.5px solid #9c6631;
            border-radius: 14px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.8), inset 0 0 20px rgba(255, 209, 102, 0.08);
            flex-wrap: wrap;
            gap: 10px;
        }

        .titulo-dash {
            font-family: 'Cinzel', serif;
            color: #ffd166;
            font-size: 22px;
            font-weight: 800;
            letter-spacing: 2.5px;
            text-transform: uppercase;
            text-shadow: 0 2px 12px rgba(255, 209, 102, 0.35);
        }

        .sub-dash {
            font-size: 12px;
            color: #6ee7b7;
            font-weight: 600;
        }

        .stats-dash {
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

        /* CONTENEDOR PRINCIPAL DEL JUEGO */
        .contenedor-juego {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 1060px;
            background: linear-gradient(180deg, rgba(34, 15, 6, 0.94) 0%, rgba(16, 7, 2, 0.97) 100%);
            border: 2px solid #b87a3d;
            border-radius: 18px;
            padding: 20px;
            margin: 12px 0;
            text-align: center;
            box-shadow: 0 22px 60px rgba(0, 0, 0, 0.92), 0 0 35px rgba(255, 209, 102, 0.12);
        }

        canvas#lienzoJuego {
            background: #0c1a11;
            border: 1.5px solid #9c6631;
            border-radius: 14px;
            display: none;
            margin: 0 auto;
            width: 100%;
            max-width: 1000px;
            height: 360px;
            box-shadow: inset 0 0 30px rgba(0, 0, 0, 0.9);
            cursor: pointer;
            touch-action: none;
        }

        /* BOTONES MAGICOS CON DESTELLO Y CHISPAS */
        .btn-juego {
            position: relative;
            overflow: hidden;
            background: linear-gradient(180deg, #59290f 0%, #361707 100%);
            color: #fff3d6;
            border: 1.5px solid #d4954a;
            border-radius: 9px;
            padding: 12px 26px;
            font-size: 12.5px;
            font-weight: 800;
            letter-spacing: 2px;
            cursor: pointer;
            font-family: 'Cinzel', serif;
            text-transform: uppercase;
            transition: all 0.25s cubic-bezier(0.2, 0.8, 0.2, 1);
            box-shadow: 0 4px 0 #1a0902, 0 8px 20px rgba(0, 0, 0, 0.65), inset 0 0 12px rgba(255, 209, 102, 0.15);
        }

        .btn-juego::before {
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

        .btn-juego:hover::before {
            left: 140%;
        }

        .btn-juego:hover {
            border-color: #ffd166;
            color: #ffffff;
            background: linear-gradient(180deg, #753715 0%, #4a200a 100%);
            transform: translateY(-2px) scale(1.03);
            box-shadow: 0 7px 0 #1a0902, 0 0 25px rgba(255, 209, 102, 0.55);
        }

        .btn-pulso {
            animation: latidoDorado 2s infinite ease-in-out;
        }

        @keyframes latidoDorado {
            0%, 100% { box-shadow: 0 4px 0 #1a0902, 0 0 12px rgba(255, 209, 102, 0.25); }
            50% { box-shadow: 0 4px 0 #1a0902, 0 0 28px rgba(255, 209, 102, 0.75); border-color: #ffd166; }
        }

        /* PANTALLA INICIAL VISUAL */
        .etiqueta-codice {
            font-family: 'Cinzel', serif;
            color: #6ee7b7;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 3px;
            text-transform: uppercase;
            display: block;
            margin-bottom: 6px;
        }

        .titulo-inicio {
            font-family: 'Cinzel', serif;
            color: #ffd166;
            font-size: 28px;
            font-weight: 800;
            letter-spacing: 3px;
            margin-bottom: 16px;
        }

        .fichas-inicio {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            max-width: 780px;
            margin: 0 auto 22px auto;
        }

        @media (max-width: 650px) {
            .fichas-inicio { grid-template-columns: 1fr; }
        }

        .ficha-regla {
            background: rgba(16, 7, 2, 0.9);
            border: 1px solid #8c5828;
            border-radius: 12px;
            padding: 14px 12px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 6px;
        }

        .ficha-num {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            border: 1.5px solid #ffd166;
            color: #ffd166;
            font-family: 'Cinzel', serif;
            font-weight: 800;
            font-size: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .ficha-tit {
            font-family: 'Cinzel', serif;
            color: #ffd166;
            font-size: 12.5px;
            font-weight: 800;
        }

        .ficha-desc {
            font-size: 12px;
            color: #e8dccf;
        }

        /* MODALES DE TRIVIA Y FEEDBACK ESTILO CODICE */
        .pop-up-aprendizaje {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: radial-gradient(circle at top, #331608 0%, #140702 100%);
            border: 2px solid #ffd166;
            border-radius: 18px;
            padding: 26px 30px;
            width: 90%;
            max-width: 540px;
            color: #f3e5d8;
            box-shadow: 0 25px 75px rgba(0, 0, 0, 0.95), 0 0 35px rgba(255, 209, 102, 0.25);
            display: none;
            z-index: 100;
            text-align: center;
        }

        .pop-up-aprendizaje h4 {
            margin: 0 0 12px 0;
            color: #ffd166;
            font-family: 'Cinzel', serif;
            font-size: 20px;
            letter-spacing: 2px;
        }

        .opcion-trivia {
            background: linear-gradient(180deg, #4a220c 0%, #2b1306 100%);
            border: 1.5px solid #b87a3d;
            border-radius: 10px;
            padding: 12px 16px;
            margin: 10px 0;
            cursor: pointer;
            font-weight: 600;
            font-size: 13.5px;
            color: #fff3d6;
            transition: all 0.2s ease;
        }

        .opcion-trivia:hover {
            background: linear-gradient(180deg, #6b3212 0%, #421d09 100%);
            border-color: #ffd166;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 209, 102, 0.3);
        }

        .controles-pantalla {
            display: none;
            justify-content: center;
            margin-top: 14px;
        }

        .btn-control {
            background: linear-gradient(180deg, #59290f 0%, #361707 100%);
            color: #ffd166;
            border: 1.5px solid #ffd166;
            font-family: 'Cinzel', serif;
            font-size: 15px;
            padding: 12px 36px;
            border-radius: 10px;
            font-weight: 800;
            letter-spacing: 2px;
            cursor: pointer;
        }

        /* FOOTER */
        .footer-dash {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 1060px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 4px;
            flex-wrap: wrap;
gap: 10px;
}
</style></head><body><script>
const nombreAlumno = "";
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
const header = crearEl("div", "header-dash", null, document.body);
const titBox = crearEl("div", "", null, header);
crearEl("h1", "titulo-dash", "CHANEQUE DASH", titBox);
crearEl("p", "sub-dash", "Sierra Sur - Travesia en los Montes de Miahuatlan", titBox);
const statsBox = crearEl("div", "stats-dash", null, header);
crearEl("div", "pildora-stat", "VIAJERO: " + nombreAlumno.toUpperCase(), statsBox);
const pilAmuletos = crearEl("div", "pildora-stat", "AMULETOS: ", statsBox);
const hudAmuletos = crearEl("span", "", "0", pilAmuletos);
const pilSab = crearEl("div", "pildora-stat", "SABIDURIA: ", statsBox);
const hudSab = crearEl("span", "", "0 PTS", pilSab);
const pilTiempo = crearEl("div", "pildora-stat", "TIEMPO: ", statsBox);
const hudTiempo = crearEl("span", "", "45s", pilTiempo);
// 2. CONTENEDOR PRINCIPAL
const contJuego = crearEl("div", "contenedor-juego", null, document.body);
// Pantalla Inicio
const pantInicio = crearEl("div", "", null, contJuego);
pantInicio.id = "pantalla-inicio";
crearEl("span", "etiqueta-codice", "Sierra Madre del Sur - Oaxaca", pantInicio);
crearEl("h2", "titulo-inicio", "CARRERA EN EL BOSQUE DE LOS CHANEQUES", pantInicio);
const fichasBox = crearEl("div", "fichas-inicio", null, pantInicio);
const reglas = [
{ n: "I", t: "SALTA OBSTACULOS", d: "Presiona Espacio, Flecha Arriba o haz clic para saltar." },
{ n: "II", t: "JUNTA AMULETOS", d: "Atrapa reliquias doradas flotantes en el sendero." },
{ n: "III", t: "EVITA CHANEQUES", d: "Si chocas pierdes amuletos y una de tus 3 vidas." }
];
reglas.forEach(r => {
const f = crearEl("div", "ficha-regla", null, fichasBox);
crearEl("div", "ficha-num", r.n, f);
crearEl("div", "ficha-tit", r.t, f);
crearEl("div", "ficha-desc", r.d, f);
});
const btnStart = crearEl("button", "btn-juego btn-pulso", "INICIAR AVENTURA", pantInicio);
btnStart.onclick = comenzarAventura;
// Pantalla Gameplay
const pantGameplay = crearEl("div", "", null, contJuego);
pantGameplay.id = "pantalla-gameplay";
pantGameplay.style.display = "none";
const canvas = crearEl("canvas", "", null, pantGameplay);
canvas.id = "lienzoJuego";
canvas.width = 1000;
canvas.height = 360;
const ctx = canvas.getContext("2d");
const ctrlMovil = crearEl("div", "controles-pantalla", null, pantGameplay);
ctrlMovil.id = "controlesMovil";
const btnSaltoMovil = crearEl("button", "btn-control", "SALTAR", ctrlMovil);
btnSaltoMovil.onmousedown = activarSalto;
btnSaltoMovil.ontouchstart = e => { e.preventDefault(); activarSalto(); };
// Popup Trivia
const popupTrivia = crearEl("div", "pop-up-aprendizaje", null, contJuego);
popupTrivia.id = "popupTrivia";
const triviaTit = crearEl("h4", "", "SABIDURIA DE LA SIERRA SUR", popupTrivia);
triviaTit.id = "trivia-titulo";
const triviaTxt = crearEl("p", "", "", popupTrivia);
triviaTxt.id = "trivia-texto";
triviaTxt.style.fontSize = "15px";
triviaTxt.style.lineHeight = "1.5";
triviaTxt.style.marginBottom = "16px";
const triviaOpc = crearEl("div", "", null, popupTrivia);
triviaOpc.id = "trivia-opciones";
// Anuncio Feedback
const anuncioFeed = crearEl("div", "pop-up-aprendizaje", null, contJuego);
anuncioFeed.id = "anuncioFeedback";
anuncioFeed.style.maxWidth = "440px";
const anuncioTit = crearEl("h4", "", "", anuncioFeed);
anuncioTit.id = "anuncio-titulo";
const anuncioTxt = crearEl("p", "", "", anuncioFeed);
anuncioTxt.id = "anuncio-texto";
anuncioTxt.style.fontSize = "14px";
anuncioTxt.style.lineHeight = "1.5";
// Pantalla Final
const pantFinal = crearEl("div", "", null, contJuego);
pantFinal.id = "pantalla-final";
pantFinal.style.display = "none";
crearEl("span", "etiqueta-codice", "Travesia Concluida", pantFinal);
crearEl("h2", "titulo-inicio", "REPORTE DEL SENDERO", pantFinal);
const resumenFinal = crearEl("p", "", "", pantFinal);
resumenFinal.id = "resumen-final";
resumenFinal.style.color = "#f3e5d8";
resumenFinal.style.fontSize = "16px";
resumenFinal.style.lineHeight = "1.6";
resumenFinal.style.maxWidth = "620px";
resumenFinal.style.margin = "0 auto 24px auto";
const btnReintentar = crearEl("button", "btn-juego btn-pulso", "REINTENTAR", pantFinal);
btnReintentar.style.marginRight = "12px";
btnReintentar.onclick = reiniciarMision;
const btnPlat = crearEl("button", "btn-juego", "IR AL MAPA", pantFinal);
btnPlat.textContent = "VOLVER A JUEGOS";
btnPlat.onclick = () => { window.location.href = "../tarjetas_juegos/sierra_sur.php"; };
// 3. FOOTER
const footer = crearEl("div", "footer-dash", null, document.body);
const tipFoot = crearEl("span", "", "Presiona ESPACIO, FLECHA ARRIBA o haz clic sobre el bosque para saltar.", footer);
tipFoot.style.fontSize = "12px";
tipFoot.style.color = "#d6c3b0";
const btnSalirMapa = crearEl("button", "btn-juego", "SALIR AL MAPA", footer);
btnSalirMapa.textContent = "VOLVER A JUEGOS";
btnSalirMapa.onclick = () => { window.location.href = "../tarjetas_juegos/sierra_sur.php"; };
// SONIDOS SINTETIZADOS
function tocarSonido(tipo) {
try {
const ac = new (window.AudioContext || window.webkitAudioContext)();
const osc = ac.createOscillator();
const gain = ac.createGain();
osc.connect(gain);
gain.connect(ac.destination);
if (tipo === 'salto') {
osc.type = 'triangle';
osc.frequency.setValueAtTime(260, ac.currentTime);
osc.frequency.exponentialRampToValueAtTime(520, ac.currentTime + 0.12);
gain.gain.setValueAtTime(0.08, ac.currentTime);
gain.gain.exponentialRampToValueAtTime(0.001, ac.currentTime + 0.13);
osc.start(); osc.stop(ac.currentTime + 0.13);
} else if (tipo === 'amuleto') {
osc.type = 'sine';
osc.frequency.setValueAtTime(659.25, ac.currentTime);
osc.frequency.exponentialRampToValueAtTime(1046.5, ac.currentTime + 0.14);
gain.gain.setValueAtTime(0.09, ac.currentTime);
gain.gain.exponentialRampToValueAtTime(0.001, ac.currentTime + 0.15);
osc.start(); osc.stop(ac.currentTime + 0.15);
} else if (tipo === 'ok') {
osc.type = 'sine';
osc.frequency.setValueAtTime(523.25, ac.currentTime);
osc.frequency.setValueAtTime(659.25, ac.currentTime + 0.12);
osc.frequency.setValueAtTime(783.99, ac.currentTime + 0.24);
gain.gain.setValueAtTime(0.12, ac.currentTime);
gain.gain.exponentialRampToValueAtTime(0.001, ac.currentTime + 0.45);
osc.start(); osc.stop(ac.currentTime + 0.45);
} else {
osc.type = 'sawtooth';
osc.frequency.setValueAtTime(150, ac.currentTime);
osc.frequency.linearRampToValueAtTime(70, ac.currentTime + 0.28);
gain.gain.setValueAtTime(0.11, ac.currentTime);
gain.gain.exponentialRampToValueAtTime(0.001, ac.currentTime + 0.3);
osc.start(); osc.stop(ac.currentTime + 0.3);
}
} catch (e) {}
}
// Chispas en botones
document.addEventListener("click", e => {
if (e.target.classList.contains("btn-juego") || e.target.classList.contains("opcion-trivia")) {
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
chispa.style.zIndex = "150";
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
// LOGICA DEL JUEGO (CONSERVADA E INTEGRADA AL LIENZO AMPLIO)
let bucleJuego, puntuacion = 0, sabiduriaPuntos = 0, tiempoDeJuego = 45, temporizadorIntervalo, activo = false;
let vidas = 3;
const SUELO_Y = 275;
const jugador = { x: 85, y: SUELO_Y, ancho: 34, alto: 46, color: "#ffd166", gravedad: 0.65, fuerzaSalto: -14.5, velocidadY: 0, enElSuelo: true };
let listaObstaculos = [], listaPremios = [], particulasJuego = [];
let contadorObstaculos = 0, contadorPremios = 0;
let velocidadMundo = 5.5, preguntasMostradas = 0, tFondo = 0;
const bancoPreguntas = [
{
h: "Los Chaneques son conocidos en Miahuatlan por ser espiritus traviesos. Cual es su labor principal?",
r: [
{ t: "Cuidar los montes, rios y la naturaleza silvestre", c: true },
{ t: "Esconder juguetes en la ciudad", c: false }
]
},
{
h: "Segun las leyendas, si un Chaneque te confunde el camino en el cerro, como rompes su truco?",
r: [
{ t: "Poniendote la ropa al reves", c: true },
{ t: "Gritando nombres de frutas", c: false }
]
},
{
h: "Miahuatlan de Porfirio Diaz es una hermosa zona montanosa. A que region pertenece?",
r: [
{ t: "A la Sierra Sur", c: true },
{ t: "A los Valles Centrales", c: false }
]
}
];
function lanzarParticulasJuego(x, y, color, cant = 14) {
for (let i = 0; i < cant; i++) {
particulasJuego.push({
x, y,
vx: (Math.random() - 0.5) * 6,
vy: (Math.random() - 0.5) * 6 - 1,
r: Math.random() * 3.5 + 1.5,
vida: 1,
color
});
}
}
function comenzarAventura() {
tocarSonido('ok');
pantInicio.style.display = "none";
pantGameplay.style.display = "block";
canvas.style.display = "block";
if ('ontouchstart' in window) ctrlMovil.style.display = "flex";
resetearDatos();
reanudarMotor();
}
function resetearDatos() {
puntuacion = 0;
sabiduriaPuntos = 0;
tiempoDeJuego = 45;
preguntasMostradas = 0;
vidas = 3;
listaObstaculos = [];
listaPremios = [];
particulasJuego = [];
velocidadMundo = 5.5;
jugador.y = SUELO_Y;
jugador.velocidadY = 0;
jugador.enElSuelo = true;
actualizarHUD();
}
function actualizarHUD() {
hudAmuletos.textContent = puntuacion;
hudSab.textContent = sabiduriaPuntos + " PTS";
hudTiempo.textContent = tiempoDeJuego + "s";
}
function reanudarMotor() {
activo = true;
bucleJuego = requestAnimationFrame(actualizarFotograma);
temporizadorIntervalo = setInterval(() => {
tiempoDeJuego--;
actualizarHUD();
if (tiempoDeJuego <= 0) finalizarPartida();
}, 1000);
}
function pausarMotor() {
activo = false;
clearInterval(temporizadorIntervalo);
cancelAnimationFrame(bucleJuego);
}
function lanzarPausaEducativa() {
if (preguntasMostradas >= bancoPreguntas.length) return;
pausarMotor();
let preg = bancoPreguntas[preguntasMostradas];
triviaTxt.textContent = preg.h;
triviaOpc.innerHTML = "";
const opcionesMezcladas = [...preg.r].sort(() => Math.random() - 0.5);
opcionesMezcladas.forEach(r => {
let div = document.createElement("div");
div.classList.add("opcion-trivia");
div.textContent = r.t;
div.onclick = () => {
popupTrivia.style.display = "none";
if (r.c) {
tocarSonido('ok');
sabiduriaPuntos += 10;
actualizarHUD();
anuncioTit.textContent = "RESPUESTA CORRECTA";
anuncioTit.style.color = "#6ee7b7";
anuncioTxt.textContent = "¡Sumas +10 Puntos de Sabiduria de la Sierra Sur!";
} else {
tocarSonido('err');
anuncioTit.textContent = "LOS CHANEQUES SE RIEN";
anuncioTit.style.color = "#fb7185";
anuncioTxt.textContent = "Respuesta incorrecta, ¡pero sigues aprendiendo sobre la Sierra Sur!";
}
anuncioFeed.style.display = "block";
preguntasMostradas++;
setTimeout(() => {
anuncioFeed.style.display = "none";
reanudarMotor();
}, 2000);
};
triviaOpc.appendChild(div);
});
popupTrivia.style.display = "block";
}
function actualizarFotograma() {
if (!activo) return;
tFondo++;
ctx.clearRect(0, 0, canvas.width, canvas.height);
// 1. Fondo atmosferico de la Sierra Sur
let cielo = ctx.createLinearGradient(0, 0, 0, canvas.height);
cielo.addColorStop(0, "#0b1912");
cielo.addColorStop(0.65, "#152e20");
cielo.addColorStop(1, "#1c0e06");
ctx.fillStyle = cielo;
ctx.fillRect(0, 0, canvas.width, canvas.height);
// Luna y montanas en paralaje
ctx.save();
ctx.shadowBlur = 30;
ctx.shadowColor = "#ffd166";
ctx.fillStyle = "#fff3b0";
ctx.beginPath();
ctx.arc(860, 72, 26, 0, Math.PI * 2);
ctx.fill();
ctx.restore();
ctx.fillStyle = "#0e2116";
ctx.beginPath();
ctx.moveTo(0, 321);
for (let mx = 0; mx <= canvas.width + 120; mx += 120) {
let offset = (tFondo * 0.6) % 120;
ctx.lineTo(mx - offset, 210 + Math.sin(mx) * 35);
}
ctx.lineTo(canvas.width, 321);
ctx.closePath();
ctx.fill();
// Suelo del sendero con linea dorada
ctx.fillStyle = "#1c0d05";
ctx.fillRect(0, 321, canvas.width, 39);
ctx.fillStyle = "#e6b873";
ctx.fillRect(0, 321, canvas.width, 3);
// 2. Fisica del Jugador (Viajero)
jugador.velocidadY += jugador.gravedad;
jugador.y += jugador.velocidadY;
if (jugador.y >= SUELO_Y) {
jugador.y = SUELO_Y;
jugador.velocidadY = 0;
jugador.enElSuelo = true;
}
ctx.save();
ctx.shadowBlur = 16;
ctx.shadowColor = jugador.color;
ctx.fillStyle = jugador.color;
ctx.beginPath();
ctx.roundRect(jugador.x, jugador.y, jugador.ancho, jugador.alto, 8);
ctx.fill();
// Banda roja tradicional y ojo
ctx.fillStyle = "#991b1b";
ctx.fillRect(jugador.x - 3, jugador.y + 6, jugador.ancho + 6, 8);
ctx.fillStyle = "#160903";
ctx.fillRect(jugador.x + 21, jugador.y + 18, 5, 5);
ctx.restore();
// 3. Chaneques (Obstaculos)
if (++contadorObstaculos >= 92) {
contadorObstaculos = 0;
listaObstaculos.push({ x: canvas.width, y: 285, ancho: 30, alto: 36, color: "#7e22ce" });
if (velocidadMundo < 9) velocidadMundo += 0.18;
}
for (let i = listaObstaculos.length - 1; i >= 0; i--) {
let o = listaObstaculos[i];
o.x -= velocidadMundo;
ctx.save();
ctx.shadowBlur = 14;
ctx.shadowColor = "#c084fc";
ctx.fillStyle = o.color;
ctx.beginPath();
ctx.roundRect(o.x, o.y, o.ancho, o.alto, 8);
ctx.fill();
ctx.strokeStyle = "#e9d5ff";
ctx.lineWidth = 1.5;
ctx.stroke();
// Ojos traviesos
ctx.fillStyle = "#fde047";
ctx.fillRect(o.x + 6, o.y + 10, 5, 5);
ctx.fillRect(o.x + 16, o.y + 10, 5, 5);
ctx.restore();
if (jugador.x < o.x + o.ancho && jugador.x + jugador.ancho > o.x && jugador.y < o.y + o.alto && jugador.y + jugador.alto > o.y) {
listaObstaculos.splice(i, 1);
puntuacion = Math.max(0, puntuacion - 1);
vidas--;
actualizarHUD();
tocarSonido('err');
lanzarParticulasJuego(jugador.x + 15, jugador.y + 20, "#f43f5e", 18);
jugador.color = "#f43f5e";
setTimeout(() => jugador.color = "#ffd166", 220);
if (vidas <= 0) {
finalizarPartida();
return;
}
continue;
}
if (o.x + o.ancho < 0) listaObstaculos.splice(i, 1);
}
// 4. Amuletos Dorados
if (++contadorPremios >= 115) {
contadorPremios = 0;
listaPremios.push({ x: canvas.width, y: Math.random() * 85 + 145, ancho: 22, alto: 22, color: "#ffd166" });
}
for (let j = listaPremios.length - 1; j >= 0; j--) {
let p = listaPremios[j];
p.x -= (velocidadMundo - 0.5);
ctx.save();
ctx.shadowBlur = 18;
ctx.shadowColor = "#ffd166";
ctx.fillStyle = p.color;
ctx.beginPath();
ctx.arc(p.x + 11, p.y + 11, 11, 0, Math.PI * 2);
ctx.fill();
ctx.fillStyle = "#ffffff";
ctx.beginPath();
ctx.arc(p.x + 8, p.y + 8, 3, 0, Math.PI * 2);
ctx.fill();
ctx.restore();
if (jugador.x < p.x + p.ancho && jugador.x + jugador.ancho > p.x && jugador.y < p.y + p.alto && jugador.y + jugador.alto > p.y) {
listaPremios.splice(j, 1);
puntuacion++;
actualizarHUD();
tocarSonido('amuleto');
lanzarParticulasJuego(p.x + 11, p.y + 11, "#ffd166", 15);
if (puntuacion % 2 === 0) lanzarPausaEducativa();
continue;
}
if (p.x + p.ancho < 0) listaPremios.splice(j, 1);
}
// 5. Particulas de accion
for (let k = particulasJuego.length - 1; k >= 0; k--) {
let pt = particulasJuego[k];
pt.x += pt.vx;
pt.y += pt.vy;
pt.vida -= 0.035;
if (pt.vida <= 0) { particulasJuego.splice(k, 1); continue; }
ctx.globalAlpha = pt.vida;
ctx.fillStyle = pt.color;
ctx.beginPath();
ctx.arc(pt.x, pt.y, pt.r, 0, Math.PI * 2);
ctx.fill();
}
ctx.globalAlpha = 1;
// 6. Indicador de Vidas en el lienzo
ctx.fillStyle = "#ffd166";
ctx.font = "bold 14px 'Cinzel', serif";
ctx.textAlign = "left";
ctx.fillText("VIDAS DEL VIAJERO:", 24, 34);
for (let v = 0; v < 3; v++) {
ctx.fillStyle = v < vidas ? "#f43f5e" : "rgba(255, 255, 255, 0.15)";
ctx.beginPath();
ctx.arc(215 + v * 26, 29, 8, 0, Math.PI * 2);
ctx.fill();
}
bucleJuego = requestAnimationFrame(actualizarFotograma);
}
function activarSalto() {
if (jugador.enElSuelo && activo) {
jugador.velocidadY = jugador.fuerzaSalto;
jugador.enElSuelo = false;
tocarSonido('salto');
lanzarParticulasJuego(jugador.x + 17, jugador.y + 44, "#6ee7b7", 10);
}
}
canvas.addEventListener("mousedown", e => { e.preventDefault(); activarSalto(); });
window.addEventListener("keydown", e => {
if (e.code === "Space" || e.code === "ArrowUp") {
e.preventDefault();
activarSalto();
}
});
function finalizarPartida() {
pausarMotor();
pantGameplay.style.display = "none";
pantFinal.style.display = "block";
let t = (puntuacion * 5) + sabiduriaPuntos;
if (vidas <= 0) {
tocarSonido('err');
resumenFinal.textContent = "Te quedaste sin vidas en el bosque de Miahuatlan. Lograste acumular " + puntuacion + " amuletos y " + sabiduriaPuntos + " puntos de sabiduria. ¡Intentalo de nuevo!";
} else {
tocarSonido('ok');
resumenFinal.textContent = t >= 30
? "¡Espectacular, " + nombreAlumno + "! Juntaste " + puntuacion + " amuletos y " + sabiduriaPuntos + " puntos de Sabiduria. Eres el Guardian Supremo de la Sierra Sur."
: "¡Gran esfuerzo, " + nombreAlumno + "! Sumaste " + t + " puntos totales combinando agilidad y sabiduria. ¡Vuelve a intentarlo!";
}
}
function reiniciarMision() {
pantFinal.style.display = "none";
comenzarAventura();
}
// Chispas de fondo de la plataforma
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
animarFondo();

</script>
</body>
</html>