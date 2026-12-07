<?php 
session_start();
$name = $_SESSION['alumno_nombre'] ?? "Explorador";

$qa = [
    [
        "q" => "El Rey Condoy es el máximo héroe mitológico de un pueblo oaxaqueño muy importante. ¿Cuál es?", 
        "c" => "El pueblo Mixe (los jamás conquistados)", 
        "i" => "El pueblo Zapoteco de los valles",
        "dato" => "Los Mixes se llaman a sí mismos 'Ayuujk jää'y' (gente del idioma florido) y nunca fueron conquistados militarmente."
    ],
    [
        "q" => "¿Qué poder asombroso tenía el Rey Condoy según los relatos de la Sierra Norte?", 
        "c" => "Podía construir palacios y mover cerros en una noche", 
        "i" => "Podía transformarse en un jaguar de fuego",
        "dato" => "Se cuenta que Condoy tenía una fuerza sobrenatural con la que moldeaba las montañas para proteger a su pueblo."
    ],
    [
        "q" => "La majestuosa Sierra Norte es el hogar de Condoy. ¿Qué tipo de naturaleza la caracteriza?", 
        "c" => "Bosques templados llenos de neblina y árboles altos", 
        "i" => "Grandes desiertos áridos con nopales",
        "dato" => "La región Mixe está rodeada de bosques mesófilos de montaña con neblina constante y gran biodiversidad."
    ],
    [
        "q" => "¿Cuál es la montaña más sagrada para el pueblo Mixe donde habita el espíritu de Condoy?", 
        "c" => "El Cerro Zempoaltépetl", 
        "i" => "El Monte Albán",
        "dato" => "Zempoaltépetl significa 'Veinte Divinidades' o 'Veinte Picos' en náhuatl, y desde su cima se pueden ver ambos océanos."
    ],
    [
        "q" => "Según la leyenda, ¿cómo desapareció el Rey Condoy tras defender a su pueblo?", 
        "c" => "Entró a una cueva sagrada prometiendo volver si lo necesitan", 
        "i" => "Se convirtió en una estrella fugaz",
        "dato" => "Los abuelos mixes dicen que Condoy sigue vivo dentro de las cuevas del Zempoaltépetl cuidando su tierra."
    ],
    [
        "q" => "¿De qué manera mágica nació el Rey Condoy según los relatos antiguos?", 
        "c" => "Nació de un huevo gigante encontrado por unos ancianos", 
        "i" => "Cayó del cielo dentro de un meteorito dorado",
        "dato" => "La leyenda cuenta que una pareja de ancianos sin hijos encontró dos huevos: de uno salió Condoy y del otro una serpiente."
    ],
    [
        "q" => "¿Qué animal acompañaba siempre al Rey Condoy como su hermano protector?", 
        "c" => "Una gran serpiente mística", 
        "i" => "Un águila de dos cabezas",
        "dato" => "Su hermana serpiente vivía en las lagunas y lo ayudaba a defender las montañas de los invasores."
    ],
    [
        "q" => "¿Contra qué grandes imperios defendió el Rey Condoy el territorio Mixe?", 
        "c" => "Contra los zapotecos, mexicas y españoles", 
        "i" => "Contra los mayas y toltecas",
        "dato" => "Ni el ejército mexica de Moctezuma ni los conquistadores españoles lograron someter por completo la sierra Mixe."
    ],
    [
        "q" => "¿Cómo se le conoce al Rey Condoy en la lengua original del pueblo Mixe?", 
        "c" => "Kong Oy (Rey Bueno o Rey de Fuego)", 
        "i" => "Quetzalcóatl (Serpiente Emplumada)",
        "dato" => "En lengua ayuujk se pronuncia 'Kong Oy', símbolo de sabiduría, liderazgo y resistencia."
    ],
    [
        "q" => "¿Qué arma o instrumento usaba Condoy para hacer temblar la tierra ante sus enemigos?", 
        "c" => "Un bastón mágico y su poderoso grito de guerra", 
        "i" => "Un arco con flechas de hielo",
        "dato" => "Con solo golpear el suelo con su bastón, podía abrir barrancos para detener a los ejércitos enemigos."
    ],
    [
        "q" => "¿Cuál de estos municipios pertenece a la región de la Sierra Mixe de Oaxaca?", 
        "c" => "Santa María Tlahuitoltepec", 
        "i" => "Puerto Escondido",
        "dato" => "Tlahuitoltepec es famoso mundialmente por su escuela de música y sus blusas bordadas tradicionales."
    ],
    [
        "q" => "¿Qué tradición musical es mundialmente famosa en la tierra del Rey Condoy?", 
        "c" => "Las bandas filarmónicas de viento", 
        "i" => "El mariachi con guitarrón",
        "dato" => "En cada pueblo mixe los niños aprenden a tocar instrumentos de viento desde muy pequeños en bandas comunitarias."
    ],
    [
        "q" => "¿Qué significado tiene la palabra 'Ayuujk', el idioma de la gente de Condoy?", 
        "c" => "Idioma de la montaña o palabra florida", 
        "i" => "Gente del mar profundo",
        "dato" => "El idioma ayuujk es una de las lenguas originarias más ricas y vivas del estado de Oaxaca."
    ],
    [
        "q" => "¿Por qué los enemigos no podían subir a conquistar el reino de Condoy?", 
        "c" => "Porque Condoy envolvía los cerros en espesa neblina y precipicios", 
        "i" => "Porque el reino estaba bajo el agua",
        "dato" => "La geografía accidentada y el clima nublado de la Sierra Norte fueron los mejores aliados del Rey Condoy."
    ],
    [
        "q" => "¿Qué bebida tradicional sagrada se comparte en las fiestas de la Sierra Mixe?", 
        "c" => "El tepache y el mezcal de maguey silvestre", 
        "i" => "El chocolate frío con nieve",
        "dato" => "Antes de iniciar una celebración o pedimento, se ofrece un poco de bebida a la Madre Tierra en agradecimiento."
    ],
    [
        "q" => "¿Qué representa el fuego en las ceremonias del Cerro Zempoaltépetl?", 
        "c" => "La energía vital y la presencia del espíritu de Condoy", 
        "i" => "El final del invierno",
        "dato" => "Los pobladores suben a la cima del cerro a encender velas y pedir bienestar para sus cosechas y familias."
    ],
    [
        "q" => "¿Qué cultivo es la base de la alimentación y los rituales en el pueblo de Condoy?", 
        "c" => "El maíz nativo de colores", 
        "i" => "El trigo dorado",
        "dato" => "En las montañas mixes se cultivan variedades únicas de maíz blanco, amarillo, rojo y negro."
    ],
    [
        "q" => "¿Qué tipo de organización comunitaria distingue al pueblo del Rey Condoy?", 
        "c" => "El Tequio (trabajo colectivo gratuito para el bien común)", 
        "i" => "El comercio marítimo con otros países",
        "dato" => "Gracias al Tequio, las comunidades construyen sus propios caminos, escuelas y espacios públicos unidos."
    ],
    [
        "q" => "¿Cuál es uno de los platillos más representativos de la región Mixe?", 
        "c" => "El caldo de guajolote y los tamales de amarillo", 
        "i" => "El pescado a la talla",
        "dato" => "El caldo de guajolote con hierbas de olor de la sierra es el platillo principal en las fiestas patronales."
    ],
    [
        "q" => "¿Qué enseñanza principal deja la leyenda del Rey Condoy a los niños de Oaxaca?", 
        "c" => "Amar, respetar y defender la naturaleza y la cultura propia", 
        "i" => "Buscar tesoros de oro escondidos en los ríos",
        "dato" => "Condoy simboliza el orgullo por nuestras raíces y el cuidado sagrado de los bosques y montañas."
    ]
];

$item = $qa[array_rand($qa)];
$opts = [
    ["t" => $item["c"], "ok" => "true"], 
    ["t" => $item["i"], "ok" => "false"]
];
shuffle($opts); 
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>El Rey Condoy - Desafío Ancestral</title>
    <link href="https://googleapis.com" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { 
            background: radial-gradient(circle at top, #2e170a 0%, #140904 100%);
            color: #f5e6d3; 
            font-family: 'Montserrat', sans-serif; 
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 20px;
            overflow-x: hidden;
            position: relative;
        }

        /* Partículas de fuego flotantes */
        #particulas {
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            pointer-events: none;
            z-index: 0;
        }

        .contenedor-principal {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 780px;
            background: rgba(28, 14, 7, 0.85);
            border: 1.5px solid #b87a3d;
            border-radius: 16px;
            padding: 30px;
            box-shadow: 0 0 35px rgba(0, 0, 0, 0.8), inset 0 0 20px rgba(212, 149, 74, 0.1);
            text-align: center;
        }

        /* Encabezado estilo Códice */
        .header-stats {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            padding-bottom: 12px;
            border-bottom: 1px solid rgba(184, 122, 61, 0.3);
            font-size: 14px;
        }

        .badge {
            background: rgba(212, 149, 74, 0.15);
            border: 1px solid #d4954a;
            color: #f7c873;
            padding: 6px 14px;
            border-radius: 20px;
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        h1 { 
            font-family: 'Cinzel', serif;
            font-size: 28px; 
            color: #f7c873;
            text-shadow: 0 2px 10px rgba(247, 200, 115, 0.3);
            letter-spacing: 2px;
            margin-bottom: 6px;
        }

        .subtitulo {
            font-size: 14px;
            color: #d6bfa9;
            margin-bottom: 20px;
        }

        /* Caja de Instrucciones */
        .inst { 
            background: rgba(66, 33, 14, 0.6);
            border: 1px solid #8c5828; 
            border-radius: 10px;
            padding: 12px 18px; 
            margin: 0 auto 25px auto; 
            color: #f5d59b; 
            font-size: 13px;
            line-height: 1.5;
        }

        /* Tablero del Dominó Místico */
        .tablero { 
            background: linear-gradient(145deg, #241107, #170a04); 
            border: 2px solid #9c622b; 
            border-radius: 14px;
            padding: 25px; 
            margin: 0 auto 25px auto; 
            display: flex; 
            justify-content: center;
            box-shadow: inset 0 0 25px rgba(0,0,0,0.8);
            transition: transform 0.3s ease;
        }

        .domino-tablero { 
            display: flex; 
            width: 100%;
            max-width: 540px; 
            min-height: 120px; 
            border: 2px solid #d4954a; 
            background: #2e170b; 
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 8px 20px rgba(0,0,0,0.6);
        }

        .mitad-pregunta { 
            flex: 1.2; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            padding: 16px; 
            font-size: 14px; 
            font-weight: 600; 
            color: #fff3e0;
            line-height: 1.4;
            background: linear-gradient(135deg, #4a230e, #2e1406);
        }

        .zona-drop { 
            flex: 1;
            background: #140904; 
            color: #d4954a; 
            font-family: 'Cinzel', serif;
            font-size: 32px; 
            font-weight: 800;
            border-left: 2px dashed #b87a3d; 
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 15px;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .zona-drop.hover-activo {
            background: rgba(212, 149, 74, 0.25);
            box-shadow: inset 0 0 15px #f7c873;
        }

        .zona-drop.correcta { 
            background: linear-gradient(135deg, #f7c873, #d48c2a); 
            color: #240e04; 
            font-family: 'Montserrat', sans-serif;
            font-size: 14px;
            font-weight: 700;
            border-left: 2px solid #fff;
            animation: pulsoExito 0.5s ease;
        }

        /* Fichas arrastrables */
        .opciones-contenedor {
            display: flex; 
            justify-content: center; 
            gap: 20px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .ficha-opcion {
            display: flex;
            width: 310px;
            min-height: 85px;
            background: linear-gradient(145deg, #3b1c0c, #241006);
            border: 1.5px solid #d4954a;
            border-radius: 12px;
            cursor: grab;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.5);
            transition: all 0.25s ease;
            user-select: none;
        }

        .ficha-opcion:hover {
            transform: translateY(-4px);
            border-color: #ffe09e;
            box-shadow: 0 8px 20px rgba(212, 149, 74, 0.35);
        }

        .ficha-opcion.seleccionada {
            border: 2px solid #ffe09e;
            box-shadow: 0 0 20px rgba(247, 200, 115, 0.7);
            transform: scale(1.03);
        }

        .ficha-icono {
            width: 48px;
            background: #6e3514;
            border-right: 1px solid #b87a3d;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .ficha-texto {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 12px;
            font-size: 13px;
            font-weight: 600;
            color: #ffedd6;
            line-height: 1.35;
        }

        /* Retroalimentación educativa */
        .feedback-box {
            display: none;
            margin: 15px auto 20px auto;
            padding: 16px;
            border-radius: 10px;
            font-size: 14px;
            line-height: 1.5;
            animation: aparecer 0.4s ease;
        }

        .feedback-ok {
            background: rgba(46, 125, 50, 0.25);
            border: 1px solid #66bb6a;
            color: #c8e6c9;
        }

        .feedback-err {
            background: rgba(198, 40, 40, 0.25);
            border: 1px solid #ef5350;
            color: #ffcdd2;
        }

        /* Botones estilo imagen de referencia */
        .botones-fila {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 10px;
        }

        .btn-codice { 
            padding: 12px 26px; 
            background: linear-gradient(180deg, #592b10 0%, #3d1c09 100%);
            color: #f7c873; 
            border: 1.5px solid #d4954a; 
            border-radius: 6px; 
            cursor: pointer; 
            font-family: 'Cinzel', serif;
            font-weight: 700;
            font-size: 13px;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            transition: all 0.25s ease;
            box-shadow: 0 4px 12px rgba(0,0,0,0.4);
        }

        .btn-codice:hover {

background: linear-gradient(180deg, #7a3b16 0%, #52260c 100%);
color: #fff;
border-color: #ffe09e;
box-shadow: 0 0 15px rgba(247, 200, 115, 0.4);
transform: translateY(-2px);
}
.btn-secundario {
background: rgba(25, 12, 5, 0.8);
border-color: #8c5828;
color: #d6bfa9;
}
@keyframes pulsoExito {
0% { transform: scale(0.95); }
50% { transform: scale(1.03); }
100% { transform: scale(1); }
}
@keyframes aparecer {
from { opacity: 0; transform: translateY(-8px); }
to { opacity: 1; transform: translateY(0); }
}
@keyframes sacudir {
0%, 100% { transform: translateX(0); }
25% { transform: translateX(-8px); }
75% { transform: translateX(8px); }
}
    .shake { animation: sacudir 0.35s ease; }
    </style>
</head>
<body>
    <canvas id="particulas"></canvas>
    <div class="contenedor-principal">
        <div class="header-stats">
            <span class="badge">🧭 <?= htmlspecialchars($name) ?></span>
            <span class="badge">🔥 Racha: <span id="racha">0</span></span>
            <span class="badge">✨ Sabiduría: <span id="pts">0</span> pts</span>
        </div>

        <h1>EL REY CONDOY</h1>
        <p class="subtitulo">Dominó Ancestral de la Sierra Norte</p>

        <div class="inst">
            📜 <strong>MISIÓN:</strong> Arrastra la ficha dorada correcta hacia el espacio con el signo <strong>"?"</strong> (o toca una ficha y luego toca el signo <strong>"?"</strong>) para revelar el secreto de la leyenda.
        </div>

        <div class="tablero" id="tablero-box">
            <div class="domino-tablero">
                <div class="mitad-pregunta"><?= htmlspecialchars($item['q']) ?></div>
                <div class="zona-drop" id="zona" 
                     ondragover="permitirSoltar(event)" 
                     ondragleave="quitarHover()" 
                     ondrop="soltarFicha(event)"
                     onclick="colocarPorClick()">?</div>
            </div>
        </div>

        <div class="opciones-contenedor" id="opts">
            <?php foreach($opts as $i => $o): ?>
                <div class="ficha-opcion" 
                     id="op-<?= $i ?>" 
                     draggable="true" 
                     data-ok="<?= $o['ok'] ?>" 
                     ondragstart="iniciarArrastre(event)"
                     onclick="seleccionarFicha(this)">
                    <div class="ficha-icono">🛡️</div>
                    <div class="ficha-texto txt"><?= htmlspecialchars($o['t']) ?></div>
                </div>
            <?php endforeach; ?>
        </div>

        <div id="fb" class="feedback-box"></div>

        <div class="botones-fila">
            <button class="btn-codice" onclick="location.reload()">SIGUIENTE ENIGMA ➔</button>
            <button class="btn-codice btn-secundario" onclick="location.href='../tarjetas_juegos/sierra_norte.php'">VOLVER A TARJETAS</button>
        </div>
    </div>

    <script>
    let pts = parseInt(sessionStorage.getItem('sabiduria_puntos')) || 0;
    let racha = parseInt(sessionStorage.getItem('sabiduria_racha')) || 0;
    document.getElementById('pts').innerText = pts;
    document.getElementById('racha').innerText = racha;

    const datoCurioso = <?= json_encode($item['dato'], JSON_UNESCAPED_UNICODE) ?>;
    let fichaSeleccionadaId = null;
    let resuelto = false;

    function tocarSonido(tipo) {
        try {
            const ctx = new (window.AudioContext || window.webkitAudioContext)();
            const osc = ctx.createOscillator();
            const gain = ctx.createGain();
            osc.connect(gain);
            gain.connect(ctx.destination);
            if (tipo === 'ok') {
                osc.type = 'triangle';
                osc.frequency.setValueAtTime(523.25, ctx.currentTime);
                osc.frequency.setValueAtTime(659.25, ctx.currentTime + 0.1);
                osc.frequency.setValueAtTime(783.99, ctx.currentTime + 0.2);
                gain.gain.setValueAtTime(0.15, ctx.currentTime);
                gain.gain.exponentialRampToValueAtTime(0.01, ctx.currentTime + 0.45);
                osc.start(); osc.stop(ctx.currentTime + 0.45);
            } else {
                osc.type = 'sawtooth';
                osc.frequency.setValueAtTime(180, ctx.currentTime);
                osc.frequency.linearRampToValueAtTime(120, ctx.currentTime + 0.25);
                gain.gain.setValueAtTime(0.12, ctx.currentTime);
                gain.gain.exponentialRampToValueAtTime(0.01, ctx.currentTime + 0.3);
                osc.start(); osc.stop(ctx.currentTime + 0.3);
            }
        } catch(e) {}
    }

    function iniciarArrastre(e) {
        const ficha = e.target.closest('.ficha-opcion');
        if (ficha) {
            e.dataTransfer.setData("text/plain", ficha.id);
            seleccionarFicha(ficha);
        }
    }

    function permitirSoltar(e) {
        e.preventDefault();
        if (!resuelto) document.getElementById('zona').classList.add('hover-activo');
    }

    function quitarHover() {
        document.getElementById('zona').classList.remove('hover-activo');
    }

    function soltarFicha(e) {
        e.preventDefault();
        quitarHover();
        const id = e.dataTransfer.getData("text/plain");
        const el = document.getElementById(id);
        if (el) evaluarRespuesta(el);
    }

    function seleccionarFicha(el) {
        if (resuelto) return;
        document.querySelectorAll('.ficha-opcion').forEach(f => f.classList.remove('seleccionada'));
        el.classList.add('seleccionada');
        fichaSeleccionadaId = el.id;
    }

    function colocarPorClick() {
        if (resuelto || !fichaSeleccionadaId) return;
        const el = document.getElementById(fichaSeleccionadaId);
        if (el) evaluarRespuesta(el);
    }

    function evaluarRespuesta(el) {
        if (resuelto) return;
        const fb = document.getElementById('fb');
        fb.style.display = "block";

        if (el.getAttribute('data-ok') === "true") {
            resuelto = true;
            tocarSonido('ok');
            racha++;
            let bono = (racha >= 3) ? 15 : 10;
            pts += bono;

            sessionStorage.setItem('sabiduria_puntos', pts);
            sessionStorage.setItem('sabiduria_racha', racha);
            document.getElementById('pts').innerText = pts;
            document.getElementById('racha').innerText = racha;

            const zona = document.getElementById('zona');
            zona.className = "zona-drop correcta";
            zona.innerText = el.querySelector('.txt').innerText;
            document.getElementById('opts').style.display = "none";

            fb.className = "feedback-box feedback-ok";
            fb.innerHTML = `<strong>🔥 ¡SABIDURÍA ANCESTRAL DESBLOQUEADA! (+${bono} pts)</strong><br>📖 <em>¿Sabías que?</em> ${datoCurioso}`;
        } else {
            tocarSonido('err');
            racha = 0;
            sessionStorage.setItem('sabiduria_racha', 0);
            document.getElementById('racha').innerText = 0;

            const tablero = document.getElementById('tablero-box');
            tablero.classList.remove('shake');
            void tablero.offsetWidth;
            tablero.classList.add('shake');

            fb.className = "feedback-box feedback-err";
            fb.innerHTML = "❌ <strong>Esa pieza no encaja en el códice.</strong> ¡Lee con atención la pista e inténtalo de nuevo!";
        }
    }

    const canvas = document.getElementById('particulas');
    const ctx = canvas.getContext('2d');
    canvas.width = window.innerWidth;
    canvas.height = window.innerHeight;
    let chispas = Array.from({length: 35}, () => ({
        x: Math.random() * canvas.width,
        y: Math.random() * canvas.height,
        r: Math.random() * 2.5 + 1,
        vy: -(Math.random() * 0.7 + 0.2),
        vx: (Math.random() - 0.5) * 0.4,
        alpha: Math.random()
    }));

    function animarChispas() {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        chispas.forEach(c => {
            c.y += c.vy;
            c.x += c.vx;
            if (c.y < 0) { c.y = canvas.height; c.x = Math.random() * canvas.width; }
            ctx.beginPath();
            ctx.arc(c.x, c.y, c.r, 0, Math.PI * 2);
            ctx.fillStyle = `rgba(247, 168, 56, ${c.alpha})`;
            ctx.fill();
        });
        requestAnimationFrame(animarChispas);
    }
    animarChispas();
    </script>
</body>
</html>