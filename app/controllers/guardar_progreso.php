<?php
// Cargar base de datos y configuración
require_once __DIR__ . '/../database.php';

// Solo aceptar POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(false, 'Método no permitido');
}

// Obtener datos del 'fetch' de juego.js
$data = json_decode(file_get_contents('php://input'), true);

try {
    // Validar datos
    if (!isset($data['usuario_id']) || !isset($data['reino_id']) || !isset($data['desbloqueado'])) {
        json_response(false, 'Faltan datos');
    }

    // Seguridad: Asegurarse que el usuario de los datos es el de la sesión
    if ($data['usuario_id'] != $_SESSION['user_id']) {
        json_response(false, 'Error de autenticación');
    }

    $usuario_id = (int)$data['usuario_id'];
    $reino_id = (int)$data['reino_id'];
    $desbloqueado = (bool)$data['desbloqueado'];
    $puntos_ganados = (int)($data['puntos'] ?? 0);
    $correctas = (int)($data['correctas'] ?? 0);
    $total = (int)($data['total'] ?? 0);

    // 1. Registrar todos los intentos (¡necesitaríamos una tabla para esto!)
    // Por ahora, solo actualizaremos el progreso.

    // 2. Actualizar puntos totales del usuario
    $userDAO = new UsuarioDAO();
    // (Necesitaríamos una función 'sumarPuntos' en UsuarioDAO, 
    // pero por ahora actualizamos 'progreso_usuario')
    $db->query("UPDATE usuarios SET puntos_totales = puntos_totales + $puntos_ganados WHERE id = $usuario_id");


    // 3. Actualizar el progreso del reino (subtema)
    $stmt = $db->prepare("
        UPDATE progreso_usuario 
        SET 
            ejercicios_completados = ?, 
            puntaje_total = puntaje_total + ?
        WHERE usuario_id = ? AND subtema_id = ?
    ");
    // Usamos $correctas como el número de ejercicios completados en esta sesión
    $stmt->bind_param("iiis", $correctas, $puntos_ganados, $usuario_id, $reino_id);
    $stmt->execute();
    $stmt->close();


    // 4. Si el jugador desbloqueó, marcar el reino como completado
    if ($desbloqueado) {
        $progresoDAO = new ProgresoDAO();
        // Esta función (que ya existe) marca el reino actual como completado
        // Y TAMBIÉN DESBLOQUEA EL SIGUIENTE REINO
        $progresoDAO->marcarSubtemaCompletado($usuario_id, $reino_id);
    }

    json_response(true, 'Progreso guardado');

} catch (Exception $e) {
    error_log("Error al guardar progreso: " . $e->getMessage());
    json_response(false, 'Error del servidor: ' . $e->getMessage());
}
?>