<?php
session_start();

// Crear conexión directamente
$servername = "127.0.0.1";
$username = "root";
$password = "";
$database = "algebra_game";

$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// Ruta corregida: Sube a 'app/' y baja a 'models/'
require_once dirname(__DIR__) . '/models/AdministradorDAO.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    // Ruta corregida: Sube a 'app/', sube a la raíz, baja a 'public/'
    header("Location: ../../public/login.html");
    exit();
}

try {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($email) || empty($password)) {
        $_SESSION['error'] = 'Email y contraseña son obligatorios';
        // Ruta corregida:
        header("Location: ../../public/login.html");
        exit();
    }
    
    // PRIMERO buscar en ADMINISTRADORES
    $adminDAO = new AdministradorDAO();
    $admin = $adminDAO->buscarPorEmail($email);
    
    if ($admin && password_verify($password, $admin['password'])) {
        // ES ADMINISTRADOR
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_email'] = $admin['email'];
        $_SESSION['admin_nombre'] = $admin['username'];
        $_SESSION['role'] = 'admin';
        
        // Ruta corregida: (Asumiendo que admin_dashboard.php estará en public/)
        header("Location: ../../public/admin_dashboard.php");
        exit();
    }
    
    // SI NO es admin, buscar en USUARIOS normales
    $stmt = $conn->prepare("SELECT * FROM usuarios WHERE email = ? AND activo = 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $usuario = $result->fetch_assoc();
    
    if (!$usuario || !password_verify($password, $usuario['password'])) {
        $_SESSION['error'] = 'Email o contraseña incorrectos';
        // Ruta corregida:
        header("Location: ../../public/login.html");
        exit();
    }
    
    // ES USUARIO NORMAL
    $_SESSION['user_id'] = $usuario['id'];
    $_SESSION['user_email'] = $usuario['email'];
    $_SESSION['user_nombre'] = $usuario['username'];
    $_SESSION['role'] = 'user';
    
    // Ruta corregida:
    header("Location: ../../public/game_dashboard.php");
    exit();
    
} catch (Exception $e) {
    error_log("Error en login_handler: " . $e->getMessage());
    $_SESSION['error'] = 'Error del servidor. Intenta más tarde.';
    // Ruta corregida:
    header("Location: ../../public/login.html");
    exit();
} finally {
    // Cerrar conexión
    if (isset($conn)) {
        $conn->close();
    }
}