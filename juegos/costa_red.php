<?php
session_start();
$nombre = isset($_SESSION['alumno_nombre']) ? $_SESSION['alumno_nombre'] : "Explorador";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>El Cerro de la Vieja - Oraculo de la Costa</title>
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
            letter-spacing: 0.5px;
        }

        .stats-grupo {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .stat-pill {
            background: rgba(46, 22, 10, 0.85);
            border: 1px solid #9c6631;
            color: #e6b873;
            padding: 8px 16px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 12.5px;
            letter-spacing: 0.6px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.5);
        }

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

        .escenario-amplio {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 1180px;
            height: 470px;
            border-radius: 14px;
            overflow: hidden;
            border: 1.5px solid #b87a3d;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.9), 0 0 30px rgba(230, 184, 115, 0.12);
            background: #140803;
        }

        canvas#canvasTemplo {
            width: 100%;
            height: 100%;
            display: block;
            cursor: crosshair;
            touch-action: none;
        }

        .pantalla-overlay {
            position: fixed;
            inset: 0;
            background: rgba(15, 6, 2, 0.93);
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
            max-width: 820px;
            width: 100%;
            box-shadow: 0 25px 70px rgba(0, 0, 0, 0.95), inset 0 0 30px rgba(230, 184, 115, 0.1);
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

        /* Diseno unico de instrucciones: Lista de Estelas Grabadas */
        .estelas-lista {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-bottom: 26px;
            text-align: left;
        }

        .estela-item {
            display: flex;
            align-items: center;
            gap: 16px;
            background: rgba(20, 9, 4, 0.88);
            border: 1px solid #8c5828;
            border-right: 4px solid #e6b873;
            border-radius: 8px;
            padding: 13px 18px;
            transition: transform 0.25s ease, border-color 0.25s ease;
        }

        .estela-item:hover {
            transform: translateX(6px);
            border-color: #ffd166;
        }

        .rombo-num {
            flex-shrink: 0;
            width: 34px;
            height: 34px;
            background: #2e160a;
            border: 1.5px solid #e6b873;
            transform: rotate(45deg);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .rombo-num span {
            transform: rotate(-45deg);
            font-family: 'Cinzel', serif;
            font-weight: 800;
            font-size: 13px;
            color: #ffd166;
        }

        .titulo-estela {
            font-family: 'Cinzel', serif;
            font-size: 14px;
            font-weight: 700;
            color: #ffd166;
            margin-bottom: 2px;
        }

        .desc-estela {
            font-size: 13px;
            color: #d6c3b0;
            line-height: 1.45;
        }

        .caja-dato-curioso {
            background: #241107;
            border: 1px solid #b87a3d;
            border-left: 4px solid #e6b873;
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
            padding-top: 12px;
            flex-wrap: wrap;
            gap: 12px;
        }

        .tip-control {
            font-size: 12px;
            color: #b89f88;
        }

        .botones-der {
            display: flex;
            gap: 12px;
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
// 1. BARRA SUPERIOR ABIERTA
const topBar = crearEl("div", "top-bar", null, document.body);
const tituloGrupo = crearEl("div", "titulo-grupo", null, topBar);
crearEl("h1", "titulo-top", "EL CERRO DE LA VIEJA", tituloGrupo);
crearEl("p", "subtitulo-top", "La Costa - Santuario de la Guardiana del Pacifico", tituloGrupo);
const statsGrupo = crearEl("div", "stats-grupo", null, topBar);
crearEl("span", "stat-pill", "Viajero: " + nombreJugador, statsGrupo);
const pillVidas = crearEl("span", "stat-pill", "Perlas de Luz: ", statsGrupo);
const hudVidas = crearEl("span", "", "3", pillVidas);
const pillPts = crearEl("span", "stat-pill", "Sabiduria: ", statsGrupo);
const hudPts = crearEl("span", "", "0", pillPts);
pillPts.appendChild(document.createTextNode(" pts"));
// 2. PANEL ENIGMA
const panelEnigma = crearEl("div", "panel-enigma", null, document.body);
crearEl("span", "etiqueta-codice", "Oraculo del Cerro de la Vieja - Ilumina el Totem Correcto", panelEnigma);
const txtPregunta = crearEl("div", "texto-pregunta", "Invocando el relato de la Costa...", panelEnigma);
// 3. ESCENARIO AMPLIO
const escenario = crearEl("div", "escenario-amplio", null, document.body);
const cvs = crearEl("canvas", "", null, escenario);
cvs.id = "canvasTemplo";
cvs.width = 1100;
cvs.height = 470;
const ctx = cvs.getContext("2d");
// 4. BARRA INFERIOR
const footer = crearEl("div", "footer-acciones", null, document.body);
crearEl("span", "tip-control", "Mueve el raton o tu dedo para apuntar el Rayo Solar y haz clic para disparar hacia el Totem.", footer);
const botonesDer = crearEl("div", "botones-der", null, footer);
const btnInstrucciones = crearEl("button", "btn-codice btn-secundario", "INSTRUCCIONES", botonesDer);
const btnCambiar = crearEl("button", "btn-codice btn-secundario", "CAMBIAR ENIGMA", botonesDer);
const btnMapa = crearEl("button", "btn-codice btn-secundario", "IR AL MAPA", botonesDer);
// 5. MODAL DE INSTRUCCIONES
const pantInicio = crearEl("div", "pantalla-overlay", null, document.body);
const modalInicio = crearEl("div", "modal-codice", null, pantInicio);
crearEl("span", "etiqueta-codice", "La Costa - Oaxaca Magico (Narrativa Oral INALI)", modalInicio);
crearEl("div", "box-titulo", "EL ORACULO DEL CERRO DE LA VIEJA", modalInicio);
crearEl("div", "box-texto", "Bienvenido " + nombreJugador + ". La anciana guardiana del Cerro de la Vieja vigila la Costa de Oaxaca desde las alturas. Demuestra tu sabiduria iluminando los totems sagrados:", modalInicio);
const listaEstelas = crearEl("div", "estelas-lista", null, modalInicio);
const estelasData = new Array(
{ num: "I", tit: "APUNTA EL FARO DE COPAL", desc: "Mueve el raton o desliza tu dedo sobre el escenario para orientar el haz dorado hacia la respuesta correcta." },
{ num: "II", tit: "CALCULA EL REBOTE EN LA ROCA", desc: "Una barrera de piedra protege la cumbre. Dispara directo cuando haya espacio o haz rebotar la esfera en los muros laterales." },
{ num: "III", tit: "CONOCE LA LEYENDA DE LA COSTA", desc: "Cada totem activado te revelara fragmentos reales de la tradicion oral de los pueblos costenos." }
);
estelasData.forEach(es => {
const item = crearEl("div", "estela-item", null, listaEstelas);
const rombo = crearEl("div", "rombo-num", null, item);
crearEl("span", "", es.num, rombo);
const info = crearEl("div", "", null, item);
crearEl("div", "titulo-estela", es.tit, info);
crearEl("div", "desc-estela", es.desc, info);
});
const btnIniciar = crearEl("button", "btn-codice btn-pulso", "SUBIR AL CERRO SAGRADO", modalInicio);
// 6. MODAL RESULTADO
const pantResultado = crearEl("div", "pantalla-overlay", null, document.body);
pantResultado.style.display = "none";
const modalRes = crearEl("div", "modal-codice", null, pantResultado);
modalRes.style.maxWidth = "660px";
const resTitulo = crearEl("div", "box-titulo", "ORACULO REVELADO", modalRes);
const resDato = crearEl("div", "caja-dato-curioso", "", modalRes);
const btnContinuar = crearEl("button", "btn-codice btn-pulso", "SIGUIENTE ENIGMA", modalRes);
// --- SONIDOS ---
function tocarSonido(tipo) {
try {
const audioCtx = new (window.AudioContext || window.webkitAudioContext)();
const osc = audioCtx.createOscillator();
const gain = audioCtx.createGain();
osc.connect(gain);
gain.connect(audioCtx.destination);
if (tipo === 'disparo') {
osc.type = 'sine';
osc.frequency.setValueAtTime(620, audioCtx.currentTime);
osc.frequency.exponentialRampToValueAtTime(220, audioCtx.currentTime + 0.16);
gain.gain.setValueAtTime(0.12, audioCtx.currentTime);
gain.gain.exponentialRampToValueAtTime(0.001, audioCtx.currentTime + 0.17);
osc.start(); osc.stop(audioCtx.currentTime + 0.17);
} else if (tipo === 'rebote') {
osc.type = 'triangle';
osc.frequency.setValueAtTime(480, audioCtx.currentTime);
osc.frequency.exponentialRampToValueAtTime(720, audioCtx.currentTime + 0.06);
gain.gain.setValueAtTime(0.07, audioCtx.currentTime);
gain.gain.exponentialRampToValueAtTime(0.001, audioCtx.currentTime + 0.07);
osc.start(); osc.stop(audioCtx.currentTime + 0.07);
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
// --- BANCO DE 15 PREGUNTAS SOBRE EL CERRO DE LA VIEJA Y LA COSTA ---
const bancoOraculo = new Array(
{
q: "Por que esta famosa montana de la Costa de Oaxaca recibe el nombre de 'El Cerro de la Vieja'?",
ops: new Array("Su silueta parece una anciana mirando al mar", "Esta cubierta de nieve blanca todo el ano"),
correcta: 0,
dato: "Leyenda de la Costa: Desde distintos puntos de la region costena, el perfil de la montana dibuja claramente a una mujer mayor sentada vigilando el Oceano Pacifico."
},
{
q: "Segun la leyenda oral, que cualidad humana pone a prueba la anciana del cerro en los viajeros?",
ops: new Array("La generosidad y el respeto", "La fuerza fisica para cargar rocas"),
correcta: 0,
dato: "Narrativa Oral (INALI): Cuenta la leyenda que la anciana baja a los caminos pidiendo un poco de agua o tortilla; quienes comparten de corazon son bendecidos con buenas cosechas."
},
{
q: "Que institucion mexicana documento esta leyenda dentro de la narrativa oral de la Costa de Oaxaca?",
ops: new Array("Instituto Nacional de Lenguas Indigenas (INALI)", "La NASA"),
correcta: 0,
dato: "Patrimonio Cultural: El INALI registro este relato en las voces de los pueblos originarios de la Costa para preservar su memoria historica y linguistica."
},
{
q: "Que sucede segun los abuelos cuando la cima del Cerro de la Vieja se cubre de neblina espesa?",
ops: new Array("Anuncia lluvias beneficas para el campo", "Significa que el mar se va a congelar"),
correcta: 0,
dato: "Sabiduria Campesina: Los habitantes de la Costa observan el cerro como un reloj natural; las nubes en su cumbre avisan el inicio de las lluvias y los cambios de marea."
},
{
q: "Que oceano vigila eternamente la guardiana desde la cumbre del Cerro de la Vieja?",
ops: new Array("El Oceano Pacifico", "El Oceano Artico"),
correcta: 0,
dato: "Geografia Costena: La Costa oaxaquena se extiende a lo largo de mas de 500 kilometros frente al Oceano Pacifico, desde la Costa Chica hasta el Istmo."
},
{
q: "Que ocurre en la leyenda con las personas avariciosas que intentan saquear los tesoros del cerro?",
ops: new Array("Se pierden entre la neblina y los senderos", "Encuentran cofres llenos de diamantes"),
correcta: 0,
dato: "Ensenanza Moral: El cerro es considerado un lugar sagrado y vivo; la leyenda ensena que la naturaleza protege sus riquezas de quienes actuan con codicia."
},
{
q: "Que pueblos originarios habitan la region de la Costa donde se cuenta esta leyenda?",
ops: new Array("Chatinos, Mixtecos y Afromexicanos", "Raramuris y Yaquis"),
correcta: 0,
dato: "Diversidad Cultural: La Costa de Oaxaca es un mosaico cultural donde conviven comunidades chatinas, mixtecas, amuzgas, zapotecas y afromexicanas."
},
{
q: "Que animal sagrado suele acompanar a los guardianes de los cerros en los relatos costenos?",
ops: new Array("El jaguar y la serpiente", "El oso polar"),
correcta: 0,
dato: "Cosmovision Indigena: En los relatos de la Costa y Sierra Sur, el jaguar y la serpiente simbolizan la fuerza de la tierra y el agua."
},
{
q: "Como obtienen los artesanos mixtecos de la Costa el tinte purpura sin danar al caracol marino?",
ops: new Array("Lo ordenan suavemente y lo regresan al mar", "Lo cocinan en ollas de barro"),
correcta: 0,
dato: "Respeto Natural: Al igual que la leyenda del Cerro de la Vieja ensena a cuidar la tierra, los tintoreros del caracol Purpura Pansa lo devuelven vivo a las rocas."
},
{
q: "Que santuario natural de la Costa protege a miles de tortugas golfinas que llegan a desovar?",
ops: new Array("Playa La Escobilla y Mazunte", "El Desierto de Altar"),
correcta: 0,
dato: "Santuario Vivo: Cada ano, miles de tortugas golfinas arriban a las playas de la Costa oaxaquena bajo la proteccion de las comunidades locales."
},
{
q: "Cual es el baile mas alegre de la Costa de Oaxaca que se presenta en la Guelaguetza?",
ops: new Array("Las Chilenas Costenas", "La Danza de los Viejitos"),
correcta: 0,
dato: "Alegria Costena: Las Chilenas se bailan con panuelos blancos, zapateado energico y coplas llenas de picardia y tradicion."
},
{
q: "Que lagunas de la Costa son famosas por brillar de azul neon en la oscuridad?",
ops: new Array("Lagunas de Chacahua y Manialtepec", "Lago de Chapala"),
correcta: 0,
dato: "Magia Nocturna: La bioluminiscencia producida por microorganismos marinos ilumina las aguas de estas lagunas costenas."
},
{
q: "Que bebida tradicional refrescante hecha a base de cacao y maiz se toma en la Costa?",
ops: new Array("El Pozontle o Tejate", "El Atole de pinole norteño"),
correcta: 0,
dato: "Gastronomia Ancestral: El pozontle es una bebida espumosa tradicional de las comunidades chatinas y mixtecas de la Costa."
},
{
q: "Que falda tradicional de la Costa lleva franjas tenidas con caracol purpura, anil y grana cochinilla?",
ops: new Array("El Pozahuanco", "El Sarape de Saltillo"),
correcta: 0,
dato: "Textil Sagrado: El pozahuanco es una prenda emblematica tejida en telar de cintura por mujeres indigenas de Pinotepa de Don Luis y Jamiltepec."
},
{
q: "Que valor principal transmite la leyenda del Cerro de la Vieja a las nuevas generaciones?",
ops: new Array("Honrar a los abuelos y cuidar la naturaleza", "Cortar los arboles de las montanas"),
correcta: 0,
dato: "Corazon del Relato: Para los pueblos de Oaxaca, los ancianos son la memoria viva de la comunidad y los cerros son guardianes sagrados."
}
);
let indicesDisponibles = new Array();
let preguntaActiva = {};
let puntos = 0;
let vidas = 3;
let juegoActivo = false;
let t = 0;
const canon = { x: 550, y: 422, angulo: -Math.PI / 2 };
let proyectil = null;
let totems = new Array();
let escudoPiedra = { x: 550, y: 265, w: 150, h: 18, dir: 1 };
let neblinas = Array.from({length: 8}, (_, i) => ({
x: i * 160,
y: 120 + (i % 3) * 65,
r: 80 + Math.random() * 50,
v: 0.3 + (i % 2) * 0.2
}));
let explosiones = new Array();
function obtenerEnigmaSinRepetir() {
if (indicesDisponibles.length === 0) {
indicesDisponibles = bancoOraculo.map((_, i) => i);
}
const pos = Math.floor(Math.random() * indicesDisponibles.length);
const idx = indicesDisponibles.splice(pos, 1)[0];
return bancoOraculo[idx];
}
function prepararRonda() {
proyectil = null;
preguntaActiva = obtenerEnigmaSinRepetir();
txtPregunta.textContent = preguntaActiva.q;
const izqEsCorrecta = Math.random() > 0.5;
// Ambos totems tienen el mismo color dorado para que no se adivine por color
totems = new Array(
{
x: 240,
baseY: 130,
y: 130,
r: 40,
txt: izqEsCorrecta ? preguntaActiva.ops[0] : preguntaActiva.ops[1],
correcto: izqEsCorrecta,
color: "#e6b873",
fase: 0
},
{
x: 860,
baseY: 130,
y: 130,
r: 40,
txt: izqEsCorrecta ? preguntaActiva.ops[1] : preguntaActiva.ops[0],
correcto: !izqEsCorrecta,
color: "#e6b873",
fase: 2.2
}
);
}
function crearExplosion(x, y, color) {
for (let i = 0; i < 30; i++) {
explosiones.push({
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
function actualizarApuntado(clientX, clientY) {
const rect = cvs.getBoundingClientRect();
const scaleX = cvs.width / rect.width;
const scaleY = cvs.height / rect.height;
const mx = (clientX - rect.left) * scaleX;
const my = (clientY - rect.top) * scaleY;
let ang = Math.atan2(my - canon.y, mx - canon.x);
if (ang > -0.22) ang = -0.22;
if (ang < -Math.PI + 0.22) ang = -Math.PI + 0.22;
canon.angulo = ang;
}
function dispararEsfera() {
if (!juegoActivo || proyectil !== null) return;
tocarSonido('disparo');
const velocidad = 10.5;
proyectil = {
x: canon.x + Math.cos(canon.angulo) * 34,
y: canon.y + Math.sin(canon.angulo) * 34,
vx: Math.cos(canon.angulo) * velocidad,
vy: Math.sin(canon.angulo) * velocidad,
r: 10,
estela: new Array()
};
}
cvs.addEventListener("mousemove", e => actualizarApuntado(e.clientX, e.clientY));
cvs.addEventListener("click", e => {
actualizarApuntado(e.clientX, e.clientY);
dispararEsfera();
});
cvs.addEventListener("touchstart", e => {
e.preventDefault();
actualizarApuntado(e.touches[0].clientX, e.touches[0].clientY);
dispararEsfera();
}, { passive: false });
function iniciarJuego() {
tocarSonido('ok');
pantInicio.style.display = "none";
if (totems.length === 0) {
vidas = 3;
puntos = 0;
hudVidas.textContent = "3";
hudPts.textContent = "0";
prepararRonda();
}
juegoActivo = true;
}
function evaluarImpacto(esCorrecto) {
juegoActivo = false;
proyectil = null;
if (esCorrecto) {
tocarSonido('ok');
puntos += 25;
hudPts.textContent = puntos;
resTitulo.textContent = "TOTEM ILUMINADO (+25 PTS)";
resTitulo.style.color = "#6ee7b7";
resDato.textContent = preguntaActiva.dato;
btnContinuar.textContent = "SIGUIENTE ENIGMA";
btnContinuar.onclick = () => {
pantResultado.style.display = "none";
prepararRonda();
juegoActivo = true;
};
} else {
tocarSonido('err');
vidas--;
hudVidas.textContent = vidas;
escenario.classList.add("flash-dano");
setTimeout(() => escenario.classList.remove("flash-dano"), 500);
if (vidas <= 0) {
resTitulo.textContent = "LA NEBLINA CUBRIO EL SENDERO";
resTitulo.style.color = "#ff8fa3";
resDato.textContent = "Te quedaste sin perlas de luz. " + preguntaActiva.dato;
btnContinuar.textContent = "REINTENTAR CAMINO";
btnContinuar.onclick = () => {
pantResultado.style.display = "none";
totems = new Array();
iniciarJuego();
};
} else {
resTitulo.textContent = "TOTEM EQUIVOCADO (-1 PERLA)";
resTitulo.style.color = "#ff8fa3";
resDato.textContent = "La guardiana del cerro te invita a reflexionar. " + preguntaActiva.dato;
btnContinuar.textContent = "INTENTAR DE NUEVO";
btnContinuar.onclick = () => {
pantResultado.style.display = "none";
prepararRonda();
juegoActivo = true;
};
}
}
pantResultado.style.display = "flex";
}
function dibujarSiluetaCerroVieja(cx, cy) {
ctx.save();
// Silueta majestuosa del Cerro de la Vieja en el horizonte
let gradCerro = ctx.createLinearGradient(0, cy - 110, 0, cy + 160);
gradCerro.addColorStop(0, "#3d1c0c");
gradCerro.addColorStop(1, "#140703");
ctx.fillStyle = gradCerro;
ctx.beginPath();
ctx.moveTo(150, cy + 160);
ctx.lineTo(360, cy - 20);
// Perfil de cabeza con reboso/cabello recogido mirando hacia el mar
ctx.quadraticCurveTo(440, cy - 95, 510, cy - 105);
ctx.quadraticCurveTo(565, cy - 110, 580, cy - 75);
ctx.quadraticCurveTo(595, cy - 55, 575, cy - 40);
ctx.quadraticCurveTo(630, cy - 15, 720, cy + 45);
ctx.lineTo(950, cy + 160);
ctx.closePath();
ctx.fill();
// Halo lunar detras de la cumbre
ctx.strokeStyle = "rgba(230, 184, 115, 0.25)";
ctx.lineWidth = 2;
ctx.stroke();
ctx.restore();
}
function dibujarTemplo() {
t++;
ctx.clearRect(0, 0, cvs.width, cvs.height);
// 1. Cielo crepuscular sobre la Costa de Oaxaca
let bg = ctx.createRadialGradient(550, 70, 40, 550, 240, 700);
bg.addColorStop(0, "#3b1b0c");
bg.addColorStop(0.55, "#1f0d05");
bg.addColorStop(1, "#0d0401");
ctx.fillStyle = bg;
ctx.fillRect(0, 0, cvs.width, cvs.height);
// 2. Luna Llena sobre el horizonte
ctx.save();
ctx.shadowBlur = 45;
ctx.shadowColor = "#ffd166";
ctx.fillStyle = "#fff1d0";
ctx.beginPath();
ctx.arc(550, 105, 42, 0, Math.PI * 2);
ctx.fill();
ctx.restore();
// 3. Silueta del Cerro de la Vieja
dibujarSiluetaCerroVieja(550, 260);
// 4. Bancos de neblina marina flotando
neblinas.forEach(n => {
n.x += n.v;
if (n.x > cvs.width + 120) n.x = -120;
let gradN = ctx.createRadialGradient(n.x, n.y, 10, n.x, n.y, n.r);
gradN.addColorStop(0, "rgba(230, 184, 115, 0.09)");
gradN.addColorStop(1, "rgba(0, 0, 0, 0)");
ctx.fillStyle = gradN;
ctx.beginPath();
ctx.arc(n.x, n.y, n.r, 0, Math.PI * 2);
ctx.fill();
});
// 5. Suelo ceremonial en primer plano
let gradSuelo = ctx.createLinearGradient(0, 420, 0, cvs.height);
gradSuelo.addColorStop(0, "#241107");
gradSuelo.addColorStop(1, "#110602");
ctx.fillStyle = gradSuelo;
ctx.fillRect(0, 420, cvs.width, 50);
ctx.strokeStyle = "#9c6631";
ctx.lineWidth = 1.5;
ctx.beginPath(); ctx.moveTo(0, 420); ctx.lineTo(cvs.width, 420); ctx.stroke();
// 6. Barrera de Piedra Movil
if (juegoActivo) {
escudoPiedra.x += escudoPiedra.dir * 2.5;
if (escudoPiedra.x > 730 || escudoPiedra.x < 370) escudoPiedra.dir *= -1;
}
ctx.save();
ctx.shadowBlur = 14;
ctx.shadowColor = "#e6b873";
ctx.fillStyle = "#4a230d";
ctx.strokeStyle = "#e6b873";
ctx.lineWidth = 2;
ctx.fillRect(escudoPiedra.x - escudoPiedra.w / 2, escudoPiedra.y - escudoPiedra.h / 2, escudoPiedra.w, escudoPiedra.h);
ctx.strokeRect(escudoPiedra.x - escudoPiedra.w / 2, escudoPiedra.y - escudoPiedra.h / 2, escudoPiedra.w, escudoPiedra.h);
ctx.restore();
// 7. Totems Sagrados
totems.forEach(tot => {
tot.y = tot.baseY + Math.sin(t * 0.05 + tot.fase) * 8;
ctx.save();
ctx.shadowBlur = 24;
ctx.shadowColor = tot.color;
let gradTot = ctx.createRadialGradient(tot.x - 10, tot.y - 10, 5, tot.x, tot.y, tot.r);
gradTot.addColorStop(0, "#381b0b");
gradTot.addColorStop(1, "#170903");
ctx.fillStyle = gradTot;
ctx.strokeStyle = tot.color;
ctx.lineWidth = 3;
ctx.beginPath();
ctx.arc(tot.x, tot.y, tot.r, 0, Math.PI * 2);
ctx.fill();
ctx.stroke();
ctx.fillStyle = tot.color;
ctx.beginPath();
ctx.arc(tot.x, tot.y, 13 + Math.sin(t * 0.1) * 2.5, 0, Math.PI * 2);
ctx.fill();
ctx.restore();
ctx.font = "bold 12.5px 'Montserrat', sans-serif";
let anchoCaja = Math.max(220, ctx.measureText(tot.txt).width + 26);
ctx.fillStyle = "rgba(24, 11, 5, 0.92)";
ctx.strokeStyle = tot.color;
ctx.lineWidth = 1.5;
ctx.fillRect(tot.x - anchoCaja / 2, tot.y + 48, anchoCaja, 26);
ctx.strokeRect(tot.x - anchoCaja / 2, tot.y + 48, anchoCaja, 26);
ctx.fillStyle = "#ffffff";
ctx.textAlign = "center";
ctx.fillText(tot.txt, tot.x, tot.y + 65);
});
// 8. Linea guia de apuntado
if (juegoActivo && proyectil === null) {
ctx.save();
ctx.strokeStyle = "rgba(230, 184, 115, 0.5)";
ctx.lineWidth = 2;
ctx.setLineDash(new Array(7, 9));
ctx.beginPath();
ctx.moveTo(canon.x, canon.y);
ctx.lineTo(canon.x + Math.cos(canon.angulo) * 320, canon.y + Math.sin(canon.angulo) * 320);
ctx.stroke();
ctx.restore();
}
// 9. Faro de Copal / Canon
ctx.save();
ctx.translate(canon.x, canon.y);
ctx.rotate(canon.angulo + Math.PI / 2);
ctx.shadowBlur = 20;
ctx.shadowColor = "#e6b873";
ctx.fillStyle = "#663113";
ctx.strokeStyle = "#ffd166";
ctx.lineWidth = 2;
ctx.beginPath();
ctx.moveTo(0, -32);
ctx.lineTo(20, 14);
ctx.lineTo(-20, 14);
ctx.closePath();
ctx.fill();
ctx.stroke();
ctx.restore();
ctx.fillStyle = "#2e160a";
ctx.strokeStyle = "#e6b873";
ctx.lineWidth = 2;
ctx.beginPath();
ctx.arc(canon.x, canon.y + 8, 30, Math.PI, 0, false);
ctx.fill();
ctx.stroke();
// 10. Esfera de Luz disparada
if (proyectil !== null) {
proyectil.estela.push({ x: proyectil.x, y: proyectil.y });
if (proyectil.estela.length > 14) proyectil.estela.shift();
proyectil.x += proyectil.vx;
proyectil.y += proyectil.vy;
if (proyectil.x - proyectil.r <= 10 || proyectil.x + proyectil.r >= cvs.width - 10) {
proyectil.vx *= -1;
tocarSonido('rebote');
crearExplosion(proyectil.x, proyectil.y, "#e6b873");
}
if (
proyectil.x >= escudoPiedra.x - escudoPiedra.w / 2 - proyectil.r &&
proyectil.x <= escudoPiedra.x + escudoPiedra.w / 2 + proyectil.r &&
proyectil.y >= escudoPiedra.y - escudoPiedra.h / 2 - proyectil.r &&
proyectil.y <= escudoPiedra.y + escudoPiedra.h / 2 + proyectil.r
) {
proyectil.vy *= -1;
tocarSonido('rebote');
crearExplosion(proyectil.x, proyectil.y, "#ffd166");
}
if (proyectil.y < -15 || proyectil.y > cvs.height + 15) {
proyectil = null;
} else {
proyectil.estela.forEach((pt, index) => {
let ratio = (index + 1) / proyectil.estela.length;
ctx.fillStyle = "rgba(255, 209, 102, " + (ratio * 0.45) + ")";
ctx.beginPath();
ctx.arc(pt.x, pt.y, proyectil.r * ratio, 0, Math.PI * 2);
ctx.fill();
});
ctx.save();
ctx.shadowBlur = 22;
ctx.shadowColor = "#ffd166";
ctx.fillStyle = "#ffffff";
ctx.beginPath();
ctx.arc(proyectil.x, proyectil.y, proyectil.r, 0, Math.PI * 2);
ctx.fill();
ctx.restore();
for (let i = 0; i < totems.length; i++) {
let tot = totems[i];
let dist = Math.hypot(proyectil.x - tot.x, proyectil.y - tot.y);
if (dist <= tot.r + proyectil.r) {
crearExplosion(tot.x, tot.y, tot.color);
evaluarImpacto(tot.correcto);
break;
}
}
}
}
// 11. Explosiones
for (let i = explosiones.length - 1; i >= 0; i--) {
let ex = explosiones[i];
ex.x += ex.vx;
ex.y += ex.vy;
ex.vida -= 0.03;
if (ex.vida <= 0) {
explosiones.splice(i, 1);
continue;
}
ctx.globalAlpha = ex.vida;
ctx.fillStyle = ex.color;
ctx.beginPath();
ctx.arc(ex.x, ex.y, ex.r, 0, Math.PI * 2);
ctx.fill();
}
ctx.globalAlpha = 1;
requestAnimationFrame(dibujarTemplo);
}
// Chispas doradas de fondo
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
tocarSonido('rebote');
juegoActivo = false;
pantInicio.style.display = "flex";
};
btnCambiar.onclick = () => {
tocarSonido('rebote');
if (juegoActivo) prepararRonda();
};
btnMapa.textContent = "VOLVER A JUEGOS";
btnMapa.onclick = () => {
location.href = '../tarjetas_juegos/costa.php';
};

prepararRonda();
dibujarTemplo();
animarFondo();
</script>
</body>
</html>
