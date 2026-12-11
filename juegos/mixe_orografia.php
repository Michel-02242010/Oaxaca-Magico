<?php
session_start();
$nombre = isset($_SESSION['alumno_nombre']) ? $_SESSION['alumno_nombre'] : "Explorador";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>El Despertar del Zempoaltepetl - Rey Condoy</title>
    <link rel="preconnect" href="https://googleapis.com">
    <link rel="preconnect" href="https://gstatic.com" crossorigin>
    <link href="https://googleapis.com" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            background-color: #070b14;
            background-image: 
                radial-gradient(circle at 20% 15%, rgba(16, 185, 129, 0.18) 0%, transparent 45%),
                radial-gradient(circle at 80% 20%, rgba(139, 92, 246, 0.18) 0%, transparent 45%),
                radial-gradient(circle at 50% 85%, #1e130c 0%, #060911 100%);
            color: #f3e8d8;
            font-family: 'Montserrat', sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: space-between;
            padding: 12px 22px;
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

        /* BARRA SUPERIOR MÍSTICA */
        .top-bar {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 1180px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 16px;
            background: linear-gradient(90deg, rgba(13, 22, 38, 0.85) 0%, rgba(28, 18, 12, 0.85) 100%);
            border: 1px solid rgba(255, 209, 102, 0.35);
            border-radius: 14px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.7), inset 0 0 20px rgba(16, 185, 129, 0.1);
            flex-wrap: wrap;
            gap: 10px;
        }

        .titulo-top {
            font-family: 'Cinzel Decorative', serif;
            background: linear-gradient(180deg, #fff3b0 0%, #ffd166 50%, #d4954a 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: 900;
            letter-spacing: 2.5px;
            text-transform: uppercase;
            font-size: 22px;
            filter: drop-shadow(0 2px 10px rgba(255, 209, 102, 0.4));
        }

        .subtitulo-top {
            font-size: 11.5px;
            color: #6ee7b7;
            letter-spacing: 0.8px;
            font-weight: 600;
        }

        .stats-grupo {
            display: flex;
            gap: 9px;
            flex-wrap: wrap;
        }

        .stat-pill {
            background: rgba(11, 18, 30, 0.9);
            border: 1px solid #b8864b;
            color: #ffd166;
            padding: 6px 13px;
            border-radius: 20px;
            font-weight: 700;
            font-size: 11.5px;
            letter-spacing: 0.5px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.6), inset 0 0 10px rgba(255, 209, 102, 0.12);
        }

        .stat-opalo {
            border-color: #34d399;
            color: #6ee7b7;
            box-shadow: 0 0 15px rgba(52, 211, 153, 0.25);
        }

        /* ESCENARIO MÁGICO */
        .escenario-amplio {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 1180px;
            height: 480px;
            margin: 8px 0;
            border-radius: 18px;
            overflow: hidden;
            border: 2px solid #d4954a;
            box-shadow: 0 25px 70px rgba(0, 0, 0, 0.95), 0 0 40px rgba(52, 211, 153, 0.18);
            background: #070b14;
            transition: all 0.4s ease;
        }

        .escenario-furia {
            border-color: #34d399 !important;
            box-shadow: 0 0 55px rgba(52, 211, 153, 0.7), inset 0 0 30px rgba(52, 211, 153, 0.4) !important;
        }

        canvas#canvasOrografia {
            width: 100%;
            height: 100%;
            display: block;
            cursor: crosshair;
            touch-action: none;
        }

        /* RELIQUIAS DE PODER (BOTONES MÁGICOS) */
        .barra-poderes {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 1180px;
            display: flex;
            justify-content: center;
            gap: 16px;
            flex-wrap: wrap;
            margin-bottom: 4px;
        }

        .btn-reliquia {
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 20px;
            background: linear-gradient(145deg, #1b2838 0%, #0f172a 100%);
            border: 1.5px solid #34d399;
            border-radius: 12px;
            color: #f3e8d8;
            font-family: 'Cinzel', serif;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 1px;
            cursor: pointer;
            transition: all 0.25s cubic-bezier(0.2, 0.8, 0.2, 1);
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.7), 0 0 15px rgba(52, 211, 153, 0.2);
        }

        .btn-reliquia::before {
            content: "";
            position: absolute;
            top: 0; left: -100%;
            width: 100%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(110, 231, 183, 0.25), transparent);
            transition: 0.5s;
        }

        .btn-reliquia:hover:not(:disabled)::before {
            left: 100%;
        }

        .btn-reliquia:hover:not(:disabled) {
            transform: translateY(-3px) scale(1.02);
            border-color: #ffd166;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.85), 0 0 25px rgba(255, 209, 102, 0.45);
        }

        .btn-reliquia:disabled {
            opacity: 0.4;
            filter: grayscale(0.8);
            cursor: not-allowed;
        }

        .gema-tecla {
            background: radial-gradient(circle, #6ee7b7 0%, #059669 100%);
            color: #041f15;
            width: 22px;
            height: 22px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            font-family: 'Montserrat', sans-serif;
            font-weight: 900;
            font-size: 11px;
            box-shadow: 0 0 10px #34d399;
        }

        .costo-opalo {
            font-family: 'Montserrat', sans-serif;
            color: #ffd166;
            font-size: 10.5px;
            font-weight: 700;
        }

        /* MODALES CÓDICE ENCANTADO */
        .pantalla-overlay {
            position: fixed;
            inset: 0;
            background: rgba(5, 8, 16, 0.92);
            backdrop-filter: blur(10px);
            z-index: 50;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 20px;
            text-align: center;
            animation: aparecer 0.4s ease;
        }

        .modal-codice-magico {
            position: relative;
            background: radial-gradient(circle at top, #182338 0%, #0b101d 100%);
            border: 2px solid #d4954a;
            border-radius: 22px;
            padding: 26px 34px;
            max-width: 840px;
            width: 100%;
            box-shadow: 0 30px 90px rgba(0, 0, 0, 0.95), 0 0 50px rgba(52, 211, 153, 0.2);
        }

        .etiqueta-codice {
            font-family: 'Cinzel', serif;
            font-size: 11px;
            letter-spacing: 3px;
            color: #6ee7b7;
            text-transform: uppercase;
            margin-bottom: 6px;
            display: block;
            font-weight: 700;
        }

        .box-titulo {
            font-family: 'Cinzel Decorative', serif;
            background: linear-gradient(180deg, #fff3b0 0%, #ffd166 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-size: 24px;
            font-weight: 900;
            letter-spacing: 2px;
            margin-bottom: 8px;
        }

        .box-texto {
            color: #cbd5e1;
            font-size: 13.5px;
            line-height: 1.5;
            margin-bottom: 14px;
        }

        /* DIORAMA MÁGICO EN INSTRUCCIONES */
        .diorama-magico {
            width: 100%;
            height: 115px;
            background: linear-gradient(180deg, #090d1a 0%, #16243b 75%, #2b180d 75%, #170c06 100%);
            border: 1.5px solid #34d399;
            border-radius: 14px;
            margin-bottom: 16px;
            position: relative;
            overflow: hidden;
            box-shadow: inset 0 0 25px rgba(52, 211, 153, 0.25);
        }

        .luna-demo {
            position: absolute;
            top: 14px;
            left: 18%;
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: radial-gradient(circle, #fef08a 0%, #f59e0b 100%);
            box-shadow: 0 0 25px #fde047;
        }

        .cumbre-demo {
            position: absolute;
            bottom: 28px;
            left: 42%;
            width: 0;
            height: 0;
            border-left: 65px solid transparent;
            border-right: 65px solid transparent;
            border-bottom: 72px solid #b87a3d;
            filter: drop-shadow(0 -4px 12px rgba(52, 211, 153, 0.8));
            transform-origin: bottom center;
            animation: brotarCumbre 3.2s infinite ease-in-out;
        }

.serpiente-demo {
position: absolute;
top: 22px;
right: 25%;
padding: 3px 12px;
background: rgba(16, 185, 129, 0.25);
border: 1px solid #6ee7b7;
border-radius: 20px;
color: #6ee7b7;
font-family: 'Cinzel', serif;
font-size: 10px;
font-weight: 800;
box-shadow: 0 0 15px rgba(110, 231, 183, 0.5);
animation: flotarEspiritu 2.5s infinite ease-in-out;
}
@keyframes brotarCumbre {
0%, 100% { transform: scaleY(0.15); }
45%, 80% { transform: scaleY(1); }
}
@keyframes flotarEspiritu {
0%, 100% { transform: translateY(0px); }
50% { transform: translateY(-7px); }
}
.grid-reglas {
display: grid;
grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
gap: 10px;
text-align: left;
margin-bottom: 20px;
}
.tarjeta-regla {
background: rgba(15, 23, 42, 0.85);
border: 1px solid rgba(212, 149, 74, 0.4);
border-left: 4px solid #34d399;
border-radius: 10px;
padding: 10px 14px;
font-size: 12px;
color: #e2e8f0;
line-height: 1.45;
}
.tarjeta-regla strong {
color: #ffd166;
font-family: 'Cinzel', serif;
display: block;
margin-bottom: 2px;
}
/* BOTONES DE ACCIÓN PRINCIPAL */
.btn-magico {
position: relative;
overflow: hidden;
padding: 14px 32px;
font-family: 'Cinzel', serif;
font-size: 13px;
font-weight: 800;
letter-spacing: 1.8px;
text-transform: uppercase;
background: linear-gradient(135deg, #065f46 0%, #047857 50%, #064e3b 100%);
color: #ecfdf5;
border: 1.5px solid #6ee7b7;
border-radius: 10px;
cursor: pointer;
transition: all 0.25s ease;
box-shadow: 0 6px 20px rgba(0, 0, 0, 0.7), 0 0 20px rgba(52, 211, 153, 0.4);
}
.btn-magico:hover {
transform: translateY(-2px) scale(1.03);
background: linear-gradient(135deg, #059669 0%, #10b981 100%);
border-color: #ffd166;
box-shadow: 0 10px 28px rgba(0, 0, 0, 0.85), 0 0 30px rgba(110, 231, 183, 0.75);
}
.btn-opcion-trivia {
padding: 14px 24px;
font-family: 'Montserrat', sans-serif;
font-size: 13.5px;
font-weight: 600;
background: linear-gradient(180deg, #1e293b 0%, #0f172a 100%);
color: #f8fafc;
border: 1.5px solid #d4954a;
border-radius: 10px;
cursor: pointer;
transition: all 0.2s ease;
}
.btn-opcion-trivia:hover {
border-color: #6ee7b7;
background: linear-gradient(180deg, #064e3b 0%, #022c22 100%);
transform: translateY(-2px);
box-shadow: 0 0 20px rgba(52, 211, 153, 0.4);
}
.pregunta-modal {
font-size: 17px;
font-weight: 600;
color: #ffffff;
line-height: 1.5;
margin: 14px 0 20px 0;
}
.opciones-stack {
display: flex;
flex-direction: column;
gap: 12px;
}
.caja-dato-curioso {
background: rgba(15, 23, 42, 0.9);
border: 1px solid #34d399;
border-left: 4px solid #ffd166;
border-radius: 10px;
padding: 16px 20px;
margin: 16px 0 22px 0;
font-size: 14px;
color: #e2e8f0;
text-align: left;
line-height: 1.6;
}
.footer-acciones {
position: relative;
z-index: 2;
width: 100%;
max-width: 1180px;
display: flex;
justify-content: space-between;
align-items: center;
padding-top: 4px;
flex-wrap: wrap;
gap: 10px;
}
.tip-control {
font-size: 12px;
color: #94a3b8;
}
.btn-secundario {
background: rgba(15, 23, 42, 0.9);
border: 1px solid #b8864b;
color: #ffd166;
padding: 8px 16px;
border-radius: 8px;
font-family: 'Cinzel', serif;
font-size: 11px;
font-weight: 700;
cursor: pointer;
transition: all 0.2s ease;
}
.btn-secundario:hover {
border-color: #6ee7b7;
color: #6ee7b7;
box-shadow: 0 0 15px rgba(52, 211, 153, 0.3);
}
@keyframes aparecer {
from { opacity: 0; transform: scale(0.95); }
to { opacity: 1; transform: scale(1); }
}
</style>
</head>
<body>
    <div id="datos-sesion" data-nombre="<?php echo htmlspecialchars($nombre); ?>" style="display:none;"></div>
<script>
const nombreJugador = document.getElementById("datos-sesion").dataset.nombre;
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
crearEl("h1", "titulo-top", "EL DESPERTAR DEL ZEMPOALTEPETL", tituloGrupo);
crearEl("p", "subtitulo-top", "Magia Telurica del Rey Condoy y la Serpiente de Nube", tituloGrupo);

const statsGrupo = crearEl("div", "stats-grupo", null, topBar);
crearEl("span", "stat-pill", "Guardian: " + nombreJugador, statsGrupo);

const pillOleadas = crearEl("span", "stat-pill", "Oleada: ", statsGrupo);
const hudOleadas = crearEl("span", "", "1", pillOleadas);
pillOleadas.appendChild(document.createTextNode(" / 5"));

const pillVidas = crearEl("span", "stat-pill", "Llama Sagrada: ", statsGrupo);
const hudVidas = crearEl("span", "", "3", pillVidas);

const pillRacha = crearEl("span", "stat-pill stat-opalo", "Racha Espiritual: ", statsGrupo);
const hudRacha = crearEl("span", "", "0", pillRacha);

const pillPts = crearEl("span", "stat-pill", "Sabiduria: ", statsGrupo);
const hudPts = crearEl("span", "", "0", pillPts);
pillPts.appendChild(document.createTextNode(" pts"));

// 2. ESCENARIO PANORAMICO
const escenario = crearEl("div", "escenario-amplio", null, document.body);
const cvs = crearEl("canvas", "", null, escenario);
cvs.id = "canvasOrografia";
cvs.width = 1140;
cvs.height = 480;
const ctx = cvs.getContext("2d");

// 3. RELIQUIAS DE PODER ANCESTRAL
const barraPoderes = crearEl("div", "barra-poderes", null, document.body);

const btnDerrumbe = crearEl("button", "btn-reliquia", null, barraPoderes);
crearEl("span", "gema-tecla", "1", btnDerrumbe);
crearEl("span", "", "METEORO DE OPALO", btnDerrumbe);
crearEl("span", "costo-opalo", "(-35 Mana)", btnDerrumbe);

const btnNiebla = crearEl("button", "btn-reliquia", null, barraPoderes);
crearEl("span", "gema-tecla", "2", btnNiebla);
crearEl("span", "", "BRUMA DEL ZEMPOALTEPETL", btnNiebla);
crearEl("span", "costo-opalo", "(-30 Mana)", btnNiebla);

const btnSismo = crearEl("button", "btn-reliquia", null, barraPoderes);
crearEl("span", "gema-tecla", "3", btnSismo);
crearEl("span", "", "RUGIDO DE CONDOY", btnSismo);
crearEl("span", "costo-opalo", "(-45 Mana)", btnSismo);

// 4. BARRA INFERIOR
const footer = crearEl("div", "footer-acciones", null, document.body);
crearEl("span", "tip-control", "Desliza el cursor sobre la tierra para invocar cumbres de cristal. Usa teclas 1, 2, 3 para activar reliquias.", footer);
const botonesDer = crearEl("div", "", null, footer);
botonesDer.style.display = "flex";
botonesDer.style.gap = "10px";
const btnInstrucciones = crearEl("button", "btn-secundario", "CODICE DE INSTRUCCIONES", botonesDer);
const btnMapa = crearEl("button", "btn-secundario", "VOLVER AL MAPA", botonesDer);

// 5. MODAL DE INSTRUCCIONES INTERACTIVO
const pantInicio = crearEl("div", "pantalla-overlay", null, document.body);
const modalTopo = crearEl("div", "modal-codice-magico", null, pantInicio);
crearEl("span", "etiqueta-codice", "Santuario Sagrado Ayuujk - Sierra Norte", modalTopo);
crearEl("div", "box-titulo", "EL PODER DEL HUEVO DE OPALO", modalTopo);
crearEl("div", "box-texto", "Bienvenido, " + nombreJugador + ". El espiritu del Rey Condoy y la Serpiente de Nube te otorgan el dominio sobre la tierra:", modalTopo);

const diorama = crearEl("div", "diorama-magico", null, modalTopo);
crearEl("div", "luna-demo", null, diorama);
crearEl("div", "cumbre-demo", null, diorama);
crearEl("div", "serpiente-demo", "SERPIENTE DE NUBE ALIADA", diorama);

const gridReglas = crearEl("div", "grid-reglas", null, modalTopo);
const reglasData = [
    { t: "1. INVOCA CUMBRES MAGICAS", d: "Arrastra hacia arriba sobre el suelo para elevar montanas con vetas de opalo. La magia cede lentamente con el tiempo." },
    { t: "2. SERPIENTE DE NUBE ALIADA", d: "Al lograr 3 bajas seguidas, la Serpiente Emplumada desciende del cielo y fulmina enemigos con relampagos turquesa." },
    { t: "3. RELIQUIAS ANCESTRALES (1, 2, 3)", d: "Lanza Meteoros de Opalo (1), congela el tiempo con Bruma Mistica (2) o repele legiones con el Rugido de Condoy (3)." },
    { t: "4. SABIDURIA DEL ZEMPOALTEPETL", d: "Al superar cada oleada, responde el enigma sagrado para restaurar al 100% la Llama del Santuario y tu Mana." }
];
reglasData.forEach(r => {
    const card = crearEl("div", "tarjeta-regla", null, gridReglas);
    crearEl("strong", "", r.t, card);
    card.appendChild(document.createTextNode(r.d));
});

const btnIniciar = crearEl("button", "btn-magico", "DESPERTAR AL REY CONDOY", modalTopo);

// 6. MODAL DE TRIVIA
const pantTrivia = crearEl("div", "pantalla-overlay", null, document.body);
pantTrivia.style.display = "none";
const modalTrivia = crearEl("div", "modal-codice-magico", null, pantTrivia);
modalTrivia.style.maxWidth = "680px";
crearEl("span", "etiqueta-codice", "Oraculo de las Veinte Cumbres", modalTrivia);
crearEl("div", "box-titulo", "ENIGMA DE SABIDURIA MIXE", modalTrivia);
const textoPregunta = crearEl("div", "pregunta-modal", "", modalTrivia);
const opcionesBox = crearEl("div", "opciones-stack", null, modalTrivia);
const btnOpc0 = crearEl("button", "btn-opcion-trivia", "Opcion 1", opcionesBox);
const btnOpc1 = crearEl("button", "btn-opcion-trivia", "Opcion 2", opcionesBox);

// 7. MODAL DE RESULTADO
const pantResultado = crearEl("div", "pantalla-overlay", null, document.body);
pantResultado.style.display = "none";
const modalRes = crearEl("div", "modal-codice-magico", null, pantResultado);
modalRes.style.maxWidth = "680px";
const resTitulo = crearEl("div", "box-titulo", "DEFENSA EVALUADA", modalRes);
const resDato = crearEl("div", "caja-dato-curioso", "", modalRes);
const btnContinuar = crearEl("button", "btn-magico", "CONTINUAR LEYENDA", modalRes);

// SONIDOS MÍSTICOS SINTETIZADOS
function tocarSonido(tipo) {
    try {
        const audioCtx = new (window.AudioContext || window.webkitAudioContext)();
        const osc = audioCtx.createOscillator();
        const gain = audioCtx.createGain();
        osc.connect(gain);
        gain.connect(audioCtx.destination);

        if (tipo === 'cristal') {
            osc.type = 'sine';
            osc.frequency.setValueAtTime(587.33, audioCtx.currentTime);
            osc.frequency.exponentialRampToValueAtTime(880, audioCtx.currentTime + 0.14);
            gain.gain.setValueAtTime(0.06, audioCtx.currentTime);
            gain.gain.exponentialRampToValueAtTime(0.001, audioCtx.currentTime + 0.15);
            osc.start(); osc.stop(audioCtx.currentTime + 0.15);
        } else if (tipo === 'magia') {
            osc.type = 'triangle';
            osc.frequency.setValueAtTime(320, audioCtx.currentTime);
            osc.frequency.exponentialRampToValueAtTime(640, audioCtx.currentTime + 0.3);
            gain.gain.setValueAtTime(0.14, audioCtx.currentTime);
            gain.gain.exponentialRampToValueAtTime(0.001, audioCtx.currentTime + 0.32);
            osc.start(); osc.stop(audioCtx.currentTime + 0.32);
        } else if (tipo === 'ok') {
            osc.type = 'sine';
            osc.frequency.setValueAtTime(523.25, audioCtx.currentTime);
            osc.frequency.setValueAtTime(659.25, audioCtx.currentTime + 0.12);
            osc.frequency.setValueAtTime(1046.5, audioCtx.currentTime + 0.24);
            gain.gain.setValueAtTime(0.14, audioCtx.currentTime);
            gain.gain.exponentialRampToValueAtTime(0.001, audioCtx.currentTime + 0.5);
            osc.start(); osc.stop(audioCtx.currentTime + 0.5);
        } else {
            osc.type = 'sawtooth';
            osc.frequency.setValueAtTime(140, audioCtx.currentTime);
            osc.frequency.linearRampToValueAtTime(65, audioCtx.currentTime + 0.35);
            gain.gain.setValueAtTime(0.14, audioCtx.currentTime);
            gain.gain.exponentialRampToValueAtTime(0.001, audioCtx.currentTime + 0.36);
            osc.start(); osc.stop(audioCtx.currentTime + 0.36);
        }
    } catch (e) {}
}

// BANCO DE 20 PREGUNTAS
const bancoMixe = [
    { q: "Por que es famoso el pueblo Mixe en la historia de Oaxaca?", ops: ["Porque jamas fueron conquistados militarmente por imperios exteriores", "Porque habitaron en islas flotantes en medio del oceano"], dato: "Pueblo Invicto: Gracias a las escarpadas montanas de la Sierra Norte y al liderazgo del Rey Condoy, los mixes conservaron siempre su autonomia." },
    { q: "Quien fue el legendario lider mitologico protector del pueblo Mixe?", ops: ["El Rey Condoy, un lider de fuerza prodigiosa", "El emperador Moctezuma"], dato: "Simbolo de Fuerza: La leyenda relata que Condoy poseia una fuerza capaz de moldear las montanas y abrir caminos entre las rocas." },
    { q: "En que majestuoso cerro de la Sierra Norte habita y descansa el Rey Condoy?", ops: ["En el cerro Zempoaltepetl", "En el cerro del Fortin"], dato: "Cumbre Sagrada: El Zempoaltepetl ('Cerro de las Veinte Cumbres') es el santuario espiritual mas importante de la region mixe." },
    { q: "Que significa el nombre 'Zempoaltepetl'?", ops: ["Cerro de las Veinte Cumbres", "Rio de las Piedras Blancas"], dato: "Geografia Viva: Con mas de 3,400 metros de altura, sus veinte picos dominan el paisaje nublado de la Sierra Norte." },
    { q: "De donde nacio el Rey Condoy segun la tradicion oral mixe?", ops: ["De un luminoso Huevo de Opalo encontrado en una cueva", "De un tronco de pino alcanzado por un rayo"], dato: "Origen Sagrado: Una pareja de ancianos mixes hallo dos huevos brillantes en una cueva; del Huevo de Opalo surgio Condoy." },
{ q: "Que instrumento musical es emblema de las comunidades mixes en la actualidad?", ops: ["Las bandas filarmonicas de instrumentos de viento", "Las arpas de cristal"], dato: "Tradicion Musical: Las bandas sinfonicas y tradicionales de pueblos como Tlahuitoltepec son reconocidas internacionalmente." },
{ q: "Que significa la palabra 'Ayuujk', nombre propio del pueblo mixe?", ops: ["Gente del idioma florido o palabra sagrada", "Cazadores de las llanuras"], dato: "Identidad Ancestral: La lengua ayuujk se habla con orgullo en decenas de comunidades de la Sierra Norte de Oaxaca." },
{ q: "Que ocurrio cuando los ejercitos enemigos intentaron cercar al Rey Condoy prendiendo fuego al cerro?", ops: ["Condoy se interno en las cuevas sagradas del Zempoaltepetl sin sufrir dano", "Huyo en un barco hacia el norte"], dato: "Promesa de Proteccion: Se cuenta que Condoy sigue vivo en el interior de la montana y acudira si su pueblo alguna vez corre peligro." },
{ q: "Como se llama el trabajo comunitario solidario que practican los pueblos de la Sierra Norte?", ops: ["El Tequio", "El Trueque marino"], dato: "Valor Comunitario: Mediante el tequio, todos los vecinos colaboran gratuitamente en obras de beneficio para toda la comunidad." },
{ q: "Que celebre danza tradicional de la Sierra Norte se presenta cada ano en la Guelaguetza?", ops: ["El Jarabe Mixe", "La Danza de los Viejitos"], dato: "Danza y Musica: El Jarabe Mixe destaca por su energia, alegria y el acompanamiento de las bandas de viento." },
{ q: "Que criatura sagrada nacio junto al Rey Condoy y protege los rios y nubes del cerro?", ops: ["La Serpiente de Nube", "Un lobo de hielo"], dato: "Cosmovision Mixe: La serpiente representa el agua de lluvia que nutre las cosechas en las laderas montanosas." },
{ q: "Que municipio mixe al pie del Zempoaltepetl es famoso por sus bordados y su escuela de musica?", ops: ["Santa Maria Tlahuitoltepec", "Bahias de Huatulco"], dato: "Corazon Cultural: Tlahuitoltepec significa 'Lugar frio junto al cerro' y es un referente cultural de Oaxaca." },
{ q: "Que representan los bordados geometricos en las prendas tradicionales de Tlahuitoltepec?", ops: ["Las montanas, los caminos, las estrellas y el agua de la sierra", "Mapas de ciudades europeas"], dato: "Arte Textil: Cada linea bordada plasma la relacion armoniosa del pueblo ayuujk con la naturaleza." },
{ q: "Que bebida tradicional fermentada de maiz o cana se comparte en las ceremonias mixes?", ops: ["El Tepache", "El Te verde"], dato: "Ofrenda Tradicional: El tepache se sirve en jicaras como simbolo de hospitalidad y gratitud hacia la tierra." },
{ q: "Que pueblos vecinos intentaron someter al senorio mixe sin lograr conquistar el Zempoaltepetl?", ops: ["Zapotecos y Mexicas", "Mayas e Incas"], dato: "Resistencia Historica: La geografia abrupta y la estrategia de Condoy convirtieron a la sierra en una fortaleza natural." },
{ q: "Como se traduce 'Konk Oy' (Condoy) en lengua ayuujk?", ops: ["Rey Bueno o Senor Sagrado", "Viajero Solitario"], dato: "Significado Ancestral: El titulo refleja la justicia, generosidad y sabiduria de su gobierno." },
{ q: "Que ecosistema predomina en las partes altas de la Sierra Norte donde habita Condoy?", ops: ["Bosque mesofilo de montana (bosque de niebla)", "Desierto de dunas"], dato: "Biodiversidad: Los bosques de niebla de la Sierra Norte albergan pinos, encinos, helechos gigantes y aves unicas." },
{ q: "Que ofrendas llevan los habitantes a los altares del Zempoaltepetl para agradecer las cosechas?", ops: ["Cacao, tamales, tepache y flores de la sierra", "Monedas de cobre y espejos"], dato: "Espiritualidad Viva: Las ceremonias en las cumbres fortalecen el respeto hacia la Madre Tierra." },
{ q: "Que otros pueblos originarios conviven en la region de la Sierra Norte de Oaxaca?", ops: ["Zapotecos Serranos y Chinantecos", "Tarahumaras y Seris"], dato: "Riqueza Cultural: La Sierra Norte es una de las regiones con mayor diversidad linguistica y ecologica de Mexico." },
{ q: "Que ensenanza transmite la leyenda del Rey Condoy?", ops: ["Defender la libertad, cuidar la montana y mantener unido al pueblo", "Abandonar las raices culturales"], dato: "Legado Eterno: La historia de Condoy inspira orgullo y amor por la tierra en cada generacion." }
];
let indicesDisponibles = [];
let retoActual = {};
let puntos = 0;
let oleadaActual = 1;
let vidas = 3;
let racha = 0;
let juegoCorriendo = false;
let t = 0;
// Terreno magico
const totalPuntos = 115;
const sueloBase = 390;
let puntosTerreno = Array(totalPuntos).fill(sueloBase);
let cristalesTerreno = [];
let energiaTierra = 100;
let presionando = false;
// Estados especiales
let furiaTimer = 0;
let nieblaTimer = 0;
let shakeTimer = 0;
let serpienteActiva = { x: -100, y: 110, timer: 0 };
let rayos = [];
// Enemigos
let colaEnemigos = [];
let enemigosActivos = [];
let spawnTimer = 0;
// Efectos visuales
let particulas = [];
let meteoros = [];
let textosFlotantes = [];
let estrellas = Array.from({length: 75}, () => ({
x: Math.random() * 1140,
y: Math.random() * 270,
r: Math.random() * 1.8 + 0.5,
fase: Math.random() * Math.PI * 2
}));
let estrellaFugaz = { x: -50, y: 40, vx: 0, vy: 0, activa: false };
function obtenerPreguntaSinRepetir() {
if (indicesDisponibles.length === 0) {
for (let i = 0; i < bancoMixe.length; i++) indicesDisponibles.push(i);
}
const pos = Math.floor(Math.random() * indicesDisponibles.length);
const idx = indicesDisponibles.splice(pos, 1)[0];
return bancoMixe[idx];
}
function lanzarParticulas(x, y, color, cantidad = 20) {
for (let i = 0; i < cantidad; i++) {
particulas.push({
x, y,
vx: (Math.random() - 0.5) * 7,
vy: -Math.random() * 6 - 1,
r: Math.random() * 3.8 + 1.5,
vida: 1,
color
});
}
}
function agregarTextoFlotante(x, y, texto, color = "#6ee7b7") {
textosFlotantes.push({ x, y, texto, color, vida: 1 });
}
function moldearEn(clientX, clientY) {
if (!juegoCorriendo) return;
if (energiaTierra <= 0 && furiaTimer <= 0) return;
const rect = cvs.getBoundingClientRect();
const scaleX = cvs.width / rect.width;
const scaleY = cvs.height / rect.height;
const mx = (clientX - rect.left) * scaleX;
const my = (clientY - rect.top) * scaleY;
if (mx < 150) return;
for (let en of enemigosActivos) {
if (Math.abs(mx - en.x) < 35) return;
}
let indice = Math.floor(mx / 10);
let modifico = false;
for (let i = indice - 4; i <= indice + 4; i++) {
if (i >= 15 && i < totalPuntos) {
let factor = 1 - Math.abs(i - indice) / 5;
let nuevaAltura = Math.max(155, Math.min(sueloBase, my + (1 - factor) * 35));
if (nuevaAltura < puntosTerreno[i]) {
puntosTerreno[i] = nuevaAltura;
modifico = true;
}
}
}
if (modifico) {
if (furiaTimer <= 0) energiaTierra = Math.max(0, energiaTierra - 1.0);
if (t % 5 === 0) {
tocarSonido('cristal');
lanzarParticulas(mx, my, "#6ee7b7", 12);
if (Math.random() > 0.55) {
cristalesTerreno.push({ idx: indice, color: Math.random() > 0.5 ? "#34d399" : "#a78bfa", tam: 8 + Math.random() * 7 });
}
}
}
}
cvs.addEventListener("mousedown", e => { presionando = true; moldearEn(e.clientX, e.clientY); });
window.addEventListener("mouseup", () => { presionando = false; });
cvs.addEventListener("mousemove", e => { if (presionando) moldearEn(e.clientX, e.clientY); });
cvs.addEventListener("touchstart", e => { e.preventDefault(); presionando = true; moldearEn(e.touches[0].clientX, e.touches[0].clientY); }, { passive: false });
cvs.addEventListener("touchmove", e => { e.preventDefault(); if (presionando) moldearEn(e.touches[0].clientX, e.touches[0].clientY); }, { passive: false });
window.addEventListener("touchend", () => { presionando = false; });
// PODERES ANCESTRALES
function usarDerrumbe() {
if (!juegoCorriendo) return;
const costo = furiaTimer > 0 ? 0 : 35;
if (energiaTierra < costo || enemigosActivos.length === 0) return;
let objetivos = enemigosActivos.filter(e => e.bloqueadoTimer > 0);
if (objetivos.length === 0) objetivos = [enemigosActivos[0]];
energiaTierra -= costo;
tocarSonido('magia');
shakeTimer = 15;
objetivos.forEach(en => {
for (let r = 0; r < 5; r++) {
meteoros.push({
x: en.x + (Math.random() - 0.5) * 45,
y: 40 - r * 35,
vy: 10 + Math.random() * 4,
r: 9 + Math.random() * 5
});
}
en.hp -= 2;
agregarTextoFlotante(en.x, 260, "METEORO DE OPALO", "#a78bfa");
});
}
function usarNiebla() {
if (!juegoCorriendo) return;
const costo = furiaTimer > 0 ? 0 : 30;
if (energiaTierra < costo) return;
energiaTierra -= costo;
nieblaTimer = 280;
tocarSonido('magia');
agregarTextoFlotante(570, 170, "BRUMA MISTICA DEL ZEMPOALTEPETL", "#6ee7b7");
}
function usarSismo() {
if (!juegoCorriendo) return;
const costo = furiaTimer > 0 ? 0 : 45;
if (energiaTierra < costo) return;
energiaTierra -= costo;
tocarSonido('magia');
shakeTimer = 24;
agregarTextoFlotante(570, 210, "RUGIDO TELURICO DE CONDOY", "#ffd166");
enemigosActivos.forEach(en => {
en.x = Math.min(1100, en.x + 220);
en.bloqueadoTimer = 0;
lanzarParticulas(en.x, sueloBase - 25, "#ffd166", 18);
});
}
btnDerrumbe.onclick = usarDerrumbe;
btnNiebla.onclick = usarNiebla;
btnSismo.onclick = usarSismo;
window.addEventListener("keydown", e => {
if (e.key === "1") usarDerrumbe();
if (e.key === "2") usarNiebla();
if (e.key === "3") usarSismo();
});
// GENERACION DE OLEADAS
function prepararOleada(num) {
puntosTerreno = Array(totalPuntos).fill(sueloBase);
cristalesTerreno = [];
enemigosActivos = [];
colaEnemigos = [];
energiaTierra = Math.min(100, energiaTierra + 45);
nieblaTimer = 0;
const cantidad = 2 + num;
for (let i = 0; i < cantidad; i++) {
let tipo = "infanteria";
if (num >= 2 && i % 3 === 1) tipo = "zapador";
if (num >= 3 && i % 3 === 2) tipo = "explorador";
colaEnemigos.push(tipo);
}
spawnTimer = 25;
hudOleadas.textContent = num;
}
function crearEnemigo(tipo) {
const baseVel = 1.1 + oleadaActual * 0.13;
if (tipo === "zapador") {
return { tipo, x: 1110, vel: baseVel * 0.78, hp: 2, bloqueadoTimer: 0, color: "#fb923c", nombre: "EXCAVADOR" };
} else if (tipo === "explorador") {
return { tipo, x: 1110, vel: baseVel * 1.45, hp: 1, bloqueadoTimer: 0, color: "#c084fc", nombre: "SOMBRA" };
}
return { tipo: "infanteria", x: 1110, vel: baseVel, hp: 1, bloqueadoTimer: 0, color: "#f43f5e", nombre: "INVASOR" };
}
function iniciarOrografia() {
tocarSonido('ok');
pantInicio.style.display = "none";
vidas = 3;
puntos = 0;
racha = 0;
oleadaActual = 1;
energiaTierra = 100;
furiaTimer = 0;
hudVidas.textContent = "3";
hudPts.textContent = "0";
hudRacha.textContent = "0";
prepararOleada(1);
juegoCorriendo = true;
}
function abrirTriviaCondoy() {
juegoCorriendo = false;
presionando = false;
tocarSonido('ok');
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
function evaluarOrografia(esCorrecta) {
pantTrivia.style.display = "none";
if (esCorrecta) {
tocarSonido('ok');
puntos += 40;
energiaTierra = 100;
hudPts.textContent = puntos;
resTitulo.textContent = "CUMBRE CONSAGRADA (+40 PTS Y MANA AL 100%)";
resTitulo.style.color = "#6ee7b7";
resDato.textContent = retoActual.dato;
} else {
tocarSonido('err');
vidas--;
racha = 0;
hudVidas.textContent = vidas;
hudRacha.textContent = racha;
resTitulo.textContent = "LA LLAMA SE DEBILITO (-1 LLAMA)";
resTitulo.style.color = "#fda4af";
resDato.textContent = "Sabiduria Mixe: " + retoActual.dato;
}
if (vidas <= 0) {
resTitulo.textContent = "EL SANTUARIO HA CAIDO";
resTitulo.style.color = "#f43f5e";
resDato.textContent = "Las sombras cruzaron la sierra. Reuniste " + puntos + " puntos de sabiduria. " + retoActual.dato;
btnContinuar.textContent = "RENACER EN LA CUMBRE";
btnContinuar.onclick = () => { pantResultado.style.display = "none"; iniciarOrografia(); };
} else if (oleadaActual >= 5) {
resTitulo.textContent = "GUARDIAN ETERNO DEL ZEMPOALTEPETL";
resTitulo.style.color = "#ffd166";
resDato.textContent = "Has protegido las 20 cumbres con el poder del Rey Condoy y reunido " + puntos + " puntos de sabiduria.";
btnContinuar.textContent = "JUGAR DE NUEVO";
btnContinuar.onclick = () => { pantResultado.style.display = "none"; iniciarOrografia(); };
} else {
oleadaActual++;
btnContinuar.textContent = "DEFENDER OLEADA " + oleadaActual;
btnContinuar.onclick = () => { pantResultado.style.display = "none"; prepararOleada(oleadaActual); juegoCorriendo = true; };
}
pantResultado.style.display = "flex";
}
btnOpc0.onclick = () => evaluarOrografia(btnOpc0.dataset.ok === "1");
btnOpc1.onclick = () => evaluarOrografia(btnOpc1.dataset.ok === "1");
function registrarBajaEnemigo(en) {
const mult = furiaTimer > 0 ? 2 : 1;
const ganancia = (en.tipo === "zapador" ? 20 : 10) * mult;
puntos += ganancia;
racha++;
hudPts.textContent = puntos;
hudRacha.textContent = racha;
lanzarParticulas(en.x, sueloBase - 25, "#6ee7b7", 24);
agregarTextoFlotante(en.x, sueloBase - 55, "+" + ganancia + " SABIDURIA", "#6ee7b7");
tocarSonido('ok');
// Invocar Serpiente de Nube cada 3 bajas seguidas
if (racha > 0 && racha % 3 === 0) {
furiaTimer = 300;
serpienteActiva = { x: 120, y: 105, timer: 280 };
agregarTextoFlotante(570, 135, "LA SERPIENTE DE NUBE DESCIENDE", "#34d399");
}
}
// --- BUCLE PRINCIPAL MÁGICO ---
function loop() {
requestAnimationFrame(loop);
t++;
btnDerrumbe.disabled = !juegoCorriendo || (energiaTierra < 35 && furiaTimer <= 0);
btnNiebla.disabled = !juegoCorriendo || (energiaTierra < 30 && furiaTimer <= 0);
btnSismo.disabled = !juegoCorriendo || (energiaTierra < 45 && furiaTimer <= 0);
if (furiaTimer > 0) {
furiaTimer--;
energiaTierra = 100;
escenario.classList.add("escenario-furia");
} else {
escenario.classList.remove("escenario-furia");
}
if (nieblaTimer > 0) nieblaTimer--;
ctx.save();
if (shakeTimer > 0) {
shakeTimer--;
ctx.translate((Math.random() - 0.5) * 8, (Math.random() - 0.5) * 8);
}
ctx.clearRect(0, 0, cvs.width, cvs.height);
// 1. CIELO NOCTURNO ENCANTADO CON AURORAS
let cielo = ctx.createLinearGradient(0, 0, 0, cvs.height);
cielo.addColorStop(0, "#050814");
cielo.addColorStop(0.5, "#0f1c33");
cielo.addColorStop(1, "#1e120a");
ctx.fillStyle = cielo;
ctx.fillRect(0, 0, cvs.width, cvs.height);
// Aurora Boreal Mixe (ondulacion esmeralda y violeta)
let aurora = ctx.createLinearGradient(0, 30, cvs.width, 180);
aurora.addColorStop(0, "rgba(16, 185, 129, 0.05)");
aurora.addColorStop(0.4, "rgba(52, 211, 153, " + (0.14 + Math.sin(t * 0.02) * 0.05) + ")");
aurora.addColorStop(0.7, "rgba(139, 92, 246, " + (0.12 + Math.cos(t * 0.02) * 0.04) + ")");
aurora.addColorStop(1, "rgba(16, 185, 129, 0.04)");
ctx.fillStyle = aurora;
ctx.beginPath();
ctx.moveTo(0, 160);
for (let x = 0; x <= cvs.width; x += 60) {
ctx.lineTo(x, 110 + Math.sin(x * 0.008 + t * 0.025) * 35);
}
ctx.lineTo(cvs.width, 0);
ctx.lineTo(0, 0);
ctx.closePath();
ctx.fill();
// Estrellas titilantes
estrellas.forEach(st => {
let brillo = 0.4 + Math.sin(t * 0.05 + st.fase) * 0.45;
ctx.fillStyle = "rgba(255, 250, 220, " + brillo + ")";
ctx.beginPath();
ctx.arc(st.x, st.y, st.r, 0, Math.PI * 2);
ctx.fill();
});
// Estrella fugaz ocasional
if (!estrellaFugaz.activa && Math.random() < 0.004) {
estrellaFugaz = { x: Math.random() * 700 + 200, y: 20, vx: -7, vy: 3.5, activa: true };
}
if (estrellaFugaz.activa) {
estrellaFugaz.x += estrellaFugaz.vx;
estrellaFugaz.y += estrellaFugaz.vy;
ctx.strokeStyle = "rgba(110, 231, 183, 0.7)";
ctx.lineWidth = 2;
ctx.beginPath();
ctx.moveTo(estrellaFugaz.x, estrellaFugaz.y);
ctx.lineTo(estrellaFugaz.x - estrellaFugaz.vx * 5, estrellaFugaz.y - estrellaFugaz.vy * 5);
ctx.stroke();
if (estrellaFugaz.y > 260) estrellaFugaz.activa = false;
}
// Luna Gigante del Zempoaltepetl
ctx.save();
ctx.shadowBlur = 45;
ctx.shadowColor = "rgba(253, 224, 71, 0.45)";
let gradLuna = ctx.createRadialGradient(890, 95, 10, 890, 95, 48);
gradLuna.addColorStop(0, "#fef9c3");
gradLuna.addColorStop(0.8, "#fde047");
gradLuna.addColorStop(1, "rgba(253, 224, 71, 0)");
ctx.fillStyle = gradLuna;
ctx.beginPath();
ctx.arc(890, 95, 48, 0, Math.PI * 2);
ctx.fill();
ctx.restore();
// Silueta de las Veinte Cumbres al fondo
ctx.fillStyle = "rgba(15, 23, 42, 0.85)";
ctx.beginPath();
ctx.moveTo(0, 390);
ctx.lineTo(160, 220);
ctx.lineTo(310, 300);
ctx.lineTo(520, 165);
ctx.lineTo(720, 285);
ctx.lineTo(930, 180);
ctx.lineTo(1140, 275);
ctx.lineTo(1140, 390);
ctx.closePath();
ctx.fill();
// 2. LOGICA DE JUEGO ACTIVO
if (juegoCorriendo) {
if (energiaTierra < 100) energiaTierra = Math.min(100, energiaTierra + 0.09);
// Erosion magica gradual
if (t % 12 === 0) {
for (let i = 15; i < totalPuntos; i++) {
if (puntosTerreno[i] < sueloBase) {
puntosTerreno[i] = Math.min(sueloBase, puntosTerreno[i] + 0.55);
}
}
}
if (colaEnemigos.length > 0) {
spawnTimer--;
if (spawnTimer <= 0) {
enemigosActivos.push(crearEnemigo(colaEnemigos.shift()));
spawnTimer = Math.max(95, 165 - oleadaActual * 14);
}
} else if (enemigosActivos.length === 0) {
abrirTriviaCondoy();
}
}
// 3. SERPIENTE DE NUBE ALIADA VOLANDO Y LANZANDO RAYOS
if (serpienteActiva.timer > 0) {
serpienteActiva.timer--;
serpienteActiva.x += 4.2;
if (serpienteActiva.x > cvs.width + 100) serpienteActiva.x = 80;
let sy = 95 + Math.sin(t * 0.1) * 18;
// Cuerpo luminoso ondulante de la serpiente
ctx.save();
ctx.shadowBlur = 20;
ctx.shadowColor = "#34d399";
ctx.strokeStyle = "#6ee7b7";
ctx.lineWidth = 6;
ctx.beginPath();
for (let s = 0; s < 14; s++) {
let px = serpienteActiva.x - s * 10;
let py = sy + Math.sin(t * 0.15 - s * 0.5) * 10;
if (s === 0) ctx.moveTo(px, py);
else ctx.lineTo(px, py);
}
ctx.stroke();
// Cabeza de serpiente emplumada
ctx.fillStyle = "#ffd166";
ctx.beginPath();
ctx.arc(serpienteActiva.x + 6, sy, 8, 0, Math.PI * 2);
ctx.fill();
ctx.restore();
// Disparar rayo magico a enemigos cada 45 frames
if (t % 45 === 0 && enemigosActivos.length > 0) {
let blanco = enemigosActivos[0];
blanco.hp -= 1;
rayos.push({ x1: serpienteActiva.x, y1: sy, x2: blanco.x, y2: sueloBase - 20, vida: 12 });
lanzarParticulas(blanco.x, sueloBase - 20, "#6ee7b7", 15);
tocarSonido('cristal');
}
}
// Dibujar rayos de la Serpiente
for (let i = rayos.length - 1; i >= 0; i--) {
let ry = rayos[i];
ry.vida--;
ctx.strokeStyle = "#6ee7b7";
ctx.lineWidth = 3;
ctx.beginPath();
ctx.moveTo(ry.x1, ry.y1);
ctx.lineTo((ry.x1 + ry.x2) / 2 + (Math.random() - 0.5) * 30, (ry.y1 + ry.y2) / 2);
ctx.lineTo(ry.x2, ry.y2);
ctx.stroke();
if (ry.vida <= 0) rayos.splice(i, 1);
}
// 4. SANTUARIO SAGRADO CON LLAMA ETERNA Y ESCUDO DE ENERGIA
ctx.save();
// Escudo de aura del santuario
let pulsoEscudo = 0.12 + Math.sin(t * 0.08) * 0.06;
ctx.fillStyle = "rgba(52, 211, 153, " + pulsoEscudo + ")";
ctx.beginPath();
ctx.arc(62, 355, 58, Math.PI, 0);
ctx.fill();
// Templo escalonado
ctx.fillStyle = "#291509";
ctx.strokeStyle = "#ffd166";
ctx.lineWidth = 2;
ctx.fillRect(24, 342, 76, 48);
ctx.strokeRect(24, 342, 76, 48);
ctx.fillStyle = "#451a03";
ctx.fillRect(34, 322, 56, 20);
ctx.strokeRect(34, 322, 56, 20);
// Llama Sagrada animada en la cima
let llamaAltura = 18 + Math.sin(t * 0.25) * 5;
ctx.shadowBlur = 20;
ctx.shadowColor = "#34d399";
ctx.fillStyle = "#6ee7b7";
ctx.beginPath();
ctx.moveTo(52, 320);
ctx.quadraticCurveTo(62, 320 - llamaAltura * 1.6, 72, 320);
ctx.fill();
ctx.fillStyle = "#ffd166";
ctx.font = "bold 10px 'Cinzel', serif";
ctx.textAlign = "center";
ctx.fillText("SANTUARIO", 62, 286);
ctx.restore();
// 5. TERRENO MAGICO CON VETAS DE OPALO Y CRISTALES
let gradTierra = ctx.createLinearGradient(0, 155, 0, cvs.height);
gradTierra.addColorStop(0, "#78350f");
gradTierra.addColorStop(0.45, "#3b1808");
gradTierra.addColorStop(1, "#0f0704");
ctx.fillStyle = gradTierra;
ctx.beginPath();
ctx.moveTo(0, cvs.height);
for (let i = 0; i < totalPuntos; i++) {
ctx.lineTo(i * 10, puntosTerreno[i]);
}
ctx.lineTo(cvs.width, cvs.height);
ctx.closePath();
ctx.fill();
// Dibujar cristales magicos incrustados en las montanas elevadas
for (let i = cristalesTerreno.length - 1; i >= 0; i--) {
let cr = cristalesTerreno[i];
let ySuelo = puntosTerreno[cr.idx];
if (ySuelo >= sueloBase - 15) {
cristalesTerreno.splice(i, 1);
continue;
}
ctx.save();
ctx.shadowBlur = 12;
ctx.shadowColor = cr.color;
ctx.fillStyle = cr.color;
ctx.beginPath();
ctx.moveTo(cr.idx * 10, ySuelo + 18);
ctx.lineTo(cr.idx * 10 - 5, ySuelo + 28);
ctx.lineTo(cr.idx * 10, ySuelo + 38);
ctx.lineTo(cr.idx * 10 + 5, ySuelo + 28);
ctx.closePath();
ctx.fill();
ctx.restore();
}
// Borde luminoso de la tierra
ctx.save();
ctx.shadowBlur = 14;
ctx.shadowColor = furiaTimer > 0 ? "#34d399" : "#ffd166";
ctx.strokeStyle = furiaTimer > 0 ? "#6ee7b7" : "#ffd166";
ctx.lineWidth = 3.5;
ctx.beginPath();
ctx.moveTo(0, puntosTerreno[0]);
for (let i = 1; i < totalPuntos; i++) {
ctx.lineTo(i * 10, puntosTerreno[i]);
}
ctx.stroke();
ctx.restore();
// 6. GUERREROS INVASORES ANIMADOS
for (let i = enemigosActivos.length - 1; i >= 0; i--) {
let en = enemigosActivos[i];
let idxInv = Math.max(0, Math.min(totalPuntos - 1, Math.floor(en.x / 10)));
let alturaActual = puntosTerreno[idxInv];
let alturaDelante = idxInv > 2 ? puntosTerreno[idxInv - 2] : sueloBase;
if (juegoCorriendo) {
let factorNiebla = nieblaTimer > 0 ? 0.42 : 1;
if (alturaActual - alturaDelante > 20) {
en.bloqueadoTimer++;
if (en.tipo === "zapador" && t % 8 === 0) {
for (let k = idxInv - 4; k <= idxInv; k++) {
if (k >= 15 && k < totalPuntos) {
puntosTerreno[k] = Math.min(sueloBase, puntosTerreno[k] + 5);
}
}
lanzarParticulas(en.x - 15, alturaDelante, "#fb923c", 5);
}
let tiempoLimite = en.tipo === "zapador" ? 130 : 85;
if (en.bloqueadoTimer >= tiempoLimite) {
registrarBajaEnemigo(en);
enemigosActivos.splice(i, 1);
continue;
}
} else {
en.bloqueadoTimer = Math.max(0, en.bloqueadoTimer - 1);
en.x -= en.vel * factorNiebla;
}
if (en.hp <= 0) {
registrarBajaEnemigo(en);
enemigosActivos.splice(i, 1);
continue;
}
if (en.x <= 105) {
tocarSonido('err');
shakeTimer = 18;
lanzarParticulas(95, 355, "#f43f5e", 25);
agregarTextoFlotante(120, 305, "LLAMA DEBILITADA", "#f43f5e");
enemigosActivos.splice(i, 1);
vidas--;
racha = 0;
hudVidas.textContent = vidas;
hudRacha.textContent = racha;
if (vidas <= 0) {
juegoCorriendo = false;
retoActual = obtenerPreguntaSinRepetir();
evaluarOrografia(false);
break;
}
continue;
}
}
// Dibujo estilizado de guerrero sombra con casco y lanza
ctx.save();
let paso = Math.sin(t * 0.25 + i) * 3;
ctx.translate(en.x, alturaActual + paso);
ctx.shadowBlur = 14;
ctx.shadowColor = en.color;
// Capa / Cuerpo
ctx.fillStyle = "#0f172a";
ctx.strokeStyle = en.color;
ctx.lineWidth = 2;
ctx.beginPath();
ctx.moveTo(-12, 0);
ctx.lineTo(-8, -26);
ctx.lineTo(8, -26);
ctx.lineTo(14, 0);
ctx.closePath();
ctx.fill();
ctx.stroke();
// Casco y ojos brillantes
ctx.fillStyle = en.color;
ctx.beginPath();
ctx.arc(0, -31, 8, 0, Math.PI * 2);
ctx.fill();
ctx.fillStyle = "#ffffff";
ctx.fillRect(-5, -33, 3, 3);
// Lanza o Pico
ctx.strokeStyle = "#e2e8f0";
ctx.lineWidth = 2;
ctx.beginPath();
ctx.moveTo(-10, -14);
ctx.lineTo(-22, -32);
ctx.stroke();
// Barra de purificacion al estar bloqueado
if (en.bloqueadoTimer > 0) {
let limite = en.tipo === "zapador" ? 130 : 85;
let pct = Math.min(1, en.bloqueadoTimer / limite);
ctx.fillStyle = "#090d1a";
ctx.fillRect(-18, -48, 36, 5);
ctx.fillStyle = "#6ee7b7";
ctx.fillRect(-18, -48, 36 * pct, 5);
}
ctx.fillStyle = "#f8fafc";
ctx.font = "bold 9px 'Cinzel', serif";
ctx.textAlign = "center";
ctx.fillText(en.nombre, 0, -53);
ctx.restore();
}
// 7. METEOROS DE OPALO CAYENDO
for (let i = meteoros.length - 1; i >= 0; i--) {
let mt = meteoros[i];
mt.y += mt.vy;
ctx.save();
ctx.shadowBlur = 20;
ctx.shadowColor = "#a78bfa";
ctx.fillStyle = "#c084fc";
ctx.beginPath();
ctx.arc(mt.x, mt.y, mt.r, 0, Math.PI * 2);
ctx.fill();
ctx.restore();
if (mt.y >= sueloBase - 15) {
lanzarParticulas(mt.x, sueloBase - 15, "#a78bfa", 14);
meteoros.splice(i, 1);
}
}
// 8. BRUMA MISTICA ACTIVA
if (nieblaTimer > 0) {
ctx.fillStyle = "rgba(52, 211, 153, 0.14)";
ctx.fillRect(0, 0, cvs.width, cvs.height);
}
// 9. BARRA DE MANA TELURICO EN EL LIENZO
ctx.fillStyle = "rgba(11, 18, 30, 0.88)";
ctx.strokeStyle = furiaTimer > 0 ? "#6ee7b7" : "#d4954a";
ctx.lineWidth = 1.5;
ctx.fillRect(24, 18, 280, 26);
ctx.strokeRect(24, 18, 280, 26);
let gradMana = ctx.createLinearGradient(28, 0, 300, 0);
gradMana.addColorStop(0, "#059669");
gradMana.addColorStop(1, furiaTimer > 0 ? "#fde047" : "#34d399");
ctx.fillStyle = gradMana;
ctx.fillRect(28, 22, (energiaTierra / 100) * 272, 18);
ctx.fillStyle = "#ffffff";
ctx.font = "bold 11px 'Cinzel', serif";
ctx.textAlign = "left";
ctx.fillText(furiaTimer > 0 ? "ESPIRITU DE SERPIENTE ACTIVO" : "MANA DEL OPALO: " + Math.floor(energiaTierra) + "%", 36, 35);
ctx.fillStyle = "#cbd5e1";
ctx.font = "bold 12px 'Montserrat', sans-serif";
ctx.textAlign = "right";
ctx.fillText("Sombras restantes: " + (colaEnemigos.length + enemigosActivos.length), cvs.width - 24, 35);
// 10. PARTICULAS Y TEXTOS FLOTANTES
for (let i = particulas.length - 1; i >= 0; i--) {
let pt = particulas[i];
pt.x += pt.vx;
pt.y += pt.vy;
pt.vida -= 0.03;
if (pt.vida <= 0) { particulas.splice(i, 1); continue; }
ctx.globalAlpha = pt.vida;
ctx.fillStyle = pt.color;
ctx.beginPath();
ctx.arc(pt.x, pt.y, pt.r, 0, Math.PI * 2);
ctx.fill();
}
ctx.globalAlpha = 1;
for (let i = textosFlotantes.length - 1; i >= 0; i--) {
let tf = textosFlotantes[i];
tf.y -= 0.9;
tf.vida -= 0.02;
if (tf.vida <= 0) { textosFlotantes.splice(i, 1); continue; }
ctx.globalAlpha = tf.vida;
ctx.fillStyle = tf.color;
ctx.font = "bold 14px 'Cinzel', serif";
ctx.textAlign = "center";
ctx.fillText(tf.texto, tf.x, tf.y);
}
ctx.globalAlpha = 1;
ctx.restore();
}
// PARTICULAS DE FONDO ESTRELLADO
const pCtx = pFondo.getContext("2d");
function ajustarFondo() {
pFondo.width = window.innerWidth;
pFondo.height = window.innerHeight;
}
window.addEventListener("resize", ajustarFondo);
ajustarFondo();
let luciernagas = Array.from({length: 60}, () => ({
x: Math.random() * pFondo.width,
y: Math.random() * pFondo.height,
r: Math.random() * 2.5 + 1,
vy: -(Math.random() * 0.4 + 0.1),
vx: (Math.random() - 0.5) * 0.3,
color: Math.random() > 0.4 ? "rgba(110, 231, 183, " : "rgba(253, 224, 71, ",
alpha: Math.random() * 0.7 + 0.2
}));
function animarFondo() {
pCtx.clearRect(0, 0, pFondo.width, pFondo.height);
luciernagas.forEach(c => {
c.y += c.vy;
c.x += c.vx;
if (c.y < 0) { c.y = pFondo.height; c.x = Math.random() * pFondo.width; }
pCtx.beginPath();
pCtx.arc(c.x, c.y, c.r, 0, Math.PI * 2);
pCtx.fillStyle = c.color + c.alpha + ")";
pCtx.fill();
});
requestAnimationFrame(animarFondo);
}
btnIniciar.onclick = iniciarOrografia;
btnInstrucciones.onclick = () => {
tocarSonido('cristal');
juegoCorriendo = false;
pantInicio.style.display = "flex";
};
btnMapa.textContent = "VOLVER A JUEGOS";
btnMapa.onclick = () => {
location.href = '../tarjetas_juegos/sierra_norte.php';
};
loop();
animarFondo();
</script>
</body>
</html>
