<?php
session_start();
$nombre = isset($_SESSION['alumno_nombre']) ? $_SESSION['alumno_nombre'] : "Explorador";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Velada de Alianzas - Desafío de La Cañada</title>
    <link rel="preconnect" href="https://googleapis.com">
    <link rel="preconnect" href="https://gstatic.com" crossorigin>
    <link href="https://googleapis.com" rel="stylesheet">
    <style>
        * { box-sizing: border-box; user-select: none; }
        body {
            background: radial-gradient(circle at center, #2c1608 0%, #110702 100%);
            color: #f3e5d0;
            font-family: 'Montserrat', sans-serif;
            margin: 0; padding: 15px;
            min-height: 100vh;
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            overflow: hidden;
        }
        #bg-brasas {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            pointer-events: none; z-index: 0;
        }
        @keyframes auraDorada {
            0%, 100% { box-shadow: 0 20px 55px rgba(0,0,0,0.9), 0 0 20px rgba(216, 155, 72, 0.15), inset 0 0 30px rgba(184, 125, 59, 0.15); }
            50% { box-shadow: 0 20px 60px rgba(0,0,0,0.95), 0 0 35px rgba(240, 178, 93, 0.35), inset 0 0 40px rgba(216, 155, 72, 0.25); }
        }
        @keyframes entradaModal {
            from { opacity: 0; transform: scale(0.88) translateY(15px); }
            to { opacity: 1; transform: scale(1) translateY(0); }
        }
        .marco-principal {
            position: relative; z-index: 2;
            background: linear-gradient(160deg, rgba(38, 19, 8, 0.96) 0%, rgba(20, 9, 3, 0.98) 100%);
            border: 2px solid #c98a3e;
            border-radius: 16px;
            padding: 22px 30px;
            max-width: 890px; width: 95%;
            animation: auraDorada 4s infinite ease-in-out;
            text-align: center;
        }
        .marco-principal::before, .marco-principal::after {
            content: "❖";
            position: absolute;
            color: #f0b25d;
            font-size: 18px;
            text-shadow: 0 0 8px #d89b48;
        }
        .marco-principal::before { top: 8px; left: 12px; }
        .marco-principal::after { top: 8px; right: 12px; }
        .titulo-dorado {
            font-family: 'Cinzel', serif;
            background: linear-gradient(180deg, #ffe0a3 0%, #d89b48 55%, #9e651e 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-size: 30px;
            font-weight: 900;
            letter-spacing: 2.5px;
            margin: 0 0 6px 0;
            text-transform: uppercase;
            filter: drop-shadow(0 3px 6px rgba(0,0,0,0.8));
        }
        .subtitulo-crema {
            color: #e6d5be;
            font-size: 14.5px;
            margin: 0 0 14px 0;
        }
        canvas#canvasVelada {
            background: radial-gradient(circle, #1e0f06 0%, #0b0401 100%);
            border: 2px solid #8c5822;
            border-radius: 12px;
            display: block;
            margin: 0 auto;
            box-shadow: inset 0 0 40px #000, 0 5px 15px rgba(0,0,0,0.7);
            cursor: none;
        }
        .btn-ancestral {
            position: relative;
            overflow: hidden;
            background: linear-gradient(180deg, #6e3b16 0%, #3b1d08 100%);
            color: #fff3de;
            border: 1.5px solid #d89b48;
            border-bottom: 4px solid #241003;
            padding: 12px 28px;
            font-family: 'Cinzel', serif;
            font-size: 14.5px;
            font-weight: 700;
            letter-spacing: 1.8px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.25s cubic-bezier(0.25, 0.8, 0.25, 1);
            text-transform: uppercase;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.6), inset 0 1px 1px rgba(255, 224, 163, 0.4);
        }
        .btn-ancestral::after {
            content: "";
            position: absolute;
            top: 0; left: -120%;
            width: 60%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 230, 170, 0.45), transparent);
            transform: skewX(-25deg);
            transition: left 0.55s ease;
        }
        .btn-ancestral:hover {
            background: linear-gradient(180deg, #8c4c1d 0%, #4f270b 100%);
            border-color: #ffe0a3;
            box-shadow: 0 8px 22px rgba(216, 155, 72, 0.45), inset 0 1px 2px rgba(255, 255, 255, 0.6);
            transform: translateY(-3px);
        }
        .btn-ancestral:hover::after { left: 160%; }
        .btn-ancestral:active {
            transform: translateY(1px);
            border-bottom-width: 2px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.8);
        }
        .overlay-modal {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(8, 3, 1, 0.88);
            backdrop-filter: blur(6px);
            display: flex; justify-content: center; align-items: center;
            z-index: 100; transition: opacity 0.3s ease;
        }
        .oculto { opacity: 0; pointer-events: none; }
        .tarjeta-modal {
            position: relative;
            background: linear-gradient(145deg, #301709 0%, #160903 100%);
            border: 2px solid #d89b48;
            border-radius: 16px;
            padding: 32px 35px;
            max-width: 580px; width: 92%;
            text-align: center;
            box-shadow: 0 25px 60px #000, 0 0 30px rgba(216, 155, 72, 0.25), inset 0 0 25px rgba(216, 155, 72, 0.15);
            animation: entradaModal 0.35s ease-out;
        }
        .tarjeta-modal::before {
            content: "";
            position: absolute;
            top: 6px; left: 6px; right: 6px; bottom: 6px;
            border: 1px solid rgba(216, 155, 72, 0.25);
            border-radius: 11px;
            pointer-events: none;
        }
        .lista-reglas {
            text-align: left;
            background: rgba(0, 0, 0, 0.45);
            border: 1px solid rgba(201, 138, 62, 0.35);
            border-left: 4px solid #d89b48;
            border-radius: 8px;
            padding: 16px 20px;
            margin: 18px 0;
            font-size: 14px;
            line-height: 1.65;
            color: #e6d5be;
        }
        .lista-reglas li { margin-bottom: 8px; }
        .btn-opcion {
            position: relative;
            overflow: hidden;
            display: block; width: 100%;
            background: linear-gradient(90deg, rgba(66, 34, 12, 0.85) 0%, rgba(36, 17, 5, 0.9) 100%);
            border: 1.5px solid #9c662b;
            border-left: 5px solid #d89b48;
            color: #f3e5d0;
            padding: 14px 18px;
            margin: 12px 0;
            border-radius: 8px;
            font-family: 'Montserrat', sans-serif;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.25s ease;
            text-align: left;
            box-shadow: 0 4px 12px rgba(0,0,0,0.5);
        }
        .btn-opcion:hover {
            background: linear-gradient(90deg, #753d16 0%, #47220a 100%);
            border-color: #ffe0a3;
            transform: translateX(6px) scale(1.01);
            box-shadow: 0 6px 18px rgba(216, 155, 72, 0.3);
        }
        .barra-inferior {
            display: flex; justify-content: center; gap: 18px; margin-top: 16px;
        }
    </style>
</head>
<body>

<canvas id="bg-brasas"></canvas>

<!-- MODAL INICIO -->
<div id="modal-inicio" class="overlay-modal">
    <div class="tarjeta-modal">
        <div style="font-size: 40px; margin-bottom: 6px; filter: drop-shadow(0 0 10px #d89b48);">🏔️</div>
        <h2 class="titulo-dorado" style="font-size: 25px;">EL RITUAL DE CHIKÓN TOKOSHO</h2>
        <p class="subtitulo-crema">Bienvenido a la Sierra de La Cañada, <strong><?php echo htmlspecialchars($nombre); ?></strong></p>
        <div class="lista-reglas">
            <ul>
                <li><strong>🔥 Misión de Acción:</strong> Mueve tu <strong>Llama Espiritual</strong> con el mouse para atrapar las ofrendas flotantes.</li>
                <li><strong>📜 Orden Sagrado:</strong> Atrapa primero la que brilla en oro: <strong>1. Vela ➔ 2. Cacao ➔ 3. Copal ➔ 4. Vasija</strong>.</li>
                <li><strong>💀 Cuidado con las Sombras:</strong> Esquiva los espíritus oscuros que patrullan el altar.</li>
                <li><strong>🎓 Aprende Jugando:</strong> Cada ofrenda desbloquea un secreto de <em>Chikón Tokosho</em> (el Dueño del Cerro). ¡Contesta bien para ganar un <strong>Escudo Protector</strong>!</li>
            </ul>
        </div>
        <button class="btn-ancestral" onclick="comenzarPartida()">¡ENTRAR AL ALTAR!</button>
    </div>
</div>

<!-- MODAL TRIVIA -->
<div id="modal-trivia" class="overlay-modal oculto">
    <div class="tarjeta-modal">
        <div style="font-size: 36px; margin-bottom: 5px; filter: drop-shadow(0 0 10px #d89b48);">📜</div>
        <h2 class="titulo-dorado" style="font-size: 22px;">SABIDURÍA DE LA CAÑADA</h2>
        <p id="texto-pregunta" style="font-size: 15.5px; color: #fff; margin: 16px 0; line-height: 1.5;"></p>
        <div id="contenedor-opciones"></div>
    </div>
</div>

<!-- MODAL FINAL -->
<div id="modal-final" class="overlay-modal oculto">
    <div class="tarjeta-modal">
        <div id="icono-final" style="font-size: 46px; margin-bottom: 8px; filter: drop-shadow(0 0 12px #d89b48);">🏆</div>
        <h2 id="titulo-final" class="titulo-dorado" style="font-size: 24px;"></h2>
        <p id="cuerpo-final" style="font-size: 15px; color: #e6d5be; margin: 16px 0; line-height: 1.6;"></p>
        <button class="btn-ancestral" onclick="reiniciarJuego()">JUGAR DE NUEVO</button>
    </div>
</div>

<!-- CONTENEDOR PRINCIPAL -->
<div class="marco-principal">
    <h1 class="titulo-dorado">DESAFÍO I: VELADA DE ALIANZAS</h1>
    <p id="guia-objetivo" class="subtitulo-crema">Objetivo actual: Atrapa <strong style="color:#f0b25d;">1. LA VELA SAGRADA</strong> esquivando las sombras</p>
    <canvas id="canvasVelada" width="800" height="420"></canvas>
        <div class="barra-inferior">
        <button class="btn-ancestral" onclick="reiniciarJuego()">REINICIAR RETO</button>
        <button class="btn-ancestral" onclick="window.location.href='../tarjetas_juegos/canada.php'">VOLVER A JUEGOS</button>

    </div>
</div>
<script>
// 1. FONDO DE BRASAS ANIMADAS
const bgCanvas = document.getElementById('bg-brasas');
const bgCtx = bgCanvas.getContext('2d');
let brasas = new Array();
function ajustarFondo() {
bgCanvas.width = window.innerWidth;
bgCanvas.height = window.innerHeight;
}
window.addEventListener('resize', ajustarFondo);
ajustarFondo();
for (let i = 0; i < 45; i++) {
brasas.push({
x: Math.random() * bgCanvas.width,
y: Math.random() * bgCanvas.height,
r: Math.random() * 2.5 + 1,
vx: (Math.random() - 0.5) * 0.6,
vy: -Math.random() * 0.8 - 0.3,
alpha: Math.random()
});
}
function animarBrasas() {
bgCtx.clearRect(0, 0, bgCanvas.width, bgCanvas.height);
for (let i = 0; i < brasas.length; i++) {
let b = brasas[i];
b.x += b.vx;
b.y += b.vy;
if (b.y < 0) {
b.y = bgCanvas.height;
b.x = Math.random() * bgCanvas.width;
}
bgCtx.beginPath();
bgCtx.arc(b.x, b.y, b.r, 0, Math.PI * 2);
bgCtx.fillStyle = "rgba(235, 145, 52, " + b.alpha + ")";
bgCtx.fill();
}
requestAnimationFrame(animarBrasas);
}
animarBrasas();
// 2. MOTOR DEL JUEGO DE ACCIÓN Y APRENDIZAJE
const cvs = document.getElementById("canvasVelada");
const ctx = cvs.getContext("2d");
let jugando = false;
let vidas = 3;
let sabiduria = 0;
let escudoActivo = false;
let invulnerable = false;
let pasoOfrenda = 0;
const jugador = { x: 400, y: 210, r: 16 };
let estelaJugador = new Array();
let particulas = new Array();
let enemigos = new Array();
const ofrendas = [
{
id: 0, nombre: "1. VELA", icono: "🕯️", x: 150, y: 120, r: 28, vx: 1.8, vy: 1.4, atrapada: false,
pregunta: "En los relatos de Huautla de Jiménez (La Cañada), ¿quién es Chikón Tokosho?",
opciones: ["El Dueño o Señor del Cerro, guardián sagrado de la naturaleza y las cuevas", "Un pirata que navegaba por los ríos de Oaxaca"],
correcta: 0
},
{
id: 1, nombre: "2. CACAO", icono: "🌰", x: 650, y: 120, r: 28, vx: -1.7, vy: 1.6, atrapada: false,
pregunta: "¿Por qué se ofrecen semillas de CACAO en las veladas al Dueño del Cerro?",
opciones: ["Porque simbolizan la riqueza de la tierra, respeto y petición de permiso", "Porque sirven para pintar las piedras del camino"],
correcta: 0
},
{
id: 2, nombre: "3. COPAL", icono: "🔥", x: 150, y: 310, r: 28, vx: 1.9, vy: -1.5, atrapada: false,
pregunta: "¿Qué función tiene el humo del COPAL durante una velada tradicional mazateca?",
opciones: ["Purificar el espacio y elevar las oraciones hacia los ancestros", "Ahuyentar a los pájaros del maíz"],
correcta: 0
},
{
id: 3, nombre: "4. VASIJA", icono: "🏺", x: 650, y: 310, r: 28, vx: -2.0, vy: -1.5, atrapada: false,
pregunta: "Según la leyenda, ¿qué ocurre si alguien entra al cerro con avaricia y sin pedir permiso?",
opciones: ["Chikón Tokosho lo encanta y queda atrapado dentro de la montaña", "Encuentra un cofre lleno de monedas de oro"],
correcta: 0
}
];
function comenzarPartida() {
document.getElementById("modal-inicio").classList.add("oculto");
reiniciarJuego();
}
function reiniciarJuego() {
document.getElementById("modal-final").classList.add("oculto");
document.getElementById("modal-trivia").classList.add("oculto");
vidas = 3;
sabiduria = 0;
pasoOfrenda = 0;
escudoActivo = false;
invulnerable = false;
particulas = new Array();
estelaJugador = new Array();
for (let i = 0; i < ofrendas.length; i++) {
ofrendas[i].atrapada = false;
ofrendas[i].x = (i % 2 === 0) ? 140 : 660;
ofrendas[i].y = (i < 2) ? 110 : 320;
}
enemigos = [
{ x: 400, y: 80, r: 22, vx: 3.2, vy: 2.4 },
{ x: 400, y: 340, r: 22, vx: -3.0, vy: -2.6 },
{ x: 250, y: 210, r: 20, vx: 2.5, vy: -2.8 }
];
actualizarGuia();
jugando = true;
}
function actualizarGuia() {
if (pasoOfrenda < ofrendas.length) {
document.getElementById("guia-objetivo").innerHTML =
"Siguiente objetivo: Atrapa " + ofrendas[pasoOfrenda].nombre + " " + ofrendas[pasoOfrenda].icono + " (evita las sombras)";
}
}
function crearChispas(x, y, color, cantidad) {
for (let i = 0; i < cantidad; i++) {
particulas.push({
x: x, y: y,
vx: (Math.random() - 0.5) * 7,
vy: (Math.random() - 0.5) * 7,
vida: 35,
color: color
});
}
}
function abrirPregunta(ofrenda) {
jugando = false;
document.getElementById("texto-pregunta").innerText = ofrenda.pregunta;
const cont = document.getElementById("contenedor-opciones");
cont.innerHTML = "";
for (let i = 0; i < ofrenda.opciones.length; i++) {
const btn = document.createElement("button");
btn.className = "btn-opcion";
btn.innerText = ofrenda.opciones[i];
btn.onclick = function() {
document.getElementById("modal-trivia").classList.add("oculto");
if (i === ofrenda.correcta) {
sabiduria += 25;
escudoActivo = true;
crearChispas(jugador.x, jugador.y, "#40e0d0", 25);
} else {
sabiduria += 5;
}
if (pasoOfrenda >= ofrendas.length) {
mostrarFinal(true);
} else {
actualizarGuia();
invulnerable = true;
setTimeout(function() { invulnerable = false; }, 1000);
jugando = true;
}
};
cont.appendChild(btn);
}
document.getElementById("modal-trivia").classList.remove("oculto");
}
function mostrarFinal(victoria) {
jugando = false;
const icono = document.getElementById("icono-final");
const titulo = document.getElementById("titulo-final");
const cuerpo = document.getElementById("cuerpo-final");
if (victoria) {
icono.innerText = "👑";
titulo.innerText = "¡VELADA COMPLETADA CON HONOR!";
cuerpo.innerText = "Has ofrendado correctamente a Chikón Tokosho y aprendido los secretos sagrados de La Cañada.\n\nSabiduría Ancestral obtenida: " + sabiduria + " PTS";
} else {
icono.innerText = "🌑";
titulo.innerText = "ESPÍRITU DISPERSADO";
cuerpo.innerText = "Las sombras del cerro apagaron tu llama antes de terminar la velada. ¡Inténtalo de nuevo y demuestra tu destreza!";
}
document.getElementById("modal-final").classList.remove("oculto");
}
cvs.onmousemove = function(e) {
const rect = cvs.getBoundingClientRect();
jugador.x = e.clientX - rect.left;
jugador.y = e.clientY - rect.top;
};
function dibujarCirculoRitual(x, y, r, icono, etiqueta, estado) {
ctx.save();
let colorBorde = "#6e471b";
let colorFondo = "#1c0e06";
let brillo = 0;
if (estado === "activo") {
colorBorde = "#f0b25d";
colorFondo = "#361c0a";
brillo = 18;
} else if (estado === "peligro") {
colorBorde = "#d93838";
colorFondo = "#2e0808";
brillo = 12;
}
if (brillo > 0) {
ctx.shadowBlur = brillo;
ctx.shadowColor = colorBorde;
}
ctx.beginPath();
ctx.arc(x, y, r, 0, Math.PI * 2);
ctx.fillStyle = colorFondo;
ctx.fill();
ctx.lineWidth = (estado === "activo") ? 3 : 1.5;
ctx.strokeStyle = colorBorde;
ctx.stroke();
ctx.shadowBlur = 0;
ctx.font = (r * 0.75) + "px Arial";
ctx.textAlign = "center";
ctx.textBaseline = "middle";
ctx.fillText(icono, x, y);
if (etiqueta) {
ctx.fillStyle = (estado === "activo") ? "#f0b25d" : "#8c6d4f";
ctx.font = "bold 11px 'Cinzel', serif";
ctx.fillText(etiqueta, x, y + r + 14);
}
ctx.restore();
}
function loopJuego() {
ctx.clearRect(0, 0, cvs.width, cvs.height);
ctx.save();
ctx.beginPath();
ctx.arc(400, 210, 140, 0, Math.PI * 2);
ctx.strokeStyle = "rgba(184, 125, 59, 0.12)";
ctx.lineWidth = 2;
ctx.stroke();
ctx.restore();
if (jugando) {
estelaJugador.push({ x: jugador.x, y: jugador.y, r: jugador.r * 0.7 });
if (estelaJugador.length > 10) estelaJugador.shift();
for (let i = 0; i < ofrendas.length; i++) {
let o = ofrendas[i];
if (o.atrapada) continue;
o.x += o.vx;
o.y += o.vy;
if (o.x - o.r < 15 || o.x + o.r > cvs.width - 15) o.vx *= -1;
if (o.y - o.r < 45 || o.y + o.r > cvs.height - 25) o.vy *= -1;
if (o.id === pasoOfrenda && Math.hypot(jugador.x - o.x, jugador.y - o.y) < jugador.r + o.r) {
o.atrapada = true;
pasoOfrenda++;
crearChispas(o.x, o.y, "#f0b25d", 25);
abrirPregunta(o);
}
}
for (let i = 0; i < enemigos.length; i++) {
let en = enemigos[i];
en.x += en.vx;
en.y += en.vy;
if (en.x - en.r < 10 || en.x + en.r > cvs.width - 10) en.vx *= -1;
if (en.y - en.r < 45 || en.y + en.r > cvs.height - 10) en.vy *= -1;
if (!invulnerable && Math.hypot(jugador.x - en.x, jugador.y - en.y) < jugador.r + en.r - 4) {
if (escudoActivo) {
escudoActivo = false;
invulnerable = true;
crearChispas(jugador.x, jugador.y, "#40e0d0", 20);
setTimeout(function() { invulnerable = false; }, 1200);
} else {
vidas--;
invulnerable = true;
crearChispas(jugador.x, jugador.y, "#ff4d4d", 25);
if (vidas <= 0) {
mostrarFinal(false);
} else {
setTimeout(function() { invulnerable = false; }, 1400);
}
}
}
}
}
for (let i = 0; i < estelaJugador.length; i++) {
let st = estelaJugador[i];
ctx.beginPath();
ctx.arc(st.x, st.y, st.r * (i / estelaJugador.length), 0, Math.PI * 2);
ctx.fillStyle = escudoActivo ? "rgba(64, 224, 208, 0.25)" : "rgba(240, 178, 93, 0.25)";
ctx.fill();
}
for (let i = 0; i < ofrendas.length; i++) {
let o = ofrendas[i];
if (o.atrapada) continue;
let estado = (o.id === pasoOfrenda) ? "activo" : "inactivo";
dibujarCirculoRitual(o.x, o.y, o.r, o.icono, o.nombre, estado);
}
for (let i = 0; i < enemigos.length; i++) {
let en = enemigos[i];
dibujarCirculoRitual(en.x, en.y, en.r, "💀", "", "peligro");
}
if (!invulnerable || Math.floor(Date.now() / 90) % 2 === 0) {
ctx.save();
if (escudoActivo) {
ctx.beginPath();
ctx.arc(jugador.x, jugador.y, jugador.r + 8, 0, Math.PI * 2);
ctx.strokeStyle = "#40e0d0";
ctx.lineWidth = 2.5;
ctx.stroke();
}
dibujarCirculoRitual(jugador.x, jugador.y, jugador.r, "🔥", "", "activo");
ctx.restore();
}
for (let i = particulas.length - 1; i >= 0; i--) {
let p = particulas[i];
p.x += p.vx;
p.y += p.vy;
p.vida--;
ctx.fillStyle = p.color;
ctx.globalAlpha = p.vida / 35;
ctx.fillRect(p.x, p.y, 4, 4);
ctx.globalAlpha = 1;
if (p.vida <= 0) particulas.splice(i, 1);
}
ctx.fillStyle = "#d89b48";
ctx.font = "bold 14px 'Cinzel', serif";
ctx.textAlign = "left";
ctx.fillText("OFRENDAS: " + pasoOfrenda + " / 4   |   SABIDURÍA: " + sabiduria + " PTS", 20, 28);
ctx.textAlign = "right";
let textoVidas = "";
for (let v = 0; v < 3; v++) {
textoVidas += (v < vidas) ? "🔥 " : "🌑 ";
}
if (escudoActivo) textoVidas += " [🛡️ ESCUDO]";
ctx.fillText(textoVidas, cvs.width - 20, 28);
requestAnimationFrame(loopJuego);
}
loopJuego();


</script>
</body>
</html>
