<?php
/**
 * ============================================
 * ALGEBRA GAME - Sistema de Login
 * "El mundo del saber, es muy maravilloso"
 * ============================================
 */

header('Content-Type: application/json');
// Rutas corregidas:
require_once dirname(__DIR__) . '/config.php';
require_once dirname(__DIR__) . '/database.php';
require_once dirname(__DIR__) . '/models/AdministradorDAO.php';

// Solo aceptar POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(false, 'Método no permitido');
}

try {
    // Obtener datos
    $data = json_decode(file_get_contents('php://input'), true);
    
    $email = limpiar_input($data['email'] ?? '');
    $password = $data['password'] ?? '';
    $recaptcha_token = $data['recaptcha_token'] ?? '';
    $captcha_respuesta = intval($data['captcha_respuesta'] ?? 0);
    $captcha_esperado = intval($data['captcha_esperado'] ?? 0);
    
    // ============================================
    // VALIDACIONES BÁSICAS
    // ============================================
    
    if (empty($email) || empty($password)) {
        json_response(false, 'Email y contraseña son obligatorios');
    }
    
    if (!validar_email($email)) {
        json_response(false, 'Email inválido');
    }
    
    // ============================================
    // VERIFICAR CAPTCHA MATEMÁTICO
    // ============================================
    
    if ($captcha_respuesta !== $captcha_esperado) {
        json_response(false, '❌ Respuesta del CAPTCHA incorrecta. ¡Intenta de nuevo!');
    }
    
    // ============================================
    // VERIFICAR reCAPTCHA v3
    // ============================================
    
    if (!verificar_recaptcha($recaptcha_token)) {
        json_response(false, 'Verificación de seguridad fallida. Comportamiento sospechoso detectado 🤖');
    }
    
    // ============================================
    // VERIFICAR INTENTOS FALLIDOS
    // ============================================
    
    if (ip_bloqueada($db, $email)) {
        json_response(false, 'Demasiados intentos fallidos. Espera ' . (LOCKOUT_TIME / 60) . ' minutos.');
    }
    
    // ============================================
    // BUSCAR USUARIO (PRIMERO EN ADMINISTRADORES)
    // ============================================

    // PRIMERO buscar en ADMINISTRADORES
    $adminDAO = new AdministradorDAO();
    $admin = $adminDAO->buscarPorEmail($email);

    if ($admin && verificar_password($password, $admin['password'])) {
        // ES ADMINISTRADOR - Crear sesión de admin
        $sesionDAO = new SesionDAO();
        $token = generar_token_sesion();
        
        if (!$sesionDAO->crear($admin['id'], $token, 'admin')) {
            json_response(false, 'Error al crear sesión de administrador');
        }
        
        // Registrar login exitoso
        registrar_intento_login($db, $email, true);
        
        json_response(true, '¡Bienvenido Administrador! 👑', [
            'token' => $token,
            'role' => 'admin',
            'admin' => [
                'id' => $admin['id'],
                'nombre' => $admin['username'],
                'email' => $admin['email'],
                'nivel_acceso' => $admin['nivel_acceso']
            ],
            'redirect' => '../../public/admin_dashboard.php'
        ]);
    }

    // SI NO es admin, buscar en USUARIOS normales
    $usuarioDAO = new UsuarioDAO();
    $usuario = $usuarioDAO->buscarPorEmail($email);
    
    // ============================================
    // VERIFICAR CONTRASEÑA
    // ============================================
    
    if (!$usuario || !verificar_password($password, $usuario['password'])) {
        registrar_intento_login($db, $email, false);
        json_response(false, 'Email o contraseña incorrectos');
    }
    
    // ============================================
    // VERIFICAR CUENTA ACTIVA
    // ============================================
    
    if (!$usuario['activo']) {
        json_response(false, 'Tu cuenta ha sido desactivada. Contacta al soporte.');
    }
    
    // ============================================
    // VERIFICAR SI ESTÁ BLOQUEADO (SIN VIDAS)
    // ============================================
    
    $bloqueo = usuario_bloqueado($db, $usuario['id']);
    
    if ($bloqueo['bloqueado']) {
        $tiempo_restante = formatear_tiempo_bloqueo($bloqueo['hasta']);
        json_response(false, "⏰ Sin vidas disponibles. Podrás jugar en: $tiempo_restante", [
            'bloqueado' => true,
            'bloqueado_hasta' => $bloqueo['hasta'],
            'tiempo_restante' => $tiempo_restante
        ]);
    }
    
    // ============================================
    // VERIFICAR VIDAS
    // ============================================
    
    $vidas = verificar_vidas($db, $usuario['id']);
    
    if ($vidas['vidas_actuales'] <= 0) {
        // Bloquear por 1 hora si no tiene vidas
        $db->query("UPDATE usuarios SET bloqueado_hasta = DATE_ADD(NOW(), INTERVAL 1 HOUR) WHERE id = {$usuario['id']}");
        json_response(false, '❤️ Sin vidas. Bloqueado por 1 hora.', [
            'vidas' => 0,
            'bloqueado' => true
        ]);
    }
    
    // ============================================
    // ADVERTENCIA: EMAIL NO VERIFICADO
    // ============================================
    
    $email_verificado = $usuario['email_verificado'];
    $advertencia = null;
    
    if (!$email_verificado) {
        $advertencia = 'Tu email no está verificado. Verifica tu cuenta para desbloquear todas las funciones.';
    }
    
    // ============================================
    // CREAR SESIÓN
    // ============================================
    
    $sesionDAO = new SesionDAO();
    $token = generar_token_sesion();
    
    if (!$sesionDAO->crear($usuario['id'], $token, 'usuario')) {
        json_response(false, 'Error al crear sesión');
    }
    
    // Actualizar último acceso
    $usuarioDAO->actualizarUltimoAcceso($usuario['id']);
    
    // Registrar login exitoso
    registrar_intento_login($db, $email, true);
    
    // Limpiar sesiones expiradas
    $db->query("DELETE FROM sesiones WHERE fecha_expiracion < NOW()");
    
    // ============================================
    // OBTENER ESTADÍSTICAS
    // ============================================
    
    $stats = $usuarioDAO->obtenerEstadisticas($usuario['id']);
    
    // Calcular nivel
    $nivel = calcular_nivel($stats['puntos_totales']);
    $progreso = progreso_nivel($stats['puntos_totales']);
    
    // ============================================
    // OBTENER PROGRESO DE SUBTEMAS
    // ============================================
    
    $progresoDAO = new ProgresoDAO();
    $progreso_subtemas = $progresoDAO->obtenerProgreso($usuario['id']);
    
    // ============================================
    // VERIFICAR LOGROS NUEVOS
    // ============================================
    
    $logroDAO = new LogroDAO();
    $logros_nuevos = $logroDAO->verificarYDesbloquear($usuario['id']);
    
    // ============================================
    // MENSAJE DE BIENVENIDA
    // ============================================
    
    $hora = date('H');
    if ($hora >= 5 && $hora < 12) {
        $saludo = "Buenos días";
    } elseif ($hora >= 12 && $hora < 19) {
        $saludo = "Buenas tardes";
    } else {
        $saludo = "Buenas noches";
    }
    
    $mensajes = [
        "¡Listo para aprender álgebra!",
        "¡Vamos a conquistar las matemáticas!",
        "¡Hora de resolver ejercicios!",
        "¡El saber te espera!",
        "¡A por los ejercicios!"
    ];
    
    $mensaje_bienvenida = "$saludo, {$usuario['username']}. " . $mensajes[array_rand($mensajes)];
    
    if ($stats['racha_dias'] > 0) {
        $mensaje_bienvenida .= " 🔥 Racha de {$stats['racha_dias']} días.";
    }
    
    // ============================================
    // RESPUESTA EXITOSA
    // ============================================
    
    json_response(true, '¡Bienvenido de vuelta! 🎉', [
        'token' => $token,
        'role' => 'user',
        'redirect' => '../../public/game_dashboard.php',
        'usuario' => [
            'id' => $usuario['id'],
            'username' => $usuario['username'],
            'email' => $usuario['email'],
            'email_verificado' => $email_verificado,
            'nivel' => $nivel,
            'puntos_totales' => $stats['puntos_totales'],
            'vidas_actuales' => $vidas['vidas_actuales'],
            'vidas_maximas' => $vidas['vidas_maximas'],
            'racha_dias' => $stats['racha_dias'],
            'avatar_color' => $usuario['avatar_color'],
            'total_intentos' => $stats['total_intentos'],
            'total_logros' => $stats['total_logros'],
            'fecha_registro' => $usuario['fecha_registro']
        ],
        'progreso' => [
            'nivel' => $nivel,
            'puntos_actuales' => $progreso['puntos_actuales'],
            'puntos_necesarios' => $progreso['puntos_necesarios'],
            'porcentaje' => $progreso['porcentaje']
        ],
        'subtemas' => $progreso_subtemas,
        'advertencia' => $advertencia,
        'logros_nuevos' => $logros_nuevos,
        'mensaje_bienvenida' => $mensaje_bienvenida
    ]);
    
} catch (Exception $e) {
    error_log("Error en login: " . $e->getMessage());
    json_response(false, 'Error del servidor. Intenta más tarde.');
}