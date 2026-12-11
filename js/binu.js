function iniciarBinu() {
    // Evitar duplicados dentro de iframes
    if (window.self !== window.top) return;
    if (document.getElementById("binu-contenedor")) return;

        const rutaActual = decodeURIComponent(window.location.pathname).toLowerCase();
    const scriptActual = document.currentScript || document.querySelector('script[src*="binu.js"]');
    const rutaBase = scriptActual ? scriptActual.src.replace(/js\/binu\.js.*$/i, "") : "";
    const rutaImagenBinu = rutaBase + "img_binu/binu.png";

    let vozSeleccionada = null;
    let pendienteAutoplay = false;
    let mensajeActual = "";
    let modoLoginDirecto = false;

    function obtenerNombre() {
        return localStorage.getItem("explorador_usuario") || "Explorador";
    }

    // Memoria de frases dichas para no repetir nunca la misma
    function obtenerHistorial() {
        try { return JSON.parse(sessionStorage.getItem("binu_historial") || "[]"); }
        catch (e) { return []; }
    }

    function elegirFraseSinRepetir(opciones) {
        const historial = obtenerHistorial();
        const disponibles = opciones.filter(f => !historial.includes(f));
        const listaFinal = disponibles.length > 0 ? disponibles : opciones;
        const elegida = listaFinal[Math.floor(Math.random() * listaFinal.length)];

        historial.push(elegida);
        sessionStorage.setItem("binu_historial", JSON.stringify(historial));
        return elegida;
    }

    // 1. Estilos CSS (Binu grande a la izquierda + salto)
    const estilos = document.createElement("style");
    estilos.innerHTML = [
        "#binu-contenedor { position: fixed; bottom: 10px; left: 15px; z-index: 2147483647; display: flex; flex-direction: column; align-items: flex-start; font-family: 'Quicksand', 'Segoe UI', sans-serif; pointer-events: none; }",
        "#binu-globo { pointer-events: auto; background: #FFFBF2; border: 3px solid #E6A341; border-radius: 20px; padding: 14px 18px; max-width: 315px; box-shadow: 0 8px 20px rgba(0,0,0,0.65); margin-bottom: 6px; color: #2B160A; font-size: 15px; font-weight: 600; line-height: 1.4; position: relative; }",
        "#binu-globo::after { content: ''; position: absolute; bottom: -10px; left: 150px; border-width: 10px 10px 0; border-style: solid; border-color: #E6A341 transparent; }",
        "#binu-btn-hablar { margin-top: 8px; background: linear-gradient(135deg, #E6A341, #8C0902); color: #FFFBF2; border: none; padding: 6px 14px; border-radius: 10px; cursor: pointer; font-weight: bold; font-size: 13px; }",
        "#binu-personaje { pointer-events: auto; position: relative; width: 420px; cursor: pointer; animation: flotarBinu 3s ease-in-out infinite; }",
        "#binu-personaje img { width: 100%; display: block; filter: drop-shadow(0 8px 15px rgba(0,0,0,0.65)); }",
        "#binu-boca { position: absolute; top: 41.2%; left: 50.4%; transform: translate(-50%, -50%); width: 24px; height: 0px; background: #7a1c1c; border-bottom: 3px solid #d97a7a; border-radius: 3px 3px 14px 14px; opacity: 0; pointer-events: none; }",
        ".hablando #binu-boca { opacity: 1; animation: moverBoca 0.17s infinite alternate; }",
        "@keyframes moverBoca { 0% { height: 5px; width: 24px; } 100% { height: 19px; width: 20px; } }",
        "@keyframes flotarBinu { 0%, 100% { transform: translateY(0px); } 50% { transform: translateY(-6px); } }",
        "@keyframes saltoBinu { 0%, 100% { transform: translateY(0) rotate(0deg); } 30% { transform: translateY(-25px) rotate(-5deg); } 50% { transform: translateY(-15px) rotate(5deg); } 75% { transform: translateY(0) scaleY(0.9); } }",
        ".binu-saltando { animation: saltoBinu 0.7s ease-in-out !important; }",
        "@media (max-width: 600px) { #binu-personaje { width: 170px; } #binu-globo { max-width: 220px; font-size: 13px; padding: 10px 12px; } #binu-globo::after { left: 65px; } }"

    ].join("\n");
    document.head.appendChild(estilos);

    // 2. Crear HTML de Binu
    const contenedor = document.createElement("div");
    contenedor.id = "binu-contenedor";
    contenedor.innerHTML =
        '<div id="binu-globo">' +
            '<div id="binu-texto">¡Hola! Soy Binu.</div>' +
            '<button type="button" id="binu-btn-hablar">🔊 Repetir</button>' +
        '</div>' +
        '<div id="binu-personaje" title="Haz clic para repetir">' +
            '<img src="' + rutaImagenBinu + '" alt="Binu">' +
            '<div id="binu-boca"></div>' +
        '</div>';

    document.body.appendChild(contenedor);

    const textoEl = document.getElementById("binu-texto");
    const btnHablar = document.getElementById("binu-btn-hablar");
    const personaje = document.getElementById("binu-personaje");

    function hacerSaltarBinu() {
        personaje.classList.remove("binu-saltando");
        void personaje.offsetWidth; // Reinicia la animación si salta seguido
        personaje.classList.add("binu-saltando");
        setTimeout(() => personaje.classList.remove("binu-saltando"), 700);
    }

    // 3. Configurar únicamente la voz tierna natural del navegador
    function cargarMejorVoz() {
        if (!("speechSynthesis" in window)) return null;
        const voces = window.speechSynthesis.getVoices();
        if (!voces.length) return null;

        const vocesEs = voces.filter(v => v.lang.toLowerCase().includes("es"));
        const prohibidas = ["raul", "jorge", "pablo", "diego", "alvaro", "carlos", "juan", "miguel", "pedro", "male"];
        const suaves = vocesEs.filter(v => !prohibidas.some(p => v.name.toLowerCase().includes(p)));

        const prioridades = ["dalia", "natural", "online", "google español", "sabina", "paulina", "monica", "paloma"];
        for (const p of prioridades) {
            const encontrada = suaves.find(v => v.name.toLowerCase().includes(p));
            if (encontrada) return encontrada;
        }
        return suaves[0] || vocesEs[0] || null;
    }

    if ("speechSynthesis" in window) {
        vozSeleccionada = cargarMejorVoz();
        window.speechSynthesis.onvoiceschanged = () => {
            vozSeleccionada = cargarMejorVoz();
        };
    }

    function detenerVoz() {
        if ("speechSynthesis" in window) window.speechSynthesis.cancel();
        personaje.classList.remove("hablando");
    }

    function hablarTexto(texto) {
        hacerSaltarBinu();
        if (!("speechSynthesis" in window)) return;
        detenerVoz();

        const ejecutarVoz = () => {
            const utter = new SpeechSynthesisUtterance(texto);
            if (!vozSeleccionada) vozSeleccionada = cargarMejorVoz();
            if (vozSeleccionada) utter.voice = vozSeleccionada;

            utter.lang = "es-MX";
            utter.pitch = 1.42;
            utter.rate = 0.98;
            utter.volume = 1.0;

            utter.onstart = () => {
                pendienteAutoplay = false;
                personaje.classList.add("hablando");
            };
            utter.onend = () => personaje.classList.remove("hablando");
            utter.onerror = () => {
                pendienteAutoplay = true;
                personaje.classList.remove("hablando");
            };

            window.speechSynthesis.speak(utter);
        };

        if (!window.speechSynthesis.getVoices().length) {
            setTimeout(ejecutarVoz, 150);
        } else {
            ejecutarVoz();
        }
    }

    function binuDice(nuevoMensaje) {
        mensajeActual = nuevoMensaje;
        textoEl.textContent = nuevoMensaje;
        hablarTexto(nuevoMensaje);
    }

    document.addEventListener("pointerdown", () => {
        if (pendienteAutoplay && mensajeActual) {
            hablarTexto(mensajeActual);
        }
    }, { once: true });

    btnHablar.addEventListener("click", (e) => {
        e.stopPropagation();
        hablarTexto(mensajeActual);
    });
    personaje.addEventListener("click", (e) => {
        e.stopPropagation();
        hablarTexto(mensajeActual);
    });

    // 4. Lógica inteligente por pantalla y memoria de recorrido
    const nombre = obtenerNombre();

        // PANTALLA 1: index.php (Bienvenida, Registro y Login)
    if (document.getElementById("loginBox") || rutaActual.endsWith("index.php")) {

        sessionStorage.removeItem("binu_historial");
        sessionStorage.removeItem("ultima_region_visitada");
        sessionStorage.removeItem("mapa_ya_visitado");

        const errorEl = document.getElementById("mensaje-error-php");
        const inputModo = document.getElementById("modo_login");
        modoLoginDirecto = (inputModo && inputModo.value === "si");

        // 1. Si hubo un error al enviar el formulario, Binu reacciona al error exacto
        if (errorEl) {
            const textoError = errorEl.textContent.toLowerCase();

            if (textoError.includes("no existe")) {
                binuDice(elegirFraseSinRepetir([
                    "¡Ups! No encuentro ese nombre en mis pergaminos. Si aún no tienes una cuenta, dale clic al botón de arriba que dice No tengo una cuenta para crear una.",
                    "¡Vaya! Ese usuario no está registrado todavía. Presiona el botón de arriba para registrarte y comenzar tu aventura."
                ]));
            } else if (textoError.includes("contraseña")) {
                binuDice(elegirFraseSinRepetir([
                    "¡Casi! Esa no es tu clave secreta. Inténtalo de nuevo o toca el ojito para revisar lo que escribiste.",
                    "¡Mmm! La contraseña no coincide. Revisa bien tus letras o números y vuelve a intentarlo."
                ]));
            } else if (textoError.includes("ocupado")) {
                binuDice(elegirFraseSinRepetir([
                    "¡Ese nombre de explorador ya lo usa alguien más! Escribe otro nombre o toca Ya tengo una cuenta si eres tú.",
                    "¡Ese usuario ya existe! Prueba agregando tu apellido o dale clic arriba si ya te habías registrado."
                ]));
            } else {
                binuDice("¡Falta algún dato importante! Revisa que todos los espacios estén llenos para continuar.");
            }
        } else {
            // 2. Entrada normal por primera vez
            binuDice(elegirFraseSinRepetir([
                "¡Hola! Soy Binu, tu guía por Oaxaca. Si estás listo, ¡comencemos tu aventura!",
                "¡Qué alegría verte! Soy Binu y juntos descubriremos los mitos y leyendas de Oaxaca. ¡Presiona empezar!"
            ]));
        }

        const btnEmpezar = document.getElementById("btnEmpezar");
        if (btnEmpezar) {
            btnEmpezar.addEventListener("click", () => {
                binuDice(elegirFraseSinRepetir([
                    "¡Qué emoción! Escribe primero tu nombre para conocernos.",
                    "¡Vamos allá! Llena tus datos para crear tu pase de explorador."
                ]));
            });
        }

        const btnProfaLogin = document.getElementById("btn-profa-login");
        if (btnProfaLogin) {
            btnProfaLogin.addEventListener("click", () => {
                // Esperamos un instante para leer el nuevo valor de modo_login tras el clic
                setTimeout(() => {
                    const modoActual = document.getElementById("modo_login");
                    modoLoginDirecto = (modoActual && modoActual.value === "si");

                    if (modoLoginDirecto) {
                        binuDice(elegirFraseSinRepetir([
                            "¡Bienvenido de vuelta! Escribe tu usuario y contraseña para ir directo al mapa.",
                            "¡Qué bueno verte otra vez! Ingresa tus datos para continuar tu viaje por Oaxaca."
                        ]));
                    } else {
                        binuDice(elegirFraseSinRepetir([
                            "¡Vamos a crear tu cuenta nueva! Escribe tu nombre, tu grupo y elige una clave secreta.",
                            "¡Genial! Regístrate aquí con tu nombre y grupo para comenzar la aventura."
                        ]));
                    }
                }, 50);
            });
        }

        const inputUsuario = document.querySelector('input[name="usuario"]');
        if (inputUsuario) {
            inputUsuario.addEventListener("change", () => {
                const nomEscrito = inputUsuario.value.trim();
                if (nomEscrito !== "") {
                    localStorage.setItem("explorador_usuario", nomEscrito);
                    if (modoLoginDirecto) {
                        binuDice("¡Qué alegría verte de nuevo " + nomEscrito + "! Ahora escribe tu clave secreta.");
                    } else {
                        binuDice("¡Mucho gusto " + nomEscrito + "! Ahora escribe tu grupo y crea tu clave secreta.");
                    }
                }
            });
        }

        const inputGrupo = document.getElementById("txt-grupo");
        if (inputGrupo) {
            inputGrupo.addEventListener("change", () => {
                if (inputGrupo.value.trim() !== "" && !modoLoginDirecto) {
                    binuDice("¡Excelente grupo! Por último, inventa una clave secreta fácil de recordar.");
                }
            });
        }
    }

    // PANTALLA 2: inter.php (Misión)
    else if (rutaActual.includes("inter.php")) {
        binuDice("¡Bienvenido " + nombre + "! Lee con atención el pergamino de tu primera misión, y continua explorando.");
    }
    // PANTALLA 3: mito_leyenda.php (El Códice / Libro)
    else if (rutaActual.includes("mito_leyenda.php")) {
binuDice(nombre + ", este es el códice antiguo. Haz clic en Explorar Mito o Explorar Leyenda para escuchar su narración.");
const audioMito = document.getElementById("audio-mito");
const audioLeyenda = document.getElementById("audio-leyenda");
[audioMito, audioLeyenda].forEach(audio => {
if (audio) audio.addEventListener("play", detenerVoz);
});
}
// PANTALLA 4: parte2.php (Cuadro comparativo)
else if (rutaActual.includes("parte2.php")) {
binuDice("¡Excelente avance, " + nombre + "! Aquí puedes comparar en qué se parecen y diferencian el mito y la leyenda.");
}
// PANTALLA 5: Mapa Interactivo (Distingue la PRIMERA vez vs cuando SALE de una región)
else if (rutaActual.includes("oaxacamagico") || rutaActual.includes("plataforma.php")) {
const yaVisitoMapa = sessionStorage.getItem("mapa_ya_visitado") === "si";
const regionAnterior = sessionStorage.getItem("ultima_region_visitada");
if (regionAnterior) {
const fraseSalidaRegion = elegirFraseSinRepetir([
"¡Qué gran recorrido por " + regionAnterior + ", " + nombre + "! Continúa explorando la región que desees.",
"¡Excelente, " + nombre + "! Ya conoces los relatos de " + regionAnterior + ". Elige otra región del mapa para seguir.",
"¡Muy bien, " + nombre + "! Después de visitar " + regionAnterior + ", ¿qué otra región te gustaría descubrir ahora?",
"¡Seguimos la aventura " + nombre + "! Continúa explorando cualquiera de las otras regiones de Oaxaca."
]);
binuDice(fraseSalidaRegion);
sessionStorage.removeItem("ultima_region_visitada");
sessionStorage.setItem("mapa_ya_visitado", "si");
} else if (yaVisitoMapa) {
const fraseContinuarMapa = elegirFraseSinRepetir([
"Continúa explorando la región que desees, " + nombre + ".",
"¡Tú decides el siguiente destino " + nombre + "! Haz clic en otra región del mapa.",
"Aún hay más mitos y leyendas por descubrir en Oaxaca " + nombre + ". Elige la región que quieras."
]);
binuDice(fraseContinuarMapa);
} else {
sessionStorage.setItem("mapa_ya_visitado", "si");
binuDice("¡Llegamos al mapa de Oaxaca " + nombre + "! Haz clic sobre cualquiera de las ocho regiones para escuchar sus susurros.");
}
document.querySelectorAll(".tab-btn").forEach(btn => {
btn.addEventListener("click", () => {
const textoBtn = btn.textContent.toLowerCase();
if (textoBtn.includes("mapa")) {
const fraseTabMapa = elegirFraseSinRepetir([
"Continúa explorando la región que desees, " + nombre + ".",
"¡Elige una región del mapa " + nombre + ", para descubrir su historia!"
]);
binuDice(fraseTabMapa);
} else if (textoBtn.includes("juegos")) {
binuDice("¡Hora de jugar, " + nombre + "! Demuestra todo lo que aprendiste sobre las regiones de Oaxaca.");
} else if (textoBtn.includes("aprender")) {
binuDice("Lee con calma la historia de la Princesa Donají, " + nombre + ".");
}
});
});
}
    // PANTALLA 6: Narración / Pergamino de región (Binu NO aparece aquí, solo guarda la región)
    else if (rutaActual.includes("leyendas.php") || rutaActual.includes("narracion") || rutaActual.includes("pergamino")) {
        let nombreRegion = "esta región";
        if (rutaActual.includes("mixteca")) nombreRegion = "la Mixteca";
        else if (rutaActual.includes("istmo")) nombreRegion = "el Istmo";
        else if (rutaActual.includes("valles")) nombreRegion = "los Valles Centrales";
        else if (rutaActual.includes("costa")) nombreRegion = "la Costa";
        else if (rutaActual.includes("canada") || rutaActual.includes("cañada")) nombreRegion = "la Cañada";
        else if (rutaActual.includes("papaloapan")) nombreRegion = "la Cuenca del Papaloapan";
        else if (rutaActual.includes("norte") || rutaActual.includes("juarez")) nombreRegion = "la Sierra Norte";
        else if (rutaActual.includes("sur")) nombreRegion = "la Sierra Sur";

        sessionStorage.setItem("ultima_region_visitada", nombreRegion);
        sessionStorage.setItem("mapa_ya_visitado", "si");

        // Ocultamos a Binu en el pergamino por si acaso estuviera incluido el script
        contenedor.style.display = "none";
        return;
    }
    // PANTALLA 7: Desafíos de la Región (Puntería Ancestral, Memoria del Códice, Sabiduría Oaxaqueña)
    else if (rutaActual.includes("juego") || rutaActual.includes("desafio") || rutaActual.includes("reto") || document.body.innerText.includes("DESAFÍOS DE LA REGIÓN")) {
        // Detectamos la región por la URL o por lo que guardó el pergamino anterior
        let regionDesafio = sessionStorage.getItem("ultima_region_visitada") || "esta región";
        if (rutaActual.includes("mixteca")) regionDesafio = "la Mixteca";
        else if (rutaActual.includes("istmo")) regionDesafio = "el Istmo";
        else if (rutaActual.includes("valles")) regionDesafio = "los Valles Centrales";
        else if (rutaActual.includes("costa")) regionDesafio = "la Costa";
        else if (rutaActual.includes("canada") || rutaActual.includes("cañada")) regionDesafio = "la Cañada";
        else if (rutaActual.includes("papaloapan")) regionDesafio = "la Cuenca del Papaloapan";
        else if (rutaActual.includes("norte") || rutaActual.includes("juarez")) regionDesafio = "la Sierra Norte";
        else if (rutaActual.includes("sur")) regionDesafio = "la Sierra Sur";

        sessionStorage.setItem("ultima_region_visitada", regionDesafio);
        sessionStorage.setItem("mapa_ya_visitado", "si");

        binuDice(elegirFraseSinRepetir([
            "¡Llegamos a los desafíos de " + regionDesafio + ", " + nombre + "! Elige uno de los tres retos para poner a prueba tu sabiduría.",
            "¡Hora de jugar, " + nombre + "! Demuestra todo lo que aprendiste sobre " + regionDesafio + " en Puntería Ancestral, Memoria o Sabiduría.",
            "¡Excelente lectura, " + nombre + "! Ahora supera los tres desafíos de " + regionDesafio + " para convertirte en guardián de su leyenda.",
            "¡Tú puedes, " + nombre + "! Escoge el Reto 1, 2 o 3 y demuestra tu dominio sobre los relatos de " + regionDesafio + "."
        ]));
    }

// Cualquier otra pantalla
else {
binuDice("¡Seguimos explorando Oaxaca, " + nombre + "!");
}
}
if (document.readyState === "loading") {
document.addEventListener("DOMContentLoaded", iniciarBinu);
} else {
iniciarBinu();
}