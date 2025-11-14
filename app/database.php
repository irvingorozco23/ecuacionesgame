<?php
/**
 * ============================================
 * ALGEBRA GAME - Conexión y DAOs
 * "El mundo del saber, es muy maravilloso"
 * ============================================
 */

// Ruta corregida: __DIR__ apunta a 'app', por lo que encuentra 'config.php'
require_once __DIR__ . '/config.php';

// ============================================
// CLASE: Database (Singleton)
// ============================================
class Database {
    private static $instance = null;
    private $conn;
    
    private function __construct() {
        try {
            $this->conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
            
            if ($this->conn->connect_error) {
                throw new Exception("Error de conexión: " . $this->conn->connect_error);
            }
            
            $this->conn->set_charset(DB_CHARSET);
            $this->conn->query("SET time_zone = '" . date('P') . "'");
            
        } catch (Exception $e) {
            error_log("Database Error: " . $e->getMessage());
            die("Error de conexión a la base de datos.");
        }
    }
    
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    public function getConnection() {
        return $this->conn;
    }
    
    private function __clone() {}
    
    public function __wakeup() {
        throw new Exception("Cannot unserialize singleton");
    }
}

// ============================================
// CLASE: UsuarioDAO
// ============================================
class UsuarioDAO {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    public function crear($username, $email, $password_hash, $codigo_verificacion) {
        $stmt = $this->db->prepare("
            INSERT INTO usuarios (username, email, password, codigo_verificacion, avatar_color) 
            VALUES (?, ?, ?, ?, ?)
        ");
        
        $colores = ['#667eea', '#764ba2', '#f093fb', '#4facfe', '#43e97b', '#fa709a'];
        $color = $colores[array_rand($colores)];
        
        $stmt->bind_param("sssss", $username, $email, $password_hash, $codigo_verificacion, $color);
        
        if ($stmt->execute()) {
            $usuario_id = $this->db->insert_id;
            $stmt->close();
            return $usuario_id;
        }
        
        $stmt->close();
        return false;
    }
    
    public function buscarPorEmail($email) {
        $stmt = $this->db->prepare("SELECT * FROM usuarios WHERE email = ? AND activo = 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $usuario = $result->fetch_assoc();
        $stmt->close();
        return $usuario;
    }
    
    public function buscarPorUsername($username) {
        $stmt = $this->db->prepare("SELECT * FROM usuarios WHERE username = ? AND activo = 1");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $usuario = $result->fetch_assoc();
        $stmt->close();
        return $usuario;
    }
    
    public function verificarEmail($email, $codigo) {
        $stmt = $this->db->prepare("
            UPDATE usuarios 
            SET email_verificado = 1, codigo_verificacion = NULL, puntos_totales = puntos_totales + 25
            WHERE email = ? AND codigo_verificacion = ?
        ");
        $stmt->bind_param("ss", $email, $codigo);
        $exito = $stmt->execute() && $stmt->affected_rows > 0;
        $stmt->close();
        return $exito;
    }
    
    public function actualizarUltimoAcceso($usuario_id) {
        $stmt = $this->db->prepare("UPDATE usuarios SET ultimo_acceso = NOW() WHERE id = ?");
        $stmt->bind_param("i", $usuario_id);
        $stmt->execute();
        $stmt->close();
    }
    
    public function obtenerEstadisticas($usuario_id) {
        $stmt = $this->db->prepare("
            SELECT 
                u.*,
                COUNT(DISTINCT i.id) as total_intentos,
                COUNT(DISTINCT ul.logro_id) as total_logros
            FROM usuarios u
            LEFT JOIN intentos i ON u.id = i.usuario_id
            LEFT JOIN usuario_logros ul ON u.id = ul.usuario_id
            WHERE u.id = ?
            GROUP BY u.id
        ");
        $stmt->bind_param("i", $usuario_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $stats = $result->fetch_assoc();
        $stmt->close();
        return $stats;
    }
    
    public function perderVida($usuario_id) {
        $stmt = $this->db->prepare("CALL perder_vida(?)");
        $stmt->bind_param("i", $usuario_id);
        $stmt->execute();
        $stmt->close();
    }
    
    public function recuperarVidas($usuario_id) {
        $stmt = $this->db->prepare("CALL recuperar_vidas(?)");
        $stmt->bind_param("i", $usuario_id);
        $stmt->execute();
        $stmt->close();
    }
}

// ============================================
// CLASE: SubtemaDAO
// ============================================
class SubtemaDAO {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    public function obtenerTodos() {
        $result = $this->db->query("SELECT * FROM subtemas ORDER BY numero_orden ASC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    public function obtenerPorId($subtema_id) {
        $stmt = $this->db->prepare("SELECT * FROM subtemas WHERE id = ?");
        $stmt->bind_param("i", $subtema_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $subtema = $result->fetch_assoc();
        $stmt->close();
        return $subtema;
    }
}

// ============================================
// CLASE: EjemploDAO
// ============================================
class EjemploDAO {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    public function obtenerPorSubtema($subtema_id) {
        $stmt = $this->db->prepare("
            SELECT * FROM ejemplos 
            WHERE subtema_id = ? 
            ORDER BY numero_orden ASC
        ");
        $stmt->bind_param("i", $subtema_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $ejemplos = $result->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $ejemplos;
    }
}

// ============================================
// CLASE: EjercicioDAO
// ============================================
class EjercicioDAO {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    public function obtenerPorSubtema($subtema_id) {
        $stmt = $this->db->prepare("
            SELECT * FROM ejercicios 
            WHERE subtema_id = ? AND activo = 1
            ORDER BY numero_orden ASC
        ");
        $stmt->bind_param("i", $subtema_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $ejercicios = $result->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $ejercicios;
    }
    
    public function obtenerPorId($ejercicio_id) {
        $stmt = $this->db->prepare("SELECT * FROM ejercicios WHERE id = ? AND activo = 1");
        $stmt->bind_param("i", $ejercicio_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $ejercicio = $result->fetch_assoc();
        $stmt->close();
        return $ejercicio;
    }
    
    public function crear($subtema_id, $numero_orden, $dificultad, $tiempo_limite, $problema, $respuesta_correcta, $procedimiento, $consejo, $puntos, $tipo_respuesta) {
        $stmt = $this->db->prepare("
            INSERT INTO ejercicios 
            (subtema_id, numero_orden, dificultad, tiempo_limite, problema, respuesta_correcta, procedimiento, consejo, puntos, tipo_respuesta)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        
        $proc_json = json_encode($procedimiento, JSON_UNESCAPED_UNICODE);
        $stmt->bind_param("iisissssis", $subtema_id, $numero_orden, $dificultad, $tiempo_limite, $problema, $respuesta_correcta, $proc_json, $consejo, $puntos, $tipo_respuesta);
        
        $exito = $stmt->execute();
        $stmt->close();
        return $exito;
    }
    
    public function actualizar($ejercicio_id, $problema, $respuesta_correcta, $procedimiento, $consejo, $tiempo_limite) {
        $stmt = $this->db->prepare("
            UPDATE ejercicios 
            SET problema = ?, respuesta_correcta = ?, procedimiento = ?, consejo = ?, tiempo_limite = ?
            WHERE id = ?
        ");
        
        $proc_json = json_encode($procedimiento, JSON_UNESCAPED_UNICODE);
        $stmt->bind_param("ssssii", $problema, $respuesta_correcta, $proc_json, $consejo, $tiempo_limite, $ejercicio_id);
        
        $exito = $stmt->execute();
        $stmt->close();
        return $exito;
    }
    
    public function eliminar($ejercicio_id) {
        $stmt = $this->db->prepare("UPDATE ejercicios SET activo = 0 WHERE id = ?");
        $stmt->bind_param("i", $ejercicio_id);
        $exito = $stmt->execute();
        $stmt->close();
        return $exito;
    }
}

// ============================================
// CLASE: ProgresoDAO
// ============================================
class ProgresoDAO {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    public function obtenerProgreso($usuario_id) {
        $stmt = $this->db->prepare("
            SELECT p.*, s.titulo, s.numero_orden, s.icono, s.color_fondo
            FROM progreso_usuario p
            INNER JOIN subtemas s ON p.subtema_id = s.id
            WHERE p.usuario_id = ?
            ORDER BY s.numero_orden ASC
        ");
        $stmt->bind_param("i", $usuario_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $progreso = $result->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $progreso;
    }
    
    public function verificarDesbloqueado($usuario_id, $subtema_id) {
        $stmt = $this->db->prepare("
            SELECT desbloqueado FROM progreso_usuario 
            WHERE usuario_id = ? AND subtema_id = ?
        ");
        $stmt->bind_param("ii", $usuario_id, $subtema_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $stmt->close();
        return $row ? $row['desbloqueado'] : false;
    }
    
    public function marcarEjercicioCompletado($usuario_id, $subtema_id) {
        $stmt = $this->db->prepare("
            UPDATE progreso_usuario 
            SET ejercicios_completados = ejercicios_completados + 1
            WHERE usuario_id = ? AND subtema_id = ?
        ");
        $stmt->bind_param("ii", $usuario_id, $subtema_id);
        $stmt->execute();
        $stmt->close();
        
        // Verificar si completó todos
        $stmt = $this->db->prepare("
            SELECT ejercicios_completados, total_ejercicios 
            FROM progreso_usuario 
            WHERE usuario_id = ? AND subtema_id = ?
        ");
        $stmt->bind_param("ii", $usuario_id, $subtema_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $stmt->close();
        
        if ($row && $row['ejercicios_completados'] >= $row['total_ejercicios']) {
            $this->marcarSubtemaCompletado($usuario_id, $subtema_id);
        }
    }
    
    public function marcarSubtemaCompletado($usuario_id, $subtema_id) {
        $stmt = $this->db->prepare("
            UPDATE progreso_usuario 
            SET completado = 1, fecha_completado = NOW()
            WHERE usuario_id = ? AND subtema_id = ?
        ");
        $stmt->bind_param("ii", $usuario_id, $subtema_id);
        $stmt->execute();
        $stmt->close();
        
        // Desbloquear siguiente subtema
        $stmt = $this->db->prepare("CALL desbloquear_siguiente_subtema(?, ?)");
        $stmt->bind_param("ii", $usuario_id, $subtema_id);
        $stmt->execute();
        $stmt->close();
    }
}

// ============================================
// CLASE: IntentoDAO
// ============================================
class IntentoDAO {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    public function registrar($usuario_id, $ejercicio_id, $respuesta_usuario, $respuesta_correcta, $es_correcto, $tiempo_usado, $tiempo_limite, $puntos) {
        $stmt = $this->db->prepare("
            INSERT INTO intentos 
            (usuario_id, ejercicio_id, respuesta_usuario, respuesta_correcta, es_correcto, tiempo_usado, tiempo_limite, puntos_ganados)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
        
        $stmt->bind_param("iissiiis", $usuario_id, $ejercicio_id, $respuesta_usuario, $respuesta_correcta, $es_correcto, $tiempo_usado, $tiempo_limite, $puntos);
        
        $exito = $stmt->execute();
        $stmt->close();
        return $exito;
    }
    
    public function obtenerHistorial($usuario_id, $limite = 10) {
        $stmt = $this->db->prepare("
            SELECT i.*, e.problema, e.dificultad, s.titulo as subtema
            FROM intentos i
            INNER JOIN ejercicios e ON i.ejercicio_id = e.id
            INNER JOIN subtemas s ON e.subtema_id = s.id
            WHERE i.usuario_id = ?
            ORDER BY i.fecha_intento DESC
            LIMIT ?
        ");
        $stmt->bind_param("ii", $usuario_id, $limite);
        $stmt->execute();
        $result = $stmt->get_result();
        $historial = $result->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $historial;
    }
}

// ============================================
// CLASE: LogroDAO
// ============================================
class LogroDAO {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    public function obtenerTodos() {
        $result = $this->db->query("SELECT * FROM logros ORDER BY rareza ASC, requisito_valor ASC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    public function obtenerLogrosUsuario($usuario_id) {
        $stmt = $this->db->prepare("
            SELECT l.*, ul.fecha_desbloqueo
            FROM logros l
            INNER JOIN usuario_logros ul ON l.id = ul.logro_id
            WHERE ul.usuario_id = ?
            ORDER BY ul.fecha_desbloqueo DESC
        ");
        $stmt->bind_param("i", $usuario_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $logros = $result->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $logros;
    }
    
    public function verificarYDesbloquear($usuario_id) {
        // Esta función verifica automáticamente los logros mediante triggers
        // Solo necesitamos obtener los logros recién desbloqueados
        $stmt = $this->db->prepare("
            SELECT l.*
            FROM usuario_logros ul
            INNER JOIN logros l ON ul.logro_id = l.id
            WHERE ul.usuario_id = ?
            AND ul.fecha_desbloqueo > DATE_SUB(NOW(), INTERVAL 5 SECOND)
        ");
        $stmt->bind_param("i", $usuario_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $nuevos = $result->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $nuevos;
    }
}

// ============================================
// CLASE: SesionDAO
// ============================================
class SesionDAO {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    public function crear($usuario_id, $token, $tipo = 'usuario') {
        $ip = $_SERVER['REMOTE_ADDR'];
        $user_agent = $_SERVER['HTTP_USER_AGENT'];
        $fecha_expiracion = date('Y-m-d H:i:s', time() + SESSION_LIFETIME);
        
        $stmt = $this->db->prepare("
            INSERT INTO sesiones (usuario_id, token_sesion, tipo_usuario, ip_address, user_agent, fecha_expiracion)
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        $stmt->bind_param("isssss", $usuario_id, $token, $tipo, $ip, $user_agent, $fecha_expiracion);
        $exito = $stmt->execute();
        $stmt->close();
        return $exito;
    }
    
    public function validar($token) {
        $stmt = $this->db->prepare("
            SELECT s.*, u.* 
            FROM sesiones s
            INNER JOIN usuarios u ON s.usuario_id = u.id
            WHERE s.token_sesion = ? 
            AND s.activa = 1 
            AND s.fecha_expiracion > NOW()
            AND u.activo = 1
        ");
        $stmt->bind_param("s", $token);
        $stmt->execute();
        $result = $stmt->get_result();
        $sesion = $result->fetch_assoc();
        $stmt->close();
        return $sesion;
    }
    
    public function cerrar($token) {
        $stmt = $this->db->prepare("UPDATE sesiones SET activa = 0 WHERE token_sesion = ?");
        $stmt->bind_param("s", $token);
        $stmt->execute();
        $stmt->close();
    }
}

// Instanciar conexión
$db = Database::getInstance()->getConnection();

?>