<?php
// 1. Incluye la base de datos. Esto define $db y inicia la sesión.
// BORRAMOS el session_start() de aquí.
require_once dirname(__DIR__) . '/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../../public/register.html");
    exit();
}

// 2. BORRAMOS LA CONEXIÓN MANUAL ANTIGUA
// $servername = "127.0.0.1"; ... $conn = new mysqli(...);

try {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // Validaciones básicas
    if (empty($username) || empty($email) || empty($password)) {
        $_SESSION['error'] = "Todos los campos son obligatorios";
        header("Location: ../../public/register.html");
        exit();
    }

    if ($password !== $confirm_password) {
        $_SESSION['error'] = "Las contraseñas no coinciden";
        header("Location: ../../public/register.html");
        exit();
    }

    if (strlen($password) < 6) {
        $_SESSION['error'] = "La contraseña debe tener al menos 6 caracteres";
        header("Location: ../../public/register.html");
        exit();
    }

    // 3. USAMOS EL $db GLOBAL (de database.php) en lugar de $conn
    $check_email = $db->prepare("SELECT id FROM usuarios WHERE email = ?");
    $check_email->bind_param("s", $email);
    $check_email->execute();
    $check_email->store_result();

    if ($check_email->num_rows > 0) {
        $_SESSION['error'] = "Este email ya está registrado";
        header("Location: ../../public/register.html");
        exit();
    }

    // 4. USAMOS EL $db GLOBAL (de database.php) en lugar de $conn
    $check_username = $db->prepare("SELECT id FROM usuarios WHERE username = ?");
    $check_username->bind_param("s", $username);
    $check_username->execute();
    $check_username->store_result();

    if ($check_username->num_rows > 0) {
        $_SESSION['error'] = "Este nombre de usuario ya está en uso";
        header("Location: ../../public/register.html");
        exit();
    }

    // Hash de la contraseña (¡tu config.php ya tiene esta función!)
    $hashed_password = hash_password($password);

    // 5. USAMOS EL $db GLOBAL (de database.php) en lugar de $conn
    $stmt = $db->prepare("INSERT INTO usuarios (username, email, password, fecha_registro, activo) VALUES (?, ?, ?, NOW(), 1)");
    $stmt->bind_param("sss", $username, $email, $hashed_password);

    if ($stmt->execute()) {
        $_SESSION['success'] = "¡Cuenta creada exitosamente! Ahora puedes iniciar sesión";
        // Redirige al index como pediste
        header("Location: ../../public/index.php"); 
        exit();
    } else {
        $_SESSION['error'] = "Error al crear la cuenta. Intenta nuevamente.";
        header("Location: ../../public/register.html");
        exit();
    }
    
} catch (Exception $e) {
    error_log("Error en register_handler: " . $e->getMessage());
    $_SESSION['error'] = "Error del servidor. Intenta más tarde.";
    header("Location: ../../public/register.html");
    exit();
}
?>