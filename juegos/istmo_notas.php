<?php
session_start();
$nombre = isset($_SESSION['alumno_nombre']) ? $_SESSION['alumno_nombre'] : "Explorador";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>La Llorona del Istmo - Noche Magica en Tehuantepec</title>
    <link rel="preconnect" href="https://googleapis.com">
    <link rel="preconnect" href="https://gstatic.com" crossorigin>
    <link href="https://googleapis.com" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            background-color: #120703;
            background-image: radial-gradient(circle at 50% 0%, #331709 0%, #140803 65%, #080301 100%);
            color: #f3e5d8;
            font-family: 'Montserrat', sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 14px 22px;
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

        /* CONTENEDOR PANORAMICO CON HUD FLOTANTE INTEGRADO */
        .mundo-istmo {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 1200px;
            height: 560px;
            border-radius: 18px;
            overflow: hidden;
            border: 1.5px solid #c98842;
            box-shadow: 0 25px 75px rgba(0, 0, 0, 0.95), 0 0 40px rgba(230, 184, 115, 0.15);
            background: #070d12;
        }

        canvas#canvasIstmo {
            width: 100%;
            height: 100%;
            display: block;
            cursor: pointer;
            touch-action: none;
        }

        /* CAPSULAS FLOTANTES SOBRE EL ESCENARIO */
        .hud-flotante-sup {
            position: absolute;
            top: 16px;
            left: 20px;
            right: 20px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            pointer-events: none;
            z-index: 5;
            gap: 12px;
            flex-wrap: wrap;
        }

        .titulo-flotante {
            background: rgba(20, 9, 4, 0.78);
            backdrop-filter: blur(6px);
            border: 1px solid rgba(212, 149, 74, 0.5);
            border-radius: 12px;
            padding: 10px 18px;
        }

        .titulo-top {
            font-family: 'Cinzel', serif;
            color: #ffd166;
            font-weight: 800;
            letter-spacing: 2.5px;
            font-size: 19px;
            text-shadow: 0 2px 12px rgba(255, 209, 102, 0.4);
        }

        .subtitulo-top {
            font-size: 11.5px;
            color: #d6c3b0;
        }

        .stats-flotantes {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .stat-pill {
            background: rgba(24, 11, 5, 0.82);
            backdrop-filter: blur(6px);
            border: 1px solid #9c6631;
            color: #ffd166;
            padding: 8px 14px;
            border-radius: 20px;
            font-weight: 700;
            font-size: 12px;
            letter-spacing: 0.5px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.6);
        }

        /* RADAR DE ALERTA INFERIOR FLOTANTE */
        .hud-flotante-inf {
            position: absolute;
            bottom: 16px;
            left: 20px;
            right: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 5;
            gap: 12px;
            flex-wrap: wrap;
        }

        .radar-sigilo {
            background: rgba(20, 9, 4, 0.85);
            backdrop-filter: blur(6px);
            border: 1px solid #6ee7b7;
            border-radius: 30px;
            padding: 9px 20px;
            font-family: 'Cinzel', serif;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1.5px;
            color: #6ee7b7;
            box-shadow: 0 0 20px rgba(110, 231, 183, 0.2);
            transition: all 0.25s ease;
        }

        .radar-sigilo.peligro {
            border-color: #ff4d6d;
            color: #ff8fa3;
            box-shadow: 0 0 25px rgba(255, 77, 109, 0.5);
            animation: latidoPeligro 0.5s infinite alternate;
        }

        @keyframes latidoPeligro {
            from { transform: scale(1); }
            to { transform: scale(1.04); }
        }

        .botones-flotantes {
            display: flex;
            gap: 10px;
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

        .libro-abierto {
            background: linear-gradient(155deg, #2b1408 0%, #170903 100%);
            border: 1.5px solid #d4954a;
            border-radius: 16px;
            max-width: 900px;
            width: 100%;
            display: grid;
            grid-template-columns: 1.05fr 1.25fr;
            overflow: hidden;
            box-shadow: 0 28px 75px rgba(0, 0, 0, 0.95);
            text-align: left;
        }

        @media (max-width: 780px) {
            .libro-abierto { grid-template-columns: 1fr; }
        }

        .pagina-izq {
            background: linear-gradient(180deg, rgba(74, 35, 13, 0.55) 0%, rgba(20, 9, 4, 0.9) 100%);
            padding: 32px 28px;
            border-right: 1px solid rgba(212, 149, 74, 0.35);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .pagina-der {
            padding: 30px 32px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .etiqueta-codice {
            font-family: 'Cinzel', serif;
            font-size: 11px;
            letter-spacing: 2.5px;
            color: #e6b873;
            text-transform: uppercase;
            margin-bottom: 8px;
            display: block;
            font-weight: 700;
        }

        .box-titulo {
            font-family: 'Cinzel', serif;
            color: #ffd166;
            font-size: 24px;
            font-weight: 800;
            letter-spacing: 2px;
            margin-bottom: 12px;
            line-height: 1.25;
            text-transform: uppercase;
        }

        .cronica-texto {
            font-size: 13.5px;
            color: #e8dccf;
            line-height: 1.65;
            margin-bottom: 18px;
        }

        .cita-autor {
            font-family: 'Cinzel', serif;
            font-size: 11.5px;
            color: #e6b873;
            border-top: 1px solid rgba(230, 184, 115, 0.25);
            padding-top: 10px;
        }

        .claves-lista {
            display: flex;
            flex-direction: column;
            gap: 14px;
            margin: 12px 0 22px 0;
        }

        .clave-renglon {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            padding-bottom: 12px;
            border-bottom: 1px dashed rgba(184, 122, 61, 0.35);
        }

        .clave-renglon:last-child { border-bottom: none; }

        .nota-badge {
            flex-shrink: 0;
            padding: 5px 10px;
            background: #1a0b04;
            border: 1.5px solid #5ce1e6;
            border-radius: 6px;
            font-family: 'Cinzel', serif;
            font-size: 11px;
            font-weight: 800;
            color: #5ce1e6;
            box-shadow: 0 0 12px rgba(92, 225, 230, 0.25);
        }

        .clave-titulo {
            font-family: 'Cinzel', serif;
            font-size: 13.5px;
            font-weight: 700;
            color: #ffd166;
            margin-bottom: 3px;
        }

        .clave-desc {
            font-size: 12.5px;
            color: #d6c3b0;
            line-height: 1.45;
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
            border-left: 4px solid #5ce1e6;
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
            padding: 12px 26px;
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
background: rgba(24, 11, 5, 0.85);
backdrop-filter: blur(6px);
border-color: #9c6631;
color: #e8dccf;
padding: 9px 18px;
font-size: 11px;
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
// CONTENEDOR PANORAMICO INTEGRADO
const mundo = crearEl("div", "mundo-istmo", null, document.body);
// HUD FLOTANTE SUPERIOR
const hudSup = crearEl("div", "hud-flotante-sup", null, mundo);
const titFlot = crearEl("div", "titulo-flotante", null, hudSup);
crearEl("h1", "titulo-top", "LA LLORONA DEL ISTMO", titFlot);
crearEl("p", "subtitulo-top", "Noche Magica en las Riberas de Tehuantepec", titFlot);
const statsFlot = crearEl("div", "stats-flotantes", null, hudSup);
crearEl("span", "stat-pill", "Viajero: " + nombreJugador, statsFlot);
const pillLuz = crearEl("span", "stat-pill", "Llama: ", statsFlot);
const hudLuz = crearEl("span", "", "3", pillLuz);
const pillAlt = crearEl("span", "stat-pill", "Altares: ", statsFlot);
const hudAlt = crearEl("span", "", "0", pillAlt);
pillAlt.appendChild(document.createTextNode(" / 5"));
const pillPts = crearEl("span", "stat-pill", "Sabiduria: ", statsFlot);
const hudPts = crearEl("span", "", "0", pillPts);
pillPts.appendChild(document.createTextNode(" pts"));
// CANVAS DE ESCENA MAGICA
const cvs = crearEl("canvas", "", null, mundo);
cvs.id = "canvasIstmo";
cvs.width = 1180;
cvs.height = 560;
const ctx = cvs.getContext("2d");
// HUD FLOTANTE INFERIOR
const hudInf = crearEl("div", "hud-flotante-inf", null, mundo);
const estadoSigilo = crearEl("div", "radar-sigilo", "CAMINO SERENO - AVANZA HACIA EL ALTAR DE FLORES", hudInf);
const botonesFlot = crearEl("div", "botones-flotantes", null, hudInf);
const btnInstrucciones = crearEl("button", "btn-codice btn-secundario", "CRONICA", botonesFlot);
const btnReiniciar = crearEl("button", "btn-codice btn-secundario", "NUEVO ALTAR", botonesFlot);
const btnMapa = crearEl("button", "btn-codice btn-secundario", "SALIR AL MAPA", botonesFlot);
// MODAL DE INSTRUCCIONES: LIBRO ABIERTO EN 2 COLUMNAS
const pantInicio = crearEl("div", "pantalla-overlay", null, document.body);
const libro = crearEl("div", "libro-abierto", null, pantInicio);
const pagIzq = crearEl("div", "pagina-izq", null, libro);
const topIzq = crearEl("div", "", null, pagIzq);
crearEl("span", "etiqueta-codice", "Istmo de Tehuantepec - Ocho Susurros", topIzq);
crearEl("div", "box-titulo", "LA LLORONA DEL ISTMO", topIzq);
crearEl("div", "cronica-texto", "Bajo la luna llena de Tehuantepec, el viento nocturno arrastra petalos de Guie'chachi y el canto melancolico que inspiro el son istmeno. Guia la vela de la Tehuana entre los arcos coloniales hasta consagrar los 5 altares sagrados, " + nombreJugador + ".", topIzq);
crearEl("div", "cita-autor", "", pagIzq);
const pagDer = crearEl("div", "pagina-der", null, libro);
const topDer = crearEl("div", "", null, pagDer);
crearEl("span", "etiqueta-codice", "Claves de Sigilo y Melodia", topDer);
const listaClaves = crearEl("div", "claves-lista", null, topDer);
const r1 = crearEl("div", "clave-renglon", null, listaClaves);
crearEl("span", "nota-badge", "MOVER", r1);
const info1 = crearEl("div", "", null, r1);
crearEl("div", "clave-titulo", "CAMINA HACIA EL ALTAR LUMINOSO", info1);
crearEl("div", "clave-desc", "Haz clic en el escenario, toca o usa W A S D / Flechas para llevar la luz de tu vela hasta el altar dorado.", info1);
const r2 = crearEl("div", "clave-renglon", null, listaClaves);
crearEl("span", "nota-badge", "SIGILO", r2);
const info2 = crearEl("div", "", null, r2);
crearEl("div", "clave-titulo", "DETENTE ANTE LA ONDA DEL LLANTO", info2);
crearEl("div", "clave-desc", "Cuando La Llorona emita un anillo de sonido azul, quedate inmóvil o entra en un Arco de Refugio para proteger tu llama.", info2);
const r3 = crearEl("div", "clave-renglon", null, listaClaves);
crearEl("span", "nota-badge", "SABER", r3);
const info3 = crearEl("div", "", null, r3);
crearEl("div", "clave-titulo", "DESCIFRA EL SON ISTMENO", info3);
crearEl("div", "clave-desc", "Al alcanzar cada altar responderas un enigma sobre Andres Henestrosa y las tradiciones del Istmo.", info3);
const btnIniciar = crearEl("button", "btn-codice btn-pulso", "ENCENDER VELA Y CAMINAR", pagDer);
// MODAL DE PREGUNTA
const pantEnigma = crearEl("div", "pantalla-overlay", null, document.body);
pantEnigma.style.display = "none";
const modalEnigma = crearEl("div", "modal-enigma", null, pantEnigma);
crearEl("span", "etiqueta-codice", "Altar de Guie'chachi Consagrado", modalEnigma);
crearEl("div", "box-titulo", "ENIGMA DEL ISTMO", modalEnigma);
const textoPregunta = crearEl("div", "pregunta-modal", "", modalEnigma);
const opcionesBox = crearEl("div", "opciones-stack", null, modalEnigma);
const btnOpc0 = crearEl("button", "btn-codice", "Opcion 1", opcionesBox);
const btnOpc1 = crearEl("button", "btn-codice", "Opcion 2", opcionesBox);
// MODAL DE DATO CURIOSO
const pantDato = crearEl("div", "pantalla-overlay", null, document.body);
pantDato.style.display = "none";
const modalDato = crearEl("div", "modal-enigma", null, pantDato);
const resTitulo = crearEl("div", "box-titulo", "CRONICA REVELADA", modalDato);
const resDato = crearEl("div", "caja-dato-curioso", "", modalDato);
const btnSeguir = crearEl("button", "btn-codice btn-pulso", "CONTINUAR RECORRIDO", modalDato);
// --- SONIDOS ---
function tocarSonido(tipo) {
try {
const audioCtx = new (window.AudioContext || window.webkitAudioContext)();
const osc = audioCtx.createOscillator();
const gain = audioCtx.createGain();
osc.connect(gain);
gain.connect(audioCtx.destination);
if (tipo === 'onda') {
osc.type = 'sine';
osc.frequency.setValueAtTime(340, audioCtx.currentTime);
osc.frequency.exponentialRampToValueAtTime(180, audioCtx.currentTime + 0.5);
gain.gain.setValueAtTime(0.06, audioCtx.currentTime);
gain.gain.exponentialRampToValueAtTime(0.001, audioCtx.currentTime + 0.52);
osc.start(); osc.stop(audioCtx.currentTime + 0.52);
} else if (tipo === 'altar') {
osc.type = 'triangle';
osc.frequency.setValueAtTime(440, audioCtx.currentTime);
osc.frequency.exponentialRampToValueAtTime(660, audioCtx.currentTime + 0.15);
gain.gain.setValueAtTime(0.1, audioCtx.currentTime);
gain.gain.exponentialRampToValueAtTime(0.001, audioCtx.currentTime + 0.16);
osc.start(); osc.stop(audioCtx.currentTime + 0.16);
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
osc.frequency.setValueAtTime(150, audioCtx.currentTime);
osc.frequency.linearRampToValueAtTime(75, audioCtx.currentTime + 0.35);
gain.gain.setValueAtTime(0.14, audioCtx.currentTime);
gain.gain.exponentialRampToValueAtTime(0.001, audioCtx.currentTime + 0.36);
osc.start(); osc.stop(audioCtx.currentTime + 0.36);
}
} catch (e) {}
}
// --- BANCO DE 12 PREGUNTAS ---
const bancoIstmo = new Array(
{
q: "Que celebre escritor oaxaqueno recopilo las leyendas y sones del Istmo en su libro 'Los hombres que disperso la danza'?",
ops: new Array("Andres Henestrosa", "Octavio Paz"),
correcta: 0,
dato: "Patrimonio Literario: Andres Henestrosa (nacido en Ixhuatan, Oaxaca) rescato los relatos zapotecos del Istmo y escribio versos inolvidables para el son de La Llorona."
},
{
q: "En que celebre cancion tradicional oaxaquena se inspiro la leyenda de La Llorona del Istmo?",
ops: new Array("El son istmeno de La Llorona", "El Jarabe Tapatio"),
correcta: 0,
dato: "Musica del Istmo: La Llorona es uno de los sones tradicionales mas emblematicos del Istmo de Tehuantepec, interpretado con marimba, guitarra y voz."
},
{
q: "Que flor blanca y aromatica del Istmo suelen llevar las mujeres tehuanas en su peinado?",
ops: new Array("La flor de Guie'chachi (Frangipani)", "La flor de Nochebuena"),
correcta: 0,
dato: "Simbolo Zapoteco: Guie'chachi significa 'flor blanca' en zapoteco del Istmo y es simbolo de pureza, fiesta y tradicion."
},
{
q: "De que esta decorado el traje de gala tradicional de la mujer tehuana?",
ops: new Array("Flores multicolores bordadas a mano", "Plumas de pavorreal"),
correcta: 0,
dato: "Arte Textil: El huipil y enagua de Tehuantepec llevan grandes flores bordadas con hilos de seda o estambre sobre terciopelo oscuro."
},
{
q: "Como se llaman las fiestas tradicionales mas importantes de los pueblos del Istmo de Tehuantepec?",
ops: new Array("Las Velas Istmenas", "Las Posadas de invierno"),
correcta: 0,
dato: "Tradicion Viva: Las Velas son celebraciones nocturnas llenas de musica, flores, regadas de frutas y convivencia comunitaria en Juchitan y Tehuantepec."
},
{
q: "Que lengua originaria se habla ampliamente en Juchitan y Tehuantepec, llamada 'Diidxaza'?",
ops: new Array("El Zapoteco del Istmo", "El Otomi"),
correcta: 0,
dato: "Riqueza Linguistica: El zapoteco del Istmo (Diidxaza, 'idioma de las nubes') tiene una gran tradicion poetica y musical."
},
{
q: "Como se llama el resplandor de encaje blanco que enmarca el rostro de las mujeres en las fiestas del Istmo?",
ops: new Array("El Bidaaniro o Huipil Grande", "El Rebozo de bolita"),
correcta: 0,
dato: "Indumentaria Sagrada: El huipil grande de encaje almidonado se lleva puesto en la cabeza durante las procesiones y ceremonias religiosas del Istmo."
},
{
q: "Que fenomeno climatico caracteriza al Istmo de Tehuantepec durante gran parte del ano?",
ops: new Array("Los fuertes vientos del norte", "Las nevadas intensas"),
correcta: 0,
dato: "Geografia del Istmo: Al ser la franja mas estrecha entre el Golfo de Mexico y el Pacifico, por el Istmo cruzan poderosos vientos."
},
{
q: "Que otro famoso son istmeno se baila con gran elegancia y sentimiento en las Velas?",
ops: new Array("La Sandunga", "La Bamba"),
correcta: 0,
dato: "Himno del Istmo: La Sandunga fue popularizada por el compositor oaxaqueno Maximo Ramon Ortiz en Tehuantepec."
},
{
q: "En los versos tradicionales de La Llorona del Istmo, que prenda se menciona en el celebre verso 'Salias del templo un dia...'?",
ops: new Array("Un huipil (o rebozo) que al pasar se estremecia", "Una armadura de acero"),
correcta: 0,
dato: "Poesia Popular: Las coplas de La Llorona del Istmo retratan la belleza de la mujer tehuana saliendo del templo entre velas y flores."
},
{
q: "Que instrumento de madera de teclas melodiosas es protagonista en la musica tradicional del Istmo?",
ops: new Array("La Marimba", "La Gaita escocesa"),
correcta: 0,
dato: "Sonido del Sur: La marimba acompana tanto los sones alegres como las melodias nostalgicas del Istmo de Tehuantepec."
},
{
q: "Que ciudades son dos de los centros culturales mas importantes del Istmo de Tehuantepec?",
ops: new Array("Santo Domingo Tehuantepec y Juchitan", "Tlaxiaco y Huajuapan"),
correcta: 0,
dato: "Mapa Regional: Tehuantepec y Juchitan de Zaragoza son el corazon cultural, artesanal y musical del Istmo oaxaqueno."
}
);
let indicesDisponibles = [];
let preguntaActiva = {};
let puntos = 0;
let vidas = 3;
let altaresCompletados = 0;
let juegoActivo = false;
let t = 0;
let cooldownGolpe = 0;
// Jugadora + Estela magica
const jugadora = {
x: 150,
y: 360,
targetX: 150,
targetY: 360,
moviendose: false,
estela: []
};
// Espectro de La Llorona
const espectro = {
x: 590,
y: 280,
vx: 1.9,
vy: 1.4,
timerOnda: 0
};
let ondasLlanto = [];
// Altar objetivo
let altar = { x: 980, y: 360, r: 36 };
// Arcos de Refugio (Zonas Seguras)
const pilares = [
{ x: 380, y: 245, r: 42 },
{ x: 380, y: 440, r: 42 },
{ x: 800, y: 245, r: 42 },
{ x: 800, y: 440, r: 42 }
];
// Petalos de Guie'chachi y luciernagas arrastrados por el viento del Istmo
let petalosViento = Array.from({length: 28}, () => ({
x: Math.random() * 1180,
y: Math.random() * 560,
vx: 1.4 + Math.random() * 1.8,
vy: (Math.random() - 0.5) * 0.8,
tam: 3 + Math.random() * 3,
rot: Math.random() * Math.PI * 2,
esFlor: Math.random() > 0.45
}));
let particulasLuz = [];
function obtenerPreguntaSinRepetir() {
if (indicesDisponibles.length === 0) {
for (let i = 0; i < bancoIstmo.length; i++) {
indicesDisponibles.push(i);
}
}
const pos = Math.floor(Math.random() * indicesDisponibles.length);
const idx = indicesDisponibles.splice(pos, 1)[0];
return bancoIstmo[idx];
}
function posicionarNuevoAltar() {
if (jugadora.x < 590) {
altar.x = 980 + (Math.random() - 0.5) * 80;
} else {
altar.x = 180 + (Math.random() - 0.5) * 80;
}
altar.y = 220 + Math.random() * 250;
}
function crearDestellos(x, y, color) {
for (let i = 0; i < 28; i++) {
particulasLuz.push({
x: x,
y: y,
vx: (Math.random() - 0.5) * 7,
vy: (Math.random() - 0.5) * 7,
r: Math.random() * 4 + 1.5,
vida: 1,
color: color
});
}
}
function moverHacia(clientX, clientY) {
if (!juegoActivo) return;
const rect = cvs.getBoundingClientRect();
const scaleX = cvs.width / rect.width;
const scaleY = cvs.height / rect.height;
jugadora.targetX = Math.max(45, Math.min(cvs.width - 45, (clientX - rect.left) * scaleX));
jugadora.targetY = Math.max(175, Math.min(cvs.height - 65, (clientY - rect.top) * scaleY));
}
cvs.addEventListener("click", e => moverHacia(e.clientX, e.clientY));
cvs.addEventListener("touchstart", e => {
e.preventDefault();
moverHacia(e.touches[0].clientX, e.touches[0].clientY);
}, { passive: false });
const teclas = {};
window.addEventListener("keydown", e => { teclas[e.key.toLowerCase()] = true; });
window.addEventListener("keyup", e => { teclas[e.key.toLowerCase()] = false; });
function iniciarAventura() {
tocarSonido('ok');
pantInicio.style.display = "none";
vidas = 3;
puntos = 0;
altaresCompletados = 0;
hudLuz.textContent = "3";
hudPts.textContent = "0";
hudAlt.textContent = "0";
jugadora.x = 150;
jugadora.y = 360;
jugadora.targetX = 150;
jugadora.targetY = 360;
jugadora.estela = [];
ondasLlanto = [];
posicionarNuevoAltar();
juegoActivo = true;
}
function abrirEnigmaAltar() {
juegoActivo = false;
tocarSonido('altar');
crearDestellos(altar.x, altar.y, "#ffd166");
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
pantEnigma.style.display = "flex";
}
function responderAltar(esCorrecta) {
pantEnigma.style.display = "none";
if (esCorrecta) {
tocarSonido('ok');
puntos += 25;
altaresCompletados++;
hudPts.textContent = puntos;
hudAlt.textContent = altaresCompletados;
resTitulo.textContent = "ALTAR CONSAGRADO (+25 PTS)";
resTitulo.style.color = "#6ee7b7";
resDato.textContent = preguntaActiva.dato;
} else {
tocarSonido('err');
vidas--;
hudLuz.textContent = vidas;
mundo.classList.add("flash-dano");
setTimeout(() => mundo.classList.remove("flash-dano"), 500);
resTitulo.textContent = "EL VIENTO APAGO UNA LLAMA (-1 LUZ)";
resTitulo.style.color = "#ff8fa3";
resDato.textContent = "Repaso del Istmo: " + preguntaActiva.dato;
}
if (vidas <= 0) {
resTitulo.textContent = "LA VELA SE APAGO EN LA NOCHE";
resTitulo.style.color = "#ff8fa3";
resDato.textContent = "El viento del Istmo extinguio tu luz. Reuniste " + puntos + " puntos de sabiduria. " + preguntaActiva.dato;
btnSeguir.textContent = "ENCENDER VELA DE NUEVO";
btnSeguir.onclick = () => {
pantDato.style.display = "none";
iniciarAventura();
};
} else if (altaresCompletados >= 5) {
resTitulo.textContent = "GUARDIAN DE LAS VELAS ISTMENAS";
resTitulo.style.color = "#ffd166";
resDato.textContent = "Has iluminado los 5 altares de Guie'chachi y reunido " + puntos + " puntos de sabiduria sobre La Llorona del Istmo.";
btnSeguir.textContent = "JUGAR DE NUEVO";
btnSeguir.onclick = () => {
pantDato.style.display = "none";
iniciarAventura();
};
} else {
btnSeguir.textContent = "BUSCAR SIGUIENTE ALTAR";
btnSeguir.onclick = () => {
pantDato.style.display = "none";
posicionarNuevoAltar();
ondasLlanto = [];
juegoActivo = true;
};
}
pantDato.style.display = "flex";
}
btnOpc0.onclick = () => responderAltar(btnOpc0.dataset.ok === "1");
btnOpc1.onclick = () => responderAltar(btnOpc1.dataset.ok === "1");
function estaEnZonaSegura(x, y) {
for (let i = 0; i < pilares.length; i++) {
if (Math.hypot(x - pilares[i].x, y - pilares[i].y) <= pilares[i].r + 14) {
return true;
}
}
return false;
}
function dibujarEscenaIstmo() {
requestAnimationFrame(dibujarEscenaIstmo);
t++;
if (cooldownGolpe > 0) cooldownGolpe--;
ctx.clearRect(0, 0, cvs.width, cvs.height);
// 1. CIELO NOCTURNO Y HORIZONTE DEL RIO TEHUANTEPEC
let cielo = ctx.createLinearGradient(0, 0, 0, 175);
cielo.addColorStop(0, "#070c12");
cielo.addColorStop(1, "#182833");
ctx.fillStyle = cielo;
ctx.fillRect(0, 0, cvs.width, 175);
// Luna Llena Gigante con Halo Magico
ctx.save();
let haloLuna = ctx.createRadialGradient(940, 82, 15, 940, 82, 110);
haloLuna.addColorStop(0, "rgba(255, 241, 208, 0.45)");
haloLuna.addColorStop(0.5, "rgba(230, 184, 115, 0.15)");
haloLuna.addColorStop(1, "rgba(0, 0, 0, 0)");
ctx.fillStyle = haloLuna;
ctx.beginPath(); ctx.arc(940, 82, 110, 0, Math.PI * 2); ctx.fill();
ctx.fillStyle = "#fff8eb";
ctx.beginPath(); ctx.arc(940, 82, 30, 0, Math.PI * 2); ctx.fill();
ctx.restore();
// Silueta de cerros istmenos y palmeras en el horizonte
ctx.fillStyle = "#0b1318";
ctx.beginPath();
ctx.moveTo(0, 175);
ctx.quadraticCurveTo(220, 115, 450, 165);
ctx.quadraticCurveTo(720, 120, 1180, 175);
ctx.closePath();
ctx.fill();
// Agua del Rio Tehuantepec con reflejos lunares (y=155 a y=195)
let rio = ctx.createLinearGradient(0, 155, 0, 195);
rio.addColorStop(0, "#102833");
rio.addColorStop(1, "#091820");
ctx.fillStyle = rio;
ctx.fillRect(0, 155, cvs.width, 40);
// Destellos de luna sobre el agua
ctx.strokeStyle = "rgba(255, 241, 208, 0.3)";
ctx.lineWidth = 1.5;
for (let r = 0; r < 5; r++) {
let rx = 910 + Math.sin(t * 0.05 + r) * 18;
let rw = 24 - r * 3;
ctx.beginPath();
ctx.moveTo(rx - rw, 162 + r * 6);
ctx.lineTo(rx + rw, 162 + r * 6);
ctx.stroke();
}
// 2. EXPLANADA COLONIAL DE TEHUANTEPEC (y=195 hasta el fondo)
let suelo = ctx.createRadialGradient(590, 360, 60, 590, 360, 680);
suelo.addColorStop(0, "#1d1410");
suelo.addColorStop(0.65, "#120c09");
suelo.addColorStop(1, "#090503");
ctx.fillStyle = suelo;
ctx.fillRect(0, 195, cvs.width, cvs.height - 195);
// Muro colonial superior con arcos iluminados por faroles
ctx.fillStyle = "#26150c";
ctx.fillRect(0, 185, cvs.width, 18);
for (let ax = 80; ax < cvs.width; ax += 170) {
// Farol colonial dorado en el muro
ctx.save();
ctx.shadowBlur = 18;
ctx.shadowColor = "#ffd166";
ctx.fillStyle = "#ffd166";
ctx.beginPath();
ctx.arc(ax, 194, 4 + Math.sin(t * 0.15 + ax) * 1, 0, Math.PI * 2);
ctx.fill();
ctx.restore();
}
// 3. ARCOS / SANTUARIOS DE REFUGIO (Zonas Seguras)
pilares.forEach(p => {
ctx.save();
// Aura turquesa sutil de proteccion
let auraRef = ctx.createRadialGradient(p.x, p.y, 10, p.x, p.y, p.r + 12);
auraRef.addColorStop(0, "rgba(110, 231, 183, 0.16)");
auraRef.addColorStop(1, "rgba(110, 231, 183, 0)");
ctx.fillStyle = auraRef;
ctx.beginPath(); ctx.arc(p.x, p.y, p.r + 12, 0, Math.PI * 2); ctx.fill();
// Piedra circular labrada
ctx.fillStyle = "rgba(46, 22, 10, 0.92)";
ctx.strokeStyle = "#b87a3d";
ctx.lineWidth = 2;
ctx.beginPath(); ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2); ctx.fill(); ctx.stroke();
ctx.strokeStyle = "rgba(110, 231, 183, 0.45)";
ctx.setLineDash([5, 5]);
ctx.beginPath(); ctx.arc(p.x, p.y, p.r - 8, 0, Math.PI * 2); ctx.stroke();
ctx.setLineDash([]);
ctx.fillStyle = "#6ee7b7";
ctx.font = "bold 9.5px 'Cinzel', serif";
ctx.textAlign = "center";
ctx.fillText("REFUGIO", p.x, p.y + 3);
ctx.restore();
});
// 4. ALTAR DE FLORES DE GUIE'CHACHI (Objetivo)
ctx.save();
let pulsoAltar = Math.sin(t * 0.08) * 6;
ctx.shadowBlur = 30;
ctx.shadowColor = "#ffd166";
// Anillos de luz del altar
ctx.strokeStyle = "rgba(255, 209, 102, 0.45)";
ctx.lineWidth = 2;
ctx.beginPath(); ctx.arc(altar.x, altar.y, altar.r + pulsoAltar + 10, 0, Math.PI * 2); ctx.stroke();
ctx.strokeStyle = "#ffd166";
ctx.lineWidth = 3;
ctx.beginPath(); ctx.arc(altar.x, altar.y, altar.r, 0, Math.PI * 2); ctx.stroke();
ctx.fillStyle = "rgba(255, 209, 102, 0.22)";
ctx.fill();
// Flor de 5 petalos blancos en el centro del altar
ctx.translate(altar.x, altar.y);
ctx.rotate(t * 0.02);
ctx.fillStyle = "#fff8eb";
for (let fl = 0; fl < 5; fl++) {
ctx.rotate((Math.PI * 2) / 5);
ctx.beginPath();
ctx.ellipse(0, -10, 5, 10, 0, 0, Math.PI * 2);
ctx.fill();
}
ctx.fillStyle = "#ffd166";
ctx.beginPath(); ctx.arc(0, 0, 5, 0, Math.PI * 2); ctx.fill();
ctx.restore();
ctx.fillStyle = "#ffd166";
ctx.font = "bold 10.5px 'Cinzel', serif";
ctx.textAlign = "center";
ctx.fillText("ALTAR GUIE'CHACHI", altar.x, altar.y - 48);
// 5. MOVIMIENTO DE LA TEHUANA + ESTELA MAGICA
let prevX = jugadora.x;
let prevY = jugadora.y;
if (juegoActivo) {
const velTeclado = 4.4;
if (teclas["arrowup"] || teclas["w"]) jugadora.targetY -= velTeclado;
if (teclas["arrowdown"] || teclas["s"]) jugadora.targetY += velTeclado;
if (teclas["arrowleft"] || teclas["a"]) jugadora.targetX -= velTeclado;
if (teclas["arrowright"] || teclas["d"]) jugadora.targetX += velTeclado;
jugadora.targetX = Math.max(40, Math.min(cvs.width - 40, jugadora.targetX));
jugadora.targetY = Math.max(210, Math.min(cvs.height - 65, jugadora.targetY));
jugadora.x += (jugadora.targetX - jugadora.x) * 0.15;
jugadora.y += (jugadora.targetY - jugadora.y) * 0.15;
}
const desplazamiento = Math.hypot(jugadora.x - prevX, jugadora.y - prevY);
jugadora.moviendose = desplazamiento > 0.45;
if (jugadora.moviendose) {
jugadora.estela.push({ x: jugadora.x, y: jugadora.y, vida: 1 });
if (jugadora.estela.length > 16) jugadora.estela.shift();
}
// Dibujar estela magica dorada
for (let s = jugadora.estela.length - 1; s >= 0; s--) {
let pt = jugadora.estela[s];
pt.vida -= 0.04;
if (pt.vida <= 0) {
jugadora.estela.splice(s, 1);
continue;
}
ctx.fillStyle = "rgba(255, 209, 102, " + (pt.vida * 0.35) + ")";
ctx.beginPath();
ctx.arc(pt.x, pt.y, 8 * pt.vida, 0, Math.PI * 2);
ctx.fill();
}
// 6. PATRULLA DE LA LLORONA DEL ISTMO Y ONDAS SONORAS
if (juegoActivo) {
espectro.x += espectro.vx;
espectro.y += espectro.vy;
if (espectro.x < 160 || espectro.x > cvs.width - 160) espectro.vx *= -1;
if (espectro.y < 220 || espectro.y > cvs.height - 85) espectro.vy *= -1;
espectro.timerOnda++;
if (espectro.timerOnda >= 150) {
espectro.timerOnda = 0;
tocarSonido('onda');
ondasLlanto.push({ x: espectro.x, y: espectro.y, r: 22, maxR: 450, alpha: 0.95 });
}
}
let enPeligro = false;
for (let i = ondasLlanto.length - 1; i >= 0; i--) {
let o = ondasLlanto[i];
if (juegoActivo) {
o.r += 2.7;
o.alpha = 1 - (o.r / o.maxR);
}
if (o.r >= o.maxR) {
ondasLlanto.splice(i, 1);
continue;
}
ctx.save();
ctx.strokeStyle = "rgba(92, 225, 230, " + (o.alpha * 0.8) + ")";
ctx.lineWidth = 3.5;
ctx.beginPath(); ctx.arc(o.x, o.y, o.r, 0, Math.PI * 2); ctx.stroke();
// Doble anillo armonico
ctx.strokeStyle = "rgba(255, 255, 255, " + (o.alpha * 0.3) + ")";
ctx.lineWidth = 1.5;
ctx.beginPath(); ctx.arc(o.x, o.y, Math.max(0, o.r - 12), 0, Math.PI * 2); ctx.stroke();
ctx.restore();
let distJugadora = Math.hypot(jugadora.x - o.x, jugadora.y - o.y);
if (Math.abs(distJugadora - o.r) < 20) {
enPeligro = true;
if (juegoActivo && jugadora.moviendose && !estaEnZonaSegura(jugadora.x, jugadora.y) && cooldownGolpe === 0) {
cooldownGolpe = 75;
tocarSonido('err');
crearDestellos(jugadora.x, jugadora.y, "#ff4d6d");
vidas--;
hudLuz.textContent = vidas;
mundo.classList.add("flash-dano");
setTimeout(() => mundo.classList.remove("flash-dano"), 450);
if (vidas <= 0) {
responderAltar(false);
}
}
}
}
if (enPeligro) {
estadoSigilo.textContent = "ONDA DE LLANTO CERCA - QUEDATE QUIETO O ENTRA A UN REFUGIO";
estadoSigilo.classList.add("peligro");
} else {
estadoSigilo.textContent = "CAMINO SERENO - AVANZA HACIA EL ALTAR DE FLORES";
estadoSigilo.classList.remove("peligro");
}
// 7. ESPECTRO DE LA LLORONA CON VELO ONDULANTE
ctx.save();
ctx.translate(espectro.x, espectro.y + Math.sin(t * 0.06) * 7);
let auraEsp = ctx.createRadialGradient(0, 0, 8, 0, 0, 70);
auraEsp.addColorStop(0, "rgba(92, 225, 230, 0.35)");
auraEsp.addColorStop(1, "rgba(92, 225, 230, 0)");
ctx.fillStyle = auraEsp;
ctx.beginPath(); ctx.arc(0, 0, 70, 0, Math.PI * 2); ctx.fill();
// Velo etereo
let ondula = Math.sin(t * 0.12) * 6;
ctx.fillStyle = "rgba(220, 248, 255, 0.82)";
ctx.beginPath(); ctx.arc(0, -22, 9, 0, Math.PI * 2); ctx.fill();
ctx.beginPath();
ctx.moveTo(-10, -10);
ctx.quadraticCurveTo(-22 + ondula, 12, -24 - ondula, 34);
ctx.lineTo(24 + ondula, 34);
ctx.quadraticCurveTo(22 - ondula, 12, 10, -10);
ctx.closePath();
ctx.fill();
ctx.restore();
// 8. TEHUANA CON RESPLANDOR Y VELA DE CERA
ctx.save();
ctx.translate(jugadora.x, jugadora.y);
if (cooldownGolpe > 0 && Math.floor(cooldownGolpe / 5) % 2 === 0) {
ctx.globalAlpha = 0.4;
}
let luzVela = ctx.createRadialGradient(0, 0, 6, 0, 0, 85);
luzVela.addColorStop(0, "rgba(255, 209, 102, 0.45)");
luzVela.addColorStop(0.6, "rgba(255, 159, 28, 0.15)");
luzVela.addColorStop(1, "rgba(255, 209, 102, 0)");
ctx.fillStyle = luzVela;
ctx.beginPath(); ctx.arc(0, 0, 85, 0, Math.PI * 2); ctx.fill();
// Resplandor blanco del huipil grande
ctx.fillStyle = "#fff8eb";
ctx.strokeStyle = "#ffd166";
ctx.lineWidth = 2.5;
ctx.beginPath(); ctx.arc(0, 0, 16, 0, Math.PI * 2); ctx.fill(); ctx.stroke();
// Llama viva de la vela
ctx.shadowBlur = 15;
ctx.shadowColor = "#ff9f1c";
ctx.fillStyle = "#ffd166";
ctx.beginPath();
ctx.arc(11, -9, 6 + Math.sin(t * 0.35) * 1.5, 0, Math.PI * 2);
ctx.fill();
ctx.restore();
// Verificar llegada al Altar
if (juegoActivo && Math.hypot(jugadora.x - altar.x, jugadora.y - altar.y) <= altar.r + 14) {
abrirEnigmaAltar();
}
// 9. PETALOS DE GUIE'CHACHI Y LUCIERNAGAS EN EL VIENTO DEL ISTMO
petalosViento.forEach(pt => {
pt.x += pt.vx;
pt.y += pt.vy + Math.sin(t * 0.04 + pt.rot) * 0.5;
pt.rot += 0.03;
if (pt.x > cvs.width + 20) {
pt.x = -20;
pt.y = 180 + Math.random() * 360;
}
ctx.save();
ctx.translate(pt.x, pt.y);
ctx.rotate(pt.rot);
if (pt.esFlor) {
ctx.fillStyle = "rgba(255, 248, 235, 0.45)";
ctx.beginPath(); ctx.ellipse(0, 0, pt.tam * 1.6, pt.tam * 0.8, 0, 0, Math.PI * 2); ctx.fill();
} else {
ctx.shadowBlur = 10;
ctx.shadowColor = "#5ce1e6";
ctx.fillStyle = "rgba(92, 225, 230, 0.7)";
ctx.beginPath(); ctx.arc(0, 0, 2.2, 0, Math.PI * 2); ctx.fill();
}
ctx.restore();
});
// 10. Destellos de accion
for (let i = particulasLuz.length - 1; i >= 0; i--) {
let p = particulasLuz[i];
p.x += p.vx;
p.y += p.vy;
p.vida -= 0.03;
if (p.vida <= 0) {
particulasLuz.splice(i, 1);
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
btnIniciar.onclick = iniciarAventura;
btnInstrucciones.onclick = () => {
tocarSonido('altar');
juegoActivo = false;
pantInicio.style.display = "flex";
};
btnReiniciar.onclick = () => {
tocarSonido('altar');
posicionarNuevoAltar();
ondasLlanto = [];
juegoActivo = true;
};
btnMapa.textContent = "VOLVER A JUEGOS";
btnMapa.onclick = () => {
location.href = '../tarjetas_juegos/itsmo.php';
};
dibujarEscenaIstmo();
animarFondo();


</script>
</body>
</html>
