<?php
session_start();
$nombre = isset($_SESSION['alumno_nombre']) ? $_SESSION['alumno_nombre'] : "Explorador";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tesoros del Pacifico - Memoria del Codice</title>
    <link rel="preconnect" href="https://googleapis.com">
    <link rel="preconnect" href="https://gstatic.com" crossorigin>
    <link href="https://googleapis.com" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            background-color: #1c0d05;
            background-image: radial-gradient(circle at 50% 15%, #381b0b 0%, #1a0b04 65%, #110602 100%);
            color: #f3e5d8;
            font-family: 'Montserrat', sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 18px;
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

        .contenedor-principal {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 840px;
            background: #241107;
            border: 1px solid #9c6631;
            border-radius: 14px;
            padding: 24px 28px;
            box-shadow: 0 15px 45px rgba(0, 0, 0, 0.85), inset 0 0 0 1px rgba(212, 149, 74, 0.12);
            text-align: center;
        }

        .header-stats {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 14px;
            padding-bottom: 12px;
            border-bottom: 1px solid rgba(156, 102, 49, 0.35);
            font-size: 12.5px;
            flex-wrap: wrap;
            gap: 10px;
        }

        .stat-pill {
            background: #2e160a;
            border: 1px solid #8c5828;
            color: #e6b873;
            padding: 6px 14px;
            border-radius: 6px;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        .titulo-top {
            font-family: 'Cinzel', serif;
            color: #e6b873;
            font-weight: 700;
            letter-spacing: 2.5px;
            text-transform: uppercase;
            font-size: 28px;
            margin-bottom: 4px;
            text-shadow: 0 2px 12px rgba(230, 184, 115, 0.25);
        }

        .subtitulo-top {
            font-size: 13.5px;
            color: #d6c3b0;
            margin-bottom: 18px;
        }

        .canvas-wrapper {
            position: relative;
            width: 100%;
            max-width: 760px;
            height: 360px;
            margin: 0 auto 20px auto;
            border-radius: 12px;
            overflow: hidden;
            border: 1.5px solid #9c6631;
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.85);
            background: linear-gradient(180deg, #0d222d 0%, #143746 55%, #0c1f29 100%);
        }

        canvas#canvasMarea {
            width: 100%;
            height: 100%;
            display: block;
            cursor: pointer;
        }

        .pantalla-overlay {
            position: absolute;
            inset: 0;
            background: rgba(24, 11, 5, 0.96);
            backdrop-filter: blur(5px);
            z-index: 10;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 24px 30px;
            text-align: center;
        }

        .etiqueta-codice {
            font-family: 'Cinzel', serif;
            font-size: 11px;
            letter-spacing: 2.5px;
            color: #e6b873;
            text-transform: uppercase;
            margin-bottom: 8px;
            font-weight: 700;
        }

        .box-titulo {
            font-family: 'Cinzel', serif;
            color: #e6b873;
            font-size: 22px;
            font-weight: 700;
            letter-spacing: 2px;
            margin-bottom: 12px;
            text-transform: uppercase;
        }

        .box-texto {
            color: #f3e5d8;
            font-size: 14.5px;
            line-height: 1.6;
            margin-bottom: 18px;
            max-width: 600px;
        }

        .caja-dato-curioso {
            background: #2d1509;
            border: 1px solid #9c6631;
            border-left: 4px solid #e6b873;
            border-radius: 8px;
            padding: 12px 16px;
            margin-bottom: 18px;
            font-size: 13.5px;
            color: #e8dccf;
            max-width: 600px;
            text-align: left;
            line-height: 1.5;
        }

        .opciones-trivia {
            display: flex;
            flex-direction: column;
            gap: 10px;
            width: 100%;
            max-width: 520px;
        }

        .btn-codice {
            position: relative;
            overflow: hidden;
            padding: 12px 26px;
            font-family: 'Montserrat', sans-serif;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1.6px;
            text-transform: uppercase;
            background: #4a230d;
            color: #f3e5d8;
            border: 1px solid #b87a3d;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.2s ease;
            box-shadow: 0 4px 0 #1f0c03, 0 6px 15px rgba(0, 0, 0, 0.5);
        }

        .btn-codice:hover {
            background: #663113;
            border-color: #e6b873;
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 6px 0 #1f0c03, 0 0 18px rgba(230, 184, 115, 0.35);
        }

        .btn-codice:active {
            transform: translateY(3px);
            box-shadow: 0 1px 0 #1f0c03;
        }

        .btn-secundario {
            background: #241107;
            border-color: #9c6631;
            color: #e8dccf;
        }

        .footer-acciones {
            display: flex;
            justify-content: center;
            gap: 16px;
            flex-wrap: wrap;
        }
    </style>
</head>
<body>
<script>
const nombreJugador = <?php echo json_encode($nombre); ?>;

// Helper para crear elementos DOM sin usar etiquetas HTML escritas
function crearEl(tag, clase, texto, padre) {
    const el = document.createElement(tag);
    if (clase) el.className = clase;
    if (texto !== undefined && texto !== null) el.textContent = texto;
    if (padre) padre.appendChild(el);
    return el;
}

// Construccion de toda la interfaz de forma segura
const pFondo = crearEl("canvas", "", null, document.body);
pFondo.id = "particulas-fondo";

const cont = crearEl("div", "contenedor-principal", null, document.body);

// Barra de estadisticas
const headerStats = crearEl("div", "header-stats", null, cont);
crearEl("span", "stat-pill", "Explorador: " + nombreJugador, headerStats);

const pillPares = crearEl("span", "stat-pill", "Parejas: ", headerStats);
const hudPares = crearEl("span", "", "0", pillPares);
pillPares.appendChild(document.createTextNode(" / 4"));

const pillPts = crearEl("span", "stat-pill", "Sabiduria: ", headerStats);
const hudPts = crearEl("span", "", "0", pillPts);
pillPts.appendChild(document.createTextNode(" pts"));

// Titulos
crearEl("h1", "titulo-top", "TESOROS DEL PACIFICO", cont);
crearEl("p", "subtitulo-top", "Memoria del Codice - Descubre los mitos y leyendas de la Costa Oaxaquena", cont);

// Wrapper del Canvas y Overlays
const wrapper = crearEl("div", "canvas-wrapper", null, cont);

// Pantalla Inicio
const pantInicio = crearEl("div", "pantalla-overlay", null, wrapper);
crearEl("span", "etiqueta-codice", "La Costa - Oaxaca Magico", pantInicio);
crearEl("div", "box-titulo", "MEMORIA DE LOS COFRES MARINOS", pantInicio);
crearEl("div", "box-texto", "Hola " + nombreJugador + ". Empareja los 4 simbolos sagrados ocultos en las conchas del Pacifico. Al unir cada par, revelaras un enigma y un dato curioso sobre las leyendas costenas.", pantInicio);
const btnIniciar = crearEl("button", "btn-codice", "EXPLORAR EL OCEANO", pantInicio);

// Pantalla Trivia
const pantTrivia = crearEl("div", "pantalla-overlay", null, wrapper);
pantTrivia.style.display = "none";
crearEl("span", "etiqueta-codice", "Secreto Descubierto", pantTrivia);
crearEl("div", "box-titulo", "ENIGMA DE LA COSTA", pantTrivia);
const triviaTexto = crearEl("div", "box-texto", "Pregunta", pantTrivia);
const contOpciones = crearEl("div", "opciones-trivia", null, pantTrivia);
const btnOpc0 = crearEl("button", "btn-codice", "Opcion A", contOpciones);
const btnOpc1 = crearEl("button", "btn-codice", "Opcion B", contOpciones);

// Pantalla Resultado
const pantResultado = crearEl("div", "pantalla-overlay", null, wrapper);
pantResultado.style.display = "none";
const resTitulo = crearEl("div", "box-titulo", "RESULTADO", pantResultado);
const resDato = crearEl("div", "caja-dato-curioso", "", pantResultado);
const btnContinuar = crearEl("button", "btn-codice", "CONTINUAR BUSQUEDA", pantResultado);

// Canvas del juego
const cvs = crearEl("canvas", "", null, wrapper);
cvs.id = "canvasMarea";
cvs.width = 760;
cvs.height = 360;
const ctx = cvs.getContext("2d");

// Footer acciones
const footer = crearEl("div", "footer-acciones", null, cont);
const btnReiniciar = crearEl("button", "btn-codice btn-secundario", "MEZCLAR COFRES", footer);
const btnMapa = crearEl("button", "btn-codice btn-secundario", "IR AL MAPA", footer);

// --- SONIDOS SINTETIZADOS ---
function tocarSonido(tipo) {
    try {
        const audioCtx = new (window.AudioContext || window.webkitAudioContext)();
const osc = audioCtx.createOscillator();
const gain = audioCtx.createGain();
osc.connect(gain);
gain.connect(audioCtx.destination);
if (tipo === 'flip') {
osc.type = 'sine';
osc.frequency.setValueAtTime(380, audioCtx.currentTime);
osc.frequency.exponentialRampToValueAtTime(560, audioCtx.currentTime + 0.08);
gain.gain.setValueAtTime(0.08, audioCtx.currentTime);
gain.gain.exponentialRampToValueAtTime(0.001, audioCtx.currentTime + 0.09);
osc.start(); osc.stop(audioCtx.currentTime + 0.09);
} else if (tipo === 'ok') {
osc.type = 'sine';
osc.frequency.setValueAtTime(523.25, audioCtx.currentTime);
osc.frequency.setValueAtTime(659.25, audioCtx.currentTime + 0.12);
osc.frequency.setValueAtTime(783.99, audioCtx.currentTime + 0.24);
gain.gain.setValueAtTime(0.14, audioCtx.currentTime);
gain.gain.exponentialRampToValueAtTime(0.001, audioCtx.currentTime + 0.48);
osc.start(); osc.stop(audioCtx.currentTime + 0.48);
} else {
osc.type = 'sawtooth';
osc.frequency.setValueAtTime(165, audioCtx.currentTime);
osc.frequency.linearRampToValueAtTime(100, audioCtx.currentTime + 0.3);
gain.gain.setValueAtTime(0.11, audioCtx.currentTime);
gain.gain.exponentialRampToValueAtTime(0.001, audioCtx.currentTime + 0.32);
osc.start(); osc.stop(audioCtx.currentTime + 0.32);
}
} catch (e) {}
}
// --- BANCO DE MITOS, LEYENDAS Y DATOS CURIOSOS ---
const bancoPreguntas = [
{
q: "Segun las leyendas de la Costa Chica, que criaturas miticas protegen los tesoros de las lagunas y playas?",
ops: ["Las Sirenas y guardianes del mar", "Los dragones de hielo"],
correcta: 0,
dato: "Dato Curioso: En pueblos costeros y afromexicanos de Oaxaca se cuentan historias de sirenas que habitan en lagunas y desembocaduras de rios, cuidando los peces y castigando a quienes contaminan el agua."
},
{
q: "En que famosa playa de Puerto Escondido se forman olas gigantes llamadas el Pipeline Mexicano?",
ops: ["Playa Zicatela", "Playa La Entrega"],
correcta: 0,
dato: "Dato Curioso: Zicatela significa 'lugar de espinas grandes' en nahuatl. Sus olas pueden superar los 6 metros de altura y atraen a surfistas de todo el mundo."
},
{
q: "Que especie marina sagrada llega por miles a desovar en las playas de Mazunte y La Escobilla?",
ops: ["La Tortuga Golfina", "La Ballena Azul"],
correcta: 0,
dato: "Dato Curioso: El fenomeno de 'arribada' en La Escobilla reune a decenas de miles de tortugas golfinas al mismo tiempo bajo la luz de la luna para enterrar sus huevos en la arena."
},
{
q: "Como obtienen los artesanos mixtecos de Pinotepa el tinte purpura ancestral para sus textiles?",
ops: ["Ordenando suavemente al caracol Purpura Pansa sin danarlo", "Hirviendo piedras volcanicas"],
correcta: 0,
dato: "Dato Curioso: El caracol Purpura Pansa suelta un liquido lechoso que al contacto con el sol y el aire cambia de amarillo a verde y finalmente a un purpura intenso. Luego es devuelto vivo al mar."
},
{
q: "Que fenomeno magico ilumina de azul neon el agua por las noches en las Lagunas de Chacahua?",
ops: ["La bioluminiscencia de microorganismos", "Reflejos de luciernagas submarinas"],
correcta: 0,
dato: "Dato Curioso: Chacahua significa 'region donde abundan los camarones'. De noche, millones de dinoflagelados brillan cuando nadas o remas en sus aguas tranquilas."
}
];
let indicesDisponibles = [];
let preguntaActual = {};
let puntos = 0;
let paresEncontrados = 0;
let tiempoFlote = 0;
let juegoActivo = false;
let burbujas = Array.from({length: 26}, () => ({
x: Math.random() * 760,
y: Math.random() * 360,
r: Math.random() * 3.5 + 1.2,
v: Math.random() * 0.9 + 0.35
}));
let particulasAcierto = [];
const tiposCartas = [
{ par: "SIRENA", nombre: "SIRENA MITICA", color: "#5ce1e6" },
{ par: "TORTUGA", nombre: "TORTUGA GOLFINA", color: "#6ee7b7" },
{ par: "OLA", nombre: "OLA ZICATELA", color: "#38bdf8" },
{ par: "CARACOL", nombre: "CARACOL PURPURA", color: "#e879f9" }
];
let cartas = [];
let seleccionadas = [];
function prepararCartas() {
let mazo = [];
tiposCartas.forEach(tipo => {
mazo.push({ par: tipo.par, nombre: tipo.nombre, color: tipo.color, descubierta: false, escalaFlip: 1 });
mazo.push({ par: tipo.par, nombre: tipo.nombre, color: tipo.color, descubierta: false, escalaFlip: 1 });
});
for (let i = mazo.length - 1; i > 0; i--) {
const j = Math.floor(Math.random() * (i + 1));
const temp = mazo[i];
mazo[i] = mazo[j];
mazo[j] = temp;
}
const cols = 4;
const anchoCarta = 135;
const altoCarta = 125;
const espacioX = 32;
const espacioY = 32;
const inicioX = (cvs.width - (cols * anchoCarta + (cols - 1) * espacioX)) / 2;
const inicioY = 42;
cartas = mazo.map((c, index) => {
const col = index % cols;
const fila = Math.floor(index / cols);
return {
par: c.par,
nombre: c.nombre,
color: c.color,
descubierta: false,
escalaFlip: 1,
id: index,
x: inicioX + col * (anchoCarta + espacioX),
y: inicioY + fila * (altoCarta + espacioY),
w: anchoCarta,
h: altoCarta
};
});
seleccionadas = [];
paresEncontrados = 0;
hudPares.textContent = "0";
}
function lanzarParticulas(x, y, color) {
for (let i = 0; i < 18; i++) {
particulasAcierto.push({
x: x,
y: y,
vx: (Math.random() - 0.5) * 5,
vy: (Math.random() - 0.5) * 5,
r: Math.random() * 3.5 + 1.5,
vida: 1,
color: color
});
}
}
function obtenerPreguntaSinRepetir() {
if (indicesDisponibles.length === 0) {
indicesDisponibles = bancoPreguntas.map((_, i) => i);
}
const pos = Math.floor(Math.random() * indicesDisponibles.length);
const idx = indicesDisponibles.splice(pos, 1)[0];
return bancoPreguntas[idx];
}
cvs.onclick = (e) => {
if (!juegoActivo || seleccionadas.length >= 2) return;
const rect = cvs.getBoundingClientRect();
const scaleX = cvs.width / rect.width;
const scaleY = cvs.height / rect.height;
const mx = (e.clientX - rect.left) * scaleX;
const my = (e.clientY - rect.top) * scaleY;
cartas.forEach(c => {
let dy = Math.sin(tiempoFlote + c.id * 0.9) * 5;
if (mx > c.x && mx < c.x + c.w && my > c.y + dy && my < c.y + c.h + dy) {
if (!c.descubierta && !seleccionadas.includes(c)) {
tocarSonido('flip');
c.descubierta = true;
c.escalaFlip = 0.2;
seleccionadas.push(c);
lanzarParticulas(c.x + c.w / 2, c.y + c.h / 2 + dy, "#e6b873");
if (seleccionadas.length === 2) {
comprobarMarea();
}
}
}
});
};
function iniciarMarea() {
tocarSonido('ok');
pantInicio.style.display = "none";
prepararCartas();
juegoActivo = true;
}
function comprobarMarea() {
let c1 = seleccionadas[0];
let c2 = seleccionadas[1];
if (c1.par === c2.par) {
juegoActivo = false;
tocarSonido('ok');
lanzarParticulas(c1.x + c1.w / 2, c1.y + c1.h / 2, c1.color);
lanzarParticulas(c2.x + c2.w / 2, c2.y + c2.h / 2, c2.color);
preguntaActual = obtenerPreguntaSinRepetir();
triviaTexto.textContent = preguntaActual.q;
btnOpc0.textContent = preguntaActual.ops[0];
btnOpc1.textContent = preguntaActual.ops[1];
setTimeout(() => {
pantTrivia.style.display = "flex";
}, 650);
} else {
setTimeout(() => {
tocarSonido('err');
c1.descubierta = false;
c2.descubierta = false;
c1.escalaFlip = 0.2;
c2.escalaFlip = 0.2;
seleccionadas = [];
}, 900);
}
}
function evaluarTrivia(opcion) {
pantTrivia.style.display = "none";
if (opcion === preguntaActual.correcta) {
tocarSonido('ok');
puntos += 25;
paresEncontrados++;
hudPts.textContent = puntos;
hudPares.textContent = paresEncontrados;
resTitulo.textContent = "TESORO REVELADO (+25 PTS)";
resTitulo.style.color = "#6ee7b7";
resDato.textContent = preguntaActual.dato;
} else {
tocarSonido('err');
resTitulo.textContent = "LA MAREA SE LLEVA EL COFRE";
resTitulo.style.color = "#ff8fa3";
resDato.textContent = "Aprende y vuelve a intentarlo: " + preguntaActual.dato;
seleccionadas[0].descubierta = false;
seleccionadas[1].descubierta = false;
}
seleccionadas = [];
pantResultado.style.display = "flex";
}
function cerrarResultado() {
tocarSonido('flip');
pantResultado.style.display = "none";
if (cartas.every(c => c.descubierta)) {
resTitulo.textContent = "GUARDIAN DEL PACIFICO";
resTitulo.style.color = "#e6b873";
resDato.textContent = "Mision Completada: Has descubierto todos los tesoros miticos de la Costa de Oaxaca y acumulado " + puntos + " puntos de sabiduria ancestral.";
btnContinuar.textContent = "JUGAR DE NUEVO";
btnContinuar.onclick = () => {
btnContinuar.textContent = "CONTINUAR BUSQUEDA";
btnContinuar.onclick = cerrarResultado;
pantResultado.style.display = "none";
prepararCartas();
juegoActivo = true;
};
pantResultado.style.display = "flex";
} else {
juegoActivo = true;
}
}
function dibujarIconoCarta(tipo, cx, cy, color) {
ctx.save();
ctx.strokeStyle = color;
ctx.fillStyle = color;
ctx.lineWidth = 2.5;
if (tipo === "SIRENA") {
ctx.beginPath();
ctx.moveTo(cx, cy - 18);
ctx.quadraticCurveTo(cx + 12, cy, cx, cy + 12);
ctx.lineTo(cx - 14, cy + 22);
ctx.lineTo(cx, cy + 15);
ctx.lineTo(cx + 14, cy + 22);
ctx.lineTo(cx, cy + 12);
ctx.quadraticCurveTo(cx - 12, cy, cx, cy - 18);
ctx.fill();
} else if (tipo === "TORTUGA") {
ctx.beginPath();
ctx.ellipse(cx, cy, 16, 12, 0, 0, Math.PI * 2);
ctx.fill();
ctx.beginPath();
ctx.arc(cx + 20, cy, 5, 0, Math.PI * 2);
ctx.fill();
ctx.beginPath();
ctx.ellipse(cx + 4, cy - 15, 4, 8, -0.4, 0, Math.PI * 2);
ctx.ellipse(cx + 4, cy + 15, 4, 8, 0.4, 0, Math.PI * 2);
ctx.fill();
} else if (tipo === "OLA") {
for (let i = -1; i <= 1; i++) {
ctx.beginPath();
ctx.moveTo(cx - 20, cy + i * 9);
ctx.quadraticCurveTo(cx - 8, cy - 8 + i * 9, cx, cy + i * 9);
ctx.quadraticCurveTo(cx + 8, cy + 8 + i * 9, cx + 20, cy + i * 9);
ctx.stroke();
}
} else if (tipo === "CARACOL") {
ctx.beginPath();
for (let a = 0; a < Math.PI * 4.5; a += 0.2) {
let rad = a * 1.6;
let px = cx + Math.cos(a) * rad;
let py = cy + Math.sin(a) * rad;
if (a === 0) ctx.moveTo(px, py);
else ctx.lineTo(px, py);
}
ctx.stroke();
}
ctx.restore();
}
function animarMarea() {
ctx.clearRect(0, 0, cvs.width, cvs.height);
tiempoFlote += 0.04;
ctx.save();
for (let i = 0; i < 4; i++) {
let gradRayo = ctx.createLinearGradient(120 + i * 170, 0, 180 + i * 170, cvs.height);
gradRayo.addColorStop(0, "rgba(92, 225, 230, 0.08)");
gradRayo.addColorStop(1, "rgba(92, 225, 230, 0)");
ctx.fillStyle = gradRayo;
ctx.beginPath();
ctx.moveTo(100 + i * 170, 0);
ctx.lineTo(160 + i * 170, 0);
ctx.lineTo(240 + i * 170, cvs.height);
ctx.lineTo(140 + i * 170, cvs.height);
ctx.fill();
}
ctx.restore();
ctx.fillStyle = "rgba(13, 34, 45, 0.45)";
ctx.beginPath();
ctx.moveTo(0, cvs.height);
for (let x = 0; x <= cvs.width; x += 25) {
let y = 315 + Math.sin(x * 0.02 + tiempoFlote) * 8;
ctx.lineTo(x, y);
}
ctx.lineTo(cvs.width, cvs.height);
ctx.fill();
burbujas.forEach(b => {
b.y -= b.v;
b.x += Math.sin(tiempoFlote + b.y * 0.05) * 0.3;
if (b.y < 0) {
b.y = cvs.height;
b.x = Math.random() * cvs.width;
}
ctx.beginPath();
ctx.arc(b.x, b.y, b.r, 0, Math.PI * 2);
ctx.strokeStyle = "rgba(144, 224, 239, 0.3)";
ctx.stroke();
});
cartas.forEach(c => {
c.escalaFlip += (1 - c.escalaFlip) * 0.15;
let dephY = Math.sin(tiempoFlote + c.id * 0.9) * 5;
let cx = c.x + c.w / 2;
let cy = c.y + c.h / 2 + dephY;
ctx.save();
ctx.translate(cx, cy);
ctx.scale(c.escalaFlip, 1);
ctx.fillStyle = "rgba(0, 0, 0, 0.45)";
ctx.fillRect(-c.w / 2 + 4, -c.h / 2 + 6, c.w, c.h);
ctx.lineWidth = 2;
ctx.strokeStyle = c.descubierta ? c.color : "#b87a3d";
ctx.fillStyle = c.descubierta ? "#1c0d05" : "#2e160a";
ctx.fillRect(-c.w / 2, -c.h / 2, c.w, c.h);
ctx.strokeRect(-c.w / 2, -c.h / 2, c.w, c.h);
ctx.lineWidth = 1;
ctx.strokeStyle = "rgba(230, 184, 115, 0.25)";
ctx.strokeRect(-c.w / 2 + 6, -c.h / 2 + 6, c.w - 12, c.h - 12);
if (c.descubierta) {
dibujarIconoCarta(c.par, 0, -10, c.color);
ctx.fillStyle = "#f3e5d8";
ctx.font = "bold 10.5px 'Montserrat', sans-serif";
ctx.textAlign = "center";
ctx.fillText(c.nombre, 0, 38);
} else {
ctx.fillStyle = "#e6b873";
ctx.beginPath();
ctx.arc(0, 2, 18, Math.PI, 0, false);
ctx.lineTo(0, 18);
ctx.closePath();
ctx.fill();
ctx.strokeStyle = "#2e160a";
ctx.lineWidth = 1.5;
ctx.beginPath();
ctx.moveTo(0, 18); ctx.lineTo(-9, -12);
ctx.moveTo(0, 18); ctx.lineTo(0, -16);
ctx.moveTo(0, 18); ctx.lineTo(9, -12);
ctx.stroke();
ctx.fillStyle = "#e6b873";
ctx.font = "bold 10px 'Cinzel', serif";
ctx.textAlign = "center";
ctx.fillText("COFRE", 0, 38);
}
ctx.restore();
});
for (let i = particulasAcierto.length - 1; i >= 0; i--) {
let p = particulasAcierto[i];
p.x += p.vx;
p.y += p.vy;
p.vida -= 0.03;
if (p.vida <= 0) {
particulasAcierto.splice(i, 1);
continue;
}
ctx.globalAlpha = p.vida;
ctx.fillStyle = p.color;
ctx.beginPath();
ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
ctx.fill();
}
ctx.globalAlpha = 1;
requestAnimationFrame(animarMarea);
}
// Chispas doradas de fondo
const pCtx = pFondo.getContext("2d");
function ajustarFondo() {
pFondo.width = window.innerWidth;
pFondo.height = window.innerHeight;
}
window.addEventListener("resize", ajustarFondo);
ajustarFondo();
let chispasFondo = Array.from({length: 50}, (_, i) => ({
x: i < 28 ? Math.random() * (pFondo.width * 0.25) : Math.random() * pFondo.width,
y: i < 28 ? pFondo.height - Math.random() * (pFondo.height * 0.35) : Math.random() * pFondo.height,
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
c.x = i < 28 ? Math.random() * (pFondo.width * 0.25) : Math.random() * pFondo.width;
}
pCtx.beginPath();
pCtx.arc(c.x, c.y, c.r, 0, Math.PI * 2);
pCtx.fillStyle = "rgba(242, 166, 65, " + c.alpha + ")";
pCtx.fill();
});
requestAnimationFrame(animarFondo);
}
// Eventos de botones
btnIniciar.onclick = iniciarMarea;
btnOpc0.onclick = () => evaluarTrivia(0);
btnOpc1.onclick = () => evaluarTrivia(1);
btnContinuar.onclick = cerrarResultado;
btnReiniciar.onclick = () => {
tocarSonido('flip');
prepararCartas();
};
btnMapa.onclick = () => {
location.href = '../plataforma.php?tab=juegos';
};
prepararCartas();
animarMarea();
animarFondo();



</script>
</body>
</html>
