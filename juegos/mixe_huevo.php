<?php
session_start();
$nombre = isset($_SESSION['alumno_nombre']) ? $_SESSION['alumno_nombre'] : "Explorador";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>El Huevo de Opalo - Rey Condoy</title>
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
            max-width: 1160px;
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

        /* ESCENARIO PANORAMICO DEL ZEMPOALTEPETL */
        .escenario-amplio {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 1160px;
            height: 500px;
            margin: 12px 0;
            border-radius: 16px;
            overflow: hidden;
            border: 1.5px solid #c98842;
            box-shadow: 0 22px 65px rgba(0, 0, 0, 0.95), 0 0 35px rgba(92, 225, 230, 0.14);
            background: #0c1418;
        }

        canvas#canvasHuevo {
            width: 100%;
            height: 100%;
            display: block;
            cursor: ew-resize;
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

        /* DISENO EXCLUSIVO DE INSTRUCCIONES: BALANZA SAGRADA EN VIVO */
        .modal-balanza {
            background: linear-gradient(160deg, #2b1408 0%, #170903 100%);
            border: 1.5px solid #d4954a;
            border-radius: 18px;
            padding: 28px 34px;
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
            margin-bottom: 8px;
            text-transform: uppercase;
        }

        .box-texto {
            color: #e8dccf;
            font-size: 14px;
            line-height: 1.55;
            margin-bottom: 18px;
        }

        .arena-instrucciones {
            display: grid;
            grid-template-columns: 1fr 220px 1fr;
            align-items: center;
            gap: 16px;
            margin-bottom: 24px;
        }

        @media (max-width: 760px) {
            .arena-instrucciones { grid-template-columns: 1fr; }
        }

        .lado-regla {
            background: rgba(18, 8, 3, 0.9);
            border: 1px solid #9c6631;
            border-radius: 12px;
            padding: 16px;
            text-align: left;
        }

        .lado-tit {
            font-family: 'Cinzel', serif;
            font-size: 13px;
            font-weight: 700;
            color: #5ce1e6;
            margin-bottom: 5px;
        }

        .lado-desc {
            font-size: 12.5px;
            color: #d6c3b0;
            line-height: 1.45;
        }

        /* Balanza animada central */
        .balanza-demo {
            height: 110px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        .viga-demo {
            width: 170px;
            height: 8px;
            background: linear-gradient(90deg, #b87a3d, #ffd166, #b87a3d);
            border-radius: 6px;
            position: relative;
            animation: inclinarViga 3.2s infinite ease-in-out;
            box-shadow: 0 0 16px rgba(255, 209, 102, 0.4);
        }

        .opalo-demo {
            width: 26px;
            height: 34px;
            border-radius: 50% 50% 50% 50% / 60% 60% 40% 40%;
            background: radial-gradient(circle at 35% 30%, #ffffff, #5ce1e6, #1b6ca8);
            border: 1.5px solid #ffffff;
            position: absolute;
            top: -36px;
            left: 72px;
            box-shadow: 0 0 18px #5ce1e6;
            animation: rodarOpalo 3.2s infinite ease-in-out;
        }

        .pivote-demo {
            width: 0;
            height: 0;
            border-left: 14px solid transparent;
            border-right: 14px solid transparent;
            border-bottom: 22px solid #e6b873;
            margin-top: 2px;
        }

        @keyframes inclinarViga {
            0%, 100% { transform: rotate(-10deg); }
            50% { transform: rotate(10deg); }
        }

        @keyframes rodarOpalo {
            0%, 100% { left: 42px; }
            50% { left: 102px; }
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
max-width: 1160px;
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
crearEl("h1", "titulo-top", "EL HUEVO DE OPALO MISTICO", tituloGrupo);
crearEl("p", "subtitulo-top", "Sierra Norte (Region Mixe) - El Nacimiento del Rey Condoy", tituloGrupo);
const statsGrupo = crearEl("div", "stats-grupo", null, topBar);
crearEl("span", "stat-pill", "Guardian: " + nombreJugador, statsGrupo);
const pillSellos = crearEl("span", "stat-pill", "Sellos Mixes: ", statsGrupo);
const hudSellos = crearEl("span", "", "0", pillSellos);
pillSellos.appendChild(document.createTextNode(" / 5"));
const pillVidas = crearEl("span", "stat-pill", "Nidos: ", statsGrupo);
const hudVidas = crearEl("span", "", "3", pillVidas);
const pillPts = crearEl("span", "stat-pill", "Sabiduria: ", statsGrupo);
const hudPts = crearEl("span", "", "0", pillPts);
pillPts.appendChild(document.createTextNode(" pts"));
// 2. ESCENARIO PANORAMICO
const escenario = crearEl("div", "escenario-amplio", null, document.body);
const cvs = crearEl("canvas", "", null, escenario);
cvs.id = "canvasHuevo";
cvs.width = 1120;
cvs.height = 500;
const ctx = cvs.getContext("2d");
// 3. BARRA INFERIOR
const footer = crearEl("div", "footer-acciones", null, document.body);
crearEl("span", "tip-control", "Mueve el raton, tu dedo o las flechas [Izquierda / Derecha] para inclinar el altar, atrapar Ofrendas Doradas y esquivar Rocas.", footer);
const botonesDer = crearEl("div", "botones-der", null, footer);
const btnInstrucciones = crearEl("button", "btn-codice btn-secundario", "INSTRUCCIONES", botonesDer);
const btnCentrar = crearEl("button", "btn-codice btn-secundario", "ESTABILIZAR OPALO", botonesDer);
const btnMapa = crearEl("button", "btn-codice btn-secundario", "IR AL MAPA", botonesDer);
// 4. MODAL DE INSTRUCCIONES UNICO: BALANZA SAGRADA EN VIVO
const pantInicio = crearEl("div", "pantalla-overlay", null, document.body);
const modalBalanza = crearEl("div", "modal-balanza", null, pantInicio);
crearEl("span", "etiqueta-codice", "Sierra Norte - Leyenda del Rey Condoy", modalBalanza);
crearEl("div", "box-titulo", "EL EQUILIBRIO DEL HUEVO DE OPALO", modalBalanza);
crearEl("div", "box-texto", "Bienvenido " + nombreJugador + ". En lo alto del cerro Zempoaltepetl reposa el Huevo de Opalo del que nacio el gran Rey Condoy. Mantenlo a salvo sobre la viga sagrada:", modalBalanza);
const arenaInst = crearEl("div", "arena-instrucciones", null, modalBalanza);
const ladoIzq = crearEl("div", "lado-regla", null, arenaInst);
crearEl("div", "lado-tit", "INCLINA EL ALTAR DE ORO", ladoIzq);
crearEl("div", "lado-desc", "Desplaza el raton o usa las flechas laterales para rodar el Huevo de Opalo sin que caiga por los bordes.", ladoIzq);
const balanzaDemo = crearEl("div", "balanza-demo", null, arenaInst);
const vigaDemo = crearEl("div", "viga-demo", null, balanzaDemo);
crearEl("div", "opalo-demo", null, vigaDemo);
crearEl("div", "pivote-demo", null, balanzaDemo);
const ladoDer = crearEl("div", "lado-regla", null, arenaInst);
crearEl("div", "lado-tit", "ATRAPA OFRENDAS Y ESQUIVA ROCAS", ladoDer);
crearEl("div", "lado-desc", "Recoge 3 Esferas Doradas de Cacao (o espera a que baje la energia) para abrir un Sello del Rey Condoy.", ladoDer);
const btnIniciar = crearEl("button", "btn-codice btn-pulso", "EQUILIBRAR EL OPALO", modalBalanza);
// 5. MODAL DE TRIVIA DEL REY CONDOY
const pantTrivia = crearEl("div", "pantalla-overlay", null, document.body);
pantTrivia.style.display = "none";
const modalTrivia = crearEl("div", "modal-enigma", null, pantTrivia);
crearEl("span", "etiqueta-codice", "Sello del Zempoaltepetl Activado", modalTrivia);
crearEl("div", "box-titulo", "ENIGMA DEL REY CONDOY", modalTrivia);
const textoPregunta = crearEl("div", "pregunta-modal", "", modalTrivia);
const opcionesBox = crearEl("div", "opciones-stack", null, modalTrivia);
const btnOpc0 = crearEl("button", "btn-codice", "Opcion 1", opcionesBox);
const btnOpc1 = crearEl("button", "btn-codice", "Opcion 2", opcionesBox);
// 6. MODAL DE RESULTADO Y DATO CURIOSO
const pantResultado = crearEl("div", "pantalla-overlay", null, document.body);
pantResultado.style.display = "none";
const modalRes = crearEl("div", "modal-enigma", null, pantResultado);
const resTitulo = crearEl("div", "box-titulo", "NUCLEO EVALUADO", modalRes);
const resDato = crearEl("div", "caja-dato-curioso", "", modalRes);
const btnContinuar = crearEl("button", "btn-codice btn-pulso", "VOLVER AL ALTAR", modalRes);
// --- SONIDOS ---
function tocarSonido(tipo) {
try {
const audioCtx = new (window.AudioContext || window.webkitAudioContext)();
const osc = audioCtx.createOscillator();
const gain = audioCtx.createGain();
osc.connect(gain);
gain.connect(audioCtx.destination);
if (tipo === 'orbe') {
osc.type = 'sine';
osc.frequency.setValueAtTime(580, audioCtx.currentTime);
osc.frequency.exponentialRampToValueAtTime(880, audioCtx.currentTime + 0.12);
gain.gain.setValueAtTime(0.1, audioCtx.currentTime);
gain.gain.exponentialRampToValueAtTime(0.001, audioCtx.currentTime + 0.13);
osc.start(); osc.stop(audioCtx.currentTime + 0.13);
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
// --- BANCO DE 20 PREGUNTAS UNICAS SOBRE EL REY CONDOY Y LA SIERRA NORTE (MIXE) ---
const bancoHuevo = new Array(
{
q: "Segun la leyenda mixe, como nacio el gran Rey Condoy?",
ops: new Array("De un brillante Huevo de Opalo hallado en una cueva", "De una semilla de maiz azul sembrada en la playa"),
correcta: 0,
dato: "Nacimiento Místico: Una pareja de ancianos mixes encontro dos huevos luminosos en una cueva; de uno nacio una serpiente y del Huevo de Opalo surgio Condoy."
},
{
q: "En que montana sagrada habita y duerme el Rey Condoy segun la tradicion mixe?",
ops: new Array("En el cerro Zempoaltepetl", "En el volcan Popocatepetl"),
correcta: 0,
dato: "Montana Sagrada: El Zempoaltepetl ('Cerro de las Veinte Cumbres') es el punto mas alto de la Sierra Norte y corazon espiritual del pueblo mixe."
},
{
q: "Que significa el nombre nahuatl 'Zempoaltepetl'?",
ops: new Array("Cerro de las Veinte Cumbres", "Valle de los Rios Claros"),
correcta: 0,
dato: "Geografia Sagrada: Desde sus veinte picos cubiertos de neblina se alcanzan a divisar tanto el Golfo de Mexico como el Oceano Pacifico en dias despejados."
},
{
q: "Que dice la leyenda sobre el destino final del Rey Condoy?",
ops: new Array("No murio, entro en una cueva del cerro y volvera si su pueblo lo necesita", "Navego en un barco hacia otro continente"),
correcta: 0,
dato: "Promesa Eterna: Los abuelos mixes cuentan que Condoy se interno en las galerias subterraneas del Zempoaltepetl con su ejercito para proteger siempre a su nacion."
},
{
q: "Que significa la palabra 'Ayuujk', nombre con el que se autodenomina el pueblo mixe?",
ops: new Array("Gente del idioma florido o palabra sagrada", "Hombres de piedra y hierro"),
correcta: 0,
dato: "Identidad Viva: El pueblo Ayuujk (mixe) conserva su lengua, su musica de bandas filarmonicas y su organizacion comunitaria ancestral."
},
{
q: "Que criatura mistica nacio junto al Rey Condoy y resguarda los manantiales del cerro?",
ops: new Array("La Serpiente de Nube o Serpiente Sagrada", "Un caballo alado de plata"),
correcta: 0,
dato: "Simbolismo Mixe: La serpiente simboliza el agua, las nubes y la fertilidad que descienden desde las cumbres hacia las milpas."
},
{
q: "Que ofrendas tradicionales llevan los pobladores a la cima del Zempoaltepetl para pedir buenas cosechas?",
ops: new Array("Granos de cacao, tepache, tamales y aves ceremoniales", "Monedas de oro y espadas"),
correcta: 0,
dato: "Ritual Ancestral: En los altares de piedra de la cumbre se agradece a la Madre Tierra y a Condoy por la lluvia y el sustento."
},
{
q: "Como se traduce la palabra 'Konk Oy' (Condoy) en lengua ayuujk?",
ops: new Array("Rey Bueno o Senor Sagrado", "Guerrero del Desierto"),
correcta: 0,
dato: "Significado Ancestral: 'Konk Oy' honra la sabiduria, justicia y fuerza con la que goberno y defendio las tierras altas de Oaxaca."
},
{
q: "Que pueblos ejercieron asedio contra el Rey Condoy sin lograr conquistar la cumbre del Zempoaltepetl?",
ops: new Array("Zapotecos y Mexicas", "Vikingos y Romanos"),
correcta: 0,
dato: "Pueblo Nunca Conquistado: Gracias a lo escarpado de sus montanas y al liderazgo de Condoy, los mixes mantuvieron su independencia."
},
{
q: "Que expresion artistica musical es mundialmente famosa en los pueblos mixes de la Sierra Norte?",
ops: new Array("Las Bandas Filarmonicas de viento", "Los coros de opera italiana"),
correcta: 0,
dato: "Orgullo Musical: En comunidades como Santa Maria Tlahuitoltepec, ninos y jovenes forman extraordinarias bandas sinfonicas y tradicionales."
},
{
q: "Que celebre son mixe se baila con alegria en las fiestas patronales y en la Guelaguetza?",
ops: new Array("El Jarabe Mixe", "La Polka nortena"),
correcta: 0,
dato: "Danza Tradicional: El Jarabe Mixe combina pasos zapateados energicos con melodias interpretadas por las bandas de viento de la sierra."
},
{
q: "De que color son los bordados geometricos tradicionales de las blusas y huipiles de Tlahuitoltepec?",
ops: new Array("Bordados multicolores sobre tela negra o blanca con simbolos de la sierra", "Rayas azules sin figuras"),
correcta: 0,
dato: "Arte Textil: Sus bordados representan las montanas, los caminos, las estrellas y la cosmovision del pueblo Ayuujk."
},
{
q: "Como intento el ejercito enemigo derrotar al Rey Condoy en la cima del cerro segun el relato?",
ops: new Array("Prendiendo fuego alrededor del cerro, pero Condoy entro a la tierra intacto", "Construyendo un puente de cristal"),
correcta: 0,
dato: "Leyenda de Resistencia: Cuando incendiaron los bosques del cerro, Condoy se refugio en las cuevas sagradas sin sufrir dano alguno."
},
{
q: "Que bebida tradicional fermentada de maiz o cana se comparte en las festividades mixes?",
ops: new Array("El Tepache", "El Cafe turco"),
correcta: 0,
dato: "Convivencia Comunitaria: El tepache se ofrece en jicaras naturales durante las ceremonias y celebraciones del pueblo."
},
{
q: "Que importante municipio de la Sierra Norte es conocido como la capital cultural y musical del pueblo mixe?",
ops: new Array("Santa Maria Tlahuitoltepec", "Puerto Escondido"),
correcta: 0,
dato: "Ubicacion Cultural: Tlahuitoltepec se asienta justo en las faldas del sagrado cerro Zempoaltepetl."
},
{
q: "Que sistema de trabajo comunitario gratuito practican los pueblos de la Sierra Norte para construir caminos y escuelas?",
ops: new Array("El Tequio", "La Subasta"),
correcta: 0,
dato: "Valor Comunitario: El tequio es la labor solidaria en la que todos los habitantes colaboran por el bien comun de su pueblo."
},
{
q: "Que fenomeno natural envuelve casi todo el ano las veinte cumbres del Zempoaltepetl?",
ops: new Array("Una densa neblina y nubes bajas", "Tormentas de arena"),
correcta: 0,
dato: "Bosque de Niebla: El clima humedo de la Sierra Norte crea bosques mesofilos llenos de helechos gigantes, orquideas y pinos."
},
{
q: "Que material precioso brillaba con destellos multicolores en el huevo del que nacio Condoy?",
ops: new Array("El Opalo mistico", "El Carbon mineral"),
correcta: 0,
dato: "Simbolo de Luz: El opalo refleja todos los colores del arcoiris, representando la sabiduria y energia vital del gobernante mixe."
},
{
q: "Que otro pueblo originario comparte la region de la Sierra Norte de Oaxaca junto con los mixes?",
ops: new Array("Los Zapotecos Serranos y Chinantecos", "Los Yaquis del norte"),
correcta: 0,
dato: "Diversidad Serrana: La Sierra Norte (Sierra Juarez y Sierra Mixe) alberga una enorme riqueza de lenguas y tradiciones."
},
{
q: "Que ensenanza principal deja la historia del Rey Condoy a los exploradores de Oaxaca?",
ops: new Array("La union comunitaria, el respeto a la naturaleza y la defensa de nuestra identidad", "Olvidar las tradiciones de los abuelos"),
correcta: 0,
dato: "Legado Eterno: La memoria de Condoy sigue viva en cada fiesta, cada nota musical y cada ceremonia en el Zempoaltepetl."
}
);
let indicesDisponibles = [];
let retoActual = {};
let puntos = 0;
let sellosCompletados = 0;
let vidas = 3;
let juegoCorriendo = false;
let t = 0;
// Fisica del Huevo de Opalo sobre la plataforma inclinable
let hx = 560;
let hvx = 0;
let nidoAngulo = 0;
let targetAngulo = 0;
let energiaOpal = 65;
let ofrendasRecogidas = 0;
// Objetos que caen del cielo nublado (Ofrendas doradas y Rocas oscuras)
let objetosCielo = [];
let particulas = [];
function obtenerPreguntaSinRepetir() {
if (indicesDisponibles.length === 0) {
for (let i = 0; i < bancoHuevo.length; i++) {
indicesDisponibles.push(i);
}
}
const pos = Math.floor(Math.random() * indicesDisponibles.length);
const idx = indicesDisponibles.splice(pos, 1)[0];
return bancoHuevo[idx];
}
function lanzarParticulas(x, y, color) {
for (let i = 0; i < 24; i++) {
particulas.push({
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
function actualizarInclinacion(clientX) {
if (!juegoCorriendo) return;
const rect = cvs.getBoundingClientRect();
const scaleX = cvs.width / rect.width;
const mx = (clientX - rect.left) * scaleX;
targetAngulo = Math.max(-0.34, Math.min(0.34, (mx - 560) / 1450));
}
cvs.addEventListener("mousemove", e => actualizarInclinacion(e.clientX));
cvs.addEventListener("touchmove", e => {
e.preventDefault();
actualizarInclinacion(e.touches[0].clientX);
}, { passive: false });
window.addEventListener("keydown", e => {
if (!juegoCorriendo) return;
if (e.key === "ArrowLeft") targetAngulo = Math.max(-0.34, targetAngulo - 0.08);
if (e.key === "ArrowRight") targetAngulo = Math.min(0.34, targetAngulo + 0.08);
});
function iniciarHuevo() {
tocarSonido('ok');
pantInicio.style.display = "none";
vidas = 3;
puntos = 0;
sellosCompletados = 0;
hudVidas.textContent = "3";
hudPts.textContent = "0";
hudSellos.textContent = "0";
reiniciarPosicionOpalo();
juegoCorriendo = true;
}
function reiniciarPosicionOpalo() {
hx = 560;
hvx = 0;
nidoAngulo = 0;
targetAngulo = 0;
energiaOpal = 60;
ofrendasRecogidas = 0;
objetosCielo = [];
}
function abrirTriviaCondoy() {
juegoCorriendo = false;
objetosCielo = [];
tocarSonido('ok');
lanzarParticulas(hx, 360, "#ffd166");
retoActual = obtenerPreguntaSinRepetir();
textoPregunta.textContent = retoActual.q;
const invertir = Math.random() > 0.5;
if (invertir) {
btnOpc0.textContent = retoActual.ops[1];
btnOpc0.dataset.ok = "0";
btnOpc1.textContent = retoActual.ops[0];
btnOpc1.dataset.ok = "1";
} else {
btnOpc0.textContent = retoActual.ops[0];
btnOpc0.dataset.ok = "1";
btnOpc1.textContent = retoActual.ops[1];
btnOpc1.dataset.ok = "0";
}
pantTrivia.style.display = "flex";
}
function evaluarHuevo(esCorrecta) {
pantTrivia.style.display = "none";
if (esCorrecta) {
tocarSonido('ok');
puntos += 30;
sellosCompletados++;
hudPts.textContent = puntos;
hudSellos.textContent = sellosCompletados;
resTitulo.textContent = "NUCLEO DE OPALO CONSAGRADO (+30 PTS)";
resTitulo.style.color = "#6ee7b7";
resDato.textContent = retoActual.dato;
} else {
tocarSonido('err');
vidas--;
hudVidas.textContent = vidas;
escenario.classList.add("flash-dano");
setTimeout(() => escenario.classList.remove("flash-dano"), 450);
resTitulo.textContent = "DESEQUILIBRIO EN LA CUMBRE (-1 NIDO)";
resTitulo.style.color = "#ff8fa3";
resDato.textContent = "Repaso Mixe: " + retoActual.dato;
}
if (vidas <= 0) {
resTitulo.textContent = "EL OPALO RODÓ POR LA MONTANA";
resTitulo.style.color = "#ff4d6d";
resDato.textContent = "Se agotaron los nidos de proteccion. Reuniste " + puntos + " puntos de sabiduria sobre el Rey Condoy. " + retoActual.dato;
btnContinuar.textContent = "REINICIAR EQUILIBRIO";
btnContinuar.onclick = () => {
pantResultado.style.display = "none";
iniciarHuevo();
};
} else if (sellosCompletados >= 5) {
resTitulo.textContent = "GUARDIAN DEL ZEMPOALTEPETL";
resTitulo.style.color = "#ffd166";
resDato.textContent = "Has completado los 5 sellos sagrados del Rey Condoy y reunido " + puntos + " puntos de sabiduria.";
btnContinuar.textContent = "JUGAR DE NUEVO";
btnContinuar.onclick = () => {
pantResultado.style.display = "none";
iniciarHuevo();
};
} else {
btnContinuar.textContent = "CONTINUAR EQUILIBRIO";
btnContinuar.onclick = () => {
pantResultado.style.display = "none";
reiniciarPosicionOpalo();
juegoCorriendo = true;
};
}
pantResultado.style.display = "flex";
}
btnOpc0.onclick = () => evaluarHuevo(btnOpc0.dataset.ok === "1");
btnOpc1.onclick = () => evaluarHuevo(btnOpc1.dataset.ok === "1");
function loopJuego() {
requestAnimationFrame(loopJuego);
t++;
ctx.clearRect(0, 0, cvs.width, cvs.height);
// 1. Cielo místico de la Sierra Norte
let cielo = ctx.createLinearGradient(0, 0, 0, cvs.height);
cielo.addColorStop(0, "#0b1318");
cielo.addColorStop(0.5, "#182830");
cielo.addColorStop(1, "#0f1719");
ctx.fillStyle = cielo;
ctx.fillRect(0, 0, cvs.width, cvs.height);
// 2. Silueta de las Veinte Cumbres del Zempoaltepetl
ctx.fillStyle = "#121c21";
ctx.beginPath();
ctx.moveTo(0, 500);
ctx.lineTo(0, 340);
ctx.lineTo(140, 220);
ctx.lineTo(290, 310);
ctx.lineTo(440, 175);
ctx.lineTo(560, 260);
ctx.lineTo(690, 165);
ctx.lineTo(840, 300);
ctx.lineTo(990, 210);
ctx.lineTo(1120, 330);
ctx.lineTo(1120, 500);
ctx.closePath();
ctx.fill();
// Niebla sagrada flotante
ctx.fillStyle = "rgba(92, 225, 230, 0.06)";
ctx.beginPath();
ctx.ellipse(560 + Math.sin(t * 0.015) * 45, 310, 480, 45, 0, 0, Math.PI * 2);
ctx.fill();
// 3. Fisica del Huevo de Opalo
if (juegoCorriendo) {
nidoAngulo += (targetAngulo - nidoAngulo) * 0.14;
energiaOpal = Math.max(0, energiaOpal - 0.055);
hvx += Math.sin(nidoAngulo) * 0.55;
hx += hvx;
hvx *= 0.975;
// Generar Ofrendas Doradas o Rocas Oscuras desde las nubes
if (t % 75 === 0) {
const esOfrenda = Math.random() > 0.35;
objetosCielo.push({
x: 240 + Math.random() * 640,
y: -25,
vy: 2.8 + Math.random() * 1.4,
tipo: esOfrenda ? "ofrenda" : "roca",
r: esOfrenda ? 14 : 16
});
}
// Si cae por los bordes de la viga
if (hx < 210 || hx > 910) {
tocarSonido('err');
lanzarParticulas(hx, 390, "#ff4d6d");
vidas--;
hudVidas.textContent = vidas;
escenario.classList.add("flash-dano");
setTimeout(() => escenario.classList.remove("flash-dano"), 450);
if (vidas <= 0) {
retoActual = obtenerPreguntaSinRepetir();
evaluarHuevo(false);
} else {
reiniciarPosicionOpalo();
}
}
// Si la energia llega a 0 o recoge 3 ofrendas, activa el Sello
if (energiaOpal <= 0 || ofrendasRecogidas >= 3) {
abrirTriviaCondoy();
}
}
// 4. Viga Ceremonial de Jade y Oro
const centroVigaX = 560;
const centroVigaY = 400;
const largoViga = 720;
// Pedestal central
ctx.fillStyle = "#2b1408";
ctx.strokeStyle = "#b87a3d";
ctx.lineWidth = 2;
ctx.beginPath();
ctx.moveTo(centroVigaX - 35, 500);
ctx.lineTo(centroVigaX, centroVigaY + 8);
ctx.lineTo(centroVigaX + 35, 500);
ctx.closePath();
ctx.fill();
ctx.stroke();
ctx.save();
ctx.translate(centroVigaX, centroVigaY);
ctx.rotate(nidoAngulo);
ctx.shadowBlur = 20;
ctx.shadowColor = "#ffd166";
ctx.fillStyle = "#4a230d";
ctx.strokeStyle = "#ffd166";
ctx.lineWidth = 2.5;
ctx.fillRect(-largoViga / 2, -7, largoViga, 14);
ctx.strokeRect(-largoViga / 2, -7, largoViga, 14);
ctx.restore();
// 5. Altura Y acoplada a la inclinacion de la viga
let dx = hx - centroVigaX;
let hy = centroVigaY + dx * Math.sin(nidoAngulo) - 28;
// 6. Dibujar Huevo de Opalo Mistico con destellos iridiscentes
ctx.save();
ctx.translate(hx, hy);
ctx.rotate(hvx * 0.08);
let auraOpalo = ctx.createRadialGradient(0, 0, 6, 0, 0, 58);
auraOpalo.addColorStop(0, "rgba(92, 225, 230, 0.5)");
auraOpalo.addColorStop(0.6, "rgba(255, 209, 102, 0.2)");
auraOpalo.addColorStop(1, "rgba(0, 0, 0, 0)");
ctx.fillStyle = auraOpalo;
ctx.beginPath(); ctx.arc(0, 0, 58, 0, Math.PI * 2); ctx.fill();
// Forma ovalada del Huevo de Opalo
ctx.shadowBlur = 22;
ctx.shadowColor = "#5ce1e6";
let gradOpalo = ctx.createRadialGradient(-6, -8, 3, 0, 0, 26);
gradOpalo.addColorStop(0, "#ffffff");
gradOpalo.addColorStop(0.5, "#5ce1e6");
gradOpalo.addColorStop(1, "#1e6b7b");
ctx.fillStyle = gradOpalo;
ctx.strokeStyle = "#ffd166";
ctx.lineWidth = 2.5;
ctx.beginPath();
ctx.ellipse(0, 0, 20, 26, 0, 0, Math.PI * 2);
ctx.fill();
ctx.stroke();
ctx.restore();
// 7. Objetos que caen del cielo (Ofrendas Doradas y Rocas)
for (let i = objetosCielo.length - 1; i >= 0; i--) {
let ob = objetosCielo[i];
if (juegoCorriendo) ob.y += ob.vy;
if (ob.y > cvs.height + 30) {
objetosCielo.splice(i, 1);
continue;
}
if (ob.tipo === "ofrenda") {
ctx.save();
ctx.shadowBlur = 16;
ctx.shadowColor = "#ffd166";
ctx.fillStyle = "#ffd166";
ctx.beginPath(); ctx.arc(ob.x, ob.y, ob.r, 0, Math.PI * 2); ctx.fill();
ctx.fillStyle = "#fff8eb";
ctx.beginPath(); ctx.arc(ob.x, ob.y, 6, 0, Math.PI * 2); ctx.fill();
ctx.restore();
} else {
ctx.save();
ctx.shadowBlur = 14;
ctx.shadowColor = "#ff4d6d";
ctx.fillStyle = "#2b0d14";
ctx.strokeStyle = "#ff4d6d";
ctx.lineWidth = 2;
ctx.beginPath(); ctx.arc(ob.x, ob.y, ob.r, 0, Math.PI * 2); ctx.fill(); ctx.stroke();
ctx.restore();
}
// Colision con el Huevo de Opalo
if (juegoCorriendo && Math.hypot(ob.x - hx, ob.y - hy) <= ob.r + 22) {
if (ob.tipo === "ofrenda") {
tocarSonido('orbe');
lanzarParticulas(ob.x, ob.y, "#ffd166");
ofrendasRecogidas++;
puntos += 10;
hudPts.textContent = puntos;
energiaOpal = Math.min(100, energiaOpal + 20);
} else {
tocarSonido('err');
lanzarParticulas(ob.x, ob.y, "#ff4d6d");
hvx += (hx > ob.x ? 4.5 : -4.5); // Empuja el huevo
escenario.classList.add("flash-dano");
setTimeout(() => escenario.classList.remove("flash-dano"), 300);
}
objetosCielo.splice(i, 1);
}
}
// 8. Barra HUD integrada en el lienzo (Energia y Ofrendas)
ctx.fillStyle = "rgba(20, 9, 4, 0.85)";
ctx.strokeStyle = "#9c6631";
ctx.lineWidth = 1.5;
ctx.fillRect(24, 22, 240, 26);
ctx.strokeRect(24, 22, 240, 26);
ctx.fillStyle = "#5ce1e6";
ctx.fillRect(28, 26, (energiaOpal / 100) * 232, 18);
ctx.fillStyle = "#ffffff";
ctx.font = "bold 11px 'Cinzel', serif";
ctx.textAlign = "left";
ctx.fillText("DESTELLO DE OPALO: " + Math.floor(energiaOpal) + "%", 34, 39);
ctx.fillStyle = "#ffd166";
ctx.textAlign = "right";
ctx.fillText("OFRENDAS PARA SELLO: " + ofrendasRecogidas + " / 3", cvs.width - 28, 39);
// 9. Particulas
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
btnIniciar.onclick = iniciarHuevo;
btnInstrucciones.onclick = () => {
tocarSonido('orbe');
juegoCorriendo = false;
pantInicio.style.display = "flex";
};
btnCentrar.onclick = () => {
tocarSonido('orbe');
if (juegoCorriendo) {
hvx = 0;
targetAngulo = 0;
}
};
btnMapa.textContent = "VOLVER A JUEGOS";
btnMapa.onclick = () => {
location.href = '../tarjetas_juegos/sierra_norte.php';
};
loopJuego();
animarFondo();
</script>
</body>
</html>
