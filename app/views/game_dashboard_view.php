<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Aventura - Algebra Game</title>
    
    <!-- LÍNEA 8: Se llama al CSS externo -->
    <link rel="stylesheet" href="public/assets/css/style_game.css">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=Roboto:wght@300;400;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="user-header">
        <div class="user-welcome">
            <h1>¡Bienvenido, <?php echo htmlspecialchars($user_nombre); ?>! 🎮</h1>
        </div>
        <a href="logout.php" class="btn-logout">Cerrar Sesión</a>
    </div>

    <div class="container">
        <div class="content">
            <div class="user-stats">
                <div class="stat-card">
                    <div class="stat-icon">📊</div>
                    <div class="stat-number"><?php echo $nivel_actual; ?></div>
                    <div class="stat-label">NIVEL ACTUAL</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">⭐</div>
                    <div class="stat-number"><?php echo $puntaje_total; ?></div>
                    <div class="stat-label">PUNTOS</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">✅</div>
                    <div class="stat-number"><?php echo $ejercicios_completados . '/' . $total_ejercicios; ?></div>
                    <div class="stat-label">COMPLETADOS</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">🏆</div>
                    <div class="stat-number">5</div>
                    <div class="stat-label">LOGROS</div>
                </div>
            </div>

            <div class="progress-section">
                <div class="progress-title">PROGRESO GENERAL</div>
                <div class="progress-bar">
                    <div class="progress-fill" style="width: <?php echo $porcentaje_completado; ?>%"></div>
                </div>
                <div class="progress-text">
                    <?php echo number_format($porcentaje_completado, 1); ?>% COMPLETADO
                </div>
            </div>

            <button class="start-btn" onclick="location.href='game.html'">
                <span class="btn-text">¡CONTINUAR AVENTURA!</span>
            </button>

            <div class="character">
                <div class="char-icon">🧙‍♂️</div>
                <div class="char-speech">
                    ¡Hola <?php echo htmlspecialchars($user_nombre); ?>! ¿Listo para resolver algunos desafíos matemáticos? 🧠
                </div>
            </div>
        </div>
    </div>
</body>
</html>