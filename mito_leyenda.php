<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mitos y Leyendas</title>
    <!-- Vinculamos tu archivo CSS limpio -->
    <link rel="stylesheet" href="css/libro.css">
</head>
<body>

    <style>
@font-face {
    font-family: 'texto'; 
    src: url('fuentes/texto.otf') format('truetype');   
}

@font-face {
    font-family: 'titulo';
    src: url('fuentes/titulo.otf') format('truetype');
}

@font-face {
    font-family: 'butter'; 
    src: url('fuentes/butter.otf') format('truetype'); 
    
}
#fondo-faroles {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    pointer-events: none;
    z-index: 2;
    opacity: 1;
}


</style>

  
    <div id="capa-antorcha"></div>
    <body>
    
  <button class="boton-uiverse-rpg" id="btn-esquina" onclick="window.location.href='MapaPlataforma/OaxacaMagico/index.html'">
    <span>Ir a mapa</span>
</button>

</button>

    <video autoplay loop muted playsinline id="video-humo-fondo">
        <source src="img_libro/humo.mp4" type="video/mp4">
    </video>
    <canvas id="fondo-faroles"></canvas>


<audio id="efecto-hoja" src="sonido/sonido_1.mp3" preload="auto"></audio>

    <!-- 📜 ESTRUCTURA DEL CÓDICE -->
    <div class="escena-codice-rpg">
        <div class="libro-contenedor">
            
            <!-- 📑 HOJA IZQUIERDA: EL MITO -->
            <div class="pagina-libro" id="hoja-mito">
                <h2 class="titulo-pagina">El Mito</h2>
                <div class="separador"></div>
                
                <div class="contenido-texto">
                 <p id="mito-p1"></p>
                 <p id="mito-p2"></p>
                 <p id="mito-p3"></p>
               </div>
                
                
                <!-- ID único para la caja de la imagen -->
                <div class="contenedor-ilustracion" id="ilustracion-original-mito">
                    <img src="img_libro/2dios.png" alt="Mito">
                </div>
                
                <button class="boton-uiverse-rpg" id="btn-mito" onclick="controlarNavegacion('mito')">
                    <span>Explorar Mito</span>
                </button>
            </div>

            <!-- 📑 HOJA DERECHA: LA LEYENDA -->
            <div class="pagina-libro" id="hoja-leyenda">
                <h2 class="titulo-pagina">La Leyenda</h2>
                <div class="separador"></div>

                <div class="contenido-texto" id="texto-leyenda">
                 <p id="leyenda-p1"></p>
                 <p id="leyenda-p2"></p>
                 <p id="leyenda-p3"></p>
                </div>

                <div class="contenedor-ilustracion" id="ilustracion-original-leyenda">
                    <img src="img_libro/2llorona.png" alt="Leyenda">
                </div>
                
                <button class="boton-uiverse-rpg" id="btn-leyenda" onclick="controlarNavegacion('leyenda')">
                    <span>Explorar Leyenda</span>
                </button>
            </div>

        </div>
    </div> 
    <audio id="audio-mito" src="sonido/1_mito.mp3" preload="auto"></audio>
    <audio id="audio-leyenda" src="sonido/1_leyenda.mp3" preload="auto"></audio>

     
    <script src="js/mito_leyenda.js"></script>
   <script src="js/binu.js?v=4"></script>
   <script>
    const canvasFaroles = document.getElementById('fondo-faroles');
    const ctxF = canvasFaroles.getContext('2d');

    function ajustarCanvas() {
        canvasFaroles.width = window.innerWidth;
        canvasFaroles.height = window.innerHeight;
    }
    window.addEventListener('resize', ajustarCanvas);
    ajustarCanvas();

    const faroles = [];
    const chispas = [];
    const cantidadFaroles = 16;
    const cantidadChispas = 40;

    // Crear faroles con brillo completo como en el login
    for (let i = 0; i < cantidadFaroles; i++) {
        const escala = Math.random() * 0.65 + 0.55;
        faroles.push({
            x: Math.random() * canvasFaroles.width,
            y: Math.random() * canvasFaroles.height,
            ancho: 20 * escala,
            alto: 28 * escala,
            velocidadY: (Math.random() * 0.35 + 0.15) * escala,
            oscilacion: Math.random() * Math.PI * 2,
            opacidad: Math.min(1, (Math.random() * 0.3 + 0.75) * escala + 0.25)
        });
    }

    // Crear chispas mágicas brillantes
    for (let i = 0; i < cantidadChispas; i++) {
        chispas.push({
            x: Math.random() * canvasFaroles.width,
            y: Math.random() * canvasFaroles.height,
            radio: Math.random() * 2 + 1,
            velocidadY: Math.random() * 0.45 + 0.12,
            parpadeo: Math.random() * Math.PI * 2
        });
    }

    function animarFaroles() {
        ctxF.clearRect(0, 0, canvasFaroles.width, canvasFaroles.height);

        // 1. Chispas mágicas
        chispas.forEach(c => {
            c.y -= c.velocidadY;
            c.parpadeo += 0.045;
            if (c.y < -10) {
                c.y = canvasFaroles.height + 10;
                c.x = Math.random() * canvasFaroles.width;
            }
            const alfaChispa = 0.5 + Math.sin(c.parpadeo) * 0.45;
            ctxF.fillStyle = `rgba(255, 225, 140, ${alfaChispa})`;
            ctxF.beginPath();
            ctxF.arc(c.x, c.y, c.radio, 0, Math.PI * 2);
            ctxF.fill();
        });

        // 2. Faroles cálidos
        faroles.forEach(f => {
            f.y -= f.velocidadY;
            f.oscilacion += 0.012;
            const xActual = f.x + Math.sin(f.oscilacion) * 14;

            if (f.y < -50) {
                f.y = canvasFaroles.height + 50;
                f.x = Math.random() * canvasFaroles.width;
            }

            // Resplandor exterior
            const halo = ctxF.createRadialGradient(
                xActual, f.y, 2,
                xActual, f.y, f.alto * 2.4
            );
            halo.addColorStop(0, `rgba(255, 175, 60, ${f.opacidad * 0.65})`);
            halo.addColorStop(1, 'rgba(255, 110, 20, 0)');
            ctxF.fillStyle = halo;
            ctxF.beginPath();
            ctxF.arc(xActual, f.y, f.alto * 2.4, 0, Math.PI * 2);
            ctxF.fill();

            // Cuerpo del farol
            const luzInterna = ctxF.createRadialGradient(
                xActual, f.y + f.alto * 0.1, 1,
                xActual, f.y, f.alto * 0.85
            );
            luzInterna.addColorStop(0, `rgba(255, 250, 215, ${f.opacidad})`);
            luzInterna.addColorStop(0.55, `rgba(255, 155, 45, ${f.opacidad})`);
            luzInterna.addColorStop(1, `rgba(190, 70, 15, ${f.opacidad * 0.9})`);

            ctxF.fillStyle = luzInterna;
            ctxF.beginPath();
            ctxF.roundRect(xActual - f.ancho / 2, f.y - f.alto / 2, f.ancho, f.alto, 5);
            ctxF.fill();

            // Base brillante del fuego
            ctxF.fillStyle = `rgba(255, 255, 230, ${f.opacidad})`;
            ctxF.beginPath();
            ctxF.ellipse(xActual, f.y + f.alto * 0.32, f.ancho * 0.28, f.alto * 0.09, 0, 0, Math.PI * 2);
            ctxF.fill();
        });

        requestAnimationFrame(animarFaroles);
    }

    animarFaroles();
</script>

</html>
