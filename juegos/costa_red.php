<?php
session_start();
$nombre = isset($_SESSION['alumno_nombre']) ? $_SESSION['alumno_nombre'] : "Explorador";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>El Templo de la Sirena - La Costa</title>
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

        /* BARRA SUPERIOR ABIERTA */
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

        .titulo-grupo {
            text-align: left;
        }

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

        /* BARRA DEL ORACULO / PREGUNTA */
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

        /* ESCENARIO AMPLIO PANORAMICO */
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
            background: #06121a;
        }

        canvas#canvasTemplo {
            width: 100%;
            height: 100%;
            display: block;
            cursor: crosshair;
            touch-action: none;
        }

        /* OVERLAY DE INSTRUCCIONES CON VIDA PROPIA */
        .pantalla-overlay {
            position: fixed;
            inset: 0;
            background: rgba(15, 6, 2, 0.92);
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
            font-size: 26px;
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

        /* Tarjetas animadas de instrucciones */
        .grid-instrucciones {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 16px;
            margin-bottom: 26px;
            text-align: left;
        }

        .card-paso {
            background: rgba(20, 9, 4, 0.85);
            border: 1px solid #8c5828;
            border-radius: 10px;
            padding: 16px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .card-paso:hover {
            border-color: #ffd166;
            transform: translateY(-4px);
            box-shadow: 0 10px 25px rgba(230, 184, 115, 0.18);
        }

        .num-paso {
            display: inline-block;
            font-family: 'Cinzel', serif;
            font-size: 12px;
            font-weight: 800;
            color: #1a0b04;
            background: #e6b873;
            padding: 3px 10px;
            border-radius: 4px;
            margin-bottom: 8px;
        }

        .titulo-paso {
            font-family: 'Cinzel', serif;
            font-size: 14px;
            font-weight: 700;
            color: #ffd166;
            margin-bottom: 6px;
        }

        .desc-paso {
            font-size: 12.5px;
            color: #d6c3b0;
            line-height: 1.5;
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

        /* BOTONES CON BRILLO Y PULSO */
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

        .btn-pulso {
            animation: pulsoDorado 2.2s infinite;
        }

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
        }</style>
</head>
<body>
<script>
const nombreJugador = <?php echo json_encode($nombre); ?>;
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
crearEl("h1", "titulo-top", "EL TEMPLO DE LA SIRENA DE ZICATELA", tituloGrupo);
crearEl("p", "subtitulo-top", "Santuario Submarino de la Costa Oaxaquena", tituloGrupo);
const statsGrupo = crearEl("div", "stats-grupo", null, topBar);
crearEl("span", "stat-pill", "Guardian: " + nombreJugador, statsGrupo);
const pillVidas = crearEl("span", "stat-pill", "Perlas de Vida: ", statsGrupo);
const hudVidas = crearEl("span", "", "3", pillVidas);
const pillPts = crearEl("span", "stat-pill", "Sabiduria: ", statsGrupo);
const hudPts = crearEl("span", "", "0", pillPts);
pillPts.appendChild(document.createTextNode(" pts"));
// 2. PANEL DE ENIGMA PANORAMICO
const panelEnigma = crearEl("div", "panel-enigma", null, document.body);
crearEl("span", "etiqueta-codice", "Oraculo del Oceano - Ilumina el Totem de la Verdad", panelEnigma);
const txtPregunta = crearEl("div", "texto-pregunta", "Invocando el enigma del santuario...", panelEnigma);
// 3. ESCENARIO AMPLIO SIN CAJA ENVOLVENTE
const escenario = crearEl("div", "escenario-amplio", null, document.body);
const cvs = crearEl("canvas", "", null, escenario);
cvs.id = "canvasTemplo";
cvs.width = 1100;
cvs.height = 470;
const ctx = cvs.getContext("2d");
// 4. BARRA INFERIOR DE ACCIONES
const footer = crearEl("div", "footer-acciones", null, document.body);
crearEl("span", "tip-control", "Mueve el raton o tu dedo para apuntar el Rayo Solar y haz clic para disparar.", footer);
const botonesDer = crearEl("div", "botones-der", null, footer);
const btnInstrucciones = crearEl("button", "btn-codice btn-secundario", "INSTRUCCIONES", botonesDer);
const btnCambiar = crearEl("button", "btn-codice btn-secundario", "CAMBIAR ENIGMA", botonesDer);
const btnMapa = crearEl("button", "btn-codice btn-secundario", "IR AL MAPA", botonesDer);
// 5. MODAL DE INSTRUCCIONES INTERACTIVAS
const pantInicio = crearEl("div", "pantalla-overlay", null, document.body);
const modalInicio = crearEl("div", "modal-codice", null, pantInicio);
crearEl("span", "etiqueta-codice", "La Costa - Oaxaca Magico", modalInicio);
crearEl("div", "box-titulo", "SANTUARIO DE LA SIRENA DE ZICATELA", modalInicio);
crearEl("div", "box-texto", "Bienvenido " + nombreJugador + ". La Sirena custodia los secretos ancestrales del Pacifico entre ruinas sumergidas. Sigue estos tres pasos para liberar la sabiduria del templo:", modalInicio);
const gridPasos = crearEl("div", "grid-instrucciones", null, modalInicio);
const paso1 = crearEl("div", "card-paso", null, gridPasos);
crearEl("span", "num-paso", "PASO I", paso1);
crearEl("div", "titulo-paso", "APUNTA EL RAYO SOLAR", paso1);
crearEl("div", "desc-paso", "Desliza el raton o tu dedo sobre el templo para dirigir la Concha Solar hacia el Totem con la respuesta correcta.", paso1);
const paso2 = crearEl("div", "card-paso", null, gridPasos);
crearEl("span", "num-paso", "PASO II", paso2);
crearEl("div", "titulo-paso", "REBOTA EN LOS MUROS", paso2);
crearEl("div", "desc-paso", "Un escudo de coral protege el centro. Haz clic para disparar la Esfera de Luz o hazla rebotar en las paredes laterales.", paso2);
const paso3 = crearEl("div", "card-paso", null, gridPasos);
crearEl("span", "num-paso", "PASO III", paso3);
crearEl("div", "titulo-paso", "DESCUBRE LA LEYENDA", paso3);
crearEl("div", "desc-paso", "Cada Totem iluminado revelara mitos reales de Zicatela, Chacahua y la cultura de la Costa oaxaquena.", paso3);
const btnIniciar = crearEl("button", "btn-codice btn-pulso", "ENTRAR AL TEMPLO SUBMARINO", modalInicio);
// 6. MODAL DE RESULTADO Y DATO CURIOSO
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
// --- BANCO DE MITOS Y DATOS CURIOSOS ---
const bancoOraculo = new Array(
    {
        q: "Segun la leyenda de Zicatela, por que aparece la Sirena en las noches de luna llena sobre las rocas?",
        ops: new Array("Para proteger el mar de los ambiciosos", "Para congelar las olas de la playa"),
        correcta: 0,
        dato: "Leyenda de la Sirena de Zicatela: Cuentan los abuelos de Puerto Escondido que la sirena custodia los bancos de peces y perlas; su canto dulce advierte a los pescadores humildes cuando viene tormenta, pero pierde en la marea a quienes buscan danar el oceano."
    },
    {
        q: "Que significa la palabra nahuatl 'Zicatela', nombre de la famosa playa oaxaquena?",
        ops: new Array("Lugar de espinas grandes", "Bahia de aguas dormidas"),
        correcta: 0,
        dato: "Dato Curioso: Zicatela proviene del nahuatl 'Tzicatlan' (lugar de espinas grandes o hormigas bravas). Sus olas gigantes nacen de tormentas en el Pacifico Sur y viajan miles de kilometros hasta Oaxaca."
    },
    {
        q: "Que fenomeno natural hace brillar el agua de azul electrico por la noche en las Lagunas de Chacahua?",
        ops: new Array("La bioluminiscencia marina", "El reflejo de volcanes submarinos"),
        correcta: 0,
        dato: "Dato Curioso: En Chacahua y Manialtepec habitan millones de microorganismos llamados dinoflagelados que emiten destellos azul neon cada vez que el agua se mueve."
    },
    {
        q: "Que instrumento hecho con un cajon de madera marca el ritmo de los sones y chilenas costenas?",
        ops: new Array("La caja de tapeo y quijada", "El arpa de cristal"),
        correcta: 0,
        dato: "Cultura Viva: En la Costa Chica y Puerto Escondido, la musica afromexicana y mestiza utiliza la 'caja' de madera y la quijada de burro para acompanar chilenas y sones llenos de alegria."
    },
    {
        q: "Como cuidan los artesanos mixtecos al caracol Purpura Pansa al obtener su tinte ancestral?",
        ops: new Array("Lo ordenan suavemente y lo devuelven vivo", "Lo guardan en cuevas lejos del mar"),
        correcta: 0,
        dato: "Sabiduria Ecologica: Los tintoreros caminan sobre los acantilados rocosos, presionan suavemente al caracol sobre madejas de algodon y lo regresan intacto a su roca para que siga viviendo."
    },
    {
        q: "Que especie de tortuga marina llega por miles a desovar en las playas de Mazunte y La Escobilla?",
        ops: new Array("La Tortuga Golfina", "La Tortuga de Tierra"),
        correcta: 0,
        dato: "Santuario Natural: La playa La Escobilla es uno de los santuarios mas importantes del mundo; durante las 'arribadas' llegan decenas de miles de tortugas golfinas bajo la luz de la luna."
    },
    {
        q: "Que cerro sagrado de Mazunte es el punto mas saliente de Oaxaca hacia el Oceano Pacifico?",
        ops: new Array("Punta Cometa", "Cerro del Fortin"),
        correcta: 0,
        dato: "Lugar Mistico: Punta Cometa tiene forma de media luna; desde su cima se pueden ver tanto el amanecer como el atardecer sobre el oceano y observar ballenas jorobadas en invierno."
    },
    {
        q: "Cual es el baile mas alegre y representativo de la Costa de Oaxaca en la Guelaguetza?",
        ops: new Array("Las Chilenas Costenas", "La Danza de la Pluma"),
        correcta: 0,
        dato: "Historia Musical: Las Chilenas nacieron en el siglo XIX cuando marineros sudamericanos llegaron a las costas de Oaxaca y compartieron sus cantos y panuelos con los pueblos costenos."
    },
    {
        q: "Cuantas bahias y playas protegidas conforman el Parque Nacional Bahias de Huatulco?",
        ops: new Array("9 bahias y 36 playas", "2 bahias y 5 playas"),
        correcta: 0,
        dato: "Paraiso Protegido: Gran parte de Huatulco es Area Natural Protegida y alberga uno de los arrecifes de coral mas importantes del Pacifico mexicano."
    },
    {
        q: "Que danza tradicional afromexicana de la Costa Chica celebra a los ancestros con mascaras y musica?",
        ops: new Array("La Danza de los Diablos", "Los Viejitos de Michoacan"),
        correcta: 0,
        dato: "Herencia Afromexicana: En pueblos como Collantes y Pinotepa Nacional, la Danza de los Diablos honra a los antepasados durante el Dia de Muertos al ritmo de la charrasca y el bote."
    },
    {
        q: "Que arboles crecen con sus raices dentro del agua salada en Chacahua y sirven de hogar a miles de peces?",
        ops: new Array("Los Manglares", "Los Pinos de alta montana"),
        correcta: 0,
        dato: "Guardianes de la Costa: Los manglares protegen las playas contra huracanes y funcionan como guarderia natural para camarones, cangrejos, garzas y cocodrilos."
    },
    {
        q: "Que gigantes del oceano viajan frente a las costas de Oaxaca entre diciembre y marzo para tener a sus crias?",
        ops: new Array("Las Ballenas Jorobadas", "Los Osos Polares"),
        correcta: 0,
        dato: "Travesia Marina: Las ballenas jorobadas nadan miles de kilometros desde aguas heladas del norte hasta las aguas calidas de Oaxaca para dar a luz a sus ballenatos."
    },
    {
        q: "Que pequeno molusco de laguna es un ingrediente estrella en los tamales tradicionales de la Costa?",
        ops: new Array("La Tichinda", "El Escamol del desierto"),
        correcta: 0,
        dato: "Gastronomia Costena: La tichinda es un pequeno mejillon oscuro que crece en las raices de los manglares y se prepara en deliciosos tamales con chile y hierbas aromaticas."
    },
    {
        q: "Que artesanias de fruto natural labrado a mano son famosas en Pinotepa Nacional y Jamiltepec?",
        ops: new Array("Las Jicaras labradas", "Las esferas de vidrio soplado"),
        correcta: 0,
        dato: "Arte Ancestral: Los artesanos graban aves, flores y animales marinos sobre jicaras secas usando herramientas finas; antes se usaban para beber pozontle y chocolate."
    },
    {
        q: "Que oceano bana todas las playas y bahias de la Costa de Oaxaca?",
        ops: new Array("El Oceano Pacifico", "El Oceano Atlantico"),
        correcta: 0,
        dato: "Geografia Oaxaquena: Oaxaca cuenta con mas de 500 kilometros de litoral banados por las calidas aguas del Oceano Pacifico."
    },
    {
        q: "Que puerto historico de la Costa fue famoso en el siglo XIX por exportar el cafe pluma de Oaxaca?",
        ops: new Array("Puerto Angel", "Puerto Vallarta"),
        correcta: 0,
        dato: "Historia del Puerto: Ubicado en una pequena bahia protegida cerca de Pochutla, Puerto Angel fue el principal punto de embarque del cafe oaxaqueno hacia Europa."
    },
    {
        q: "Segun los relatos de pescadores, que sucede si alguien intenta capturar peces con veneno o explosivos?",
        ops: new Array("La Sirena desata una marea que rompe sus redes", "Los peces se convierten en oro"),
        correcta: 0,
        dato: "Ensenanza del Mito: Las leyendas costenas ensenan el respeto por la naturaleza; quien dana el ecosistema marino pierde el favor de los espiritus del agua."
    },
    {
        q: "Que significa el nombre 'Chacahua' en lengua mixteca?",
        ops: new Array("Region donde abundan los camarones", "Montana cubierta de nieve"),
        correcta: 0,
        dato: "Riqueza Natural: Las Lagunas de Chacahua fueron decretadas Parque Nacional en 1937, convirtiendose en la primera area natural protegida con humedales en Mexico."
    },
    {
        q: "Que platillo costeno se prepara asando un pescado entero abierto por la mitad con adobo de chiles?",
        ops: new Array("Pescado a la talla", "Mole negro con guajolote"),
        correcta: 0,
        dato: "Sabor del Mar: El pescado a la talla se cocina lentamente sobre brasas de lena y se acompana con tortillas hechas a mano y salsa picante."
    },
    {
        q: "Como se llama la falda tradicional tejida en telar de cintura y tenida con caracol purpura en la Costa?",
        ops: new Array("El Pozahuanco", "El Huipil de terciopelo"),
        correcta: 0,
        dato: "Patrimonio Textil: El pozahuanco lleva franjas de color purpura (caracol), azul (anil) y rojo (grana cochinilla), representando la union de los tintes naturales de Oaxaca."
    }
);
let indicesDisponibles = [];
let preguntaActiva = {};
let puntos = 0;
let vidas = 3;
let juegoActivo = false;
let t = 0;
// Canon Solar centrado en la base panoramica (1100 x 470)
const canon = { x: 550, y: 422, angulo: -Math.PI / 2 };
let proyectil = null;
let totems = [];
let escudoCoral = { x: 550, y: 260, w: 150, h: 18, dir: 1 };
let burbujas = Array.from({length: 36}, () => ({
x: Math.random() * 1100,
y: Math.random() * 470,
r: Math.random() * 3.5 + 1.2,
v: Math.random() * 0.75 + 0.25
}));
let explosiones = [];
// Peces silueta nadando al fondo para dar vida al oceano
let pecesFondo = Array.from({length: 7}, (_, i) => ({
x: Math.random() * 1100,
y: 80 + i * 45,
vx: (i % 2 === 0 ? 1 : -1) * (0.5 + Math.random() * 0.6),
tam: 8 + Math.random() * 6
}));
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
totems = [
{
x: 240,
baseY: 130,
y: 130,
r: 40,
txt: izqEsCorrecta ? preguntaActiva.ops[0] : preguntaActiva.ops[1],
correcto: izqEsCorrecta,
color: "#5ce1e6",
fase: 0
},
{
x: 860,
baseY: 130,
y: 130,
r: 40,
txt: izqEsCorrecta ? preguntaActiva.ops[1] : preguntaActiva.ops[0],
correcto: !izqEsCorrecta,
color: "#ffd166",
fase: 2.2
}
];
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
estela: []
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
resTitulo.textContent = "LA MAREA CUBRIO EL TEMPLO";
resTitulo.style.color = "#ff8fa3";
resDato.textContent = "Te quedaste sin perlas de energia. " + preguntaActiva.dato;
btnContinuar.textContent = "REINTENTAR RITUAL";
btnContinuar.onclick = () => {
pantResultado.style.display = "none";
totems = [];
iniciarJuego();
};
} else {
resTitulo.textContent = "TOTEM EQUIVOCADO (-1 PERLA)";
resTitulo.style.color = "#ff8fa3";
resDato.textContent = "La Sirena agita las aguas. " + preguntaActiva.dato;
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
function dibujarSirenaFondo(cx, cy) {
ctx.save();
let flotar = Math.sin(t * 0.04) * 10;
ctx.translate(cx, cy + flotar);
let aura = ctx.createRadialGradient(0, 0, 8, 0, 0, 95);
aura.addColorStop(0, "rgba(92, 225, 230, 0.25)");
aura.addColorStop(1, "rgba(92, 225, 230, 0)");
ctx.fillStyle = aura;
ctx.beginPath();
ctx.arc(0, 0, 95, 0, Math.PI * 2);
ctx.fill();
ctx.fillStyle = "rgba(18, 48, 64, 0.9)";
ctx.strokeStyle = "rgba(92, 225, 230, 0.55)";
ctx.lineWidth = 2;
ctx.beginPath();
ctx.arc(0, -32, 11, 0, Math.PI * 2);
ctx.fill();
ctx.stroke();
ctx.beginPath();
ctx.moveTo(-7, -20);
ctx.quadraticCurveTo(-12, 6, 8, 28);
ctx.quadraticCurveTo(22, 42, 34, 34 + Math.sin(t * 0.1) * 6);
ctx.lineTo(44, 44 + Math.sin(t * 0.1) * 6);
ctx.lineTo(30, 46 + Math.sin(t * 0.1) * 6);
ctx.lineTo(38, 56 + Math.sin(t * 0.1) * 6);
ctx.quadraticCurveTo(18, 52, -3, 30);
ctx.quadraticCurveTo(-15, 8, 7, -20);
ctx.closePath();
ctx.fill();
ctx.stroke();
ctx.restore();
}
function dibujarTemplo() {
t++;
ctx.clearRect(0, 0, cvs.width, cvs.height);
// 1. Fondo submarino panoramico 3D
let bg = ctx.createRadialGradient(550, 80, 40, 550, 240, 680);
bg.addColorStop(0, "#164659");
bg.addColorStop(0.55, "#0b2430");
bg.addColorStop(1, "#040d14");
ctx.fillStyle = bg;
ctx.fillRect(0, 0, cvs.width, cvs.height);
// 2. Rayos de luna atravesando el mar
ctx.save();
for (let i = 0; i < 6; i++) {
let rx = 160 + i * 165 + Math.sin(t * 0.015 + i) * 18;
let gradRayo = ctx.createLinearGradient(rx, 0, rx + 50, cvs.height);
gradRayo.addColorStop(0, "rgba(230, 184, 115, 0.11)");
gradRayo.addColorStop(1, "rgba(92, 225, 230, 0)");
ctx.fillStyle = gradRayo;
ctx.beginPath();
ctx.moveTo(rx - 25, 0);
ctx.lineTo(rx + 30, 0);
ctx.lineTo(rx + 120, cvs.height);
ctx.lineTo(rx - 15, cvs.height);
ctx.fill();
}
ctx.restore();
// 3. Peces silueta nadando al fondo
pecesFondo.forEach(pf => {
pf.x += pf.vx;
if (pf.vx > 0 && pf.x > cvs.width + 30) pf.x = -30;
if (pf.vx < 0 && pf.x < -30) pf.x = cvs.width + 30;
ctx.fillStyle = "rgba(92, 225, 230, 0.14)";
ctx.beginPath();
ctx.ellipse(pf.x, pf.y, pf.tam, pf.tam * 0.45, 0, 0, Math.PI * 2);
ctx.fill();
});
// 4. Columnas del Templo Sumergido (sin corchetes para evitar errores de copiado)
const columnasX = new Array(115, 385, 715, 985);
columnasX.forEach(cx => {
let gradCol = ctx.createLinearGradient(cx - 26, 0, cx + 26, 0);
gradCol.addColorStop(0, "rgba(10, 25, 34, 0.85)");
gradCol.addColorStop(0.5, "rgba(26, 56, 71, 0.65)");
gradCol.addColorStop(1, "rgba(8, 18, 26, 0.9)");
ctx.fillStyle = gradCol;
ctx.fillRect(cx - 26, 20, 52, 405);
ctx.strokeStyle = "rgba(184, 122, 61, 0.25)";
ctx.lineWidth = 1.5;
ctx.strokeRect(cx - 32, 20, 64, 18);
ctx.strokeRect(cx - 32, 405, 64, 18);
});
// 5. Sirena de Zicatela
dibujarSirenaFondo(550, 165);
// 6. Burbujas
burbujas.forEach(b => {
b.y -= b.v;
b.x += Math.sin(t * 0.03 + b.y * 0.04) * 0.35;
if (b.y < 0) {
b.y = cvs.height;
b.x = Math.random() * cvs.width;
}
ctx.beginPath();
ctx.arc(b.x, b.y, b.r, 0, Math.PI * 2);
ctx.strokeStyle = "rgba(144, 224, 239, 0.28)";
ctx.stroke();
});
// 7. Suelo de arena y arrecife
let gradSuelo = ctx.createLinearGradient(0, 420, 0, cvs.height);
gradSuelo.addColorStop(0, "#241107");
gradSuelo.addColorStop(1, "#110602");
ctx.fillStyle = gradSuelo;
ctx.fillRect(0, 420, cvs.width, 50);
ctx.strokeStyle = "#9c6631";
ctx.lineWidth = 1.5;
ctx.beginPath(); ctx.moveTo(0, 420); ctx.lineTo(cvs.width, 420); ctx.stroke();
// 8. Escudo de Coral Movil
if (juegoActivo) {
escudoCoral.x += escudoCoral.dir * 2.5;
if (escudoCoral.x > 730 || escudoCoral.x < 370) escudoCoral.dir *= -1;
}
ctx.save();
ctx.shadowBlur = 16;
ctx.shadowColor = "#ff8fa3";
ctx.fillStyle = "#4a230d";
ctx.strokeStyle = "#e6b873";
ctx.lineWidth = 2;
ctx.fillRect(escudoCoral.x - escudoCoral.w / 2, escudoCoral.y - escudoCoral.h / 2, escudoCoral.w, escudoCoral.h);
ctx.strokeRect(escudoCoral.x - escudoCoral.w / 2, escudoCoral.y - escudoCoral.h / 2, escudoCoral.w, escudoCoral.h);
ctx.restore();
// 9. Totems Sagrados
totems.forEach(tot => {
tot.y = tot.baseY + Math.sin(t * 0.05 + tot.fase) * 8;
ctx.save();
ctx.shadowBlur = 26;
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
// 10. Linea guia de apuntado
if (juegoActivo && proyectil === null) {
ctx.save();
ctx.strokeStyle = "rgba(230, 184, 115, 0.5)";
ctx.lineWidth = 2;
ctx.setLineDash([7, 9]);
ctx.beginPath();
ctx.moveTo(canon.x, canon.y);
ctx.lineTo(canon.x + Math.cos(canon.angulo) * 320, canon.y + Math.sin(canon.angulo) * 320);
ctx.stroke();
ctx.restore();
}
// 11. Canon Solar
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
// 12. Esfera de Luz disparada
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
proyectil.x >= escudoCoral.x - escudoCoral.w / 2 - proyectil.r &&
proyectil.x <= escudoCoral.x + escudoCoral.w / 2 + proyectil.r &&
proyectil.y >= escudoCoral.y - escudoCoral.h / 2 - proyectil.r &&
proyectil.y <= escudoCoral.y + escudoCoral.h / 2 + proyectil.r
) {
proyectil.vy *= -1;
tocarSonido('rebote');
crearExplosion(proyectil.x, proyectil.y, "#ff8fa3");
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
// 13. Explosiones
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
btnMapa.onclick = () => {
location.href = '../plataforma.php?tab=juegos';
};
prepararRonda();
dibujarTemplo();
animarFondo();



</script>
</body>
</html>
