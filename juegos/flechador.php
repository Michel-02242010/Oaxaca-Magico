<?php
session_start();
$nombre = isset($_SESSION['alumno_nombre']) ? $_SESSION['alumno_nombre'] : "Explorador";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>El Flechador del Sol - La Mixteca</title>
    <link rel="preconnect" href="https://googleapis.com">
    <link rel="preconnect" href="https://gstatic.com" crossorigin>
    <link href="https://googleapis.com" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            background-color: #140803;
            background-image: radial-gradient(circle at 50% 10%, #3a1a0a 0%, #160903 60%, #0a0301 100%);
            color: #f3e5d8;
            font-family: 'Montserrat', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px 22px;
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

        .layout-batalla {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 1220px;
            height: 560px;
            display: grid;
            grid-template-columns: 270px 1fr;
            gap: 16px;
        }

        @media (max-width: 880px) {
            .layout-batalla {
                grid-template-columns: 1fr;
                height: auto;
            }
        }

        .columna-mando {
            background: linear-gradient(175deg, rgba(46, 22, 10, 0.92) 0%, rgba(20, 9, 4, 0.96) 100%);
            border: 1.5px solid #b87a3d;
            border-radius: 16px;
            padding: 20px 18px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-shadow: 0 20px 55px rgba(0, 0, 0, 0.9);
        }

        .etiqueta-codice {
            font-family: 'Cinzel', serif;
            font-size: 10.5px;
            letter-spacing: 2.4px;
            color: #e6b873;
            text-transform: uppercase;
            margin-bottom: 6px;
            display: block;
            font-weight: 700;
        }

        .titulo-lateral {
            font-family: 'Cinzel', serif;
            color: #ffd166;
            font-size: 21px;
            font-weight: 800;
            letter-spacing: 1.8px;
            line-height: 1.25;
            margin-bottom: 6px;
            text-shadow: 0 2px 12px rgba(255, 209, 102, 0.35);
        }

        .sub-lateral {
            font-size: 12px;
            color: #d6c3b0;
            margin-bottom: 16px;
            padding-bottom: 12px;
            border-bottom: 1px solid rgba(184, 122, 61, 0.3);
        }

        .bloque-stat {
            background: rgba(15, 6, 2, 0.75);
            border: 1px solid #8c5828;
            border-radius: 10px;
            padding: 11px 14px;
            margin-bottom: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .stat-label {
            font-size: 12px;
            color: #d6c3b0;
            font-weight: 600;
        }

        .stat-valor {
            font-family: 'Cinzel', serif;
            font-size: 15px;
            font-weight: 800;
            color: #ffd166;
        }

        .indicador-viento {
            background: rgba(27, 56, 45, 0.55);
            border: 1px solid #6ee7b7;
            border-radius: 10px;
            padding: 10px 12px;
            text-align: center;
            margin-top: 6px;
        }

        .viento-titulo {
            font-family: 'Cinzel', serif;
            font-size: 10.5px;
            color: #6ee7b7;
            letter-spacing: 1.5px;
            margin-bottom: 3px;
        }

        .viento-valor {
            font-size: 13px;
            font-weight: 700;
            color: #ffffff;
        }

        .acciones-laterales {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .campo-mixteca {
            position: relative;
            border-radius: 16px;
            overflow: hidden;
            border: 1.5px solid #c98842;
            box-shadow: 0 22px 65px rgba(0, 0, 0, 0.95), 0 0 35px rgba(255, 209, 102, 0.14);
            background: #1a0b04;
            min-height: 460px;
        }

        canvas#canvasFlechador {
            width: 100%;
            height: 100%;
            display: block;
            cursor: crosshair;
            touch-action: none;
        }

        .pantalla-overlay {
            position: fixed;
            inset: 0;
            background: rgba(12, 5, 2, 0.94);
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

        .codice-arco {
            background: linear-gradient(160deg, #2b1408 0%, #170903 100%);
            border: 1.5px solid #d4954a;
            border-radius: 18px;
            padding: 28px 34px;
            max-width: 820px;
            width: 100%;
            box-shadow: 0 28px 75px rgba(0, 0, 0, 0.95);
        }

        .box-titulo {
            font-family: 'Cinzel', serif;
            color: #ffd166;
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
            margin-bottom: 18px;
        }

        .diagrama-tiro {
            width: 100%;
            height: 110px;
            background: linear-gradient(90deg, #160903 0%, #381b0b 50%, #160903 100%);
            border: 1px solid #9c6631;
            border-radius: 12px;
            margin-bottom: 20px;
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: space-around;
            padding: 0 30px;
        }

        .paso-diagrama {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 6px;
            z-index: 2;
        }

        .circulo-paso {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: #241107;
            border: 2px solid #ffd166;
            color: #ffd166;
            font-family: 'Cinzel', serif;
            font-weight: 800;
            font-size: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 0 15px rgba(255, 209, 102, 0.35);
        }

        .texto-diagrama {
            font-size: 12px;
            font-weight: 600;
            color: #f3e5d8;
            max-width: 190px;
        }

        .linea-parabola {
            position: absolute;
            top: 25px;
            left: 15%;
            right: 15%;
            height: 50px;
            border-top: 2px dashed rgba(255, 209, 102, 0.45);
            border-radius: 50%;
            pointer-events: none;
        }

        .modal-enigma {
            background: linear-gradient(160deg, #2b1408 0%, #1a0b04 100%);
            border: 1.5px solid #d4954a;
            border-radius: 16px;
            padding: 30px 36px;
            max-width: 680px;
            width: 100%;
            box-shadow: 0 25px 70px rgba(0, 0, 0, 0.95);
            text-align: center;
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

        .caja-dato-curioso {
            background: #241107;
            border: 1px solid #b87a3d;
            border-left: 4px solid #ffd166;
            border-radius: 8px;
            padding: 16px 20px;
            margin: 16px 0 22px 0;
            font-size: 14px;
            color: #f3e5d8;
            text-align: left;
            line-height: 1.6;
        }

        .btn-codice {
            position: relative;
            overflow: hidden;
            padding: 12px 24px;
            font-family: 'Montserrat', sans-serif;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            background: linear-gradient(180deg, #5c2b10 0%, #3d1b09 100%);
            color: #f3e5d8;
            border: 1px solid #d4954a;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.2s ease;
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
background: rgba(24, 11, 5, 0.9);
border-color: #9c6631;
color: #e8dccf;
padding: 10px 14px;
font-size: 11px;
width: 100%;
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
const nombreJugador = "<?= htmlspecialchars($nombre) ?>";
function crearEl(tag, clase, texto, padre) {
const el = document.createElement(tag);
if (clase) el.className = clase;
if (texto !== undefined && texto !== null) el.textContent = texto;
if (padre) padre.appendChild(el);
return el;
}
const pFondo = crearEl("canvas", "", null, document.body);
pFondo.id = "particulas-fondo";
const layout = crearEl("div", "layout-batalla", null, document.body);
const colMando = crearEl("div", "columna-mando", null, layout);
const topMando = crearEl("div", "", null, colMando);
crearEl("span", "etiqueta-codice", "La Mixteca - Mito Ancestral", topMando);
crearEl("h1", "titulo-lateral", "EL FLECHADOR DEL SOL", topMando);
crearEl("p", "sub-lateral", "Guerrero Dzahuindanda vs El Astro Rey", topMando);
const stGuerrero = crearEl("div", "bloque-stat", null, topMando);
crearEl("span", "stat-label", "Arquero:", stGuerrero);
crearEl("span", "stat-valor", nombreJugador, stGuerrero);
const stImpactos = crearEl("div", "bloque-stat", null, topMando);
crearEl("span", "stat-label", "Flechazos al Sol:", stImpactos);
const hudImpactos = crearEl("span", "stat-valor", "0 / 5", stImpactos);
const stEscudos = crearEl("div", "bloque-stat", null, topMando);
crearEl("span", "stat-label", "Escudos Mixtecos:", stEscudos);
const hudVidas = crearEl("span", "stat-valor", "3", stEscudos);
const stPuntos = crearEl("div", "bloque-stat", null, topMando);
crearEl("span", "stat-label", "Sabiduria:", stPuntos);
const hudPts = crearEl("span", "stat-valor", "0 pts", stPuntos);
const boxViento = crearEl("div", "indicador-viento", null, topMando);
crearEl("div", "viento-titulo", "VIENTO DE LA MIXTECA", boxViento);
const hudViento = crearEl("div", "viento-valor", "Calma (0)", boxViento);
const accLat = crearEl("div", "acciones-laterales", null, colMando);
const btnInstrucciones = crearEl("button", "btn-codice btn-secundario", "INSTRUCCIONES DE TIRO", accLat);
const btnNuevoViento = crearEl("button", "btn-codice btn-secundario", "CAMBIAR POSICION DEL SOL", accLat);
const btnMapa = crearEl("button", "btn-codice btn-secundario", "SALIR AL MAPA", accLat);
const campo = crearEl("div", "campo-mixteca", null, layout);
const cvs = crearEl("canvas", "", null, campo);
cvs.id = "canvasFlechador";
cvs.width = 920;
cvs.height = 560;
const ctx = cvs.getContext("2d");
const pantInicio = crearEl("div", "pantalla-overlay", null, document.body);
const codiceArco = crearEl("div", "codice-arco", null, pantInicio);
crearEl("span", "etiqueta-codice", "La Mixteca - Oaxaca Magico", codiceArco);
crearEl("div", "box-titulo", "EL DUELO DE DZAHUINDANDA CONTRA EL SOL", codiceArco);
crearEl("div", "box-texto", "Bienvenido " + nombreJugador + ". El valiente guerrero mixteco Dzahuindanda reto al Sol al atardecer para conquistar la tierra de sus antepasados. Domina el arco sagrado:", codiceArco);
const diagrama = crearEl("div", "diagrama-tiro", null, codiceArco);
crearEl("div", "linea-parabola", null, diagrama);
const d1 = crearEl("div", "paso-diagrama", null, diagrama);
crearEl("div", "circulo-paso", "1", d1);
crearEl("div", "texto-diagrama", "Manten presionado el clic (o toca) y arrastra para tensar la cuerda del arco.", d1);
const d2 = crearEl("div", "paso-diagrama", null, diagrama);
crearEl("div", "circulo-paso", "2", d2);
crearEl("div", "texto-diagrama", "Observa la linea punteada de trayectoria y compensa la fuerza del viento.", d2);
const d3 = crearEl("div", "paso-diagrama", null, diagrama);
crearEl("div", "circulo-paso", "3", d3);
crearEl("div", "texto-diagrama", "Suelta para disparar tu flecha dorada al Sol y responde el enigma mixteco.", d3);
const btnIniciar = crearEl("button", "btn-codice btn-pulso", "TENSAR EL ARCO SAGRADO", codiceArco);
const pantPreg = crearEl("div", "pantalla-overlay", null, document.body);
pantPreg.style.display = "none";
const modalPreg = crearEl("div", "modal-enigma", null, pantPreg);
crearEl("span", "etiqueta-codice", "Impacto Directo en el Astro Rey", modalPreg);
crearEl("div", "box-titulo", "RETO DE LA MIXTECA", modalPreg);
const textoPregunta = crearEl("div", "pregunta-modal", "", modalPreg);
const opcionesBox = crearEl("div", "opciones-stack", null, modalPreg);
const btnOpc0 = crearEl("button", "btn-codice", "Opcion 1", opcionesBox);
const btnOpc1 = crearEl("button", "btn-codice", "Opcion 2", opcionesBox);
const pantRes = crearEl("div", "pantalla-overlay", null, document.body);
pantRes.style.display = "none";
const modalRes = crearEl("div", "modal-enigma", null, pantRes);
const resTitulo = crearEl("div", "box-titulo", "FLECHAZO EVALUADO", modalRes);
const resDato = crearEl("div", "caja-dato-curioso", "", modalRes);
const btnContinuar = crearEl("button", "btn-codice btn-pulso", "CONTINUAR BATALLA", modalRes);
function tocarSonido(tipo) {
try {
const audioCtx = new (window.AudioContext || window.webkitAudioContext)();
const osc = audioCtx.createOscillator();
const gain = audioCtx.createGain();
osc.connect(gain);
gain.connect(audioCtx.destination);
if (tipo === 'flecha') {
osc.type = 'triangle';
osc.frequency.setValueAtTime(520, audioCtx.currentTime);
osc.frequency.exponentialRampToValueAtTime(180, audioCtx.currentTime + 0.18);
gain.gain.setValueAtTime(0.12, audioCtx.currentTime);
gain.gain.exponentialRampToValueAtTime(0.001, audioCtx.currentTime + 0.19);
osc.start(); osc.stop(audioCtx.currentTime + 0.19);
} else if (tipo === 'ok') {
osc.type = 'sine';
osc.frequency.setValueAtTime(523.25, audioCtx.currentTime);
osc.frequency.setValueAtTime(659.25, audioCtx.currentTime + 0.12);
osc.frequency.setValueAtTime(783.99, audioCtx.currentTime + 0.24);
osc.frequency.setValueAtTime(1046.5, audioCtx.currentTime + 0.36);
gain.gain.setValueAtTime(0.15, audioCtx.currentTime);
gain.gain.exponentialRampToValueAtTime(0.001, audioCtx.currentTime + 0.55);
osc.start(); osc.stop(audioCtx.currentTime + 0.55);
} else {
osc.type = 'sawtooth';
osc.frequency.setValueAtTime(150, audioCtx.currentTime);
osc.frequency.linearRampToValueAtTime(75, audioCtx.currentTime + 0.35);
gain.gain.setValueAtTime(0.14, audioCtx.currentTime);
gain.gain.exponentialRampToValueAtTime(0.001, audioCtx.currentTime + 0.36);
osc.start(); osc.stop(audioCtx.currentTime + 0.36);
}
} catch (e) {}
}
const bancoMixteca = new Array(
{
q: "Como se llamaba el valiente guerrero mixteco que reto al Sol en la leyenda?",
ops: new Array("Dzahuindanda", "Cosijoeza"),
correcta: 0,
dato: "Mito Mixteco: Dzahuindanda, el Flechador del Sol, lucho todo el dia lanzando sus flechas hasta herir al astro rey cuando este caia en el horizonte."
},
{
q: "Por que motivo peleo el guerrero mixteco contra el Sol segun el mito?",
ops: new Array("Para reclamar la tierra donde habitaran los mixtecos", "Para apagar las estrellas de la noche"),
correcta: 0,
dato: "Origen de un Pueblo: Al ver que el Sol era el dueno de las montanas y valles de la Mixteca, el guerrero lo reto en duelo para ganar un hogar para su pueblo."
},
{
q: "Que representan las nubes tenidas de rojo y naranja al atardecer en la Mixteca?",
ops: new Array("La sangre del Sol herido por las flechas sagradas", "El humo de fogatas lejanas"),
correcta: 0,
dato: "Simbolismo Cosmico: Cuando el Sol cayo vencido tras los cerros al atardecer, los cielos se tineron de carmesi, dando origen al pueblo 'Nuu Savi' (Pueblo de la Lluvia)."
},
{
q: "Como se autodenomina el pueblo mixteco en su propia lengua ('Nuu Savi')?",
ops: new Array("Pueblo de la Lluvia", "Hijos del Desierto"),
correcta: 0,
dato: "Identidad Ancestral: Nuu Savi significa 'Pueblo de la Lluvia' o 'Nacion de las Nubes', reflejando su profunda conexion con las montanas altas de Oaxaca."
},
{
q: "En que momento del dia logro el Flechador vencer finalmente al Sol?",
ops: new Array("Al atardecer, cuando el Sol descendia cansado", "Al amanecer, cuando recien salia"),
correcta: 0,
dato: "Estrategia del Guerrero: Tras combatir desde el mediodia esquivando los rayos ardientes, Dzahuindanda aprovecho el ocaso para lanzar su flecha certera."
},
{
q: "Que arma sagrada utilizo el guerrero mixteco para derrotar al astro rey?",
ops: new Array("Un arco y flechas sagradas", "Una lanza de hielo"),
correcta: 0,
dato: "Emblema Mixteco: El Flechador del Sol es uno de los simbolos culturales mas importantes de la Mixteca oaxaquena y aparece en monumentos y codices."
},
{
q: "Que tipo de libros pintados a mano sobre piel de venado crearon los antiguos mixtecos?",
ops: new Array("Codices prehispanicos", "Pergaminos egipcios"),
correcta: 0,
dato: "Arte e Historia: Los codices mixtecos narran genealogias de reyes, batallas y mitos sagrados de la region."
},
{
q: "Que famoso baile de la Mixteca Oaxaquena se ejecuta con gran fuerza en la Guelaguetza?",
ops: new Array("El Jarabe Mixteco", "La Danza del Venado"),
correcta: 0,
dato: "Tradicion Viva: El Jarabe Mixteco es acompanado por la 'Cancion Mixteca', compuesta en Huajuapan de Leon."
},
{
q: "Que ciudades son dos de los principales centros historicos y culturales de la Mixteca?",
ops: new Array("Huajuapan de Leon y Tlaxiaco", "Salina Cruz y Puerto Angel"),
correcta: 0,
dato: "Mapa Regional: La Mixteca se divide en Mixteca Alta, Mixteca Baja y Mixteca de la Costa, abarcando ciudades como Tlaxiaco, Huajuapan y Teposcolula."
},
{
q: "Que artesania tradicional tejen las manos mixtecas con palma en la region?",
ops: new Array("Sombreros, petates y tenates de palma", "Jarrones de vidrio soplado"),
correcta: 0,
dato: "Oficio Ancestral: En pueblos como Tlaxiaco y Chigmecatitlan, las familias tejen finas piezas de palma desde tiempos prehispanicos."
},
{
q: "Que paisaje geografico caracteriza a la region de La Mixteca en Oaxaca?",
ops: new Array("Grandes cadenas montanosas, canadas y nubes bajas", "Islas volcanicas en medio del oceano"),
correcta: 0,
dato: "Geografia de Oaxaca: Sus altas montanas hacen que las nubes parezcan tocar la tierra, inspirando su nombre en lengua mixteca."
},
{
q: "Que gran leccion transmite el mito del Flechador del Sol a las nuevas generaciones?",
ops: new Array("La valentia y perseverancia para defender nuestra tierra", "Rendirnos ante el primer obstaculo"),
correcta: 0,
dato: "Espiritu Mixteco: La historia recuerda que con coraje y determinacion incluso los retos mas grandes pueden superarse."
}
);
let indicesDisponibles = [];
let preguntaActiva = {};
let puntos = 0;
let aciertos = 0;
let vidas = 3;
let juegoActivo = false;
let t = 0;
const arquero = { x: 115, y: 465 };
const sol = {
x: 760,
y: 170,
baseX: 760,
baseY: 180,
r: 44,
fase: 0
};
let tensando = false;
let mouseX = 300;
let mouseY = 300;
let anguloTiro = -0.5;
let potenciaTiro = 14;
let vientoX = 0;
let flechas = [];
let llamaradas = [];
let particulas = [];
function obtenerPreguntaSinRepetir() {
if (indicesDisponibles.length === 0) {
for (let i = 0; i < bancoMixteca.length; i++) {
indicesDisponibles.push(i);
}
}
const pos = Math.floor(Math.random() * indicesDisponibles.length);
const idx = indicesDisponibles.splice(pos, 1)[0];
return bancoMixteca[idx];
}
function actualizarViento() {
vientoX = Number(((Math.random() - 0.5) * 0.16).toFixed(3));
if (Math.abs(vientoX) < 0.015) {
hudViento.textContent = "Calma (0)";
} else if (vientoX > 0) {
hudViento.textContent = "A favor -> +" + Math.round(vientoX * 100);
} else {
hudViento.textContent = "En contra <- " + Math.round(vientoX * 100);
}
}
function lanzarParticulas(x, y, color) {
for (let i = 0; i < 28; i++) {
particulas.push({
x: x,
y: y,
vx: (Math.random() - 0.5) * 8,
vy: (Math.random() - 0.5) * 8,
r: Math.random() * 4.5 + 1.5,
vida: 1,
color: color
});
}
}
function obtenerPosCanvas(clientX, clientY) {
const rect = cvs.getBoundingClientRect();
const scaleX = cvs.width / rect.width;
const scaleY = cvs.height / rect.height;
return {
x: (clientX - rect.left) * scaleX,
y: (clientY - rect.top) * scaleY
};
}
function calcularApuntado(mx, my) {
const dx = mx - arquero.x;
const dy = my - arquero.y;
let ang = Math.atan2(dy, dx);
if (ang > -0.1) ang = -0.1;
if (ang < -1.42) ang = -1.42;
anguloTiro = ang;
const dist = Math.hypot(dx, dy);
potenciaTiro = Math.max(10, Math.min(24, dist * 0.055));
}
cvs.addEventListener("mousedown", e => {
if (!juegoActivo) return;
tensando = true;
const pos = obtenerPosCanvas(e.clientX, e.clientY);
calcularApuntado(pos.x, pos.y);
});
window.addEventListener("mousemove", e => {
if (!juegoActivo) return;
const pos = obtenerPosCanvas(e.clientX, e.clientY);
mouseX = pos.x;
mouseY = pos.y;
if (tensando) {
calcularApuntado(mouseX, mouseY);
}
});
window.addEventListener("mouseup", () => {
if (!juegoActivo || !tensando) return;
tensando = false;
dispararFlecha();
});
cvs.addEventListener("touchstart", e => {
e.preventDefault();
if (!juegoActivo) return;
tensando = true;
const pos = obtenerPosCanvas(e.touches[0].clientX, e.touches[0].clientY);
calcularApuntado(pos.x, pos.y);
}, { passive: false });
cvs.addEventListener("touchmove", e => {
e.preventDefault();
if (!juegoActivo || !tensando) return;
const pos = obtenerPosCanvas(e.touches[0].clientX, e.touches[0].clientY);
calcularApuntado(pos.x, pos.y);
}, { passive: false });
cvs.addEventListener("touchend", () => {
if (!juegoActivo || !tensando) return;
tensando = false;
dispararFlecha();
});
function dispararFlecha() {
if (flechas.length >= 2) return;
tocarSonido('flecha');
flechas.push({
x: arquero.x + Math.cos(anguloTiro) * 32,
y: arquero.y + Math.sin(anguloTiro) * 32,
vx: Math.cos(anguloTiro) * potenciaTiro,
vy: Math.sin(anguloTiro) * potenciaTiro,
estela: []
});
}
function iniciarDuelo() {
tocarSonido('ok');
pantInicio.style.display = "none";
vidas = 3;
puntos = 0;
aciertos = 0;
hudVidas.textContent = "3";
hudPts.textContent = "0 pts";
hudImpactos.textContent = "0 / 5";
flechas = [];
llamaradas = [];
actualizarViento();
juegoActivo = true;
}
function abrirPreguntaSol() {
juegoActivo = false;
flechas = [];
llamaradas = [];
tocarSonido('ok');
lanzarParticulas(sol.x, sol.y, "#ffd166");
preguntaActiva = obtenerPreguntaSinRepetir();
textoPregunta.textContent = preguntaActiva.q;
const invertir = Math.random() > 0.5;
if (invertir) {
btnOpc0.textContent = preguntaActiva.ops[1];
btnOpc0.dataset.ok = "0";
btnOpc1.textContent = preguntaActiva.ops[0];
btnOpc1.dataset.ok = "1";
} else {
btnOpc0.textContent = preguntaActiva.ops[0];
btnOpc0.dataset.ok = "1";
btnOpc1.textContent = preguntaActiva.ops[1];
btnOpc1.dataset.ok = "0";
}
pantPreg.style.display = "flex";
}
function evaluarRespuesta(esCorrecta) {
pantPreg.style.display = "none";
if (esCorrecta) {
tocarSonido('ok');
aciertos++;
puntos += 30;
hudImpactos.textContent = aciertos + " / 5";
hudPts.textContent = puntos + " pts";
resTitulo.textContent = "FLECHAZO CERTERO AL SOL (+30 PTS)";
resTitulo.style.color = "#6ee7b7";
resDato.textContent = preguntaActiva.dato;
} else {
tocarSonido('err');
vidas--;
hudVidas.textContent = vidas;
campo.classList.add("flash-dano");
setTimeout(() => campo.classList.remove("flash-dano"), 450);
resTitulo.textContent = "EL SOL RECUPERO SU FUERZA (-1 ESCUDO)";
resTitulo.style.color = "#ff8fa3";
resDato.textContent = "Repaso Mixteco: " + preguntaActiva.dato;
}
if (vidas <= 0) {
resTitulo.textContent = "EL FUEGO SOLAR TE VENCIO";
resTitulo.style.color = "#ff4d6d";
resDato.textContent = "Se agotaron tus escudos mixtecos. Reuniste " + puntos + " puntos de sabiduria. " + preguntaActiva.dato;
btnContinuar.textContent = "REINTENTAR DUELO";
btnContinuar.onclick = () => {
pantRes.style.display = "none";
iniciarDuelo();
};
} else if (aciertos >= 5) {
resTitulo.textContent = "HEROE DE LA NACION DE LAS NUBES";
resTitulo.style.color = "#ffd166";
resDato.textContent = "Has vencido al Sol al atardecer con 5 flechazos sagrados y reunido " + puntos + " puntos de sabiduria.";
btnContinuar.textContent = "JUGAR DE NUEVO";
btnContinuar.onclick = () => {
pantRes.style.display = "none";
iniciarDuelo();
};
} else {
btnContinuar.textContent = "CONTINUAR DUELO";
btnContinuar.onclick = () => {
pantRes.style.display = "none";
actualizarViento();
juegoActivo = true;
};
}
pantRes.style.display = "flex";
}
btnOpc0.onclick = () => evaluarRespuesta(btnOpc0.dataset.ok === "1");
btnOpc1.onclick = () => evaluarRespuesta(btnOpc1.dataset.ok === "1");
function dibujarGuerreroMixteco(x, y, angulo, tension) {
ctx.save();
ctx.translate(x, y);
ctx.fillStyle = "#2b1408";
ctx.strokeStyle = "#b87a3d";
ctx.lineWidth = 2;
ctx.beginPath();
ctx.moveTo(-45, 55);
ctx.lineTo(-30, 15);
ctx.lineTo(30, 15);
ctx.lineTo(45, 55);
ctx.closePath();
ctx.fill();
ctx.stroke();
ctx.fillStyle = "#8f143b";
ctx.beginPath();
ctx.moveTo(-12, 15);
ctx.lineTo(12, 15);
ctx.lineTo(8, -18);
ctx.lineTo(-8, -18);
ctx.closePath();
ctx.fill();
ctx.fillStyle = "#e0a97d";
ctx.beginPath();
ctx.arc(0, -28, 9, 0, Math.PI * 2);
ctx.fill();
ctx.fillStyle = "#6ee7b7";
ctx.beginPath();
ctx.moveTo(-2, -36);
ctx.lineTo(-16, -50);
ctx.lineTo(2, -42);
ctx.closePath();
ctx.fill();
ctx.rotate(angulo);
ctx.strokeStyle = "#ffd166";
ctx.lineWidth = 3.5;
ctx.beginPath();
ctx.arc(10, 0, 28, -Math.PI / 2.3, Math.PI / 2.3);
ctx.stroke();
let retroceso = tension ? -(potenciaTiro - 10) * 1.1 : 0;
ctx.strokeStyle = "#fff8eb";
ctx.lineWidth = 1.5;
ctx.beginPath();
ctx.moveTo(16, -24);
ctx.lineTo(16 + retroceso, 0);
ctx.lineTo(16, 24);
ctx.stroke();
if (tension) {
ctx.strokeStyle = "#ffd166";
ctx.lineWidth = 2.5;
ctx.beginPath();
ctx.moveTo(16 + retroceso, 0);
ctx.lineTo(46 + retroceso, 0);
ctx.stroke();
}
ctx.restore();
}
function dibujarJefeSol(x, y) {
ctx.save();
ctx.translate(x, y);
let aura = ctx.createRadialGradient(0, 0, 20, 0, 0, 115);
aura.addColorStop(0, "rgba(255, 209, 102, 0.7)");
aura.addColorStop(0.5, "rgba(255, 107, 53, 0.25)");
aura.addColorStop(1, "rgba(255, 77, 109, 0)");
ctx.fillStyle = aura;
ctx.beginPath();
ctx.arc(0, 0, 115, 0, Math.PI * 2);
ctx.fill();
ctx.save();
ctx.rotate(t * 0.015);
ctx.fillStyle = "#ff9f1c";
for (let i = 0; i < 12; i++) {
ctx.rotate(Math.PI / 6);
ctx.beginPath();
ctx.moveTo(-8, -48);
ctx.lineTo(8, -48);
ctx.lineTo(0, -68);
ctx.closePath();
ctx.fill();
}
ctx.restore();
ctx.fillStyle = "#ffd166";
ctx.strokeStyle = "#ff4d6d";
ctx.lineWidth = 3;
ctx.beginPath();
ctx.arc(0, 0, sol.r, 0, Math.PI * 2);
ctx.fill();
ctx.stroke();
ctx.fillStyle = "#381b0b";
ctx.beginPath();
ctx.arc(-14, -6, 5, 0, Math.PI * 2);
ctx.arc(14, -6, 5, 0, Math.PI * 2);
ctx.fill();
ctx.restore();
}
function dibujarEscenario() {
requestAnimationFrame(dibujarEscenario);
t++;
ctx.clearRect(0, 0, cvs.width, cvs.height);
let cielo = ctx.createLinearGradient(0, 0, 0, cvs.height);
cielo.addColorStop(0, "#1a0804");
cielo.addColorStop(0.45, "#4a190c");
cielo.addColorStop(0.8, "#7a2912");
cielo.addColorStop(1, "#1f0c05");
ctx.fillStyle = cielo;
ctx.fillRect(0, 0, cvs.width, cvs.height);
ctx.fillStyle = "rgba(255, 159, 28, 0.12)";
ctx.beginPath();
ctx.ellipse(320 + Math.sin(t * 0.01) * 20, 140, 160, 26, 0, 0, Math.PI * 2);
ctx.ellipse(680 - Math.sin(t * 0.01) * 20, 220, 190, 30, 0, 0, Math.PI * 2);
ctx.fill();
ctx.fillStyle = "#261006";
ctx.beginPath();
ctx.moveTo(0, 560);
ctx.lineTo(0, 410);
ctx.lineTo(180, 310);
ctx.lineTo(390, 420);
ctx.lineTo(610, 280);
ctx.lineTo(820, 390);
ctx.lineTo(920, 330);
ctx.lineTo(920, 560);
ctx.closePath();
ctx.fill();
ctx.fillStyle = "#140702";
ctx.fillRect(0, 515, cvs.width, 45);
if (juegoActivo) {
sol.fase += 0.025 + aciertos * 0.005;
sol.x = sol.baseX + Math.sin(sol.fase * 0.8) * 75;
sol.y = sol.baseY + Math.cos(sol.fase * 1.3) * 115;
if (t % 135 === 0) {
let angAtaque = Math.atan2(arquero.y - sol.y, arquero.x - sol.x);
llamaradas.push({
x: sol.x - 40,
y: sol.y,
vx: Math.cos(angAtaque) * 5.2,
vy: Math.sin(angAtaque) * 5.2,
r: 12
});
}
}
dibujarJefeSol(sol.x, sol.y);
if (juegoActivo && tensando) {
ctx.save();
let simX = arquero.x + Math.cos(anguloTiro) * 32;
let simY = arquero.y + Math.sin(anguloTiro) * 32;
let simVx = Math.cos(anguloTiro) * potenciaTiro;
let simVy = Math.sin(anguloTiro) * potenciaTiro;
const gravedad = 0.34;
for (let step = 0; step < 34; step++) {
simVx += vientoX;
simVy += gravedad;
simX += simVx;
simY += simVy;
if (step % 2 === 0) {
ctx.fillStyle = "rgba(255, 209, 102, " + (1 - step / 36) + ")";
ctx.beginPath();
ctx.arc(simX, simY, 3.5, 0, Math.PI * 2);
ctx.fill();
}
}
ctx.restore();
}
dibujarGuerreroMixteco(arquero.x, arquero.y, anguloTiro, tensando);
const gravedad = 0.34;
for (let i = flechas.length - 1; i >= 0; i--) {
let fl = flechas[i];
fl.estela.push({ x: fl.x, y: fl.y });
if (fl.estela.length > 12) fl.estela.shift();
fl.vx += vientoX;
fl.vy += gravedad;
fl.x += fl.vx;
fl.y += fl.vy;
if (fl.x > cvs.width + 30 || fl.y > cvs.height + 30 || fl.x < -30) {
flechas.splice(i, 1);
continue;
}
fl.estela.forEach((pt, idx) => {
ctx.fillStyle = "rgba(255, 209, 102, " + ((idx + 1) / fl.estela.length * 0.45) + ")";
ctx.beginPath();
ctx.arc(pt.x, pt.y, 3, 0, Math.PI * 2);
ctx.fill();
});
let angFlecha = Math.atan2(fl.vy, fl.vx);
ctx.save();
ctx.translate(fl.x, fl.y);
ctx.rotate(angFlecha);
ctx.strokeStyle = "#ffd166";
ctx.lineWidth = 3;
ctx.beginPath();
ctx.moveTo(-18, 0);
ctx.lineTo(18, 0);
ctx.stroke();
ctx.fillStyle = "#ffffff";
ctx.beginPath();
ctx.moveTo(22, 0);
ctx.lineTo(12, -5);
ctx.lineTo(12, 5);
ctx.closePath();
ctx.fill();
ctx.restore();
if (juegoActivo && Math.hypot(fl.x - sol.x, fl.y - sol.y) <= sol.r + 12) {
abrirPreguntaSol();
break;
}
}
for (let i = llamaradas.length - 1; i >= 0; i--) {
let ll = llamaradas[i];
if (juegoActivo) {
ll.x += ll.vx;
ll.y += ll.vy;
}
ctx.save();
ctx.shadowBlur = 18;
ctx.shadowColor = "#ff4d6d";
ctx.fillStyle = "#ff4d6d";
ctx.beginPath();
ctx.arc(ll.x, ll.y, ll.r, 0, Math.PI * 2);
ctx.fill();
ctx.fillStyle = "#ffd166";
ctx.beginPath();
ctx.arc(ll.x, ll.y, 6, 0, Math.PI * 2);
ctx.fill();
ctx.restore();
let destruida = false;
for (let f = flechas.length - 1; f >= 0; f--) {
if (Math.hypot(flechas[f].x - ll.x, flechas[f].y - ll.y) <= ll.r + 14) {
tocarSonido('ok');
lanzarParticulas(ll.x, ll.y, "#ffd166");
puntos += 10;
hudPts.textContent = puntos + " pts";
flechas.splice(f, 1);
llamaradas.splice(i, 1);
destruida = true;
break;
}
}
if (destruida) continue;
if (juegoActivo && Math.hypot(ll.x - arquero.x, ll.y - arquero.y) <= 34) {
llamaradas.splice(i, 1);
tocarSonido('err');
lanzarParticulas(arquero.x, arquero.y, "#ff4d6d");
vidas--;
hudVidas.textContent = vidas;
campo.classList.add("flash-dano");
setTimeout(() => campo.classList.remove("flash-dano"), 450);
if (vidas <= 0) {
evaluarRespuesta(false);
}
}
}
for (let i = particulas.length - 1; i >= 0; i--) {
let pt = particulas[i];
pt.x += pt.vx;
pt.y += pt.vy;
pt.vida -= 0.03;
if (pt.vida <= 0) {
particulas.splice(i, 1);
continue;
}
ctx.globalAlpha = pt.vida;
ctx.fillStyle = pt.color;
ctx.beginPath();
ctx.arc(pt.x, pt.y, pt.r, 0, Math.PI * 2);
ctx.fill();
}
ctx.globalAlpha = 1;
}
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
btnIniciar.onclick = iniciarDuelo;
btnInstrucciones.onclick = () => {
tocarSonido('flecha');
juegoActivo = false;
pantInicio.style.display = "flex";
};
btnNuevoViento.onclick = () => {
tocarSonido('flecha');
actualizarViento();
};
btnMapa.textContent = "VOLVER A JUEGOS";
btnMapa.onclick = () => {
location.href = '../tarjetas_juegos/mixteca.php';
};
actualizarViento();
dibujarEscenario();
animarFondo();

    </script>
</body>
</html>

