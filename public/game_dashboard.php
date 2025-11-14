<?php
session_start();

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

// CREAR CONEXIÓN DIRECTAMENTE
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

// Al final de toda la lógica, carga el archivo de la Vista
// Ruta corregida: Sube un nivel a la raíz, baja a 'app/Views/'
require_once __DIR__ . '/../app/Views/game_dashboard_view.php';
?>