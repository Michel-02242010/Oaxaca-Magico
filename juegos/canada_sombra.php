<?php
session_start();
$nombre = isset($_SESSION['alumno_nombre']) ? $_SESSION['alumno_nombre'] : "Explorador";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>La Sombra Guardada - Oaxaca Mágico</title>
    <link href="https://googleapis.com" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            background: radial-gradient(circle at top, #4a154b 0%, #240b36 45%, #12071f 100%);
            color: #fff8eb; font-family: 'Poppins', sans-serif;
            text-align: center; padding: 15px; min-height: 100vh; user-select: none;
        }
        /* OVERLAYS Y PERGAMINOS */
        .overlay {
            position: fixed; inset: 0; background: rgba(24, 8, 38, 0.92); backdrop-filter: blur(8px);
            display: flex; justify-content: center; align-items: center; z-index: 99; padding: 15px; transition: 0.4s;
        }
        .oculto { opacity: 0; pointer-events: none; transform: scale(0.95); }
        .pergamino {
            background: linear-gradient(155deg, #fffdf9 0%, #f7e4c1 100%); color: #2b1408;
            border: 3px solid #e09f3e; border-radius: 18px; padding: 30px 35px; max-width: 720px; width: 100%;
            box-shadow: 0 0 40px rgba(224, 159, 62, 0.5), 0 0 0 5px #3d123f;
        }
        .badge {
            display: inline-block; background: #9e1946; color: #ffd166; font-family: 'Cinzel', serif;
            font-size: 11px; font-weight: 700; letter-spacing: 2px; padding: 4px 14px; border-radius: 20px; margin-bottom: 8px;
        }
        h1, h2 { font-family: 'Cinzel', serif; color: #8f143b; font-weight: 900; }
        .pasos {
            text-align: left; background: rgba(224, 159, 62, 0.16); padding: 16px 22px;
            border-left: 5px solid #9e1946; border-radius: 10px; margin: 18px 0; font-size: 14px; line-height: 1.6;
        }
        /* CONTROLES Y BOTONES */
        .container { max-width: 820px; margin: 0 auto; }
        .titulo-top {
            color: #ffd166; font-size: 24px; margin-bottom: 12px;
            text-shadow: 0 0 18px rgba(255, 209, 102, 0.7), 0 3px 6px rgba(0,0,0,0.6);
        }
        .panel {
            background: linear-gradient(160deg, #fffdf9 0%, #f5e1bc 100%); color: #2b1408;
            border: 3px solid #e09f3e; border-radius: 16px; padding: 16px 22px; margin-bottom: 14px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.45);
        }
        .pregunta-box {
            background: rgba(158, 25, 70, 0.08); border: 1px solid rgba(158, 25, 70, 0.25);
            border-radius: 10px; padding: 10px 15px; font-weight: 700; font-size: 15px; margin-bottom: 12px; min-height: 48px;
            display: flex; align-items: center; justify-content: center;
        }
        .fila-botones { display: flex; flex-wrap: wrap; justify-content: center; gap: 10px; align-items: center; }
        button {
            font-family: 'Cinzel', serif; font-weight: 700; font-size: 13px; padding: 11px 22px;
            border-radius: 10px; border: 2px solid #ffd166; cursor: pointer; transition: 0.2s;
            background: linear-gradient(180deg, #b5174b 0%, #780c30 100%); color: #fff;
            box-shadow: 0 4px 12px rgba(120, 12, 48, 0.4);
        }
        button:hover { transform: translateY(-2px); filter: brightness(1.12); box-shadow: 0 6px 18px rgba(255, 209, 102, 0.5); }
        button.luz-btn { background: linear-gradient(180deg, #3b185f 0%, #210b38 100%); color: #ffd166; }
        /* CANVAS MÁGICO */
        canvas {
            width: 100%; max-width: 800px; height: auto; border: 4px solid #e09f3e; border-radius: 16px;
            box-shadow: 0 0 35px rgba(224, 159, 62, 0.4); display: block; margin: 0 auto;
        }
        .flash-dano { animation: sacudir 0.35s ease 2; }
        @keyframes sacudir { 50% { filter: hue-rotate(-40deg) saturate(2); transform: translateX(4px); } }
    </style>
</head>
<body>

<!-- PANTALLA INICIAL -->
<div id="p-inicio" class="overlay">
    <div class="pergamino">
        <span class="badge">Sierra Mazateca • Oaxaca Mágico</span>
        <h1 style="font-size:25px;">🕯️ NIVEL 3: La Sombra Guardada</h1>
        <p style="color:#784212; font-weight:600; margin-top:4px;">Ritual de Sigilo • Explorador: <?= htmlspecialchars($nombre) ?></p>
        <div class="pasos">
            <p><strong>1.</strong> Mueve tu <strong>Antorcha de Copal 🔥</strong> con las flechas <strong>⬅️ / ➡️</strong> o los botones.</p>
            <p><strong>2.</strong> Proyecta la sombra del <strong>Chikón Tokosho</strong> detrás del monolito sagrado.</p>
            <p><strong>3.</strong> <strong>MISIÓN:</strong> Oculta su silueta dentro del <strong>Santuario Místico</strong> (franja derecha) y responde el enigma ancestral.</p>
        </div>
        <button id="btn-start" style="font-size:15px; padding:14px 36px;">✨ ENCENDER ANTORCHA MÁGICA</button>
    </div>
</div>

<!-- POPUP RESULTADO -->
<div id="p-noti" class="overlay oculto">
    <div class="pergamino" style="max-width:500px;">
        <h2 id="noti-tit" style="font-size:22px; margin-bottom:10px;"></h2>
        <p id="noti-msg" style="font-size:15px; line-height:1.6; margin-bottom:20px;"></p>
        <button onclick="cerrarNoti()">CONTINUAR RITUAL</button>
    </div>
</div>

<div class="container">
    <h2 class="titulo-top">⛰️ LA SOMBRA GUARDADA DEL CHIKÓN</h2>
    <div class="panel">
        <div class="pregunta-box" id="txt-pregunta">Invocando sabiduría del cerro...</div>
        <div class="fila-botones">
            <button class="luz-btn" onclick="moverLuz(-20)">⬅️ Mover Luz</button>
            <button class="luz-btn" onclick="moverLuz(20)">Mover Luz ➡️</button>
            <span style="color:#b88328; font-weight:bold;">|</span>
            <button onclick="evaluar(true)">✨ VERDADERO</button>
            <button onclick="evaluar(false)">🍂 FALSO</button>
        </div>
    </div>
    <canvas id="canvasSombra" width="800" height="450"></canvas>
</div>

<script>
const cvs = document.getElementById("canvasSombra"), ctx = cvs.getContext("2d");
let luzX = 190, alerta = false, xp = 0, t = 0, qAct = {};
const roca = { x: 400, y: 260, r: 40 }, limiteX = 635;

const preguntas = [
    { q: "¿El Chikón Tokosho es representado como un jinete rubio montado en un imponente caballo blanco?", a: true },
    { q: "¿El Chikón Tokosho vive en las profundidades costeras del océano Pacífico?", a: false },
    { q: "¿Los guardianes que cuidan la entrada de la cueva del Chikón son feroces coyotes?", a: true },
    { q: "¿El Chikón Tokosho es considerado por la cultura mazateca como protector de la agricultura?", a: true },
    { q: "¿Esta deidad ancestral odia el maíz y destruye las cosechas de Huautla?", a: false },
    { q: "¿El Chikón es un espíritu de la naturaleza que protege los cerros de los cazadores ambiciosos?", a: true },
    { q: "¿Los curanderos usan hongos sagrados para comunicarse con el gran Chikón Tokosho?", a: true }
];

const destellos = Array.from({length: 55}, () => ({
    x: Math.random() * 800, y: Math.random() * 450,
    r: Math.random() * 2.5 + 1, vx: (Math.random() - 0.5) * 0.6, vy: -Math.random() * 0.5 - 0.15,
    color: Math.random() > 0.4 ? "#ffd166" : "#ff758f", fase: Math.random() * 6
}));

function nuevaPregunta() {
    qAct = preguntas[Math.floor(Math.random() * preguntas.length)];
    document.getElementById("txt-pregunta").innerText = qAct.q;
}

document.getElementById("btn-start").onclick = () => {
    document.getElementById("p-inicio").classList.add("oculto");
    nuevaPregunta();
};

window.onkeydown = e => {
    if (e.key === "ArrowLeft") moverLuz(-20);
    if (e.key === "ArrowRight") moverLuz(20);
};

function moverLuz(d) {
    if (luzX + d >= 60 && luzX + d <= 340) luzX += d;
}

function mostrarNoti(tit, msg, ok) {
    const el = document.getElementById("noti-tit");
    el.innerText = tit;
    el.style.color = ok ? "#1b7a3d" : "#9e1946";
    document.getElementById("noti-msg").innerText = msg;
    document.getElementById("p-noti").classList.remove("oculto");
}

function cerrarNoti() {
    document.getElementById("p-noti").classList.add("oculto");
    if (xp >= 100) {
        mostrarNoti("👑 ¡BENDICIÓN DEL CERRO! 👑", "¡Has completado los 100 XP de sabiduría oaxaqueña! El Chikón Tokosho protege tu camino.", true);
        xp = 0;
    }
    nuevaPregunta();
}

function evaluar(ans) {
    if (ans === qAct.a) {
        alerta = true;
        setTimeout(() => {
            let sx = roca.x + (roca.x - luzX) * 1.5;
            if (sx > limiteX) {
                xp += 50;
                mostrarNoti("🏆 ¡MAGIA ANCESTRAL! 🏆", "¡Perfecto! Resguardaste la silueta del Chikón dentro del santuario de penumbra. (+50 XP)", true);
            } else {
                document.body.classList.add("flash-dano");
                setTimeout(() => document.body.classList.remove("flash-dano"), 600);
                mostrarNoti("🚨 ¡SOMBRA EXPUESTA! 🚨", "La respuesta es correcta, pero la luz dejó al Chikón fuera de la zona segura. ¡Mueve la luz más a la izquierda!", false);
            }
            alerta = false; luzX = 190;
        }, 750);
    } else {
        document.body.classList.add("flash-dano");
        setTimeout(() => document.body.classList.remove("flash-dano"), 600);
        mostrarNoti("🕯️ NIEBLA MÍSTICA 🕯️", "La leyenda dice lo contrario y el guardián detectó tu antorcha. ¡Inténtalo de nuevo!", false);
        luzX = 190;
    }
}

function dibujarEscena() {
    t++;
    // 1. Cielo Crepuscular Mágico de Oaxaca (Morado, Magenta y Ámbar)
    let cielo = ctx.createLinearGradient(0, 0, 0, cvs.height);
    cielo.addColorStop(0, "#2b0f4c");
    cielo.addColorStop(0.55, "#6b1d5c");
    cielo.addColorStop(0.88, "#b84a39");
    cielo.addColorStop(1, "#3b1224");
    ctx.fillStyle = cielo;
    ctx.fillRect(0, 0, cvs.width, cvs.height);

    // 2. Luna Mística con Halo Dorado
    ctx.save();

ctx.shadowBlur = 45; ctx.shadowColor = "#ffd166";
ctx.fillStyle = "#fff3cc";
ctx.beginPath(); ctx.arc(125, 90, 34, 0, Math.PI * 2); ctx.fill();
ctx.restore();
// 3. Montañas de la Sierra Mazateca en capas de color
ctx.fillStyle = "#3d1347";
ctx.beginPath();
ctx.moveTo(0, 340); ctx.lineTo(150, 190); ctx.lineTo(330, 300); ctx.lineTo(500, 175); ctx.lineTo(680, 290); ctx.lineTo(800, 210); ctx.lineTo(800, 450); ctx.lineTo(0, 450);
ctx.fill();
ctx.fillStyle = "#240a30";
ctx.beginPath();
ctx.moveTo(0, 370); ctx.lineTo(220, 250); ctx.lineTo(420, 350); ctx.lineTo(610, 230); ctx.lineTo(800, 330); ctx.lineTo(800, 450); ctx.lineTo(0, 450);
ctx.fill();
// Suelo ceremonial
ctx.fillStyle = "#180621";
ctx.fillRect(0, 395, cvs.width, 55);
// 4. Zona Segura Derecha (Santuario Violeta Profundo)
ctx.fillStyle = "rgba(18, 5, 30, 0.72)";
ctx.fillRect(limiteX, 0, cvs.width - limiteX, cvs.height);
ctx.strokeStyle = "#ffd166"; ctx.lineWidth = 3; ctx.setLineDash([8, 6]);
ctx.beginPath(); ctx.moveTo(limiteX, 0); ctx.lineTo(limiteX, cvs.height); ctx.stroke();
ctx.setLineDash([]);
ctx.fillStyle = "#ffd166"; ctx.font = "bold 11px 'Cinzel', serif";
ctx.fillText("SANTUARIO DE", limiteX + 32, 420);
ctx.fillText("PENUMBRA", limiteX + 44, 435);
// 5. Haz de Luz Cálida de Cempasúchil
let haz = ctx.createLinearGradient(luzX, roca.y, roca.x + 80, roca.y);
haz.addColorStop(0, "rgba(255, 209, 102, 0.42)");
haz.addColorStop(1, "rgba(255, 117, 143, 0.03)");
ctx.fillStyle = haz;
ctx.beginPath();
ctx.moveTo(luzX, roca.y);
ctx.lineTo(roca.x + 50, roca.y - roca.r * 2.6);
ctx.lineTo(roca.x + 50, roca.y + roca.r * 2.6);
ctx.fill();
// 6. Monolito Tallado
ctx.save();
ctx.shadowBlur = 20; ctx.shadowColor = "#ffd166";
ctx.fillStyle = "#361947"; ctx.strokeStyle = "#ffd166"; ctx.lineWidth = 3;
ctx.beginPath(); ctx.arc(roca.x, roca.y, roca.r, 0, Math.PI * 2); ctx.fill(); ctx.stroke();
ctx.beginPath(); ctx.arc(roca.x, roca.y, roca.r * 0.5, 0, Math.PI * 2); ctx.stroke();
ctx.restore();
// 7. Silueta Mágica del Chikón
let sx = roca.x + (roca.x - luzX) * 1.5;
let r = roca.r * 1.3;
ctx.save();
ctx.fillStyle = alerta ? "rgba(230, 57, 70, 0.9)" : "rgba(22, 6, 36, 0.92)";
ctx.shadowBlur = 25; ctx.shadowColor = alerta ? "#ff4d6d" : "#ffd166";
ctx.beginPath();
ctx.arc(sx, roca.y + 18, r * 1.15, 0, Math.PI * 2);
ctx.arc(sx, roca.y - r * 0.5, r * 0.78, 0, Math.PI * 2);
ctx.fill();
ctx.beginPath();
ctx.moveTo(sx - r * 0.5, roca.y - r * 1.1); ctx.lineTo(sx - r, roca.y - r * 2); ctx.lineTo(sx - r * 0.1, roca.y - r * 1.3);
ctx.moveTo(sx + r * 0.5, roca.y - r * 1.1); ctx.lineTo(sx + r, roca.y - r * 2); ctx.lineTo(sx + r * 0.1, roca.y - r * 1.3);
ctx.fill();
ctx.fillStyle = alerta ? "#fff" : "#ffd166";
ctx.beginPath(); ctx.arc(sx - 12, roca.y - 20, 4, 0, Math.PI * 2); ctx.arc(sx + 12, roca.y - 20, 4, 0, Math.PI * 2); ctx.fill();
ctx.restore();
// 8. Antorcha de Fuego
ctx.save();
ctx.shadowBlur = 20 + Math.sin(t * 0.2) * 6; ctx.shadowColor = "#ff9f1c";
ctx.fillStyle = "#e09f3e";
ctx.beginPath(); ctx.arc(luzX, roca.y, 19, 0, Math.PI * 2); ctx.fill();
ctx.restore();
ctx.font = "20px sans-serif";
ctx.fillText("🔥", luzX - 10, roca.y + 7);
// 9. Destellos Mágicos y Luciérnagas de Cempasúchil
destellos.forEach(p => {
p.x += p.vx; p.y += p.vy;
if (p.y < 0) p.y = cvs.height;
if (p.x < 0 || p.x > cvs.width) p.vx *= -1;
ctx.globalAlpha = 0.45 + Math.sin(t * 0.08 + p.fase) * 0.45;
ctx.fillStyle = p.color;
ctx.beginPath(); ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2); ctx.fill();
});
ctx.globalAlpha = 1;
// 10. HUD Flotante
ctx.fillStyle = "rgba(33, 11, 56, 0.85)"; ctx.strokeStyle = "#ffd166"; ctx.lineWidth = 1.5;
ctx.fillRect(18, 15, 210, 32); ctx.strokeRect(18, 15, 210, 32);
ctx.fillRect(cvs.width - 218, 15, 200, 32); ctx.strokeRect(cvs.width - 218, 15, 200, 32);
ctx.fillStyle = "#ffd166"; ctx.font = "bold 12px 'Cinzel', serif";
ctx.fillText("✨ SABIDURÍA: " + xp + " / 100 XP", 28, 36);
ctx.fillStyle = "#fff8eb";
ctx.fillText("🔥 ANTORCHA: " + luzX + "M", cvs.width - 205, 36);
requestAnimationFrame(dibujarEscena);
}
dibujarEscena();
</script>
</body>
</html>
