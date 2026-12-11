<?php
session_start();
$nombre = isset($_SESSION['alumno_nombre']) ? $_SESSION['alumno_nombre'] : "Explorador";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>El Espejo Solar de Donaji - Valles Centrales</title>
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
            padding: 16px 28px;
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

        .top-bar {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 1180px;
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
            font-size: 24px;
            text-shadow: 0 2px 15px rgba(230, 184, 115, 0.35);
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
            color: #e6b873;
            padding: 8px 16px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 12.5px;
            letter-spacing: 0.6px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.5);
        }

        /* PANEL ENIGMA SUPERIOR */
        .panel-enigma {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 1180px;
            background: linear-gradient(90deg, rgba(36, 17, 7, 0.6) 0%, rgba(56, 27, 11, 0.95) 50%, rgba(36, 17, 7, 0.6) 100%);
            border-top: 1px solid #b87a3d;
            border-bottom: 1px solid #b87a3d;
            padding: 12px 24px;
            margin: 10px 0;
            text-align: center;
        }

        .etiqueta-codice {
            font-family: 'Cinzel', serif;
            font-size: 11px;
            letter-spacing: 2.8px;
            color: #e6b873;
            text-transform: uppercase;
            margin-bottom: 5px;
            display: block;
            font-weight: 700;
        }

        .texto-pregunta {
            font-size: 16.5px;
            font-weight: 600;
            color: #ffffff;
            line-height: 1.4;
        }

        /* ESCENARIO PANORAMICO */
        .escenario-amplio {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 1180px;
            height: 460px;
            border-radius: 14px;
            overflow: hidden;
            border: 1.5px solid #b87a3d;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.9), 0 0 30px rgba(230, 184, 115, 0.12);
            background: #100703;
        }

        canvas#canvasEspejos {
            width: 100%;
            height: 100%;
            display: block;
            cursor: crosshair;
            touch-action: none;
        }

        /* MODAL DE INSTRUCCIONES UNICO: ASTROLABIO SOLAR ZAPOTECA */
        .pantalla-overlay {
            position: fixed;
            inset: 0;
            background: rgba(15, 6, 2, 0.94);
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
            padding: 30px 36px;
            max-width: 840px;
            width: 100%;
            box-shadow: 0 25px 70px rgba(0, 0, 0, 0.95), inset 0 0 30px rgba(230, 184, 115, 0.1);
        }

        .box-titulo {
            font-family: 'Cinzel', serif;
            color: #e6b873;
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

        /* Astrolabio giratorio central + 3 sellos */
        .astrolabio-box {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-bottom: 24px;
        }

        .disco-solar {
            width: 68px;
            height: 68px;
            border-radius: 50%;
            border: 2px dashed #ffd166;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 16px;
            box-shadow: 0 0 25px rgba(255, 209, 102, 0.35);
            animation: girarDisco 14s linear infinite;
        }

        .disco-nucleo {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: radial-gradient(circle, #fff8eb, #e6b873);
            box-shadow: 0 0 15px #ffd166;
        }

        .sellos-fila {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
            width: 100%;
        }

        @media (max-width: 760px) {
            .sellos-fila { grid-template-columns: 1fr; }
        }

        .sello-item {
            background: rgba(20, 9, 4, 0.9);
            border: 1px solid #9c6631;
            border-top: 3px solid #ffd166;
            border-radius: 10px;
            padding: 15px;
            text-align: left;
            transition: transform 0.25s ease, border-color 0.25s ease;
        }

        .sello-item:hover {
            transform: translateY(-4px);
            border-color: #6ee7b7;
        }

        .sello-tag {
            font-family: 'Cinzel', serif;
            font-size: 11px;
            font-weight: 800;
            color: #ffd166;
            letter-spacing: 1.5px;
            margin-bottom: 5px;
            display: block;
        }

        .sello-desc {
            font-size: 12.5px;
            color: #d6c3b0;
            line-height: 1.45;
        }

        @keyframes girarDisco {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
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
            max-width: 1180px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 10px;
            flex-wrap: wrap;
            gap: 12px;
        }

        .tip-control {
            font-size: 12.5px;
color: #b89f88;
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
// 1. BARRA SUPERIOR
const topBar = crearEl("div", "top-bar", null, document.body);
const tituloGrupo = crearEl("div", "titulo-grupo", null, topBar);
crearEl("h1", "titulo-top", "EL ESPEJO SOLAR DE DONAJI", tituloGrupo);
crearEl("p", "subtitulo-top", "Valles Centrales - Defensa de los Cristales de Monte Alban", tituloGrupo);
const statsGrupo = crearEl("div", "stats-grupo", null, topBar);
crearEl("span", "stat-pill", "Guardian: " + nombreJugador, statsGrupo);
const pillVidas = crearEl("span", "stat-pill", "Escudos: ", statsGrupo);
const hudVidas = crearEl("span", "", "3", pillVidas);
const pillPts = crearEl("span", "stat-pill", "Sabiduria: ", statsGrupo);
const hudPts = crearEl("span", "", "0", pillPts);
pillPts.appendChild(document.createTextNode(" pts"));
// 2. PANEL ENIGMA SUPERIOR
const panelEnigma = crearEl("div", "panel-enigma", null, document.body);
crearEl("span", "etiqueta-codice", "Apunta el Espejo de Obsidiana y Dispara Pulsos Solares al Cristal Correcto", panelEnigma);
const txtPregunta = crearEl("div", "texto-pregunta", "Invocando los reflejos de Monte Alban...", panelEnigma);
// 3. ESCENARIO PANORAMICO
const escenario = crearEl("div", "escenario-amplio", null, document.body);
const cvs = crearEl("canvas", "", null, escenario);
cvs.id = "canvasEspejos";
cvs.width = 1120;
cvs.height = 460;
const ctx = cvs.getContext("2d");
// 4. BARRA INFERIOR
const footer = crearEl("div", "footer-acciones", null, document.body);
crearEl("span", "tip-control", "Mueve el raton o tu dedo para girar el Espejo Solar y haz clic (o toca) para disparar rayos de luz.", footer);
const botonesDer = crearEl("div", "botones-der", null, footer);
const btnInstrucciones = crearEl("button", "btn-codice btn-secundario", "INSTRUCCIONES", botonesDer);
const btnCambiar = crearEl("button", "btn-codice btn-secundario", "NUEVO CRISTAL", botonesDer);
const btnMapa = crearEl("button", "btn-codice btn-secundario", "IR AL MAPA", botonesDer);
// 5. MODAL DE INSTRUCCIONES UNICO
const pantInicio = crearEl("div", "pantalla-overlay", null, document.body);
const modalInicio = crearEl("div", "modal-codice", null, pantInicio);
crearEl("span", "etiqueta-codice", "Valles Centrales - Oaxaca Magico (J. I. Bustamante)", modalInicio);
crearEl("div", "box-titulo", "EL CODICE DE LOS ESPEJOS", modalInicio);
crearEl("div", "box-texto", "Atencion " + nombreJugador + ": desde lo alto de Monte Alban descienden cristales con mensajes cifrados sobre la Princesa Donaji. Protege el altar antes de que lleguen al suelo:", modalInicio);
const astrolabio = crearEl("div", "astrolabio-box", null, modalInicio);
const disco = crearEl("div", "disco-solar", null, astrolabio);
crearEl("div", "disco-nucleo", null, disco);
const sellosFila = crearEl("div", "sellos-fila", null, astrolabio);
const s1 = crearEl("div", "sello-item", null, sellosFila);
crearEl("span", "sello-tag", "01 / ORIENTA EL ESPEJO", s1);
crearEl("div", "sello-desc", "Mueve el cursor o desliza tu dedo sobre el templo para apuntar el rayo dorado.", s1);
const s2 = crearEl("div", "sello-item", null, sellosFila);
crearEl("span", "sello-tag", "02 / ROMPE EL CRISTAL", s2);
crearEl("div", "sello-desc", "Haz clic repetidamente para lanzar pulsos solares y destruir el cristal con la respuesta correcta antes de que caiga.", s2);
const s3 = crearEl("div", "sello-item", null, sellosFila);
crearEl("span", "sello-tag", "03 / REVELA EL CODICE", s3);
crearEl("div", "sello-desc", "Esquiva con tus disparos los orbes oscuros que orbitan los cristales y aprende la leyenda de Donaji.", s3);
const btnIniciar = crearEl("button", "btn-codice btn-pulso", "ACTIVAR ESPEJO SOLAR", modalInicio);
// 6. MODAL DE RESULTADO Y DATO CURIOSO
const pantResultado = crearEl("div", "pantalla-overlay", null, document.body);
pantResultado.style.display = "none";
const modalRes = crearEl("div", "modal-codice", null, pantResultado);
modalRes.style.maxWidth = "650px";
const resTitulo = crearEl("div", "box-titulo", "CRISTAL DESCIFRADO", modalRes);
const resDato = crearEl("div", "caja-dato-curioso", "", modalRes);
const btnContinuar = crearEl("button", "btn-codice btn-pulso", "SIGUIENTE CRISTAL", modalRes);
// --- SONIDOS ---
function tocarSonido(tipo) {
try {
const audioCtx = new (window.AudioContext || window.webkitAudioContext)();
const osc = audioCtx.createOscillator();
const gain = audioCtx.createGain();
osc.connect(gain);
gain.connect(audioCtx.destination);
if (tipo === 'laser') {
osc.type = 'sine';
osc.frequency.setValueAtTime(720, audioCtx.currentTime);
osc.frequency.exponentialRampToValueAtTime(280, audioCtx.currentTime + 0.12);
gain.gain.setValueAtTime(0.1, audioCtx.currentTime);
gain.gain.exponentialRampToValueAtTime(0.001, audioCtx.currentTime + 0.13);
osc.start(); osc.stop(audioCtx.currentTime + 0.13);
} else if (tipo === 'hit') {
osc.type = 'triangle';
osc.frequency.setValueAtTime(500, audioCtx.currentTime);
osc.frequency.exponentialRampToValueAtTime(820, audioCtx.currentTime + 0.08);
gain.gain.setValueAtTime(0.1, audioCtx.currentTime);
gain.gain.exponentialRampToValueAtTime(0.001, audioCtx.currentTime + 0.09);
osc.start(); osc.stop(audioCtx.currentTime + 0.09);
} else if (tipo === 'ok') {
osc.type = 'sine';
osc.frequency.setValueAtTime(523.25, audioCtx.currentTime);
osc.frequency.setValueAtTime(659.25, audioCtx.currentTime + 0.11);
osc.frequency.setValueAtTime(783.99, audioCtx.currentTime + 0.22);
osc.frequency.setValueAtTime(1046.5, audioCtx.currentTime + 0.33);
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
// --- BANCO DE 12 PREGUNTAS SOBRE DONAJI ---
const bancoDonaji = new Array(
{
q: "Que senal envio la Princesa Donaji a su padre Cosijoeza para advertirle del ataque?",
ops: new Array("Un lirio silvestre con un mensajero", "Un enjambre de flechas encendidas"),
correcta: 0,
dato: "Cronica de Monte Alban: Donaji envio un mensaje secreto con un lirio blanco para avisar a los guerreros zapotecos y proteger Zaachila."
},
{
q: "A que pueblo originario de los Valles Centrales pertenecia la Princesa Donaji?",
ops: new Array("Al pueblo Zapoteco", "Al Imperio Mexica"),
correcta: 0,
dato: "Historia de Oaxaca: Donaji era hija del soberano zapoteco Cosijoeza y de la princesa Coyolicatzin."
},
{
q: "Quien era el principe mixteco que admiro la valentia y nobleza de Donaji?",
ops: new Array("El principe Nucano", "El rey Condoy"),
correcta: 0,
dato: "Relato Historico: El principe mixteco Nucano trato a Donaji con gran respeto y honor mientras estuvo en Monte Alban."
},
{
q: "Que flor broto milagrosamente en el sitio donde descansaba Donaji junto al rio Atoyac?",
ops: new Array("Un lirio blanco intacto", "Una flor de cempasuchil"),
correcta: 0,
dato: "Simbolo de Oaxaca: El lirio blanco que broto sobre su tumba se convirtio en el emblema oficial de la ciudad de Oaxaca de Juarez."
},
{
q: "En que emblematica zona arqueologica de los Valles Centrales se desarrolla esta leyenda?",
ops: new Array("Monte Alban", "Teotihuacan"),
correcta: 0,
dato: "Patrimonio Cultural: Monte Alban fue el gran centro ceremonial zapoteco que domina los Valles Centrales desde las alturas."
},
{
q: "Cual fue el proposito por el que Donaji acepto ir como rehen de honor ante los mixtecos?",
ops: new Array("Sellar la paz entre ambos pueblos", "Explorar tierras lejanas"),
correcta: 0,
dato: "Sacrificio Noble: Donaji entrego su libertad como prenda de paz para detener la guerra en los Valles Centrales."
},
{
q: "Que ciudad capital tiene el perfil de la Princesa Donaji en su escudo oficial?",
ops: new Array("Oaxaca de Juarez", "Miahuatlan"),
correcta: 0,
dato: "Identidad Oaxaquena: El escudo de Oaxaca de Juarez honra la memoria de Donaji con el lirio que simboliza su pureza."
},
{
q: "Que significa el nombre zapoteco 'Donaji'?",
ops: new Array("Alma grande", "Flor de primavera"),
correcta: 0,
dato: "Lengua Didxaza: En zapoteco, Donaji significa 'Alma Grande', reflejando su generosidad y amor por su pueblo."
},
{
q: "Quien era el padre de la Princesa Donaji y gran gobernante de Zaachila?",
ops: new Array("El rey Cosijoeza", "El emperador Moctezuma"),
correcta: 0,
dato: "Linaje Real: Cosijoeza goberno el senorio zapoteco de Zaachila con sabiduria y estrategia."
},
{
q: "Que espectaculo tradicional se presenta cada julio en el Cerro del Fortin en honor a Donaji?",
ops: new Array("Donaji... La Leyenda", "La Guelaguetza del Mar"),
correcta: 0,
dato: "Tradicion Viva: Cada ano durante las fiestas de julio, cientos de artistas escenifican la leyenda de Donaji en el Auditorio Guelaguetza."
},
{
q: "Que rio de los Valles Centrales aparece en la leyenda donde un pastor hallo el lirio blanco?",
ops: new Array("El Rio Atoyac", "El Rio Papaloapan"),
correcta: 0,
dato: "Geografia Local: El rio Atoyac recorre los Valles Centrales pasando junto a Oaxaca de Juarez y Zaachila."
},
{
q: "Al final de la leyenda, que ensenanza dejaron mixtecos y zapotecos para Oaxaca?",
ops: new Array("Union, respeto y paz duradera", "Envidia y batallas eternas"),
correcta: 0,
dato: "Mensaje de Paz: El sacrificio de Donaji inspiro la reconciliacion y el respeto mutuo entre los pueblos de Oaxaca."
}
);
let indicesDisponibles = [];
let preguntaActiva = {};
let puntos = 0;
let vidas = 3;
let juegoActivo = false;
let t = 0;

const espejo = { x: 560, y: 415, angulo: -Math.PI / 2 };

let cristales = [];
let disparos = [];
let particulas = [];

function obtenerPreguntaSinRepetir() {
    if (indicesDisponibles.length === 0) {
        for (let i = 0; i < bancoDonaji.length; i++) {
            indicesDisponibles.push(i);
        }
    }
    const pos = Math.floor(Math.random() * indicesDisponibles.length);
    const idx = indicesDisponibles.splice(pos, 1)[0];
    return bancoDonaji[idx];
}

function lanzarParticulas(x, y, color) {
    for (let i = 0; i < 26; i++) {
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

function prepararCristales() {
    disparos = [];
    preguntaActiva = obtenerPreguntaSinRepetir();
    txtPregunta.textContent = preguntaActiva.q;

    const izqCorrecta = Math.random() > 0.5;
    const velCaida = 0.52 + Math.min(0.45, puntos / 250);

    cristales = [
        {
            x: 310,
            y: 75,
            r: 42,
            vy: velCaida,
            energia: 3,
            maxEnergia: 3,
            txt: izqCorrecta ? preguntaActiva.ops[0] : preguntaActiva.ops[1],
            correcto: izqCorrecta,
            color: "#ffd166",
            anguloGuardia: 0
        },
        {
            x: 810,
            y: 75,
            r: 42,
            vy: velCaida,
            energia: 3,
            maxEnergia: 3,
            txt: izqCorrecta ? preguntaActiva.ops[1] : preguntaActiva.ops[0],
            correcto: !izqCorrecta,
            color: "#ffd166",
            anguloGuardia: Math.PI
        }
    ];
}

function actualizarApuntado(clientX, clientY) {
    const rect = cvs.getBoundingClientRect();
    const scaleX = cvs.width / rect.width;
    const scaleY = cvs.height / rect.height;
    const mx = (clientX - rect.left) * scaleX;
    const my = (clientY - rect.top) * scaleY;

    let ang = Math.atan2(my - espejo.y, mx - espejo.x);
    if (ang > -0.22) ang = -0.22;
    if (ang < -Math.PI + 0.22) ang = -Math.PI + 0.22;
    espejo.angulo = ang;
}

function dispararPulsoSolar() {
    if (!juegoActivo) return;
    tocarSonido('laser');
    const vel = 12;
    disparos.push({
        x: espejo.x + Math.cos(espejo.angulo) * 34,
        y: espejo.y + Math.sin(espejo.angulo) * 34,
        vx: Math.cos(espejo.angulo) * vel,
        vy: Math.sin(espejo.angulo) * vel,
        r: 8
    });
}

cvs.addEventListener("mousemove", e => actualizarApuntado(e.clientX, e.clientY));
cvs.addEventListener("click", e => {
    actualizarApuntado(e.clientX, e.clientY);
    dispararPulsoSolar();
});
cvs.addEventListener("touchstart", e => {
    e.preventDefault();
    actualizarApuntado(e.touches[0].clientX, e.touches[0].clientY);
    dispararPulsoSolar();
}, { passive: false });

function iniciarJuego() {
    tocarSonido('ok');
    pantInicio.style.display = "none";
    vidas = 3;
    puntos = 0;
    hudVidas.textContent = "3";
    hudPts.textContent = "0";
    prepararCristales();
    juegoActivo = true;
}

function resolverRonda(exito, motivoTiempo) {
    if (!juegoActivo) return;
    juegoActivo = false;
    disparos = [];

    if (exito) {
        tocarSonido('ok');
        puntos += 25;
        hudPts.textContent = puntos;
        resTitulo.textContent = "CRISTAL DE VERDAD LIBERADO (+25 PTS)";
        resTitulo.style.color = "#6ee7b7";
        resDato.textContent = preguntaActiva.dato;
    } else {
        tocarSonido('err');
        vidas--;
        hudVidas.textContent = vidas;
        escenario.classList.add("flash-dano");
        setTimeout(() => escenario.classList.remove("flash-dano"), 500);

        if (motivoTiempo) {
            resTitulo.textContent = "EL CRISTAL TOCO EL ALTAR (-1 ESCUDO)";
            resTitulo.style.color = "#ff8fa3";
            resDato.textContent = "Se agoto el tiempo antes de romper el cristal correcto. " + preguntaActiva.dato;
        } else {
            resTitulo.textContent = "CRISTAL EQUIVOCADO (-1 ESCUDO)";
            resTitulo.style.color = "#ff8fa3";
            resDato.textContent = "Rompiste el sello incorrecto. " + preguntaActiva.dato;
        }
    }

    if (vidas <= 0) {
        resTitulo.textContent = "ALTAR DE MONTE ALBAN CUBIERTO";
        resTitulo.style.color = "#ff8fa3";
        resDato.textContent = "Te quedaste sin escudos solares. Reuniste " + puntos + " puntos de sabiduria. " + preguntaActiva.dato;
        btnContinuar.textContent = "REINICIAR DEFENSA";
        btnContinuar.onclick = () => {
            pantResultado.style.display = "none";
            iniciarJuego();
        };
    } else {
        btnContinuar.textContent = "SIGUIENTE CRISTAL";
        btnContinuar.onclick = () => {
            pantResultado.style.display = "none";
            prepararCristales();
            juegoActivo = true;
        };
    }

    pantResultado.style.display = "flex";
}

function dibujarEscenaEspejos() {
    requestAnimationFrame(dibujarEscenaEspejos);
    t++;
    ctx.clearRect(0, 0, cvs.width, cvs.height);

    // 1. Fondo nocturno de la Plaza Ceremonial
    let bg = ctx.createRadialGradient(560, 400, 40, 560, 220, 680);
    bg.addColorStop(0, "#2e160a");
    bg.addColorStop(0.55, "#170a04");
    bg.addColorStop(1, "#0a0401");
    ctx.fillStyle = bg;
    ctx.fillRect(0, 0, cvs.width, cvs.height);

    // 2. Silueta de piramides
    ctx.fillStyle = "rgba(18, 8, 3, 0.85)";
    ctx.beginPath();
    ctx.moveTo(0, 360);
    ctx.lineTo(140, 250); ctx.lineTo(280, 250); ctx.lineTo(360, 340);
    ctx.lineTo(760, 340); ctx.lineTo(840, 250); ctx.lineTo(980, 250); ctx.lineTo(1120, 360);
    ctx.lineTo(1120, 460); ctx.lineTo(0, 460);
    ctx.closePath();
    ctx.fill();

    // 3. Linea limite del Altar
    ctx.strokeStyle = "rgba(255, 77, 109, 0.45)";
    ctx.lineWidth = 2;
    ctx.setLineDash([10, 8]);
    ctx.beginPath();
    ctx.moveTo(0, 365);
    ctx.lineTo(cvs.width, 365);
    ctx.stroke();
    ctx.setLineDash([]);

    // 4. Cristales Descendiendo + Orbes Oscuros Orbitales
    for (let i = 0; i < cristales.length; i++) {
        let cr = cristales[i];
        if (juegoActivo) {
            cr.y += cr.vy;
            cr.anguloGuardia += 0.045;

            if (cr.y + cr.r >= 365) {
                lanzarParticulas(cr.x, cr.y, "#ff4d6d");
                resolverRonda(false, true);
                break;
            }
        }

        let gx = cr.x + Math.cos(cr.anguloGuardia) * (cr.r + 22);
        let gy = cr.y + Math.sin(cr.anguloGuardia) * (cr.r + 22);

        ctx.save();
        ctx.shadowBlur = 12;
        ctx.shadowColor = "#ff4d6d";
        ctx.fillStyle = "#ff4d6d";
        ctx.beginPath();
        ctx.arc(gx, gy, 9, 0, Math.PI * 2);
        ctx.fill();
        ctx.restore();

        ctx.save();
        ctx.translate(cr.x, cr.y);
        ctx.shadowBlur = 22;
        ctx.shadowColor = cr.color;
        ctx.fillStyle = "rgba(46, 22, 10, 0.9)";
        ctx.strokeStyle = cr.color;
        ctx.lineWidth = 3;

        ctx.beginPath();
        for (let k = 0; k < 6; k++) {
            let a = (Math.PI / 3) * k - Math.PI / 6;
            let px = Math.cos(a) * cr.r;
            let py = Math.sin(a) * cr.r;
            if (k === 0) ctx.moveTo(px, py);
            else ctx.lineTo(px, py);
        }
        ctx.closePath();
        ctx.fill();
        ctx.stroke();

        for (let b = 0; b < cr.maxEnergia; b++) {
            ctx.fillStyle = b < cr.energia ? "#ffd166" : "rgba(255,255,255,0.15)";
            ctx.fillRect(-24 + b * 17, -6, 14, 12);
        }
        ctx.restore();

        ctx.font = "bold 12.5px 'Montserrat', sans-serif";
        let anchoTxt = Math.max(240, ctx.measureText(cr.txt).width + 26);
        ctx.fillStyle = "rgba(24, 11, 5, 0.94)";
        ctx.strokeStyle = cr.color;
        ctx.lineWidth = 1.5;
        ctx.fillRect(cr.x - anchoTxt / 2, cr.y + cr.r + 14, anchoTxt, 28);
        ctx.strokeRect(cr.x - anchoTxt / 2, cr.y + cr.r + 14, anchoTxt, 28);

        ctx.fillStyle = "#ffffff";
        ctx.textAlign = "center";
        ctx.fillText(cr.txt, cr.x, cr.y + cr.r + 32);
    }

    // 5. Haz guia del Espejo Solar
    if (juegoActivo) {
        ctx.save();
        ctx.strokeStyle = "rgba(255, 209, 102, 0.35)";
        ctx.lineWidth = 2;
        ctx.setLineDash([6, 8]);
        ctx.beginPath();
        ctx.moveTo(espejo.x, espejo.y);
        ctx.lineTo(espejo.x + Math.cos(espejo.angulo) * 350, espejo.y + Math.sin(espejo.angulo) * 350);
        ctx.stroke();
        ctx.restore();
    }

    // 6. Espejo Solar Giratorio
    ctx.save();
    ctx.translate(espejo.x, espejo.y);
    ctx.rotate(espejo.angulo + Math.PI / 2);
    ctx.shadowBlur = 22;
    ctx.shadowColor = "#ffd166";
    ctx.fillStyle = "#4a230d";
    ctx.strokeStyle = "#ffd166";
    ctx.lineWidth = 2.5;
    ctx.fillRect(-28, -8, 56, 16);
    ctx.strokeRect(-28, -8, 56, 16);

    ctx.fillStyle = "#fff8eb";
    ctx.fillRect(-22, -11, 44, 5);
    ctx.restore();

    ctx.fillStyle = "#2e160a";
    ctx.strokeStyle = "#b87a3d";
    ctx.lineWidth = 2;
    ctx.beginPath();
    ctx.arc(espejo.x, espejo.y + 16, 34, Math.PI, 0, false);
    ctx.fill();
    ctx.stroke();

    // 7. Disparos Solares y Colisiones
    for (let i = disparos.length - 1; i >= 0; i--) {
        let d = disparos[i];
        d.x += d.vx;
        d.y += d.vy;

        if (d.x < 0 || d.x > cvs.width || d.y < 0) {
            disparos.splice(i, 1);
            continue;
        }

        ctx.save();
        ctx.shadowBlur = 18;
        ctx.shadowColor = "#ffd166";
        ctx.fillStyle = "#ffffff";
        ctx.beginPath();
        ctx.arc(d.x, d.y, d.r, 0, Math.PI * 2);
        ctx.fill();
        ctx.restore();

        for (let j = 0; j < cristales.length; j++) {
            let cr = cristales[j];

let gx = cr.x + Math.cos(cr.anguloGuardia) * (cr.r + 22);
let gy = cr.y + Math.sin(cr.anguloGuardia) * (cr.r + 22);
if (Math.hypot(d.x - gx, d.y - gy) <= 16) {
tocarSonido('err');
lanzarParticulas(gx, gy, "#ff4d6d");
disparos.splice(i, 1);
break;
}
if (Math.hypot(d.x - cr.x, d.y - cr.y) <= cr.r + d.r) {
disparos.splice(i, 1);
cr.energia--;
tocarSonido('hit');
lanzarParticulas(d.x, d.y, "#ffd166");
if (cr.energia <= 0) {
lanzarParticulas(cr.x, cr.y, cr.correcto ? "#6ee7b7" : "#ff4d6d");
resolverRonda(cr.correcto, false);
}
break;
}
}
}
// 8. Particulas
for (let i = particulas.length - 1; i >= 0; i--) {
let p = particulas[i];
p.x += p.vx;
p.y += p.vy;
p.vida -= 0.03;
if (p.vida <= 0) {
particulas.splice(i, 1);
continue;
}
ctx.globalAlpha = p.vida;
ctx.fillStyle = p.color;
ctx.beginPath();
ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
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
btnIniciar.onclick = iniciarJuego;
btnInstrucciones.onclick = () => {
tocarSonido('hit');
juegoActivo = false;
pantInicio.style.display = "flex";
};
btnCambiar.onclick = () => {
tocarSonido('hit');
if (juegoActivo) prepararCristales();
};
btnMapa.textContent = "VOLVER A JUEGOS";
btnMapa.onclick = () => {
location.href = '../tarjetas_juegos/valles_centrales.php';
};
prepararCristales();
dibujarEscenaEspejos();
animarFondo();
</script></body></html>