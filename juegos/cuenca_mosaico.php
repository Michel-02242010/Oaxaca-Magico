<?php
session_start();
$nombre = isset($_SESSION['alumno_nombre']) ? $_SESSION['alumno_nombre'] : "Explorador";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mosaico de la Cuenca - Papaloapan</title>
    <link rel="preconnect" href="https://googleapis.com">
    <link rel="preconnect" href="https://gstatic.com" crossorigin>
    <link href="https://googleapis.com" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            background-color: #160a04;
            background-image: radial-gradient(circle at 50% 10%, #381b0b 0%, #180a03 60%, #0d0401 100%);
            color: #f3e5d8;
            font-family: 'Montserrat', sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: space-between;
            padding: 18px 28px;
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

        /* BARRA SUPERIOR ABIERTA */
        .top-bar {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 1140px;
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
            color: #e6b873;
            font-weight: 800;
            letter-spacing: 3px;
            text-transform: uppercase;
            font-size: 25px;
            text-shadow: 0 2px 15px rgba(230, 184, 115, 0.35);
        }

        .subtitulo-top {
            font-size: 13px;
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
            color: #e6b873;
            padding: 8px 16px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 12.5px;
            letter-spacing: 0.6px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.5);
        }

        /* TABLERO AMPLIO DE MOSAICOS 3D */
        .tablero-zona {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 1140px;
            margin: 18px 0;
        }

        .cuadricula-3d {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            perspective: 1200px;
        }

        @media (max-width: 820px) {
            .cuadricula-3d { grid-template-columns: repeat(2, 1fr); }
        }

        .carta-escena {
            height: 175px;
            cursor: pointer;
            position: relative;
        }

        .carta-objeto {
            width: 100%;
            height: 100%;
            position: relative;
            transform-style: preserve-3d;
            transition: transform 0.6s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .carta-escena:hover .carta-objeto:not(.volteada) {
            transform: translateY(-5px) rotateX(6deg);
        }

        .carta-objeto.volteada {
            transform: rotateY(180deg);
        }

        .carta-cara {
            position: absolute;
            inset: 0;
            backface-visibility: hidden;
            border-radius: 12px;
            padding: 16px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.75);
        }

        /* Reverso grabado estilo reliquia */
        .cara-dorso {
            background: linear-gradient(155deg, #2e160a 0%, #1a0b04 100%);
            border: 1.5px solid #b87a3d;
        }

        .cara-dorso::after {
            content: "";
            position: absolute;
            inset: 8px;
            border: 1px solid rgba(230, 184, 115, 0.25);
            border-radius: 8px;
            pointer-events: none;
        }

        .emblema-dorso {
            width: 48px;
            height: 48px;
            border: 2px solid #e6b873;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 10px;
            box-shadow: 0 0 15px rgba(230, 184, 115, 0.25);
            transform: rotate(45deg);
        }

        .emblema-rombo {
            width: 20px;
            height: 20px;
            border: 2px solid #ffd166;
        }

        .texto-dorso {
            font-family: 'Cinzel', serif;
            font-size: 11px;
            letter-spacing: 2.5px;
            color: #e6b873;
            font-weight: 700;
        }

        /* Frente descubierto */
        .cara-frente {
            transform: rotateY(180deg);
            background: linear-gradient(160deg, #33180b 0%, #1d0c04 100%);
            border: 2px solid #5ce1e6;
        }

        .cara-frente.tipo-respuesta {
            border-color: #6ee7b7;
            background: linear-gradient(160deg, #1b382d 0%, #14241e 100%);
        }

        .etiqueta-tipo {
            font-family: 'Cinzel', serif;
            font-size: 10px;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 8px;
            padding: 3px 10px;
            border-radius: 4px;
            font-weight: 700;
        }

        .etiqueta-pista {
            background: rgba(92, 225, 230, 0.15);
            color: #5ce1e6;
        }

        .etiqueta-reliquia {
            background: rgba(110, 231, 183, 0.18);
            color: #6ee7b7;
        }

        .contenido-carta {
            font-size: 13.5px;
            font-weight: 600;
            color: #ffffff;
            line-height: 1.45;
        }

        .contenido-carta.grande {
            font-family: 'Cinzel', serif;
            font-size: 16px;
            color: #ffd166;
            letter-spacing: 1px;
        }

        .carta-escena.emparejada .carta-objeto {
            opacity: 0.45;
            transform: rotateY(180deg) scale(0.96);
            filter: saturate(0.7);
        }

        .carta-escena.emparejada {
            pointer-events: none;
        }

        /* MODALES DE INSTRUCCIONES Y DATO CURIOSO */
        .pantalla-overlay {
            position: fixed;
            inset: 0;
            background: rgba(15, 6, 2, 0.92);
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
            background: linear-gradient(160deg, #2b1408 0%, #1a0b04 100%);
            border: 1.5px solid #d4954a;
            border-radius: 16px;
            padding: 32px 38px;
            max-width: 780px;
            width: 100%;
            box-shadow: 0 25px 70px rgba(0, 0, 0, 0.95), inset 0 0 30px rgba(230, 184, 115, 0.1);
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
            color: #e6b873;
            font-size: 25px;
            font-weight: 800;
            letter-spacing: 2.5px;
            margin-bottom: 10px;
            text-transform: uppercase;
        }

        .box-texto {
            color: #e8dccf;
            font-size: 14.5px;
            line-height: 1.6;
            margin-bottom: 22px;
        }

        /* DISENO UNICO: CODICE VERTICAL CON HILO DORADO Y MEDALLAS GIRATORIAS */
        .sello-codice {
            width: 56px;
            height: 56px;
            margin: 0 auto 14px auto;
            border: 2px solid #e6b873;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            animation: flotarSello 3s ease-in-out infinite;
            box-shadow: 0 0 25px rgba(230, 184, 115, 0.35), inset 0 0 12px rgba(230, 184, 115, 0.25);
        }

        .sello-codice::before {
            content: "";
            width: 34px;
            height: 34px;
            border: 1.5px solid #5ce1e6;
            transform: rotate(45deg);
            animation: girarRombo 10s linear infinite;
        }

        .ruta-pergamino {
            position: relative;
            max-width: 620px;
            margin: 0 auto 28px auto;
            padding-left: 24px;
            text-align: left;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .ruta-pergamino::before {
            content: "";
            position: absolute;
            left: 43px;
            top: 18px;
            bottom: 18px;
            width: 2px;
            background: linear-gradient(180deg, #5ce1e6 0%, #e6b873 50%, #6ee7b7 100%);
            box-shadow: 0 0 10px rgba(230, 184, 115, 0.5);
        }

        .fila-paso {
            display: flex;

align-items: center;
gap: 18px;
position: relative;
padding: 10px 16px;
border-radius: 10px;
background: linear-gradient(90deg, rgba(46, 22, 10, 0.65) 0%, rgba(26, 11, 4, 0.1) 100%);
border-left: 2px solid transparent;
opacity: 0;
transform: translateX(-20px);
animation: entrarPaso 0.55s cubic-bezier(0.22, 1, 0.36, 1) forwards;
transition: all 0.3s ease;
}
.fila-paso:nth-child(1) { animation-delay: 0.15s; }
.fila-paso:nth-child(2) { animation-delay: 0.35s; }
.fila-paso:nth-child(3) { animation-delay: 0.55s; }
.fila-paso:hover {
transform: translateX(8px);
background: linear-gradient(90deg, rgba(74, 35, 13, 0.85) 0%, rgba(26, 11, 4, 0.2) 100%);
border-left-color: #ffd166;
}
.medalla-paso {
flex-shrink: 0;
width: 40px;
height: 40px;
border-radius: 50%;
background: #1a0b04;
border: 2px solid #e6b873;
color: #ffd166;
font-family: 'Cinzel', serif;
font-weight: 800;
font-size: 14px;
display: flex;
align-items: center;
justify-content: center;
z-index: 2;
box-shadow: 0 0 15px rgba(0, 0, 0, 0.9), 0 0 10px rgba(230, 184, 115, 0.3);
transition: transform 0.4s ease, border-color 0.3s ease, color 0.3s ease;
}
.fila-paso:hover .medalla-paso {
transform: rotate(360deg) scale(1.12);
border-color: #5ce1e6;
color: #5ce1e6;
box-shadow: 0 0 18px rgba(92, 225, 230, 0.5);
}
.info-paso {
display: flex;
flex-direction: column;
}
.titulo-paso {
font-family: 'Cinzel', serif;
font-size: 14.5px;
font-weight: 700;
color: #ffd166;
letter-spacing: 1px;
margin-bottom: 3px;
}
.desc-paso {
font-size: 13px;
color: #e8dccf;
line-height: 1.45;
}
@keyframes entrarPaso {
to { opacity: 1; transform: translateX(0); }
}
@keyframes flotarSello {
0%, 100% { transform: translateY(0); }
50% { transform: translateY(-6px); }
}
@keyframes girarRombo {
from { transform: rotate(45deg); }
to { transform: rotate(405deg); }
}
.caja-dato-curioso {
background: #241107;
border: 1px solid #b87a3d;
border-left: 4px solid #6ee7b7;
border-radius: 8px;
padding: 16px 20px;
margin-bottom: 22px;
font-size: 14px;
color: #f3e5d8;
text-align: left;
line-height: 1.6;
}
/* BOTONES */
.btn-codice {
position: relative;
overflow: hidden;
padding: 13px 32px;
font-family: 'Montserrat', sans-serif;
font-size: 12.5px;
font-weight: 700;
letter-spacing: 1.8px;
text-transform: uppercase;
background: linear-gradient(180deg, #5c2b10 0%, #3d1b09 100%);
color: #f3e5d8;
border: 1px solid #d4954a;
border-radius: 6px;
cursor: pointer;
transition: all 0.22s ease;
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
background: rgba(36, 17, 7, 0.9);
border-color: #9c6631;
color: #e8dccf;
padding: 10px 22px;
font-size: 11.5px;
}
.footer-acciones {
position: relative;
z-index: 2;
width: 100%;
max-width: 1140px;
display: flex;
justify-content: space-between;
align-items: center;
padding-top: 10px;
border-top: 1px solid rgba(184, 122, 61, 0.25);
flex-wrap: wrap;
gap: 12px;
}
.feedback-barra {
font-size: 13.5px;
font-weight: 600;
color: #e6b873;
}
.botones-der {
display: flex;
gap: 12px;
flex-wrap: wrap;
}
@keyframes aparecer {
from { opacity: 0; transform: scale(0.97); }
to { opacity: 1; transform: scale(1); }
}
.flash-error { animation: sacudir 0.35s ease; }
@keyframes sacudir {
25% { transform: translateX(-6px); }
75% { transform: translateX(6px); }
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
// 1. BARRA SUPERIOR ABIERTA
const topBar = crearEl("div", "top-bar", null, document.body);
const tituloGrupo = crearEl("div", "titulo-grupo", null, topBar);
crearEl("h1", "titulo-top", "MOSAICO DE LA CUENCA", tituloGrupo);
crearEl("p", "subtitulo-top", "Reliquias y Sabiduria de la Region del Papaloapan", tituloGrupo);
const statsGrupo = crearEl("div", "stats-grupo", null, topBar);
crearEl("span", "stat-pill", "Explorador: " + nombreJugador, statsGrupo);
const pillPares = crearEl("span", "stat-pill", "Reliquias: ", statsGrupo);
const hudPares = crearEl("span", "", "0", pillPares);
pillPares.appendChild(document.createTextNode(" / 4"));
const pillPts = crearEl("span", "stat-pill", "Sabiduria: ", statsGrupo);
const hudPts = crearEl("span", "", "0", pillPts);
pillPts.appendChild(document.createTextNode(" pts"));
// 2. ZONA AMPLIA DE MOSAICOS 3D
const tableroZona = crearEl("div", "tablero-zona", null, document.body);
const cuadricula = crearEl("div", "cuadricula-3d", null, tableroZona);
// 3. BARRA INFERIOR
const footer = crearEl("div", "footer-acciones", null, document.body);
const feedbackBarra = crearEl("div", "feedback-barra", "Selecciona dos losas del mosaico para descubrir su conexion.", footer);
const botonesDer = crearEl("div", "botones-der", null, footer);
const btnInstrucciones = crearEl("button", "btn-codice btn-secundario", "INSTRUCCIONES", botonesDer);
const btnReiniciar = crearEl("button", "btn-codice btn-secundario", "MEZCLAR MOSAICO", botonesDer);
const btnMapa = crearEl("button", "btn-codice btn-secundario", "IR AL MAPA", botonesDer);
// 4. MODAL DE INSTRUCCIONES (DISENO PERGAMINO VERTICAL UNICO)
const pantInicio = crearEl("div", "pantalla-overlay", null, document.body);
const modalInicio = crearEl("div", "modal-codice", null, pantInicio);
crearEl("div", "sello-codice", null, modalInicio);
crearEl("span", "etiqueta-codice", "Cuenca del Papaloapan - Oaxaca Magico", modalInicio);
crearEl("div", "box-titulo", "EL MOSAICO DE LAS RELIQUIAS", modalInicio);
crearEl("div", "box-texto", "Bienvenido " + nombreJugador + ". Descifra las losas sagradas del Papaloapan siguiendo la senda del codice:", modalInicio);
const rutaPergamino = crearEl("div", "ruta-pergamino", null, modalInicio);
const pasosData = new Array(
{ num: "I", tit: "GIRA LAS LOSAS EN 3D", desc: "Toca dos reliquias grabadas en oro para revelar los enigmas ocultos bajo la piedra." },
{ num: "II", tit: "CONECTA PISTA Y SIMBOLO", desc: "Empareja cada descripcion cultural con su icono exacto de Tuxtepec y la Chinantla." },
{ num: "III", tit: "DESBLOQUEA LA HISTORIA", desc: "Cada conexion completada revelara datos curiosos reales sobre el rio y su selva." }
);
pasosData.forEach(p => {
const fila = crearEl("div", "fila-paso", null, rutaPergamino);
crearEl("div", "medalla-paso", p.num, fila);
const info = crearEl("div", "info-paso", null, fila);
crearEl("div", "titulo-paso", p.tit, info);
crearEl("div", "desc-paso", p.desc, info);
});
const btnIniciar = crearEl("button", "btn-codice btn-pulso", "DESCUBRIR EL MOSAICO", modalInicio);
// 5. MODAL DE DATO CURIOSO AL EMPAREJAR
const pantDato = crearEl("div", "pantalla-overlay", null, document.body);
pantDato.style.display = "none";
const modalDato = crearEl("div", "modal-codice", null, pantDato);
modalDato.style.maxWidth = "640px";
crearEl("span", "etiqueta-codice", "Conexion Ancestral Encontrada", modalDato);
const datoTitulo = crearEl("div", "box-titulo", "RELIQUIA REVELADA", modalDato);
const datoTexto = crearEl("div", "caja-dato-curioso", "", modalDato);
const btnSeguir = crearEl("button", "btn-codice btn-pulso", "CONTINUAR EXPLORACION", modalDato);
// --- SONIDOS ---
function tocarSonido(tipo) {
try {
const audioCtx = new (window.AudioContext || window.webkitAudioContext)();
const osc = audioCtx.createOscillator();
const gain = audioCtx.createGain();
osc.connect(gain);
gain.connect(audioCtx.destination);
if (tipo === 'flip') {
osc.type = 'triangle';
osc.frequency.setValueAtTime(360, audioCtx.currentTime);
osc.frequency.exponentialRampToValueAtTime(540, audioCtx.currentTime + 0.08);
gain.gain.setValueAtTime(0.08, audioCtx.currentTime);
gain.gain.exponentialRampToValueAtTime(0.001, audioCtx.currentTime + 0.09);
osc.start(); osc.stop(audioCtx.currentTime + 0.09);
} else if (tipo === 'ok') {
osc.type = 'sine';
osc.frequency.setValueAtTime(523.25, audioCtx.currentTime);
osc.frequency.setValueAtTime(659.25, audioCtx.currentTime + 0.12);
osc.frequency.setValueAtTime(783.99, audioCtx.currentTime + 0.24);
gain.gain.setValueAtTime(0.15, audioCtx.currentTime);
gain.gain.exponentialRampToValueAtTime(0.001, audioCtx.currentTime + 0.5);
osc.start(); osc.stop(audioCtx.currentTime + 0.5);
} else {
osc.type = 'sawtooth';
osc.frequency.setValueAtTime(160, audioCtx.currentTime);
osc.frequency.linearRampToValueAtTime(90, audioCtx.currentTime + 0.3);
gain.gain.setValueAtTime(0.12, audioCtx.currentTime);
gain.gain.exponentialRampToValueAtTime(0.001, audioCtx.currentTime + 0.32);
osc.start(); osc.stop(audioCtx.currentTime + 0.32);
}
} catch (e) {}
}
// --- BANCO DE CONCEPTOS EDUCATIVOS DE LA CUENCA ---
const conceptosCuenca = new Array(
{
id: 1,
pista: "Baile tradicional de Tuxtepec donde las mujeres visten huipiles bordados y cargan una fruta tropical.",
reliquia: "FLOR DE PINA",
dato: "Dato Curioso: El baile 'Flor de Pina' fue creado en 1958 para representar a la Cuenca del Papaloapan en la Guelaguetza. Cada bailarina porta un huipil distinto de los municipios chinantecos y mazatecos de la region."
},
{
id: 2,
pista: "Caudaloso rio cuyo nombre en nahuatl significa 'Rio de las Mariposas' y da vida a toda la region.",
reliquia: "RIO PAPALOAPAN",
dato: "Dato Curioso: Papaloapan proviene del nahuatl 'Papalotl' (mariposa) y 'Apan' (rio). Es uno de los rios mas caudalosos de Mexico y fue ruta comercial clave para navegar desde Oaxaca hasta el Golfo."
},
{
id: 3,
pista: "Felino sagrado que habita en las selvas humedas y bosques mesofilos de la Chinantla.",
reliquia: "JAGUAR DE LA SELVA",
dato: "Biodiversidad Oaxaquena: La region de la Chinantla en la Cuenca del Papaloapan alberga una de las selvas tropicales mejor conservadas de Mexico, hogar del jaguar, el tucan y el mono arana."
},
{
id: 4,
pista: "Pueblo originario de la Cuenca famoso por sus tejidos en telar de cintura con simbolos cosmicos.",
reliquia: "CULTURA CHINANTECA",
dato: "Patrimonio Vivo: Las tejedoras chinantecas de Usila, Ojitlan y Valle Nacional plasman en sus huipiles figuras de aves, estrellas y rios usando tintes naturales como el rojo de cochinilla y el anil."
}
);
let puntos = 0;
let paresHallados = 0;
let seleccionadas = new Array();
let bloqueado = false;
function construirTablero() {
cuadricula.innerHTML = "";
seleccionadas = new Array();
paresHallados = 0;
bloqueado = false;
hudPares.textContent = "0";
feedbackBarra.textContent = "Selecciona dos losas del mosaico para descubrir su conexion.";
feedbackBarra.style.color = "#e6b873";
let mazo = new Array();
conceptosCuenca.forEach(item => {
mazo.push({ id: item.id, tipo: "pista", texto: item.pista, dato: item.dato, titulo: item.reliquia });
mazo.push({ id: item.id, tipo: "reliquia", texto: item.reliquia, dato: item.dato, titulo: item.reliquia });
});
for (let i = mazo.length - 1; i > 0; i--) {
const j = Math.floor(Math.random() * (i + 1));
const temp = mazo[i];
mazo[i] = mazo[j];
mazo[j] = temp;
}
mazo.forEach(cartaData => {
const escena = crearEl("div", "carta-escena", null, cuadricula);
const objeto = crearEl("div", "carta-objeto", null, escena);
const dorso = crearEl("div", "carta-cara cara-dorso", null, objeto);
const emblema = crearEl("div", "emblema-dorso", null, dorso);
crearEl("div", "emblema-rombo", null, emblema);
crearEl("div", "texto-dorso", "RELIQUIA", dorso);
const frente = crearEl("div", "carta-cara cara-frente" + (cartaData.tipo === "reliquia" ? " tipo-respuesta" : ""), null, objeto);
crearEl("span", "etiqueta-tipo " + (cartaData.tipo === "pista" ? "etiqueta-pista" : "etiqueta-reliquia"), cartaData.tipo === "pista" ? "Enigma" : "Simbolo", frente);
crearEl("div", "contenido-carta" + (cartaData.tipo === "reliquia" ? " grande" : ""), cartaData.texto, frente);
escena.onclick = () => {
if (bloqueado || objeto.classList.contains("volteada") || escena.classList.contains("emparejada")) return;
tocarSonido('flip');
objeto.classList.add("volteada");
seleccionadas.push({ escena: escena, objeto: objeto, data: cartaData });
if (seleccionadas.length === 2) {
bloqueado = true;
const c1 = seleccionadas[0];
const c2 = seleccionadas[1];
if (c1.data.id === c2.data.id && c1.data.tipo !== c2.data.tipo) {
setTimeout(() => {
tocarSonido('ok');
puntos += 25;
paresHallados++;
hudPts.textContent = puntos;
hudPares.textContent = paresHallados;
c1.escena.classList.add("emparejada");
c2.escena.classList.add("emparejada");
feedbackBarra.textContent = "Conexion lograda: " + c1.data.titulo + " (+25 PTS)";
feedbackBarra.style.color = "#6ee7b7";
datoTitulo.textContent = c1.data.titulo + " (+25 PTS)";
datoTexto.textContent = c1.data.dato;
pantDato.style.display = "flex";
seleccionadas = new Array();
bloqueado = false;
}, 550);
} else {
tocarSonido('err');
feedbackBarra.textContent = "Esas losas no corresponden entre si. Observa bien las pistas.";
feedbackBarra.style.color = "#ff8fa3";
tableroZona.classList.add("flash-error");
setTimeout(() => {
tableroZona.classList.remove("flash-error");
c1.objeto.classList.remove("volteada");
c2.objeto.classList.remove("volteada");
seleccionadas = new Array();
bloqueado = false;
}, 1100);
}
}
};
});
}
btnSeguir.onclick = () => {
tocarSonido('flip');
pantDato.style.display = "none";
if (paresHallados === conceptosCuenca.length) {
datoTitulo.textContent = "GUARDIAN DEL PAPALOAPAN";
datoTexto.textContent = "Has completado todo el Mosaico de la Cuenca y reunido " + puntos + " puntos de sabiduria oaxaquena.";
btnSeguir.textContent = "JUGAR DE NUEVO";
btnSeguir.onclick = () => {
btnSeguir.textContent = "CONTINUAR EXPLORACION";
pantDato.style.display = "none";
construirTablero();
};
pantDato.style.display = "flex";
}
};
// Particulas doradas de fondo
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
btnIniciar.onclick = () => {
tocarSonido('ok');
pantInicio.style.display = "none";
};
btnInstrucciones.onclick = () => {
tocarSonido('flip');
// Reiniciar animacion en cascada al reabrir
const filas = rutaPergamino.querySelectorAll('.fila-paso');
filas.forEach(f => {
f.style.animation = 'none';
f.offsetHeight;
f.style.animation = '';
});
pantInicio.style.display = "flex";
};
btnReiniciar.onclick = () => {
tocarSonido('flip');
construirTablero();
};
btnMapa.onclick = () => {
location.href = '../plataforma.php?tab=juegos';
};
construirTablero();
animarFondo();

</script>
</body>
</html>

