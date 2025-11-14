/**
 * ============================================
 * SOUNDS.JS - Sistema de Sonidos Opcionales
 * "El mundo del saber, es muy maravilloso"
 * ============================================
 */

class SoundManager {
    constructor() {
        // Estado de sonidos (activado/desactivado)
        this.soundsEnabled = false;
        
        // Cargar preferencias del usuario
        this.loadPreferences();
        
        // Precargar sonidos
        this.preloadSounds();
    }
    
    /**
     * Carga las preferencias de sonido del localStorage
     */
    loadPreferences() {
        const saved = localStorage.getItem('algebraGameSounds');
        this.soundsEnabled = saved ? JSON.parse(saved) : false;
    }
    
    /**
     * Guarda las preferencias de sonido
     */
    savePreferences() {
        localStorage.setItem('algebraGameSounds', JSON.stringify(this.soundsEnabled));
    }
    
    /**
     * Precarga los sonidos para mejor performance
     */
    preloadSounds() {
        // Los sonidos se crearán cuando se necesiten
        console.log('Sistema de sonidos inicializado. Estado:', this.soundsEnabled ? 'Activado' : 'Desactivado');
    }
    
    /**
     * Activa o desactiva los sonidos
     * @param {boolean} enabled - true para activar, false para desactivar
     */
    toggleSounds(enabled) {
        this.soundsEnabled = enabled;
        this.savePreferences();
        
        if (enabled) {
            this.play('toggleOn');
        }
    }
    
    /**
     * Reproduce un sonido específico
     * @param {string} type - Tipo de sonido
     * @param {number} volume - Volumen (0-1)
     */
    play(type, volume = 0.3) {
        // Si los sonidos están desactivados, no hacer nada
        if (!this.soundsEnabled) return;
        
        try {
            let soundUrl;
            
            // Seleccionar sonido según el tipo
            switch (type) {
                case 'success':
                    soundUrl = this.generateSuccessSound();
                    break;
                case 'error':
                    soundUrl = this.generateErrorSound();
                    break;
                case 'click':
                    soundUrl = this.generateClickSound();
                    break;
                case 'complete':
                    soundUrl = this.generateCompleteSound();
                    break;
                case 'lifeLost':
                    soundUrl = this.generateLifeLostSound();
                    break;
                case 'levelUp':
                    soundUrl = this.generateLevelUpSound();
                    break;
                case 'toggleOn':
                    soundUrl = this.generateToggleOnSound();
                    break;
                case 'toggleOff':
                    soundUrl = this.generateToggleOffSound();
                    break;
                default:
                    console.warn('Tipo de sonido no reconocido:', type);
                    return;
            }
            
            // Crear y reproducir audio
            const audio = new Audio(soundUrl);
            audio.volume = volume;
            audio.play().catch(e => {
                // Silenciar errores de reproducción (usuario no ha interactuado)
                console.log('Audio no pudo reproducirse (requiere interacción del usuario):', e);
            });
            
        } catch (error) {
            console.error('Error reproduciendo sonido:', error);
        }
    }
    
    /**
     * Genera sonido de éxito (respuesta correcta)
     */
    generateSuccessSound() {
        // Crear contexto de audio
        const audioContext = new (window.AudioContext || window.webkitAudioContext)();
        const oscillator = audioContext.createOscillator();
        const gainNode = audioContext.createGain();
        
        // Configurar oscilador
        oscillator.type = 'sine';
        oscillator.frequency.setValueAtTime(523.25, audioContext.currentTime); // Do5
        oscillator.frequency.setValueAtTime(659.25, audioContext.currentTime + 0.1); // Mi5
        oscillator.frequency.setValueAtTime(783.99, audioContext.currentTime + 0.2); // Sol5
        
        // Configurar volumen
        gainNode.gain.setValueAtTime(0, audioContext.currentTime);
        gainNode.gain.linearRampToValueAtTime(0.3, audioContext.currentTime + 0.05);
        gainNode.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 0.3);
        
        // Conectar nodos
        oscillator.connect(gainNode);
        gainNode.connect(audioContext.destination);
        
        // Reproducir
        oscillator.start();
        oscillator.stop(audioContext.currentTime + 0.3);
        
        return audioContext;
    }
    
    /**
     * Genera sonido de error (respuesta incorrecta)
     */
    generateErrorSound() {
        const audioContext = new (window.AudioContext || window.webkitAudioContext)();
        const oscillator = audioContext.createOscillator();
        const gainNode = audioContext.createGain();
        
        oscillator.type = 'sawtooth';
        oscillator.frequency.setValueAtTime(220, audioContext.currentTime);
        oscillator.frequency.setValueAtTime(196, audioContext.currentTime + 0.2);
        
        gainNode.gain.setValueAtTime(0, audioContext.currentTime);
        gainNode.gain.linearRampToValueAtTime(0.2, audioContext.currentTime + 0.1);
        gainNode.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 0.4);
        
        oscillator.connect(gainNode);
        gainNode.connect(audioContext.destination);
        
        oscillator.start();
        oscillator.stop(audioContext.currentTime + 0.4);
        
        return audioContext;
    }
    
    /**
     * Genera sonido de clic
     */
    generateClickSound() {
        const audioContext = new (window.AudioContext || window.webkitAudioContext)();
        const oscillator = audioContext.createOscillator();
        const gainNode = audioContext.createGain();
        
        oscillator.type = 'sine';
        oscillator.frequency.setValueAtTime(800, audioContext.currentTime);
        
        gainNode.gain.setValueAtTime(0, audioContext.currentTime);
        gainNode.gain.linearRampToValueAtTime(0.1, audioContext.currentTime + 0.01);
        gainNode.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 0.1);
        
        oscillator.connect(gainNode);
        gainNode.connect(audioContext.destination);
        
        oscillator.start();
        oscillator.stop(audioContext.currentTime + 0.1);
        
        return audioContext;
    }
    
    /**
     * Genera sonido de completado
     */
    generateCompleteSound() {
        const audioContext = new (window.AudioContext || window.webkitAudioContext)();
        const oscillator = audioContext.createOscillator();
        const gainNode = audioContext.createGain();
        
        // Melodía simple de éxito
        const notes = [523.25, 659.25, 783.99, 1046.50]; // Do, Mi, Sol, Do
        const times = [0, 0.1, 0.2, 0.3];
        
        oscillator.type = 'triangle';
        
        notes.forEach((freq, index) => {
            oscillator.frequency.setValueAtTime(freq, audioContext.currentTime + times[index]);
        });
        
        gainNode.gain.setValueAtTime(0, audioContext.currentTime);
        gainNode.gain.linearRampToValueAtTime(0.2, audioContext.currentTime + 0.05);
        gainNode.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 0.5);
        
        oscillator.connect(gainNode);
        gainNode.connect(audioContext.destination);
        
        oscillator.start();
        oscillator.stop(audioContext.currentTime + 0.5);
        
        return audioContext;
    }
    
    /**
     * Genera sonido de pérdida de vida
     */
    generateLifeLostSound() {
        const audioContext = new (window.AudioContext || window.webkitAudioContext)();
        const oscillator = audioContext.createOscillator();
        const gainNode = audioContext.createGain();
        
        oscillator.type = 'square';
        oscillator.frequency.setValueAtTime(196, audioContext.currentTime);
        oscillator.frequency.setValueAtTime(174.61, audioContext.currentTime + 0.3);
        
        gainNode.gain.setValueAtTime(0, audioContext.currentTime);
        gainNode.gain.linearRampToValueAtTime(0.15, audioContext.currentTime + 0.1);
        gainNode.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 0.5);
        
        oscillator.connect(gainNode);
        gainNode.connect(audioContext.destination);
        
        oscillator.start();
        oscillator.stop(audioContext.currentTime + 0.5);
        
        return audioContext;
    }
    
    /**
     * Genera sonido de subida de nivel
     */
    generateLevelUpSound() {
        const audioContext = new (window.AudioContext || window.webkitAudioContext)();
        const oscillator = audioContext.createOscillator();
        const gainNode = audioContext.createGain();
        
        const notes = [523.25, 659.25, 783.99, 1046.50, 1318.51]; // Escala ascendente
        const times = [0, 0.08, 0.16, 0.24, 0.32];
        
        oscillator.type = 'sine';
        
        notes.forEach((freq, index) => {
            oscillator.frequency.setValueAtTime(freq, audioContext.currentTime + times[index]);
        });
        
        gainNode.gain.setValueAtTime(0, audioContext.currentTime);
        gainNode.gain.linearRampToValueAtTime(0.25, audioContext.currentTime + 0.1);
        gainNode.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 0.6);
        
        oscillator.connect(gainNode);
        gainNode.connect(audioContext.destination);
        
        oscillator.start();
        oscillator.stop(audioContext.currentTime + 0.6);
        
        return audioContext;
    }
    
    /**
     * Genera sonido de activación
     */
    generateToggleOnSound() {
        const audioContext = new (window.AudioContext || window.webkitAudioContext)();
        const oscillator = audioContext.createOscillator();
        const gainNode = audioContext.createGain();
        
        oscillator.type = 'sine';
        oscillator.frequency.setValueAtTime(1046.50, audioContext.currentTime); // Do alto
        
        gainNode.gain.setValueAtTime(0, audioContext.currentTime);
        gainNode.gain.linearRampToValueAtTime(0.1, audioContext.currentTime + 0.05);
        gainNode.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 0.2);
        
        oscillator.connect(gainNode);
        gainNode.connect(audioContext.destination);
        
        oscillator.start();
        oscillator.stop(audioContext.currentTime + 0.2);
        
        return audioContext;
    }
    
    /**
     * Genera sonido de desactivación
     */
    generateToggleOffSound() {
        const audioContext = new (window.AudioContext || window.webkitAudioContext)();
        const oscillator = audioContext.createOscillator();
        const gainNode = audioContext.createGain();
        
        oscillator.type = 'sine';
        oscillator.frequency.setValueAtTime(523.25, audioContext.currentTime); // Do bajo
        
        gainNode.gain.setValueAtTime(0, audioContext.currentTime);
        gainNode.gain.linearRampToValueAtTime(0.1, audioContext.currentTime + 0.05);
        gainNode.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 0.2);
        
        oscillator.connect(gainNode);
        gainNode.connect(audioContext.destination);
        
        oscillator.start();
        oscillator.stop(audioContext.currentTime + 0.2);
        
        return audioContext;
    }
}

// Crear instancia global
window.soundManager = new SoundManager();