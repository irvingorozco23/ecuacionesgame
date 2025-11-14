<?php
class AdministradorDAO {
    private $db;
    
    public function __construct() {
        // Crear conexión directamente
        $servername = "127.0.0.1";
        $username = "root";
        $password = "";
        $database = "algebra_game";
        
        $this->db = new mysqli($servername, $username, $password, $database);
        
        if ($this->db->connect_error) {
            die("Error de conexión en AdministradorDAO: " . $this->db->connect_error);
        }
    }
    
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
    
    // Destructor para cerrar conexión
    public function __destruct() {
        if ($this->db) {
            $this->db->close();
        }
    }
}
?>