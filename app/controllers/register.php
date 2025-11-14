<?php
/**
 * ============================================
 * ALGEBRA GAME - Registro de Usuarios
 * "El mundo del saber, es muy maravilloso"
 * ============================================
 */

header('Content-Type: application/json');
// Rutas corregidas:
require_once dirname(__DIR__) . '/config.php';
require_once dirname(__DIR__) . '/database.php';
require_once dirname(__DIR__) . '/services/email_sender.php';

// Solo aceptar POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(false, 'Método no permitido');
}

try {
    // Obtener datos del formulario
    $data = json_decode(file_get_contents('php://input'), true);
    
    $username = limpiar_input($data['username'] ?? '');
    $email = limpiar_input($data['email'] ?? '');
    $password = $data['password'] ?? '';
    $password_confirm = $data['password_confirm'] ?? '';
    $recaptcha_token = $data['recaptcha_token'] ?? '';
    
    // ============================================
    // VALIDACIONES
    // ============================================
    
    // Campos vacíos
    if (empty($username) || empty($email) || empty($password)) {
        json_response(false, 'Todos los campos son obligatorios');
    }
    
    // Validar username
    if (strlen($username) < 3 || strlen($username) > 50) {
        json_response(false, 'El nombre de usuario debe tener entre 3 y 50 caracteres');
    }
    
    if (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
        json_response(false, 'El nombre de usuario solo puede contener letras, números y guiones bajos');
    }
    
    // Validar email
    if (!validar_email($email)) {
        json_response(false, 'Email inválido');
    }
    
    // Validar contraseñas coinciden
    if ($password !== $password_confirm) {
        json_response(false, 'Las contraseñas no coinciden');
    }
    
    // Validar fortaleza de contraseña
    $validacion_password = validar_fortaleza_password($password);
    if (!$validacion_password['valida']) {
        json_response(false, 'Contraseña débil: ' . implode(', ', $validacion_password['errores']));
    }
    
    // Verificar reCAPTCHA
    if (!verificar_recaptcha($recaptcha_token)) {
        json_response(false, 'Verificación de seguridad fallida. ¿Eres un robot? 🤖');
    }
    
    // ============================================
    // VERIFICAR DISPONIBILIDAD
    // ============================================
    
    $usuarioDAO = new UsuarioDAO();
    
    // Verificar username único
    if ($usuarioDAO->buscarPorUsername($username)) {
        json_response(false, 'El nombre de usuario ya está en uso');
    }
    
    // Verificar email único
    if ($usuarioDAO->buscarPorEmail($email)) {
        json_response(false, 'El email ya está registrado');
    }
    
    // ============================================
    // CREAR USUARIO
    // ============================================
    
    // Hash de contraseña
    $password_hash = hash_password($password);
    
    // Generar código de verificación
    $codigo_verificacion = generar_codigo_verificacion();
    
    // Insertar en BD
    $usuario_id = $usuarioDAO->crear($username, $email, $password_hash, $codigo_verificacion);
    
    if (!$usuario_id) {
        json_response(false, 'Error al crear la cuenta. Intenta de nuevo.');
    }
    
    // ============================================
    // ENVIAR EMAIL DE VERIFICACIÓN
    // ============================================
    
    $email_enviado = EmailSender::enviarCodigoVerificacion($email, $username, $codigo_verificacion);
    
    if (!$email_enviado) {
        error_log("Error al enviar email de verificación a: $email");
    }
    
    // ============================================
    // RESPUESTA EXITOSA
    // ============================================
    
    json_response(true, '¡Cuenta creada exitosamente! 🎉', [
        'usuario_id' => $usuario_id,
        'username' => $username,
        'email' => $email,
        'email_enviado' => $email_enviado,
        'mensaje_extra' => $email_enviado 
            ? 'Revisa tu correo para verificar tu cuenta. El código expira en 15 minutos.'
            : 'Cuenta creada. Podrás verificar tu email más tarde.'
    ]);
    
} catch (Exception $e) {
    error_log("Error en registro: " . $e->getMessage());
    json_response(false, 'Error del servidor. Por favor, intenta más tarde.');
}