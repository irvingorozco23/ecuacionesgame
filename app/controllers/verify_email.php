<?php
/**
 * ============================================
 * ALGEBRA GAME - Verificación de Email
 * "El mundo del saber, es muy maravilloso"
 * ============================================
 */

header('Content-Type: application/json');
// Rutas corregidas:
require_once dirname(__DIR__) . '/config.php';
require_once dirname(__DIR__) . '/database.php';

// Solo aceptar POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(false, 'Método no permitido');
}

try {
    // Obtener datos
    $data = json_decode(file_get_contents('php://input'), true);
    
    $email = limpiar_input($data['email'] ?? '');
    $codigo = limpiar_input($data['codigo'] ?? '');
    
    // ============================================
    // VALIDACIONES
    // ============================================
    
    if (empty($email) || empty($codigo)) {
        json_response(false, 'Email y código son obligatorios');
    }
    
    if (!validar_email($email)) {
        json_response(false, 'Email inválido');
    }
    
    if (strlen($codigo) !== 6 || !ctype_digit($codigo)) {
        json_response(false, 'Código inválido (debe ser 6 dígitos)');
    }
    
    // ============================================
    // VERIFICAR CÓDIGO
    // ============================================
    
    $usuarioDAO = new UsuarioDAO();
    
    if ($usuarioDAO->verificarEmail($email, $codigo)) {
        
        // Obtener usuario actualizado
        $usuario = $usuarioDAO->buscarPorEmail($email);
        
        // El método verificarEmail ya suma 25 puntos automáticamente
        
        json_response(true, '¡Email verificado exitosamente! 🎉', [
            'bonus_puntos' => 25,
            'mensaje' => 'Has ganado 25 puntos de bonus por verificar tu cuenta',
            'email_verificado' => true
        ]);
        
    } else {
        json_response(false, 'Código incorrecto o expirado. Verifica que sea el código correcto.');
    }
    
} catch (Exception $e) {
    error_log("Error en verificación: " . $e->getMessage());
    json_response(false, 'Error del servidor. Intenta más tarde.');
}