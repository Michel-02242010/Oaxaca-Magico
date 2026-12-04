<?php
session_start();
$nombre = isset($_SESSION['alumno_nombre']) ? $_SESSION['alumno_nombre'] : "Explorador";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masa de Agua Mística - La Costa</title>
    <!-- Enlace corregido a Google Fonts para Cinzel y Montserrat -->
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
            padding: 20px;
            overflow-x: hidden;
            position: relative;
        }

        /* Partículas doradas flotantes en la esquina como en la captura */
        #particulas {
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            pointer-events: none;
            z-index: 0;
        }

        .contenedor-principal {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 860px;
            background: #241107;
            border: 1px solid #9c6631;
            border-radius: 14px;
            padding: 28px 32px;
            box-shadow: 0 15px 45px rgba(0, 0, 0, 0.85), inset 0 0 0 1px rgba(212, 149, 74, 0.15);
            text-align: center;
        }

        /* Barra superior de estadísticas */
        .header-stats {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 18px;
            padding-bottom: 14px;
            border-bottom: 1px solid rgba(156, 102, 49, 0.35);
            font-size: 13px;
            flex-wrap: wrap;
            gap: 10px;
        }

        .badge {
            background: #2e160a;
            border: 1px solid #8c5828;
            color: #e6b873;
            padding: 6px 16px;
            border-radius: 6px;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        /* Título estilo Cinzel de la imagen */
        h1 { 
            font-family: 'Cinzel', serif;
            font-size: 32px; 
            font-weight: 700;
            color: #e6b873;
            text-shadow: 0 2px 12px rgba(230, 184, 115, 0.25);
            letter-spacing: 3px;
            margin-bottom: 6px;
            text-transform: uppercase;
        }

        .subtitulo {
            font-size: 14px;
            color: #e8dccf;
            margin-bottom: 22px;
            font-weight: 400;
        }

        /* Tarjeta de pregunta estilo códice */
        .pergamino-pregunta {
            background: #2d1509;
            border: 1px solid #9c6631;
            border-radius: 10px;
            padding: 18px 24px;
            margin-bottom: 16px;
            position: relative;
        }

        .etiqueta-enigma {
            font-family: 'Cinzel', serif;
            font-size: 12px;
            font-weight: 700;
            color: #e6b873;
            letter-spacing: 2.5px;
            text-transform: uppercase;
            margin-bottom: 8px;
            display: block;
        }

        .texto-afirmacion {
            font-size: 17px;
            font-weight: 600;
            color: #ffffff;
            line-height: 1.45;
        }

        /* Indicadores de control */
        .guia-controles {
            display: flex;
            justify-content: center;
            gap: 16px;
            margin-bottom: 18px;
            flex-wrap: wrap;
            font-size: 12.5px;
        }

        .pill-control {
            background: #1c0d05;
            border: 1px solid #75471e;
            padding: 8px 16px;
            border-radius: 6px;
            color: #d6c3b0;
        }

        .pill-control strong { color: #5ce1e6; }
        .pill-control.falso strong { color: #e6b873; }

        /* Canvas del juego */
        .canvas-wrapper {
            position: relative;
            width: 100%;
            max-width: 760px;
            margin: 0 auto 22px auto;
            border-radius: 10px;
            overflow: hidden;
            border: 1.5px solid #9c6631;
            box-shadow: 0 10px 30px rgba(0,0,0,0.8);
            user-select: none;
            -webkit-user-select: none;
        }

        canvas { 
            display: block;
            width: 100%;
            height: auto;
            background: linear-gradient(180deg, #101c24 0%, #162e38 55%, #1d261e 100%);
            cursor: pointer;
            touch-action: none;
        }

        /* Pantalla de retroalimentación */
        .overlay-feedback {
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(24, 11, 5, 0.94);
            display: none;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 25px;
            text-align: center;
            animation: aparecer 0.25s ease;
        }

        .overlay-titulo {
            font-family: 'Cinzel', serif;
            font-size: 24px;
            font-weight: 700;
            letter-spacing: 2px;
            margin-bottom: 12px;
        }

        .overlay-dato {
            font-size: 14.5px;
            color: #f3e5d8;
            max-width: 560px;
            line-height: 1.55;
            margin-bottom: 20px;
            background: #2d1509;
            border: 1px solid #9c6631;
            padding: 14px 18px;
            border-radius: 8px;
        }

        /* Botones idénticos a la imagen ("JUGAR RETO III" / "IR AL MAPA") */
        .botones-fila {
            display: flex;
            justify-content: center;
            gap: 18px;
            flex-wrap: wrap;
        }

        .btn-codice { 
            padding: 13px 28px; 
            background: #4a230d;
            color: #f3e5d8; 
            border: 1px solid #b87a3d; 
            border-radius: 6px; 
            cursor: pointer; 
            font-family: 'Montserrat', sans-serif;
            font-weight: 700;
            font-size: 12.5px;
            letter-spacing: 1.8px;
            text-transform: uppercase;
            transition: all 0.2s ease;
        }

        .btn-codice:hover {
            background: #663113;
            border-color: #e6b873;
            color: #ffffff;
            box-shadow: 0 0 15px rgba(230, 184, 115, 0.25);
            transform: translateY(-1px);
        }

        .btn-secundario {
            background: #241107;
            border: 1px solid #9c6631;
            color: #e8dccf;
        }

        .btn-secundario:hover {
            background: #381b0b;
            border-color: #e6b873;
        }

        @keyframes aparecer {
            from { opacity: 0; transform: scale(0.97); }
            to { opacity: 1; transform: scale(1); }
        }
    </style>
</head>
<body>
    <canvas id="particulas"></canvas>

    <div class="contenedor-principal">
        <div class="header-stats">
            <span class="badge">🧭 <?= htmlspecialchars($nombre) ?></span>
            <span class="badge">🔥 Racha: <span id="racha">0</span></span>
            <span class="badge">✨ Sabiduría: <span id="pts">0</span> pts</span>
        </div>

        <h1>MASA DE AGUA MÍSTICA</h1>
        <p class="subtitulo">Guardián de los Arrecifes y Lagunas de la Costa</p>

        <div class="pergamino-pregunta">
            <span class="etiqueta-enigma">ENIGMA DEL GUARDIÁN — ¿VERDADERO O FALSO?</span>
            <div class="texto-afirmacion" id="texto-pregunta">Cargando enigma del océano...</div>
        </div>

        <div class="guia-controles">
            <div class="pill-control">💧 <strong>MANTÉN PRESIONADO</strong> (Clic / Espacio) = <strong>VERDADERO</strong></div>
            <div class="pill-control falso">🌊 <strong>SUELTA</strong> = <strong>FALSO</strong></div>
        </div>

        <div class="canvas-wrapper">
            <canvas id="canvasAgua" width="760" height="310"></canvas>

            <div class="overlay-feedback" id="overlay-res">
                <div class="overlay-titulo" id="res-titulo">¡EXCELENTE!</div>
                <div class="overlay-dato" id="res-dato">Dato educativo</div>
                <button class="btn-codice" onclick="siguienteEnigma()">SIGUIENTE RETO</button>
            </div>
        </div>

        <div class="botones-fila">
            <button class="btn-codice btn-secundario" onclick="siguienteEnigma()">CAMBIAR PREGUNTA</button>
            <button class="btn-codice btn-secundario" onclick="location.href='../plataforma.php?tab=juegos'">IR AL MAPA</button>
        </div>
    </div>

<script>
const bancoCosta = [
    { q: "Las tortugas golfinas llegan por miles a desovar en las playas de Mazunte y La Escobilla.", v: true, dato: "¡Verdadero! La playa La Escobilla en Oaxaca es uno de los santuarios de anidación de tortuga golfina más importantes del mundo." },
    { q: "La playa de Zicatela, famosa mundialmente por sus olas gigantes para surfear, está en Puerto Escondido.", v: true, dato: "¡Verdadero! El 'Pipeline Mexicano' en Zicatela atrae a surfistas de todo el planeta por sus enormes tubos." },
    { q: "En las Lagunas de Chacahua se puede observar el fenómeno mágico de la bioluminiscencia nocturna.", v: true, dato: "¡Verdadero! Microorganismos llamados dinoflagelados hacen brillar el agua de azul neón cuando nadas o remas de noche." },
{ q: "La Costa de Oaxaca se caracteriza por tener montañas nevadas todo el año.", v: false, dato: "¡Falso! La Costa oaxaqueña tiene clima cálido tropical, selva baja, manglares y hermosas playas bañadas por el Océano Pacífico." },
{ q: "Las 'Chilenas' son los bailes y cantos alegres más representativos de la región de la Costa.", v: true, dato: "¡Verdadero! Llegaron por marineros sudamericanos en el siglo XIX y se fusionaron con la alegría del pueblo costeño." },
{ q: "El tinte púrpura ancestral de la Costa se extrae sin matar al caracol Púrpura Pansa.", v: true, dato: "¡Verdadero! Los artesanos mixtecos ordeñan suavemente el caracol sobre hilos de algodón y lo regresan vivo a las rocas del mar." },
{ q: "El principal océano que baña las costas de Huatulco y Puerto Ángel es el Océano Atlántico.", v: false, dato: "¡Falso! Todas las playas de Oaxaca están bañadas por las aguas del Océano Pacífico." },
{ q: "Las Bahías de Huatulco cuentan con 9 bahías y 36 playas protegidas.", v: true, dato: "¡Verdadero! Gran parte de Huatulco es Parque Nacional protegido por su gran riqueza de arrecifes de coral." },
{ q: "Los manglares de la Costa sirven como guardería natural para peces, cangrejos y aves.", v: true, dato: "¡Verdadero! Las raíces sumergidas de los manglares protegen la costa de tormentas y refugian a miles de especies jóvenes." },
{ q: "El pescado a la talla y los tamales de iguana o tichinda son platillos típicos de la Costa.", v: true, dato: "¡Verdadero! La tichinda es un pequeño mejillón de laguna muy apreciado en la gastronomía costeña." },
{ q: "En la Costa de Oaxaca habitan comunidades afromexicanas con gran riqueza cultural.", v: true, dato: "¡Verdadero! En la Costa Chica oaxaqueña la cultura afromexicana aporta danzas como la Danza de los Diablos y música única." },
{ q: "El baile de 'Flor de Piña' pertenece a la región de la Costa.", v: false, dato: "¡Falso! 'Flor de Piña' es de la región de Tuxtepec (Papaloapan); en la Costa se bailan las Chilenas y Sones de Pochutla." },
{ q: "Punta Cometa, en Mazunte, es el punto más saliente hacia el sur del estado de Oaxaca.", v: true, dato: "¡Verdadero! Desde este cerro sagrado frente al mar se observan amaneceres y atardeceres espectaculares sobre el Pacífico." },
{ q: "Los arrecifes de coral son rocas sin vida que no necesitan protección.", v: false, dato: "¡Falso! Los corales son animales marinos vivos muy delicados que dan hogar al 25% de la vida del océano." },
{ q: "Pinotepa Nacional es famosa por sus jícaras labradas y sus enredos (faldas) teñidos con caracol.", v: true, dato: "¡Verdadero! El arte textil y el labrado de jícaras de Pinotepa son joyas culturales de Oaxaca." },
{ q: "Durante el invierno, es posible ver ballenas jorobadas viajando frente a las costas de Oaxaca.", v: true, dato: "¡Verdadero! Entre diciembre y marzo las ballenas jorobadas viajan desde aguas frías hasta el Pacífico oaxaqueño para tener a sus crías." },
{ q: "La música tradicional costeña suele acompañarse con instrumentos como el cajón de madera y la quijada de burro.", v: true, dato: "¡Verdadero! La percusión con cajón y quijada le da un ritmo inconfundible a las chilenas y sones." },
{ q: "El mezcal de pechuga con cempasúchil es originario exclusivamente de las playas de Zipolite.", v: false, dato: "¡Falso! El mezcal se produce principalmente en los Valles Centrales y la Sierra Sur, mientras en la Costa destaca el coco y la tuba." },
{ q: "Salina Cruz es uno de los puertos marítimos y comerciales más importantes de Oaxaca.", v: true, dato: "¡Verdadero! Se ubica en el Istmo-Costa y conecta el comercio marítimo del Pacífico." },
{ q: "Tirar plásticos en los ríos no afecta al mar porque se quedan atorados en la tierra.", v: false, dato: "¡Falso! Todos los ríos desembocan en el océano; cuidar los ríos de Oaxaca protege directamente a las tortugas y corales." }
];
let indicesDisponibles = [];
let enigmaActual = null;
let pts = parseInt(sessionStorage.getItem('sabiduria_puntos')) || 0;
let racha = parseInt(sessionStorage.getItem('sabiduria_racha')) || 0;
document.getElementById('pts').innerText = pts;
document.getElementById('racha').innerText = racha;
// Sonidos sintetizados
function tocarSonido(tipo) {
try {
const audioCtx = new (window.AudioContext || window.webkitAudioContext)();
const osc = audioCtx.createOscillator();
const gain = audioCtx.createGain();
osc.connect(gain);
gain.connect(audioCtx.destination);
if (tipo === 'ok') {
osc.type = 'sine';
osc.frequency.setValueAtTime(523.25, audioCtx.currentTime);
osc.frequency.setValueAtTime(659.25, audioCtx.currentTime + 0.1);
osc.frequency.setValueAtTime(783.99, audioCtx.currentTime + 0.2);
gain.gain.setValueAtTime(0.15, audioCtx.currentTime);
gain.gain.exponentialRampToValueAtTime(0.01, audioCtx.currentTime + 0.45);
osc.start();
osc.stop(audioCtx.currentTime + 0.45);
} else {
osc.type = 'sawtooth';
osc.frequency.setValueAtTime(160, audioCtx.currentTime);
osc.frequency.linearRampToValueAtTime(100, audioCtx.currentTime + 0.3);
gain.gain.setValueAtTime(0.12, audioCtx.currentTime);
gain.gain.exponentialRampToValueAtTime(0.01, audioCtx.currentTime + 0.35);
osc.start();
osc.stop(audioCtx.currentTime + 0.35);
}
} catch(e) {}
}
// Lógica del Canvas
const cvs = document.getElementById("canvasAgua");
const ctx = cvs.getContext("2d");
let presionado = false;
let anchoAgua = 45, altoAgua = 45;
let barreraX = 780;
let pausado = false;
let evaluado = false;
let ondaTiempo = 0;
let burbujas = Array.from({length: 20}, () => ({
x: Math.random() * cvs.width,
y: Math.random() * cvs.height,
r: Math.random() * 3.5 + 1.5,
v: Math.random() * 1.1 + 0.4
}));
function elegirEnigma() {
if (indicesDisponibles.length === 0) {
indicesDisponibles = bancoCosta.map((_, idx) => idx);
}
const randPos = Math.floor(Math.random() * indicesDisponibles.length);
const idx = indicesDisponibles.splice(randPos, 1)[0];
enigmaActual = bancoCosta[idx];
document.getElementById("texto-pregunta").innerText = enigmaActual.q;
}
function siguienteEnigma() {
document.getElementById("overlay-res").style.display = "none";
barreraX = 780;
pausado = false;
evaluado = false;
presionado = false;
elegirEnigma();
}
// Eventos de control
cvs.addEventListener("mousedown", (e) => { e.preventDefault(); presionado = true; });
window.addEventListener("mouseup", () => { presionado = false; });
cvs.addEventListener("touchstart", (e) => { e.preventDefault(); presionado = true; }, {passive: false});
window.addEventListener("touchend", () => { presionado = false; });
window.addEventListener("keydown", (e) => {
if (e.code === "Space") { e.preventDefault(); presionado = true; }
});
window.addEventListener("keyup", (e) => {
if (e.code === "Space") { presionado = false; }
});
function mostrarResultado(gano) {
    pausado = true;
    const overlay = document.getElementById("overlay-res");
    const titulo = document.getElementById("res-titulo");
    const dato = document.getElementById("res-dato");

    if (gano) {
        tocarSonido('ok');
        racha++;
        let bono = (racha >= 3) ? 15 : 10;
        pts += bono;
        titulo.innerText = "🏆 ¡CRUCE PERFECTO! (+" + bono + " PTS)";
        titulo.style.color = "#e6b873";
    } else {
        tocarSonido('err');
        racha = 0;
        titulo.innerText = "💥 ¡RESPUESTA INCORRECTA!";
        titulo.style.color = "#ff7b54";
    }

    sessionStorage.setItem('sabiduria_puntos', pts);
    sessionStorage.setItem('sabiduria_racha', racha);
    document.getElementById('pts').innerText = pts;
    document.getElementById('racha').innerText = racha;

    dato.innerHTML = "📖 <strong>Sabiduría Costeña:</strong> " + enigmaActual.dato;
    overlay.style.display = "flex";
}
function loop() {
ctx.clearRect(0, 0, cvs.width, cvs.height);
ondaTiempo += 0.05;
// Ondas de fondo
ctx.fillStyle = "rgba(92, 225, 230, 0.04)";
for (let i = 0; i < 3; i++) {
ctx.beginPath();
ctx.moveTo(0, cvs.height);
for (let x = 0; x <= cvs.width; x += 20) {
let y = 235 + i * 22 + Math.sin(x * 0.015 + ondaTiempo + i) * 8;
ctx.lineTo(x, y);
}
ctx.lineTo(cvs.width, cvs.height);
ctx.fill();
}
// Burbujas
burbujas.forEach(b => {
b.y -= b.v;
b.x -= 0.4;
if (b.y < 0) { b.y = cvs.height; b.x = Math.random() * cvs.width; }
ctx.beginPath();
ctx.arc(b.x, b.y, b.r, 0, Math.PI * 2);
ctx.strokeStyle = "rgba(144, 224, 239, 0.25)";
ctx.stroke();
});
// Transformación de la Masa de Agua
if (presionado) {
anchoAgua += (18 - anchoAgua) * 0.18;
altoAgua += (76 - altoAgua) * 0.18;
} else {
anchoAgua += (64 - anchoAgua) * 0.18;
altoAgua += (22 - altoAgua) * 0.18;
}
let centroX = 165;
let centroY = 155 + Math.sin(ondaTiempo) * 4;
// Dibujar Masa de Agua
ctx.save();
ctx.shadowBlur = 18;
ctx.shadowColor = presionado ? "#5ce1e6" : "#e6b873";
let gradAgua = ctx.createRadialGradient(centroX - 5, centroY - 10, 5, centroX, centroY, Math.max(anchoAgua, altoAgua));
gradAgua.addColorStop(0, "#90e0ef");
gradAgua.addColorStop(0.6, "#0096c7");
gradAgua.addColorStop(1, "#023e8a");
ctx.fillStyle = gradAgua;
ctx.lineWidth = 2.5;
ctx.strokeStyle = "#e6b873";
ctx.beginPath();
ctx.ellipse(centroX, centroY, anchoAgua, altoAgua, 0, 0, Math.PI * 2);
ctx.fill();
ctx.stroke();
// Brillo interior
ctx.shadowBlur = 0;
ctx.fillStyle = "rgba(255,255,255,0.4)";
ctx.beginPath();
ctx.ellipse(centroX - anchoAgua * 0.25, centroY - altoAgua * 0.25, anchoAgua * 0.22, altoAgua * 0.22, 0, 0, Math.PI * 2);
ctx.fill();
// Ojitos
ctx.fillStyle = "#fff";
ctx.beginPath();
ctx.arc(centroX + 6, centroY - 5, 4, 0, Math.PI * 2);
ctx.arc(centroX + 16, centroY - 5, 4, 0, Math.PI * 2);
ctx.fill();
ctx.fillStyle = "#03045e";
ctx.beginPath();
ctx.arc(centroX + 7, centroY - 5, 2, 0, Math.PI * 2);
ctx.arc(centroX + 17, centroY - 5, 2, 0, Math.PI * 2);
ctx.fill();
ctx.restore();
// Etiqueta del estado actual
ctx.fillStyle = presionado ? "#5ce1e6" : "#e6b873";
ctx.font = "bold 12px 'Montserrat', sans-serif";
ctx.textAlign = "center";
ctx.fillText(presionado ? "VERDADERO (ESTIRADO)" : "FALSO (COMPRIMIDO)", centroX, centroY + altoAgua + 24);
// Movimiento del portal
if (!pausado) {
barreraX -= 2.8;
}
// Dibujar Portal Ancestral
ctx.save();
let gradPiedra = ctx.createLinearGradient(barreraX, 0, barreraX + 44, 0);
gradPiedra.addColorStop(0, "#381b0b");
gradPiedra.addColorStop(0.5, "#663113");
gradPiedra.addColorStop(1, "#241107");
ctx.fillStyle = gradPiedra;
ctx.strokeStyle = "#b87a3d";
ctx.lineWidth = 2;
// Pilares superior e inferior
ctx.fillRect(barreraX, 0, 44, 62);
ctx.strokeRect(barreraX, 0, 44, 62);
ctx.fillRect(barreraX, 248, 44, 62);
ctx.strokeRect(barreraX, 248, 44, 62);
// Línea energética del portal
ctx.strokeStyle = "rgba(230, 184, 115, 0.7)";
ctx.setLineDash([6, 6]);
ctx.beginPath();
ctx.moveTo(barreraX + 22, 62);
ctx.lineTo(barreraX + 22, 248);
ctx.stroke();
ctx.setLineDash([]);
ctx.fillStyle = "#e6b873";
ctx.font = "bold 11px 'Cinzel', serif";
ctx.fillText("PORTAL", barreraX + 22, 48);
ctx.restore();
// Evaluación al cruzar el portal
if (!pausado && !evaluado && barreraX <= centroX + 5) {
evaluado = true;
let estadoJugador = (anchoAgua < 38);
mostrarResultado(estadoJugador === enigmaActual.v);
}
requestAnimationFrame(loop);
}
// Partículas doradas (concentradas abajo a la izquierda y flotando como en la imagen)
const pCanvas = document.getElementById('particulas');
const pCtx = pCanvas.getContext('2d');
function ajustarCanvasParticulas() {
pCanvas.width = window.innerWidth;
pCanvas.height = window.innerHeight;
}
window.addEventListener('resize', ajustarCanvasParticulas);
ajustarCanvasParticulas();
let chispas = Array.from({length: 45}, (_, i) => ({
x: i < 25 ? Math.random() * (pCanvas.width * 0.25) : Math.random() * pCanvas.width,
y: i < 25 ? pCanvas.height - Math.random() * (pCanvas.height * 0.35) : Math.random() * pCanvas.height,
r: Math.random() * 2.5 + 1,
vy: -(Math.random() * 0.5 + 0.15),
vx: (Math.random() - 0.5) * 0.2,
alpha: Math.random() * 0.8 + 0.2
}));
function animarChispas() {
pCtx.clearRect(0, 0, pCanvas.width, pCanvas.height);
chispas.forEach((c, i) => {
c.y += c.vy;
c.x += c.vx;
if (c.y < 0) {
c.y = pCanvas.height;
c.x = i < 25 ? Math.random() * (pCanvas.width * 0.25) : Math.random() * pCanvas.width;
}
pCtx.beginPath();
pCtx.arc(c.x, c.y, c.r, 0, Math.PI * 2);
// CORRECCIÓN: Comillas invertidas agregadas
pCtx.fillStyle = "rgba(242, 166, 65, " + c.alpha + ")";
pCtx.fill();
});
requestAnimationFrame(animarChispas);
}
elegirEnigma();
loop();
animarChispas();

</script>
</body>
</html>
