<?php
session_start();
if (file_exists("conexion.php")) {
    include("conexion.php");
}
$error = "";
$modo_actual = isset($_POST['modo_login']) ? $_POST['modo_login'] : 'no';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $u = trim($_POST['usuario']);
    $g = isset($_POST['Grupo']) ? trim($_POST['Grupo']) : '';
    $p = $_POST['contrasena'];

    if (!isset($conexion)) {
        $error = "¡Error de conexión con la base de datos!";
    } elseif (empty($u) || empty($p)) {
        $error = "¡Por favor llena todos los campos!";
    } else {
        $u_sql = mysqli_real_escape_string($conexion, $u);
        $res = mysqli_query($conexion, "SELECT * FROM usuarios WHERE usuario = '$u_sql'");

        if ($modo_actual === 'si') {
            // ================= MODO INICIAR SESIÓN =================
            if (mysqli_num_rows($res) == 1) {
                $f = mysqli_fetch_assoc($res);
                if ($p === $f['contrasena']) {
                    $_SESSION['alumno_id'] = $f['id'];
                    $_SESSION['alumno_nombre'] = $f['nombre_alumno'];
                    header("Location: MapaPlataforma/OaxacaMagico/index.html");
                    exit();
                } else {
                    $error = "¡Contraseña incorrecta!";
                }
            } else {
                $error = "¡Ese usuario no existe! Verifica tu nombre o regístrate.";
            }
        } else {
            // ================= MODO REGISTRO =================
            if (empty($g)) {
                $error = "¡Por favor escribe tu grupo!";
            } elseif (mysqli_num_rows($res) > 0) {
                $error = "¡Ese nombre de usuario ya está ocupado! Elige otro o inicia sesión.";
            } else {
                $g_sql = mysqli_real_escape_string($conexion, $g);
                // Nota: Si tu tabla tiene columna 'grupo', agrégala aquí
                $ins = mysqli_query($conexion, "INSERT INTO usuarios (nombre_alumno, usuario, contrasena, puntos_totales) VALUES ('$u_sql', '$u_sql', '$p', 0)");
                if ($ins) {
                    $_SESSION['alumno_id'] = mysqli_insert_id($conexion);
                    $_SESSION['alumno_nombre'] = $u;
                    header("Location: inter.php");
                    exit();
                } else {
                    $error = "¡Error al registrar el alumno!";
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8"><title>Ocho Susurros</title>
    <link href="https://googleapis.com" rel="stylesheet">
    <style>
        
        @font-face {
    font-family: 'titulo'; 
    src: url('fuentes/titulo.otf') format('truetype'); 
}

@font-face {
    font-family: 'texto';
    src: url('fuentes/texto.otf') format('truetype');
}


@font-face {
    font-family: 'banana'; 
    src: url('fuentes/Yellow Banana.otf') format('truetype'); 
}

@font-face {
    font-family: 'butter'; 
    src: url('fuentes/butter.otf') format('truetype'); 
    
}

        body { font-family: 'Quicksand', sans-serif;

        background: linear-gradient(-45deg, #352317, #58361d, rgb(124, 69, 35), #361A0C);background-size: 400% 400%; animation: movF0 12s ease infinite; min-height: 100vh; margin: 0; display: flex;
         justify-content: center; align-items: center; overflow: hidden; position: relative; }
        @keyframes movF0 { 0%, 100% { background-position: 0% 50%; } 50% { background-position: 100% 50%; } }
        .intro-screen { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(135deg, #1A0F08, #361A0C); z-index: 100; display: flex; flex-direction: column; background: transparent;
         justify-content: center; align-items: center; transition: transform 0.8s cubic-bezier(0.77, 0, 0.175, 1);  }
        .title-main { font-family: 'titulo'; font-size: 80px; color: #FECE79; text-shadow: 4px 4px 0px #8C0902; margin: 0 0 10px 0; text-align: center; }
        .subtitle-sub { font-size: 20px; color: #FFFBF2; text-transform: uppercase; letter-spacing: 3px; margin-bottom: 40px; text-shadow: 2px 2px 4px rgba(0,0,0,0.6); opacity: 0.9; }
        .btn-empezar { background-color: transparent !important; border: none !important; outline: none !important;  box-shadow: none !important; padding: 0 !important;  background-image: url('img_inter/boton.png');
         background-size: 100% 100%;  background-position: center; width: 495px;  height:200px; display: inline-flex; justify-content: center; align-items: center; font-family: 'butter', sans-serif; color: #FBECC3; 
        font-size: 26px;  font-weight: 700; text-transform: uppercase; letter-spacing: 2px; text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.9);cursor: pointer; animation: pulso 1.5s infinite alternate; 
        transition: transform 0.2s ease, filter 0.2s ease; filter: drop-shadow(0 0 8px rgba(254, 206, 121, 0.6))}
        .btn-empezar:hover { transform: scale(1.03); filter: brightness(1.2) drop-shadow(0 0 20px rgba(245, 172, 44, 0.9)); }
        .btn-empezar:active { transform: scale(0.98);}
        @keyframes pulso { 0% { transform: scale(1); } 100% { transform: scale(1.06); box-shadow: 0 0 35px rgba(230,163,65,0.7); } }
        .estrella, .burbuja, .chispa { position: absolute; border-radius: 50%; pointer-events: none; }
        .estrella { background: #FFFBF2; width: 4px; height: 4px; box-shadow: 0 0 8px #FFF; animation: titilar 2s infinite ease-in-out; }
        @keyframes titilar { 0%, 100% { opacity: 0.2; transform: scale(0.8); } 50% { opacity: 1; transform: scale(1.2); } }
        .burbuja { position: absolute; background: radial-gradient(circle at 30% 30%, rgba(255,255,255,0.25), rgba(230,163,65,0.1) 40%, rgba(140,9,2,0.2)); border: 1px solid rgba(255,255,255,0.3); animation: flotar 7s linear infinite; }
        @keyframes flotar { 0% { transform: translateY(110vh) scale(0.8); opacity: 0; } 10% { opacity: 0.7; } 100% { transform: translateY(-20vh) translateX(50px) scale(1.3); opacity: 0; } }
        .chispa { background: #FECE79; box-shadow: 0 0 12px #E6A341; animation: subirCh 5s linear infinite; }
        @keyframes subirCh { 0% { transform: translateY(110vh) scale(0.5); opacity: 0; } 100% { transform: translateY(-10vh) translateX(-30px) scale(1); opacity: 0; } }
        .login-box { background: rgba(26,15,8,0.85); backdrop-filter: blur(10px); border: 3px solid #E6A341; border-radius: 30px; max-width: 360px; width: 85%; padding: 35px 30px; text-align: center;
         box-shadow: 0 25px 50px rgba(0,0,0,0.7); z-index: 10; opacity: 0; transform: scale(0.8); transition: all 0.6s cubic-bezier(0.34, 1.56, 0.64, 1); }
        .login-box.mostrar { opacity: 1; transform: scale(1); }
        h1 { font-family: 'titulo', cursive; color: #fff; font-size: 32px; margin: 0 0 10px; } h1 span { color: #FECE79; } p { font-size: 15px; color: #FFFBF2; margin-bottom: 25px; }
        .lbl-datos { font-family:'texto'; display: block; text-align: left; font-size: 18px; color: #FECE79; margin: 0 0 6px 4px; font-weight: 700; text-transform: uppercase; letter-spacing:2px; }
        input { font-family: 'texto'; width: 100%; padding: 14px 18px; box-sizing: border-box; border-radius: 14px; border: 2px solid #5C3A21; font-size: 16px; font-weight: 700; color: #fff; background: #2B160A; outline: none; margin-bottom: 16px; }
        input:focus { border-color: #FECE79; background: #1A0F08; }


        .btn-jugar { font-family: 'butter', sans-serif; 
       display: inline-block;
       width: 700;
        background: linear-gradient(135deg, #E6A341, #8C0902); 
        color: #fff; 
        border: none; 
        padding: 16px; 
        font-size: 19px; 
        font-weight: 700; 
        border-radius: 16px; 
        cursor: pointer; 
        width: 100%; 
        margin-top: 10px; 
        letter-spacing: 2px; 
        }
        p{font-family:"texto"; font-size:18px; text-align: center; color:white;}
        .pointer-particles {position: fixed; top: 0; left: 0; width: 100%; height: 100vh; z-index: 1; pointer-events: none; 
        }
        .btn-jugar { font-family: 'Quicksand', sans-serif; background: linear-gradient(135deg, #E6A341, #8C0902); color: #fff; border: none; padding: 16px; font-size: 19px; font-weight: 700; border-radius: 16px; cursor: pointer; width: 100%; margin-top: 10px; 
        }
        .contenedor-casilla { display: flex; align-items: center; gap: 10px; margin: 5px 0 15px 4px; color: #FFFBF2; font-size: 14px; font-weight: bold; text-align: left; cursor: pointer; 
        }
        .contenedor-casilla input { width: auto; margin: 0; accent-color: #E6A341; cursor: pointer; 
        }

        #btn-profa-login.boton-uiverse-rpg {
    position: fixed;
    top: 25px;
    right: 25px;
    z-index: 99999;
    
    
    width: auto;
    height: auto;
    padding: 12px 22px;
    margin-bottom: 0;
       
    border-radius: 6px;
    border: 2px solid #3b1907;
    background-color: #3b1907;
    box-shadow: 0 4px 6px rgba(0,0,0,0.3);
    overflow: hidden;
    transition: all 0.5s ease-in;
    cursor: pointer;
}


#btn-profa-login.boton-uiverse-rpg::before,
#btn-profa-login.boton-uiverse-rpg::after {
    content: '';
    position: absolute;
    top: 0;
    width: 0;
    height: 100%;
    transform: skew(15deg);
    transition: all 0.5s;
    overflow: hidden;
    z-index: -1;
}

#btn-profa-login.boton-uiverse-rpg::before {
    left: -10px;
    background: #895737;
}

#btn-profa-login.boton-uiverse-rpg::after {
    right: -10px;
    background: #c08552;
}


#btn-profa-login.boton-uiverse-rpg:hover::before,
#btn-profa-login.boton-uiverse-rpg:hover::after {
    width: 58%;
}


#btn-profa-login.boton-uiverse-rpg span {
    color: #FBECC3;
    font-family: 'butter', sans-serif;
    font-size: 14px;
    font-weight: bold;
    transition: all 0.3s ease-in;
    letter-spacing: 1px;
    position: relative;
    z-index: 2;
}
#escenarioDinamico {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: 0;
    pointer-events: none;
}

.login-box {
    background: rgba(24, 11, 5, 0.52) !important;
    backdrop-filter: blur(18px) saturate(135%) !important;
    -webkit-backdrop-filter: blur(18px) saturate(135%) !important;
    border: 1.5px solid rgba(254, 206, 121, 0.45) !important;
    box-shadow: 0 25px 55px rgba(0, 0, 0, 0.8), inset 0 0 20px rgba(254, 206, 121, 0.08) !important;
}


  </style>
</head>
<body>
    <canvas id="escenarioDinamico"></canvas>

    
     <pointer-particles style="position: absolute; 
 top: 0;
  left: 0;
  width: 100%; 
  height: 100%; 
 min-height: 100vh;
  z-index: 1; 
  pointer-events: none; 
  display: block;"></pointer-particles>
  
      <script src="js/particulas_index.js"></script>
<!-- BOTÓN SUPERIOR DERECHO -->
<button type="button" onclick="alternarModo()" id="btn-profa-login" class="boton-uiverse-rpg" style="display: <?php echo !empty($error) ? 'block' : 'none'; ?>;">
    <span id="texto-btn-modo">🏰 YA TENGO UNA CUENTA 🗺️</span>
</button>
    <audio id="musica" src="rojo.mp3" loop></audio>

   
      <pointer-particles style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; min-height: 100vh; z-index: 1; pointer-events: none; display: block;"></pointer-particles>
    <div id="introScreen" class="intro-screen" <?php echo !empty($error) ? 'style="transform: translateY(-100%);"' : ''; ?>>
        <h1 class="title-main">Ocho Susurros</h1>
        <h2 class="subtitle-sub">Mitos y Leyendas de Oaxaca</h2>
     <button type="button" id="btnEmpezar" class="btn-empezar">¡EMPEZAR AVENTURA!</button>
    


    </div>

    <div id="loginBox" class="login-box <?php echo !empty($error) ? 'mostrar' : ''; ?>">
        <h1>¡Hola, <span>Amig@</span>!</h1><p>Escribe tus datos para comenzar la aventura.</p>
        <?php if(!empty($error)): ?><p id="mensaje-error-php" style="color:#FF8A8A; font-weight:700; margin:0 0 15px;"><?php echo $error; ?></p><?php endif; ?>
                           <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" onsubmit="guardarUsuarioMistico()">
            <input type="hidden" name="modo_login" id="modo_login" value="<?php echo $modo_actual; ?>">
            <label class="lbl-datos">Nombre:</label>
            <input type="text" name="usuario" placeholder="Escribe tu usuario aquí" required autocomplete="off">
            
            <div id="contenedor-grupo">
                <label class="lbl-datos" id="lbl-grupo">Grupo:</label>
                <input type="text" name="Grupo" id="txt-grupo" placeholder="Escribe tu grupo" required autocomplete="off">
            </div>

            <label class="lbl-datos">Contraseña:</label>
            <div class="password-contenedor" style="position: relative; width: 100%;">
                <input type="password" name="contrasena" id="txt-contrasena" placeholder="Escribe tu clave secreta" required style="width: 100%; padding-right: 45px; box-sizing: border-box;">
                <span id="btn-ojo" onclick="togglePassword()" style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%); cursor: pointer; display: flex; align-items: center;">
                    <svg id="svg-ojo" xmlns="http://w3.org" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="width: 22px; height: 22px; transition: 0.2s;">
                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                        <circle cx="12" cy="12" r="3"></circle>
                    </svg>
                </span>
            </div>

            <button class="btn-jugar" type="submit">INGRESAR</button>
        </form>

        <script>
        let enModoLogin = <?php echo ($modo_actual === 'si') ? 'true' : 'false'; ?>;

        function aplicarVistaModo() {
            const contenedorGrupo = document.getElementById('contenedor-grupo');
            const txtGrupo = document.getElementById('txt-grupo');
            const btnEnviar = document.querySelector('.btn-jugar');
            const tituloCaja = document.querySelector('#loginBox h1');
            const textoBtnModo = document.getElementById('texto-btn-modo');
            const inputModo = document.getElementById('modo_login');

            if (enModoLogin) {
                // Vista: INICIAR SESIÓN
                contenedorGrupo.style.display = 'none';
                txtGrupo.removeAttribute('required');
                tituloCaja.innerHTML = "¡Inicia <span>Sesión</span>!";
                btnEnviar.innerText = "INGRESAR AL MAPA ➔";
                textoBtnModo.innerHTML = "📜 NO TENGO UNA CUENTA 🗺️";
                if (inputModo) inputModo.value = 'si';
            } else {
                // Vista: REGISTRO
                contenedorGrupo.style.display = 'block';
                txtGrupo.setAttribute('required', 'required');
                tituloCaja.innerHTML = "¡Hola, <span>Amig@</span>!";
                btnEnviar.innerText = "INGRESAR";
                textoBtnModo.innerHTML = "🏰 YA TENGO UNA CUENTA 🗺️";
                if (inputModo) inputModo.value = 'no';
            }
        }

        function alternarModo() {
            enModoLogin = !enModoLogin;
            aplicarVistaModo();
        }

        function togglePassword() {
            const inputPass = document.getElementById('txt-contrasena');
            const svgOjo = document.getElementById('svg-ojo');
            
            if (inputPass.type === 'password') {
                inputPass.type = 'text';
                svgOjo.setAttribute('stroke', '#FECE79');
                svgOjo.innerHTML = '<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line>';
            } else {
                inputPass.type = 'password';
                svgOjo.setAttribute('stroke', '#FFFFFF');
                svgOjo.innerHTML = '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle>';
            }
        }

        // Mantiene la vista correcta si hubo un error al enviar el formulario
        window.addEventListener('DOMContentLoaded', aplicarVistaModo);
        </script>
    </div>

    <script>
        // Esta función memoriza el nombre del niño si decide iniciar sesión manualmente
        function guardarUsuarioMistico() {
            const inputUsuario = document.querySelector('input[name="usuario"]');
            if (inputUsuario && inputUsuario.value.trim() !== "") {
                localStorage.setItem('explorador_usuario', inputUsuario.value.trim());
            }
        }

        <?php if (!empty($error)): ?>
            document.getElementById('introScreen').style.transform = 'translateY(-100%)';
            document.getElementById('loginBox').classList.add('mostrar');
        <?php endif; ?>

        document.getElementById('btnEmpezar').addEventListener('click', function() {
            document.getElementById('musica').play().catch(() => {});
            document.getElementById('introScreen').style.transform = 'translateY(-100%)';
            setTimeout(() => { 
                document.getElementById('loginBox').classList.add('mostrar'); 
                document.getElementById('btn-profa-login').style.display = 'block';
            }, 400);
        });
    </script>
  <script src="js/binu.js?v=3"></script>
  <script>
const canvas = document.getElementById('escenarioDinamico');
const ctx = canvas.getContext('2d');
let w, h, t = 0, mouse = { x: 0, y: 0 };

let pantallaActual = <?php echo !empty($error) ? "'faroles'" : "'paisaje'"; ?>;

function ajustar() {
    w = canvas.width = window.innerWidth;
    h = canvas.height = window.innerHeight;
}
window.addEventListener('resize', ajustar);
window.addEventListener('mousemove', e => {
    mouse.x = (e.clientX / w - 0.5) * 30;
    mouse.y = (e.clientY / h - 0.5) * 25;
});
ajustar();

const btnEmp = document.getElementById('btnEmpezar');
if (btnEmp) btnEmp.addEventListener('click', () => { pantallaActual = 'faroles'; });

const btnCuenta = document.getElementById('btn-profa-login');
if (btnCuenta) btnCuenta.addEventListener('click', () => { pantallaActual = 'portal'; });

// --- FUNCIONES AUXILIARES DE OAXACA ---
function dibujarAgave(x, y, escala) {
    ctx.save();
    ctx.translate(x, y);
    ctx.scale(escala, escala);
    ctx.fillStyle = '#070201';
    for (let i = -3; i <= 3; i++) {
        ctx.save();
        ctx.rotate(i * 0.25);
        ctx.beginPath();
        ctx.moveTo(0, 0);
        ctx.quadraticCurveTo(-8, -45, 0, -90 + Math.abs(i) * 10);
        ctx.quadraticCurveTo(8, -45, 0, 0);
        ctx.fill();
        ctx.restore();
    }
    ctx.restore();
}

// --- PANTALLA 1: PAISAJE NOCTURNO MÁGICO DE OAXACA ---
let fugaces = [];
const estrellasFijas = Array.from({ length: 35 }, () => ({
    x: Math.random(),
    y: Math.random() * 0.55,
    r: 0.7 + Math.random() * 1.1,
    fase: Math.random() * Math.PI * 2
}));

const espiritusOaxaca = Array.from({ length: 12 }, (_, i) => ({
    x: Math.random(),
    y: 0.5 + Math.random() * 0.4,
    vy: 0.0004 + Math.random() * 0.0005,
    tam: 8 + Math.random() * 9,
    tipo: i % 2, // 0: rombo textil, 1: mariposa espiritual
    fase: Math.random() * Math.PI * 2
}));

function dibujarPaisaje() {
    const cielo = ctx.createLinearGradient(0, 0, 0, h);
    cielo.addColorStop(0, '#070201'); cielo.addColorStop(0.5, '#261005'); cielo.addColorStop(0.82, '#4A1E0A'); cielo.addColorStop(1, '#0C0401');
    ctx.fillStyle = cielo; ctx.fillRect(0, 0, w, h);

    // Estrellas, Luna/Sol y Estrellas fugaces (INTACTO)
    estrellasFijas.forEach(e => {
        ctx.fillStyle = `rgba(255, 248, 220, ${0.25 + Math.sin(t * 2.5 + e.fase) * 0.2})`;
        ctx.beginPath(); ctx.arc(e.x * w - mouse.x * 0.15, e.y * h - mouse.y * 0.15, e.r, 0, 6.28); ctx.fill();
    });

    const lx = w * 0.81 - mouse.x * 0.3, ly = h * 0.22 - mouse.y * 0.3;
    const halo = ctx.createRadialGradient(lx, ly, 15, lx, ly, 170);
    halo.addColorStop(0, 'rgba(254, 206, 121, 0.42)'); halo.addColorStop(0.45, 'rgba(190, 75, 22, 0.16)'); halo.addColorStop(1, 'transparent');
    ctx.fillStyle = halo; ctx.beginPath(); ctx.arc(lx, ly, 170, 0, 6.28); ctx.fill();
    ctx.strokeStyle = 'rgba(254, 206, 121, 0.18)'; ctx.beginPath(); ctx.arc(lx, ly, 52, 0, 6.28); ctx.stroke();

    ctx.save(); ctx.shadowColor = '#FECE79'; ctx.shadowBlur = 28;
    const gradLuna = ctx.createRadialGradient(lx - 10, ly - 10, 4, lx, ly, 36);
    gradLuna.addColorStop(0, '#FFFDF9'); gradLuna.addColorStop(0.65, '#FECE79'); gradLuna.addColorStop(1, '#C97A22');
    ctx.fillStyle = gradLuna; ctx.beginPath(); ctx.arc(lx, ly, 36, 0, 6.28); ctx.fill(); ctx.restore();

    if (fugaces.length < 3 && Math.random() < 0.035) fugaces.push({ x: Math.random() * w * 0.75, y: Math.random() * h * 0.25, vx: 9 + Math.random() * 5, vy: 3.5 + Math.random() * 2, len: 0, maxLen: 180, alpha: 1 });
    fugaces.forEach((f, i) => {
        const cx = f.x - f.vx * (f.len / 12), cy = f.y - f.vy * (f.len / 12);
        const g = ctx.createLinearGradient(cx, cy, f.x, f.y);
        g.addColorStop(0, 'transparent'); g.addColorStop(1, `rgba(255, 252, 235, ${f.alpha})`);
        ctx.strokeStyle = g; ctx.lineWidth = 2.5; ctx.beginPath(); ctx.moveTo(cx, cy); ctx.lineTo(f.x, f.y); ctx.stroke();
        f.x += f.vx; f.y += f.vy; f.len = Math.min(f.maxLen, f.len + 14); f.alpha -= 0.015;
        if (f.alpha <= 0 || f.x > w + 100) fugaces.splice(i, 1);
    });

    // Bandada de aves nocturnas volando en el cielo medio
    ctx.strokeStyle = 'rgba(254, 206, 121, 0.35)'; ctx.lineWidth = 1.4;
    for (let b = 0; b < 5; b++) {
        const bx = ((w * 0.4 + b * 28 + t * 28) % (w + 120)) - 60 - mouse.x * 0.2;
        const by = h * 0.34 + Math.sin(b * 1.4) * 18 + Math.cos(t * 2 + b) * 6;
        const ala = Math.sin(t * 8 + b) * 5;
        ctx.beginPath(); ctx.moveTo(bx - 7, by - ala); ctx.quadraticCurveTo(bx - 3, by - 4, bx, by);
        ctx.quadraticCurveTo(bx + 3, by - 4, bx + 7, by - ala); ctx.stroke();
    }

    // Símbolos oaxaqueños flotantes
    espiritusOaxaca.forEach(s => {
        s.y = s.y < 0.15 ? 0.82 : s.y - s.vy;
        const a = Math.sin(Math.max(0, Math.min(1, 1 - (s.y - 0.15) / 0.67)) * Math.PI) * 0.38;
        if (a > 0.01) {
            ctx.save(); ctx.translate(s.x * w + Math.sin(t * 1.5 + s.fase) * 16, s.y * h);
            ctx.strokeStyle = `rgba(254, 206, 121, ${a})`; ctx.fillStyle = `rgba(254, 206, 121, ${a * 0.35})`;
            if (s.tipo === 0) { ctx.rotate(0.785); ctx.strokeRect(-s.tam / 2, -s.tam / 2, s.tam, s.tam); }
            else {
                ctx.scale(Math.sin(t * 5 + s.fase) * 0.3 + 0.8, 1); ctx.beginPath(); ctx.moveTo(0, 0);
                ctx.quadraticCurveTo(-s.tam, -s.tam * 0.8, -s.tam * 0.7, s.tam * 0.4); ctx.quadraticCurveTo(0, s.tam * 0.5, s.tam * 0.7, s.tam * 0.4);
                ctx.quadraticCurveTo(s.tam, -s.tam * 0.8, 0, 0); ctx.fill(); ctx.stroke();
            }
            ctx.restore();
        }
    });

    // 1. Cordillera alta + Bosque de pinos en silueta
    const yF = h * 0.62;
    ctx.fillStyle = '#281006'; ctx.beginPath(); ctx.moveTo(0, h); ctx.lineTo(0, yF);
    ctx.lineTo(w * 0.16 - mouse.x * 0.25, yF - 110); ctx.lineTo(w * 0.36 - mouse.x * 0.25, yF - 35);
    ctx.lineTo(w * 0.54 - mouse.x * 0.25, yF - 85); ctx.lineTo(w * 0.78 - mouse.x * 0.25, yF - 135);
    ctx.lineTo(w, yF - 40); ctx.lineTo(w, h); ctx.fill();
    ctx.strokeStyle = 'rgba(254, 185, 95, 0.25)'; ctx.stroke();

    // Acueducto colonial con luz cálida
    const ax = w * 0.55 - mouse.x * 0.35, ay = yF - 12;
    ctx.fillStyle = '#1B0A03'; ctx.fillRect(ax, ay - 26, 175, 30); ctx.fillStyle = '#6E2E10';
    for (let a = 0; a < 8; a++) { ctx.beginPath(); ctx.arc(ax + 12 + a * 21, ay - 6, 7, Math.PI, 0); ctx.lineTo(ax + 19 + a * 21, ay + 4); ctx.lineTo(ax + 5 + a * 21, ay + 4); ctx.fill(); }

    // 2. Cerro medio con BOSQUE DE PINOS + Pueblito iluminado + Pirámide
    const yL = h * 0.74;
    ctx.fillStyle = '#180903'; ctx.beginPath(); ctx.moveTo(0, h); ctx.lineTo(0, yL);
    ctx.quadraticCurveTo(w * 0.32 - mouse.x * 0.6, yL - 80, w * 0.70 - mouse.x * 0.6, yL - 15); ctx.lineTo(w, yL - 45); ctx.lineTo(w, h); ctx.fill();

    // Pinos en la ladera media para romper la línea lisa
    ctx.fillStyle = '#110602';
    for (let p = 0; p < 18; p++) {
        const px2 = (w * 0.04) + p * (w * 0.055) - mouse.x * 0.55;
        const py2 = yL - 25 - Math.sin(p * 0.4) * 28;
        ctx.beginPath(); ctx.moveTo(px2, py2 - 26); ctx.lineTo(px2 - 9, py2 + 6); ctx.lineTo(px2 + 9, py2 + 6); ctx.fill();
    }

    // Pueblito iluminado en la loma
    const px = w * 0.44 - mouse.x * 0.5, py = yL - 38;
    ctx.fillStyle = '#0D0401'; ctx.fillRect(px - 50, py - 16, 105, 24); ctx.fillRect(px - 8, py - 38, 18, 40);
    ctx.beginPath(); ctx.arc(px + 1, py - 38, 9, Math.PI, 0); ctx.fill();
    [[-40, -10], [-25, -7], [-12, -11], [16, -8], [30, -10], [44, -7], [-2, -26]].forEach(([dx, dy], idx) => {
        ctx.fillStyle = `rgba(254, 206, 121, ${0.65 + Math.sin(t * 4 + idx) * 0.3})`; ctx.fillRect(px + dx, py + dy, 4, 6);
    });

    // Río luminoso y puente
    const gRio = ctx.createLinearGradient(w * 0.55, yL - 10, w * 0.85, h * 0.88);
    gRio.addColorStop(0, 'rgba(254, 206, 121, 0.14)'); gRio.addColorStop(0.5, `rgba(254, 206, 121, ${0.36 + Math.sin(t * 2.5) * 0.06})`); gRio.addColorStop(1, 'rgba(254, 206, 121, 0.1)');
    ctx.fillStyle = gRio; ctx.beginPath(); ctx.moveTo(w * 0.62 - mouse.x * 0.55, yL - 12);
    ctx.bezierCurveTo(w * 0.72 - mouse.x * 0.55, yL + 15, w * 0.52 - mouse.x * 0.55, yL + 35, w * 0.78 - mouse.x * 0.55, h * 0.89);
    ctx.lineTo(w * 0.86 - mouse.x * 0.55, h * 0.89); ctx.bezierCurveTo(w * 0.60 - mouse.x * 0.55, yL + 35, w * 0.78 - mouse.x * 0.55, yL + 15, w * 0.65 - mouse.x * 0.55, yL - 12); ctx.fill();

    // Pirámide con haz de luz
    const tx = w * 0.24 - mouse.x * 0.6, ty = yL - 36;
    const haz = ctx.createLinearGradient(tx, ty - 180, tx, ty);
    haz.addColorStop(0, 'transparent'); haz.addColorStop(1, `rgba(254, 206, 121, ${0.22 + Math.sin(t * 2) * 0.05})`);
    ctx.fillStyle = haz; ctx.beginPath(); ctx.moveTo(tx - 18, ty - 180); ctx.lineTo(tx + 18, ty - 180); ctx.lineTo(tx + 85, ty); ctx.lineTo(tx - 85, ty); ctx.fill();

    ctx.fillStyle = '#0D0401'; ctx.beginPath();
    ctx.moveTo(tx - 85, ty); ctx.lineTo(tx - 62, ty - 25); ctx.lineTo(tx - 45, ty - 48); ctx.lineTo(tx + 45, ty - 48); ctx.lineTo(tx + 62, ty - 25); ctx.lineTo(tx + 85, ty); ctx.fill();
    ctx.fillRect(tx - 26, ty - 68, 52, 20); ctx.fillStyle = '#FECE79'; ctx.fillRect(tx - 5, ty - 62, 10, 14);

    // 3. Primer plano: Cerro + Camino de antorchas + Árbol gigante enmarcado + Luciérnagas
    const yC = h * 0.85; ctx.fillStyle = '#080301'; ctx.beginPath(); ctx.moveTo(0, h); ctx.lineTo(0, yC + 10);
    ctx.quadraticCurveTo(w * 0.5 - mouse.x * 1.1, yC - 30, w, yC - 55); ctx.lineTo(w, h); ctx.fill();
    ctx.strokeStyle = 'rgba(254, 206, 121, 0.42)'; ctx.lineWidth = 2; ctx.stroke();

    // Camino iluminado con antorchas hacia la pirámide
    ctx.strokeStyle = 'rgba(254, 206, 121, 0.18)'; ctx.lineWidth = 14; ctx.beginPath();
    ctx.moveTo(w * 0.38 - mouse.x * 1.1, h); ctx.quadraticCurveTo(w * 0.34 - mouse.x * 0.9, yC - 10, tx, ty + 5); ctx.stroke();

    // Árbol ancestral grande en el borde derecho con ramas colgantes
    const rx = w * 0.96 - mouse.x * 1.2;
    ctx.fillStyle = '#050200'; ctx.fillRect(rx - 22, h * 0.35, 45, h * 0.65);
    ctx.beginPath(); ctx.moveTo(rx, h * 0.42); ctx.quadraticCurveTo(w * 0.82, h * 0.32, w * 0.72, h * 0.40);
    ctx.lineTo(w * 0.74, h * 0.43); ctx.quadraticCurveTo(w * 0.84, h * 0.37, rx, h * 0.48); ctx.fill();

    dibujarAgave(w * 0.09 - mouse.x * 1.3, yC + 18, 1.15); dibujarAgave(w * 0.15 - mouse.x * 1.3, yC + 26, 0.75); dibujarAgave(w * 0.88 - mouse.x * 1.3, yC - 32, 1.25);

    // Luciérnagas doradas flotando por toda la parte baja y media
    for (let i = 0; i < 22; i++) {
        const lx2 = ((w * 0.045 * i + Math.sin(t * 1.2 + i) * 40) % w) - mouse.x * 1.25;
        const ly2 = yC - 25 + Math.cos(t * 1.8 + i * 2) * 45 - mouse.y * 0.5;
        ctx.fillStyle = `rgba(254, 206, 121, ${0.45 + Math.sin(t * 5 + i) * 0.45})`;
        ctx.beginPath(); ctx.arc(lx2, ly2, 2.2, 0, 6.28); ctx.fill();
    }
}
// --- PANTALLA 2: SANTUARIO DE VELADORAS Y MARGEN DORADO ---
const veladoras = Array.from({ length: 20 }, (_, i) => ({
    xRatio: (i + 0.5) / 20,
    alto: 14 + (i % 3) * 6,
    fase: Math.random() * Math.PI * 2,
    escala: 0.85 + (i % 2) * 0.25
}));

function dibujarMargenDorado() {
    const m1 = 18; // Margen exterior
    const m2 = 26; // Margen interior doble
    const esquina = 22;

    ctx.save();
    // Marco exterior con brillo suave
    ctx.strokeStyle = 'rgba(254, 206, 121, 0.55)';
    ctx.lineWidth = 2;
    ctx.shadowColor = 'rgba(254, 206, 121, 0.6)';
    ctx.shadowBlur = 10;
    ctx.strokeRect(m1, m1, w - m1 * 2, h - m1 * 2);

    // Marco interior más fino
    ctx.shadowBlur = 0;
    ctx.strokeStyle = 'rgba(254, 206, 121, 0.28)';
    ctx.lineWidth = 1;
    ctx.strokeRect(m2, m2, w - m2 * 2, h - m2 * 2);

    // Rombos decorativos en las 4 esquinas
    const esquinas = [
        [m1, m1],
        [w - m1, m1],
        [m1, h - m1],
        [w - m1, h - m1]
    ];

    ctx.fillStyle = '#FECE79';
    esquinas.forEach(([ex, ey]) => {
        ctx.save();
        ctx.translate(ex, ey);
        ctx.rotate(Math.PI / 4);
        ctx.fillRect(-5, -5, 10, 10);
        ctx.restore();
    });

    ctx.restore();
}

function dibujarFaroles() {
    // 1. Fondo cálido y profundo
    const cielo = ctx.createRadialGradient(w * 0.5, h * 0.5, 40, w * 0.5, h * 0.5, w * 0.85);
    cielo.addColorStop(0, '#38160A');
    cielo.addColorStop(0.55, '#190804');
    cielo.addColorStop(1, '#070201');
    ctx.fillStyle = cielo;
    ctx.fillRect(0, 0, w, h);

    // 2. Halo dorado suave detrás del formulario
    const aura = ctx.createRadialGradient(w * 0.5, h * 0.5, 20, w * 0.5, h * 0.5, 360);
    aura.addColorStop(0, 'rgba(254, 190, 85, 0.20)');
    aura.addColorStop(0.65, 'rgba(217, 70, 20, 0.06)');
    aura.addColorStop(1, 'transparent');
    ctx.fillStyle = aura;
    ctx.fillRect(0, 0, w, h);

    // 3. Camino de veladoras encendidas en la parte inferior
    const ySuelo = h * 0.94;
    veladoras.forEach(v => {
        const vx = v.xRatio * w - mouse.x * 0.6;
        const vy = ySuelo;
        const parpadeo = 0.82 + Math.sin(t * 9 + v.fase) * 0.18;

        // Resplandor cálido de cada vela
        const luzVela = ctx.createRadialGradient(vx, vy - v.alto - 6, 2, vx, vy - v.alto, 48 * v.escala);
        luzVela.addColorStop(0, `rgba(255, 210, 100, ${0.42 * parpadeo})`);
        luzVela.addColorStop(1, 'transparent');
        ctx.fillStyle = luzVela;
        ctx.beginPath();
        ctx.arc(vx, vy - v.alto - 6, 48 * v.escala, 0, Math.PI * 2);
        ctx.fill();

        // Vaso de la veladora
        ctx.fillStyle = 'rgba(255, 240, 210, 0.25)';
        ctx.fillRect(vx - 5 * v.escala, vy - v.alto, 10 * v.escala, v.alto);

        // Llama viva titilando
        ctx.fillStyle = '#FFFDF0';
        ctx.beginPath();
        ctx.ellipse(
            vx,
            vy - v.alto - 5 * parpadeo,
            2.6 * v.escala,
            5.8 * v.escala * parpadeo,
            Math.sin(t * 7 + v.fase) * 0.15,
            0,
            Math.PI * 2
        );
        ctx.fill();
    });

    // 4. Margen dorado alrededor de la pantalla
    dibujarMargenDorado();
}
// --- PANTALLA 3: PORTAL ANCESTRAL DE OCHO SUSURROS ---
function dibujarPortal() {
const cx = w / 2 + mouse.x * 0.5;
const cy = h / 2 + mouse.y * 0.5;
const radioBase = Math.min(w, h) * 0.46;
const fondo = ctx.createRadialGradient(cx, cy, 30, cx, cy, radioBase * 1.8);
fondo.addColorStop(0, '#3B190A');
fondo.addColorStop(0.55, '#170903');
fondo.addColorStop(1, '#070201');
ctx.fillStyle = fondo;
ctx.fillRect(0, 0, w, h);
// Estrella geométrica de 8 puntas girando detrás del formulario
ctx.save();
ctx.translate(cx, cy);
ctx.rotate(t * 0.18);
ctx.strokeStyle = 'rgba(254, 206, 121, 0.16)';
ctx.lineWidth = 1.5;
for (let k = 0; k < 2; k++) {
ctx.rotate((k * Math.PI) / 4);
ctx.strokeRect(-radioBase * 0.68, -radioBase * 0.68, radioBase * 1.36, radioBase * 1.36);
}
ctx.restore();
// Tres aros calendáricos con grecas girando en sentidos opuestos
[1.08, 0.82, 0.56].forEach((mult, idx) => {
const r = radioBase * mult;
const dir = idx % 2 === 0 ? 1 : -1;
ctx.save();
ctx.translate(cx, cy);
ctx.rotate(t * 0.25 * dir);
ctx.strokeStyle = `rgba(254, 206, 121, ${0.16 + idx * 0.06})`;
ctx.lineWidth = 1.5;
ctx.beginPath(); ctx.arc(0, 0, r, 0, Math.PI * 2); ctx.stroke();
const marcas = 20;
for (let i = 0; i < marcas; i++) {
const a = (i * Math.PI * 2) / marcas;
ctx.beginPath();
ctx.moveTo(Math.cos(a) * (r - 7), Math.sin(a) * (r - 7));
ctx.lineTo(Math.cos(a) * (r + 7), Math.sin(a) * (r + 7));
ctx.stroke();
}
ctx.restore();
});
}
function bucleEscenarios() {
t += 0.012;
ctx.clearRect(0, 0, w, h);
if (pantallaActual === 'paisaje') dibujarPaisaje();
else if (pantallaActual === 'faroles') dibujarFaroles();
else dibujarPortal();
requestAnimationFrame(bucleEscenarios);
}
bucleEscenarios();
</script>

</body>
</html>
 