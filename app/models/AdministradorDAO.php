<?php
class AdministradorDAO {
    private $db;
    
    // 1. Modificamos el constructor para RECIBIR la conexión
    public function __construct($db_connection) {
        $this->db = $db_connection;

        // 2. Verificamos si la conexión es válida (opcional pero bueno)
        if ($this->db->connect_error) {
            die("Error de conexión en AdministradorDAO: " . $this->db->connect_error);
        }
    }
    
    // 3. BORRAMOS LA CONEXIÓN MANUAL ANTIGUA
    // public function __construct() { ... new mysqli(...) ... }
    
    public function buscarPorEmail($email) {
        // Verificar si la tabla existe primero
        $table_check = $this->db->query("SHOW TABLES LIKE 'administradores'");
        if ($table_check->num_rows == 0) {
            error_log("Tabla administradores no existe");
            return null;
        }
        
        $stmt = $this->db->prepare("SELECT * FROM administradores WHERE email = ? AND activo = 1");
        if (!$stmt) {
            error_log("Error en prepare: " . $this->db->error);
            return null;
        }
        
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            return null;
        }
        
        return $result->fetch_assoc();
    }
    
    public function buscarPorId($id) {
        $stmt = $this->db->prepare("SELECT * FROM administradores WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        return $result->fetch_assoc();
    }
    
    // 4. BORRAMOS EL DESTRUCTOR
    // public function __destruct() { ... }
}
?>