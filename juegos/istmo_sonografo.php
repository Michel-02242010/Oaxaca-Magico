<?php
session_start();
$nombre = isset($_SESSION['alumno_nombre']) ? $_SESSION['alumno_nombre'] : "Explorador";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sonografo del Viento - La Llorona del Istmo</title>
    <link rel="preconnect" href="https://googleapis.com">
    <link rel="preconnect" href="https://gstatic.com" crossorigin>
    <link href="https://googleapis.com" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            background-color: #140803;
            background-image: radial-gradient(circle at 50% 10%, #36190a 0%, #160903 60%, #0a0301 100%);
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

        /* ESCENARIO PANORAMICO DEL SONOGRAFO */
        .escenario-amplio {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 1180px;
            height: 500px;
            margin: 12px 0;
            border-radius: 16px;
            overflow: hidden;
            border: 1.5px solid #b87a3d;
            box-shadow: 0 22px 65px rgba(0, 0, 0, 0.95), 0 0 35px rgba(92, 225, 230, 0.12);
            background: #05090c;
        }

        canvas#canvasSonografo {
            width: 100%;
            height: 100%;
            display: block;
            cursor: crosshair;
            touch-action: none;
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

        /* DISENO UNICO DE INSTRUCCIONES: CONSOLA DE ONDAS ACUSTICAS */
        .consola-ondas {
            background: linear-gradient(160deg, #2b1408 0%, #170903 100%);
            border: 1.5px solid #d4954a;
            border-radius: 18px;
            padding: 30px 36px;
            max-width: 840px;
            width: 100%;
            box-shadow: 0 28px 75px rgba(0, 0, 0, 0.95);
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
            line-height: 1.55;
            margin-bottom: 18px;
        }

        /* Visualizador de barras de sonido animadas */
        .espectro-visual {
            display: flex;
            align-items: flex-end;
            justify-content: center;
            gap: 8px;
            height: 54px;
            margin: 10px auto 22px auto;
            padding: 8px 24px;
            background: rgba(10, 5, 2, 0.7);
            border: 1px solid rgba(92, 225, 230, 0.35);
            border-radius: 30px;
            width: fit-content;
        }

        .barra-eq {
            width: 6px;
            background: linear-gradient(180deg, #5ce1e6, #ffd166);
            border-radius: 4px;
            animation: oscilarBarra 1.1s infinite ease-in-out alternate;
        }

        .barra-eq:nth-child(1) { height: 18px; animation-delay: 0.1s; }
        .barra-eq:nth-child(2) { height: 34px; animation-delay: 0.3s; }
        .barra-eq:nth-child(3) { height: 22px; animation-delay: 0.5s; }
        .barra-eq:nth-child(4) { height: 40px; animation-delay: 0.2s; }
        .barra-eq:nth-child(5) { height: 28px; animation-delay: 0.4s; }
        .barra-eq:nth-child(6) { height: 38px; animation-delay: 0.15s; }
        .barra-eq:nth-child(7) { height: 20px; animation-delay: 0.35s; }
        .barra-eq:nth-child(8) { height: 32px; animation-delay: 0.25s; }

        @keyframes oscilarBarra {
            from { transform: scaleY(0.35); opacity: 0.6; }
            to { transform: scaleY(1); opacity: 1; }
        }

        .modulos-sonar {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
            margin-bottom: 24px;
            text-align: left;
        }

        @media (max-width: 760px) {
            .modulos-sonar { grid-template-columns: 1fr; }
        }

        .modulo-card {
            background: rgba(18, 8, 3, 0.9);
            border: 1px solid #8c5828;
            border-left: 3px solid #5ce1e6;
            border-radius: 10px;
            padding: 15px;
        }

        .modulo-tit {
            font-family: 'Cinzel', serif;
            font-size: 13px;
            font-weight: 700;
            color: #5ce1e6;
            margin-bottom: 5px;
        }

        .modulo-desc {
            font-size: 12.5px;
            color: #d6c3b0;
            line-height: 1.45;
        }

        /* MODAL DE ENIGMA Y DATO CURIOSO */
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
max-width: 1180px;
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
crearEl("h1", "titulo-top", "SONOGRAFO DEL VIENTO", tituloGrupo);
crearEl("p", "subtitulo-top", "Istmo de Tehuantepec - Acecho Nocturno de La Llorona", tituloGrupo);

const statsGrupo = crearEl("div", "stats-grupo", null, topBar);
crearEl("span", "stat-pill", "Explorador: " + nombreJugador, statsGrupo);

const pillEcos = crearEl("span", "stat-pill", "Ecos Sellados: ", statsGrupo);
const hudEcos = crearEl("span", "", "0", pillEcos);
pillEcos.appendChild(document.createTextNode(" / 5"));

const pillVidas = crearEl("span", "stat-pill", "Cordura / Luz: ", statsGrupo);
const hudVidas = crearEl("span", "", "3", pillVidas);

const pillPts = crearEl("span", "stat-pill", "Sabiduria: ", statsGrupo);
const hudPts = crearEl("span", "", "0", pillPts);
pillPts.appendChild(document.createTextNode(" pts"));

// 2. ESCENARIO AMPLIO DE TERROR Y SONAR
const escenario = crearEl("div", "escenario-amplio", null, document.body);
const cvs = crearEl("canvas", "", null, escenario);
cvs.id = "canvasSonografo";
cvs.width = 1140;
cvs.height = 500;
const ctx = cvs.getContext("2d");

// 3. BARRA INFERIOR
const footer = crearEl("div", "footer-acciones", null, document.body);
crearEl("span", "tip-control", "Haz clic para lanzar un Pulso de Sonar (CUIDADO: La Llorona escucha el ruido y correra hacia el pulso).", footer);
const botonesDer = crearEl("div", "botones-der", null, footer);
const btnInstrucciones = crearEl("button", "btn-codice btn-secundario", "INSTRUCCIONES", botonesDer);
const btnReiniciar = crearEl("button", "btn-codice btn-secundario", "NUEVO RASTREO", botonesDer);
const btnMapa = crearEl("button", "btn-codice btn-secundario", "IR AL MAPA", botonesDer);

// 4. MODAL DE INSTRUCCIONES
const pantInicio = crearEl("div", "pantalla-overlay", null, document.body);
const consola = crearEl("div", "consola-ondas", null, pantInicio);
crearEl("span", "etiqueta-codice", "Istmo de Tehuantepec", consola);
crearEl("div", "box-titulo", "EL ECO ESPECTRAL DE LA LLORONA", consola);
crearEl("div", "box-texto", "Cuidado " + nombreJugador + ". En la oscuridad absoluta del Istmo vaga el espectro de La Llorona. Cada pulso de sonar revela el camino, pero tambien atrae su persecucion:", consola);

const eqVisual = crearEl("div", "espectro-visual", null, consola);
for (let b = 0; b < 8; b++) {
    crearEl("div", "barra-eq", null, eqVisual);
}

const modulos = crearEl("div", "modulos-sonar", null, consola);

const m1 = crearEl("div", "modulo-card", null, modulos);
crearEl("div", "modulo-tit", "01 / RASTREA EN LA TINIEBLA", m1);
crearEl("div", "modulo-desc", "Haz clic en el mapa oscuro para emitir un pulso sonico y localizar la Esfera Dorada oculta.", m1);

const m2 = crearEl("div", "modulo-card", null, modulos);
crearEl("div", "modulo-tit", "02 / EL ESPECTRO TE ACECHA", m2);
crearEl("div", "modulo-desc", "La Llorona escucha tus pulsos y se lanza a toda velocidad hacia el sonido. No dejes que te alcance ni toques su velo.", m2);

const m3 = crearEl("div", "modulo-card", null, modulos);
crearEl("div", "modulo-tit", "03 / CAPTURA Y RESPONDE", m3);
crearEl("div", "modulo-desc", "Haz clic rapido sobre la Esfera Dorada iluminada antes de que la oscuridad la trague y responde el enigma.", m3);

const btnIniciar = crearEl("button", "btn-codice btn-pulso", "ENTRAR EN LA OSCURIDAD", consola);

// 5. MODAL DE ENIGMA
const pantTrivia = crearEl("div", "pantalla-overlay", null, document.body);
pantTrivia.style.display = "none";
const modalTrivia = crearEl("div", "modal-enigma", null, pantTrivia);
crearEl("span", "etiqueta-codice", "Eco Capturado en las Sombras", modalTrivia);
crearEl("div", "box-titulo", "ENIGMA DE LA LLORONA", modalTrivia);
const textoPregunta = crearEl("div", "pregunta-modal", "", modalTrivia);
const opcionesBox = crearEl("div", "opciones-stack", null, modalTrivia);
const btnOpc0 = crearEl("button", "btn-codice", "Opcion 1", opcionesBox);
const btnOpc1 = crearEl("button", "btn-codice", "Opcion 2", opcionesBox);

// 6. MODAL DE DATO CURIOSO
const pantResultado = crearEl("div", "pantalla-overlay", null, document.body);
pantResultado.style.display = "none";
const modalRes = crearEl("div", "modal-enigma", null, pantResultado);
const resTitulo = crearEl("div", "box-titulo", "ECO DESCIFRADO", modalRes);
const resDato = crearEl("div", "caja-dato-curioso", "", modalRes);
const btnContinuar = crearEl("button", "btn-codice btn-pulso", "SEGUIR SOBREVIVIENDO", modalRes);

// --- SONIDOS DE TERROR Y SONAR ---
function tocarSonido(tipo) {
    try {
        const audioCtx = new (window.AudioContext || window.webkitAudioContext)();
        const osc = audioCtx.createOscillator();
        const gain = audioCtx.createGain();
        osc.connect(gain);
        gain.connect(audioCtx.destination);

        if (tipo === 'sonar') {
            osc.type = 'sine';
            osc.frequency.setValueAtTime(640, audioCtx.currentTime);
            osc.frequency.exponentialRampToValueAtTime(210, audioCtx.currentTime + 0.35);
            gain.gain.setValueAtTime(0.11, audioCtx.currentTime);
            gain.gain.exponentialRampToValueAtTime(0.001, audioCtx.currentTime + 0.36);
            osc.start(); osc.stop(audioCtx.currentTime + 0.36);
        } else if (tipo === 'latido') {
            osc.type = 'sine';
            osc.frequency.setValueAtTime(75, audioCtx.currentTime);
            osc.frequency.exponentialRampToValueAtTime(42, audioCtx.currentTime + 0.14);
            gain.gain.setValueAtTime(0.16, audioCtx.currentTime);
            gain.gain.exponentialRampToValueAtTime(0.001, audioCtx.currentTime + 0.15);
            osc.start(); osc.stop(audioCtx.currentTime + 0.15);
        } else if (tipo === 'susto') {
            osc.type = 'sawtooth';
            osc.frequency.setValueAtTime(780, audioCtx.currentTime);
            osc.frequency.exponentialRampToValueAtTime(110, audioCtx.currentTime + 0.65);
            gain.gain.setValueAtTime(0.22, audioCtx.currentTime);
            gain.gain.exponentialRampToValueAtTime(0.001, audioCtx.currentTime + 0.68);
            osc.start(); osc.stop(audioCtx.currentTime + 0.68);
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
const bancoSonografo = new Array(
    {
        q: "Por que canta y suspira La Llorona del Istmo segun la tradicion poetica zapoteca?",
        ops: new Array("Por el amor profundo hacia un guerrero que partio", "Por haber perdido un cofre de monedas en el mar"),
        correcta: 0,
        dato: "Elegia Zapoteca: A diferencia de la leyenda del centro del pais, en el Istmo de Tehuantepec La Llorona es un canto de amor, nostalgia y poesia."
    },
    {
        q: "En que lengua originaria se cantan tradicionalmente los sones antiguos del Istmo de Tehuantepec?",
        ops: new Array("En Zapoteco del Istmo (Diidxaza)", "En Purepecha"),
        correcta: 0,
        dato: "Lengua Viva: El Diidxaza ('idioma de las nubes') da voz a poemas y canciones como La Llorona y La Sandunga."
    },
    {
        q: "Quien escribio y recopilo los relatos del Istmo en 'Los hombres que disperso la danza'?",
        ops: new Array("Andres Henestrosa", "Juan Rulfo"),
        correcta: 0,
        dato: "Autor Oaxaqueno: Andres Henestrosa inmortalizo la tradicion oral del Istmo y enriquecio las coplas literarias de La Llorona."
    },
    {
        q: "Que significado social y comunitario tienen las Velas en las festividades del Istmo?",
        ops: new Array("Union familiar, mayordomia y hermandad del pueblo", "Competencias deportivas de natacion"),
        correcta: 0,
        dato: "Corazon Comunitario: Las Velas Istmenas fortalecen los lazos entre familias y barrios mediante la musica, la danza y la cooperacion."
    },
    {
        q: "Como se retrata a la mujer tehuana en las narraciones y sones tradicionales del Istmo?",
        ops: new Array("Fuerte, orgullosa, comerciante y pilar de su comunidad", "Timida y alejada de las fiestas del pueblo"),
        correcta: 0,
        dato: "Identidad Tehuana: La mujer del Istmo es reconocida en todo Mexico por su liderazgo, elegancia y defensa de su cultura."
    },
    {
        q: "Que flor blanca aromatica adorna el cabello de las mujeres en las noches de Vela en el Istmo?",
        ops: new Array("La flor de Guie'chachi (Frangipani)", "La flor de Loto azul"),
        correcta: 0,

dato: "Simbolo Floral: Guie'chachi significa 'flor blanca' en zapoteco y perfuma las calles de Tehuantepec y Juchitan."
},
{
q: "Que instrumento de madera con teclas sonoras acompana las melodias nocturnas del Istmo?",
ops: new Array("La Marimba", "El Acordeon norteno"),
correcta: 0,
dato: "Musica Tradicional: El sonido calido de la marimba es inseparable de las noches estrelladas del Istmo de Tehuantepec."
},
{
q: "Que tipo de bordado distingue al traje de gala de la mujer de Tehuantepec?",
ops: new Array("Grandes flores multicolores bordadas a mano", "Lineas grises sin adornos"),
correcta: 0,
dato: "Arte Textil: Cada huipil y enagua se borda artesanalmente durante meses con flores vibrantes que representan la naturaleza del Istmo."
},
{
q: "Que fenomenos naturales soplan con gran fuerza en el Istmo de Tehuantepec?",
ops: new Array("Los vientos del norte entre ambos oceanos", "Los huracanes de nieve"),
correcta: 0,
dato: "Geografia del Istmo: Por ser la franja mas estrecha entre el Golfo de Mexico y el Pacifico, por el Istmo cruzan poderosos vientos."
},
{
q: "Que otro son istmeno es considerado un himno sentimental de Tehuantepec?",
ops: new Array("La Sandunga", "Cielito Lindo"),
correcta: 0,
dato: "Patrimonio Musical: La Sandunga expresa el carino profundo hacia la madre y la tierra istmena."
},
{
q: "Que resplandor de encaje blanco usan las tehuanas sobre su cabeza en ceremonias sagradas?",
ops: new Array("El Bidaaniro o Huipil Grande", "Un casco de metal"),
correcta: 0,
dato: "Vestimenta Ancestral: El encaje plisado que rodea el rostro simboliza luz y respeto en las festividades religiosas."
},
{
q: "En que region de Oaxaca se encuentran Juchitan y Santo Domingo Tehuantepec?",
ops: new Array("Istmo de Tehuantepec", "Mixteca Alta"),
correcta: 0,
dato: "Mapa Oaxaqueno: El Istmo se ubica al sureste de Oaxaca, conectando la cultura zapoteca con el Oceano Pacifico."
}
);
let indicesDisponibles = [];
let preguntaActiva = {};
let puntos = 0;
let vidas = 3;
let ecosHallados = 0;
let juegoActivo = false;
let t = 0;
let mouseX = 570;
let mouseY = 250;
let pulsosSonar = [];
let particulas = [];
// Esfera de Eco Dorada
let ecoObjetivo = {
x: 570,
y: 250,
r: 22,
visibilidad: 0,
tiempoVida: 0
};
// ESPECTRO ACECHADOR DE LA LLORONA (Persigue los sonidos y el cursor)
let acechador = {
x: 200,
y: 120,
targetX: 570,
targetY: 250,
velocidad: 2.3,
visibilidad: 0.25,
enfurecida: false,
sustoTimer: 0,
cooldownAtaque: 0
};
// Arcos y lapidas antiguas del paraje
const ruinas = [
{ x: 220, y: 150, r: 38 },
{ x: 920, y: 140, r: 42 },
{ x: 260, y: 390, r: 36 },
{ x: 890, y: 380, r: 40 },
{ x: 570, y: 110, r: 34 }
];
function obtenerPreguntaSinRepetir() {
if (indicesDisponibles.length === 0) {
for (let i = 0; i < bancoSonografo.length; i++) {
indicesDisponibles.push(i);
}
}
const pos = Math.floor(Math.random() * indicesDisponibles.length);
const idx = indicesDisponibles.splice(pos, 1)[0];
return bancoSonografo[idx];
}
function colocarNuevoEco() {
ecoObjetivo.x = 130 + Math.random() * (cvs.width - 260);
ecoObjetivo.y = 95 + Math.random() * (cvs.height - 190);
ecoObjetivo.visibilidad = 0;
ecoObjetivo.tiempoVida = 0;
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
function actualizarCursor(clientX, clientY) {
const rect = cvs.getBoundingClientRect();
const scaleX = cvs.width / rect.width;
const scaleY = cvs.height / rect.height;
mouseX = (clientX - rect.left) * scaleX;
mouseY = (clientY - rect.top) * scaleY;
}
function manejarClicEscenario(clientX, clientY) {
if (!juegoActivo) return;
actualizarCursor(clientX, clientY);
// 1. Verificar si hizo clic sobre el Eco Dorado iluminado
if (ecoObjetivo.visibilidad > 0.12 && Math.hypot(mouseX - ecoObjetivo.x, mouseY - ecoObjetivo.y) <= ecoObjetivo.r + 22) {
abrirEnigmaEco();
return;
}
// 2. Emitir Pulso de Sonar
tocarSonido('sonar');
pulsosSonar.push({ x: mouseX, y: mouseY, r: 10, maxR: 290, alpha: 1 });
// 3. El espectro escucha el sonido y corre hacia donde hiciste clic
acechador.targetX = mouseX;
acechador.targetY = mouseY;
acechador.enfurecida = true;
acechador.velocidad = 3.6 + (ecosHallados * 0.35);
}
cvs.addEventListener("mousemove", e => actualizarCursor(e.clientX, e.clientY));
cvs.addEventListener("click", e => manejarClicEscenario(e.clientX, e.clientY));
cvs.addEventListener("touchstart", e => {
e.preventDefault();
manejarClicEscenario(e.touches[0].clientX, e.touches[0].clientY);
}, { passive: false });
function iniciarSonografo() {
tocarSonido('ok');
pantInicio.style.display = "none";
vidas = 3;
puntos = 0;
ecosHallados = 0;
hudVidas.textContent = "3";
hudPts.textContent = "0";
hudEcos.textContent = "0";
pulsosSonar = [];
acechador.x = 120;
acechador.y = 100;
acechador.enfurecida = false;
acechador.sustoTimer = 0;
colocarNuevoEco();
juegoActivo = true;
}
function abrirEnigmaEco() {
juegoActivo = false;
tocarSonido('ok');
lanzarParticulas(ecoObjetivo.x, ecoObjetivo.y, "#ffd166");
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
pantTrivia.style.display = "flex";
}
function evaluarSonografo(esCorrecta) {
pantTrivia.style.display = "none";
if (esCorrecta) {
tocarSonido('ok');
puntos += 25;
ecosHallados++;
hudPts.textContent = puntos;
hudEcos.textContent = ecosHallados;
resTitulo.textContent = "ECO DEL ISTMO SELLADO (+25 PTS)";
resTitulo.style.color = "#6ee7b7";
resDato.textContent = preguntaActiva.dato;
} else {
tocarSonido('err');
vidas--;
hudVidas.textContent = vidas;
escenario.classList.add("flash-dano");
setTimeout(() => escenario.classList.remove("flash-dano"), 450);
resTitulo.textContent = "EL LAMENTO DEBILITO TU LUZ (-1 CORDURA)";
resTitulo.style.color = "#ff8fa3";
resDato.textContent = "Repaso cultural: " + preguntaActiva.dato;
}
if (vidas <= 0) {
resTitulo.textContent = "ATRAPADO EN LAS SOMBRAS DEL ISTMO";
resTitulo.style.color = "#ff4d6d";
resDato.textContent = "La Llorona consumio tu luz en la oscuridad. Reuniste " + puntos + " puntos de sabiduria. " + preguntaActiva.dato;
btnContinuar.textContent = "REINTENTAR EN LA OSCURIDAD";
btnContinuar.onclick = () => {
pantResultado.style.display = "none";
iniciarSonografo();
};
} else if (ecosHallados >= 5) {
resTitulo.textContent = "SOBREVIVIENTE DEL ECO ISTMENO";
resTitulo.style.color = "#ffd166";
resDato.textContent = "Has sellado los 5 ecos sagrados en la oscuridad y reunido " + puntos + " puntos sobre La Llorona del Istmo.";
btnContinuar.textContent = "JUGAR DE NUEVO";
btnContinuar.onclick = () => {
pantResultado.style.display = "none";
iniciarSonografo();
};
} else {
btnContinuar.textContent = "SEGUIR RASTREANDO";
btnContinuar.onclick = () => {
pantResultado.style.display = "none";
pulsosSonar = [];
acechador.enfurecida = false;
colocarNuevoEco();
juegoActivo = true;
};
}
pantResultado.style.display = "flex";
}
btnOpc0.onclick = () => evaluarSonografo(btnOpc0.dataset.ok === "1");
btnOpc1.onclick = () => evaluarSonografo(btnOpc1.dataset.ok === "1");
function dibujarSonografo() {
requestAnimationFrame(dibujarSonografo);
t++;
if (acechador.cooldownAtaque > 0) acechador.cooldownAtaque--;
if (acechador.sustoTimer > 0) acechador.sustoTimer--;
// 1. Oscuridad profunda del paraje nocturno
ctx.fillStyle = "#04070a";
ctx.fillRect(0, 0, cvs.width, cvs.height);
// 2. Linterna tenue que sigue el cursor del jugador
let gradLinterna = ctx.createRadialGradient(mouseX, mouseY, 8, mouseX, mouseY, 125);
gradLinterna.addColorStop(0, "rgba(255, 209, 102, 0.14)");
gradLinterna.addColorStop(0.6, "rgba(92, 225, 230, 0.05)");
gradLinterna.addColorStop(1, "rgba(0, 0, 0, 0)");
ctx.fillStyle = gradLinterna;
ctx.beginPath();
ctx.arc(mouseX, mouseY, 125, 0, Math.PI * 2);
ctx.fill();
// 3. Logica del Eco Dorado (si pasa mucho tiempo iluminado sin tocarse, huye)
if (ecoObjetivo.visibilidad > 0.05) {
ecoObjetivo.visibilidad = Math.max(0, ecoObjetivo.visibilidad - 0.0055);
ecoObjetivo.tiempoVida++;
if (ecoObjetivo.tiempoVida > 260) {
colocarNuevoEco();
}
}
// 4. Inteligencia de Acecho de La Llorona
const distAlCursor = Math.hypot(mouseX - acechador.x, mouseY - acechador.y);
if (juegoActivo) {
// Si esta muy cerca del cursor, lo detecta directamente
if (distAlCursor < 230) {
acechador.targetX = mouseX;
acechador.targetY = mouseY;
acechador.enfurecida = true;
}
const dx = acechador.targetX - acechador.x;
const dy = acechador.targetY - acechador.y;
const distObj = Math.hypot(dx, dy);
if (distObj > 6) {
acechador.x += (dx / distObj) * acechador.velocidad;
acechador.y += (dy / distObj) * acechador.velocidad;
} else {
// Patrulla aleatoria en las sombras
acechador.enfurecida = false;
acechador.velocidad = 1.6;
acechador.targetX = 120 + Math.random() * (cvs.width - 240);
acechador.targetY = 90 + Math.random() * (cvs.height - 180);
}
// Latido de corazon cuando el espectro esta cerca en la oscuridad
if (distAlCursor < 210 && t % 38 === 0) {
tocarSonido('latido');
}
// ATAQUE / SUSTO SI TE ALCANZA EL ESPECTRO
if (distAlCursor < 34 && acechador.cooldownAtaque === 0) {
acechador.cooldownAtaque = 110;
acechador.sustoTimer = 35;
tocarSonido('susto');
lanzarParticulas(mouseX, mouseY, "#ff4d6d");
vidas--;
hudVidas.textContent = vidas;
escenario.classList.add("flash-dano");
setTimeout(() => escenario.classList.remove("flash-dano"), 500);
// Teletransportar el espectro lejos tras el ataque
acechador.x = mouseX > 570 ? 120 : cvs.width - 120;
acechador.y = 100;
acechador.enfurecida = false;
if (vidas <= 0) {
juegoActivo = false;
resTitulo.textContent = "EL ESPECTRO TE ALCANZO EN LA TINIEBLA";
resTitulo.style.color = "#ff4d6d";
resDato.textContent = "La Llorona apago tu ultima llama. Reuniste " + puntos + " puntos de sabiduria sobre el Istmo.";
btnContinuar.textContent = "REINTENTAR EN LA OSCURIDAD";
btnContinuar.onclick = () => {
pantResultado.style.display = "none";
iniciarSonografo();
};
pantResultado.style.display = "flex";
}
}
}
acechador.visibilidad = Math.max(0.18, acechador.visibilidad - 0.01);
// 5. Procesar Pulsos de Sonar
for (let i = pulsosSonar.length - 1; i >= 0; i--) {
let p = pulsosSonar[i];
p.r += 5.8;
p.alpha = 1 - (p.r / p.maxR);
if (p.r >= p.maxR) {
pulsosSonar.splice(i, 1);
continue;
}
ctx.save();
ctx.beginPath();
ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
ctx.clip();
ctx.fillStyle = "rgba(18, 42, 46, " + (p.alpha * 0.45) + ")";
ctx.fillRect(0, 0, cvs.width, cvs.height);
ruinas.forEach(r => {
ctx.strokeStyle = "rgba(92, 225, 230, " + (p.alpha * 0.45) + ")";
ctx.lineWidth = 2;
ctx.beginPath();
ctx.arc(r.x, r.y, r.r, 0, Math.PI * 2);
ctx.stroke();
});
ctx.restore();
ctx.save();
ctx.strokeStyle = "rgba(92, 225, 230, " + p.alpha + ")";
ctx.lineWidth = 3;
ctx.beginPath();
ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
ctx.stroke();
ctx.restore();
// Revelar Eco Dorado
if (Math.hypot(ecoObjetivo.x - p.x, ecoObjetivo.y - p.y) <= p.r + 25) {
ecoObjetivo.visibilidad = 1;
}
// Revelar al Espectro de La Llorona
if (Math.hypot(acechador.x - p.x, acechador.y - p.y) <= p.r + 30) {
acechador.visibilidad = 1;
}
}
// 6. Dibujar Eco Dorado (si esta iluminado)
if (ecoObjetivo.visibilidad > 0.04) {
ctx.save();
ctx.globalAlpha = ecoObjetivo.visibilidad;
ctx.shadowBlur = 30;
ctx.shadowColor = "#ffd166";
let pulsoEco = Math.sin(t * 0.14) * 5;
ctx.strokeStyle = "#ffd166";
ctx.lineWidth = 2.5;
ctx.beginPath();
ctx.arc(ecoObjetivo.x, ecoObjetivo.y, ecoObjetivo.r + pulsoEco + 8, 0, Math.PI * 2);
ctx.stroke();
ctx.fillStyle = "#ffd166";
ctx.beginPath();
ctx.arc(ecoObjetivo.x, ecoObjetivo.y, ecoObjetivo.r, 0, Math.PI * 2);
ctx.fill();
ctx.fillStyle = "#1a0b04";
ctx.font = "bold 10px 'Cinzel', serif";
ctx.textAlign = "center";
ctx.fillText("SELLAR", ecoObjetivo.x, ecoObjetivo.y + 4);
ctx.restore();
}
// 7. Dibujar Espectro de La Llorona en las Sombras (Ojos brillantes + velo)
ctx.save();
let visEsp = distAlCursor < 140 ? 0.95 : acechador.visibilidad;
ctx.globalAlpha = visEsp;
ctx.translate(acechador.x, acechador.y + Math.sin(t * 0.1) * 5);
// Aura espectral roja/turquesa
let auraEsp = ctx.createRadialGradient(0, 0, 5, 0, 0, 65);
auraEsp.addColorStop(0, acechador.enfurecida ? "rgba(255, 77, 109, 0.45)" : "rgba(92, 225, 230, 0.25)");
auraEsp.addColorStop(1, "rgba(0, 0, 0, 0)");
ctx.fillStyle = auraEsp;
ctx.beginPath(); ctx.arc(0, 0, 65, 0, Math.PI * 2); ctx.fill();
// Silueta espectral con velo desgarrado
let ondula = Math.sin(t * 0.18) * 7;
ctx.fillStyle = "rgba(220, 245, 255, 0.35)";
ctx.beginPath();
ctx.moveTo(-12, -16);
ctx.quadraticCurveTo(-26 + ondula, 10, -28 - ondula, 36);
ctx.lineTo(28 + ondula, 36);
ctx.quadraticCurveTo(26 - ondula, 10, 12, -16);
ctx.closePath();
ctx.fill();
// Ojos brillantes en la oscuridad
ctx.shadowBlur = 14;
ctx.shadowColor = "#ff4d6d";
ctx.fillStyle = "#ff4d6d";
ctx.beginPath();
ctx.arc(-6, -12, 3.2, 0, Math.PI * 2);
ctx.arc(6, -12, 3.2, 0, Math.PI * 2);
ctx.fill();
ctx.restore();
// 8. Vineta de peligro rojo cuando La Llorona esta muy cerca
if (distAlCursor < 190 && juegoActivo) {
let intensidad = (190 - distAlCursor) / 190;
let vineta = ctx.createRadialGradient(570, 250, 260, 570, 250, 620);
vineta.addColorStop(0, "rgba(0, 0, 0, 0)");
vineta.addColorStop(1, "rgba(255, 40, 75, " + (intensidad * 0.45) + ")");
ctx.fillStyle = vineta;
ctx.fillRect(0, 0, cvs.width, cvs.height);
}
// 9. Flash de susto si acaba de atacarte
if (acechador.sustoTimer > 0) {
ctx.fillStyle = "rgba(255, 40, 75, " + (acechador.sustoTimer / 50) + ")";
ctx.fillRect(0, 0, cvs.width, cvs.height);
}
// 10. Particulas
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
btnIniciar.onclick = iniciarSonografo;
btnInstrucciones.onclick = () => {
tocarSonido('sonar');
juegoActivo = false;
pantInicio.style.display = "flex";
};
btnReiniciar.onclick = () => {
tocarSonido('sonar');
pulsosSonar = [];
colocarNuevoEco();
juegoActivo = true;
};
btnMapa.textContent = "VOLVER A JUEGOS";
btnMapa.onclick = () => {
location.href = '../tarjetas_juegos/istmo.php';
};
dibujarSonografo();
animarFondo();
</script>
</body>
</html>
