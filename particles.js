/**
 * ============================================
 * PARTICLES.JS - Sistema de Partículas Decorativas
 * "El mundo del saber, es muy maravilloso"
 * ============================================
 */

class ParticleSystem {
    constructor(containerId, particleCount = 50) {
        // Contenedor donde se crearán las partículas
        this.container = document.getElementById(containerId);
        this.particleCount = particleCount;
        this.particles = [];
        
        // Inicializar el sistema
        this.init();
    }
    
    /**
     * Inicializa el sistema de partículas
     */
    init() {
        // Crear contenedor de partículas si no existe
        if (!this.container) {
            console.error('Contenedor no encontrado:', this.containerId);
            return;
        }
        
        // Crear elemento para las partículas
        this.particlesContainer = document.createElement('div');
        this.particlesContainer.className = 'particles-container';
        this.particlesContainer.style.cssText = `
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            overflow: hidden;
            z-index: 1;
        `;
        
        this.container.style.position = 'relative';
        this.container.appendChild(this.particlesContainer);
        
        // Generar partículas
        this.generateParticles();
    }
    
    /**
     * Genera las partículas decorativas
     */
    generateParticles() {
        for (let i = 0; i < this.particleCount; i++) {
            this.createParticle(i);
        }
    }
    
    /**
     * Crea una partícula individual
     * @param {number} index - Índice de la partícula
     */
    createParticle(index) {
        const particle = document.createElement('div');
        particle.className = 'floating-particle';
        
        // Posición aleatoria
        const left = Math.random() * 100;
        const top = Math.random() * 100;
        
        // Tamaño aleatorio entre 2px y 6px
        const size = 2 + Math.random() * 4;
        
        // Opacidad aleatoria
        const opacity = 0.2 + Math.random() * 0.3;
        
        // Color aleatorio (tonos pastel)
        const colors = [
            'rgba(102, 126, 234, OPACITY)',    // Azul
            'rgba(118, 75, 162, OPACITY)',     // Púrpura
            'rgba(240, 147, 251, OPACITY)',    // Rosa
            'rgba(79, 172, 254, OPACITY)',     // Celeste
            'rgba(67, 233, 123, OPACITY)',     // Verde
            'rgba(250, 112, 154, OPACITY)'     // Coral
        ];
        
        const randomColor = colors[Math.floor(Math.random() * colors.length)]
            .replace('OPACITY', opacity);
        
        // Aplicar estilos
        particle.style.cssText = `
            position: absolute;
            left: ${left}%;
            top: ${top}%;
            width: ${size}px;
            height: ${size}px;
            background: ${randomColor};
            border-radius: 50%;
            animation: float ${6 + Math.random() * 6}s ease-in-out infinite;
            animation-delay: ${Math.random() * 5}s;
        `;
        
        // Agregar al contenedor
        this.particlesContainer.appendChild(particle);
        this.particles.push(particle);
    }
    
    /**
     * Destruye el sistema de partículas
     */
    destroy() {
        if (this.particlesContainer && this.particlesContainer.parentNode) {
            this.particlesContainer.parentNode.removeChild(this.particlesContainer);
        }
        this.particles = [];
    }
    
    /**
     * Pausa todas las animaciones
     */
    pause() {
        this.particles.forEach(particle => {
            particle.style.animationPlayState = 'paused';
        });
    }
    
    /**
     * Reanuda todas las animaciones
     */
    resume() {
        this.particles.forEach(particle => {
            particle.style.animationPlayState = 'running';
        });
    }
}

/**
 * Función global para crear confetti
 * @param {number} duration - Duración en segundos
 */
function crearConfetti(duration = 3) {
    // Crear contenedor de confetti
    const confettiContainer = document.createElement('div');
    confettiContainer.className = 'confetti-container';
    
    // Crear partículas de confetti
    for (let i = 0; i < 50; i++) {
        const confetti = document.createElement('div');
        confetti.className = 'confetti';
        
        // Posición horizontal aleatoria
        const left = Math.random() * 100;
        
        // Color aleatorio
        const colors = ['#ff0000', '#00ff00', '#0000ff', '#ffff00', '#ff00ff', '#00ffff', '#ffa500', '#800080'];
        const color = colors[Math.floor(Math.random() * colors.length)];
        
        // Tamaño y forma aleatorios
        const size = 8 + Math.random() * 8;
        const isCircle = Math.random() > 0.5;
        
        confetti.style.cssText = `
            left: ${left}%;
            background: ${color};
            width: ${size}px;
            height: ${isCircle ? size : size / 3}px;
            border-radius: ${isCircle ? '50%' : '2px'};
            animation-delay: ${Math.random() * 2}s;
        `;
        
        confettiContainer.appendChild(confetti);
    }
    
    // Agregar al body
    document.body.appendChild(confettiContainer);
    
    // Remover después de la duración especificada
    setTimeout(() => {
        if (confettiContainer.parentNode) {
            confettiContainer.parentNode.removeChild(confettiContainer);
        }
    }, duration * 1000);
}

/**
 * Función global para crear explosión de premios
 * @param {number} x - Posición X
 * @param {number} y - Posición Y
 */
function crearExplosionPremio(x, y) {
    const explosion = document.createElement('div');
    explosion.className = 'prize-explosion';
    explosion.style.left = x + 'px';
    explosion.style.top = y + 'px';
    
    document.body.appendChild(explosion);
    
    // Remover después de la animación
    setTimeout(() => {
        if (explosion.parentNode) {
            explosion.parentNode.removeChild(explosion);
        }
    }, 800);
}

// Exportar para uso global
window.ParticleSystem = ParticleSystem;
window.crearConfetti = crearConfetti;
window.crearExplosionPremio = crearExplosionPremio;