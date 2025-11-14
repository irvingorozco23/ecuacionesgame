// --- INICIO DE VERIFICACIÓN ---
console.log("¡Archivo script.js cargado correctamente!");
// --- FIN DE VERIFICACIÓN ---

// Efectos de sonido
const hoverSound = document.getElementById('hoverSound');
const clickSound = document.getElementById('clickSound');

// Botón de inicio
const startButton = document.getElementById('startButton');

// === ¡AQUÍ ESTÁ LA CLAVE! ===
// Referencias al modal
const modal = document.getElementById('modalDificultad');
const modalClose = document.getElementById('modalClose');

// Efectos de interacción
if (startButton) {
    console.log("Botón 'startButton' encontrado."); // Verificación
    startButton.addEventListener('mouseenter', () => {
        if (hoverSound) {
            hoverSound.currentTime = 0;
            hoverSound.play().catch(e => console.log('Audio no pudo reproducirse: ', e));
        }
        createParticles();
    });

    // === ¡ESTA ES LA LÓGICA QUE ABRE EL MODAL! ===
    startButton.addEventListener('click', () => {
        console.log("¡Clic en 'startButton' detectado!"); // Verificación
        if (clickSound) {
            clickSound.currentTime = 0;
            clickSound.play().catch(e => console.log('Audio no pudo reproducirse: ', e));
        }
        
        // Muestra el modal
        if (modal) {
            console.log("Mostrando modal..."); // Verificación
            modal.style.display = 'flex';
            // Forzar reinicio de animación
            const content = modal.querySelector('.modal-content');
            if (content) {
                content.style.animation = 'none';
                void content.offsetWidth; // truco para forzar repintado
                content.style.animation = 'slideUp 0.4s 0.1s ease-out forwards';
            }
        } else {
            console.error('¡Error! No se encontró el modal #modalDificultad.');
        }
    });
} else {
    console.error("¡Error! No se encontró el botón #startButton.");
}

// === Event listener para cerrar el modal (con la X) ===
if (modalClose && modal) {
    modalClose.addEventListener('click', () => {
        modal.style.display = 'none';
    });
}

// === Event listener para cerrar el modal (clic afuera) ===
if (modal) {
    modal.addEventListener('click', (e) => {
        if (e.target === modal) {
            modal.style.display = 'none';
        }
    });
}

// === ¡LA LÓGICA DE TUS BOTONES DE DIFICULTAD! ===
const botonesDificultad = document.querySelectorAll('.btn-dificultad');
console.log(`Encontrados ${botonesDificultad.length} botones de dificultad.`); // Verificación

botonesDificultad.forEach(boton => {
    boton.addEventListener('click', () => {
        const dificultad = boton.getAttribute('data-dificultad');
        console.log(`Clic en dificultad: ${dificultad}`); // Verificación
        
        // 1. Sonido de clic
        if (clickSound) {
            clickSound.currentTime = 0;
            clickSound.play().catch(e => console.log('Audio no pudo reproducirse: ', e));
        }

        // 2. Redirigir a la página de reinos (¡CAMBIO A .PHP!)
        if (dificultad) {
            window.location.href = 'index_reino.php?dificultad=' + dificultad;
        }
    });
});

// ============================================
// CÓDIGO ANTERIOR (CONSERVADO Y MEJORADO)
// ============================================

// Crear partículas animadas
function createParticles() {
    const container = document.querySelector('.container');
    if (!container) return;
    
    for (let i = 0; i < 10; i++) {
        const particle = document.createElement('div');
        particle.style.cssText = `
            position: absolute;
            width: 8px;
            height: 8px;
            background: #ffeb3b;
            border-radius: 50%;
            pointer-events: none;
            z-index: 1;
            left: ${Math.random() * 100}%;
            top: ${Math.random() * 100}%;
            animation: particleFloat 1.5s ease-out forwards;
        `;
        
        const style = document.createElement('style');
        style.textContent = `
            @keyframes particleFloat {
                0% {
                    opacity: 1;
                    transform: translate(0, 0) scale(1);
                }
                100% {
                    opacity: 0;
                    transform: translate(${Math.random() * 100 - 50}px, ${Math.random() * 100 - 50}px) scale(0);
                }
            }
        `;
        
        if (document.head) {
            document.head.appendChild(style);
        }
        container.appendChild(particle);
        
        // Remover la partícula después de la animación
        setTimeout(() => {
            if (particle && particle.parentNode) {
                particle.remove();
            }
            if (style && style.parentNode) {
                style.remove();
            }
        }, 1500);
    }
}

// Efecto de escritura para los números (opcional)
function animateNumbers() {
    const numbers = document.querySelectorAll('.stat-number');
    if (!numbers.length) return;
    
    numbers.forEach((numberElement) => {
        if (!numberElement) return;
        const targetNumber = parseInt(numberElement.textContent);
        if (isNaN(targetNumber)) return; // Evitar errores
        
        let currentNumber = 0;
        const duration = 2000;
        const increment = targetNumber / (duration / 16);
        
        const timer = setInterval(() => {
            currentNumber += increment;
            if (currentNumber >= targetNumber) {
                currentNumber = targetNumber;
                clearInterval(timer);
            }
            numberElement.textContent = Math.floor(currentNumber);
        }, 16);
    });
}

// Iniciar animación de números cuando la página carga
window.addEventListener('load', () => {
    setTimeout(animateNumbers, 1000);
});

// Efecto de parallax simple
document.addEventListener('mousemove', (e) => {
    const particles = document.querySelector('.particles');
    if (!particles) return;
    
    const x = (e.clientX / window.innerWidth) * 10;
    const y = (e.clientY / window.innerHeight) * 10;
    
    particles.style.transform = `translate(${x}px, ${y}px) rotate(${x}deg)`;
});

// Cambiar mensaje del personaje aleatoriamente
const messages = [
    "¡Tu mente es tu mejor arma!",
    "¡Domina el álgebra, domina el mundo!",
    "Cada ecuación es una aventura",
    "¡Enciende tus neuronas!",
    "Las matemáticas son mágicas 🎩",
    "¡A por todas, campeón! 💪",
    "El álgebra es tu superpoder 🦸‍♂️",
    "¡Resuelve y conquista! 🏆"
];

const charSpeech = document.querySelector('.char-speech');

if (charSpeech) {
    setInterval(() => {
        const randomMessage = messages[Math.floor(Math.random() * messages.length)];
        charSpeech.style.opacity = '0';
        
        setTimeout(() => {
            charSpeech.textContent = randomMessage;
            charSpeech.style.opacity = '1';
        }, 500);
    }, 5000);
}

// ============================================
// NUEVAS MEJORAS ADICIONALES
// ============================================

// Efectos en botones de login/register
const authButtons = document.querySelectorAll('.login-btn, .register-btn');

authButtons.forEach(button => {
    button.addEventListener('mouseenter', () => {
        if (hoverSound) {
            hoverSound.currentTime = 0;
            hoverSound.play().catch(e => console.log('Audio no pudo reproducirse: ', e));
        }
    });
    
    button.addEventListener('click', () => {
        if (clickSound) {
            clickSound.currentTime = 0;
            clickSound.play().catch(e => console.log('Audio no pudo reproducirse: ', e));
        }
    });
});

// Prevenir errores si los elementos no existen
window.addEventListener('DOMContentLoaded', () => {
    console.log('Algebra Game - JavaScript cargado correctamente');
    
    // Verificar que todos los elementos necesarios existan
    if (!hoverSound) console.warn('Elemento hoverSound no encontrado');
    if (!clickSound) console.warn('Elemento clickSound no encontrado');
    if (!startButton) console.warn('Elemento startButton no encontrado');
    if (!modal) console.warn('Elemento modalDificultad no encontrado');
    if (!modalClose) console.warn('Elemento modalClose no encontrado');
    
    // Inicializar tooltips para botones de dificultad
    const tooltips = {
        'facil': '💚 Perfecto para empezar - 2 minutos por ejercicio',
        'medio': '💛 Desafío moderado - 4 minutos por ejercicio', 
        'dificil': '❤️ Modo experto - 6 minutos por ejercicio'
    };
    
    botonesDificultad.forEach(boton => {
        if (boton) {
            const dificultad = boton.getAttribute('data-dificultad');
            if (dificultad && tooltips[dificultad]) {
                boton.title = tooltips[dificultad];
            } else {
                boton.title = 'Seleccionar dificultad';
            }
        }
    });
});

// Manejo de errores global
window.addEventListener('error', (e) => {
    console.error('Error en Algebra Game:', e.error);
});

// Efecto de carga suave para transiciones
function smoothNavigate(url) {
    if (!url) return;
    
    document.body.style.opacity = '0.7';
    document.body.style.transition = 'opacity 0.3s ease';
    
    setTimeout(() => {
        window.location.href = url;
    }, 300);
}

// Exportar funciones para uso global (si es necesario)
window.AlgebraGame = {
    createParticles,
    animateNumbers,
    smoothNavigate
};

// ============================================
// VERIFICACIONES DE SEGURIDAD ADICIONALES
// ============================================

// Prevenir múltiples inicializaciones
let initialized = false;

if (!initialized) {
    initialized = true;
    console.log('Algebra Game inicializado correctamente');
}

// Verificar que estamos en el entorno correcto
if (typeof window === 'undefined') {
    console.error('Este script debe ejecutarse en un navegador');
}

// Polyfill para requestAnimationFrame para mejor rendimiento
const requestAnimationFrame = window.requestAnimationFrame || 
                            window.mozRequestAnimationFrame || 
                            window.webkitRequestAnimationFrame || 
                            window.msRequestAnimationFrame || 
                            function(callback) { setTimeout(callback, 1000/60); };

window.requestAnimationFrame = requestAnimationFrame;