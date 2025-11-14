<?php
// 1. Cargar configuración y base de datos
require_once __DIR__ . '/../app/database.php';

// 2. Verificar que el usuario haya iniciado sesión
if (!isset($_SESSION['user_id'])) {
    header('Location: login.html');
    exit;
}
$usuario_id = $_SESSION['user_id'];

// 3. Obtener datos de la URL (del modal y de la pág. de reinos)
$reino_id = (int)($_GET['reino_id'] ?? 0);
$dificultad = limpiar_input($_GET['dificultad'] ?? 'facil');

// 4. Cargar la información del Reino (Subtema)
$subtemaDAO = new SubtemaDAO();
$reino = $subtemaDAO->obtenerPorId($reino_id);

if (!$reino || $reino_id === 0) {
    // Si el reino no existe, volver
    header('Location: index_reino.php?error=reino_invalido');
    exit;
}

// 5. Aplicar las REGLAS DEL JUEGO que definiste
$reglas_juego = [];
switch ($dificultad) {
    case 'facil':
        $reglas_juego = [
            'total_preguntas' => 20,
            'correctas_para_desbloquear' => 10
        ];
        break;
    case 'medio':
        $reglas_juego = [
            'total_preguntas' => 30,
            'correctas_para_desbloquear' => 20
        ];
        break;
    case 'dificil':
        $reglas_juego = [
            'total_preguntas' => 50,
            'correctas_para_desbloquear' => 40
        ];
        break;
    default:
        $reglas_juego = [
            'total_preguntas' => 20,
            'correctas_para_desbloquear' => 10
        ];
}
$reglas_juego['dificultad'] = $dificultad;
$reglas_juego['reino_id'] = $reino_id;
$reglas_juego['usuario_id'] = $usuario_id;


// 6. Cargar TODAS las preguntas para este reino
$ejercicioDAO = new EjercicioDAO();
$todos_ejercicios_reino = $ejercicioDAO->obtenerPorSubtema($reino_id);

// 7. Preparar datos para JavaScript
// (El JS se encargará de filtrar por dificultad y limitar el número)
$json_ejercicios = json_encode($todos_ejercicios_reino);
$json_reglas = json_encode($reglas_juego);

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jugando: <?php echo htmlspecialchars($reino['titulo']); ?></title>
    <link rel="stylesheet" href="assets/css/style_juegos.css">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=Roboto:wght@300;400;700&display=swap" rel="stylesheet">
</head>
<body>
    <div id="game-container">
        <!-- Pantalla de Carga (Opcional) -->
        <div id="loading-screen" class="game-overlay active">
            <div class="loader"></div>
            <p>Cargando preguntas...</p>
        </div>

        <!-- Pantalla de Resultados (Oculta) -->
        <div id="results-screen" class="game-overlay">
            <div class="results-content">
                <h2 id="results-title">¡Reino Completado!</h2>
                <p id="results-message">Tu puntuación:</p>
                <div id="results-score" class="score-circle">10/20</div>
                <div id="results-unlock" class="unlock-message">
                    🔓 ¡Has desbloqueado el siguiente reino!
                </div>
                <a href="index_reino.php?dificultad=<?php echo $dificultad; ?>" class="btn-juego">Volver a los Reinos</a>
            </div>
        </div>

        <!-- Encabezado del Juego -->
        <header id="game-header">
            <a href="index_reino.php?dificultad=<?php echo $dificultad; ?>" class="btn-salir">↩️ Salir</a>
            <div id="reino-title"><?php echo htmlspecialchars($reino['titulo']); ?></div>
            <div id="stats-bar">
                <span id="stat-lives">❤️ 4</span>
                <span id="stat-score">🏆 0</span>
                <span id="stat-streak">🔥 0</span>
            </div>
        </header>

        <!-- Barra de Progreso -->
        <div id="progress-bar-container">
            <div id="progress-bar-inner" style="width: 0%;"></div>
            <div id="progress-text">Pregunta 1 / <?php echo $reglas_juego['total_preguntas']; ?></div>
        </div>

        <!-- Área de la Pregunta -->
        <main id="question-area">
            <div id="question-text">
                Cargando...
            </div>
        </main>

        <!-- Área de Respuesta -->
        <footer id="answer-area">
            <input type="text" id="answer-input" placeholder="Escribe tu respuesta aquí...">
            <button id="btn-check-answer" class="btn-juego">Verificar</button>
            <button id="btn-next-question" class="btn-juego" style="display: none;">Siguiente</button>
        </footer>
    </div>

    <!-- 8. Insertar los datos de PHP en JavaScript -->
    <script>
        const GAME_DATA = {
            ejercicios: <?php echo $json_ejercicios; ?>,
            reglas: <?php echo $json_reglas; ?>
        };
    </script>
    
    <!-- 9. Cargar el "cerebro" del juego -->
    <script src="assets/js/juego.js"></script>
</body>
</html>