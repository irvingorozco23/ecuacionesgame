// Efectos de sonido
const hoverSound = document.getElementById('hoverSound');
const clickSound = document.getElementById('clickSound');

// Botón de inicio
const startButton = document.getElementById('startButton');

// Efectos de interacción
startButton.addEventListener('mouseenter', () => {
    hoverSound.currentTime = 0;
    hoverSound.play().catch(e => console.log('Audio no pudo reproducirse: ', e));
    
    // Efecto de partículas al hover
    createParticles();
});

startButton.addEventListener('click', () => {
    clickSound.currentTime = 0;
    clickSound.play().catch(e => console.log('Audio no pudo reproducirse: ', e));
    
    // Efecto visual al hacer clic
    startButton.style.transform = 'scale(0.95)';
    startButton.style.background = 'linear-gradient(45deg, #ff0080, #ff0000)';
    
    setTimeout(() => {
        startButton.style.transform = 'scale(1.1)';
        startButton.style.background = 'linear-gradient(45deg, #ff0080, #ff8c00)';
        
        // Redirigir al juego principal (aquí pondrías tu URL)
        setTimeout(() => {
            alert('¡La aventura comienza! 🚀\n(En una app real, aquí cargaría el primer nivel)');
            // window.location.href = 'game.html';
        }, 500);
    }, 150);
});

// Crear partículas animadas
function createParticles() {
    const container = document.querySelector('.container');
    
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
        
        document.head.appendChild(style);
        container.appendChild(particle);
        
        // Remover la partícula después de la animación
        setTimeout(() => {
            particle.remove();
            style.remove();
        }, 1500);
    }
}

// Efecto de escritura para los números (opcional)
function animateNumbers() {
    const numbers = document.querySelectorAll('.stat-number');
    
    numbers.forEach((numberElement, index) => {
        const targetNumber = parseInt(numberElement.textContent);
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
    "Las matemáticas son mágicas 🎩"
];

const charSpeech = document.querySelector('.char-speech');

setInterval(() => {
    const randomMessage = messages[Math.floor(Math.random() * messages.length)];
    charSpeech.style.opacity = '0';
    
    setTimeout(() => {
        charSpeech.textContent = randomMessage;
        charSpeech.style.opacity = '1';
    }, 500);
}, 5000);