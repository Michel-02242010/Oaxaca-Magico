<?php
session_start();
$nombre = isset($_SESSION['alumno_nombre']) ? $_SESSION['alumno_nombre'] : "Explorador";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>La Sombra Guardada - Oaxaca Magico</title>
    <link rel="preconnect" href="https://googleapis.com">
    <link rel="preconnect" href="https://gstatic.com" crossorigin>
    <link href="https://googleapis.com" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            background-color: #1c0d05;
            background-image: radial-gradient(circle at 50% 15%, #381b0b 0%, #1a0b04 65%, #110602 100%);
            color: #f3e5d8;
            font-family: 'Montserrat', sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 18px;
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

        .overlay {
            position: fixed;
            inset: 0;
            background: rgba(17, 6, 2, 0.92);
            backdrop-filter: blur(6px);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 99;
            padding: 15px;
            transition: all 0.35s ease;
        }
        .oculto {
            opacity: 0;
            pointer-events: none;
            transform: scale(0.96);
        }

        .pergamino {
            background: #241107;
            color: #f3e5d8;
            border: 1.5px solid #b87a3d;
            border-radius: 14px;
            padding: 32px 36px;
            max-width: 700px;
            width: 100%;
            text-align: center;
            box-shadow: 0 20px 50px rgba(0,0,0,0.9), inset 0 0 25px rgba(230, 184, 115, 0.08);
        }

        .badge {
            display: inline-block;
            background: #2e160a;
            color: #e6b873;
            font-family: 'Cinzel', serif;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 2.5px;
            padding: 6px 18px;
            border-radius: 6px;
            margin-bottom: 12px;
            border: 1px solid #9c6631;
            text-transform: uppercase;
        }

        h1, h2 {
            font-family: 'Cinzel', serif;
            color: #e6b873;
            font-weight: 700;
            letter-spacing: 2.5px;
            text-transform: uppercase;
        }

        .pasos {
            text-align: left;
            background: #1c0d05;
            padding: 18px 22px;
            border: 1px solid #75471e;
            border-left: 4px solid #e6b873;
            border-radius: 8px;
            margin: 20px 0;
            font-size: 14px;
            line-height: 1.7;
            color: #e8dccf;
        }
        .pasos strong { color: #e6b873; }

        .container {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 860px;
            background: #241107;
            border: 1px solid #9c6631;
            border-radius: 14px;
            padding: 24px 28px;
            box-shadow: 0 15px 45px rgba(0, 0, 0, 0.85), inset 0 0 0 1px rgba(212, 149, 74, 0.12);
            text-align: center;
        }

        .header-stats {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 14px;
            padding-bottom: 12px;
            border-bottom: 1px solid rgba(156, 102, 49, 0.35);
            font-size: 12.5px;
            flex-wrap: wrap;
            gap: 10px;
        }

        .stat-pill {
            background: #2e160a;
            border: 1px solid #8c5828;
            color: #e6b873;
            padding: 6px 14px;
            border-radius: 6px;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        .titulo-top {
            font-size: 28px;
            margin-bottom: 4px;
            text-shadow: 0 2px 12px rgba(230, 184, 115, 0.25);
        }

        .subtitulo-top {
            font-size: 13.5px;
            color: #d6c3b0;
            margin-bottom: 18px;
        }

        .panel {
            background: #2d1509;
            border: 1px solid #9c6631;
            border-radius: 10px;
            padding: 16px 20px;
            margin-bottom: 18px;
        }

        .etiqueta-pregunta {
            font-family: 'Cinzel', serif;
            font-size: 11px;
            letter-spacing: 2.5px;
            color: #e6b873;
            text-transform: uppercase;
            margin-bottom: 8px;
            display: block;
            font-weight: 700;
        }

        .pregunta-box {
            background: #1c0d05;
            border: 1px solid #75471e;
            border-radius: 8px;
            padding: 14px 20px;
            font-weight: 600;
            font-size: 16px;
            color: #ffffff;
            margin-bottom: 16px;
            min-height: 54px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .fila-botones {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 18px;
            align-items: center;
        }

        button {
            position: relative;
            overflow: hidden;
            font-family: 'Montserrat', sans-serif;
            font-weight: 700;
            font-size: 13px;
            letter-spacing: 1.8px;
            padding: 13px 32px;
            border-radius: 6px;
            border: 1px solid #b87a3d;
            cursor: pointer;
            text-transform: uppercase;
            transition: all 0.22s cubic-bezier(0.25, 0.8, 0.25, 1);
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #4a230d;
            color: #f3e5d8;
            box-shadow: 0 4px 0 #1f0c03, 0 6px 15px rgba(0, 0, 0, 0.5);
        }

        button::before {
            content: "";
            position: absolute;
            top: 0;
            left: -120%;
            width: 60%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(230, 184, 115, 0.35), transparent);
            transform: skewX(-25deg);
            transition: 0.55s;
        }
        button:hover::before { left: 140%; }

        button:hover {
            background: #663113;
            border-color: #e6b873;
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 6px 0 #1f0c03, 0 0 18px rgba(230, 184, 115, 0.35);
        }

        button:active {
            transform: translateY(3px);
            box-shadow: 0 1px 0 #1f0c03;
        }

        button.luz-btn {
            background: #2e160a;
            border-color: #9c6631;
            color: #e6b873;
            font-size: 12px;
            padding: 11px 22px;
        }

        button.btn-verdadero:hover {
            border-color: #6ee7b7;
            box-shadow: 0 6px 0 #1f0c03, 0 0 22px rgba(110, 231, 183, 0.45);
        }

        button.btn-falso:hover {
            border-color: #ff8fa3;
            box-shadow: 0 6px 0 #1f0c03, 0 0 22px rgba(255, 143, 163, 0.45);
        }

        button.btn-pulso {
            animation: latidoDorado 2.2s infinite;
        }

        @keyframes latidoDorado {
            0%, 100% { box-shadow: 0 4px 0 #1f0c03, 0 0 8px rgba(230, 184, 115, 0.2); }
            50% { box-shadow: 0 4px 0 #1f0c03, 0 0 22px rgba(230, 184, 115, 0.65); border-color: #ffd166; }
        }

        .canvas-wrapper {
            position: relative;
            width: 100%;
            max-width: 800px;
            margin: 0 auto 18px auto;
            border-radius: 10px;
            overflow: hidden;
            border: 1.5px solid #9c6631;
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.85);
        }

        canvas#canvasSombra {
            width: 100%;
            height: auto;
            display: block;
        }

        .footer-acciones {
            display: flex;
            justify-content: center;
            gap: 15px;
            flex-wrap: wrap;
        }

        .flash-dano { animation: sacudir 0.4s ease 2; }
        @keyframes sacudir {
            20% { transform: translateX(-8px); filter: brightness(1.35) sepia(0.6); }
            40% { transform: translateX(8px); }
            60% { transform: translateX(-6px); }
            80% { transform: translateX(6px); }
        }
    </style>
</head>
<body>

<div id="app-root"></div>
<script>
document.getElementById("app-root").innerHTML = [
    '<canvas id="particulas-fondo"></canvas>',
    '<div id="p-inicio" class="overlay">',
        '<div class="pergamino">',
            '<span class="badge">Sierra Mazateca - Oaxaca Magico</span>',
            '<h1 style="font-size:26px;">LA SOMBRA GUARDADA</h1>',
            '<p style="color:#d6c3b0; font-size:14px; margin-top:6px;">Ritual de Sabiduria - Explorador: <strong style="color:#e6b873;"><?php echo htmlspecialchars($nombre); ?></strong></p>',
            '<div class="pasos">',
                '<p><strong>1.</strong> Lee con atencion el enigma del cerro sobre el <strong>Chikon Tokosho</strong> y decide si es <strong>VERDADERO</strong> o <strong>FALSO</strong>.</p>',
                '<p><strong>2.</strong> Si <strong>aciertas</strong>, tu Antorcha Sagrada avanzara para resguardar la sombra del Chikon dentro del Santuario.</p>',
                '<p><strong>3.</strong> Si te <strong>equivocas</strong>, la luz retrocedera y el Chikon Tokosho se acercara amenazante desde las sombras.</p>',
            '</div>',
            '<button id="btn-start" class="btn-pulso" style="font-size:13px; padding:14px 36px;">COMENZAR RITUAL</button>',
        '</div>',
    '</div>',
    '<div id="p-noti" class="overlay oculto">',
        '<div class="pergamino" style="max-width:520px;">',
            '<h2 id="noti-tit" style="font-size:22px; margin-bottom:12px;"></h2>',
            '<p id="noti-msg" style="font-size:14.5px; line-height:1.65; color:#e8dccf; margin-bottom:24px;"></p>',
            '<button id="btn-noti-cerrar" class="btn-pulso">SIGUIENTE ENIGMA</button>',
        '</div>',
    '</div>',
    '<div class="container">',
        '<div class="header-stats">',
            '<span class="stat-pill">Explorador: <?php echo htmlspecialchars($nombre); ?></span>',
            '<span class="stat-pill">Sabiduria: <span id="hud-xp">0</span> / 100 XP</span>',
            '<span class="stat-pill">Racha: <span id="hud-racha">0</span></span>',
        '</div>',
        '<h1 class="titulo-top">LA SOMBRA GUARDADA DEL CHIKON</h1>',
        '<p class="subtitulo-top">Responde con sabiduria para guiar la luz sagrada del cerro</p>',
        '<div class="panel">',
            '<span class="etiqueta-pregunta">Enigma del Guardian del Cerro</span>',
            '<div class="pregunta-box" id="txt-pregunta">Invocando sabiduria del cerro...</div>',
            '<div class="fila-botones">',
                '<button id="btn-v" class="btn-verdadero">VERDADERO</button>',
                '<button id="btn-f" class="btn-falso">FALSO</button>',
            '</div>',
        '</div>',
        '<div class="canvas-wrapper">',
            '<canvas id="canvasSombra" width="800" height="430"></canvas>',
        '</div>',
        '<div class="footer-acciones">',
            '<button id="btn-cambiar" class="luz-btn">CAMBIAR ENIGMA</button>',
            '<button id="btn-mapa" class="luz-btn">IR AL MAPA</button>',
        '</div>',
    '</div>'
].join('');

function sonidoRitual(tipo) {
    try {
        const audioCtx = new (window.AudioContext || window.webkitAudioContext)();
        const osc = audioCtx.createOscillator();
        const gain = audioCtx.createGain();
        osc.connect(gain);
        gain.connect(audioCtx.destination);

        if (tipo === 'clic') {
            osc.type = 'triangle';
            osc.frequency.setValueAtTime(340, audioCtx.currentTime);
            osc.frequency.exponentialRampToValueAtTime(500, audioCtx.currentTime + 0.08);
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
            osc.frequency.setValueAtTime(140, audioCtx.currentTime);
            osc.frequency.linearRampToValueAtTime(65, audioCtx.currentTime + 0.45);
            gain.gain.setValueAtTime(0.16, audioCtx.currentTime);
            gain.gain.exponentialRampToValueAtTime(0.001, audioCtx.currentTime + 0.48);
            osc.start(); osc.stop(audioCtx.currentTime + 0.48);
        }
    } catch (e) {}
}

const cvs = document.getElementById("canvasSombra");
const ctx = cvs.getContext("2d");

let xp = 0;
let racha = 0;
let t = 0;
let qAct = {};
let bloqueado = false;

let luzX = 160;
let luzObjetivoX = 160;
let chikonX = 560;
let chikonObjetivoX = 560;
let chikonEscala = 1.0;
let chikonObjetivoEscala = 1.0;
let estadoChikon = "normal";

const roca = { x: 370, y: 270, r: 42 };

const preguntas = [
    { q: "El Chikon Tokosho es representado como un jinete rubio montado en un imponente caballo blanco.", a: true, dato: "En la tradicion mazateca, el Chikon Tokosho aparece como un jinete de cabello dorado sobre un caballo blanco en lo alto de los cerros." },
    { q: "El Chikon Tokosho vive en las profundidades costeras del oceano Pacifico.", a: false, dato: "Falso. El Chikon Tokosho habita en los cerros sagrados y cuevas de la Sierra Mazateca, como el Cerro de la Adoracion." },
    { q: "Los guardianes que cuidan la entrada de la cueva del Chikon son feroces coyotes.", a: true, dato: "Verdadero. Las leyendas cuentan que coyotes y serpientes custodian las riquezas y secretos de su morada." },
    { q: "El Chikon Tokosho es considerado por la cultura mazateca como protector de la agricultura.", a: true, dato: "Verdadero. Los campesinos le piden permiso y bendiciones para tener buenas cosechas de maiz y cafe." },
    { q: "Esta deidad ancestral odia el maiz y destruye las cosechas de Huautla.", a: false, dato: "Falso. Es el dueno y protector de la naturaleza y las cosechas; solo castiga a quienes actuan con avaricia." },
    { q: "El Chikon es un espiritu de la naturaleza que protege los cerros de los cazadores ambiciosos.", a: true, dato: "Verdadero. Quienes cazan sin necesidad o danan el monte corren el peligro de perderse en su niebla." },
    { q: "Los curanderos usan hongos sagrados para comunicarse con el gran Chikon Tokosho.", a: true, dato: "Verdadero. En las veladas ceremoniales mazatecas se invoca su sabiduria para sanar el espiritu." }
];

const estrellas = Array.from({length: 45}, () => ({
    x: Math.random() * 800,
    y: Math.random() * 210,
    r: Math.random() * 1.6 + 0.5,
    fase: Math.random() * Math.PI * 2
}));

const nieblas = Array.from({length: 6}, (_, i) => ({
    x: i * 160,
    y: 230 + (i % 3) * 38,
    w: 260 + Math.random() * 120,
    h: 35 + Math.random() * 20,
    v: 0.25 + (i % 2) * 0.15
}));

const destellos = Array.from({length: 50}, () => ({
    x: Math.random() * 800,
    y: Math.random() * 430,
    r: Math.random() * 2.4 + 1,
    vx: (Math.random() - 0.5) * 0.5,
    vy: -Math.random() * 0.5 - 0.15,
    color: Math.random() > 0.35 ? "#e6b873" : "#ff9f1c",
    fase: Math.random() * 6
}));

function resetearEscena() {
    luzObjetivoX = 160;
    chikonObjetivoX = 560;
    chikonObjetivoEscala = 1.0;
    estadoChikon = "normal";
    bloqueado = false;
}

let indicesPreguntas = [];

function nuevaPregunta() {
    sonidoRitual('clic');
    resetearEscena();

    if (indicesPreguntas.length === 0) {
        indicesPreguntas = preguntas.map((_, i) => i);
    }

    const posAleatoria = Math.floor(Math.random() * indicesPreguntas.length);
    const indiceElegido = indicesPreguntas.splice(posAleatoria, 1)[0];

    qAct = preguntas[indiceElegido];
    document.getElementById("txt-pregunta").innerText = qAct.q;
}

function mostrarNoti(tit, msg, ok) {
    const el = document.getElementById("noti-tit");
    el.innerText = tit;
    el.style.color = ok ? "#6ee7b7" : "#ff8fa3";
    document.getElementById("noti-msg").innerText = msg;
    document.getElementById("p-noti").classList.remove("oculto");
}

function cerrarNoti() {
    sonidoRitual('clic');
    document.getElementById("p-noti").classList.add("oculto");
    if (xp >= 100) {
        mostrarNoti("BENDICION DEL CERRO", "Has alcanzado los 100 XP de sabiduria mazateca. El Chikon Tokosho te reconoce como guardian.", true);
        xp = 0;
        document.getElementById("hud-xp").innerText = xp;
        return;
    }
    nuevaPregunta();
}

function evaluar(respuestaUsuario) {
    if (bloqueado) return;
    bloqueado = true;

    if (respuestaUsuario === qAct.a) {
        sonidoRitual('ok');
        estadoChikon = "protegido";
        luzObjetivoX = 285;
        chikonObjetivoX = 670;
        chikonObjetivoEscala = 0.95;

        xp += 25;
        racha++;
        document.getElementById("hud-xp").innerText = xp;
        document.getElementById("hud-racha").innerText = racha;

        setTimeout(() => {
            mostrarNoti("SABIDURIA ANCESTRAL (+25 XP)", "Correcto. La luz sagrada ha resguardado al Chikon. " + qAct.dato, true);
        }, 1150);
    } else {
        sonidoRitual('err');
        estadoChikon = "ataque";
        luzObjetivoX = 85;
        chikonObjetivoX = 415;
        chikonObjetivoEscala = 1.65;

        racha = 0;
        document.getElementById("hud-racha").innerText = racha;
        document.body.classList.add("flash-dano");
        setTimeout(() => document.body.classList.remove("flash-dano"), 600);

        setTimeout(() => {
            mostrarNoti("EL CHIKON SE ACERCA", "Respuesta incorrecta. El espiritu del cerro detecto tu duda. " + qAct.dato, false);
        }, 1250);
    }
}

document.getElementById("btn-start").onclick = () => {
    sonidoRitual('ok');
    document.getElementById("p-inicio").classList.add("oculto");
    nuevaPregunta();
};
document.getElementById("btn-noti-cerrar").onclick = cerrarNoti;
document.getElementById("btn-v").onclick = () => evaluar(true);
document.getElementById("btn-f").onclick = () => evaluar(false);
document.getElementById("btn-cambiar").onclick = nuevaPregunta;
document.getElementById("btn-mapa").textContent = "VOLVER A JUEGOS";
document.getElementById("btn-mapa").onclick = () => { location.href = '../tarjetas_juegos/canada.php'; };
function dibujarEscena() {
t++;
luzX += (luzObjetivoX - luzX) * 0.08;
chikonX += (chikonObjetivoX - chikonX) * 0.08;
chikonEscala += (chikonObjetivoEscala - chikonEscala) * 0.08;
let cielo = ctx.createLinearGradient(0, 0, 0, cvs.height);
if (estadoChikon === "ataque") {
cielo.addColorStop(0, "#1f0409");
cielo.addColorStop(0.55, "#4a0e1a");
cielo.addColorStop(1, "#1c0508");
} else {
cielo.addColorStop(0, "#120603");
cielo.addColorStop(0.55, "#2b1008");
cielo.addColorStop(0.9, "#4a1e0d");
cielo.addColorStop(1, "#180803");
}
ctx.fillStyle = cielo;
ctx.fillRect(0, 0, cvs.width, cvs.height);
estrellas.forEach(e => {
let brillo = 0.3 + Math.sin(t * 0.05 + e.fase) * 0.5;
ctx.fillStyle = "rgba(255, 241, 208, " + Math.max(0.1, brillo) + ")";
ctx.beginPath();
ctx.arc(e.x, e.y, e.r, 0, Math.PI * 2);
ctx.fill();
});
ctx.save();
ctx.shadowBlur = 45;
ctx.shadowColor = estadoChikon === "ataque" ? "#ff4d6d" : "#e6b873";
ctx.fillStyle = estadoChikon === "ataque" ? "#ffd6de" : "#fff1d0";
ctx.beginPath();
ctx.arc(130, 82, 32, 0, Math.PI * 2);
ctx.fill();
ctx.restore();
let gradMonte1 = ctx.createLinearGradient(0, 150, 0, 360);
gradMonte1.addColorStop(0, "#36150a");
gradMonte1.addColorStop(1, "#1a0904");
ctx.fillStyle = gradMonte1;
ctx.beginPath();
ctx.moveTo(0, 330); ctx.lineTo(140, 175); ctx.lineTo(310, 285); ctx.lineTo(490, 155); ctx.lineTo(670, 275); ctx.lineTo(800, 190); ctx.lineTo(800, 430); ctx.lineTo(0, 430);
ctx.fill();
nieblas.forEach(n => {
n.x += n.v;
if (n.x > cvs.width + 150) n.x = -n.w;
let gradNiebla = ctx.createRadialGradient(n.x, n.y, 10, n.x, n.y, n.w * 0.5);
gradNiebla.addColorStop(0, estadoChikon === "ataque" ? "rgba(255, 77, 109, 0.12)" : "rgba(230, 184, 115, 0.10)");
gradNiebla.addColorStop(1, "rgba(0, 0, 0, 0)");
ctx.fillStyle = gradNiebla;
ctx.beginPath();
ctx.ellipse(n.x, n.y, n.w * 0.5, n.h, 0, 0, Math.PI * 2);
ctx.fill();
});
let gradMonte2 = ctx.createLinearGradient(0, 210, 0, 390);
gradMonte2.addColorStop(0, "#240d05");
gradMonte2.addColorStop(1, "#120502");
ctx.fillStyle = gradMonte2;
ctx.beginPath();
ctx.moveTo(0, 360); ctx.lineTo(210, 235); ctx.lineTo(410, 335); ctx.lineTo(600, 215); ctx.lineTo(800, 315); ctx.lineTo(800, 430); ctx.lineTo(0, 430);
ctx.fill();
let gradSuelo = ctx.createLinearGradient(0, 365, 0, 430);
gradSuelo.addColorStop(0, "#1c0a04");
gradSuelo.addColorStop(1, "#0a0301");
ctx.fillStyle = gradSuelo;
ctx.fillRect(0, 365, cvs.width, 65);
let santX = 610;
ctx.fillStyle = estadoChikon === "protegido" ? "rgba(27, 122, 86, 0.28)" : "rgba(10, 3, 1, 0.65)";
ctx.fillRect(santX, 0, 190, cvs.height);
ctx.strokeStyle = estadoChikon === "protegido" ? "#6ee7b7" : "rgba(184, 122, 61, 0.5)";
ctx.lineWidth = 2;
ctx.setLineDash([7, 6]);
ctx.beginPath(); ctx.moveTo(santX, 0); ctx.lineTo(santX, cvs.height); ctx.stroke();
ctx.setLineDash([]);
ctx.fillStyle = estadoChikon === "protegido" ? "#6ee7b7" : "#b87a3d";
ctx.font = "bold 11px 'Cinzel', serif";
ctx.textAlign = "center";
ctx.fillText(estadoChikon === "protegido" ? "SANTUARIO ACTIVO" : "SANTUARIO DEL CERRO", santX + 95, 405);
ctx.textAlign = "left";
let radioLuz = 130 + (luzX - 85) * 0.45;
let haz = ctx.createRadialGradient(luzX, roca.y, 10, luzX + 60, roca.y, radioLuz * 1.6);
haz.addColorStop(0, "rgba(255, 209, 102, 0.55)");
haz.addColorStop(0.5, "rgba(242, 166, 65, 0.18)");
haz.addColorStop(1, "rgba(242, 166, 65, 0)");
ctx.fillStyle = haz;
ctx.beginPath();
ctx.arc(luzX + 40, roca.y, radioLuz * 1.6, 0, Math.PI * 2);
ctx.fill();
ctx.fillStyle = "rgba(0, 0, 0, 0.6)";
ctx.beginPath();
ctx.ellipse(roca.x + 15, 375, 55, 10, 0, 0, Math.PI * 2);
ctx.fill();
ctx.save();
ctx.shadowBlur = 20;
ctx.shadowColor = "#e6b873";
let gradRoca = ctx.createRadialGradient(roca.x - 12, roca.y - 12, 5, roca.x, roca.y, roca.r);
gradRoca.addColorStop(0, "#4a230d");
gradRoca.addColorStop(1, "#1c0b04");
ctx.fillStyle = gradRoca;
ctx.strokeStyle = "#d4954a";
ctx.lineWidth = 2.5;
ctx.beginPath(); ctx.arc(roca.x, roca.y, roca.r, 0, Math.PI * 2); ctx.fill(); ctx.stroke();
ctx.strokeStyle = "rgba(230, 184, 115, 0.65)";
ctx.beginPath(); ctx.arc(roca.x, roca.y, roca.r * 0.55, 0, Math.PI * 2); ctx.stroke();
ctx.restore();
let temblor = estadoChikon === "ataque" ? (Math.random() - 0.5) * 10 : 0;
let flotarY = Math.sin(t * 0.07) * 9;
let cx = chikonX + temblor;
let cy = (roca.y - 10) + flotarY;
let r = 42 * chikonEscala;
ctx.fillStyle = "rgba(0, 0, 0, 0.55)";
ctx.beginPath();
ctx.ellipse(cx, 378, r * 1.1, 11 * chikonEscala, 0, 0, Math.PI * 2);
ctx.fill();
ctx.save();
let colorAura = estadoChikon === "protegido" ? "#6ee7b7" : (estadoChikon === "ataque" ? "#ff4d6d" : "#e6b873");
ctx.shadowBlur = estadoChikon === "ataque" ? 40 : 25;
ctx.shadowColor = colorAura;
ctx.fillStyle = estadoChikon === "ataque" ? "rgba(80, 10, 22, 0.96)" : "rgba(16, 6, 3, 0.95)";
ctx.beginPath();
ctx.moveTo(cx - r * 0.85, cy);
ctx.quadraticCurveTo(cx - r * 1.3 + Math.sin(t * 0.12) * 10, cy + r * 1.4, cx - r * 0.6, cy + r * 1.85);
ctx.quadraticCurveTo(cx, cy + r * 1.6 + Math.cos(t * 0.1) * 6, cx + r * 0.7, cy + r * 1.85);
ctx.quadraticCurveTo(cx + r * 1.3 + Math.sin(t * 0.12) * 10, cy + r * 1.4, cx + r * 0.85, cy);
ctx.closePath();
ctx.fill();
ctx.beginPath();
ctx.arc(cx, cy + r * 0.25, r * 0.95, 0, Math.PI * 2);
ctx.arc(cx, cy - r * 0.55, r * 0.68, 0, Math.PI * 2);
ctx.fill();
ctx.strokeStyle = colorAura;
ctx.lineWidth = 3 * chikonEscala;
ctx.lineCap = "round";
ctx.beginPath();
ctx.moveTo(cx - r * 0.3, cy - r * 1.05);
ctx.lineTo(cx - r * 0.8, cy - r * 1.85);
ctx.moveTo(cx - r * 0.55, cy - r * 1.4);
ctx.lineTo(cx - r * 0.3, cy - r * 1.75);
ctx.moveTo(cx + r * 0.3, cy - r * 1.05);
ctx.lineTo(cx + r * 0.8, cy - r * 1.85);
ctx.moveTo(cx + r * 0.55, cy - r * 1.4);
ctx.lineTo(cx + r * 0.3, cy - r * 1.75);
ctx.stroke();
let parpadeo = (t % 150 < 7 && estadoChikon !== "ataque") ? 0.5 : 4.2 * chikonEscala;
ctx.fillStyle = estadoChikon === "ataque" ? "#ff4d6d" : (estadoChikon === "protegido" ? "#6ee7b7" : "#ffd166");
ctx.beginPath();
ctx.ellipse(cx - 11 * chikonEscala, cy - r * 0.55, 4.5 * chikonEscala, parpadeo, estadoChikon === "ataque" ? 0.25 : 0, 0, Math.PI * 2);
ctx.ellipse(cx + 11 * chikonEscala, cy - r * 0.55, 4.5 * chikonEscala, parpadeo, estadoChikon === "ataque" ? -0.25 : 0, 0, Math.PI * 2);
ctx.fill();
ctx.restore();
ctx.fillStyle = "#3d1c09";
ctx.fillRect(luzX - 4, roca.y + 10, 8, 95);
ctx.save();
ctx.shadowBlur = 25 + Math.sin(t * 0.25) * 8;
ctx.shadowColor = "#ff9f1c";
ctx.fillStyle = "#f2a641";
ctx.beginPath();
ctx.arc(luzX, roca.y, 18 + Math.sin(t * 0.2) * 2, 0, Math.PI * 2);
ctx.fill();
ctx.fillStyle = "#fff8eb";
ctx.beginPath();
ctx.arc(luzX, roca.y, 9 + Math.cos(t * 0.3) * 2, 0, Math.PI * 2);
ctx.fill();
ctx.restore();
destellos.forEach(p => {
p.x += p.vx;
p.y += p.vy;
if (p.y < 0) p.y = cvs.height;
if (p.x < 0 || p.x > cvs.width) p.vx *= -1;
ctx.globalAlpha = 0.4 + Math.sin(t * 0.08 + p.fase) * 0.45;
ctx.fillStyle = estadoChikon === "ataque" ? "#ff4d6d" : p.color;
ctx.beginPath();
ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
ctx.fill();
});
ctx.globalAlpha = 1;
requestAnimationFrame(dibujarEscena);
}
const pFondo = document.getElementById("particulas-fondo");
const pCtx = pFondo.getContext("2d");
function ajustarFondo() {
pFondo.width = window.innerWidth;
pFondo.height = window.innerHeight;
}
window.addEventListener("resize", ajustarFondo);
ajustarFondo();
let chispasFondo = Array.from({length: 50}, (_, i) => ({
x: i < 28 ? Math.random() * (pFondo.width * 0.25) : Math.random() * pFondo.width,
y: i < 28 ? pFondo.height - Math.random() * (pFondo.height * 0.35) : Math.random() * pFondo.height,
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
c.x = i < 28 ? Math.random() * (pFondo.width * 0.25) : Math.random() * pFondo.width;
}
pCtx.beginPath();
pCtx.arc(c.x, c.y, c.r, 0, Math.PI * 2);
pCtx.fillStyle = "rgba(242, 166, 65, " + c.alpha + ")";
pCtx.fill();
});
requestAnimationFrame(animarFondo);
}
nuevaPregunta();
dibujarEscena();
animarFondo();

</script>
</body>
</html>
