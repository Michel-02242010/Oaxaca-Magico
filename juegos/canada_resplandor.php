<?php
session_start();
$nombre = isset($_SESSION['alumno_nombre']) ? $_SESSION['alumno_nombre'] : "Explorador";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>El Resplandor del Charro Negro - Oaxaca Mágico</title>
    <link href="https://googleapis.com" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body, html { 
            width: 100%; height: 100%; 
            overflow: hidden; 
            background: #080402; 
            font-family: 'Poppins', sans-serif; 
            user-select: none;
        }
        canvas { 
            display: block; 
            width: 100vw; 
            height: 100vh; 
            cursor: none; 
        }

        /* BARRA SUPERIOR FLOTANTE */
        .hud-superior {
            position: fixed; top: 20px; left: 25px; right: 25px;
            display: flex; justify-content: space-between; align-items: center;
            z-index: 5; pointer-events: none;
        }
        .hud-caja {
            background: rgba(18, 10, 5, 0.85);
            backdrop-filter: blur(8px);
            border: 2px solid #d49b38;
            border-radius: 12px;
            padding: 10px 22px;
            color: #f2be5c;
            font-family: 'Cinzel', serif;
            font-size: 16px;
            font-weight: 700;
            box-shadow: 0 6px 20px rgba(0,0,0,0.7), inset 0 0 10px rgba(212, 155, 56, 0.2);
            display: flex; align-items: center; gap: 15px;
        }
        .titulo-hud {
            font-size: 20px;
            letter-spacing: 2px;
            text-shadow: 0 0 12px rgba(242, 190, 92, 0.6);
        }
        .btn-salir {
            pointer-events: auto;
            padding: 10px 22px;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            background: linear-gradient(180deg, #9e1919 0%, #630c0c 100%);
            color: #fdf8f0;
            border: 2px solid #d49b38;
            border-radius: 10px;
            cursor: pointer;
            text-decoration: none;
            font-weight: 600;
            box-shadow: 0 5px 15px rgba(0,0,0,0.6);
            transition: all 0.25s ease;
        }
        .btn-salir:hover { 
            background: linear-gradient(180deg, #c42121 0%, #851010 100%);
            transform: translateY(-2px); 
            box-shadow: 0 8px 20px rgba(196, 33, 33, 0.5);
        }

        /* PANTALLAS MODALES MÁGICAS */
        .overlay { 
            position: fixed; top: 0; left: 0; 
            width: 100vw; height: 100vh; 
            background: radial-gradient(circle at center, rgba(28, 15, 7, 0.88) 0%, rgba(8, 4, 2, 0.96) 100%); 
            backdrop-filter: blur(6px);
            z-index: 20; 
            display: flex; align-items: center; justify-content: center; 
            padding: 20px;
        }

        /* PERGAMINO MÍSTICO OAXAQUEÑO */
        .pergamino-magico {
            position: relative;
            background: linear-gradient(160deg, #fffdf8 0%, #f5e8ce 100%);
            color: #2c1a0e;
            padding: 40px 50px;
            border-radius: 18px;
            border: 3px solid #d49b38;
            max-width: 780px;
            width: 95%;
            text-align: center;
            box-shadow: 
                0 0 0 6px rgba(24, 13, 6, 0.9),
                0 0 0 8px #9e1919,
                0 25px 60px rgba(0, 0, 0, 0.95),
                0 0 50px rgba(212, 155, 56, 0.35);
            animation: levitarEntrada 0.45s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .pergamino-magico::before {
            content: "";
            position: absolute; top: 10px; left: 10px; right: 10px; bottom: 10px;
            border: 1px solid rgba(212, 155, 56, 0.5);
            border-radius: 12px;
            pointer-events: none;
        }
        @keyframes levitarEntrada {
            from { opacity: 0; transform: translateY(25px) scale(0.94); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        .badge-cerro {
            display: inline-block;
            background: #9e1919;
            color: #f2be5c;
            font-family: 'Cinzel', serif;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 2px;
            padding: 5px 16px;
            border-radius: 20px;
            border: 1px solid #f2be5c;
            margin-bottom: 12px;
            text-transform: uppercase;
        }

        .tit-xl { 
            font-family: 'Cinzel', serif;
            color: #8a1414; 
            font-size: 28px; 
            font-weight: 900;
            margin-bottom: 18px; 
        }
        .divisor-dorado {
            height: 2px;
            width: 60%;
            margin: 0 auto 20px auto;
            background: linear-gradient(90deg, transparent, #d49b38, #9e1919, #d49b38, transparent);
        }
        .txt-lg { 
            color: #3b2210; 
            font-size: 16px; 
            line-height: 1.7; 
            margin-bottom: 26px; 
        }

        /* BOTONES PRINCIPALES */
        .btn-game { 
            position: relative;
            padding: 15px 38px; 
            font-family: 'Cinzel', serif; 
            font-size: 16px; 
            font-weight: 700; 
            letter-spacing: 1px;
            background: linear-gradient(180deg, #b82020 0%, #730c0c 100%); 
            color: #fff; 
            border: 2px solid #f2be5c; 
            border-radius: 12px; 
            cursor: pointer; 
            box-shadow: 0 8px 20px rgba(115, 12, 12, 0.45);
            transition: all 0.25s ease; 
        }
        .btn-game:hover { 
            background: linear-gradient(180deg, #d62828 0%, #961414 100%);
            transform: translateY(-3px) scale(1.02); 
            box-shadow: 0 12px 25px rgba(212, 155, 56, 0.4);
        }

        /* BOTONES DE RESPUESTA PRO */
        .opciones-grid {
            display: flex;
            flex-direction: column;
            gap: 14px;
            margin-top: 10px;
        }
        .btn-ans { 
            width: 100%; 
            background: linear-gradient(90deg, #ffffff 0%, #fcf6ea 100%);
            color: #2c1a0e;
            border: 2px solid #d49b38;
            border-radius: 12px;
            text-align: left;
            padding: 18px 24px;
            font-family: 'Poppins', sans-serif;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 15px;
            box-shadow: 0 4px 12px rgba(44, 26, 14, 0.08);
            transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .btn-ans .rombo-icono {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 32px; height: 32px;
            background: #2c1a0e;
            color: #f2be5c;
            font-family: 'Cinzel', serif;
            font-weight: 900;
            border-radius: 8px;
            border: 1px solid #d49b38;
            flex-shrink: 0;
            transition: all 0.25s ease;
        }
        .btn-ans:hover { 
            background: linear-gradient(90deg, #fff8e6 0%, #f5e2ba 100%); 
            color: #8a1414;
            border-color: #9e1919;
            transform: translateX(8px);
            box-shadow: 0 8px 20px rgba(212, 155, 56, 0.35);
        }
        .btn-ans:hover .rombo-icono {
            background: #9e1919;
            color: #fff;
            transform: rotate(45deg);
        }
        .btn-ans:hover .rombo-icono span {
            transform: rotate(-45deg);
        }
    </style>
</head>
<body>

    <!-- HUD FLOTANTE SUPERIOR -->
    <div class="hud-superior">
        <div class="hud-caja">
            <span>✨ Sabiduría: <strong id="hud-pts" style="color:#fff;">0</strong> pts</span>
        </div>
        <div class="hud-caja titulo-hud">
            ⛰️ EL RESPLANDOR DEL CHARRO NEGRO
        </div>
        <div style="display:flex; gap:15px; align-items:center;">
            <div class="hud-caja">
                <span>Energía: <span id="hud-vidas">❤️❤️❤️</span></span>
            </div>
            <a href="../tarjetas_juegos/sierra_sur.php" class="btn-salir">🔙 Volver a juegos</a>
        </div>
    </div>

    <!-- PANTALLA INICIAL -->
    <div id="p-inicio" class="overlay">
        <div class="pergamino-magico">
            <span class="badge-cerro">Leyenda de la Sierra Sur • Oaxaca</span>
            <h1 class="tit-xl">📜 EL SECRETO DEL CERRO TOKOSHO</h1>
            <div class="divisor-dorado"></div>
            <p class="txt-lg">¡Bienvenido, <strong><?= htmlspecialchars($nombre) ?></strong>!<br><br>
            Adéntrate en la noche sagrada de la montaña. Mueve tu <strong>Antorcha Mística 🔦</strong> para disipar la niebla y descubrir los <strong>Hongos Curativos 🍄</strong> ocultos entre los pinos.<br><br>
            <strong>⚠️ ¡CUIDADO!</strong> Los espíritus guardianes patrullan la penumbra. Evita iluminarlos demasiado tiempo o perderás tu energía vital.</p>
            <button class="btn-game" onclick="iniciar(1)">✨ ENCENDER ANTORCHA</button>
        </div>
    </div>

    <!-- TRIVIA MÁGICA -->
    <div id="p-trivia" class="overlay" style="display: none;">
        <div class="pergamino-magico">
            <span class="badge-cerro">Sabiduría Ancestral</span>
            <h2 class="tit-xl">🕯️ ORÁCULO DEL CHIKÓN</h2>
            <div class="divisor-dorado"></div>
            <p class="txt-lg" id="q-txt" style="font-weight: 600; font-size: 18px; color: #1f1108;"></p>
            <div class="opciones-grid">
                <button class="btn-ans" onclick="evaluar(0)">
                    <div class="rombo-icono"><span>A</span></div>
                    <div id="opc-0"></div>
                </button>
                        <button class="btn-ans" onclick="evaluar(1)">
            <div class="rombo-icono"><span>B</span></div>
            <div id="opc-1"></div>
        </button>
    </div> <!-- Cierra opciones-grid -->
</div> <!-- Cierra el contenedor principal si hace falta -->

            </div> <!-- Cierra opciones-grid -->
        </div> <!-- Cierra pergamino-magico -->
    </div> <!-- Cierra p-trivia -->

    <!-- PANTALLA DE RESULTADOS (FALTABA) -->
    <div id="p-res" class="overlay" style="display: none;">
        <div class="pergamino-magico">
            <span class="badge-cerro">Veredicto del Guardián</span>
            <h2 class="tit-xl" id="res-t"></h2>
            <div class="divisor-dorado"></div>
            <p class="txt-lg" id="res-x"></p>
            <div style="background: rgba(212, 155, 56, 0.15); border-left: 4px solid #d49b38; padding: 15px; border-radius: 8px; margin-bottom: 25px; text-align: left;">
                <strong style="color: #8a1414; font-family: 'Cinzel', serif;">📜 SABIDURÍA ANCESTRAL DE OAXACA:</strong>
                <p id="res-dato" style="font-size: 14px; color: #3b2210; margin-top: 5px;"></p>
            </div>
            <button class="btn-game" id="btn-cont">CONTINUAR EXPEDICIÓN</button>
        </div>
    </div>

    <!-- LIENZO DEL JUEGO (FALTABA) -->
    <canvas id="canvasChikon"></canvas>

<script>

    const cvs = document.getElementById("canvasChikon");
    const ctx = cvs.getContext("2d");
function ajustarPantalla() {
cvs.width = window.innerWidth;
cvs.height = window.innerHeight;
}
window.addEventListener("resize", ajustarPantalla);
ajustarPantalla();
let mx = cvs.width / 2;
let my = cvs.height / 2;
let hx = 300;
let hy = 300;
let encontrado = false;
let corriendo = false;
let pts = 0;
let vidas = 3;
let qAct = {};
let asustadoEfecto = 0;
let tiempo = 0;
const estrellas = Array.from({length: 90}, () => ({
x: Math.random() * 1920,
y: Math.random() * 650,
r: Math.random() * 2 + 0.5,
fase: Math.random() * Math.PI * 2
}));
const luciernagas = Array.from({length: 45}, () => ({
x: Math.random() * window.innerWidth,
y: Math.random() * window.innerHeight,
vx: (Math.random() - 0.5) * 1.1,
vy: (Math.random() - 0.5) * 1.1,
r: Math.random() * 2.8 + 1.5,
fase: Math.random() * Math.PI * 2
}));
const humoCopal = Array.from({length: 18}, () => ({
x: Math.random() * window.innerWidth,
y: window.innerHeight - Math.random() * 150,
r: Math.random() * 45 + 25,
vy: -Math.random() * 0.6 - 0.2,
alfa: Math.random() * 0.08
}));
let chispasCursor = new Array();
const monstruos = new Array(
{ x: 250, y: 200, vx: 3.2, vy: 2.3, icon: "💀", size: 36 },
{ x: 850, y: 450, vx: -2.8, vy: 3.1, icon: "👻", size: 36 },
{ x: 550, y: 180, vx: 3.8, vy: -2.5, icon: "🔥", size: 32 },
{ x: 950, y: 250, vx: -3.2, vy: -2.7, icon: "🦇", size: 32 },
{ x: 400, y: 500, vx: 2.6, vy: -3.0, icon: "🕯️", size: 30 }
);
const banco = new Array(
{
q: "¿Qué debes hacer antes de recolectar plantas sagradas o sembrar café en el cerro?",
ops: new Array("Pedir permiso y dejar ofrendas al Chikón", "Entrar corriendo sin avisar"),
c: 0,
dato: "En la cultura mazateca y de la Sierra Sur, los cerros tienen dueños espirituales. Pedir permiso garantiza buenas cosechas y protección."
},
{
q: "¿Qué ofrendas tradicionales prefiere el Chikón Tokosho?",
ops: new Array("Monedas modernas y aparatos de plástico", "Cacao, aguardiente, copal y velas de cera"),
c: 1,
dato: "El cacao se usa como símbolo de abundancia y moneda sagrada desde tiempos prehispánicos en los rituales oaxaqueños."
},
{
q: "¿Qué le ocurre a la sombra de quienes le faltan al respeto al cerro?",
ops: new Array("El Chikón la atrapa causando enfermedad de espanto", "Su sombra se duplica haciéndolos más fuertes"),
c: 0,
dato: "En Oaxaca, el espanto o susto es considerado una pérdida temporal del espíritu que solo puede curarse con limpias y rezos."
},
{
q: "¿Cuál es el nombre del cerro sagrado donde habita este guardián?",
ops: new Array("Cerro de la Calenda", "Cerro Tokosho (Cerro de la Adoración)"),
c: 1,
dato: "El Cerro de la Adoración se ubica en Huautla de Jiménez, Oaxaca, y es el centro espiritual más importante de la Sierra Mazateca."
},
{
q: "¿Bajo qué forma elegante suele manifestarse el Chikón en la noche?",
ops: new Array("Como un Charro Negro montado a caballo", "Como un águila gigante dorada"),
c: 0,
dato: "Las leyendas cuentan que el guardián viste traje de charro oscuro o blanco impecable para poner a prueba la humildad de los caminantes."
},
{
q: "¿Qué beneficio otorgan los hongos recolectados con respeto durante las veladas?",
ops: new Array("Sanar enfermedades del cuerpo y del espíritu", "Dar superpoderes físicos de velocidad"),
c: 0,
dato: "En la Sierra de Oaxaca se les llama Niños Santos y se utilizan exclusivamente en ceremonias nocturnas guiadas por sabios o curanderos."
},
{
q: "¿Qué elementos usan los chamanes y curanderos para limpiar el espanto?",
ops: new Array("Aparatos de sonido modernos", "Ramas de pirul, albahaca, huevos y copal sagrado"),
c: 1,
dato: "El humo blanco del copal actúa como puente entre el mundo terrenal y el espiritual, purificando la energía de las personas."
},
{
q: "¿Por qué el Charro Negro cuida celosamente los recursos del cerro?",
ops: new Array("Para proteger la naturaleza y el equilibrio de la vida", "Porque quiere ocultar un tesoro pirata"),
c: 0,
dato: "Estas leyendas funcionan como un código ecológico ancestral que evita la tala excesiva y la caza indiscriminada en los bosques oaxaqueños."
},
{
q: "¿A qué estado de la República Mexicana pertenece el místico cerro Tokosho?",
ops: new Array("A las montañas de Oaxaca", "A la península de Yucatán"),
c: 0,
dato: "Oaxaca es el estado con mayor diversidad biocultural de México, albergando 16 pueblos originarios y una enorme riqueza de leyendas."
},
{
q: "¿Qué valor fundamental nos enseña esta antigua leyenda oaxaqueña?",
ops: new Array("El respeto a la Madre Tierra y a los abuelos", "Que debemos explotar los bosques sin límite"),
c: 0,
dato: "Para los pueblos indígenas de Oaxaca, la tierra no pertenece al hombre, sino que el hombre pertenece a la tierra."
},
{
q: "¿Qué animales suelen custodiar las cuevas y entradas secretas del Chikón?",
ops: new Array("Coyotes y serpientes guardianas", "Osos polares y pingüinos"),
c: 0,
dato: "En la tradición oral de la Sierra, los animales del monte obedecen al guardián del cerro y avisan cuando alguien entra con malas intenciones."
},
{
q: "¿En qué momento del día se realizan las ceremonias de agradecimiento o veladas?",
ops: new Array("Durante el silencio de la noche hasta el amanecer", "Al mediodía bajo el sol intenso"),
c: 0,
dato: "Se realizan de noche porque el silencio permite escuchar la voz de la naturaleza y evitar distracciones del mundo exterior."
},
{
q: "¿Qué pasa si un cazador ambicioso intenta atrapar más animales de los que necesita?",
ops: new Array("El guardián lo desorienta en la niebla del cerro", "Recibe un premio en monedas de oro"),
c: 0,
dato: "Muchos relatos locales narran cómo los cazadores codiciosos caminan en círculos durante horas hasta que piden perdón al monte."
},
{
q: "¿Qué famosa sabedora oaxaqueña dio a conocer al mundo las tradiciones de Huautla?",
ops: new Array("María Sabina", "Frida Kahlo"),
c: 0,
dato: "María Sabina (1894-1985) fue una curandera mazateca reconocida mundialmente por sus cantos poéticos y su profundo conocimiento espiritual."
},
{
q: "¿Qué bebida ancestral hecha de cacao y maíz es indispensable en las fiestas y rituales?",
ops: new Array("El Tejate", "El refresco de cola"),
c: 0,
dato: "Conocido como la Bebida de los Dioses, el Tejate se prepara con maíz, cacao fermentado, hueso de mamey y flor de cacao."
},
{
q: "¿Cómo se debe entrar a una cueva o manantial sagrado en las comunidades de Oaxaca?",
ops: new Array("En silencio, con humildad y agradeciendo el agua", "Gritando y arrojando basura"),
c: 0,
dato: "Los manantiales son considerados venas de la Madre Tierra; contaminarlos se ve como una falta grave hacia toda la comunidad."
}
);
let preguntasDisponibles = new Array();
function obtenerPreguntaUnica() {
if (preguntasDisponibles.length === 0) {
preguntasDisponibles = banco.slice();
}
let idx = Math.floor(Math.random() * preguntasDisponibles.length);
let elegida = preguntasDisponibles.at(idx);
preguntasDisponibles.splice(idx, 1);
return elegida;
}
function actualizarHUD() {
document.getElementById("hud-pts").innerText = pts;
let corazones = "❤️".repeat(Math.max(0, vidas)) + "🖤".repeat(Math.max(0, 3 - vidas));
document.getElementById("hud-vidas").innerText = corazones;
}
window.onmousemove = (e) => {
mx = e.clientX;
my = e.clientY;
if (corriendo) {
for (let k = 0; k < 2; k++) {
chispasCursor.push({
x: mx + (Math.random() - 0.5) * 16,
y: my + (Math.random() - 0.5) * 16,
vx: (Math.random() - 0.5) * 1.8,
vy: -Math.random() * 1.8 - 0.5,
vida: 1.0,
r: Math.random() * 3.5 + 1.5
});
}
}
};
function iniciar(modo) {
if (modo === 3) {
pts = 0;
vidas = 3;
actualizarHUD();
}
document.getElementById(modo === 1 ? "p-inicio" : "p-res").style.display = "none";
hx = Math.random() * (cvs.width - 240) + 120;
hy = Math.random() * (cvs.height - 240) + 120;
encontrado = false;
corriendo = true;
if (modo === 1) {
requestAnimationFrame(loop);
}
}
function evaluar(opc) {
document.getElementById("p-trivia").style.display = "none";
const t = document.getElementById("res-t");
const x = document.getElementById("res-x");
const d = document.getElementById("res-dato");
const btn = document.getElementById("btn-cont");
btn.onclick = () => iniciar(2);
btn.innerText = "CONTINUAR EXPEDICIÓN";
if (opc === qAct.c) {
pts += 20;
t.innerText = "🏆 TRIBUTO ACEPTADO";
t.style.color = "#2e7d32";
x.innerText = "¡Excelente! Demuestras respeto y sabiduría sobre el cerro Tokosho. (+20 Sabiduría)";
} else {
pts = Math.max(0, pts - 10);
t.innerText = "🚨 ADVERTENCIA DEL GUARDIÁN";
t.style.color = "#9e1919";
x.innerText = "¡Respuesta incorrecta! Recuerda honrar las tradiciones de nuestros abuelos. (-10 Sabiduría)";
}
d.innerText = qAct.dato;
actualizarHUD();
document.getElementById("p-res").style.display = "flex";
}
function dibujarPaisajeOaxaca(iluminado) {
let w = cvs.width;
let h = cvs.height;
let cielo = ctx.createLinearGradient(0, 0, 0, h);
if (iluminado) {
cielo.addColorStop(0, "#1e122b");
cielo.addColorStop(0.55, "#361e14");
cielo.addColorStop(1, "#170c05");
} else {
cielo.addColorStop(0, "#08040b");
cielo.addColorStop(1, "#040201");
}
ctx.fillStyle = cielo;
ctx.fillRect(0, 0, w, h);
estrellas.forEach(e => {
if (e.x < w && e.y < h * 0.7) {
let brillo = 0.3 + Math.sin(tiempo * 0.05 + e.fase) * 0.3;
let opacidad = iluminado ? (brillo + 0.35) : (brillo * 0.35);
ctx.fillStyle = "rgba(255, 230, 150, " + opacidad + ")";
ctx.beginPath();
ctx.arc(e.x, e.y, e.r, 0, Math.PI * 2);
ctx.fill();
}
});
if (iluminado) {
ctx.save();
ctx.shadowBlur = 40;
ctx.shadowColor = "#f2be5c";
ctx.fillStyle = "#fdf3dc";
ctx.beginPath();
ctx.arc(w * 0.85, h * 0.18, 42, 0, Math.PI * 2);
ctx.fill();
ctx.restore();
}
ctx.fillStyle = iluminado ? "#26150a" : "#0c0603";
ctx.beginPath();
ctx.moveTo(0, h * 0.82);
ctx.lineTo(w * 0.18, h * 0.48);
ctx.lineTo(w * 0.38, h * 0.70);
ctx.lineTo(w * 0.58, h * 0.42);
ctx.lineTo(w * 0.78, h * 0.66);
ctx.lineTo(w * 0.94, h * 0.50);
ctx.lineTo(w, h * 0.62);
ctx.lineTo(w, h);
ctx.lineTo(0, h);
ctx.fill();
let pasoArbol = 140;
for (let ax = 70; ax < w; ax += pasoArbol) {
ctx.fillStyle = iluminado ? "#170c05" : "#060301";
ctx.beginPath();
ctx.moveTo(ax, h - 190);
ctx.lineTo(ax - 42, h - 45);
ctx.lineTo(ax + 42, h - 45);
ctx.fill();
ctx.beginPath();
ctx.moveTo(ax, h - 240);
ctx.lineTo(ax - 32, h - 110);
ctx.lineTo(ax + 32, h - 110);
ctx.fill();
}
ctx.fillStyle = iluminado ? "#120903" : "#040201";
ctx.fillRect(0, h - 50, w, 50);
}
function loop() {
tiempo++;
ctx.save();
if (asustadoEfecto > 0) {
let shakeX = (Math.random() - 0.5) * 14;
let shakeY = (Math.random() - 0.5) * 14;
ctx.translate(shakeX, shakeY);
}
dibujarPaisajeOaxaca(false);
if (corriendo) {
monstruos.forEach(m => {
m.x += m.vx;
m.y += m.vy;
if (m.x < 60 || m.x > cvs.width - 60) m.vx *= -1;
if (m.y < 90 || m.y > cvs.height - 70) m.vy *= -1;
});
ctx.save();
let radioLuz = 155 + Math.sin(tiempo * 0.1) * 6;
ctx.beginPath();
ctx.arc(mx, my, radioLuz, 0, Math.PI * 2);
ctx.clip();
dibujarPaisajeOaxaca(true);
let g = ctx.createRadialGradient(mx, my, 15, mx, my, radioLuz);
g.addColorStop(0, "rgba(255, 220, 120, 0.45)");
g.addColorStop(0.6, "rgba(212, 155, 56, 0.22)");
g.addColorStop(1, "rgba(26, 15, 8, 0)");
ctx.fillStyle = g;
ctx.fillRect(0, 0, cvs.width, cvs.height);
ctx.save();
let pulsoHongo = 18 + Math.sin(tiempo * 0.15) * 10;
ctx.shadowBlur = pulsoHongo;
ctx.shadowColor = "#ffd166";
ctx.font = "42px sans-serif";
ctx.fillText("🍄", hx - 21, hy + 14);
ctx.restore();
monstruos.forEach(m => {
ctx.save();
ctx.shadowBlur = 18;
ctx.shadowColor = "#ff4d4d";
ctx.font = m.size + "px sans-serif";
ctx.fillText(m.icon, m.x - 18, m.y + 12);
ctx.restore();
let distMonstruo = Math.hypot(mx - m.x, my - m.y);
if (distMonstruo < 120 && asustadoEfecto === 0) {
asustadoEfecto = 25;
vidas--;
actualizarHUD();
if (vidas <= 0) {
corriendo = false;
const t = document.getElementById("res-t");
const x = document.getElementById("res-x");
const d = document.getElementById("res-dato");
const btn = document.getElementById("btn-cont");
t.innerText = "💀 ESPANTO DEL CERRO";
t.style.color = "#9e1919";
x.innerText = "Los espíritus oscuros apagaron tu antorcha. ¡Inténtalo de nuevo y mantente alerta!";
d.innerText = "En las montañas de Oaxaca se recomienda caminar con respeto y nunca perder la calma en la niebla nocturna.";
btn.innerText = "🔄 VOLVER A INTENTAR";
btn.onclick = () => iniciar(3);
document.getElementById("p-res").style.display = "flex";
}
}
});
ctx.restore();
ctx.strokeStyle = "rgba(242, 190, 92, 0.25)";
ctx.lineWidth = 2;
ctx.beginPath();
ctx.arc(mx, my, radioLuz, 0, Math.PI * 2);
ctx.stroke();
if (!encontrado && Math.hypot(mx - hx, my - hy) < 45) {
encontrado = true;
corriendo = false;
qAct = obtenerPreguntaUnica();
document.getElementById("q-txt").innerText = qAct.q;
document.getElementById("opc-0").innerText = qAct.ops.at(0);
document.getElementById("opc-1").innerText = qAct.ops.at(1);
document.getElementById("p-trivia").style.display = "flex";
}
}
humoCopal.forEach(h => {
h.y += h.vy;
if (h.y < cvs.height * 0.4) {
h.y = cvs.height;
h.x = Math.random() * cvs.width;
}
ctx.fillStyle = "rgba(245, 232, 206, " + h.alfa + ")";
ctx.beginPath();
ctx.arc(h.x, h.y, h.r, 0, Math.PI * 2);
ctx.fill();
});
luciernagas.forEach(l => {
l.x += l.vx;
l.y += l.vy;
if (l.x < 0 || l.x > cvs.width) l.vx *= -1;
if (l.y < 0 || l.y > cvs.height) l.vy *= -1;
let alfa = 0.4 + Math.sin(tiempo * 0.08 + l.fase) * 0.4;
ctx.save();
ctx.shadowBlur = 12;
ctx.shadowColor = "#ffd166";
ctx.fillStyle = "rgba(255, 215, 100, " + alfa + ")";
ctx.beginPath();
ctx.arc(l.x, l.y, l.r, 0, Math.PI * 2);
ctx.fill();
ctx.restore();
});
for (let i = chispasCursor.length - 1; i >= 0; i--) {
let c = chispasCursor.at(i);
c.x += c.vx;
c.y += c.vy;
c.vida -= 0.028;
if (c.vida <= 0) {
chispasCursor.splice(i, 1);
} else {
ctx.fillStyle = "rgba(255, 200, 80, " + c.vida + ")";
ctx.beginPath();
ctx.arc(c.x, c.y, c.r * c.vida, 0, Math.PI * 2);
ctx.fill();
}
}
if (asustadoEfecto > 0) {
let alfaRojo = (asustadoEfecto / 25) * 0.45;
ctx.fillStyle = "rgba(180, 20, 20, " + alfaRojo + ")";
ctx.fillRect(0, 0, cvs.width, cvs.height);
asustadoEfecto--;
}
ctx.save();
ctx.shadowBlur = 25;
ctx.shadowColor = "#ff9900";
ctx.fillStyle = "#fff3b0";
ctx.beginPath();
ctx.arc(mx, my, 7, 0, Math.PI * 2);
ctx.fill();
ctx.restore();
ctx.restore();
requestAnimationFrame(loop);
}

</script>
</body>
</html>
