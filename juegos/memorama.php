<?php
session_start();
$nombre = isset($_SESSION['alumno_nombre']) ? $_SESSION['alumno_nombre'] : "Explorador";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Memorama Ancestral - La Llorona del Istmo</title>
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
            flex-direction: column;
            align-items: center;
            justify-content: space-between;
            padding: 16px 26px;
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

        /* BARRA SUPERIOR */
        .top-bar {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 1120px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px solid rgba(184, 122, 61, 0.35);
            flex-wrap: wrap;
            gap: 12px;
        }

        .titulo-grupo { text-align: left; }

        .titulo-top {
            font-family: 'Cinzel', serif;
            color: #ffd166;
            font-weight: 800;
            letter-spacing: 3px;
            text-transform: uppercase;
            font-size: 24px;
            text-shadow: 0 2px 15px rgba(255, 209, 102, 0.35);
        }

        .subtitulo-top {
            font-size: 12.5px;
            color: #d6c3b0;
        }

        .stats-grupo {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .stat-pill {
            background: rgba(46, 22, 10, 0.88);
            border: 1px solid #9c6631;
            color: #ffd166;
            padding: 8px 16px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 12.5px;
            letter-spacing: 0.6px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.5);
        }

        /* TABLERO PANORAMICO DE 6 COLUMNAS x 2 FILAS */
        .zona-tablero {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 1120px;
            margin: 14px 0;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .tablero-memorama {
            display: grid;
            grid-template-columns: repeat(6, 155px);
            gap: 18px;
            justify-content: center;
        }

        @media (max-width: 1060px) {
            .tablero-memorama {
                grid-template-columns: repeat(4, 145px);
            }
        }

        @media (max-width: 660px) {
            .tablero-memorama {
                grid-template-columns: repeat(3, 105px);
                gap: 12px;
            }
        }

        .carta {
            width: 100%;
            height: 205px;
            perspective: 1100px;
            cursor: pointer;
            position: relative;
        }

        @media (max-width: 660px) {
            .carta { height: 145px; }
        }

        .carta:hover:not(.volteada):not(.emparejada) .cara.atras {
            border-color: #ffd166;
            transform: translateY(-5px);
            box-shadow: 0 12px 26px rgba(255, 209, 102, 0.25);
        }

        .carta.volteada .atras {
            transform: rotateY(180deg);
        }

        .carta.volteada .adelante {
            transform: rotateY(0deg);
        }

        .carta.emparejada .adelante {
            border-color: #6ee7b7;
            box-shadow: 0 0 22px rgba(110, 231, 183, 0.45);
        }

        .cara {
            position: absolute;
            inset: 0;
            backface-visibility: hidden;
            border-radius: 14px;
            border: 2px solid #b87a3d;
            box-shadow: 0 10px 24px rgba(0, 0, 0, 0.75);
            transition: transform 0.6s cubic-bezier(0.22, 1, 0.36, 1), border-color 0.25s ease, box-shadow 0.25s ease;
            transform-style: preserve-3d;
            overflow: hidden;
        }

        /* DORSO TALLADO EN ORO */
        .atras {
            background: linear-gradient(155deg, #2e160a 0%, #170903 100%);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            gap: 10px;
        }

        .atras::after {
            content: "";
            position: absolute;
            inset: 8px;
            border: 1px solid rgba(230, 184, 115, 0.25);
            border-radius: 9px;
            pointer-events: none;
        }

        .sello-carta {
            width: 46px;
            height: 46px;
            border: 2px solid #ffd166;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 0 16px rgba(255, 209, 102, 0.28);
            transform: rotate(45deg);
        }

        .rombo-interno {
            width: 18px;
            height: 18px;
            border: 2px solid #5ce1e6;
        }

        .texto-dorso {
            font-family: 'Cinzel', serif;
            font-size: 10px;
            letter-spacing: 2.2px;
            color: #e6b873;
            font-weight: 700;
        }

        /* CARA FRONTAL CON TU ILUSTRACION */
        .adelante {
            background: #1a0b04;
            transform: rotateY(180deg);
            border-color: #ffd166;
        }

        .cara img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        /* BARRA DE MENSAJE CULTURAL */
        .relato-barra {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 1120px;
            background: linear-gradient(90deg, rgba(36, 17, 7, 0.6) 0%, rgba(56, 27, 11, 0.95) 50%, rgba(36, 17, 7, 0.6) 100%);
            border-top: 1px solid #b87a3d;
            border-bottom: 1px solid #b87a3d;
            padding: 10px 20px;
            text-align: center;
            font-size: 13.5px;
            color: #f3e5d8;
            font-weight: 600;
        }

        /* OVERLAYS */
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

        .modal-codice {
            background: linear-gradient(160deg, #2b1408 0%, #170903 100%);
            border: 1.5px solid #d4954a;
            border-radius: 18px;
            padding: 30px 36px;
            max-width: 780px;
            width: 100%;
            box-shadow: 0 28px 75px rgba(0, 0, 0, 0.95), inset 0 0 30px rgba(230, 184, 115, 0.1);
        }

        .etiqueta-codice {
            font-family: 'Cinzel', serif;
            font-size: 11px;
            letter-spacing: 2.8px;
            color: #e6b873;
            text-transform: uppercase;
            margin-bottom: 6px;
            display: block;
            font-weight: 700;
        }

        .box-titulo {
            font-family: 'Cinzel', serif;
            color: #ffd166;
            font-size: 25px;
            font-weight: 800;
            letter-spacing: 2.5px;
            margin-bottom: 10px;
            text-transform: uppercase;
        }

        .box-texto {
            color: #e8dccf;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 18px;
        }

        /* DISENO UNICO DE INSTRUCCIONES: BARAJA EN ABANICO CON VOLTEO AUTOMATICO */
        .escena-cartas-demo {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 26px;
            margin: 14px 0 22px 0;
            perspective: 900px;
        }

        .naipe-demo {
            width: 92px;
            height: 124px;
            position: relative;
            transform-style: preserve-3d;
            animation: girarNaipeDemo 3.8s infinite ease-in-out;
        }

        .naipe-demo:nth-child(1) { transform: rotate(-8deg); }
        .naipe-demo:nth-child(2) { transform: rotate(8deg); animation-delay: 0.35s; }

        .cara-demo {
            position: absolute;
            inset: 0;
            border-radius: 12px;
            backface-visibility: hidden;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            border: 2px solid #ffd166;
            box-shadow: 0 10px 25px rgba(0,0,0,0.8);
        }

        .cara-demo.reverso {
            background: linear-gradient(155deg, #2e160a, #170903);
            color: #e6b873;
            font-family: 'Cinzel', serif;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 2px;
        }

        .cara-demo.frente {
            background: radial-gradient(circle, #3d1c0c, #1a0b04);
            transform: rotateY(180deg);
border-color: #6ee7b7;
box-shadow: 0 0 22px rgba(110, 231, 183, 0.45);
}
.flor-demo {
width: 36px;
height: 36px;
border-radius: 50%;
border: 2px solid #6ee7b7;
background: rgba(110, 231, 183, 0.18);
display: flex;
align-items: center;
justify-content: center;
color: #6ee7b7;
font-family: 'Cinzel', serif;
font-size: 10px;
font-weight: 800;
}
@keyframes girarNaipeDemo {
0%, 25% { transform: rotateY(0deg); }
45%, 80% { transform: rotateY(180deg); }
100% { transform: rotateY(360deg); }
}
.cinta-reglas {
display: flex;
flex-direction: column;
gap: 10px;
max-width: 560px;
margin: 0 auto 24px auto;
text-align: left;
}
.renglon-cinta {
display: flex;
align-items: center;
gap: 12px;
font-size: 13.5px;
color: #f3e5d8;
padding: 9px 18px;
background: rgba(20, 9, 4, 0.78);
border-left: 3px solid #5ce1e6;
border-radius: 0 20px 20px 0;
}
.punto-luz {
width: 8px;
height: 8px;
border-radius: 50%;
background: #ffd166;
box-shadow: 0 0 10px #ffd166;
flex-shrink: 0;
}
.btn-codice {
position: relative;
overflow: hidden;
padding: 13px 30px;
font-family: 'Montserrat', sans-serif;
font-size: 12.5px;
font-weight: 700;
letter-spacing: 1.6px;
text-transform: uppercase;
background: linear-gradient(180deg, #5c2b10 0%, #3d1b09 100%);
color: #f3e5d8;
border: 1px solid #d4954a;
border-radius: 6px;
cursor: pointer;
transition: all 0.2s ease;
box-shadow: 0 4px 0 #1a0902, 0 8px 20px rgba(0, 0, 0, 0.6);
margin: 5px;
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
background: rgba(36, 17, 7, 0.9);
border-color: #9c6631;
color: #e8dccf;
padding: 10px 20px;
font-size: 11.5px;
}
.footer-acciones {
position: relative;
z-index: 2;
width: 100%;
max-width: 1120px;
display: flex;
justify-content: space-between;
align-items: center;
padding-top: 8px;
flex-wrap: wrap;
gap: 12px;
}
.tip-control {
font-size: 12.5px;
color: #b89f88;
}
@keyframes aparecer {
from { opacity: 0; transform: scale(0.97); }
to { opacity: 1; transform: scale(1); }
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
const musica = crearEl("audio", "", null, document.body);
musica.id = "musica";
musica.src = "../sonido/rojo.mp3";
musica.loop = true;
// 1. BARRA SUPERIOR
const topBar = crearEl("div", "top-bar", null, document.body);
const tituloGrupo = crearEl("div", "titulo-grupo", null, topBar);
crearEl("h1", "titulo-top", "MEMORAMA DE LA LLORONA", tituloGrupo);
crearEl("p", "subtitulo-top", "Istmo de Tehuantepec - Encuentra los Pares de la Leyenda", tituloGrupo);
const statsGrupo = crearEl("div", "stats-grupo", null, topBar);
crearEl("span", "stat-pill", "Explorador: " + nombreJugador, statsGrupo);
const pillPares = crearEl("span", "stat-pill", "Parejas: ", statsGrupo);
const hudPares = crearEl("span", "", "0", pillPares);
pillPares.appendChild(document.createTextNode(" / 6"));
const pillIntentos = crearEl("span", "stat-pill", "Intentos: ", statsGrupo);
const hudIntentos = crearEl("span", "", "0", pillIntentos);
// 2. ZONA DE TABLERO
const zonaTablero = crearEl("div", "zona-tablero", null, document.body);
const tablero = crearEl("div", "tablero-memorama", null, zonaTablero);
// 3. BARRA DE RELATO
const barraRelato = crearEl("div", "relato-barra", "Voltea dos cartas del relicario para descubrir las escenas ilustradas de La Llorona del Istmo.", document.body);
// 4. PIE DE ACCIONES
const footer = crearEl("div", "footer-acciones", null, document.body);
crearEl("span", "tip-control", "Haz clic sobre las cartas para revelar sus ilustraciones y unir los 6 pares.", footer);
const contBotones = crearEl("div", "", null, footer);
const btnInst = crearEl("button", "btn-codice btn-secundario", "INSTRUCCIONES", contBotones);
const btnMezclar = crearEl("button", "btn-codice btn-secundario", "MEZCLAR CARTAS", contBotones);
const btnSalir = crearEl("button", "btn-codice btn-secundario", "SALIR AL MAPA", contBotones);
// 5. MODAL INSTRUCCIONES CON BARAJA ANIMADA EN ABANICO
const pantInicio = crearEl("div", "pantalla-overlay", null, document.body);
const modalInicio = crearEl("div", "modal-codice", null, pantInicio);
crearEl("span", "etiqueta-codice", "Istmo de Tehuantepec - Relicario Visual", modalInicio);
crearEl("div", "box-titulo", "MEMORAMA DE LA LLORONA DEL ISTMO", modalInicio);
crearEl("div", "box-texto", "Bienvenido, " + nombreJugador + ". Descubre las escenas ocultas bajo los naipes tallados en oro:", modalInicio);
const escenaDemo = crearEl("div", "escena-cartas-demo", null, modalInicio);
for (let c = 0; c < 2; c++) {
const naipe = crearEl("div", "naipe-demo", null, escenaDemo);
crearEl("div", "cara-demo reverso", "ISTMO", naipe);
const frente = crearEl("div", "cara-demo frente", null, naipe);
crearEl("div", "flor-demo", "PAR", frente);
}
const cinta = crearEl("div", "cinta-reglas", null, modalInicio);
const reglasTexto = [
"Toca dos cartas para girarlas y observar sus ilustraciones.",
"Si forman pareja quedaran iluminadas y revelaran un fragmento de la leyenda.",
"Reune los 6 pares en el menor numero de intentos posible."
];
reglasTexto.forEach(txt => {
const r = crearEl("div", "renglon-cinta", null, cinta);
crearEl("span", "punto-luz", null, r);
r.appendChild(document.createTextNode(txt));
});
const btnComenzar = crearEl("button", "btn-codice btn-pulso", "COMENZAR PARTIDA", modalInicio);
// 6. MODAL GANADOR
const pantGanador = crearEl("div", "pantalla-overlay", null, document.body);
pantGanador.style.display = "none";
const modalGanador = crearEl("div", "modal-codice", null, pantGanador);
modalGanador.style.maxWidth = "600px";
crearEl("span", "etiqueta-codice", "Relicario del Istmo Completado", modalGanador);
crearEl("div", "box-titulo", "FELICIDADES, " + nombreJugador, modalGanador);
const textoVictoria = crearEl("div", "box-texto", "", modalGanador);
const btnRejugar = crearEl("button", "btn-codice btn-pulso", "JUGAR DE NUEVO", modalGanador);
const btnVolver = crearEl("button", "btn-codice btn-secundario", "VOLVER A LOS JUEGOS", modalGanador);
// --- LOGICA DEL MEMORAMA ---
const imagenesCartas = [
'../img_memorama/m1.jpg',
'../img_memorama/m2.jpg',
'../img_memorama/m3.jpg',
'../img_memorama/m4.jpg',
'../img_memorama/m5.jpg',
'../img_memorama/m6.jpg'
];
const fragmentosRelato = [
"En las noches estrelladas del Istmo, el viento lleva el canto melancolico que inspiro el son de La Llorona.",
"La mujer tehuana luce su huipil bordado de flores multicolores y el resplandor blanco en su cabeza.",
"Las Velas Istmenas iluminan las calles de Tehuantepec y Juchitan con musica de marimba y flores de Guie'chachi.",
"En el Istmo de Tehuantepec, La Llorona es un relato poetico sobre el amor profundo y la nostalgia.",
"El sonido del viento entre las palmeras acompana las melodias tradicionales cantadas en lengua zapoteca.",
"Has reunido todas las escenas de esta leyenda emblematica del Istmo de Tehuantepec."
];
let cartasSeleccionadas = [];
let bloqueado = false;
let paresEncontrados = 0;
let intentos = 0;
function tocarSonido(tipo) {
try {
const audioCtx = new (window.AudioContext || window.webkitAudioContext)();
const osc = audioCtx.createOscillator();
const gain = audioCtx.createGain();
osc.connect(gain);
gain.connect(audioCtx.destination);
if (tipo === 'flip') {
osc.type = 'triangle';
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
gain.gain.exponentialRampToValueAtTime(0.001, audioCtx.currentTime + 0.45);
osc.start(); osc.stop(audioCtx.currentTime + 0.45);
}
} catch (e) {}
}
function crearTablero() {
tablero.innerHTML = '';
cartasSeleccionadas = [];
bloqueado = false;
paresEncontrados = 0;
intentos = 0;
hudPares.textContent = '0';
hudIntentos.textContent = '0';
barraRelato.textContent = 'Voltea dos cartas del relicario para descubrir las escenas ilustradas de La Llorona del Istmo.';
barraRelato.style.color = '#f3e5d8';
let baraja = imagenesCartas.concat(imagenesCartas);
for (let i = baraja.length - 1; i > 0; i--) {
const j = Math.floor(Math.random() * (i + 1));
const tmp = baraja[i];
baraja[i] = baraja[j];
baraja[j] = tmp;
}
baraja.forEach((imgSrc) => {
const carta = crearEl('div', 'carta', null, tablero);
carta.dataset.nombre = imgSrc;
const atras = crearEl('div', 'cara atras', null, carta);
const sello = crearEl('div', 'sello-carta', null, atras);
crearEl('div', 'rombo-interno', null, sello);
crearEl('div', 'texto-dorso', 'ISTMO', atras);
const adelante = crearEl('div', 'cara adelante', null, carta);
const img = crearEl('img', '', null, adelante);
img.src = imgSrc;
img.alt = 'Escena de La Llorona del Istmo';
carta.onclick = () => voltearCarta(carta);
});
}
function voltearCarta(carta) {
if (bloqueado || carta.classList.contains('volteada') || carta.classList.contains('emparejada')) return;
if (musica.paused) musica.play().catch(() => {});
tocarSonido('flip');
carta.classList.add('volteada');
cartasSeleccionadas.push(carta);
if (cartasSeleccionadas.length === 2) {
bloqueado = true;
intentos++;
hudIntentos.textContent = intentos;
let c1 = cartasSeleccionadas[0];
let c2 = cartasSeleccionadas[1];
if (c1.dataset.nombre === c2.dataset.nombre) {
tocarSonido('ok');
c1.classList.add('emparejada');
c2.classList.add('emparejada');
paresEncontrados++;
hudPares.textContent = paresEncontrados;
barraRelato.textContent = fragmentosRelato[paresEncontrados - 1] || fragmentosRelato[0];
barraRelato.style.color = '#6ee7b7';
cartasSeleccionadas = [];
bloqueado = false;
if (paresEncontrados === 6) {
setTimeout(() => {
textoVictoria.textContent = 'Has encontrado los 6 pares de la leyenda de La Llorona del Istmo en ' + intentos + ' intentos.';
pantGanador.style.display = 'flex';
}, 550);
}
} else {
setTimeout(() => {
c1.classList.remove('volteada');
c2.classList.remove('volteada');
cartasSeleccionadas = [];
bloqueado = false;
}, 950);
}
}
}
btnComenzar.onclick = () => {
tocarSonido('ok');
pantInicio.style.display = 'none';
musica.play().catch(() => {});
};
btnInst.onclick = () => {
tocarSonido('flip');
pantInicio.style.display = 'flex';
};
btnMezclar.onclick = () => {
tocarSonido('flip');
pantGanador.style.display = 'none';
crearTablero();
};
btnRejugar.onclick = () => {
tocarSonido('flip');
pantGanador.style.display = 'none';
crearTablero();
};
btnSalir.textContent = "VOLVER A JUEGOS";
btnSalir.onclick = () => { location.href = '../tarjetas_juegos/itsmo.php'; };
btnVolver.onclick = () => { location.href = '../tarjetas_juegos/itsmo.php'; };
const pCtx = pFondo.getContext('2d');
function ajustarFondo() {
pFondo.width = window.innerWidth;
pFondo.height = window.innerHeight;
}
window.addEventListener('resize', ajustarFondo);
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
crearTablero();
animarFondo();
   </script>
</body>
</html>
