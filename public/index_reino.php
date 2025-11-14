<?php
// 1. Cargar configuración y base de datos
require_once __DIR__ . '/../app/database.php';

// 2. Verificar que el usuario haya iniciado sesión
if (!isset($_SESSION['user_id'])) {
    // Si no ha iniciado sesión, enviarlo a login
    header('Location: login.html');
    exit;
}
$usuario_id = $_SESSION['user_id'];

// 3. Obtener la dificultad de la URL (del modal)
$dificultad = limpiar_input($_GET['dificultad'] ?? 'facil');
$titulo_dificultad = 'Modo ' . ucfirst($dificultad);

// 4. Obtener el progreso real del usuario desde la BD
$progresoDAO = new ProgresoDAO();
$progreso_reinos = $progresoDAO->obtenerProgreso($usuario_id);

// 5. Crear un mapa simple para buscar el progreso por ID de subtema
// Y obtener los datos de los 8 subtemas
$subtemaDAO = new SubtemaDAO();
$todos_subtemas = $subtemaDAO->obtenerTodos();
$mapa_progreso = [];

foreach ($todos_subtemas as $subtema) {
    // Asegurarse de que todos los campos existan
    $mapa_progreso[$subtema['id']] = [
        'titulo' => $subtema['titulo'],
        'descripcion' => $subtema['descripcion'] ?? '¡Un nuevo desafío te espera!',
        'numero_orden' => $subtema['numero_orden'],
        'icono' => $subtema['icono'],
        'color_fondo' => $subtema['color_fondo'],
        'desbloqueado' => 0, // Por defecto bloqueado
        'ejercicios_completados' => 0,
        'total_ejercicios' => 4 // Asumir 4 por defecto
    ];
}

// Actualizar el mapa con el progreso real del usuario de la BD
if (!empty($progreso_reinos)) {
    foreach ($progreso_reinos as $progreso) {
        if (isset($mapa_progreso[$progreso['subtema_id']])) {
            $mapa_progreso[$progreso['subtema_id']]['desbloqueado'] = $progreso['desbloqueado'];
            $mapa_progreso[$progreso['subtema_id']]['ejercicios_completados'] = $progreso['ejercicios_completados'];
            // Asegurarse de que total_ejercicios tenga un valor
            $mapa_progreso[$progreso['subtema_id']]['total_ejercicios'] = $progreso['total_ejercicios'] ?? 4;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selección de Reinos - Algebra Game</title>
    <!-- 
      ¡OJO! Tu HTML antiguo decía 'style_reino.css'. 
      Lo he cambiado a 'style_reinos.css' (plural) 
      para que coincida con los archivos que te di.
      Asegúrate de que el archivo se llame 'style_reinos.css' 
      en la carpeta 'public/assets/css/'
    -->
    <link rel="stylesheet" href="assets/css/style_reino.css">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=Roboto:wght@300;400;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="reinos-container">
        <header class="reinos-header">
            <!-- Título dinámico basado en la dificultad -->
            <h1 id="titulo-dificultad"><?php echo htmlspecialchars($titulo_dificultad); ?></h1>
            <p>Completa los reinos en orden para desbloquearlos. ¡Tu viaje comienza!</p>
            <a href="index.php" class="btn-volver">↩️ Volver al Inicio</a>
        </header>

        <div class="reinos-grid">

            <?php foreach ($mapa_progreso as $reino_id => $reino): ?>
                <?php
                    // 6. Determinar si el reino está bloqueado
                    $esta_bloqueado = !$reino['desbloqueado'];
                    $clase_locked = $esta_bloqueado ? 'locked' : '';
                    
                    // 7. Crear el enlace (solo si no está bloqueado)
                    $enlace_juego = $esta_bloqueado 
                        ? '#' // No va a ningún lado si está bloqueado
                        : "juego.php?reino_id={$reino_id}&dificultad={$dificultad}";
                ?>

                <!-- 8. Crear la tarjeta del Reino (¡AHORA ES UN ENLACE!) -->
                <a href="<?php echo $enlace_juego; ?>" class="reino-card-link <?php echo $clase_locked; ?>">
                    <div class="reino-card <?php echo $clase_locked; ?>" data-reino-id="<?php echo $reino_id; ?>">
                        
                        <div class="reino-icon" style="background: <?php echo htmlspecialchars($reino['color_fondo']); ?>;">
                            <?php echo htmlspecialchars($reino['icono']); ?>
                        </div>
                        
                        <div class="reino-info">
                            <h3>Reino <?php echo $reino['numero_orden']; ?>: <?php echo htmlspecialchars($reino['titulo']); ?></h3>
                            <p><?php echo htmlspecialchars($reino['descripcion']); ?></p>
                        </div>
                        
                        <div class="reino-status">
                            <?php if ($esta_bloqueado): ?>
                                🔒 Bloqueado
                            <?php else: ?>
                                🔓 Desbloqueado
                            <?php endif; ?>
                        </div>
                    </div>
                </a>

            <?php endforeach; ?>

        </div>
    </div>

    <!-- Script para cambiar el título (como tenías en tu archivo) -->
    <script>
        window.addEventListener('load', () => {
            const params = new URLSearchParams(window.location.search);
            const dificultad = params.get('dificultad');
            const titulo = document.getElementById('titulo-dificultad');
            
            if (dificultad === 'facil') {
                titulo.innerText = 'Modo Fácil 🌱';
                titulo.style.color = '#8aff8a';
            } else if (dificultad === 'medio') {
                titulo.innerText = 'Modo Medio 🔥';
                titulo.style.color = '#ffc837';
            } else if (dificultad === 'dificil') { // Corregido: 'dificil'
                titulo.innerText = 'Modo Difícil 🧠';
                titulo.style.color = '#ff8a8a';
            }
        });
    </script>
</body>
</html>