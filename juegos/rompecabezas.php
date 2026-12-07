<?php
session_start();
$nombre_alumno = isset($_SESSION['alumno_nombre']) ? $_SESSION['alumno_nombre'] : "Explorador";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>El Lirio de Donaji - Rompecabezas Sagrado</title>
    <link rel="preconnect" href="https://googleapis.com">
    <link rel="preconnect" href="https://gstatic.com" crossorigin>
    <link href="https://googleapis.com" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            background-color: #160903;
            background-image:
                radial-gradient(circle at 50% 10%, rgba(16, 185, 129, 0.14) 0%, transparent 45%),
                radial-gradient(circle at 50% 0%, #381809 0%, #170903 65%, #0c0401 100%);
            color: #f3e5d8;
            font-family: 'Montserrat', sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: space-between;
            padding: 16px 24px;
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

        .header-donaji {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 1120px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 20px;
            background: linear-gradient(90deg, rgba(38, 17, 7, 0.92) 0%, rgba(22, 9, 3, 0.95) 100%);
            border: 1.5px solid #9c6631;
            border-radius: 14px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.8), inset 0 0 20px rgba(255, 209, 102, 0.08);
            flex-wrap: wrap;
            gap: 12px;
        }

        .titulo-donaji {
            font-family: 'Cinzel', serif;
            color: #ffd166;
            font-size: 22px;
            font-weight: 800;
            letter-spacing: 2.5px;
            text-transform: uppercase;
            text-shadow: 0 2px 12px rgba(255, 209, 102, 0.35);
        }

        .sub-donaji {
            font-size: 12px;
            color: #6ee7b7;
            font-weight: 600;
        }

        .stats-donaji {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .pildora-stat {
            background: #120602;
            border: 1px solid #8c5828;
            border-radius: 8px;
            padding: 6px 14px;
            font-family: 'Cinzel', serif;
            font-size: 12px;
            font-weight: 700;
            color: #ffd166;
        }

        .escenario-donaji {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 1120px;
            display: grid;
            grid-template-columns: 1.05fr 1.25fr;
            gap: 22px;
            margin: 12px 0;
            align-items: start;
        }

        @media (max-width: 920px) {
            .escenario-donaji { grid-template-columns: 1fr; }
        }

        .panel-oraculo-baul {
            background: linear-gradient(180deg, rgba(36, 16, 6, 0.94) 0%, rgba(18, 8, 3, 0.97) 100%);
            border: 1.5px solid #9c6631;
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 18px 45px rgba(0, 0, 0, 0.85);
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .etiqueta-seccion {
            font-family: 'Cinzel', serif;
            color: #e6b873;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 2.5px;
            text-transform: uppercase;
        }

        #txt-preg {
            font-family: 'Cinzel', serif;
            color: #fff3d6;
            font-size: 16px;
            font-weight: 700;
            line-height: 1.45;
            min-height: 46px;
        }

        .opciones {
            display: flex;
            flex-direction: column;
            gap: 9px;
        }

        .btn-magico {
            position: relative;
            overflow: hidden;
            font-family: 'Montserrat', sans-serif;
            padding: 11px 16px;
            font-size: 13.5px;
            font-weight: 600;
            cursor: pointer;
            border: 1.5px solid #b87a3d;
            border-radius: 10px;
            background: linear-gradient(180deg, #4a220c 0%, #2b1306 100%);
            color: #f3e5d8;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.55);
            transition: all 0.22s ease;
            text-align: left;
        }

        .btn-magico::before {
            content: "";
            position: absolute;
            top: 0;
            left: -120%;
            width: 80%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 209, 102, 0.35), transparent);
            transform: skewX(-25deg);
            transition: left 0.5s ease;
        }

        .btn-magico:hover::before {
            left: 140%;
        }

        .btn-magico:hover {
            border-color: #ffd166;
            color: #ffffff;
            background: linear-gradient(180deg, #663012 0%, #3d1b09 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(255, 209, 102, 0.3);
        }

        .btn-magico.bien {
            background: linear-gradient(180deg, #065f46 0%, #064e3b 100%) !important;
            border-color: #6ee7b7 !important;
            color: #ecfdf5 !important;
            box-shadow: 0 0 22px rgba(52, 211, 153, 0.6) !important;
        }

        .btn-magico.mal {
            background: linear-gradient(180deg, #881337 0%, #4c0519 100%) !important;
            border-color: #fb7185 !important;
            color: #fff1f2 !important;
            box-shadow: 0 0 18px rgba(244, 63, 94, 0.5) !important;
        }

        .caja-baul-titulo {
            font-family: 'Cinzel', serif;
            font-size: 13px;
            color: #ffd166;
            letter-spacing: 1.5px;
            border-top: 1px solid rgba(156, 102, 49, 0.35);
            padding-top: 12px;
        }

        #baul {
            background: rgba(14, 6, 2, 0.85);
            border: 1.5px dashed #b87a3d;
            min-height: 165px;
            max-height: 210px;
            overflow-y: auto;
            padding: 10px;
            border-radius: 12px;
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
            align-content: flex-start;
            justify-content: center;
            box-shadow: inset 0 6px 16px rgba(0, 0, 0, 0.85);
        }

        .panel-tablero {
            background: linear-gradient(180deg, rgba(36, 16, 6, 0.94) 0%, rgba(18, 8, 3, 0.97) 100%);
            border: 1.5px solid #9c6631;
            border-radius: 16px;
            padding: 18px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 12px;
            box-shadow: 0 18px 45px rgba(0, 0, 0, 0.85), 0 0 35px rgba(255, 209, 102, 0.1);
        }

        .tablero {
            display: grid;
            grid-template-columns: repeat(5, 74px);
            gap: 3px;
            background: #120602;
            padding: 8px;
            width: 398px;
            height: 398px;
            border-radius: 16px;
            border: 2px solid #d4954a;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.9), inset 0 0 25px rgba(255, 209, 102, 0.15);
            position: relative;
        }

        .casilla {
            background: radial-gradient(circle, rgba(58, 28, 12, 0.55) 0%, rgba(22, 9, 3, 0.85) 100%);
            border: 1px solid rgba(230, 184, 115, 0.25);
            border-radius: 6px;
            width: 74px;
            height: 74px;
            box-shadow: inset 0 2px 6px rgba(0, 0, 0, 0.7);
            transition: all 0.25s ease;
            position: relative;
            overflow: hidden;
        }

        .casilla:hover {
            background: rgba(255, 209, 102, 0.18);
            border-color: #ffd166;
            box-shadow: 0 0 14px rgba(255, 209, 102, 0.45);
        }

        .casilla-activa {
            background: rgba(110, 231, 183, 0.28) !important;
            border: 2px dashed #6ee7b7 !important;
            transform: scale(1.06);
            box-shadow: 0 0 18px rgba(110, 231, 183, 0.6) !important;
        }

        .pieza {
            width: 74px;
            height: 74px;
            cursor: grab;
            border-radius: 6px;
            object-fit: cover;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.6);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        #baul .pieza {
            width: 58px;
            height: 58px;
            border: 1px solid #d4954a;
        }

        #baul .pieza:hover {
            transform: scale(1.1);
            border-color: #ffd166;
            box-shadow: 0 0 15px rgba(255, 209, 102, 0.6);
        }

        .pieza-encajada {
            animation: destelloLirio 0.6s ease;
            border-radius: 4px;
        }

        @keyframes destelloLirio {
            0% { transform: scale(1.18); filter: brightness(1.8); box-shadow: 0 0 25px #6ee7b7; }
            100% { transform: scale(1); filter: brightness(1); }
        }

        .letrero {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            display: none;
            z-index: 100;
            pointer-events: none;
        }

        .letrero img {
            max-width: 280px;
            border-radius: 18px;

border: 2px solid #ffd166;
box-shadow: 0 20px 50px rgba(0, 0, 0, 0.9), 0 0 30px rgba(255, 209, 102, 0.4);
}
.footer-donaji {
position: relative;
z-index: 2;
width: 100%;
max-width: 1120px;
display: flex;
justify-content: space-between;
align-items: center;
padding-top: 6px;
flex-wrap: wrap;
gap: 12px;
}
.btn-region {
position: relative;
overflow: hidden;
background: linear-gradient(180deg, #4a220c 0%, #331607 100%);
border: 1.5px solid #b87a3d;
border-radius: 8px;
color: #f3e5d8;
font-family: 'Cinzel', serif;
font-size: 12px;
font-weight: 700;
letter-spacing: 2px;
text-transform: uppercase;
padding: 11px 24px;
cursor: pointer;
transition: all 0.22s ease;
box-shadow: 0 4px 14px rgba(0, 0, 0, 0.6);
}
.btn-region:hover {
border-color: #ffd166;
color: #ffd166;
transform: translateY(-2px);
box-shadow: 0 6px 22px rgba(255, 209, 102, 0.35);
}
.modal-oculto {
position: fixed;
inset: 0;
background: rgba(14, 6, 2, 0.94);
backdrop-filter: blur(7px);
display: flex;
justify-content: center;
align-items: center;
z-index: 9999;
opacity: 0;
pointer-events: none;
transition: opacity 0.45s ease;
}
.modal-oculto.mostrar {
opacity: 1;
pointer-events: auto;
}
.tarjeta-victoria {
background: radial-gradient(circle at top, #331608 0%, #140702 100%);
border: 2px solid #ffd166;
border-radius: 22px;
padding: 36px 32px;
text-align: center;
max-width: 500px;
width: 90%;
box-shadow: 0 25px 75px rgba(0, 0, 0, 0.95), 0 0 45px rgba(110, 231, 183, 0.25);
transform: scale(0.85);
transition: transform 0.45s cubic-bezier(0.175, 0.885, 0.32, 1.275);
}
.modal-oculto.mostrar .tarjeta-victoria {
transform: scale(1);
}
.tarjeta-victoria h2 {
font-family: 'Cinzel', serif;
color: #ffd166;
font-size: 26px;
letter-spacing: 2px;
margin-bottom: 12px;
}
.tarjeta-victoria p {
color: #e8dccf;
font-size: 14.5px;
line-height: 1.6;
margin-bottom: 24px;
}
.botones-victoria {
display: flex;
flex-direction: column;
gap: 10px;
}
</style>
</head>
<body>
<script>
const alumnoActual = "<?php echo htmlspecialchars($nombre_alumno); ?>";
function crearEl(tag, clase, texto, padre) {
const el = document.createElement(tag);
if (clase) el.className = clase;
if (texto !== undefined && texto !== null) el.textContent = texto;
if (padre) padre.appendChild(el);
return el;
}
const pFondo = crearEl("canvas", "", null, document.body);
pFondo.id = "chispas-canvas";
// Letreros de feedback
const divOk = crearEl("div", "letrero", null, document.body);
divOk.id = "ok";
const imgOk = crearEl("img", "", null, divOk);
imgOk.src = "../correcta.png";
const divNo = crearEl("div", "letrero", null, document.body);
divNo.id = "no";
const imgNo = crearEl("img", "", null, divNo);
imgNo.src = "../incorrecta.png";
// Encabezado
const header = crearEl("div", "header-donaji", null, document.body);
const titBox = crearEl("div", "", null, header);
crearEl("h1", "titulo-donaji", "EL LIRIO DE DONAJI", titBox);
crearEl("p", "sub-donaji", "Valles Centrales - Rompecabezas Sagrado de la Princesa Zapoteca", titBox);
const statsBox = crearEl("div", "stats-donaji", null, header);
crearEl("div", "pildora-stat", "GUARDIAN: " + alumnoActual.toUpperCase(), statsBox);
const pilPiezas = crearEl("div", "pildora-stat", "RELIQUIAS: ", statsBox);
const hudPiezas = crearEl("span", "", "0", pilPiezas);
hudPiezas.id = "hud-piezas";
pilPiezas.appendChild(document.createTextNode(" / 25"));
// Escenario principal
const escenario = crearEl("div", "escenario-donaji", null, document.body);
// Columna izquierda: Oraculo + Baul
const panelIzq = crearEl("div", "panel-oraculo-baul", null, escenario);
crearEl("span", "etiqueta-seccion", "Oraculo de Zaachila", panelIzq);
const txtPreg = crearEl("h2", "", "Invocando la sabiduria de Donaji...", panelIzq);
txtPreg.id = "txt-preg";
const boxOpc = crearEl("div", "opciones", null, panelIzq);
boxOpc.id = "box-opc";
crearEl("div", "caja-baul-titulo", "BAUL DE FRAGMENTOS SAGRADOS (ARRASTRA AL TABLERO)", panelIzq);
const baul = crearEl("div", "", null, panelIzq);
baul.id = "baul";
baul.ondragover = e => e.preventDefault();
baul.ondrop = drop;
// Columna derecha: Tablero
const panelDer = crearEl("div", "panel-tablero", null, escenario);
crearEl("span", "etiqueta-seccion", "Lienzo del Lirio del Atoyac", panelDer);
const tablero = crearEl("div", "tablero", null, panelDer);
tablero.id = "tab-pro";
// Footer
const footer = crearEl("div", "footer-donaji", null, document.body);
const spanTip = crearEl("span", "", "Responde cada enigma para liberar fragmentos y arrastralos a su casilla en el tablero.", footer);
spanTip.style.fontSize = "12.5px";
spanTip.style.color = "#d6c3b0";
const btnSalir = crearEl("button", "btn-region", "VOLVER A JUEGOS", footer);
btnSalir.onclick = () => { window.location.href = "../tarjetas_juegos/valles_centrales.php"; };
// Modal Victoria
const modalWin = crearEl("div", "modal-oculto", null, document.body);
modalWin.id = "pantalla-ganador";
const cardWin = crearEl("div", "tarjeta-victoria", null, modalWin);
const etqWin = crearEl("span", "etiqueta-seccion", "Leyenda Completada", cardWin);
etqWin.style.color = "#6ee7b7";
etqWin.style.display = "block";
etqWin.style.marginBottom = "6px";
crearEl("h2", "", "EL LIRIO HA FLORECIDO", cardWin);
crearEl("p", "", "Excelente trabajo, " + alumnoActual + ". Has respondido los enigmas zapotecos y restaurado por completo el retrato sagrado de la Princesa Donaji.", cardWin);
const btnsWin = crearEl("div", "botones-victoria", null, cardWin);
const btnVolver = crearEl("button", "btn-region", "VOLVER A LOS JUEGOS", btnsWin);
btnVolver.onclick = () => { window.location.href = "../tarjetas_juegos/valles_centrales.php"; };
const btnReiniciar = crearEl("button", "btn-region", "ARMAR DE NUEVO", btnsWin);
btnReiniciar.onclick = () => { window.location.reload(); };
// Sonidos suaves
function tocarSonido(tipo) {
try {
const ac = new (window.AudioContext || window.webkitAudioContext)();
const osc = ac.createOscillator();
const gain = ac.createGain();
osc.connect(gain);
gain.connect(ac.destination);
if (tipo === 'pieza') {
osc.type = 'sine';
osc.frequency.setValueAtTime(587.33, ac.currentTime);
osc.frequency.exponentialRampToValueAtTime(880, ac.currentTime + 0.14);
gain.gain.setValueAtTime(0.09, ac.currentTime);
gain.gain.exponentialRampToValueAtTime(0.001, ac.currentTime + 0.15);
osc.start(); osc.stop(ac.currentTime + 0.15);
} else if (tipo === 'ok') {
osc.type = 'sine';
osc.frequency.setValueAtTime(523.25, ac.currentTime);
osc.frequency.setValueAtTime(659.25, ac.currentTime + 0.1);
gain.gain.setValueAtTime(0.1, ac.currentTime);
gain.gain.exponentialRampToValueAtTime(0.001, ac.currentTime + 0.28);
osc.start(); osc.stop(ac.currentTime + 0.28);
} else {
osc.type = 'sawtooth';
osc.frequency.setValueAtTime(150, ac.currentTime);
osc.frequency.linearRampToValueAtTime(75, ac.currentTime + 0.25);
gain.gain.setValueAtTime(0.09, ac.currentTime);
gain.gain.exponentialRampToValueAtTime(0.001, ac.currentTime + 0.26);
osc.start(); osc.stop(ac.currentTime + 0.26);
}
} catch (e) {}
}
function lanzarChispasBoton(btn) {
const rect = btn.getBoundingClientRect();
for (let i = 0; i < 12; i++) {
const chispa = document.createElement("div");
chispa.style.position = "fixed";
chispa.style.left = (rect.left + rect.width / 2) + "px";
chispa.style.top = (rect.top + rect.height / 2) + "px";
chispa.style.width = "6px";
chispa.style.height = "6px";
chispa.style.borderRadius = "50%";
chispa.style.background = "#ffd166";
chispa.style.boxShadow = "0 0 10px #ffd166";
chispa.style.pointerEvents = "none";
chispa.style.zIndex = "100";
chispa.style.transition = "all 0.5s ease-out";
document.body.appendChild(chispa);
const ang = (Math.PI * 2 * i) / 12;
const dist = 30 + Math.random() * 25;
requestAnimationFrame(() => {
chispa.style.transform = "translate(" + (Math.cos(ang) * dist) + "px, " + (Math.sin(ang) * dist) + "px) scale(0)";
chispa.style.opacity = "0";
});
setTimeout(() => chispa.remove(), 510);
}
}
const bancoPreguntas = [
{ q: "Quien era la valiente princesa zapoteca que se convirtio en lirio?", o: ["Donaji", "La Llorona", "Mayahuel"], c: 0 },
{ q: "De que region de Oaxaca es originaria esta mistica leyenda?", o: ["La Costa", "El Istmo", "Valles Centrales"], c: 2 },
{ q: "Que flor nacio donde enterraron la cabeza de la princesa?", o: ["Un Lirio Silvestre", "Un Cempasuchil", "Una Rosa"], c: 0 },
{ q: "Con que pueblo guerrero se enfrentaron los Zapotecas?", o: ["Los Mixtecas", "Los Aztecas", "Los Mayas"], c: 0 },
{ q: "Que rio oaxaqueno fue testigo de las batallas?", o: ["Rio Papaloapan", "Rio Atoyac", "Rio Verde"], c: 1 },
{ q: "Quien era el principe mixteco del que se enamoro Donaji?", o: ["Principe Nucano", "Cosijopi", "Ocho Venado"], c: 0 },
{ q: "Como se llamaba el rey zapoteca, padre de Donaji?", o: ["Cocijoeza", "Condoy", "Nucano"], c: 0 },
{ q: "Que significa el nombre de la Princesa Donaji?", o: ["Flor de oro", "Alma valiosa", "Lirio del rio"], c: 1 },
{ q: "En que antiguo escudo oaxaqueno aparece hoy la cabeza de Donaji?", o: ["Escudo de Oaxaca de Juarez", "Escudo de Mitla", "Escudo de Monte Alban"], c: 0 },
{ q: "Que ciudad prehispanica defendio el Principe Nucano?", o: ["Monte Alban", "Zaachila", "Cuilapam"], c: 2 },
{ q: "Por que Donaji fue llevada como rehen por los mixtecas?", o: ["Para asegurar la paz", "Para una fiesta", "Para que fuera reina"], c: 0 },
{ q: "Que ciudad zapoteca era el hogar principal de la familia de Donaji?", o: ["Mitla", "Zaachila", "Yagul"], c: 1 },
{ q: "En que epoca del ano se presenta el ballet de Donaji en Oaxaca?", o: ["En Navidad", "En la Guelaguetza", "En Dia de Muertos"], c: 1 },
{ q: "Quien descubrio el lirio intacto con la cabeza de Donaji en el río?", o: ["Un tlacuache", "Un pastor", "Un guerrero mixteca"], c: 1 },
{ q: "Que causo que los mixtecas sacrificaran a la princesa?", o: ["Aviso a los zapotecas", "Se escapo de noche", "No quiso casarse"], c: 0 },
{ q: "Donde descansan actualmente los restos de Donaji y Nucano?", o: ["En el Templo de Cuilapam", "En Monte Alban", "En la Catedral de Oaxaca"], c: 0 },
{ q: "Que deidad zapoteca predijo un destino tragico en el nacimiento de Donaji?", o: ["Los sacerdotes de Mitla", "El Dios Pitao", "Un anciano sabio"], c: 0 },
{ q: "Que animal sagrado cuidaba el entorno espiritual de la princesa?", o: ["Un jaguar", "Un aguila", "Un colibri"], c: 0 }
];
let preguntasDisponibles = [...bancoPreguntas];
let piezas = Array.from({length: 25}, (_, i) => (i + 1).toString());
let preg;
for (let i = 1; i <= 25; i++) {
const c = document.createElement('div');
c.className = 'casilla';
c.dataset.p = i;
c.id = 'casilla-' + i;
c.addEventListener('dragenter', e => e.target.classList.add('casilla-activa'));
c.addEventListener('dragleave', e => e.target.classList.remove('casilla-activa'));
c.addEventListener('dragover', e => e.preventDefault());
c.addEventListener('drop', drop);
tablero.appendChild(c);
}
window.onload = () => {
setTimeout(next, 900);
};
function next() {
if (!piezas.length) {
txtPreg.textContent = "Has liberado todos los fragmentos, " + alumnoActual + ". Completa el lienzo.";
boxOpc.innerHTML = "";
return;
}
if (preguntasDisponibles.length === 0) preguntasDisponibles = [...bancoPreguntas];
let idx = Math.floor(Math.random() * preguntasDisponibles.length);
preg = preguntasDisponibles.splice(idx, 1)[0];
txtPreg.textContent = preg.q;
boxOpc.innerHTML = "";
preg.o.forEach((opc, i) => {
const b = document.createElement('button');
b.className = 'btn-magico';
b.textContent = opc;
b.onclick = () => {
lanzarChispasBoton(b);
document.querySelectorAll('.opciones button').forEach(btn => btn.style.pointerEvents = 'none');
if (i === preg.c) {
tocarSonido('ok');
b.classList.add('bien');
let idxPz = Math.floor(Math.random() * piezas.length);
let pz = piezas.splice(idxPz, 1)[0];
let img = document.createElement('img');
img.src = '../img_rompecabezas/' + pz + '.jpg';
img.id = 'p-' + pz;
img.className = 'pieza';
img.draggable = true;
img.dataset.p = pz;
img.ondragstart = dt => dt.dataTransfer.setData("text", dt.target.id);
baul.appendChild(img);
} else {
tocarSonido('err');
b.classList.add('mal');
document.querySelectorAll('.opciones button')[preg.c].classList.add('bien');
flash('no');
}
setTimeout(next, 1300);
};
boxOpc.appendChild(b);
});
}
function flash(id) {
let el = document.getElementById(id);
el.style.display = 'block';
setTimeout(() => el.style.display = 'none', 1000);
}
function drop(e) {
e.preventDefault();
let img = document.getElementById(e.dataTransfer.getData("text"));
let d = e.target;
if (!img || !d) return;
if (d.classList.contains('casilla')) d.classList.remove('casilla-activa');
if (d.classList.contains('casilla') && d.dataset.p === img.dataset.p) {
d.appendChild(img);
img.draggable = false;
img.classList.add('pieza-encajada');
tocarSonido('pieza');
const colocadas = document.querySelectorAll('.casilla .pieza').length;
hudPiezas.textContent = colocadas;
if (colocadas === 25) {
tocarSonido('ok');
setTimeout(() => {
modalWin.classList.add('mostrar');
}, 500);
}
}
}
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
animarFondo();
</script>
</body>
</html>
