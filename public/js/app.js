/**
 * ============================================
 * APP.JS - Lógica Principal del Algebra Game
 * "El mundo del saber, es muy maravilloso"
 * ============================================
 */

/**
 * DATOS DE EJEMPLO PARA LOS SUBTEMAS
 * Estos datos vendrán de la base de datos en producción
 */
const SUBTEMAS = [
    {
        id: 1,
        titulo: "Números y Operaciones Algebraicas",
        numero_orden: 1,
        icono: "🔢",
        color_fondo: "#667eea",
        ejercicios_completados: 0,
        total_ejercicios: 4,
        desbloqueado: true,
        descripcion: "Aprende las bases de los números y operaciones algebraicas fundamentales"
    },
    {
        id: 2,
        titulo: "Expresiones Algebraicas", 
        numero_orden: 2,
        icono: "📝",
        color_fondo: "#764ba2",
        ejercicios_completados: 0,
        total_ejercicios: 4,
        desbloqueado: false,
        descripcion: "Domina la construcción y simplificación de expresiones algebraicas"
    },
    {
        id: 3,
        titulo: "Factorización",
        numero_orden: 3,
        icono: "🧩",
        color_fondo: "#f093fb",
        ejercicios_completados: 0,
        total_ejercicios: 4,
        desbloqueado: false,
        descripcion: "Aprende a descomponer expresiones algebraicas en factores"
    },
    {
        id: 4,
        titulo: "Ecuaciones e Inecuaciones",
        numero_orden: 4,
        icono: "⚖️",
        color_fondo: "#4facfe",
        ejercicios_completados: 0,
        total_ejercicios: 4,
        desbloqueado: false,
        descripcion: "Resuelve ecuaciones y comprende las desigualdades algebraicas"
    },
    {
        id: 5,
        titulo: "Sistemas de Ecuaciones",
        numero_orden: 5,
        icono: "🔄",
        color_fondo: "#43e97b",
        ejercicios_completados: 0,
        total_ejercicios: 4,
        desbloqueado: false,
        descripcion: "Métodos para resolver sistemas de ecuaciones lineales"
    },
    {
        id: 6,
        titulo: "Funciones y Gráficas",
        numero_orden: 6,
        icono: "📊",
        color_fondo: "#fa709a",
        ejercicios_completados: 0,
        total_ejercicios: 4,
        desbloqueado: false,
        descripcion: "Representación gráfica y análisis de funciones algebraicas"
    },
    {
        id: 7,
        titulo: "Exponentes y Radicales",
        numero_orden: 7,
        icono: "💥",
        color_fondo: "#ff9a9e",
        ejercicios_completados: 0,
        total_ejercicios: 4,
        desbloqueado: false,
        descripcion: "Operaciones con potencias, raíces y radicales"
    },
    {
        id: 8,
        titulo: "Polinomios",
        numero_orden: 8,
        icono: "🔢",
        color_fondo: "#a8edea",
        ejercicios_completados: 0,
        total_ejercicios: 4,
        desbloqueado: false,
        descripcion: "Operaciones y propiedades de los polinomios algebraicos"
    }
];

/**
 * ESTADO GLOBAL DEL JUEGO
 * Controla toda la información del usuario y progreso
 */
let estadoJuego = {
    puntos: 0,
    vidas: 4,
    nivel: 1,
    subtemaActual: null,
    sonidoActivado: false,
    ejerciciosCompletados: 0,
    rachaActual: 0,
    mejorRacha: 0,
    ultimoAcceso: null
};

/**
 * FUNCIÓN: Inicializar el juego
 * OBJETIVO: Cargar estado guardado y configurar interfaz
 * EVENTOS: Se ejecuta al cargar la página
 */
function inicializarJuego() {
    console.log('🎮 Inicializando Algebra Game...');
    
    // Cargar estado del localStorage si existe
    const estadoGuardado = localStorage.getItem('algebraGameEstado');
    if (estadoGuardado) {
        try {
            const estado = JSON.parse(estadoGuardado);
            estadoJuego = { ...estadoJuego, ...estado };
            console.log('✅ Estado del juego cargado:', estadoJuego);
        } catch (error) {
            console.error('❌ Error cargando estado:', error);
        }
    }
    
    // Configurar botón de sonido según preferencias guardadas
    const sonidoGuardado = localStorage.getItem('algebraGameSounds');
    if (sonidoGuardado !== null) {
        estadoJuego.sonidoActivado = JSON.parse(sonidoGuardado);
        const btnSound = document.getElementById('btnSound');
        if (btnSound) {
            btnSound.textContent = estadoJuego.sonidoActivado ? '🔊' : '🔇';
        }
    }
    
    // Verificar recuperación automática de vidas
    verificarRecuperacionVidas();
    
    // Actualizar interfaz de usuario
    actualizarUI();
    
    // Mostrar logro de bienvenida si es primera vez
    if (!localStorage.getItem('algebraGamePrimeraVez')) {
        setTimeout(() => {
            mostrarLogro('¡Bienvenido a Algebra Game! 🎉 Comienza tu aventura matemática');
            localStorage.setItem('algebraGamePrimeraVez', 'true');
        }, 2000);
    }
    
    console.log('🎯 Juego inicializado correctamente');
}

/**
 * FUNCIÓN: Verificar recuperación automática de vidas
 * OBJETIVO: Restaurar vidas si pasó 1 hora desde el último acceso
 * LÓGICA: 4 vidas máximas, se recuperan después de 1 hora
 */
function verificarRecuperacionVidas() {
    const ahora = new Date().getTime();
    const ultimoAcceso = estadoJuego.ultimoAcceso ? new Date(estadoJuego.ultimoAcceso).getTime() : ahora;
    const unaHoraEnMs = 60 * 60 * 1000; // 1 hora en milisegundos
    
    // Si pasó más de 1 hora desde el último acceso, recuperar vidas
    if (ahora - ultimoAcceso >= unaHoraEnMs) {
        estadoJuego.vidas = 4;
        estadoJuego.ultimoAcceso = new Date().toISOString();
        guardarEstado();
        console.log('❤️ Vidas recuperadas automáticamente');
    }
}

/**
 * FUNCIÓN: Actualizar interfaz de usuario
 * OBJETIVO: Sincronizar la UI con el estado actual del juego
 * ELEMENTOS: Puntos, vidas, progreso, etc.
 */
function actualizarUI() {
    // Actualizar puntos en la interfaz
    const puntosElement = document.getElementById('puntos-totales');
    if (puntosElement) {
        puntosElement.textContent = estadoJuego.puntos;
        // Animación al cambiar puntos
        puntosElement.classList.add('pulse-glow');
        setTimeout(() => puntosElement.classList.remove('pulse-glow'), 1000);
    }
    
    // Actualizar vidas en la interfaz
    actualizarVidasUI();
    
    // Actualizar progreso de subtemas si están visibles
    if (document.getElementById('subtemas-grid')) {
        renderizarSubtemas();
    }
    
    console.log('🔄 UI actualizada - Puntos:', estadoJuego.puntos, 'Vidas:', estadoJuego.vidas);
}

/**
 * FUNCIÓN: Actualizar visualización de vidas
 * OBJETIVO: Mostrar vidas actuales con animaciones
 * ANIMACIONES: Efectos al perder/ganar vidas
 */
function actualizarVidasUI() {
    const vidas = [
        document.getElementById('vida1'),
        document.getElementById('vida2'), 
        document.getElementById('vida3'),
        document.getElementById('vida4')
    ];
    
    if (vidas.every(vida => vida !== null)) {
        vidas.forEach((vida, index) => {
            if (vida) {
                // Actualizar corazón según vidas restantes
                vida.textContent = index < estadoJuego.vidas ? '❤️' : '💔';
                
                // Resetear clases de animación
                vida.classList.remove('life-lost', 'pulse-glow');
            }
        });
    }
}

/**
 * FUNCIÓN: Cargar sección de subtemas
 * OBJETIVO: Cambiar de pantalla de bienvenida a subtemas
 * TRANSICIÓN: Animación suave entre pantallas
 */
function cargarSubtemas() {
    console.log('📚 Cargando sección de subtemas...');
    
    // Reproducir sonido de clic
    if (window.soundManager && estadoJuego.sonidoActivado) {
        window.soundManager.play('click');
    }
    
    const welcomeSection = document.querySelector('.welcome-section');
    const subtemasContainer = document.getElementById('subtemas-container');
    
    // Animación de salida de bienvenida
    if (welcomeSection) {
        welcomeSection.style.opacity = '0';
        welcomeSection.style.transform = 'translateY(-20px)';
        welcomeSection.style.transition = 'all 0.5s ease';
    }
    
    setTimeout(() => {
        // Ocultar bienvenida y mostrar subtemas
        if (welcomeSection) welcomeSection.style.display = 'none';
        if (subtemasContainer) {
            subtemasContainer.style.display = 'block';
            subtemasContainer.style.opacity = '0';
            subtemasContainer.style.transform = 'translateY(20px)';
            
            // Renderizar subtemas
            renderizarSubtemas();
            
            // Animación de entrada de subtemas
            setTimeout(() => {
                subtemasContainer.style.opacity = '1';
                subtemasContainer.style.transform = 'translateY(0)';
                subtemasContainer.style.transition = 'all 0.5s ease';
            }, 50);
        }
    }, 500);
    
    console.log('✅ Subtemas cargados correctamente');
}

/**
 * FUNCIÓN: Renderizar grid de subtemas
 * OBJETIVO: Mostrar todos los subtemas disponibles
 * INTERACTIVIDAD: Cards clickeables con hover effects
 */
function renderizarSubtemas() {
    const container = document.getElementById('subtemas-container');
    
    if (!container) {
        console.error('❌ Contenedor de subtemas no encontrado');
        return;
    }
    
    // Crear header de subtemas
    container.innerHTML = `
        <div class="subtemas-header">
            <h2>🎯 Elige un Subtema</h2>
            <p>Completa los ejercicios en orden para desbloquear los siguientes</p>
            <button class="btn-primary btn-wave" onclick="volverABienvenida()" style="margin-top: 1rem;">
                ↩️ Volver al Inicio
            </button>
        </div>
        <div class="subtemas-grid" id="subtemas-grid"></div>
    `;
    
    const grid = document.getElementById('subtemas-grid');
    
    // Renderizar cada subtema
    SUBTEMAS.forEach((subtema, index) => {
        const porcentaje = (subtema.ejercicios_completados / subtema.total_ejercicios) * 100;
        const puedeAcceder = subtema.desbloqueado && estadoJuego.vidas > 0;
        
        const card = document.createElement('div');
        card.className = `subtema-card ${!subtema.desbloqueado ? 'bloqueado' : ''} exercise-appear`;
        card.style.animationDelay = `${index * 0.1}s`;
        
        // Configurar evento click solo si está desbloqueado
        if (puedeAcceder) {
            card.onclick = () => seleccionarSubtema(subtema);
        }
        
        card.innerHTML = `
            <div class="subtema-header">
                <div class="subtema-icon" style="background: ${subtema.color_fondo}">
                    ${subtema.icono}
                </div>
                <div class="subtema-info">
                    <h3>${subtema.titulo}</h3>
                    <div class="numero">Subtema ${subtema.numero_orden}</div>
                    <small style="color: #888; margin-top: 0.5rem; display: block;">
                        ${subtema.descripcion}
                    </small>
                </div>
            </div>
            
            <div class="subtema-progress">
                <div class="progress-bar" style="width: ${porcentaje}%"></div>
            </div>
            
            <div class="subtema-stats">
                <span>${subtema.ejercicios_completados}/${subtema.total_ejercicios} ejercicios</span>
                <span>${subtema.desbloqueado ? '🔓' : '🔒'}</span>
            </div>
            
            ${!subtema.desbloqueado ? 
                '<div class="bloqueado-overlay">Completa el subtema anterior</div>' : 
                ''
            }
            
            ${!puedeAcceder && subtema.desbloqueado ? 
                '<div class="bloqueado-overlay" style="background: rgba(255,0,0,0.8);">❤️ Sin vidas disponibles</div>' : 
                ''
            }
        `;
        
        grid.appendChild(card);
    });
    
    console.log('📊 Grid de subtemas renderizado:', SUBTEMAS.length, 'subtemas');
}

/**
 * FUNCIÓN: Volver a pantalla de bienvenida
 * OBJETIVO: Regresar al inicio desde subtemas
 * ANIMACIÓN: Transición suave inversa
 */
function volverABienvenida() {
    console.log('🏠 Volviendo a pantalla de bienvenida...');
    
    // Reproducir sonido de clic
    if (window.soundManager && estadoJuego.sonidoActivado) {
        window.soundManager.play('click');
    }
    
    const welcomeSection = document.querySelector('.welcome-section');
    const subtemasContainer = document.getElementById('subtemas-container');
    
    // Animación de salida de subtemas
    if (subtemasContainer) {
        subtemasContainer.style.opacity = '0';
        subtemasContainer.style.transform = 'translateY(20px)';
    }
    
    setTimeout(() => {
        // Ocultar subtemas y mostrar bienvenida
        if (subtemasContainer) subtemasContainer.style.display = 'none';
        if (welcomeSection) {
            welcomeSection.style.display = 'block';
            welcomeSection.style.opacity = '0';
            welcomeSection.style.transform = 'translateY(-20px)';
            
            // Animación de entrada de bienvenida
            setTimeout(() => {
                welcomeSection.style.opacity = '1';
                welcomeSection.style.transform = 'translateY(0)';
                welcomeSection.style.transition = 'all 0.5s ease';
            }, 50);
        }
    }, 500);
}

/**
 * FUNCIÓN: Seleccionar un subtema
 * OBJETIVO: Iniciar el juego en un subtema específico
 * @param {Object} subtema - Subtema seleccionado
 * VALIDACIÓN: Verifica vidas y estado de desbloqueo
 */
function seleccionarSubtema(subtema) {
    // Validar que tenga vidas disponibles
    if (estadoJuego.vidas <= 0) {
        mostrarMensaje('❤️ No tienes vidas disponibles. Espera 1 hora o verifica tu email para recuperarlas.', 'error');
        return;
    }
    
    // Validar que el subtema esté desbloqueado
    if (!subtema.desbloqueado) {
        mostrarMensaje('🔒 Este subtema está bloqueado. Completa el anterior para desbloquearlo.', 'warning');
        return;
    }
    
    console.log('🎯 Subtema seleccionado:', subtema.titulo);
    
    // Reproducir sonido de selección
    if (window.soundManager && estadoJuego.sonidoActivado) {
        window.soundManager.play('click');
    }
    
    // Guardar subtema actual
    estadoJuego.subtemaActual = subtema;
    estadoJuego.ultimoAcceso = new Date().toISOString();
    guardarEstado();
    
    // Mostrar interfaz de ejemplos y ejercicios
    cargarInterfazEjercicios(subtema);
}

/**
 * FUNCIÓN: Cargar interfaz de ejercicios
 * OBJETIVO: Mostrar la pantalla de aprendizaje con ejemplos y ejercicios
 * @param {Object} subtema - Subtema actual
 * FLUJO: 2 ejemplos → 4 ejercicios → Resultados
 */
function cargarInterfazEjercicios(subtema) {
    console.log('🎮 Cargando interfaz de ejercicios para:', subtema.titulo);
    
    const mainContent = document.querySelector('.main-content');
    if (!mainContent) return;
    
    // Crear interfaz de ejercicios
    mainContent.innerHTML = `
        <div class="ejercicios-container screen-transition">
            <div class="ejercicios-header">
                <button class="btn-volver btn-wave" onclick="volverASubtemas()">
                    ← Volver a Subtemas
                </button>
                <h2>${subtema.icono} ${subtema.titulo}</h2>
                <div class="estado-juego">
                    <span class="vidas-mini">
                        ${'❤️'.repeat(estadoJuego.vidas)}${'💔'.repeat(4 - estadoJuego.vidas)}
                    </span>
                    <span class="puntos-mini">🏆 ${estadoJuego.puntos}</span>
                </div>
            </div>
            
            <div class="fase-contenido" id="faseContenido">
                <!-- Aquí se cargarán dinámicamente ejemplos y ejercicios -->
                <div class="cargando-ejercicios">
                    <div class="loader"></div>
                    <h3>🔄 Cargando contenido...</h3>
                    <p>Preparando ejemplos y ejercicios para ti</p>
                </div>
            </div>
            
            <div class="navegacion-ejercicios" id="navegacionEjercicios" style="display: none;">
                <button class="btn-secondary" id="btnAnterior" onclick="ejercicioAnterior()">
                    ← Anterior
                </button>
                <div class="progreso-ejercicios">
                    <span id="ejercicioActual">1</span> / <span id="totalEjercicios">6</span>
                </div>
                <button class="btn-primary" id="btnSiguiente" onclick="ejercicioSiguiente()">
                    Siguiente →
                </button>
            </div>
        </div>
    `;
    
    // Simular carga de contenido
    setTimeout(() => {
        cargarEjemplos(subtema);
    }, 1500);
}

/**
 * FUNCIÓN: Cargar ejemplos del subtema
 * OBJETIVO: Mostrar 2 ejemplos explicados paso a paso
 * @param {Object} subtema - Subtema actual
 */
function cargarEjemplos(subtema) {
    const faseContenido = document.getElementById('faseContenido');
    const navegacion = document.getElementById('navegacionEjercicios');
    
    // Datos de ejemplo (en producción vendrán de la base de datos)
    const ejemplos = [
        {
            titulo: "Ejemplo 1: Operaciones Básicas",
            problema: "Resuelve: 3x + 5 = 20",
            procedimiento: [
                "Paso 1: Restar 5 en ambos lados: 3x + 5 - 5 = 20 - 5",
                "Paso 2: Simplificar: 3x = 15", 
                "Paso 3: Dividir entre 3: x = 15 ÷ 3",
                "Paso 4: Resultado: x = 5"
            ],
            consejo: "💡 Recuerda: Lo que haces a un lado de la ecuación, debes hacerlo al otro lado también.",
            datoCurioso: "¿Sabías que el álgebra fue desarrollada por matemáticos árabes en el siglo IX?"
        },
        {
            titulo: "Ejemplo 2: Expresiones Algebraicas", 
            problema: "Simplifica: 2(x + 3) + 4x - 5",
            procedimiento: [
                "Paso 1: Distribuir: 2*x + 2*3 + 4x - 5",
                "Paso 2: Multiplicar: 2x + 6 + 4x - 5",
                "Paso 3: Combinar términos semejantes: (2x + 4x) + (6 - 5)",
                "Paso 4: Resultado: 6x + 1"
            ],
            consejo: "💡 Agrupa términos semejantes para simplificar más fácilmente.",
            datoCurioso: "El símbolo 'x' para incógnitas se popularizó gracias a René Descartes."
        }
    ];
    
    faseContenido.innerHTML = `
        <div class="fase-ejemplos">
            <h3>📚 Ejemplos Explicados</h3>
            <p>Estudia estos ejemplos antes de resolver los ejercicios</p>
            
            <div class="ejemplos-grid">
                ${ejemplos.map((ejemplo, index) => `
                    <div class="ejemplo-card exercise-appear" style="animation-delay: ${index * 0.2}s">
                        <h4>${ejemplo.titulo}</h4>
                        <div class="problema-ejemplo">
                            <strong>Problema:</strong> ${ejemplo.problema}
                        </div>
                        <div class="procedimiento">
                            <strong>Procedimiento paso a paso:</strong>
                            <ul>
                                ${ejemplo.procedimiento.map(paso => `<li>${paso}</li>`).join('')}
                            </ul>
                        </div>
                        <div class="consejo-ejemplo">
                            ${ejemplo.consejo}
                        </div>
                        <div class="dato-curioso">
                            🧠 <strong>Dato curioso:</strong> ${ejemplo.datoCurioso}
                        </div>
                    </div>
                `).join('')}
            </div>
            
            <div class="acciones-ejemplos">
                <button class="btn-primary btn-wave" onclick="cargarEjercicios(${subtema.id})">
                    🎯 Comenzar Ejercicios
                </button>
            </div>
        </div>
    `;
    
    // Mostrar navegación
    navegacion.style.display = 'flex';
    actualizarNavegacion(0, 2);
    
    console.log('📚 Ejemplos cargados:', ejemplos.length);
}

/**
 * FUNCIÓN: Cargar ejercicios del subtema  
 * OBJETIVO: Mostrar 4 ejercicios interactivos con temporizador
 * @param {number} subtemaId - ID del subtema actual
 */
function cargarEjercicios(subtemaId) {
    console.log('🎯 Cargando ejercicios para subtema:', subtemaId);
    
    // Reproducir sonido de inicio de ejercicios
    if (window.soundManager && estadoJuego.sonidoActivado) {
        window.soundManager.play('levelUp');
    }
    
    const faseContenido = document.getElementById('faseContenido');
    
    // Datos de ejemplo de ejercicios (en producción vendrán de la BD)
    const ejercicios = [
        {
            id: 1,
            problema: "Resuelve: 2x + 8 = 20",
            dificultad: "facil",
            tiempo_limite: 120, // 2 minutos
            respuesta_correcta: "6",
            puntos: 10,
            consejo: "Recuerda aislar la variable x"
        },
        {
            id: 2, 
            problema: "Simplifica: 3(x + 4) - 2x",
            dificultad: "facil",
            tiempo_limite: 120,
            respuesta_correcta: "x + 12", 
            puntos: 10,
            consejo: "Aplica la propiedad distributiva primero"
        },
        {
            id: 3,
            problema: "Resuelve: 5x - 3 = 2x + 9",
            dificultad: "intermedio", 
            tiempo_limite: 180, // 3 minutos
            respuesta_correcta: "4",
            puntos: 20,
            consejo: "Agrupa términos semejantes"
        },
        {
            id: 4,
            problema: "Encuentra x: (2x + 1)/3 = 5",
            dificultad: "dificil",
            tiempo_limite: 240, // 4 minutos
            respuesta_correcta: "7",
            puntos: 30,
            consejo: "Multiplica ambos lados por el denominador"
        }
    ];
    
    estadoJuego.ejerciciosActuales = ejercicios;
    estadoJuego.ejercicioActualIndex = 0;
    
    // Mostrar primer ejercicio
    mostrarEjercicioActual();
    
    console.log('🎯 Ejercicios cargados:', ejercicios.length);
}

/**
 * FUNCIÓN: Mostrar ejercicio actual
 * OBJETIVO: Renderizar el ejercicio actual con temporizador
 * TEMPORIZADOR: Diferente según dificultad
 */
function mostrarEjercicioActual() {
    if (!estadoJuego.ejerciciosActuales || estadoJuego.ejercicioActualIndex === undefined) {
        console.error('❌ No hay ejercicios cargados');
        return;
    }
    
    const ejercicio = estadoJuego.ejerciciosActuales[estadoJuego.ejercicioActualIndex];
    const faseContenido = document.getElementById('faseContenido');
    const navegacion = document.getElementById('navegacionEjercicios');
    
    // Iniciar temporizador
    iniciarTemporizador(ejercicio.tiempo_limite);
    
    faseContenido.innerHTML = `
        <div class="fase-ejercicio exercise-appear">
            <div class="ejercicio-header">
                <h3>🎯 Ejercicio ${estadoJuego.ejercicioActualIndex + 1} de ${estadoJuego.ejerciciosActuales.length}</h3>
                <div class="dificultad ${ejercicio.dificultad}">
                    Dificultad: ${ejercicio.dificultad.toUpperCase()}
                </div>
            </div>
            
            <div class="temporizador-container">
                <div class="timer-container">
                    <div class="timer-bar safe" id="timerBar"></div>
                </div>
                <div class="tiempo-restante" id="tiempoRestante">
                    ${Math.floor(ejercicio.tiempo_limite / 60)}:${(ejercicio.tiempo_limite % 60).toString().padStart(2, '0')}
                </div>
            </div>
            
            <div class="problema-container">
                <h4>Problema:</h4>
                <div class="problema-texto">
                    ${ejercicio.problema}
                </div>
            </div>
            
            <div class="respuesta-container">
                <label for="respuestaUsuario">Tu respuesta:</label>
                <input type="text" id="respuestaUsuario" placeholder="Escribe tu respuesta aquí...">
                <small>💡 Consejo: ${ejercicio.consejo}</small>
            </div>
            
            <div class="acciones-ejercicio">
                <button class="btn-primary btn-wave" onclick="verificarRespuesta()">
                    ✅ Verificar Respuesta
                </button>
            </div>
        </div>
    `;
    
    // Actualizar navegación
    actualizarNavegacion(
        estadoJuego.ejercicioActualIndex, 
        estadoJuego.ejerciciosActuales.length
    );
    
    // Enfocar el input de respuesta
    setTimeout(() => {
        const inputRespuesta = document.getElementById('respuestaUsuario');
        if (inputRespuesta) inputRespuesta.focus();
    }, 500);
}

/**
 * FUNCIÓN: Iniciar temporizador del ejercicio
 * OBJETIVO: Controlar el tiempo límite para resolver el ejercicio
 * @param {number} tiempoLimite - Tiempo en segundos
 * ANIMACIÓN: Barra que se reduce y cambia de color
 */
function iniciarTemporizador(tiempoLimite) {
    if (estadoJuego.temporizador) {
        clearInterval(estadoJuego.temporizador);
    }
    
    let tiempoRestante = tiempoLimite;
    const timerBar = document.getElementById('timerBar');
    const tiempoElement = document.getElementById('tiempoRestante');
    
    estadoJuego.temporizador = setInterval(() => {
        tiempoRestante--;
        
        // Actualizar visualización del tiempo
        if (tiempoElement) {
            const minutos = Math.floor(tiempoRestante / 60);
            const segundos = tiempoRestante % 60;
            tiempoElement.textContent = `${minutos}:${segundos.toString().padStart(2, '0')}`;
        }
        
        // Actualizar barra de progreso
        if (timerBar) {
            const porcentaje = (tiempoRestante / tiempoLimite) * 100;
            timerBar.style.width = `${porcentaje}%`;
            
            // Cambiar color según el tiempo restante
            if (porcentaje <= 25) {
                timerBar.className = 'timer-bar danger';
            } else if (porcentaje <= 50) {
                timerBar.className = 'timer-bar warning';
            } else {
                timerBar.className = 'timer-bar safe';
            }
        }
        
        // Tiempo agotado
        if (tiempoRestante <= 0) {
            clearInterval(estadoJuego.temporizador);
            tiempoAgotado();
        }
    }, 1000);
}

/**
 * FUNCIÓN: Tiempo agotado
 * OBJETIVO: Manejar cuando se acaba el tiempo del ejercicio
 * CONSECUENCIA: Pierde vida y muestra solución
 */
function tiempoAgotado() {
    console.log('⏰ Tiempo agotado');
    
    // Reproducir sonido de error
    if (window.soundManager && estadoJuego.sonidoActivado) {
        window.soundManager.play('error');
    }
    
    const ejercicio = estadoJuego.ejerciciosActuales[estadoJuego.ejercicioActualIndex];
    
    // Mostrar solución
    mostrarSolucion(
        ejercicio.respuesta_correcta,
        "⏰ ¡Tiempo agotado! Se te ha restado una vida.",
        false
    );
    
    // Perder vida
    perderVida();
}

/**
 * FUNCIÓN: Verificar respuesta del usuario
 * OBJETIVO: Comparar respuesta del usuario con la correcta
 * VALIDACIÓN: Tolerancia para números y texto exacto
 */
function verificarRespuesta() {
    const inputRespuesta = document.getElementById('respuestaUsuario');
    if (!inputRespuesta) return;
    
    const respuestaUsuario = inputRespuesta.value.trim();
    const ejercicio = estadoJuego.ejerciciosActuales[estadoJuego.ejercicioActualIndex];
    
    if (!respuestaUsuario) {
        mostrarMensaje('📝 Escribe tu respuesta antes de verificar', 'warning');
        return;
    }
    
    // Detener temporizador
    if (estadoJuego.temporizador) {
        clearInterval(estadoJuego.temporizador);
    }
    
    // Validar respuesta (simple por ahora)
    const esCorrecta = validarRespuesta(respuestaUsuario, ejercicio.respuesta_correcta);
    
    if (esCorrecta) {
        // Respuesta correcta
        ejercicioCorrecto(ejercicio);
    } else {
        // Respuesta incorrecta
        ejercicioIncorrecto(ejercicio);
    }
}

/**
 * FUNCIÓN: Validar respuesta del usuario
 * OBJETIVO: Comparar con tolerancia para números
 * @param {string} respuestaUsuario - Respuesta del usuario
 * @param {string} respuestaCorrecta - Respuesta correcta
 * @returns {boolean} - Si la respuesta es válida
 */
function validarRespuesta(respuestaUsuario, respuestaCorrecta) {
    // Para números, permitir tolerancia
    if (!isNaN(respuestaUsuario) && !isNaN(respuestaCorrecta)) {
        const numUsuario = parseFloat(respuestaUsuario);
        const numCorrecto = parseFloat(respuestaCorrecta);
        return Math.abs(numUsuario - numCorrecto) < 0.001; // Tolerancia pequeña
    }
    
    // Para texto, comparación exacta (case insensitive)
    return respuestaUsuario.toLowerCase() === respuestaCorrecta.toLowerCase();
}

/**
 * FUNCIÓN: Manejar ejercicio correcto
 * OBJETIVO: Recompensar al usuario por respuesta correcta
 * @param {Object} ejercicio - Ejercicio actual
 * PREMIOS: Puntos, animaciones, efectos
 */
function ejercicioCorrecto(ejercicio) {
    console.log('✅ Respuesta correcta');
    
    // Reproducir sonido de éxito
    if (window.soundManager && estadoJuego.sonidoActivado) {
        window.soundManager.play('success');
    }
    
    // Sumar puntos
    estadoJuego.puntos += ejercicio.puntos;
    estadoJuego.rachaActual++;
    estadoJuego.ejerciciosCompletados++;
    
    // Actualizar mejor racha si es necesario
    if (estadoJuego.rachaActual > estadoJuego.mejorRacha) {
        estadoJuego.mejorRacha = estadoJuego.rachaActual;
    }
    
    // Efectos visuales
    crearConfetti(3);
    crearExplosionPremio(400, 300);
    
    // Mostrar solución con mensaje de éxito
    mostrarSolucion(
        ejercicio.respuesta_correcta,
        `🎉 ¡Correcto! Ganaste ${ejercicio.puntos} puntos`,
        true
    );
    
    // Verificar logros
    verificarLogros();
    
    guardarEstado();
    actualizarUI();
}

/**
 * FUNCIÓN: Manejar ejercicio incorrecto  
 * OBJETIVO: Manejar respuesta incorrecta del usuario
 * @param {Object} ejercicio - Ejercicio actual
 * CONSECUENCIA: Pierde vida, reinicia racha
 */
function ejercicioIncorrecto(ejercicio) {
    console.log('❌ Respuesta incorrecta');
    
    // Reproducir sonido de error
    if (window.soundManager && estadoJuego.sonidoActivado) {
        window.soundManager.play('error');
    }
    
    // Reiniciar racha
    estadoJuego.rachaActual = 0;
    
    // Mostrar solución
    mostrarSolucion(
        ejercicio.respuesta_correcta,
        "❌ Respuesta incorrecta. Se te ha restado una vida.",
        false
    );
    
    // Perder vida
    perderVida();
    
    guardarEstado();
    actualizar 
}  