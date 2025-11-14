<?php
// 1. Incluye la base de datos. Esto define $db y inicia la sesión.
require_once dirname(__DIR__) . '/database.php';

// 2. Incluye el DAO de Admin (el original lo necesitaba)
require_once dirname(__DIR__) . '/models/AdministradorDAO.php';

// 3. BORRAMOS LA CONEXIÓN MANUAL ANTIGUA
// $servername = "127.0.0.1"; ... $conn = new mysqli(...);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../../public/login.html");
    exit();
}

try {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($email) || empty($password)) {
        $_SESSION['error'] = 'Email y contraseña son obligatorios';
        header("Location: ../../public/login.html");
        exit();
    }
    
    // 4. CORREGIMOS EL DAO PARA QUE USE LA CONEXIÓN $db
    // (Asegúrate de arreglar AdministradorDAO.php en el siguiente paso)
    $adminDAO = new AdministradorDAO($db); 
    $admin = $adminDAO->buscarPorEmail($email);
    
    if ($admin && password_verify($password, $admin['password'])) {
        // ES ADMINISTRADOR
        $_SESSION['user_id'] = $admin['id'];
        $_SESSION['username'] = $admin['username'];
        $_SESSION['logged_in'] = true;
        $_SESSION['role'] = 'admin';
        
        // Redirige al index como pediste
        header("Location: ../../public/index.php"); 
        exit();
    }
    
    // 5. USAMOS EL $db GLOBAL (de database.php) en lugar de $conn
    $stmt = $db->prepare("SELECT * FROM usuarios WHERE email = ? AND activo = 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $usuario = $result->fetch_assoc();
    
    if (!$usuario || !password_verify($password, $usuario['password'])) {
        $_SESSION['error'] = 'Email o contraseña incorrectos';
        header("Location: ../../public/login.html");
        exit();
    }
    
    // ES USUARIO NORMAL
    $_SESSION['user_id'] = $usuario['id'];
    $_SESSION['user_email'] = $usuario['email'];
    $_SESSION['user_nombre'] = $usuario['username'];
    $_SESSION['logged_in'] = true; // Variable de sesión que pediste
    $_SESSION['role'] = 'user';
    
    // Redirige al index como pediste
    header("Location: ../../public/index.php"); 
    exit();
    
} catch (Exception $e) {
    error_log("Error en login_handler: " . $e->getMessage());
    $_SESSION['error'] = 'Error del servidor. Intenta más tarde.';
    header("Location: ../../public/login.html");
    exit();
}
?>