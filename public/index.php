<?php require_once __DIR__ . '/../app/config.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Algebra Game | ¡Aventura Matemática!</title>
    
    <!-- LÍNEA 7: Se llama al CSS externo -->
    <link rel="stylesheet" href="assets/css/style_index.css">
    
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=Roboto:wght@300;400;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="container">
        <!-- Partículas de fondo animadas -->
        <div class="particles"></div>
        
        <!-- Contenido principal -->
        <div class="content">
            <div class="logo">
                <h1 class="title-glitch">ALGEBRA GAME</h1>
                <div class="subtitle">AVENTURA MATEMÁTICA</div>
            </div>

            <div class="game-stats">
                <div class="stat-card">
                    <div class="stat-icon">⚔️</div>
                    <div class="stat-number" id="levels">8</div>
                    <div class="stat-label">REINOS</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">🎯</div>
                    <div class="stat-number" id="challenges">32</div>
                    <div class="stat-label">RETOS</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">🔮</div>
                    <div class="stat-number" id="powers">16</div>
                    <div class="stat-label">PODERES</div>
                </div>
            </div>

            <div class="fun-meter">
                <div class="meter-label">NIVEL DIVERSIÓN</div>
                <div class="meter-bar">
                    <div class="meter-fill" id="funLevel"></div>
                </div>
                <div class="meter-text">¡MÁXIMO!</div>
            </div>

            <?php if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true): ?>
                <div class="auth-buttons">
                    <button class="login-btn" onclick="location.href='login.html'">
                        🎮 INICIAR SESIÓN
                    </button>
                    <button class="register-btn" onclick="location.href='register.html'">
                        📝 CREAR CUENTA
                    </button>
                </div>
            <?php endif; ?>

            <!-- BOTÓN CORREGIDO: Se ha quitado el onclick="" -->
            <button class="start-btn" id="startButton">
                <span class="btn-text">¡INICIAR AVENTURA!</span>
                <div class="btn-glow"></div>
            </button>

            <div class="character">
                <div class="char-icon">🧙‍♂️</div>
                <div class="char-speech">¡Tu mente es tu mejor arma!</div>
            </div>
        </div>

        <!-- Efectos de sonido (ocultos) -->
        <audio id="hoverSound" preload="auto">
            <source src="https://assets.mixkit.co/sfx/preview/mixkit-select-click-1109.mp3" type="audio/mpeg">
        </audio>
        <audio id="clickSound" preload="auto">
            <source src="https://assets.mixkit.co/sfx/preview/mixkit-arcade-game-jump-coin-216.mp3" type="audio/mpeg">
        </audio>
    </div>

    <!-- MODAL DE DIFICULTAD (Versión única, sin duplicados) -->
    <div id="modalDificultad" class="modal-overlay" style="display: none;">
        <div class="modal-content">
            <span class="modal-close" id="modalClose">&times;</span>
            <h2>Elige el Nivel de Dificultad</h2>
            <p>¿Qué tan valiente te sientes hoy?</p>
            <div class="modal-buttons">
                <button class="btn-dificultad facil" data-dificultad="facil">🌱 Fácil</button>
                <button class="btn-dificultad medio" data-dificultad="medio">🔥 Medio</button>
                <button class="btn-dificultad dificil" data-dificultad="difícil">🧠 Difícil</button>
            </div>
        </div>
    </div>
    
    <!-- ARCHIVO JAVASCRIPT (¡ESTO FALTABA!) -->
    <script src="assets/js/script.js"></script>
    
</body>
</html>