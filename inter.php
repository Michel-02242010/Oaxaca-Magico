<?php
session_start();
$nombre_alumno = $_SESSION['alumno_nombre'] ?? "Explorador";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Intermedio</title>
    <link rel="stylesheet" href="style_inter.css">
</head>
<body>

    <div class="area">
        <ul class="circles">
            <li></li><li></li><li></li><li></li><li></li>
            <li></li><li></li><li></li><li></li><li></li>
        </ul>
    </div>
    <canvas id="fondoInter"></canvas>

    <pointer-particles style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; min-height: 100vh; z-index: 1; pointer-events: none; display: block;"></pointer-particles>

    <div class="parchment">
        <h1 class="titulo">Misión: El Origen de los Relatos</h1>
        
        <p class="texto">¡Bienvenido, Explorador <strong><?php echo htmlspecialchars($nombre_alumno); ?></strong>!</p>
        <p class="texto">Las historias antiguas de nuestras comunidades corren el peligro de ser olvidadas. 
            Tu primera tarea consiste en aprender a distinguir la realidad de la fantasía.</p>
        <p class="texto">¿Estás listo?</p>

        <div style="text-align: center;">
            <button class="btn" onclick="window.location.href='mito_leyenda.php'">
                Estoy listo
            </button>
        </div>
    </div>

    <!-- Script movido al final para evitar errores de carga en el DOM -->
    <script src="js/particulas_inter.js"></script>
     <script src="js/binu.js?v=3"></script>
     <script>
const canvas = document.getElementById('fondoInter');
const ctx = canvas.getContext('2d');
let w, h, t = 0, mouse = { x: 0, y: 0 };

function ajustar() {
    w = canvas.width = window.innerWidth;
    h = canvas.height = window.innerHeight;
}
window.addEventListener('resize', ajustar);
window.addEventListener('mousemove', e => {
    mouse.x = (e.clientX / w - 0.5) * 20;
    mouse.y = (e.clientY / h - 0.5) * 20;
});
ajustar();

function animarFondoInter() {
    t += 0.015;
    ctx.clearRect(0, 0, w, h);

    // Sombra suave en las esquinas para resaltar el pergamino
    const viñeta = ctx.createRadialGradient(w * 0.5, h * 0.5, h * 0.25, w * 0.5, h * 0.5, w * 0.75);
    viñeta.addColorStop(0, 'transparent');
    viñeta.addColorStop(1, 'rgba(10, 4, 1, 0.65)');
    ctx.fillStyle = viñeta;
    ctx.fillRect(0, 0, w, h);

    const pulso = Math.sin(t) * 12;

    // 1. ARCO SUPERIOR IZQUIERDO (detrás de Binu y su globo de texto)
    const rIzq = Math.min(w, h) * 0.52 + pulso;
    ctx.save();
    ctx.shadowColor = '#FECE79';
    ctx.shadowBlur = 22;
    
    ctx.strokeStyle = 'rgba(254, 206, 121, 0.65)';
    ctx.lineWidth = 3;
    ctx.beginPath();
    ctx.arc(w * 0.08 + mouse.x, h * 0.08 + mouse.y, rIzq, 0.05 * Math.PI, 0.62 * Math.PI);
    ctx.stroke();

    ctx.strokeStyle = 'rgba(254, 206, 121, 0.22)';
    ctx.lineWidth = 1.5;
    ctx.beginPath();
    ctx.arc(w * 0.08 + mouse.x, h * 0.08 + mouse.y, rIzq - 24, 0.08 * Math.PI, 0.58 * Math.PI);
    ctx.stroke();
    ctx.restore();

    // 2. ARCO INFERIOR DERECHO
    const rDer = Math.min(w, h) * 0.48 - pulso;
    ctx.save();
    ctx.shadowColor = '#E67323';
    ctx.shadowBlur = 22;

    ctx.strokeStyle = 'rgba(254, 185, 85, 0.6)';
    ctx.lineWidth = 3;
    ctx.beginPath();
    ctx.arc(w * 0.96 - mouse.x, h * 0.96 - mouse.y, rDer, 1.05 * Math.PI, 1.55 * Math.PI);
    ctx.stroke();

    ctx.strokeStyle = 'rgba(254, 185, 85, 0.2)';
    ctx.lineWidth = 1.5;
    ctx.beginPath();
    ctx.arc(w * 0.96 - mouse.x, h * 0.96 - mouse.y, rDer - 22, 1.08 * Math.PI, 1.52 * Math.PI);
    ctx.stroke();
    ctx.restore();

    // 3. Marco fino elegante en los bordes
    ctx.strokeStyle = 'rgba(254, 206, 121, 0.16)';
    ctx.lineWidth = 1.2;
    ctx.strokeRect(24, 24, w - 48, h - 48);

    requestAnimationFrame(animarFondoInter);
}
animarFondoInter();
</script>

</body>
</html>
