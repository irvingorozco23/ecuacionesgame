<?php
// require 'database.php'; // <- QUITA ESTA LÍNEA

// VERIFICAR QUE SEA JUGADOR
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: login.html");
    exit();
}

// Obtener datos del usuario
$user_id = $_SESSION['user_id'];
$user_nombre = $_SESSION['user_nombre'];

// Consultas para estadísticas
$total_ejercicios = 32;
$ejercicios_completados = 0;
$puntaje_total = 0;
$nivel_actual = 1;

// CREAR CONEXIÓN DIRECTAMENTE (AGREGA ESTO)
$servername = "127.0.0.1";
$username = "root";
$password = "";
$database = "algebra_game";

$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_error) {
    // Si hay error, usar valores por defecto
    error_log("Error conexión BD: " . $conn->connect_error);
} else {
    try {
        $result = $conn->query("SELECT COUNT(*) as total FROM ejercicios");
        if ($result) {
            $total_ejercicios = $result->fetch_assoc()['total'];
        }
        
        $result = $conn->query("SELECT COUNT(DISTINCT ejercicio_id) as completados FROM intentos WHERE usuario_id = $user_id AND es_correcta = 1");
        if ($result) {
            $ejercicios_completados = $result->fetch_assoc()['completados'];
        }
        
        $result = $conn->query("SELECT puntaje_total FROM progreso_usuario WHERE usuario_id = $user_id");
        if ($result && $result->num_rows > 0) {
            $puntaje_total = $result->fetch_assoc()['puntaje_total'];
        }
        
        $result = $conn->query("SELECT nivel_actual FROM progreso_usuario WHERE usuario_id = $user_id");
        if ($result && $result->num_rows > 0) {
            $nivel_actual = $result->fetch_assoc()['nivel_actual'];
        }
        
        $conn->close(); // Cerrar conexión
    } catch (Exception $e) {
        error_log("Error obteniendo estadísticas: " . $e->getMessage());
    }
}

$porcentaje_completado = $total_ejercicios > 0 ? ($ejercicios_completados / $total_ejercicios) * 100 : 0;
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Aventura - Algebra Game</title>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=Roboto:wght@300;400;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Roboto', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            min-height: 100vh;
        }

        .user-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px;
            background: rgba(0, 0, 0, 0.3);
            backdrop-filter: blur(10px);
        }

        .user-welcome h1 {
            font-family: 'Orbitron', sans-serif;
            font-size: 1.8rem;
            color: #ffeb3b;
        }

        .btn-logout {
            background: linear-gradient(45deg, #ff416c, #ff4b2b);
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 25px;
            text-decoration: none;
            font-weight: bold;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .btn-logout:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(255, 65, 108, 0.4);
        }

        .container {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            min-height: 80vh;
        }

        .content {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            padding: 40px;
            border-radius: 25px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.3);
            text-align: center;
            max-width: 800px;
            width: 100%;
        }

        .user-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 20px;
            margin: 30px 0;
        }

        .stat-card {
            background: rgba(255, 255, 255, 0.15);
            padding: 25px 15px;
            border-radius: 15px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            background: rgba(255, 255, 255, 0.25);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        }

        .stat-icon {
            font-size: 2.5rem;
            margin-bottom: 15px;
        }

        .stat-number {
            font-family: 'Orbitron', sans-serif;
            font-size: 2.2rem;
            font-weight: 700;
            color: #ffeb3b;
            text-shadow: 0 0 10px rgba(255, 235, 59, 0.5);
            margin-bottom: 5px;
        }

        .stat-label {
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            opacity: 0.9;
        }

        .progress-section {
            margin: 30px 0;
            padding: 20px;
            background: rgba(0, 0, 0, 0.2);
            border-radius: 15px;
        }

        .progress-title {
            font-family: 'Orbitron', sans-serif;
            font-size: 1.2rem;
            color: #00c6ff;
            margin-bottom: 15px;
        }

        .progress-bar {
            width: 100%;
            height: 25px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 12px;
            overflow: hidden;
            margin: 15px 0;
            border: 2px solid rgba(255, 255, 255, 0.3);
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #00c6ff, #0072ff);
            border-radius: 10px;
            transition: width 1s ease;
            position: relative;
        }

        .progress-fill::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
            animation: shine 2s infinite;
        }

        @keyframes shine {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(100%); }
        }

        .progress-text {
            font-family: 'Orbitron', sans-serif;
            font-size: 1rem;
            color: #00c6ff;
            margin-top: 10px;
        }

        .start-btn {
            position: relative;
            background: linear-gradient(45deg, #ff0080, #ff8c00);
            border: none;
            padding: 18px 50px;
            border-radius: 50px;
            font-family: 'Orbitron', sans-serif;
            font-size: 1.3rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: white;
            cursor: pointer;
            margin: 30px 0;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .start-btn:hover {
            transform: scale(1.1);
            box-shadow: 0 0 50px rgba(255, 140, 0, 0.7);
        }

        .character {
            margin-top: 40px;
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-15px); }
        }

        .char-icon {
            font-size: 4rem;
            margin-bottom: 15px;
            filter: drop-shadow(0 5px 15px rgba(0,0,0,0.3));
        }

        .char-speech {
            font-family: 'Orbitron', sans-serif;
            font-size: 1.1rem;
            color: #ffeb3b;
            background: rgba(0, 0, 0, 0.4);
            padding: 15px 25px;
            border-radius: 25px;
            display: inline-block;
            border: 2px solid rgba(255, 235, 59, 0.3);
            max-width: 400px;
        }

        @media (max-width: 768px) {
            .user-stats {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .content {
                padding: 25px;
                margin: 15px;
            }
            
            .user-welcome h1 {
                font-size: 1.4rem;
            }
            
            .start-btn {
                padding: 15px 30px;
                font-size: 1.1rem;
            }
        }
    </style>
</head>
<body>
    <div class="user-header">
        <div class="user-welcome">
            <h1>¡Bienvenido, <?php echo $user_nombre; ?>! 🎮</h1>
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
                    ¡Hola <?php echo $user_nombre; ?>! ¿Listo para resolver algunos desafíos matemáticos? 🧠
                </div>
            </div>
        </div>
    </div>
</body>
</html>