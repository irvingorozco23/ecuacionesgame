<?php
/**
 * ============================================
 * ALGEBRA GAME - Configuración
 * "El mundo del saber, es muy maravilloso"
 * ============================================
 */

session_start();
date_default_timezone_set('America/Mexico_City');

// ============================================
// ⚠️ SECCIÓN PARA EDITAR - IMPORTANTE ⚠️
// CAMBIA SOLO ESTAS LÍNEAS:
// ============================================

// 1. EMAIL DE GMAIL (Obtener después)
define('SMTP_USERNAME', 'tu-email@gmail.com');        // ← AQUÍ pon tu email
define('SMTP_PASSWORD', 'xxxx-xxxx-xxxx-xxxx');       // ← AQUÍ pon tu contraseña de app

// 2. RECAPTCHA v3 (Obtener después)
define('RECAPTCHA_SITE_KEY', '6LeIxAcTAAAAAJcZVRqyHh71UMIEGNQ_MXjiZKhI');      // ← Clave de prueba
define('RECAPTCHA_SECRET_KEY', '6LeIxAcTAAAAAGG-vFI1TnRWxMZNFuojJ4WifJWe');    // ← Clave de prueba

// ============================================
// 🚫 NO EDITAR NADA DE AQUÍ PARA ABAJO
// ============================================

// Configuración de Base de Datos
define('DB_HOST', 'localhost:3310');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'algebra_game');
define('DB_CHARSET', 'utf8mb4');

// Configuración de Email
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_FROM_EMAIL', 'noreply@algebragame.com');
define('SMTP_FROM_NAME', 'Algebra Game');

// Configuración de Seguridad
define('SALT_KEY', 'AlgebraGame_2024_' . bin2hex(random_bytes(16)));
define('SESSION_LIFETIME', 86400);
define('MAX_LOGIN_ATTEMPTS', 5);
define('LOCKOUT_TIME', 900);
define('PASSWORD_MIN_LENGTH', 8);
define('RECAPTCHA_MIN_SCORE', 0.5);

// Configuración de la Aplicación
define('APP_NAME', 'Algebra Game');
define('APP_SLOGAN', 'El mundo del saber, es muy maravilloso');
define('APP_VERSION', '2.0.0');
define('APP_URL', 'http://localhost/algebra-mat');

// Configuración de Vidas
define('VIDAS_INICIALES', 4);
define('VIDAS_MAXIMAS', 4);
define('TIEMPO_BLOQUEO', 3600);
define('RECUPERAR_VIDAS_AUTOMATICO', true);

// Configuración de Tiempos (en segundos)
$TIEMPOS_CONFIG = [
    'facil' => 120,
    'intermedio' => 240,
    'dificil' => 360,
    'muy_dificil' => 480
];

// Configuración de Puntos
$PUNTOS_CONFIG = [
    'facil' => 10,
    'intermedio' => 20,
    'dificil' => 30,
    'muy_dificil' => 50,
    'bonus_velocidad' => 10,
    'bonus_sin_errores' => 25,
    'bonus_subtema_completo' => 50
];

// Configuración de Colores por Dificultad
$COLORES_DIFICULTAD = [
    'facil' => '#51cf66',
    'intermedio' => '#ffd43b',
    'dificil' => '#ff6b6b',
    'muy_dificil' => '#ae3ec9'
];

// ============================================
// FUNCIONES AUXILIARES
// ============================================

function get_tiempo_limite($dificultad) {
    global $TIEMPOS_CONFIG;
    return $TIEMPOS_CONFIG[$dificultad] ?? 240;
}

function calcular_puntos($dificultad, $tiempo_usado, $tiempo_limite) {
    global $PUNTOS_CONFIG;
    $puntos_base = $PUNTOS_CONFIG[$dificultad] ?? 10;
    if ($tiempo_usado < ($tiempo_limite / 2)) {
        $puntos_base += $PUNTOS_CONFIG['bonus_velocidad'];
    }
    return $puntos_base;
}

function usuario_bloqueado($conn, $usuario_id) {
    $stmt = $conn->prepare("
        SELECT bloqueado_hasta 
        FROM usuarios 
        WHERE id = ? AND bloqueado_hasta IS NOT NULL AND bloqueado_hasta > NOW()
    ");
    $stmt->bind_param("i", $usuario_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $bloqueado = $result->fetch_assoc();
    $stmt->close();
    
    if ($bloqueado) {
        return [
            'bloqueado' => true,
            'hasta' => $bloqueado['bloqueado_hasta']
        ];
    }
    return ['bloqueado' => false];
}

function verificar_vidas($conn, $usuario_id) {
    $stmt = $conn->prepare("SELECT vidas_actuales, vidas_maximas FROM usuarios WHERE id = ?");
    $stmt->bind_param("i", $usuario_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $vidas = $result->fetch_assoc();
    $stmt->close();
    return $vidas;
}

function validar_respuesta($respuesta_usuario, $respuesta_correcta, $tolerancia = 0.01) {
    $respuesta_usuario = trim($respuesta_usuario);
    $respuesta_correcta = trim($respuesta_correcta);
    
    if (strcasecmp($respuesta_usuario, $respuesta_correcta) === 0) {
        return true;
    }
    
    if (is_numeric($respuesta_usuario) && is_numeric($respuesta_correcta)) {
        $diff = abs(floatval($respuesta_usuario) - floatval($respuesta_correcta));
        return $diff <= $tolerancia;
    }
    
    return false;
}

function generar_codigo_verificacion() {
    return str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
}

function validar_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function limpiar_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

function generar_token_sesion() {
    return bin2hex(random_bytes(32));
}

function hash_password($password) {
    return password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
}

function verificar_password($password, $hash) {
    return password_verify($password, $hash);
}

function json_response($success, $message, $data = []) {
    header('Content-Type: application/json');
    echo json_encode([
        'success' => $success,
        'message' => $message,
        'data' => $data,
        'timestamp' => date('Y-m-d H:i:s')
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

function validar_fortaleza_password($password) {
    $errores = [];
    if (strlen($password) < PASSWORD_MIN_LENGTH) {
        $errores[] = "Debe tener al menos " . PASSWORD_MIN_LENGTH . " caracteres";
    }
    if (!preg_match('/[A-Z]/', $password)) {
        $errores[] = "Debe contener al menos una mayúscula";
    }
    if (!preg_match('/[a-z]/', $password)) {
        $errores[] = "Debe contener al menos una minúscula";
    }
    if (!preg_match('/[0-9]/', $password)) {
        $errores[] = "Debe contener al menos un número";
    }
    return ['valida' => empty($errores), 'errores' => $errores];
}

function registrar_intento_login($conn, $email, $exitoso) {
    $ip = $_SERVER['REMOTE_ADDR'];
    $stmt = $conn->prepare("INSERT INTO intentos_login (email, ip_address, exitoso) VALUES (?, ?, ?)");
    $stmt->bind_param("ssi", $email, $ip, $exitoso);
    $stmt->execute();
    $stmt->close();
}

function ip_bloqueada($conn, $email) {
    $ip = $_SERVER['REMOTE_ADDR'];
    $tiempo_limite = date('Y-m-d H:i:s', time() - LOCKOUT_TIME);
    $stmt = $conn->prepare("
        SELECT COUNT(*) as intentos 
        FROM intentos_login 
        WHERE email = ? AND ip_address = ? AND exitoso = 0 AND fecha_intento > ?
    ");
    $stmt->bind_param("sss", $email, $ip, $tiempo_limite);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $stmt->close();
    return $row['intentos'] >= MAX_LOGIN_ATTEMPTS;
}

function verificar_recaptcha($token) {
    $url = 'https://www.google.com/recaptcha/api/siteverify';
    $data = [
        'secret' => RECAPTCHA_SECRET_KEY,
        'response' => $token,
        'remoteip' => $_SERVER['REMOTE_ADDR']
    ];
    
    $options = [
        'http' => [
            'header' => "Content-type: application/x-www-form-urlencoded\r\n",
            'method' => 'POST',
            'content' => http_build_query($data)
        ]
    ];
    
    $context = stream_context_create($options);
    $result = @file_get_contents($url, false, $context);
    
    if ($result === false) {
        return true;
    }
    
    $response = json_decode($result, true);
    return $response['success'] && $response['score'] >= RECAPTCHA_MIN_SCORE;
}

function formatear_tiempo_bloqueo($bloqueado_hasta) {
    $ahora = time();
    $hasta = strtotime($bloqueado_hasta);
    $diferencia = $hasta - $ahora;
    
    if ($diferencia <= 0) {
        return "Ya puedes jugar";
    }
    
    $minutos = floor($diferencia / 60);
    $segundos = $diferencia % 60;
    return sprintf("%d:%02d", $minutos, $segundos);
}

function get_color_dificultad($dificultad) {
    global $COLORES_DIFICULTAD;
    return $COLORES_DIFICULTAD[$dificultad] ?? '#667eea';
}

function calcular_nivel($puntos) {
    return floor($puntos / 100) + 1;
}

function progreso_nivel($puntos) {
    $progreso = $puntos % 100;
    $porcentaje = ($progreso / 100) * 100;
    return [
        'puntos_actuales' => $progreso,
        'puntos_necesarios' => 100,
        'porcentaje' => $porcentaje
    ];
}

// Auto-crear directorios
// (Se ajusta la ruta para que funcione desde /app/)
$base_dir = dirname(__DIR__); // Apunta a /ALGEBRA-MAT/
$dirs = ['logs', 'uploads', 'cache', 'assets'];
foreach ($dirs as $dir) {
    // Si el directorio está fuera de 'app' (como logs, uploads, cache)
    if (in_array($dir, ['logs', 'uploads', 'cache'])) {
        if (!is_dir($base_dir . '/' . $dir)) {
            @mkdir($base_dir . '/' . $dir, 0755, true);
        }
    } 
    // Si el directorio está dentro de 'public' (como assets)
    else if ($dir === 'assets') {
         if (!is_dir($base_dir . '/public/' . $dir)) {
            @mkdir($base_dir . '/public/' . $dir, 0755, true);
        }
    }
}

// Configuración de errores
error_reporting(E_ALL);
ini_set('display_errors', 1); // 1 para desarrollo, 0 para producción
ini_set('log_errors', 1);
// Ruta corregida: Sube un nivel desde 'app' y luego entra a 'logs'
ini_set('error_log', $base_dir . '/logs/php_errors.log');

// Constantes adicionales
define('EJERCICIOS_POR_SUBTEMA', 4);
define('EJEMPLOS_POR_SUBTEMA', 2);
define('TOTAL_SUBTEMAS', 8);

?>