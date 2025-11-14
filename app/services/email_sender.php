<?php
/**
 * ============================================
 * ALGEBRA GAME - Sistema de Envío de Emails
 * "El mundo del saber, es muy maravilloso"
 * ============================================
 */

// Ruta corregida: Sube un nivel desde 'services' a 'app'
require_once dirname(__DIR__) . '/config.php';

class EmailSender {
    
    /**
     * Enviar código de verificación
     */
    public static function enviarCodigoVerificacion($email, $username, $codigo) {
        $asunto = "Verifica tu cuenta en Algebra Game";
        
        $mensaje = self::getTemplate([
            'titulo' => '¡Bienvenido a Algebra Game!',
            'saludo' => "Hola $username,",
            'contenido' => "
                <p style='font-size: 16px; line-height: 1.6; color: #555;'>
                    Gracias por registrarte en <strong>Algebra Game</strong> - El mundo del saber, es muy maravilloso.
                </p>
                <p style='font-size: 16px; line-height: 1.6; color: #555;'>
                    Para completar tu registro y comenzar a aprender álgebra de forma divertida, 
                    verifica tu cuenta con el siguiente código:
                </p>
                <div style='background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 30px; border-radius: 15px; text-align: center; margin: 30px 0;'>
                    <h1 style='color: white; font-size: 56px; letter-spacing: 12px; margin: 0; text-shadow: 2px 2px 4px rgba(0,0,0,0.3);'>$codigo</h1>
                </div>
                <p style='font-size: 14px; color: #999;'>
                    Este código expirará en 15 minutos. Si no solicitaste este registro, ignora este correo.
                </p>
                <div style='background: #f8f9fa; padding: 20px; border-radius: 10px; margin-top: 20px;'>
                    <p style='margin: 0; color: #667eea; font-weight: bold;'>🎮 ¿Qué te espera en Algebra Game?</p>
                    <ul style='margin-top: 10px; color: #555;'>
                        <li>8 subtemas de álgebra básica</li>
                        <li>Sistema de vidas y recompensas</li>
                        <li>Ejemplos explicados paso a paso</li>
                        <li>¡Aprende jugando!</li>
                    </ul>
                </div>
            ",
            'boton_texto' => 'Ir a Algebra Game',
            'boton_url' => APP_URL
        ]);
        
        return self::enviar($email, $asunto, $mensaje);
    }
    
    /**
     * Enviar recuperación de contraseña
     */
    public static function enviarRecuperacionPassword($email, $username, $codigo) {
        $asunto = "Recupera tu contraseña - Algebra Game";
        
        $mensaje = self::getTemplate([
            'titulo' => 'Recuperación de Contraseña',
            'saludo' => "Hola $username,",
            'contenido' => "
                <p style='font-size: 16px; line-height: 1.6; color: #555;'>
                    Recibimos una solicitud para recuperar tu contraseña en Algebra Game.
                </p>
                <p style='font-size: 16px; line-height: 1.6; color: #555;'>
                    Usa el siguiente código para restablecer tu contraseña:
                </p>
                <div style='background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%); padding: 30px; border-radius: 15px; text-align: center; margin: 30px 0;'>
                    <h1 style='color: white; font-size: 56px; letter-spacing: 12px; margin: 0; text-shadow: 2px 2px 4px rgba(0,0,0,0.3);'>$codigo</h1>
                </div>
                <p style='font-size: 14px; color: #999;'>
                    Este código expirará en 15 minutos. Si no solicitaste este cambio, ignora este correo y tu contraseña permanecerá igual.
                </p>
            ",
            'boton_texto' => 'Restablecer Contraseña',
            'boton_url' => APP_URL . '/reset-password.php'
        ]);
        
        return self::enviar($email, $asunto, $mensaje);
    }
    
    /**
     * Notificar logro desbloqueado
     */
    public static function enviarNotificacionLogro($email, $username, $logro) {
        $asunto = "🏆 ¡Nuevo logro desbloqueado!";
        
        $rareza_colores = [
            'comun' => '#51cf66',
            'raro' => '#4dabf7',
            'epico' => '#ae3ec9',
            'legendario' => '#ffd700'
        ];
        
        $color = $rareza_colores[$logro['rareza']] ?? '#667eea';
        
        $mensaje = self::getTemplate([
            'titulo' => '¡Felicitaciones!',
            'saludo' => "Hola $username,",
            'contenido' => "
                <p style='font-size: 16px; line-height: 1.6; color: #555;'>
                    ¡Has desbloqueado un nuevo logro en Algebra Game!
                </p>
                <div style='background: linear-gradient(135deg, $color 0%, " . self::darkenColor($color, 20) . " 100%); padding: 40px; border-radius: 20px; text-align: center; margin: 30px 0; color: white; box-shadow: 0 10px 30px rgba(0,0,0,0.2);'>
                    <div style='font-size: 80px; margin-bottom: 15px; filter: drop-shadow(0 4px 6px rgba(0,0,0,0.3));'>{$logro['icono']}</div>
                    <h2 style='margin: 10px 0; color: white; font-size: 32px;'>{$logro['nombre']}</h2>
                    <p style='font-size: 16px; opacity: 0.95; margin: 15px 0;'>{$logro['descripcion']}</p>
                    <div style='margin-top: 25px; padding: 15px; background: rgba(255,255,255,0.25); border-radius: 12px; backdrop-filter: blur(10px);'>
                        <strong style='font-size: 24px;'>+{$logro['puntos_recompensa']} puntos</strong>
                    </div>
                    <div style='margin-top: 15px; font-size: 12px; text-transform: uppercase; letter-spacing: 2px; opacity: 0.9;'>
                        Rareza: {$logro['rareza']}
                    </div>
                </div>
                <p style='font-size: 16px; line-height: 1.6; color: #555; text-align: center;'>
                    ¡Sigue así y continúa desbloqueando más logros!<br>
                    <strong>El mundo del saber, es muy maravilloso 🎯</strong>
                </p>
            ",
            'boton_texto' => 'Ver Mis Logros',
            'boton_url' => APP_URL . '/app.html#logros'
        ]);
        
        return self::enviar($email, $asunto, $mensaje);
    }
    
    /**
     * Notificar que recuperó vidas
     */
    public static function enviarRecuperacionVidas($email, $username) {
        $asunto = "❤️ Tus vidas se han recuperado - Algebra Game";
        
        $mensaje = self::getTemplate([
            'titulo' => '¡Vidas Recuperadas!',
            'saludo' => "Hola $username,",
            'contenido' => "
                <p style='font-size: 16px; line-height: 1.6; color: #555;'>
                    Buenas noticias: ¡Tus vidas se han recuperado completamente!
                </p>
                <div style='text-align: center; margin: 30px 0;'>
                    <div style='font-size: 80px;'>❤️❤️❤️❤️</div>
                    <h2 style='color: #ff6b6b; margin: 20px 0;'>Ya puedes seguir jugando</h2>
                </div>
                <p style='font-size: 16px; line-height: 1.6; color: #555;'>
                    Recuerda: tienes 4 vidas. ¡Úsalas sabiamente y sigue aprendiendo!
                </p>
            ",
            'boton_texto' => 'Volver a Jugar',
            'boton_url' => APP_URL
        ]);
        
        return self::enviar($email, $asunto, $mensaje);
    }
    
    /**
     * Template HTML para emails
     */
    private static function getTemplate($datos) {
        return "
        <!DOCTYPE html>
        <html lang='es'>
        <head>
            <meta charset='UTF-8'>
            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            <title>{$datos['titulo']}</title>
        </head>
        <body style='margin: 0; padding: 0; font-family: -apple-system, BlinkMacSystemFont, \"Segoe UI\", Roboto, Arial, sans-serif; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);'>
            <table role='presentation' style='width: 100%; border-collapse: collapse; padding: 40px 0;'>
                <tr>
                    <td style='padding: 0;'>
                        <table role='presentation' style='width: 600px; margin: 0 auto; background: white; border-radius: 25px; box-shadow: 0 20px 60px rgba(0,0,0,0.3); overflow: hidden;'>
                            <!-- HEADER -->
                            <tr>
                                <td style='background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 50px 40px; text-align: center;'>
                                    <div style='font-size: 64px; margin-bottom: 15px;'>🎯</div>
                                    <h1 style='color: white; margin: 0; font-size: 36px; text-shadow: 2px 2px 4px rgba(0,0,0,0.2);'>Algebra Game</h1>
                                    <p style='color: rgba(255,255,255,0.95); margin: 10px 0 0 0; font-size: 14px; font-style: italic;'>El mundo del saber, es muy maravilloso</p>
                                </td>
                            </tr>
                            
                            <!-- CONTENT -->
                            <tr>
                                <td style='padding: 50px 40px;'>
                                    <h2 style='color: #667eea; margin: 0 0 25px 0; font-size: 28px;'>{$datos['titulo']}</h2>
                                    <p style='font-size: 16px; line-height: 1.6; color: #555; margin: 0 0 20px 0;'>
                                        {$datos['saludo']}
                                    </p>
                                    
                                    {$datos['contenido']}
                                    
                                    " . (isset($datos['boton_url']) ? "
                                    <div style='text-align: center; margin: 40px 0;'>
                                        <a href='{$datos['boton_url']}' style='display: inline-block; padding: 18px 45px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; text-decoration: none; border-radius: 12px; font-weight: bold; font-size: 16px; box-shadow: 0 8px 20px rgba(102, 126, 234, 0.4); transition: all 0.3s;'>
                                            {$datos['boton_texto']}
                                        </a>
                                    </div>
                                    " : "") . "
                                    
                                    <p style='font-size: 16px; line-height: 1.6; color: #555; margin-top: 30px;'>
                                        ¡Gracias por ser parte de nuestra comunidad!<br>
                                        <strong>El equipo de Algebra Game</strong>
                                    </p>
                                </td>
                            </tr>
                            
                            <!-- FOOTER -->
                            <tr>
                                <td style='padding: 30px 40px; background: #f8f9fa; text-align: center;'>
                                    <p style='margin: 0; font-size: 14px; color: #999;'>
                                        © " . date('Y') . " Algebra Game. Todos los derechos reservados.
                                    </p>
                                    <p style='margin: 10px 0 0 0; font-size: 12px; color: #bbb;'>
                                        Si no solicitaste este correo, puedes ignorarlo de forma segura.
                                    </p>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
        </body>
        </html>
        ";
    }
    
    /**
     * Oscurecer un color hexadecimal
     */
    private static function darkenColor($hex, $percent) {
        $hex = str_replace('#', '', $hex);
        
        $r = hexdec(substr($hex, 0, 2));
        $g = hexdec(substr($hex, 2, 2));
        $b = hexdec(substr($hex, 4, 2));
        
        $r = max(0, min(255, $r - ($r * $percent / 100)));
        $g = max(0, min(255, $g - ($g * $percent / 100)));
        $b = max(0, min(255, $b - ($b * $percent / 100)));
        
        return '#' . str_pad(dechex($r), 2, '0', STR_PAD_LEFT)
                   . str_pad(dechex($g), 2, '0', STR_PAD_LEFT)
                   . str_pad(dechex($b), 2, '0', STR_PAD_LEFT);
    }
    
    /**
     * Enviar email usando mail() de PHP
     */
    private static function enviar($to, $subject, $message) {
        $headers = "MIME-Version: 1.0\r\n";
        $headers .= "Content-type: text/html; charset=UTF-8\r\n";
        $headers .= "From: " . SMTP_FROM_NAME . " <" . SMTP_FROM_EMAIL . ">\r\n";
        $headers .= "Reply-To: " . SMTP_FROM_EMAIL . "\r\n";
        $headers .= "X-Mailer: PHP/" . phpversion() . "\r\n";
        
        // Intentar enviar
        $enviado = @mail($to, $subject, $message, $headers);
        
        // Log
        if ($enviado) {
            error_log("Email enviado exitosamente a: $to");
        } else {
            error_log("Error al enviar email a: $to");
        }
        
        return $enviado;
    }
}

?>