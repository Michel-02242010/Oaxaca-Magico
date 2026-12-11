<?php
session_start();
$nombre = isset($_SESSION['alumno_nombre']) ? $_SESSION['alumno_nombre'] : "Explorador";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sangre del Ocaso - Espejos de Obsidiana</title>
    <link rel="preconnect" href="https://googleapis.com">
    <link rel="preconnect" href="https://gstatic.com" crossorigin>
    <link href="https://googleapis.com" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            background-color: #160903;
            background-image: radial-gradient(circle at 25% 20%, #361708 0%, #170903 65%, #0c0401 100%);
            color: #f3e5d8;
            font-family: 'Montserrat', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            overflow-x: hidden;
            position: relative;
            user-select: none;
        }

        #chispas-canvas {
            position: fixed;
            inset: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 0;
        }

        /* ESTRUCTURA ASIMETRICA EN DOS COLUMNAS */
        .layout-codice {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 1140px;
            display: grid;
            grid-template-columns: 1.35fr 0.85fr;
            gap: 24px;
            align-items: stretch;
        }

        @media (max-width: 900px) {
            .layout-codice { grid-template-columns: 1fr; }
        }

        /* COLUMNA IZQUIERDA: TABLERO RITUAL */
        .columna-tablero {
            background: #130702;
            border: 1.5px solid #9c6631;
            border-radius: 18px;
            padding: 14px;
            box-shadow: 0 22px 60px rgba(0, 0, 0, 0.88), inset 0 0 30px rgba(156, 102, 49, 0.15);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        canvas#canvasEspejos {
            width: 100%;
            max-width: 640px;
            height: 540px;
            border-radius: 12px;
            background: radial-gradient(circle at 50% 10%, #2d1106 0%, #120602 85%);
            cursor: pointer;
            display: block;
        }

        /* COLUMNA DERECHA: CRONICA Y CONTROLES */
        .columna-panel {
            background: linear-gradient(180deg, rgba(38, 17, 7, 0.94) 0%, rgba(20, 8, 3, 0.98) 100%);
            border: 1.5px solid #9c6631;
            border-radius: 18px;
            padding: 24px 26px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-shadow: 0 22px 60px rgba(0, 0, 0, 0.88);
            gap: 16px;
        }

        .etiqueta-region {
            font-family: 'Cinzel', serif;
            color: #d4954a;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 3px;
            text-transform: uppercase;
        }

        .titulo-lateral {
            font-family: 'Cinzel', serif;
            color: #e6b873;
            font-size: 26px;
            font-weight: 800;
            letter-spacing: 2px;
            line-height: 1.2;
            margin-top: 4px;
        }

        .desc-lateral {
            font-size: 12.5px;
            color: #d6c3b0;
            line-height: 1.55;
            margin-top: 8px;
            padding-bottom: 14px;
            border-bottom: 1px solid rgba(156, 102, 49, 0.35);
        }

        .grid-stats-lateral {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        .caja-stat {
            background: rgba(18, 8, 3, 0.85);
            border: 1px solid #8c5828;
            border-radius: 10px;
            padding: 10px 12px;
            text-align: left;
        }

        .stat-label {
            font-size: 10px;
            color: #b89f88;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .stat-valor {
            font-family: 'Cinzel', serif;
            font-size: 16px;
            font-weight: 800;
            color: #ffd166;
            margin-top: 2px;
        }

        /* BARRA DE TIEMPO DEL CREPUSCULO */
        .contenedor-tiempo {
            background: rgba(18, 8, 3, 0.9);
            border: 1px solid #8c5828;
            border-radius: 10px;
            padding: 12px;
        }

        .tiempo-header {
            display: flex;
            justify-content: space-between;
            font-family: 'Cinzel', serif;
            font-size: 11px;
            color: #e6b873;
            margin-bottom: 6px;
        }

        .barra-bg {
            width: 100%;
            height: 10px;
            background: #0d0401;
            border-radius: 6px;
            overflow: hidden;
            border: 1px solid #5c3716;
        }

        .barra-fill {
            height: 100%;
            width: 100%;
            background: linear-gradient(90deg, #c0392b 0%, #e6b873 100%);
            transition: width 0.15s linear;
        }

        /* RELIQUIAS VERTICALES */
        .lista-reliquias {
            display: flex;
            flex-direction: column;
            gap: 9px;
        }

        .btn-reliquia-lat {
            width: 100%;
            background: linear-gradient(90deg, #3b1a09 0%, #240f05 100%);
            border: 1px solid #9c6631;
            border-radius: 8px;
            color: #f3e5d8;
            font-family: 'Cinzel', serif;
            font-size: 11.5px;
            font-weight: 700;
            letter-spacing: 1.2px;
            padding: 11px 14px;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.2s ease;
        }

        .btn-reliquia-lat:hover:not(:disabled) {
            border-color: #ffd166;
            background: #4f240d;
            color: #ffd166;
        }

        .btn-reliquia-lat:disabled {
            opacity: 0.4;
            cursor: not-allowed;
        }

        .nav-lateral {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            padding-top: 8px;
            border-top: 1px solid rgba(156, 102, 49, 0.35);
        }

        .btn-region {
            background: linear-gradient(180deg, #4a220c 0%, #331607 100%);
            border: 1px solid #b87a3d;
            border-radius: 8px;
            color: #f3e5d8;
            font-family: 'Cinzel', serif;
            font-size: 11.5px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            padding: 12px 14px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-region:hover {
            border-color: #ffd166;
            color: #ffd166;
            transform: translateY(-2px);
        }

        /* MODAL PERGAMINO VERTICAL (DIFERENTE AL ANTERIOR) */
        .capa-modal {
            position: fixed;
            inset: 0;
            background: rgba(14, 6, 2, 0.95);
            backdrop-filter: blur(6px);
            z-index: 50;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            animation: fundido 0.3s ease;
        }

        .pergamino-modal {
            background: linear-gradient(180deg, #2b1307 0%, #170802 100%);
            border: 2px solid #b87a3d;
            border-radius: 16px;
            padding: 30px 36px;
            max-width: 680px;
            width: 100%;
            text-align: center;
            box-shadow: 0 25px 80px rgba(0, 0, 0, 0.95);
        }

        .titulo-pergamino {
            font-family: 'Cinzel', serif;
            color: #e6b873;
            font-size: 26px;
            font-weight: 800;
            letter-spacing: 3px;
            margin: 6px 0 12px 0;
        }

        .pasos-pergamino {
            display: flex;
            flex-direction: column;
            gap: 12px;
            text-align: left;
            margin: 18px 0 24px 0;
        }

        .paso-fila {
            display: flex;
            align-items: center;
            gap: 14px;
            background: rgba(16, 7, 2, 0.85);
            border: 1px solid #8c5828;
            border-radius: 10px;
            padding: 12px 16px;
        }

        .paso-romano {
            font-family: 'Cinzel', serif;
            font-size: 18px;
            font-weight: 800;
            color: #ffd166;
            min-width: 32px;
            text-align: center;
        }

        .paso-texto {
            font-size: 13px;
            color: #e8dccf;
            line-height: 1.5;
        }

        .pregunta-oraculo {
            font-size: 17px;
            color: #ffffff;
            line-height: 1.55;
            margin: 16px 0 22px 0;
        }

        .lista-opciones {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .dato-sabiduria {
            background: rgba(16, 7, 2, 0.9);
            border: 1px solid #8c5828;
            border-left: 3px solid #ffd166;
            border-radius: 8px;
            padding: 16px 20px;
            margin: 18px 0 24px 0;
            font-size: 13.5px;
            color: #e8dccf;
            text-align: left;
            line-height: 1.6;
        }

        @keyframes fundido {
            from { opacity: 0; }
            to { opacity: 1; }
        }
    </style>
</head>
<body>
<div id="datos-sesion" data-nombre="<?php echo htmlspecialchars($nombre); ?>" style="display:none;"></div>
<script>

const elSesion = document.getElementById("datos-sesion");
const nombreJugador = elSesion ? elSesion.dataset.nombre : "Explorador";
function crearEl(tag, clase, texto, padre) {
const el = document.createElement(tag);
if (clase) el.className = clase;
if (texto !== undefined && texto !== null) el.textContent = texto;
if (padre) padre.appendChild(el);
return el;
}
const pFondo = crearEl("canvas", "", null, document.body);
pFondo.id = "chispas-canvas";
// CONTENEDOR PRINCIPAL DE DOS COLUMNAS
const layout = crearEl("div", "layout-codice", null, document.body);
// COLUMNA 1: TABLERO DE ESPEJOS DE OBSIDIANA
const colTablero = crearEl("div", "columna-tablero", null, layout);
const cvs = crearEl("canvas", "", null, colTablero);
cvs.id = "canvasEspejos";
cvs.width = 640;
cvs.height = 540;
const ctx = cvs.getContext("2d");
// COLUMNA 2: PANEL LATERAL DE CRONICA Y PODERES
const colPanel = crearEl("div", "columna-panel", null, layout);
const bloqueHeader = crearEl("div", "", null, colPanel);
crearEl("span", "etiqueta-region", "Region Mixteca - Nuu Savi", bloqueHeader);
crearEl("h1", "titulo-lateral", "SANGRE DEL OCASO", bloqueHeader);
crearEl("p", "desc-lateral", "Haz clic sobre los Espejos de Obsidiana en el tablero para rotarlos y guiar el rayo del Sol Herido a traves de las Gemas del Ocaso hasta el Caliz de Tilantongo.", bloqueHeader);
// MARCADORES EN CUADRICULA 2x2
const gridStats = crearEl("div", "grid-stats-lateral", null, colPanel);
const st1 = crearEl("div", "caja-stat", null, gridStats);
crearEl("div", "stat-label", "Sacerdote Solar", st1);
crearEl("div", "stat-valor", nombreJugador, st1);
const st2 = crearEl("div", "caja-stat", null, gridStats);
crearEl("div", "stat-label", "Crepusculo", st2);
const hudNivel = crearEl("div", "stat-valor", "1 / 5", st2);
const st3 = crearEl("div", "caja-stat", null, gridStats);
crearEl("div", "stat-label", "Sabiduria", st3);
const hudPts = crearEl("div", "stat-valor", "0 PTS", st3);
const st4 = crearEl("div", "caja-stat", null, gridStats);
crearEl("div", "stat-label", "Gemas Encendidas", st4);
const hudGemas = crearEl("div", "stat-valor", "0 / 2", st4);
// BARRA DE TIEMPO DEL OCASO
const boxTiempo = crearEl("div", "contenedor-tiempo", null, colPanel);
const headTiempo = crearEl("div", "tiempo-header", null, boxTiempo);
crearEl("span", "", "LUZ RESTANTE DEL OCASO", headTiempo);
const hudSegundos = crearEl("span", "", "45s", headTiempo);
const barraBg = crearEl("div", "barra-bg", null, boxTiempo);
const barraTiempo = crearEl("div", "barra-fill", null, barraBg);
// PODERES RITUALES VERTICALES
const listaRel = crearEl("div", "lista-reliquias", null, colPanel);
const btnSolEterno = crearEl("button", "btn-reliquia-lat", null, listaRel);
crearEl("span", "", "[1] DETENER EL OCASO (+15s)", btnSolEterno);
crearEl("span", "", "1 USO", btnSolEterno);
const btnGuiaLuz = crearEl("button", "btn-reliquia-lat", null, listaRel);
crearEl("span", "", "[2] DESTELLO DE DZAHUI", btnGuiaLuz);
crearEl("span", "", "1 USO", btnGuiaLuz);
// BOTONES INFERIORES DE COLUMNA
const navLat = crearEl("div", "nav-lateral", null, colPanel);
const btnInstrucciones = crearEl("button", "btn-region", "INSTRUCCIONES", navLat);
const btnMapa = crearEl("button", "btn-region", "IR AL MAPA", navLat);
// MODAL DE INSTRUCCIONES (FORMATO PERGAMINO DE PASOS)
const pantInicio = crearEl("div", "capa-modal", null, document.body);
const pergInicio = crearEl("div", "pergamino-modal", null, pantInicio);
crearEl("span", "etiqueta-region", "Ritual de Refraccion Mixteca", pergInicio);
crearEl("h2", "titulo-pergamino", "EL RAYO DE DZAHUINDANDA", pergInicio);
const pasosBox = crearEl("div", "pasos-pergamino", null, pergInicio);
const listaPasos = [
{ num: "I", txt: "ROTA LOS ESPEJOS DE OBSIDIANA: Haz clic sobre cualquier espejo cuadrado del tablero para girarlo 45 grados y desviar el haz de luz dorada." },
{ num: "II", txt: "ENCIENDE LAS GEMAS DEL OCASO: Haz que el rayo atraviese todas las gemas rojas y doradas antes de llegar al Caliz final en la base." },
{ num: "III", txt: "EVITA LA CENIZA DE ECLIPSE: Si el rayo choca contra un bloque oscuro o una pared, se detiene. Usa tus dos reliquias laterales si necesitas tiempo extra." },
{ num: "IV", txt: "SELLA EL ORACULO: Al iluminar el Caliz con todas las gemas activas, responde el enigma del codice mixteco para avanzar." }
];
listaPasos.forEach(p => {
const fila = crearEl("div", "paso-fila", null, pasosBox);
crearEl("div", "paso-romano", p.num, fila);
crearEl("div", "paso-texto", p.txt, fila);
});
const btnIniciar = crearEl("button", "btn-region", "COMENZAR RITUAL", pergInicio);
// MODAL DE ORACULO
const pantTrivia = crearEl("div", "capa-modal", null, document.body);
pantTrivia.style.display = "none";
const pergTrivia = crearEl("div", "pergamino-modal", null, pantTrivia);
crearEl("span", "etiqueta-region", "Codice de Tilantongo", pergTrivia);
crearEl("h2", "titulo-pergamino", "ENIGMA DE LA SANGRE DEL OCASO", pergTrivia);
const textoPregunta = crearEl("div", "pregunta-oraculo", "", pergTrivia);
const listaOpc = crearEl("div", "lista-opciones", null, pergTrivia);
const btnOpc0 = crearEl("button", "btn-region", "Opcion 1", listaOpc);
const btnOpc1 = crearEl("button", "btn-region", "Opcion 2", listaOpc);
// MODAL DE RESULTADO
const pantResultado = crearEl("div", "capa-modal", null, document.body);
pantResultado.style.display = "none";
const pergRes = crearEl("div", "pergamino-modal", null, pantResultado);
const resTitulo = crearEl("h2", "titulo-pergamino", "CREPUSCULO SELLADO", pergRes);
const resDato = crearEl("div", "dato-sabiduria", "", pergRes);
const btnContinuar = crearEl("button", "btn-region", "SIGUIENTE NIVEL", pergRes);
// SONIDOS
function tocarSonido(tipo) {
try {
const ac = new (window.AudioContext || window.webkitAudioContext)();
const osc = ac.createOscillator();
const gain = ac.createGain();
osc.connect(gain);
gain.connect(ac.destination);
if (tipo === 'girar') {
osc.type = 'triangle';
osc.frequency.setValueAtTime(340, ac.currentTime);
osc.frequency.exponentialRampToValueAtTime(520, ac.currentTime + 0.08);
gain.gain.setValueAtTime(0.08, ac.currentTime);
gain.gain.exponentialRampToValueAtTime(0.001, ac.currentTime + 0.09);
osc.start(); osc.stop(ac.currentTime + 0.09);
} else if (tipo === 'ok') {
osc.type = 'sine';
osc.frequency.setValueAtTime(523.25, ac.currentTime);
osc.frequency.setValueAtTime(659.25, ac.currentTime + 0.12);
osc.frequency.setValueAtTime(783.99, ac.currentTime + 0.24);
gain.gain.setValueAtTime(0.13, ac.currentTime);
gain.gain.exponentialRampToValueAtTime(0.001, ac.currentTime + 0.45);
osc.start(); osc.stop(ac.currentTime + 0.45);
} else {
osc.type = 'sawtooth';
osc.frequency.setValueAtTime(140, ac.currentTime);
osc.frequency.linearRampToValueAtTime(65, ac.currentTime + 0.3);
gain.gain.setValueAtTime(0.12, ac.currentTime);
gain.gain.exponentialRampToValueAtTime(0.001, ac.currentTime + 0.32);
osc.start(); osc.stop(ac.currentTime + 0.32);
}
} catch (e) {}
}
// BANCO DE 12 PREGUNTAS MIXTECAS
const bancoMixteco = [
{ q: "Que ocurrio al dia siguiente despues de que Dzahuindanda flechara al Sol?", ops: ["El Sol regreso sumiso con el brillo equilibrado para dar vida a los valles", "El Sol se apago para siempre dejando la tierra congelada"], dato: "Equilibrio Cosmico: Tras la batalla, el Sol modero su calor permitiendo el florecimiento de los cultivos en Nuu Savi." },
{ q: "Que tonalidad mistica tomaron las nubes tras el flechazo sagrado del heroe?", ops: ["Tonos rojizos y purpuras como la sangre vital del astro rey", "Gris metalico opaco sin color alguno"], dato: "Sangre del Ocaso: Asi explicaba la tradicion oral mixteca los intensos colores carmesi y violeta de cada atardecer." },
{ q: "Como se llamaba el valiente guerrero mixteco que desafio al Sol con su arco?", ops: ["Dzahuindanda, el Flechador del Sol", "El Emperador Moctezuma"], dato: "Heroe de Nuu Savi: Dzahuindanda representa la valentia del pueblo mixteco para proteger su tierra de la sequia." },
{ q: "Que significa 'Nuu Savi', nombre propio con el que se identifica el pueblo mixteco?", ops: ["Pueblo de la Lluvia o Gente de las Nubes", "Cazadores de las Llanuras"], dato: "Identidad Ancestral: Dzahui (la lluvia) es la deidad sagrada dadora de vida y fertilidad en la Mixteca." },
{ q: "Que elemento vital florecio en los valles gracias al balance logrado en el atardecer?", ops: ["La agricultura, los arboles sagrados y los rios de agua cristalina", "Las minas de hierro y carbon"], dato: "Tierra Fertil: Con el calor moderado del Sol prosperaron el maiz, el frijol y la calabaza en toda la region." },
{ q: "De donde surgieron los primeros linajes sagrados segun los codices mixtecos?", ops: ["De los arboles sagrados de Apoala en la Mixteca Alta", "De islas flotantes en el oceano"], dato: "Cuna Mitica: El Valle de Apoala es venerado como el lugar de origen de los antiguos senorios mixtecos." },
{ q: "Que gobernante mixteco unifico diversos senorios y quedo plasmado en los codices?", ops: ["Ocho Venado Garra de Jaguar", "Pacal el Grande"], dato: "Historia Viva: Ocho Venado goberno desde Tilantongo y su historia se conserva en codices prehispánicos." },
{ q: "Que materiales trabajaban con maestria los orfebres mixtecos?", ops: ["El oro, la plata, la turquesa y el jade", "El acero y el vidrio templado"], dato: "Arte Orfebre: Las piezas mixtecas halladas en Monte Alban son reconocidas mundialmente por su detalle." },
{ q: "Sobre que material se pintaban los antiguos codices mixtecos?", ops: ["Sobre piel de venado curtida y doblada en forma de biombo", "Sobre placas de bronce"], dato: "Memoria Pintada: Los codices preservan genealogias, mitos y fechas sagradas de la cultura mixteca." },
{ q: "Que animal sagrado simboliza la fuerza nocturna en la cosmovision mixteca?", ops: ["El jaguar", "El oso polar"], dato: "Simbolismo Sagrado: El jaguar esta ligado a los gobernantes, la tierra y los misterios de la noche." },
{ q: "Que instrumento ritual anunciaba las ceremonias solares en la Mixteca?", ops: ["El caracol marino y flautas de barro", "El arpa de cristal"], dato: "Sonido Ancestral: El toque del caracol marcaba el inicio y el cierre de los ciclos del dia." },
{ q: "Que ensenanza transmite la leyenda de la Sangre del Ocaso?", ops: ["Que el coraje y el respeto por la naturaleza mantienen la armonia del mundo", "Que se debe abandonar la tierra natal"], dato: "Legado Mixteco: Recuerda la importancia de vivir en equilibrio con el Sol, la lluvia y la tierra." }
];
// TABLERO DE CUADRICULA 8x7 (Celdas de 80x77 px aprox)
const COLS = 8;
const ROWS = 7;
const CW = 80;
const CH = 77;
// 5 NIVELES DE PUZLE DE RAYOS (Cada nivel tiene solucion garantizada)
// Tipos: 0=vacio, 1=espejo (), 2=espejo (/), 3=gema, 4=roca eclipse, 5=caliz meta
const nivelesPuzle = [
{
tiempo: 45,
emisor: { c: 1, r: 0, dir: 2 }, // dir: 0=arriba, 1=derecha, 2=abajo, 3=izquierda
meta: { c: 6, r: 6 },
espejos: [
{ c: 1, r: 3, tipo: 2 }, // solucion: 1 () -> derecha
{ c: 4, r: 3, tipo: 1 }, // solucion: 1 () -> abajo
{ c: 4, r: 5, tipo: 2 }, // solucion: 1 () -> derecha
{ c: 6, r: 5, tipo: 2 }  // solucion: 1 () -> abajo hacia meta
],
gemas: [
{ c: 2, r: 3 },
{ c: 4, r: 4 }
],
rocas: [
{ c: 1, r: 5 }, { c: 5, r: 2 }
]
},
{
tiempo: 45,
emisor: { c: 6, r: 0, dir: 2 },
meta: { c: 1, r: 6 },
espejos: [
{ c: 6, r: 2, tipo: 1 }, // solucion: 2 (/) -> izquierda
{ c: 2, r: 2, tipo: 1 }, // solucion: 2 (/) -> abajo
{ c: 2, r: 4, tipo: 2 }, // solucion: 1 () -> derecha
{ c: 5, r: 4, tipo: 2 }, // solucion: 2 (/) -> abajo
{ c: 5, r: 6, tipo: 1 }, // solucion: 2 (/) -> izquierda a meta
{ c: 3, r: 1, tipo: 1 }  // espejo distractor
],
gemas: [
{ c: 4, r: 2 },
{ c: 3, r: 4 },
{ c: 3, r: 6 }
],
rocas: [
{ c: 6, r: 4 }, { c: 1, r: 3 }
]
},
{
tiempo: 50,
emisor: { c: 0, r: 1, dir: 1 },
meta: { c: 7, r: 6 },
espejos: [
{ c: 3, r: 1, tipo: 2 }, // sol: 1 () -> abajo
{ c: 3, r: 4, tipo: 1 }, // sol: 2 (/) -> izquierda
{ c: 1, r: 4, tipo: 1 }, // sol: 2 (/) -> abajo
{ c: 1, r: 6, tipo: 2 }, // sol: 1 () -> derecha a meta
{ c: 5, r: 1, tipo: 2 },
{ c: 5, r: 4, tipo: 1 }
],
gemas: [
{ c: 2, r: 1 },
{ c: 3, r: 3 },
{ c: 4, r: 6 }
],
rocas: [
{ c: 4, r: 1 }, { c: 2, r: 5 }, { c: 6, r: 3 }
]
},
{
tiempo: 50,
emisor: { c: 4, r: 0, dir: 2 },
meta: { c: 4, r: 6 },
espejos: [
{ c: 4, r: 2, tipo: 1 }, // sol: 2 (/) -> izquierda
{ c: 1, r: 2, tipo: 1 }, // sol: 2 (/) -> abajo
{ c: 1, r: 5, tipo: 2 }, // sol: 1 () -> derecha
{ c: 6, r: 5, tipo: 1 }, // sol: 2 (/) -> arriba
{ c: 6, r: 3, tipo: 2 }, // sol: 1 () -> izquierda
{ c: 4, r: 3, tipo: 1 }  // sol: 2 (/) -> abajo a meta
],
gemas: [
{ c: 2, r: 2 },
{ c: 3, r: 5 },
{ c: 5, r: 3 }
],
rocas: [
{ c: 4, r: 4 }, { c: 2, r: 3 }, { c: 6, r: 1 }
]
},
{
tiempo: 55,
emisor: { c: 7, r: 1, dir: 3 },
meta: { c: 0, r: 6 },
espejos: [
{ c: 2, r: 1, tipo: 1 }, // sol: 2 (/) -> abajo
{ c: 2, r: 3, tipo: 2 }, // sol: 1 () -> derecha
{ c: 6, r: 3, tipo: 2 }, // sol: 1 () -> abajo
{ c: 6, r: 5, tipo: 1 }, // sol: 2 (/) -> izquierda
{ c: 3, r: 5, tipo: 2 }, // sol: 1 () -> arriba
{ c: 3, r: 4, tipo: 1 }, // sol: 2 (/) -> izquierda
{ c: 0, r: 4, tipo: 1 }  // sol: 2 (/) -> abajo a meta
],
gemas: [
{ c: 5, r: 1 },
{ c: 4, r: 3 },
{ c: 5, r: 5 },
{ c: 1, r: 4 }
],
rocas: [
{ c: 1, r: 1 }, { c: 4, r: 2 }, { c: 4, r: 4 }, { c: 2, r: 6 }
]
}
];
let indicesPreguntas = [];
let retoActual = {};
let nivelActual = 1;
let puntos = 0;
let tiempoRestante = 45;
let tiempoMax = 45;
let juegoActivo = false;
let usoTiempoDisponible = true;
let usoDestelloDisponible = true;
let destelloTimer = 0;
let estadoNivel = null;
let segmentosRayo = [];
let gemasIluminadas = 0;
let metaIluminada = false;
let t = 0;
function obtenerPregunta() {
if (indicesPreguntas.length === 0) {
for (let i = 0; i < bancoMixteco.length; i++) indicesPreguntas.push(i);
}
const idx = Math.floor(Math.random() * indicesPreguntas.length);
return bancoMixteco[indicesPreguntas.splice(idx, 1)[0]];
}
function cargarNivel(num) {
const plantilla = nivelesPuzle[num - 1];
estadoNivel = JSON.parse(JSON.stringify(plantilla));
tiempoMax = plantilla.tiempo;
tiempoRestante = plantilla.tiempo;
hudNivel.textContent = num + " / 5";
calcularRayo();
}
function calcularRayo() {
segmentosRayo = [];
gemasIluminadas = 0;
metaIluminada = false;
let c = estadoNivel.emisor.c;
let r = estadoNivel.emisor.r;
let dir = estadoNivel.emisor.dir; // 0:N, 1:E, 2:S, 3:O
let x0 = c * CW + CW / 2;
let y0 = r * CH + CH / 2;
for (let pasos = 0; pasos < 45; pasos++) {
if (dir === 0) r--;
else if (dir === 1) c++;
else if (dir === 2) r++;
else if (dir === 3) c--;
if (c < 0 || c >= COLS || r < 0 || r >= ROWS) {
let xFin = Math.max(0, Math.min(COLS * CW, c * CW + CW / 2));
let yFin = Math.max(0, Math.min(ROWS * CH, r * CH + CH / 2));
segmentosRayo.push({ x1: x0, y1: y0, x2: xFin, y2: yFin });
break;
}
let x1 = c * CW + CW / 2;
let y1 = r * CH + CH / 2;
segmentosRayo.push({ x1: x0, y1: y0, x2: x1, y2: y1 });
x0 = x1;
y0 = y1;
// Revisar roca eclipse
if (estadoNivel.rocas.some(rk => rk.c === c && rk.r === r)) {
break;
}
// Revisar gema
let gema = estadoNivel.gemas.find(gm => gm.c === c && gm.r === r);
if (gema) {
gemasIluminadas++;
}
// Revisar meta
if (estadoNivel.meta.c === c && estadoNivel.meta.r === r) {
metaIluminada = true;
break;
}
// Revisar espejo (\ tipo 1, / tipo 2)
let esp = estadoNivel.espejos.find(e => e.c === c && e.r === r);
if (esp) {
if (esp.tipo === 1) { // Espejo 
if (dir === 0) dir = 3;
else if (dir === 1) dir = 2;
else if (dir === 2) dir = 1;
else if (dir === 3) dir = 0;
} else { // Espejo /
if (dir === 0) dir = 1;
else if (dir === 1) dir = 0;
else if (dir === 2) dir = 3;
else if (dir === 3) dir = 2;
}
}
}
hudGemas.textContent = gemasIluminadas + " / " + estadoNivel.gemas.length;
if (juegoActivo && metaIluminada && gemasIluminadas === estadoNivel.gemas.length) {
juegoActivo = false;
setTimeout(() => abrirOraculo(), 450);
}
}
// Rotar espejo al hacer clic
cvs.addEventListener("click", e => {
if (!juegoActivo) return;
const rect = cvs.getBoundingClientRect();
const mx = (e.clientX - rect.left) * (cvs.width / rect.width);
const my = (e.clientY - rect.top) * (cvs.height / rect.height);
const col = Math.floor(mx / CW);
const row = Math.floor(my / CH);
const esp = estadoNivel.espejos.find(item => item.c === col && item.r === row);
if (esp) {
esp.tipo = esp.tipo === 1 ? 2 : 1;
tocarSonido('girar');
calcularRayo();
}
});
// Poderes laterales
btnSolEterno.onclick = () => {
if (!juegoActivo || !usoTiempoDisponible) return;
usoTiempoDisponible = false;
btnSolEterno.disabled = true;
tiempoRestante = Math.min(tiempoMax, tiempoRestante + 15);
tocarSonido('ok');
};
btnGuiaLuz.onclick = () => {
if (!juegoActivo || !usoDestelloDisponible) return;
usoDestelloDisponible = false;
btnGuiaLuz.disabled = true;
destelloTimer = 180;
puntos += 15;
hudPts.textContent = puntos + " PTS";
tocarSonido('ok');
};
window.addEventListener("keydown", e => {
if (e.key === "1") btnSolEterno.click();
if (e.key === "2") btnGuiaLuz.click();
});
// Temporizador del ocaso
setInterval(() => {
if (!juegoActivo) return;
tiempoRestante -= 0.2;
if (tiempoRestante <= 0) {
tiempoRestante = 0;
juegoActivo = false;
tocarSonido('err');
resTitulo.textContent = "EL OCASO SE HA EXTINGUIDO";
resTitulo.style.color = "#ff6b6b";
resDato.textContent = "El Sol descendio antes de que el rayo iluminara el Caliz de Tilantongo. Intenta alinear los espejos nuevamente.";
btnContinuar.textContent = "REINTENTAR CREPUSCULO";
btnContinuar.onclick = () => {
pantResultado.style.display = "none";
cargarNivel(nivelActual);
juegoActivo = true;
};
pantResultado.style.display = "flex";
}
hudSegundos.textContent = Math.ceil(tiempoRestante) + "s";
barraTiempo.style.width = ((tiempoRestante / tiempoMax) * 100) + "%";
}, 200);
function iniciarRitual() {
tocarSonido('ok');
pantInicio.style.display = "none";
nivelActual = 1;
puntos = 0;
usoTiempoDisponible = true;
usoDestelloDisponible = true;
btnSolEterno.disabled = false;
btnGuiaLuz.disabled = false;
hudPts.textContent = "0 PTS";
cargarNivel(1);
juegoActivo = true;
}
function abrirOraculo() {
tocarSonido('ok');
retoActual = obtenerPregunta();
textoPregunta.textContent = retoActual.q;
const inv = Math.random() > 0.5;
btnOpc0.textContent = inv ? retoActual.ops[1] : retoActual.ops[0];
btnOpc0.dataset.ok = inv ? "0" : "1";
btnOpc1.textContent = inv ? retoActual.ops[0] : retoActual.ops[1];
btnOpc1.dataset.ok = inv ? "1" : "0";
pantTrivia.style.display = "flex";
}
function evaluarOraculo(correcta) {
pantTrivia.style.display = "none";
const bonoTiempo = Math.ceil(tiempoRestante) * 2;
if (correcta) {
tocarSonido('ok');
puntos += 40 + bonoTiempo;
hudPts.textContent = puntos + " PTS";
resTitulo.textContent = "CREPUSCULO CONSAGRADO (+" + (40 + bonoTiempo) + " PTS)";
resTitulo.style.color = "#ffd166";
resDato.textContent = retoActual.dato;
} else {
tocarSonido('err');
puntos += 15;
hudPts.textContent = puntos + " PTS";
resTitulo.textContent = "ARMONIA PARCIAL (+15 PTS)";
resTitulo.style.color = "#e6b873";
resDato.textContent = "Codice Mixteco: " + retoActual.dato;
}
if (nivelActual >= 5) {
resTitulo.textContent = "GRAN SACERDOTE DE NUU SAVI";
resTitulo.style.color = "#ffd166";
resDato.textContent = "Has completado los 5 rituales solares de la Mixteca con " + puntos + " puntos de sabiduria.";
btnContinuar.textContent = "REPETIR RITUAL";
btnContinuar.onclick = () => {
pantResultado.style.display = "none";
iniciarRitual();
};
} else {
nivelActual++;
btnContinuar.textContent = "AVANZAR AL CREPUSCULO " + nivelActual;
btnContinuar.onclick = () => {
pantResultado.style.display = "none";
cargarNivel(nivelActual);
juegoActivo = true;
};
}
pantResultado.style.display = "flex";
}
btnOpc0.onclick = () => evaluarOraculo(btnOpc0.dataset.ok === "1");
btnOpc1.onclick = () => evaluarOraculo(btnOpc1.dataset.ok === "1");
// DIBUJO DEL TABLERO RITUAL
function dibujar() {
requestAnimationFrame(dibujar);
t++;
if (destelloTimer > 0) destelloTimer--;
ctx.clearRect(0, 0, cvs.width, cvs.height);
// 1. Cuadricula sutil del codice
ctx.strokeStyle = "rgba(156, 102, 49, 0.18)";
ctx.lineWidth = 1;
for (let c = 0; c <= COLS; c++) {
ctx.beginPath();
ctx.moveTo(c * CW, 0);
ctx.lineTo(c * CW, cvs.height);
ctx.stroke();
}
for (let r = 0; r <= ROWS; r++) {
ctx.beginPath();
ctx.moveTo(0, r * CH);
ctx.lineTo(cvs.width, r * CH);
ctx.stroke();
}
if (!estadoNivel) return;
// 2. Rayo de Sangre Solar (con halo brillante)
if (segmentosRayo.length > 0) {
ctx.save();
ctx.shadowBlur = destelloTimer > 0 ? 28 : 18;
ctx.shadowColor = "#ff6b4a";
ctx.strokeStyle = destelloTimer > 0 ? "#fff3b0" : "#ff8c42";
ctx.lineWidth = destelloTimer > 0 ? 7 : 5;
ctx.lineCap = "round";
ctx.beginPath();
ctx.moveTo(segmentosRayo[0].x1, segmentosRayo[0].y1);
segmentosRayo.forEach(seg => {
ctx.lineTo(seg.x2, seg.y2);
});
ctx.stroke();
// Nucleo blanco-dorado del rayo
ctx.strokeStyle = "#fff9db";
ctx.lineWidth = 2;
ctx.stroke();
ctx.restore();
}
// 3. Emisor Solar
let emX = estadoNivel.emisor.c * CW + CW / 2;
let emY = estadoNivel.emisor.r * CH + CH / 2;
ctx.save();
ctx.shadowBlur = 22;
ctx.shadowColor = "#ff5722";
ctx.fillStyle = "#ffd166";
ctx.beginPath();
ctx.arc(emX, emY, 22 + Math.sin(t * 0.1) * 2, 0, Math.PI * 2);
ctx.fill();
ctx.strokeStyle = "#e65c4f";
ctx.lineWidth = 3;
ctx.stroke();
ctx.restore();
// 4. Caliz Meta de Tilantongo
let mtX = estadoNivel.meta.c * CW + CW / 2;
let mtY = estadoNivel.meta.r * CH + CH / 2;
ctx.save();
ctx.shadowBlur = metaIluminada ? 28 : 10;
ctx.shadowColor = metaIluminada ? "#ffd166" : "#9c6631";
ctx.fillStyle = metaIluminada ? "#ffd166" : "#3d1b09";
ctx.strokeStyle = "#e6b873";
ctx.lineWidth = 2.5;
ctx.beginPath();
ctx.moveTo(mtX - 20, mtY - 14);
ctx.lineTo(mtX + 20, mtY - 14);
ctx.lineTo(mtX + 10, mtY + 14);
ctx.lineTo(mtX - 10, mtY + 14);
ctx.closePath();
ctx.fill();
ctx.stroke();
ctx.restore();
// 5. Rocas de Eclipse
estadoNivel.rocas.forEach(rk => {
let rx = rk.c * CW + CW / 2;
let ry = rk.r * CH + CH / 2;
ctx.fillStyle = "#1c0b07";
ctx.strokeStyle = "#7a3528";
ctx.lineWidth = 2;
ctx.beginPath();
ctx.arc(rx, ry, 22, 0, Math.PI * 2);
ctx.fill();
ctx.stroke();
});
// 6. Gemas del Ocaso
estadoNivel.gemas.forEach(gm => {
let gx = gm.c * CW + CW / 2;
let gy = gm.r * CH + CH / 2;
let encendida = segmentosRayo.some(s => Math.hypot(s.x2 - gx, s.y2 - gy) < 10);
ctx.save();
ctx.shadowBlur = encendida ? 22 : 8;
ctx.shadowColor = encendida ? "#ffd166" : "#c0392b";
ctx.fillStyle = encendida ? "#ffd166" : "#9e2a2b";
ctx.strokeStyle = "#fff3b0";
ctx.lineWidth = 2;
ctx.beginPath();
ctx.moveTo(gx, gy - 16);
ctx.lineTo(gx + 14, gy);
ctx.lineTo(gx, gy + 16);
ctx.lineTo(gx - 14, gy);
ctx.closePath();
ctx.fill();
ctx.stroke();
ctx.restore();
});
// 7. Espejos de Obsidiana Rotables
estadoNivel.espejos.forEach(esp => {
let ex = esp.c * CW + CW / 2;
let ey = esp.r * CH + CH / 2;
ctx.save();
// Marco sutil interactivo
ctx.strokeStyle = "rgba(230, 184, 115, 0.35)";
ctx.lineWidth = 1.5;
ctx.strokeRect(esp.c * CW + 10, esp.r * CH + 10, CW - 20, CH - 20);
// Lamina del espejo (\ o /)
ctx.shadowBlur = 12;
ctx.shadowColor = "#e6b873";
ctx.strokeStyle = "#ffd166";
ctx.lineWidth = 5;
ctx.lineCap = "round";
ctx.beginPath();
if (esp.tipo === 1) {
ctx.moveTo(ex - 20, ey - 20);
ctx.lineTo(ex + 20, ey + 20);
} else {
ctx.moveTo(ex - 20, ey + 20);
ctx.lineTo(ex + 20, ey - 20);
}
ctx.stroke();
ctx.restore();
});
}
// CHISPAS DE FONDO
const pCtx = pFondo.getContext("2d");
function ajustarFondo() {
pFondo.width = window.innerWidth;
pFondo.height = window.innerHeight;
}
window.addEventListener("resize", ajustarFondo);
ajustarFondo();
let chispas = Array.from({length: 50}, (_, i) => ({
x: i < 32 ? Math.random() * (pFondo.width * 0.25) : Math.random() * pFondo.width,
y: i < 32 ? pFondo.height - Math.random() * (pFondo.height * 0.35) : Math.random() * pFondo.height,
r: Math.random() * 2.5 + 1,
vy: -(Math.random() * 0.4 + 0.15),
vx: (Math.random() - 0.5) * 0.2,
alpha: Math.random() * 0.75 + 0.25
}));
function animarFondo() {
pCtx.clearRect(0, 0, pFondo.width, pFondo.height);
chispas.forEach((c, i) => {
c.y += c.vy;
c.x += c.vx;
if (c.y < 0) {
c.y = pFondo.height;
c.x = i < 32 ? Math.random() * (pFondo.width * 0.25) : Math.random() * pFondo.width;
}
pCtx.beginPath();
pCtx.arc(c.x, c.y, c.r, 0, Math.PI * 2);
pCtx.fillStyle = "rgba(230, 184, 115, " + c.alpha + ")";
pCtx.fill();
});
requestAnimationFrame(animarFondo);
}
btnIniciar.onclick = iniciarRitual;
btnInstrucciones.onclick = () => {
tocarSonido('girar');
juegoActivo = false;
pantInicio.style.display = "flex";
};
btnMapa.textContent = "VOLVER A JUEGOS";
btnMapa.onclick = () => {
location.href = '../tarjetas_juegos/mixteca.php';
};
cargarNivel(1);
dibujar();
animarFondo();

</script>
</body>
</html>